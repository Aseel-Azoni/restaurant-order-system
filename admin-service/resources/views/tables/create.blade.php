@extends('layouts.app')

@section('content')
<div class="container">
    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif
    <h3>{{ __('app.add_table') }}</h3>
    <form method="POST" action="{{ route('tables.store') }}">
        @csrf
        @include('tables._form')
    </form>
</div>
@endsection
