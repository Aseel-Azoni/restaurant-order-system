<?php

namespace App\Services;

use App\Models\Reservation;
use App\Models\Room;
use Illuminate\Support\Collection;

class CalendarService
{
    // The calendar shows hourly columns from 10:00 up to 22:00.
    public const FIRST_HOUR = 10;
    public const LAST_HOUR  = 22;

    /**
     * Builds the grid: one row per active room and one per table.
     * A cell holds the Reservation that occupies it, or null if free.
     *
     * @param array $tables Tables from the Order Service (empty if it is down).
     */
    public function dailyGrid(string $date, array $tables = []): array
    {
        $rooms = Room::where('is_active', true)->orderBy('name')->get();

        // One query for the whole day.
        $reservations = Reservation::whereDate('reservation_date', $date)
            ->whereIn('status', Reservation::ACTIVE_STATUSES)
            ->get();

        $byRoom  = $reservations->whereNotNull('room_id')->groupBy('room_id');
        $byTable = $reservations->whereNotNull('table_id')->groupBy('table_id');


        $hours = range(self::FIRST_HOUR, self::LAST_HOUR - 1);
        $rows  = [];

        foreach ($rooms as $room) {
            $rows[] = [
                'type'  => 'room',
                'id'    => $room->id,
                'name'  => $room->name,
                'cells' => $this->cells($byRoom->get($room->id, collect()), $hours),
            ];
        }

        foreach ($tables as $table) {
            $rows[] = [
                'type'  => 'table',
                'id'    => $table['id'],
                'name'  => __('messages.calendar.table_name', ['number' => $table['number']]),
                'seats' => $table['seats'],
                'cells' => $this->cells($byTable->get($table['id'], collect()), $hours),
            ];
        }

        return ['hours' => $hours, 'rows' => $rows];
    }

    private function cells(Collection $reservations, array $hours): array
    {
        $cells = [];

        foreach ($hours as $hour) {
            $cellStart = $hour * 60;
            $cellEnd   = $cellStart + 60;


            // A cell is booked when a reservation overlaps that hour.
            $cells[$hour] = $reservations->first(
                fn ($r) => $this->toMinutes($r->start_time) < $cellEnd
                    && $this->toMinutes($r->end_time) > $cellStart
            );
        }

        return $cells;
    }

    private function toMinutes(string $time): int
    {
        [$hours, $minutes] = explode(':', $time);

        return ((int) $hours * 60) + (int) $minutes;
    }
}