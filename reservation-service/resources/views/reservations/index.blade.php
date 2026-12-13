@extends('layouts.app')

@section('title', __('messages.nav.reservations'))

@section('content')
@php $isWaiter = ($authUser['role'] ?? null) === 'waiter'; @endphp
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h4 mb-0">{{ __('messages.nav.reservations') }}</h1>
    @if ($isWaiter)
        <a href="{{ route('reservations.create') }}" class="btn btn-primary">{{ __('messages.reservations.new') }}</a>
    @endif</div>

<form method="GET" action="{{ route('reservations.index') }}" class="row g-2 mb-3">
    <div class="col-auto">
        <label for="date" class="visually-hidden">{{ __('messages.reservations.filter_date') }}</label>
        <input type="date" id="date" name="date" value="{{ request('date') }}" class="form-control">
    </div>
    <div class="col-auto">
        <button type="submit" class="btn btn-secondary">{{ __('messages.common.filter') }}</button>
    </div>
</form>

<div class="table-responsive bg-white border rounded">
    <table class="table table-hover mb-0 align-middle">
        <thead>
            <tr>
                <th scope="col">{{ __('messages.reservations.customer') }}</th>
                <th scope="col">{{ __('messages.reservations.room') }}</th>
                <th scope="col">{{ __('messages.common.date') }}</th>
                <th scope="col">{{ __('messages.common.time') }}</th>
                <th scope="col">{{ __('messages.common.guests') }}</th>
                <th scope="col">{{ __('messages.common.status') }}</th>
                <th scope="col" class="text-end">{{ __('messages.common.actions') }}</th>
            </tr>

        </thead>
        <tbody>
        @forelse ($reservations as $reservation)
            <tr>
                <td>
                    {{ $reservation->customer_name }}
                    <div class="small text-muted" dir="ltr">{{ $reservation->customer_phone }}</div>
                </td>
                <td>{{ $reservation->room?->name ?? __('messages.reservations.table_number', ['id' => $reservation->table_id]) }}</td>
                <td>{{ $reservation->reservation_date->format('Y-m-d') }}</td>
                <td>{{ substr($reservation->start_time, 0, 5) }} - {{ substr($reservation->end_time, 0, 5) }}</td>
                <td>{{ $reservation->guests }}</td>
                <td><span class="badge text-bg-secondary">{{ __('messages.status.' . $reservation->status) }}</span></td>
                <td class="text-end">
                    @if ($isWaiter && in_array($reservation->status, ['pending', 'confirmed']))
                        <a href="{{ route('reservations.edit', $reservation) }}" class="btn btn-sm btn-outline-primary">{{ __('messages.common.edit') }}</a>
                    @endif

                    @foreach ($reservation->allowedTransitions() as $next)
                        @continue($next === 'checked_in' && ! $isWaiter)
                        <form method="POST" action="{{ route('reservations.status', $reservation) }}" class="d-inline"
                              @if (in_array($next, ['cancelled', 'no_show'])) onsubmit="return confirm('{{ __('messages.common.are_you_sure') }}');" @endif>
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="status" value="{{ $next }}">
                            <button type="submit"
                                    class="btn btn-sm {{ in_array($next, ['cancelled', 'no_show']) ? 'btn-outline-danger' : 'btn-outline-success' }}">
                                {{ __('messages.reservations.action.' . $next) }}
                            </button>
                        </form>
                    @endforeach
                </td>
            </tr>

        @empty
            <tr>
                <td colspan="7" class="text-center text-muted py-4">{{ __('messages.reservations.empty') }}</td>
            </tr>
        @endforelse
        </tbody>
    </table>
</div>

<div class="mt-3">
    {{ $reservations->links() }}
</div>
@endsection