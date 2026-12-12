@extends('layouts.app')

@section('content')
<div class="container">
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="d-flex justify-content-between mb-3">
        <h3>{{ __('app.users') }}</h3>
        <a href="{{ route('users.create') }}" class="btn btn-primary">{{ __('app.add_user') }}</a>
    </div>

    <form method="GET" class="row g-2 mb-3">
        <div class="col-md-5"><input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="{{ __('app.search_users_placeholder') }}"></div>
        <div class="col-md-4">
            <select name="role_id" class="form-select">
                <option value="">{{ __('app.all_roles') }}</option>
                @foreach ($roles as $role)
                    <option value="{{ $role->id }}" {{ request('role_id') == $role->id ? 'selected' : '' }}>{{ __('app.roles.' . $role->name) }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3"><button class="btn btn-secondary w-100">{{ __('app.filter') }}</button></div>
    </form>

    <table class="table table-bordered">
        <thead>
            <tr><th>#</th><th>{{ __('app.name') }}</th><th>{{ __('app.email') }}</th><th>{{ __('app.role') }}</th><th>{{ __('app.actions') }}</th></tr>
        </thead>
        <tbody>
            @forelse ($users as $user)
                <tr>
                    <td>{{ $user->id }}</td>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td><span class="badge bg-primary">{{ __('app.roles.' . $user->role->name) }}</span></td>
                    <td>
                        <a href="{{ route('users.edit', $user) }}" class="btn btn-sm btn-warning">{{ __('app.edit') }}</a>
                        <form method="POST" action="{{ route('users.destroy', $user) }}" class="d-inline" data-msg="{{ __('app.confirm_delete') }}" onsubmit="return confirm(this.dataset.msg)">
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
    {{ $users->links() }}
</div>
@endsection
