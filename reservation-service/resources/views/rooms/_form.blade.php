<div class="mb-3">
    <label for="name" class="form-label">{{ __('messages.common.name') }}</label>
    <input type="text" id="name" name="name" value="{{ old('name', $room->name ?? '') }}"
           class="form-control @error('name') is-invalid @enderror" required>
    @error('name')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="capacity" class="form-label">{{ __('messages.common.capacity') }}</label>
    <input type="number" id="capacity" name="capacity" min="1"
           value="{{ old('capacity', $room->capacity ?? '') }}"
           class="form-control @error('capacity') is-invalid @enderror" required>
    @error('capacity')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="form-check mb-3">
    <input type="hidden" name="is_active" value="0">
    <input type="checkbox" id="is_active" name="is_active" value="1" class="form-check-input"
           @checked(old('is_active', $room->is_active ?? true))>
    <label for="is_active" class="form-check-label">{{ __('messages.rooms.active') }}</label>
</div>