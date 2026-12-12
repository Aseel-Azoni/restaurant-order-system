@extends('layouts.app')

@section('content')
<div class="container">
    <h3>{{ __('app.add_menu_item') }}</h3>
    <form method="POST" action="{{ route('menu-items.store') }}">
        @csrf
        @include('menu_items._form')
    </form>
</div>
@endsection
