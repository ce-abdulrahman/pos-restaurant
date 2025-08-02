@extends('layouts.app')

@section('content')
<div class="container">
  <div class="d-flex justify-content-between mb-3">
    <h1>Payments</h1>
    <a href="{{ route('payments.create') }}" class="btn btn-primary">New Payment</a>
  </div>

  @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
  @endif

  @if($payments->count())
  <table class="table table-hover">
    <thead>
      <tr>
        <th>#</th>
        <th>Order #</th>
        <th>Table</th>
        <th>Amount</th>
        <th>Method</th>
        <th>Date</th>
      </tr>
    </thead>
    <tbody>
      @foreach($payments as $p)
      <tr>
        <td>{{ $p->id }}</td>
        <td>{{ $p->order_id }}</td>
        <td>{{ $p->order->table->name }}</td>
        <td>${{ number_format($p->amount,2) }}</td>
        <td>{{ ucfirst($p->method) }}</td>
        <td>{{ $p->created_at->format('Y-m-d H:i') }}</td>
      </tr>
      @endforeach
    </tbody>
  </table>

  {{ $payments->links() }}
  @else
    <p>No payments recorded yet. <a href="{{ route('payments.create') }}">Record one now</a>.</p>
  @endif
</div>
@endsection
