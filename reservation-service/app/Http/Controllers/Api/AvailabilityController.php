<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Resources\RoomResource;
use App\Services\ReservationService;
use Illuminate\Support\Carbon;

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

        $rooms = $service->availableRooms(
            Carbon::parse($data['date'])->toDateString(),
            $data['start'],
            $data['end'],
            (int) $data['guests']
        );

        return RoomResource::collection($rooms)->additional(['available' => $rooms->isNotEmpty()]);
    }
}
