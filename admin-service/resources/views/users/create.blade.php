@extends('layouts.app')

@section('content')
<div class="container">
    <h3>{{ __('app.add_user') }}</h3>
    <form method="POST" action="{{ route('users.store') }}">
        @csrf
        @include('users._form')
    </form>
</div>
@endsection
