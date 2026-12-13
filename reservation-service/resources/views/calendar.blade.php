@extends('layouts.app')

@section('title', __('messages.nav.calendar'))

@section('content')
@php $day = \Illuminate\Support\Carbon::parse($date); @endphp

<h1 class="h4 mb-3">{{ __('messages.nav.calendar') }}</h1>

<form method="GET" action="{{ route('calendar') }}" class="d-flex flex-wrap gap-2 align-items-center mb-2">
    <a class="btn btn-outline-secondary"
       href="{{ route('calendar', ['date' => $day->copy()->subDay()->toDateString()]) }}">
        {{ __('messages.calendar.previous_day') }}
    </a>

    <label for="date" class="visually-hidden">{{ __('messages.calendar.date') }}</label>
    <input type="date" id="date" name="date" value="{{ $date }}" class="form-control w-auto">
    <button type="submit" class="btn btn-secondary">{{ __('messages.calendar.go') }}</button>

    <a class="btn btn-outline-secondary"
       href="{{ route('calendar', ['date' => $day->copy()->addDay()->toDateString()]) }}">
        {{ __('messages.calendar.next_day') }}
    </a>
</form>

<p class="text-muted">{{ $day->translatedFormat('l, d F Y') }}</p>

@if ($tablesError)
    <div class="alert alert-warning" role="alert">{{ $tablesError }}</div>
@endif

<div class="table-responsive bg-white border rounded">
    <table class="table table-bordered text-center align-middle mb-0">
        <caption class="visually-hidden">{{ __('messages.calendar.caption') }}</caption>
        <thead>
            <tr>
                <th scope="col">{{ __('messages.calendar.resource') }}</th>
                @foreach ($grid['hours'] as $hour)
                    <th scope="col">{{ sprintf('%02d:00', $hour) }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
        @forelse ($grid['rows'] as $row)
            <tr>
                <th scope="row">
                    {{ $row['name'] }}
                    @if ($row['type'] === 'table')
                        <div class="small text-muted">{{ __('messages.calendar.seats', ['seats' => $row['seats']]) }}</div>
                    @endif
                </th>

                @foreach ($row['cells'] as $hour => $booking)
                    @if ($booking)
                        {{-- Status is written as text, not only as a color. --}}
                        <td class="table-danger">
                            <div class="fw-semibold">{{ __('messages.calendar.booked') }}</div>
                            <div class="small">{{ $booking->customer_name }}</div>
                        </td>
                    @else
                        <td class="table-success">
                            <a href="{{ route('reservations.create', [
                                    $row['type'] . '_id' => $row['id'],
                                    'reservation_date' => $date,
                                    'start_time'       => sprintf('%02d:00', $hour),
                                    'end_time'         => sprintf('%02d:00', $hour + 1),
                               ]) }}"
                               aria-label="{{ __('messages.calendar.book_slot', ['room' => $row['name'], 'time' => sprintf('%02d:00', $hour)]) }}">
                                {{ __('messages.calendar.free') }}
                            </a>
                        </td>
                    @endif
                @endforeach
            </tr>
        @empty
            <tr>
                <td colspan="{{ count($grid['hours']) + 1 }}" class="text-muted py-4">
                    {{ __('messages.rooms.empty') }}
                </td>
            </tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection