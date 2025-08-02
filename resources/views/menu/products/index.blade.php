@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between mb-3">
        <h1>Products</h1>
        <a href="{{ route('products.create') }}" class="btn btn-primary">New Product</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($products->count())
    <table class="table table-hover">
        <thead>
            <tr>
                <th>Photo</th>
                <th>Name</th>
                <th>Category</th>
                <th class="text-end">Price</th>
                <th class="text-center">Available</th>
                <th class="text-end">Actions</th>
            </tr>
        </thead>
        <tbody>
        @foreach($products as $p)
            <tr>
                <td>
                    @if($p->photo)
                        <img src="{{ asset('storage/' . $p->photo) }}" alt="" width="50">
                    @else
                        —
                    @endif
                </td>
                <td>{{ $p->name }}</td>
                <td>{{ $p->category->name }}</td>
                <td class="text-end">${{ number_format($p->price,2) }}</td>
                <td class="text-center">
                    {!! $p->is_available
                        ? '<span class="badge bg-success">Yes</span>'
                        : '<span class="badge bg-danger">No</span>' !!}
                </td>
                <td class="text-end">
                    <a href="{{ route('products.edit', $p) }}" class="btn btn-sm btn-secondary">Edit</a>
                    <form action="{{ route('products.destroy', $p) }}" method="POST" class="d-inline"
                          onsubmit="return confirm('Delete this product?');">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-danger">Delete</button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>

    {{ $products->links() }}
    @else
        <p>No products yet. <a href="{{ route('products.create') }}">Add one now</a>.</p>
    @endif
</div>
@endsection
