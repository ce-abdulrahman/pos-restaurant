@extends('layouts.app')

@section('content')
<div class="container">
  <div class="d-flex justify-content-between mb-3">
    <h1>Orders</h1>
    <a href="{{ route('orders.create') }}" class="btn btn-primary">New Order</a>
  </div>

  @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
  @endif

  @if($orders->count())
  <table class="table table-hover">
    <thead>
      <tr>
        <th>#</th>
        <th>Table</th>
        <th>Total</th>
        <th>Status</th>
        <th>Placed</th>
        <th class="text-end">Actions</th>
      </tr>
    </thead>
    <tbody>
      @foreach($orders as $o)
      <tr>
        <td>{{ $o->id }}</td>
        <td>{{ $o->table->name }}</td>
        <td>${{ number_format($o->total,2) }}</td>
        <td>
          <span class="badge
            {{ $o->status === 'open'      ? 'bg-info'    : '' }}
            {{ $o->status === 'completed' ? 'bg-success' : '' }}
            {{ $o->status === 'cancelled' ? 'bg-danger'  : '' }}">
            {{ ucfirst($o->status) }}
          </span>
        </td>
        <td>{{ $o->created_at->format('Y-m-d H:i') }}</td>
        <td class="text-end">
          <a href="{{ route('orders.show', $o) }}" class="btn btn-sm btn-secondary">View</a>
          @if($o->status === \App\Models\Order::STATUS_OPEN)
            <form action="{{ route('orders.destroy', $o) }}" method="POST" class="d-inline"
                  onsubmit="return confirm('Cancel this order?');">
              @csrf @method('DELETE')
              <button class="btn btn-sm btn-danger">Cancel</button>
            </form>
          @endif
        </td>
      </tr>
      @endforeach
    </tbody>
  </table>

  {{ $orders->links() }}
  @else
    <p>No orders yet. <a href="{{ route('orders.create') }}">Place one now</a>.</p>
  @endif
</div>
@endsection
