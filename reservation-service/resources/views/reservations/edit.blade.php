@extends('layouts.app')

@section('title', __('messages.reservations.edit_title'))

@section('content')
<h1 class="h4 mb-3">{{ __('messages.reservations.edit_title') }}</h1>

<form method="POST" action="{{ route('reservations.update', $reservation) }}" style="max-width: 520px;">
    @csrf
    @method('PUT')
    @include('reservations._form')
    <button type="submit" class="btn btn-primary">{{ __('messages.common.update') }}</button>
    <a href="{{ route('reservations.index') }}" class="btn btn-link">{{ __('messages.common.cancel') }}</a>
</form>
@endsection