<?php

namespace App\Services;

use App\Models\Reservation;
use App\Models\Room;
use App\Models\WaitingList;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use RuntimeException;
use Illuminate\Database\Eloquent\Collection;

class ReservationService
{
    /**
     * Allowed status transitions. The only place that defines the workflow.
     */
    public const TRANSITIONS = [
        'pending'    => ['confirmed', 'cancelled', 'no_show'],
        'confirmed'  => ['checked_in', 'cancelled', 'no_show'],
        'checked_in' => ['completed'],
        'completed'  => [],
        'cancelled'  => [],
        'no_show'    => [],
    ];

    public function __construct(private OrderServiceClient $orders)
    {
    }

    public function create(array $data, int $userId): Reservation
    {
        $this->assertCanBook($data);


        return Reservation::create($data + [
            'status'     => 'pending',
            'created_by' => $userId,
        ]);
    }

    public function update(Reservation $reservation, array $data): Reservation
    {
        if (! in_array($reservation->status, ['pending', 'confirmed'], true)) {
            throw ValidationException::withMessages([
                'general' => __('messages.reservations.error_not_editable'),
            ]);
        }

        // Pass the current id so the reservation does not conflict with itself.
        $this->assertCanBook($data, $reservation->id);

        $reservation->update($data);

        return $reservation;
    }

    public function canTransition(string $from, string $to): bool
    {
        return in_array($to, self::TRANSITIONS[$from] ?? [], true);
    }

    public function changeStatus(Reservation $reservation, string $newStatus): Reservation
    {
        $this->assertCanTransition($reservation, $newStatus);


        // One transaction: the status change and the waiting-list promotion
        // succeed together, or nothing is saved.
        return DB::transaction(function () use ($reservation, $newStatus) {
            $reservation->update(['status' => $newStatus]);

            if (in_array($newStatus, ['cancelled', 'no_show'], true)) {
                $this->promoteFromWaitingList($reservation);
            }

            return $reservation;
        });
    }

    /**
     * Check-in: create the order in the Order Service first,
     * and change the status only if that call succeeded.
     */
    public function checkIn(Reservation $reservation, int $waiterId, ?string $token = null): Reservation
    {
        $this->assertCanTransition($reservation, 'checked_in');

        // Only table reservations create an order (the Order Service works with tables).
        if ($reservation->table_id) {
            try {
                $this->orders->createForReservation($reservation, $waiterId, $token);
            } catch (RuntimeException) {
                throw ValidationException::withMessages([
                    'general' => __('messages.reservations.error_order_service'),
                ]);
            }
        }


        return $this->changeStatus($reservation, 'checked_in');
    }

    /**
     * A reservation was cancelled or marked no_show: give its slot to the
     * first waiting customer whose date, time and guests fit.
     * Must run inside a transaction (changeStatus does that).
     */
    public function promoteFromWaitingList(Reservation $freed): ?Reservation
    {
        // Table capacity is checked in task 3.3, once Hadeel's service is connected.
        $capacity = $freed->room_id
            ? Room::whereKey($freed->room_id)->value('capacity')
            : null;

        $entry = WaitingList::query()
            ->where('status', 'waiting')
            ->whereDate('reservation_date', $freed->reservation_date->toDateString())
            ->where('start_time', '>=', $freed->start_time)
            ->where('end_time', '<=', $freed->end_time)
            ->when($capacity, fn ($q) => $q->where('guests', '<=', $capacity))
            ->orderBy('created_at')
            ->orderBy('id')
            ->lockForUpdate()
            ->first();

        if (! $entry) {
            return null;
        }

        // Safety net: the slot must really be free.
        if ($this->hasConflict(

            $entry->reservation_date->toDateString(),
            $entry->start_time,
            $entry->end_time,
            $freed->room_id,
            $freed->table_id
        )) {
            return null;
        }

        $reservation = Reservation::create([
            'room_id'          => $freed->room_id,
            'table_id'         => $freed->table_id,
            'customer_name'    => $entry->customer_name,
            'customer_phone'   => $entry->customer_phone,
            'guests'           => $entry->guests,
            'reservation_date' => $entry->reservation_date,
            'start_time'       => $entry->start_time,
            'end_time'         => $entry->end_time,
            'status'           => 'pending',
            'created_by'       => $freed->created_by,
        ]);

        $entry->update([
            'status'         => 'converted',
            'reservation_id' => $reservation->id,
        ]);

        return $reservation;
    }

    /**
     * True if another active reservation overlaps the given time range

     * on the same date and the same room (or table).
     */
    public function hasConflict(
        string $date,
        string $startTime,
        string $endTime,
        ?int $roomId,
        ?int $tableId,
        ?int $ignoreId = null
    ): bool {
        return Reservation::query()
            ->when($roomId, fn ($q) => $q->where('room_id', $roomId))
            ->when($tableId, fn ($q) => $q->where('table_id', $tableId))
            ->activeOverlapping($date, $startTime, $endTime)
            ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
            ->exists();
    }

    /**
    * Active rooms that fit the guests and have no overlapping reservation.
    */
    public function availableRooms(string $date, string $start, string $end, int $guests): Collection
    {
        return Room::query()
            ->where('is_active', true)
            ->where('capacity', '>=', $guests)
            ->whereDoesntHave('reservations', fn ($q) => $q->activeOverlapping($date, $start, $end))
            ->orderBy('name')
            ->get();
    }

    private function assertCanTransition(Reservation $reservation, string $newStatus): void
    {
        if (! $this->canTransition($reservation->status, $newStatus)) {
            throw ValidationException::withMessages([
                'general' => __('messages.reservations.error_transition', [
                    'from' => __('messages.status.' . $reservation->status),
                    'to'   => __('messages.status.' . $newStatus),
                ]),
            ]);
        }
    }


    private function assertCanBook(array $data, ?int $ignoreId = null): void
    {
        $roomId  = $data['room_id'] ?? null;
        $tableId = $data['table_id'] ?? null;

        // Guests must fit in the room.
        // (Table seats are checked in task 3.3, using Hadeel's service.)
        if ($roomId) {
            $room = Room::findOrFail($roomId);

            if ($data['guests'] > $room->capacity) {
                throw ValidationException::withMessages([
                    'guests' => __('messages.reservations.error_capacity', ['capacity' => $room->capacity]),
                ]);
            }
        }

        if ($this->hasConflict(
            $data['reservation_date'],
            $data['start_time'],
            $data['end_time'],
            $roomId,
            $tableId,
            $ignoreId
        )) {
            throw ValidationException::withMessages([
                'start_time' => __('messages.reservations.error_conflict'),
            ]);
        }
    }
}