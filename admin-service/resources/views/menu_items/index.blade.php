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
        <h3>Menu Items</h3>
        <a href="{{ route('menu-items.create') }}" class="btn btn-primary">Add Menu Item</a>
    </div>

    <form method="GET" class="row g-2 mb-3">
        <div class="col-md-5">
            <input type="text" name="search" value="{{ request('search') }}"
                   class="form-control" placeholder="Search...">
        </div>
        <div class="col-md-4">
            <select name="category_id" class="form-select">
                <option value="">All categories</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}"
                        {{ request('category_id') == $category->id ? 'selected' : '' }}>
                        {{ $category->name_en }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <button class="btn btn-secondary w-100">Filter</button>
        </div>
    </form>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>#</th><th>Name (EN)</th><th>Name (AR)</th><th>Category</th>
                <th>Price</th><th>Status</th><th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($items as $item)
                <tr>
                    <td>{{ $item->id }}</td>
                    <td>{{ $item->name_en }}</td>
                    <td>{{ $item->name_ar }}</td>
                    <td>{{ $item->category->name_en }}</td>
                    <td>{{ number_format($item->price, 2) }}</td>
                    <td>
                        @if ($item->is_available)
                            <span class="badge bg-success">Available</span>
                        @else
                            <span class="badge bg-secondary">Not available</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('menu-items.edit', $item) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form method="POST" action="{{ route('menu-items.destroy', $item) }}"
                              class="d-inline" onsubmit="return confirm('Delete this item?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center">No menu items found.</td></tr>
            @endforelse
        </tbody>
    </table>

    {{ $items->links() }}
</div>
@endsection