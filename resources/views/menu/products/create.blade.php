@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Create Product</h1>

    <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        @include('menu.products._form', ['product' => null])

        <button class="btn btn-success">Save Product</button>
        <a href="{{ route('products.index') }}" class="btn btn-link">Cancel</a>
    </form>
</div>
@endsection
