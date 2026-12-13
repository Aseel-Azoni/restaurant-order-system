@if (! empty($tablesError))
    <div class="alert alert-warning" role="alert">{{ $tablesError }}</div>
@endif

<div class="mb-3">
    <label for="customer_name" class="form-label">{{ __('messages.reservations.customer_name') }}</label>
    <input type="text" id="customer_name" name="customer_name"
           value="{{ old('customer_name', $reservation->customer_name ?? '') }}"
           class="form-control @error('customer_name') is-invalid @enderror" required>
    @error('customer_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label for="customer_phone" class="form-label">{{ __('messages.reservations.customer_phone') }}</label>
    <input type="text" id="customer_phone" name="customer_phone" dir="ltr" autocomplete="tel"
           value="{{ old('customer_phone', $reservation->customer_phone ?? '') }}"
           class="form-control @error('customer_phone') is-invalid @enderror" required>
    @error('customer_phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label for="room_id" class="form-label">{{ __('messages.reservations.room') }}</label>
    <select id="room_id" name="room_id" class="form-select @error('room_id') is-invalid @enderror">
        <option value="">{{ __('messages.reservations.select_room') }}</option>
        @foreach ($rooms as $room)
            <option value="{{ $room->id }}" @selected(old('room_id', $reservation->room_id ?? request('room_id')) == $room->id)>
                {{ __('messages.reservations.room_option', ['name' => $room->name, 'capacity' => $room->capacity]) }}
            </option>
        @endforeach
    </select>
    @error('room_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label for="table_id" class="form-label">{{ __('messages.reservations.table') }}</label>
    <select id="table_id" name="table_id" class="form-select @error('table_id') is-invalid @enderror"
            aria-describedby="target-hint">
        <option value="">{{ __('messages.reservations.select_table') }}</option>
        @foreach ($tables ?? [] as $table)
            <option value="{{ $table['id'] }}" @selected(old('table_id', $reservation->table_id ?? request('table_id')) == $table['id'])>
                {{ __('messages.reservations.table_option', ['number' => $table['number'], 'seats' => $table['seats']]) }}
            </option>
        @endforeach
    </select>
    @error('table_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
    <div id="target-hint" class="form-text">{{ __('messages.reservations.choose_one') }}</div>
</div>

<div class="mb-3">
    <label for="guests" class="form-label">{{ __('messages.common.guests') }}</label>
    <input type="number" id="guests" name="guests" min="1"

           value="{{ old('guests', $reservation->guests ?? '') }}"
           class="form-control @error('guests') is-invalid @enderror" required>
    @error('guests') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label for="reservation_date" class="form-label">{{ __('messages.common.date') }}</label>
    <input type="date" id="reservation_date" name="reservation_date" min="{{ today()->toDateString() }}"
           value="{{ old('reservation_date', isset($reservation) ? $reservation->reservation_date->format('Y-m-d') : request('reservation_date')) }}"
           class="form-control @error('reservation_date') is-invalid @enderror" required>
    @error('reservation_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="row">
    <div class="col mb-3">
        <label for="start_time" class="form-label">{{ __('messages.reservations.start_time') }}</label>
        <input type="time" id="start_time" name="start_time"
               value="{{ old('start_time', isset($reservation) ? substr($reservation->start_time, 0, 5) : request('start_time')) }}"
               class="form-control @error('start_time') is-invalid @enderror" required>
        @error('start_time') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col mb-3">
        <label for="end_time" class="form-label">{{ __('messages.reservations.end_time') }}</label>
        <input type="time" id="end_time" name="end_time"
               value="{{ old('end_time', isset($reservation) ? substr($reservation->end_time, 0, 5) : request('end_time')) }}"
               class="form-control @error('end_time') is-invalid @enderror" required>
        @error('end_time') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>