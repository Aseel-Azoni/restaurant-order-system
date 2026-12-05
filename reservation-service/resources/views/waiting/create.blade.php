@extends('layouts.app')

@section('title', __('messages.waiting.add'))

@section('content')
<h1 class="h4 mb-3">{{ __('messages.waiting.add') }}</h1>

<form method="POST" action="{{ route('waiting-list.store') }}" style="max-width: 520px;">
    @csrf

    <div class="mb-3">
        <label for="customer_name" class="form-label">{{ __('messages.reservations.customer_name') }}</label>
        <input type="text" id="customer_name" name="customer_name" value="{{ old('customer_name') }}"
               class="form-control @error('customer_name') is-invalid @enderror" required>
        @error('customer_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="mb-3">
        <label for="customer_phone" class="form-label">{{ __('messages.reservations.customer_phone') }}</label>
        <input type="text" id="customer_phone" name="customer_phone" value="{{ old('customer_phone') }}"
               dir="ltr" autocomplete="tel"
               class="form-control @error('customer_phone') is-invalid @enderror" required>
        @error('customer_phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="mb-3">
        <label for="guests" class="form-label">{{ __('messages.common.guests') }}</label>
        <input type="number" id="guests" name="guests" min="1" value="{{ old('guests') }}"
               class="form-control @error('guests') is-invalid @enderror" required>
        @error('guests') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>


    <div class="mb-3">
        <label for="reservation_date" class="form-label">{{ __('messages.common.date') }}</label>
        <input type="date" id="reservation_date" name="reservation_date" min="{{ today()->toDateString() }}"
               value="{{ old('reservation_date') }}"
               class="form-control @error('reservation_date') is-invalid @enderror" required>
        @error('reservation_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="row">
        <div class="col mb-3">
            <label for="start_time" class="form-label">{{ __('messages.reservations.start_time') }}</label>
            <input type="time" id="start_time" name="start_time" value="{{ old('start_time') }}"
                   class="form-control @error('start_time') is-invalid @enderror" required>
            @error('start_time') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col mb-3">
            <label for="end_time" class="form-label">{{ __('messages.reservations.end_time') }}</label>
            <input type="time" id="end_time" name="end_time" value="{{ old('end_time') }}"
                   class="form-control @error('end_time') is-invalid @enderror" required>
            @error('end_time') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
    </div>

    <button type="submit" class="btn btn-primary">{{ __('messages.common.save') }}</button>
    <a href="{{ route('waiting-list.index') }}" class="btn btn-link">{{ __('messages.common.cancel') }}</a>
</form>
@endsection