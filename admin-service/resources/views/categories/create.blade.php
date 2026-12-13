@extends('layouts.app')

@section('content')
<div class="container">
    <h3>{{ __('app.add_category') }}</h3>
    <form method="POST" action="{{ route('categories.store') }}">
        @csrf
        @include('categories._form')
    </form>
</div>
@endsection
