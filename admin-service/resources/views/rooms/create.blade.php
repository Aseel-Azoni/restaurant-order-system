@extends('layouts.app')

@section('content')
<div class="container">
    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif
    <h3>{{ __('app.add_room') }}</h3>
    <form method="POST" action="{{ route('rooms.store') }}">
        @csrf
        @include('rooms._form')
    </form>
</div>
@endsection
