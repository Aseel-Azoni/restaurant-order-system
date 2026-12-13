<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreReservationRequest;
use App\Models\Reservation;
use App\Models\Room;
use App\Services\ReservationService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Services\OrderServiceClient;
use RuntimeException;

class ReservationController extends Controller
{
    public function __construct(private ReservationService $service, private OrderServiceClient $orders)
    {
    }

    public function index(Request $request)
    {
        $reservations = Reservation::with('room')
            ->when($request->filled('date'), fn ($q) => $q->where('reservation_date', $request->input('date')))
            ->orderByDesc('reservation_date')
            ->orderBy('start_time')
            ->paginate(10)
            ->withQueryString();

        return view('reservations.index', compact('reservations'));
    }

    public function create(Request $request)
    {
        $rooms = Room::where('is_active', true)->orderBy('name')->get();
        [$tables, $tablesError] = $this->loadTables($request);

        return view('reservations.create', compact('rooms', 'tables', 'tablesError'));
    }

    public function store(StoreReservationRequest $request)
    {
        $user = $request->attributes->get('auth_user');

        $this->service->create($request->validated(), $user['id'], $request->attributes->get('auth_token'));

        return redirect()->route('reservations.index')->with('success', __('messages.reservations.created'));
    }

    public function edit(Request $request, Reservation $reservation)
    {
        $rooms = Room::where('is_active', true)->orderBy('name')->get();
        [$tables, $tablesError] = $this->loadTables($request);

        return view('reservations.edit', compact('reservation', 'rooms', 'tables', 'tablesError'));
    }

    public function update(StoreReservationRequest $request, Reservation $reservation)
    {
        $this->service->update($reservation, $request->validated(), $request->attributes->get('auth_token'));

        return redirect()->route('reservations.index')->with('success', __('messages.reservations.updated'));
    }

    public function updateStatus(Request $request, Reservation $reservation)
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(array_keys(ReservationService::TRANSITIONS))],
        ]);


        // Check-in also creates the order in the Order Service,
        // using the logged-in waiter's own token.
        if ($data['status'] === 'checked_in') {
            $user = $request->attributes->get('auth_user');
            
            // Only a waiter may check a guest in (admin can only confirm/cancel)
            abort_unless(($user['role'] ?? null) === 'waiter', 403);   

            $this->service->checkIn($reservation, $user['id'], $request->attributes->get('auth_token'));
        } else {
            $this->service->changeStatus($reservation, $data['status']);
        }

        return back()->with('success', __('messages.reservations.status_updated'));
    }

    /**
    * Tables for the form. If the Order Service is down the page still works
    * (rooms can be booked) and a warning is shown instead of crashing.
    */
    private function loadTables(Request $request): array
    {
        try {
            return [$this->orders->tables($request->attributes->get('auth_token')), null];
        } catch (RuntimeException) {
            return [[], __('messages.reservations.error_tables_unavailable')];
        }
    }

    // No destroy(): cancelling only changes the status (task 1.7).
}