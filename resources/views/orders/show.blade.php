@extends('layouts.app')

@section('content')
<div class="container">
  <h1>Order #{{ $order->id }}</h1>
  <p><strong>Table:</strong> {{ $order->table->name }}</p>
  <p><strong>Status:</strong> {{ ucfirst($order->status) }}</p>
  <p><strong>Placed:</strong> {{ $order->created_at->format('Y-m-d H:i') }}</p>

  <table class="table table-bordered mt-3">
    <thead>
      <tr>
        <th>Product</th><th>Qty</th><th>Unit Price</th><th>Line Total</th><th>Note</th>
      </tr>
    </thead>
    <tbody>
      @foreach($order->items as $item)
      <tr>
        <td>{{ $item->product->name }}</td>
        <td>{{ $item->quantity }}</td>
        <td>${{ number_format($item->unit_price,2) }}</td>
        <td>${{ number_format($item->unit_price * $item->quantity,2) }}</td>
        <td>{{ $item->note }}</td>
      </tr>
      @endforeach
    </tbody>
    <tfoot>
      <tr>
        <th colspan="3" class="text-end">Subtotal</th>
        <td colspan="2">${{ number_format($order->subtotal,2) }}</td>
      </tr>
      <tr>
        <th colspan="3" class="text-end">Tax</th>
        <td colspan="2">${{ number_format($order->tax,2) }}</td>
      </tr>
      <tr>
        <th colspan="3" class="text-end">Total</th>
        <td colspan="2"><strong>${{ number_format($order->total,2) }}</strong></td>
      </tr>
    </tfoot>
  </table>

  <a href="{{ route('orders.index') }}" class="btn btn-link">Back to Orders</a>
</div>
@endsection
