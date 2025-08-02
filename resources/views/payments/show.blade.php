@extends('layouts.app')

@section('content')
<div class="container">
  <h1>Payment #{{ $payment->id }}</h1>

  <p><strong>Order:</strong> #{{ $payment->order_id }} (Table {{ $payment->order->table->name }})</p>
  <p><strong>Amount:</strong> ${{ number_format($payment->amount,2) }}</p>
  <p><strong>Method:</strong> {{ ucfirst($payment->method) }}</p>
  <p><strong>Date:</strong> {{ $payment->created_at->format('Y-m-d H:i') }}</p>

  <a href="{{ route('payments.index') }}" class="btn btn-link">Back to Payments</a>
</div>
@endsection
