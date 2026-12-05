@extends('layouts.app')

@section('title', __('messages.nav.rooms'))

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h4 mb-0">{{ __('messages.nav.rooms') }}</h1>
    <a href="{{ route('rooms.create') }}" class="btn btn-primary">{{ __('messages.rooms.add') }}</a>
</div>

<form method="GET" action="{{ route('rooms.index') }}" class="row g-2 mb-3" role="search">
    <div class="col-auto">
        <label for="search" class="visually-hidden">{{ __('messages.rooms.search_label') }}</label>
        <input type="text" id="search" name="search" value="{{ request('search') }}"
               class="form-control" placeholder="{{ __('messages.rooms.search_placeholder') }}">
    </div>
    <div class="col-auto">
        <button type="submit" class="btn btn-secondary">{{ __('messages.common.search') }}</button>
    </div>
</form>

<div class="table-responsive bg-white border rounded">
    <table class="table table-hover mb-0 align-middle">
        <thead>
            <tr>
                <th scope="col">{{ __('messages.common.name') }}</th>
                <th scope="col">{{ __('messages.common.capacity') }}</th>
                <th scope="col">{{ __('messages.common.status') }}</th>
                <th scope="col" class="text-end">{{ __('messages.common.actions') }}</th>
            </tr>
        </thead>
        <tbody>

        @forelse ($rooms as $room)
            <tr>
                <td>{{ $room->name }}</td>
                <td>{{ $room->capacity }}</td>
                <td>
                    @if ($room->is_active)
                        <span class="badge text-bg-success">{{ __('messages.rooms.active') }}</span>
                    @else
                        <span class="badge text-bg-secondary">{{ __('messages.rooms.inactive') }}</span>
                    @endif
                </td>
                <td class="text-end">
                    <a href="{{ route('rooms.edit', $room) }}" class="btn btn-sm btn-outline-primary">{{ __('messages.common.edit') }}</a>

                    <form method="POST" action="{{ route('rooms.destroy', $room) }}" class="d-inline"
                          onsubmit="return confirm('{{ __('messages.rooms.confirm_delete') }}');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-outline-danger">{{ __('messages.common.delete') }}</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="4" class="text-center text-muted py-4">{{ __('messages.rooms.empty') }}</td>
            </tr>
        @endforelse
        </tbody>
    </table>
</div>

<div class="mt-3">

    {{ $rooms->links() }}
</div>
@endsection