@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between mb-3">
        <h1>Tables</h1>
        <a href="{{ route('tables.create') }}" class="btn btn-primary">New Table</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($tables->count())
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Name</th>
                <th>Seats</th>
                <th>Status</th>
                <th class="text-end">Actions</th>
            </tr>
        </thead>
        <tbody>
        @foreach($tables as $t)
            <tr>
                <td>{{ $t->name }}</td>
                <td>{{ $t->seats }}</td>
                <td>
                    @if($t->status === \App\Models\Table::STATUS_FREE)
                        <span class="badge bg-success">Free</span>
                    @elseif($t->status === \App\Models\Table::STATUS_OCCUPIED)
                        <span class="badge bg-danger">Occupied</span>
                    @else
                        <span class="badge bg-warning text-dark">Reserved</span>
                    @endif
                </td>
                <td class="text-end">
                    <a href="{{ route('tables.edit', $t) }}" class="btn btn-sm btn-secondary">Edit</a>
                    <form action="{{ route('tables.destroy', $t) }}" method="POST" class="d-inline"
                          onsubmit="return confirm('Delete this table?');">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-danger">Delete</button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>

    {{ $tables->links() }}
    @else
        <p>No tables defined. <a href="{{ route('tables.create') }}">Add one now</a>.</p>
    @endif
</div>
@endsection
