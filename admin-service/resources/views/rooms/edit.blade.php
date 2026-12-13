@extends('layouts.app')

@section('content')
<div class="container">
    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif
    <h3>{{ __('app.edit_room') }}</h3>
    <form method="POST" action="{{ route('rooms.update', $room['id']) }}">
        @csrf
        @method('PUT')
        @include('rooms._form')
    </form>
</div>
@endsection
