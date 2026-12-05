<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreReservationRequest;
use App\Models\Reservation;
use App\Models\Room;
use App\Services\ReservationService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ReservationController extends Controller
{
    public function __construct(private ReservationService $service)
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

    public function create()
    {
        $rooms = Room::where('is_active', true)->orderBy('name')->get();


        return view('reservations.create', compact('rooms'));
    }

    public function store(StoreReservationRequest $request)
    {
        $this->service->create($request->validated(), $request->user()->id);

        return redirect()->route('reservations.index')->with('success', __('messages.reservations.created'));
    }

    public function edit(Reservation $reservation)
    {
        $rooms = Room::where('is_active', true)->orderBy('name')->get();

        return view('reservations.edit', compact('reservation', 'rooms'));
    }

    public function update(StoreReservationRequest $request, Reservation $reservation)
    {
        $this->service->update($reservation, $request->validated());

        return redirect()->route('reservations.index')->with('success', __('messages.reservations.updated'));
    }

    public function updateStatus(Request $request, Reservation $reservation)
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(array_keys(ReservationService::TRANSITIONS))],
        ]);

        // Check-in also creates the order in the Order Service.
        if ($data['status'] === 'checked_in') {
            $this->service->checkIn($reservation, $request->user()->id);
        } else {
            $this->service->changeStatus($reservation, $data['status']);
        }

        return back()->with('success', __('messages.reservations.status_updated'));
    }
    
    // No destroy(): cancelling only changes the status (task 1.7).
}
