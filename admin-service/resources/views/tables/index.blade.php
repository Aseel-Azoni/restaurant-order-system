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
        <h3>{{ __('app.tables') }}</h3>
        <a href="{{ route('tables.create') }}" class="btn btn-primary">{{ __('app.add_table') }}</a>
    </div>

    <form method="GET" class="row g-2 mb-3">
        <div class="col-md-5">
            <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="{{ __('app.search_table_placeholder') }}">
        </div>
        <div class="col-md-4">
            <select name="status" class="form-select">
                <option value="">{{ __('app.all_statuses') }}</option>
                @foreach (['free', 'occupied'] as $st)
                    <option value="{{ $st }}" {{ request('status') === $st ? 'selected' : '' }}>{{ __('app.table_status.' . $st) }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3"><button class="btn btn-secondary w-100">{{ __('app.filter') }}</button></div>
    </form>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>#</th><th>{{ __('app.table_number') }}</th><th>{{ __('app.seats') }}</th>
                <th>{{ __('app.status') }}</th><th>{{ __('app.actions') }}</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($tables as $table)
                <tr>
                    <td>{{ $table['id'] }}</td>
                    <td>{{ $table['number'] }}</td>
                    <td>{{ $table['seats'] }}</td>
                    <td>
                        @if ($table['status'] === 'free')
                            <span class="badge bg-success">{{ __('app.table_status.free') }}</span>
                        @else
                            <span class="badge bg-warning text-dark">{{ __('app.table_status.occupied') }}</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('tables.edit', $table['id']) }}" class="btn btn-sm btn-warning">{{ __('app.edit') }}</a>
                        <form method="POST" action="{{ route('tables.destroy', $table['id']) }}" class="d-inline" data-msg="{{ __('app.confirm_delete') }}" onsubmit="return confirm(this.dataset.msg)">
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

    {{ $tables->links() }}
</div>
@endsection
