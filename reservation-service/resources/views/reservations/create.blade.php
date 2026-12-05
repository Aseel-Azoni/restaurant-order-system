@extends('layouts.app')

@section('title', __('messages.reservations.new'))

@section('content')
<h1 class="h4 mb-3">{{ __('messages.reservations.new') }}</h1>

<form method="POST" action="{{ route('reservations.store') }}" style="max-width: 520px;">
    @csrf
    @include('reservations._form')
    <button type="submit" class="btn btn-primary">{{ __('messages.common.save') }}</button>
    <a href="{{ route('reservations.index') }}" class="btn btn-link">{{ __('messages.common.cancel') }}</a>
</form>

<p class="mt-3 text-muted">
    {{ __('messages.waiting.hint') }}
    <a href="{{ route('waiting-list.create') }}">{{ __('messages.waiting.add') }}</a>
</p>
@endsection