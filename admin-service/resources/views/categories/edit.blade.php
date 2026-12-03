@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Edit Category</h3>
    <form method="POST" action="{{ route('categories.update', $category) }}">
        @csrf
        @method('PUT')
        @include('categories._form')
    </form>
</div>
@endsection
