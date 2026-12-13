<?php

namespace Database\Seeders;

use App\Models\Reservation;
use App\Models\Room;
use Illuminate\Database\Seeder;

class ReservationSeeder extends Seeder
{
    // Id of the waiter in the Admin Service (waiter@example.com).
    private const WAITER_ID = 2;

    // Non-overlapping time slots, so two reservations of a room never clash.
    private const SLOTS = [
        ['12:00', '14:00'],
        ['14:30', '16:30'],
        ['18:00', '20:00'],
        ['20:00', '22:00'],
    ];

    private const CUSTOMERS = [
        'Sara Alharbi', 'Omar Alsubhi', 'Lina Aljohani', 'Khalid Almalki',
        'Noura Alotaibi', 'Fahad Alghamdi', 'Reem Alzahrani', 'Majed Alharthi',
        'Huda Alshehri', 'Yazan Aldosari',
    ];

    public function run(): void
    {
        $rooms = Room::where('is_active', true)->orderBy('id')->get();

        if ($rooms->isEmpty()) {

            $this->command?->warn('No rooms found. Run RoomSeeder first.');

            return;
        }

        $counter = 0;

        // Room reservations from 7 days ago to 7 days ahead.
        // The modulo picks about one combination in nine, so slots never overlap.
        foreach (range(-7, 7) as $offset) {
            foreach ($rooms as $roomIndex => $room) {
                foreach (self::SLOTS as $slotIndex => [$start, $end]) {
                    if (($offset + 7 + $roomIndex + $slotIndex) % 9 !== 0) {
                        continue;
                    }

                    // 2 guests up to the room capacity, never more.
                    $guests = 2 + ($counter % ($room->capacity - 1));

                    $this->book($counter, $offset, $slotIndex, $start, $end, $guests, [
                        'room_id' => $room->id,
                    ]);

                    $counter++;
                }
            }
        }

        // Table reservations: table_id is a plain number from the Order Service.
        // [day offset, table id, slot index, status]
        $tableBookings = [
            [1, 1, 2, 'confirmed'],

            [1, 2, 3, 'pending'],
            [2, 1, 2, 'confirmed'],
            [3, 3, 1, 'pending'],
            [-1, 1, 2, 'completed'],
            [-2, 2, 3, 'no_show'],
        ];

        foreach ($tableBookings as [$offset, $tableId, $slotIndex, $status]) {
            [$start, $end] = self::SLOTS[$slotIndex];

            $this->book($counter, $offset, $slotIndex, $start, $end, 2, ['table_id' => $tableId], $status);

            $counter++;
        }
    }

    private function book(
        int $counter,
        int $offset,
        int $slotIndex,
        string $start,
        string $end,
        int $guests,
        array $target,
        ?string $status = null
    ): void {
        Reservation::create($target + [
            'customer_name'    => self::CUSTOMERS[$counter % count(self::CUSTOMERS)],
            'customer_phone'   => '050' . sprintf('%07d', 1000000 + $counter * 4321),
            'guests'           => $guests,
            'reservation_date' => today()->addDays($offset)->toDateString(),
            'start_time'       => $start,

            'end_time'         => $end,
            'status'           => $status ?? $this->statusFor($offset, $slotIndex, $counter),
            'created_by'       => self::WAITER_ID,
        ]);
    }

    // Past days: finished, no-show or cancelled. Today: early slots done, late slots open.
    // Future days: confirmed, pending or cancelled.
    private function statusFor(int $offset, int $slotIndex, int $counter): string
    {
        if ($offset < 0) {
            return ['completed', 'completed', 'completed', 'no_show', 'cancelled'][$counter % 5];
        }

        if ($offset === 0) {
            return $slotIndex < 2 ? 'completed' : ['confirmed', 'pending'][$counter % 2];
        }

        return ['confirmed', 'pending', 'confirmed', 'cancelled'][$counter % 4];
    }
}