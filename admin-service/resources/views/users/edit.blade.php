@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Edit User</h3>
    <form method="POST" action="{{ route('users.update', $user) }}">
        @csrf
        @method('PUT')
        @include('users._form')
    </form>
</div>
@endsection