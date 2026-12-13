<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreReservationRequest;
use App\Http\Resources\ReservationResource;
use App\Models\Reservation;
use App\Services\ReservationService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ReservationApiController extends Controller
{
    public function __construct(private ReservationService $service)
    {
    }

    public function index(Request $request)
    {
        $filters = $request->validate([
            'date'   => ['nullable', 'date'],
            'status' => ['nullable', Rule::in(array_keys(ReservationService::TRANSITIONS))],
        ]);

        $reservations = Reservation::with('room')
            ->when($filters['date'] ?? null, fn ($q, $date) => $q->whereDate('reservation_date', $date))
            ->when($filters['status'] ?? null, fn ($q, $status) => $q->where('status', $status))
            ->orderByDesc('reservation_date')
            ->orderBy('start_time')
            ->paginate(15);

        return ReservationResource::collection($reservations);
    }

    public function store(StoreReservationRequest $request)
    {
        $user = $request->attributes->get('auth_user');

        $reservation = $this->service->create(
            $request->validated(),
            $user['id'],
            $request->attributes->get('auth_token')
        );
        return (new ReservationResource($reservation->load('room')))
            ->response()
            ->setStatusCode(201);
    }

    public function updateStatus(Request $request, Reservation $reservation)
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(array_keys(ReservationService::TRANSITIONS))],
        ]);

        $user = $request->attributes->get('auth_user');

        if ($data['status'] === 'checked_in') {
            // Only a waiter may check a guest in (admin can only confirm/cancel)
            abort_unless(($user['role'] ?? null) === 'waiter', 403);
            
            $this->service->checkIn($reservation, $user['id'], $request->attributes->get('auth_token'));
        } else {
            $this->service->changeStatus($reservation, $data['status']);
        }

        return new ReservationResource($reservation->load('room'));
    }
}
