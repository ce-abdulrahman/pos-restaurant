@extends('layouts.app')

@section('content')
<div class="container">
  <h1>New Order</h1>

  <form action="{{ route('orders.store') }}" method="POST">
    @csrf

    <div class="mb-3">
      <label for="table_id" class="form-label">Table</label>
      <select name="table_id" id="table_id" class="form-select @error('table_id') is-invalid @enderror" required>
        <option value="">Choose a free table</option>
        @foreach($tables as $t)
          <option value="{{ $t->id }}" {{ old('table_id')==$t->id ? 'selected':'' }}>
            {{ $t->name }} (seats: {{ $t->seats }})
          </option>
        @endforeach
      </select>
      @error('table_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <h4 class="mt-4">Items</h4>
    <div id="items-container">
      @if(old('items'))
        @foreach(old('items') as $i => $oldItem)
          @include('orders._item_row', ['index' => $i, 'old' => $oldItem])
        @endforeach
      @else
        @include('orders._item_row', ['index' => 0, 'old' => []])
      @endif
    </div>

    <button type="button" class="btn btn-sm btn-secondary" id="add-item">Add Item</button>

    <div class="mt-4">
      <button class="btn btn-success">Place Order</button>
      <a href="{{ route('orders.index') }}" class="btn btn-link">Cancel</a>
    </div>
  </form>
</div>

{{-- Item row template --}}
<template id="item-row-template">
  @include('orders._item_row', ['index' => '__INDEX__', 'old' => []])
</template>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', ()=> {
  let container = document.getElementById('items-container');
  let template  = document.getElementById('item-row-template').innerHTML;
  let idx = container.children.length;

  document.getElementById('add-item').addEventListener('click', ()=>{
    let html = template.replace(/__INDEX__/g, idx);
    container.insertAdjacentHTML('beforeend', html);
    idx++;
  });
});
</script>
@endpush
@endsection
