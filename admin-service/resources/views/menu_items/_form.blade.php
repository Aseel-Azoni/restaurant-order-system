<div class="mb-3">
    <label for="category_id" class="form-label">Category</label>
    <select id="category_id" name="category_id"
            class="form-select @error('category_id') is-invalid @enderror">
        <option value="">-- Select category --</option>
        @foreach ($categories as $category)
            <option value="{{ $category->id }}"
                {{ old('category_id', $menu_item->category_id ?? '') == $category->id ? 'selected' : '' }}>
                {{ $category->name_en }}
            </option>
        @endforeach
    </select>
    @error('category_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label for="name_en" class="form-label">Name (English)</label>
    <input type="text" id="name_en" name="name_en"
           value="{{ old('name_en', $menu_item->name_en ?? '') }}"
           class="form-control @error('name_en') is-invalid @enderror">
    @error('name_en') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label for="name_ar" class="form-label">Name (Arabic)</label>
    <input type="text" id="name_ar" name="name_ar"
           value="{{ old('name_ar', $menu_item->name_ar ?? '') }}"
           class="form-control @error('name_ar') is-invalid @enderror">
    @error('name_ar') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label for="price" class="form-label">Price</label>
    <input type="number" step="0.01" id="price" name="price"
           value="{{ old('price', $menu_item->price ?? '') }}"
           class="form-control @error('price') is-invalid @enderror">
    @error('price') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label for="is_available" class="form-label">Availability</label>
    <select id="is_available" name="is_available"
            class="form-select @error('is_available') is-invalid @enderror">
        <option value="1" {{ old('is_available', $menu_item->is_available ?? 1) == 1 ? 'selected' : '' }}>Available</option>
        <option value="0" {{ old('is_available', $menu_item->is_available ?? 1) == 0 ? 'selected' : '' }}>Not available</option>
    </select>
    @error('is_available') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<button type="submit" class="btn btn-primary">Save</button>
<a href="{{ route('menu-items.index') }}" class="btn btn-secondary">Cancel</a>