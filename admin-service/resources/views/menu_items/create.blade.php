@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Add Menu Item</h3>
    <form method="POST" action="{{ route('menu-items.store') }}">
        @csrf
        @include('menu_items._form')
    </form>
</div>
@endsection