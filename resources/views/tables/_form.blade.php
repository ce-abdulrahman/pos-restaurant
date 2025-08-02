@php
    $old = fn($f, $d='') => old($f, $table->$f ?? $d);
@endphp

<div class="mb-3">
    <label for="name" class="form-label">Name</label>
    <input type="text" name="name" id="name"
           class="form-control @error('name') is-invalid @enderror"
           value="{{ $old('name') }}" required>
    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label for="seats" class="form-label">Seats</label>
    <input type="number" name="seats" id="seats" min="1" max="20"
           class="form-control @error('seats') is-invalid @enderror"
           value="{{ $old('seats', 4) }}" required>
    @error('seats') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label for="status" class="form-label">Status</label>
    <select name="status" id="status"
            class="form-select @error('status') is-invalid @enderror" required>
        @foreach([
            \App\Models\Table::STATUS_FREE     => 'Free',
            \App\Models\Table::STATUS_OCCUPIED => 'Occupied',
            \App\Models\Table::STATUS_RESERVED => 'Reserved'
        ] as $value => $label)
            <option value="{{ $value }}"
                {{ $old('status', \App\Models\Table::STATUS_FREE) === $value ? 'selected' : '' }}>
                {{ $label }}
            </option>
        @endforeach
    </select>
    @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>
