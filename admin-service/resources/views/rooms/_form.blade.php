<div class="mb-3">
    <label for="name" class="form-label">{{ __('app.room_name') }}</label>
    <input type="text" id="name" name="name" value="{{ old('name', $room['name'] ?? '') }}" class="form-control @error('name') is-invalid @enderror">
    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label for="capacity" class="form-label">{{ __('app.capacity') }}</label>
    <input type="number" min="1" max="500" id="capacity" name="capacity" value="{{ old('capacity', $room['capacity'] ?? '') }}" class="form-control @error('capacity') is-invalid @enderror">
    @error('capacity') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="form-check mb-3">
    <input type="checkbox" id="is_active" name="is_active" value="1" class="form-check-input"
           {{ old('is_active', $room['is_active'] ?? true) ? 'checked' : '' }}>
    <label for="is_active" class="form-check-label">{{ __('app.active') }}</label>
</div>

<button type="submit" class="btn btn-primary">{{ __('app.save') }}</button>
<a href="{{ route('rooms.index') }}" class="btn btn-secondary">{{ __('app.cancel') }}</a>
