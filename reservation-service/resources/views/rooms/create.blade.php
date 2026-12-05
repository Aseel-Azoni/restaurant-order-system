@extends('layouts.app')

@section('title', __('messages.rooms.add'))

@section('content')
<h1 class="h4 mb-3">{{ __('messages.rooms.add') }}</h1>

<form method="POST" action="{{ route('rooms.store') }}" style="max-width: 480px;">
    @csrf
    @include('rooms._form')
    <button type="submit" class="btn btn-primary">{{ __('messages.common.save') }}</button>
    <a href="{{ route('rooms.index') }}" class="btn btn-link">{{ __('messages.common.cancel') }}</a>
</form>
@endsection