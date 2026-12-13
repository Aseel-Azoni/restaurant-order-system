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
        <h3>{{ __('app.categories') }}</h3>
        <a href="{{ route('categories.create') }}" class="btn btn-primary">{{ __('app.add_category') }}</a>
    </div>

    <form method="GET" class="d-flex gap-2 mb-3">
        <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="{{ __('app.search_placeholder') }}">
        <button class="btn btn-secondary">{{ __('app.search') }}</button>
    </form>

    <table class="table table-bordered">
        <thead>
            <tr><th>#</th><th>{{ __('app.name_en') }}</th><th>{{ __('app.name_ar') }}</th><th>{{ __('app.items') }}</th><th>{{ __('app.actions') }}</th></tr>
        </thead>
        <tbody>
            @forelse ($categories as $category)
                <tr>
                    <td>{{ $category->id }}</td>
                    <td>{{ $category->name_en }}</td>
                    <td>{{ $category->name_ar }}</td>
                    <td>{{ $category->menu_items_count }}</td>
                    <td>
                        <a href="{{ route('categories.edit', $category) }}" class="btn btn-sm btn-warning">{{ __('app.edit') }}</a>
                        <form method="POST" action="{{ route('categories.destroy', $category) }}" class="d-inline" data-msg="{{ __('app.confirm_delete') }}" onsubmit="return confirm(this.dataset.msg)">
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
    {{ $categories->links() }}
</div>
@endsection
