@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Add User</h3>
    <form method="POST" action="{{ route('users.store') }}">
        @csrf
        @include('users._form')
    </form>
</div>
@endsection