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
        <h3>{{ __('app.menu_items') }}</h3>
        <a href="{{ route('menu-items.create') }}" class="btn btn-primary">{{ __('app.add_menu_item') }}</a>
    </div>

    <form method="GET" class="row g-2 mb-3">
        <div class="col-md-5"><input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="{{ __('app.search_placeholder') }}"></div>
        <div class="col-md-4">
            <select name="category_id" class="form-select">
                <option value="">{{ __('app.all_categories') }}</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3"><button class="btn btn-secondary w-100">{{ __('app.filter') }}</button></div>
    </form>

    <table class="table table-bordered">
        <thead>
            <tr><th>#</th><th>{{ __('app.name_en') }}</th><th>{{ __('app.name_ar') }}</th><th>{{ __('app.category') }}</th><th>{{ __('app.price') }}</th><th>{{ __('app.availability') }}</th><th>{{ __('app.actions') }}</th></tr>
        </thead>
        <tbody>
            @forelse ($items as $item)
                <tr>
                    <td>{{ $item->id }}</td>
                    <td>{{ $item->name_en }}</td>
                    <td>{{ $item->name_ar }}</td>
                    <td>{{ $item->category->name }}</td>
                    <td>{{ number_format($item->price, 2) }}</td>
                    <td>
                        @if ($item->is_available)
                            <span class="badge bg-success">{{ __('app.available') }}</span>
                        @else
                            <span class="badge bg-secondary">{{ __('app.not_available') }}</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('menu-items.edit', $item) }}" class="btn btn-sm btn-warning">{{ __('app.edit') }}</a>
                        <form method="POST" action="{{ route('menu-items.destroy', $item) }}" class="d-inline" data-msg="{{ __('app.confirm_delete') }}" onsubmit="return confirm(this.dataset.msg)">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger">{{ __('app.delete') }}</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center">{{ __('app.no_results') }}</td></tr>
            @endforelse
        </tbody>
    </table>
    {{ $items->links() }}
</div>
@endsection
