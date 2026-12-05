@extends('layouts.app')

@section('title', __('messages.rooms.edit_title'))

@section('content')
<h1 class="h4 mb-3">{{ __('messages.rooms.edit_title') }}</h1>

<form method="POST" action="{{ route('rooms.update', $room) }}" style="max-width: 480px;">
    @csrf
    @method('PUT')
    @include('rooms._form')
    <button type="submit" class="btn btn-primary">{{ __('messages.common.update') }}</button>
    <a href="{{ route('rooms.index') }}" class="btn btn-link">{{ __('messages.common.cancel') }}</a>
</form>
@endsection