<div class="mb-3">
    <label for="number" class="form-label">{{ __('app.table_number') }}</label>
    <input type="number" min="1" id="number" name="number" value="{{ old('number', $table['number'] ?? '') }}" class="form-control @error('number') is-invalid @enderror">
    @error('number') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label for="seats" class="form-label">{{ __('app.seats') }}</label>
    <input type="number" min="1" max="50" id="seats" name="seats" value="{{ old('seats', $table['seats'] ?? '') }}" class="form-control @error('seats') is-invalid @enderror">
    @error('seats') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

@isset($table)
    <div class="mb-3">
        <label for="status" class="form-label">{{ __('app.status') }}</label>
        <select id="status" name="status" class="form-select @error('status') is-invalid @enderror">
            @foreach (['free', 'occupied'] as $st)
                <option value="{{ $st }}" {{ old('status', $table['status'] ?? 'free') === $st ? 'selected' : '' }}>{{ __('app.table_status.' . $st) }}</option>
            @endforeach
        </select>
        @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
@endisset

<button type="submit" class="btn btn-primary">{{ __('app.save') }}</button>
<a href="{{ route('tables.index') }}" class="btn btn-secondary">{{ __('app.cancel') }}</a>
