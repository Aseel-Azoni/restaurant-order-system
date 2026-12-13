<div class="mb-3">
    <label for="name_en" class="form-label">{{ __('app.name_english') }}</label>
    <input type="text" id="name_en" name="name_en" value="{{ old('name_en', $category->name_en ?? '') }}" class="form-control @error('name_en') is-invalid @enderror">
    @error('name_en') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>
<div class="mb-3">
    <label for="name_ar" class="form-label">{{ __('app.name_arabic') }}</label>
    <input type="text" id="name_ar" name="name_ar" value="{{ old('name_ar', $category->name_ar ?? '') }}" class="form-control @error('name_ar') is-invalid @enderror">
    @error('name_ar') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>
<button type="submit" class="btn btn-primary">{{ __('app.save') }}</button>
<a href="{{ route('categories.index') }}" class="btn btn-secondary">{{ __('app.cancel') }}</a>
