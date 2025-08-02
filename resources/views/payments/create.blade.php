@extends('layouts.app')

@section('content')
<div class="container">
  <h1>New Payment</h1>

  <form action="{{ route('payments.store') }}" method="POST">
    @csrf

    <div class="mb-3">
      <label for="order_id" class="form-label">Order</label>
      <select name="order_id" id="order_id"
              class="form-select @error('order_id') is-invalid @enderror" required>
        <option value="">Select open order</option>
        @foreach($orders as $o)
          <option value="{{ $o->id }}"
            {{ old('order_id') == $o->id ? 'selected' : '' }}>
            #{{ $o->id }} — Table {{ $o->table->name }} — ${{ number_format($o->total,2) }}
          </option>
        @endforeach
      </select>
      @error('order_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="mb-3">
      <label for="amount" class="form-label">Amount</label>
      <input type="number" step="0.01" name="amount" id="amount"
             class="form-control @error('amount') is-invalid @enderror"
             value="{{ old('amount') }}" required>
      @error('amount')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="mb-3">
      <label for="method" class="form-label">Method</label>
      <select name="method" id="method"
              class="form-select @error('method') is-invalid @enderror" required>
        <option value="cash" {{ old('method')=='cash'?'selected':'' }}>Cash</option>
        <option value="card" {{ old('method')=='card'?'selected':'' }}>Card</option>
      </select>
      @error('method')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <button class="btn btn-success">Record Payment</button>
    <a href="{{ route('payments.index') }}" class="btn btn-link">Cancel</a>
  </form>
</div>
@endsection
