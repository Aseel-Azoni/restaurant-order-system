@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Add Category</h3>
    <form method="POST" action="{{ route('categories.store') }}">
        @csrf
        @include('categories._form')
    </form>
</div>
@endsection