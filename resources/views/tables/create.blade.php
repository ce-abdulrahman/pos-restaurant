@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Create Table</h1>

    <form action="{{ route('tables.store') }}" method="POST">
        @csrf

        @include('tables._form', ['table' => null])

        <button class="btn btn-success">Save Table</button>
        <a href="{{ route('tables.index') }}" class="btn btn-link">Cancel</a>
    </form>
</div>
@endsection
