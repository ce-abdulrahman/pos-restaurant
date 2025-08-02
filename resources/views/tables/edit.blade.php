@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Edit Table</h1>

    <form action="{{ route('tables.update', $table) }}" method="POST">
        @csrf @method('PUT')

        @include('tables._form', ['table' => $table])

        <button class="btn btn-primary">Update Table</button>
        <a href="{{ route('tables.index') }}" class="btn btn-link">Cancel</a>
    </form>
</div>
@endsection
