@extends('layouts.app')

@section('content')
<div class="container">
    <h3>{{ __('app.edit_menu_item') }}</h3>
    <form method="POST" action="{{ route('menu-items.update', $menu_item) }}">
        @csrf
        @method('PUT')
        @include('menu_items._form')
    </form>
</div>
@endsection
