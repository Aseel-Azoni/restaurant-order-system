@extends('layouts.app')

@section('content')
<div class="container">
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif
    @if ($error)
        <div class="alert alert-warning">{{ $error }}</div>
    @endif

    <div class="d-flex justify-content-between mb-3">
        <h3>{{ __('app.rooms') }}</h3>
        <a href="{{ route('rooms.create') }}" class="btn btn-primary">{{ __('app.add_room') }}</a>
    </div>

    <form method="GET" class="d-flex gap-2 mb-3">
        <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="{{ __('app.search_room_placeholder') }}">
        <button class="btn btn-secondary">{{ __('app.search') }}</button>
    </form>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>#</th><th>{{ __('app.room_name') }}</th><th>{{ __('app.capacity') }}</th>
                <th>{{ __('app.status') }}</th><th>{{ __('app.actions') }}</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($rooms as $room)
                <tr>
                    <td>{{ $room['id'] }}</td>
                    <td>{{ $room['name'] }}</td>
                    <td>{{ $room['capacity'] }}</td>
                    <td>
                        @if ($room['is_active'] ?? true)
                            <span class="badge bg-success">{{ __('app.active') }}</span>
                        @else
                            <span class="badge bg-secondary">{{ __('app.inactive') }}</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('rooms.edit', $room['id']) }}" class="btn btn-sm btn-warning">{{ __('app.edit') }}</a>
                        <form method="POST" action="{{ route('rooms.destroy', $room['id']) }}" class="d-inline" data-msg="{{ __('app.confirm_delete') }}" onsubmit="return confirm(this.dataset.msg)">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger">{{ __('app.delete') }}</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center">{{ __('app.no_results') }}</td></tr>
            @endforelse
        </tbody>
    </table>

    {{ $rooms->links() }}
</div>
@endsection
