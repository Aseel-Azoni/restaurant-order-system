<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\RoomResource;
use App\Services\ReservationService;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use RuntimeException;

class AvailabilityController extends Controller
{
    public function __invoke(Request $request, ReservationService $service)
    {
        $data = $request->validate([
            'date'   => ['required', 'date', 'after_or_equal:today'],
            'start'  => ['required', 'date_format:H:i'],
            'end'    => ['required', 'date_format:H:i', 'after:start'],
            'guests' => ['required', 'integer', 'min:1'],
        ]);

        $date   = Carbon::parse($data['date'])->toDateString();
        $guests = (int) $data['guests'];

        $rooms = $service->availableRooms($date, $data['start'], $data['end'], $guests);

        // Tables live in the Order Service. If it is down, answer with the rooms only.
        $tablesChecked = true;

        try {
            $tables = $service->availableTables(
                $date,
                $data['start'],
                $data['end'],
                $guests,
                $request->attributes->get('auth_token')
            );
        } catch (RuntimeException) {
            $tables        = [];
            $tablesChecked = false;
        }

        // "data" keeps the rooms, so existing clients are not affected.
        return RoomResource::collection($rooms)->additional([
            'tables'         => $tables,
            'tables_checked' => $tablesChecked,
            'available'      => $rooms->isNotEmpty() || count($tables) > 0,
        ]);
    }
}