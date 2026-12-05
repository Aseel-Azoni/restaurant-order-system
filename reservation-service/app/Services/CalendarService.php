<?php

namespace App\Services;

use App\Models\Reservation;
use App\Models\Room;

class CalendarService
{
    // The calendar shows hourly columns from 10:00 up to 22:00.
    public const FIRST_HOUR = 10;
    public const LAST_HOUR  = 22;

    /**
     * Builds the grid: one row per active room, one cell per hour.
     * A cell holds the Reservation that occupies it, or null if free.
     * Rooms only for now; tables are added in task 3.3 (they live in Hadeel's service).
     */
    public function dailyGrid(string $date): array
    {
        $rooms = Room::where('is_active', true)->orderBy('name')->get();

        // One query for the whole day.
        $byRoom = Reservation::whereDate('reservation_date', $date)
            ->whereIn('status', Reservation::ACTIVE_STATUSES)
            ->whereNotNull('room_id')
            ->get()
            ->groupBy('room_id');

        $hours = range(self::FIRST_HOUR, self::LAST_HOUR - 1);
        $rows  = [];


        foreach ($rooms as $room) {
            $reservations = $byRoom->get($room->id, collect());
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

            $rows[] = ['id' => $room->id, 'name' => $room->name, 'cells' => $cells];
        }

        return ['hours' => $hours, 'rows' => $rows];
    }

    private function toMinutes(string $time): int
    {
        [$hours, $minutes] = explode(':', $time);

        return ((int) $hours * 60) + (int) $minutes;
    }
}