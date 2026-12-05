<?php

namespace App\Services;

use App\Models\Reservation;
use App\Models\Room;
use App\Models\WaitingList;

class DashboardService
{
    // Assumed daily operating window, used to compute occupancy.
    // (Real working hours are an optional extra: task 5.5.)
    private const OPERATING_HOURS = 12;

    // Number of days shown in the occupancy chart, starting today.
    private const DAYS = 7;

    public function summary(): array
    {
        $noShow    = Reservation::where('status', 'no_show')->count();
        $completed = Reservation::where('status', 'completed')->count();
        $finished  = $noShow + $completed;

        return [
            'today' => Reservation::whereDate('reservation_date', today())
                ->where('status', '!=', 'cancelled')
                ->count(),

            'upcoming' => Reservation::whereDate('reservation_date', '>', today())
                ->whereIn('status', Reservation::ACTIVE_STATUSES)
                ->count(),

            'rooms' => Room::where('is_active', true)->count(),


            // no_show / (completed + no_show), as a percentage.
            'no_show_rate' => $finished > 0 ? round($noShow / $finished * 100, 1) : 0,

            'waiting_list' => WaitingList::where('status', 'waiting')->count(),
        ];
    }

    /**
     * Occupancy % per day for the next 7 days:
     * booked minutes / (active rooms x operating minutes).
     */
    public function occupancyByDay(): array
    {
        $rooms           = Room::where('is_active', true)->count();
        $capacityMinutes = $rooms * self::OPERATING_HOURS * 60;

        $byDate = Reservation::query()
            ->whereBetween('reservation_date', [
                today()->toDateString(),
                today()->addDays(self::DAYS - 1)->toDateString(),
            ])
            ->whereNotIn('status', ['cancelled', 'no_show'])
            ->get(['reservation_date', 'start_time', 'end_time'])
            ->groupBy(fn ($r) => $r->reservation_date->format('Y-m-d'));

        $labels = [];
        $values = [];

        for ($i = 0; $i < self::DAYS; $i++) {
            $day = today()->addDays($i);

            $minutes = $byDate->get($day->format('Y-m-d'), collect())
                ->sum(fn ($r) => (strtotime($r->end_time) - strtotime($r->start_time)) / 60);


            $labels[] = $day->translatedFormat('D d/m');
            $values[] = $capacityMinutes > 0 ? min(100, round($minutes / $capacityMinutes * 100, 1)) : 0;
        }

        return ['labels' => $labels, 'values' => $values];
    }

    /**
     * Number of reservations per start hour (all non-cancelled reservations).
     */
    public function peakHours(): array
    {
        $byHour = Reservation::where('status', '!=', 'cancelled')
            ->get(['start_time'])
            ->groupBy(fn ($r) => (int) substr($r->start_time, 0, 2))
            ->map->count()
            ->sortKeys();

        return [
            'labels' => $byHour->keys()->map(fn ($h) => sprintf('%02d:00', $h))->values()->all(),
            'values' => $byHour->values()->all(),
        ];
    }

    /**
     * Statistics for GET /api/stats, consumed by Aseel's admin dashboard.
    */
    public function apiStats(): array
    {
        $summary   = $this->summary();
        $occupancy = $this->occupancyByDay();
        $peak      = $this->peakHours();

        return [
            'today_reservations'    => $summary['today'],
            'upcoming_reservations' => $summary['upcoming'],
            'active_rooms'          => $summary['rooms'],
            'no_show_rate'          => $summary['no_show_rate'],
            'waiting_list_size'     => $summary['waiting_list'],

            'occupancy_by_day' => collect($occupancy['values'])
                ->map(fn ($percent, $i) => [
                    'date'    => today()->addDays($i)->toDateString(),
                    'percent' => $percent,
                ])->all(),

            'peak_hours' => collect($peak['labels'])
                ->map(fn ($hour, $i) => ['hour' => $hour, 'count' => $peak['values'][$i]])
                ->all(),
        ];
    }
}