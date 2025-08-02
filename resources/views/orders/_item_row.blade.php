<div class="row mb-2 align-items-end">
  <div class="col-md-5">
    <label class="form-label">Product</label>
    <select name="items[{{ $index }}][product_id]"
            class="form-select @error("items.{$index}.product_id") is-invalid @enderror" required>
      <option value="">-- choose product --</option>
      @foreach($products as $p)
        <option value="{{ $p->id }}"
          {{ (old("items.{$index}.product_id") == $p->id) ? 'selected' : '' }}>
          {{ $p->name }} (${{ number_format($p->price,2) }})
        </option>
      @endforeach
    </select>
    @error("items.{$index}.product_id")
      <div class="invalid-feedback">{{ $message }}</div>
    @enderror
  </div>

  <div class="col-md-2">
    <label class="form-label">Qty</label>
    <input type="number" name="items[{{ $index }}][quantity]" min="1" value="{{ $old['quantity'] ?? 1 }}"
           class="form-control @error("items.{$index}.quantity") is-invalid @enderror" required>
    @error("items.{$index}.quantity")
      <div class="invalid-feedback">{{ $message }}</div>
    @enderror
  </div>

  <div class="col-md-4">
    <label class="form-label">Note</label>
    <input type="text" name="items[{{ $index }}][note]"
           class="form-control @error("items.{$index}.note") is-invalid @enderror"
           value="{{ $old['note'] ?? '' }}">
    @error("items.{$index}.note")
      <div class="invalid-feedback">{{ $message }}</div>
    @enderror
  </div>

  <div class="col-md-1 text-end">
    <button type="button" class="btn btn-danger btn-sm remove-item" title="Remove">
      &times;
    </button>
  </div>
</div>

@push('scripts')
<script>
document.addEventListener('click', e => {
  if (e.target.matches('.remove-item')) {
    e.target.closest('.row').remove();
  }
});
</script>
@endpush
