<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use App\Models\Reservation;
use App\Models\WaitingList;
use App\Services\ReservationService;

#[Signature('reservations:mark-no-show')]
#[Description('Mark late reservations as no_show and offer their slots to the waiting list')]
class MarkNoShow extends Command
{
    /**
     * Execute the console command.
     */
    public function handle(ReservationService $service): int
    {
        $threshold = now()->subMinutes(15);

        // Pending/confirmed reservations whose start time passed more than 15 minutes ago.
        $late = Reservation::query()
            ->whereIn('status', ['pending', 'confirmed'])
            ->where(function ($query) use ($threshold) {
                $query->whereDate('reservation_date', '<', $threshold->toDateString())
                    ->orWhere(function ($query) use ($threshold) {
                        $query->whereDate('reservation_date', $threshold->toDateString())
                            ->where('start_time', '<=', $threshold->format('H:i:s'));
                    });
            })
            ->get();

        foreach ($late as $reservation) {
            // changeStatus also promotes the first matching waiting-list entry.
            $service->changeStatus($reservation, 'no_show');
        }

        // Waiting entries for past dates can never be served.
        $expired = WaitingList::where('status', 'waiting')
            ->whereDate('reservation_date', '<', today())
            ->update(['status' => 'expired']);

        $this->info("Marked {$late->count()} reservation(s) as no_show, expired {$expired} waiting entr(ies).");

        return self::SUCCESS;
    }
}
