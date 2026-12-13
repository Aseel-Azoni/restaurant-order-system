@extends('layouts.app')

@section('title', __('messages.nav.waiting_list'))

@section('content')
@php $isWaiter = ($authUser['role'] ?? null) === 'waiter'; @endphp
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h4 mb-0">{{ __('messages.nav.waiting_list') }}</h1>
    @if ($isWaiter)
        <a href="{{ route('waiting-list.create') }}" class="btn btn-primary">{{ __('messages.waiting.add') }}</a>
    @endif
</div>

<div class="table-responsive bg-white border rounded">
    <table class="table table-hover mb-0 align-middle">
        <thead>
            <tr>
                <th scope="col">{{ __('messages.reservations.customer') }}</th>
                <th scope="col">{{ __('messages.common.date') }}</th>
                <th scope="col">{{ __('messages.common.time') }}</th>
                <th scope="col">{{ __('messages.common.guests') }}</th>
                <th scope="col">{{ __('messages.common.status') }}</th>
                <th scope="col" class="text-end">{{ __('messages.common.actions') }}</th>
            </tr>
        </thead>
        <tbody>
        @forelse ($entries as $entry)
            <tr>
                <td>
                    {{ $entry->customer_name }}
                    <div class="small text-muted" dir="ltr">{{ $entry->customer_phone }}</div>
                </td>
                <td>{{ $entry->reservation_date->format('Y-m-d') }}</td>
                <td>{{ substr($entry->start_time, 0, 5) }} - {{ substr($entry->end_time, 0, 5) }}</td>
                <td>{{ $entry->guests }}</td>

                <td>
                    <span class="badge text-bg-secondary">{{ __('messages.waiting.status.' . $entry->status) }}</span>
                    @if ($entry->reservation_id)
                        <div class="small text-muted">{{ __('messages.waiting.reservation', ['id' => $entry->reservation_id]) }}</div>
                    @endif
                </td>
                <td class="text-end">
                    @if ($isWaiter && $entry->status === 'waiting')
                        <form method="POST" action="{{ route('waiting-list.destroy', $entry) }}" class="d-inline"
                              onsubmit="return confirm('{{ __('messages.waiting.confirm_delete') }}');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger">{{ __('messages.common.delete') }}</button>
                        </form>
                    @endif
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6" class="text-center text-muted py-4">{{ __('messages.waiting.empty') }}</td>
            </tr>
        @endforelse
        </tbody>
    </table>
</div>

<div class="mt-3">
    {{ $entries->links() }}
</div>
@endsection