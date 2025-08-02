@php
    // For old() fallback
    $old = fn($field, $default = '') => old($field, $product->$field ?? $default);
@endphp

<div class="row">
    <div class="col-md-6 mb-3">
        <label for="name" class="form-label">Name</label>
        <input type="text" name="name" id="name"
            class="form-control @error('name') is-invalid @enderror"
            value="{{ $old('name') }}" required>
        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label for="category_id" class="form-label">Category</label>
        <select name="category_id" id="category_id"
            class="form-select @error('category_id') is-invalid @enderror" required>
            <option value="">Select category</option>
            @foreach($categories as $cat)
                <option value="{{ $cat->id }}"
                    {{ $old('category_id') == $cat->id ? 'selected' : '' }}>
                    {{ $cat->name }}
                </option>
            @endforeach
        </select>
        @error('category_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label for="price" class="form-label">Price</label>
        <input type="number" step="0.01" name="price"
            class="form-control @error('price') is-invalid @enderror"
            value="{{ $old('price') }}" required>
        @error('price') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label for="cost" class="form-label">Cost</label>
        <input type="number" step="0.01" name="cost"
            class="form-control @error('cost') is-invalid @enderror"
            value="{{ $old('cost') }}" required>
        @error('cost') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-12 mb-3">
        <label for="description" class="form-label">Description</label>
        <textarea name="description" id="description"
            class="form-control @error('description') is-invalid @enderror"
            rows="3">{{ $old('description') }}</textarea>
        @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label for="photo" class="form-label">Photo</label>
        <input type="file" name="photo" id="photo"
            class="form-control @error('photo') is-invalid @enderror">
        @error('photo') <div class="invalid-feedback">{{ $message }}</div> @enderror

        @if(!empty($product?->photo))
            <img src="{{ asset('storage/' . $product->photo) }}"
                 alt="" class="mt-2" width="100">
        @endif
    </div>

    <div class="col-md-6 mb-3">
        <label class="form-check-label d-block" for="is_available">
            <input type="checkbox" name="is_available" id="is_available"
                   class="form-check-input @error('is_available') is-invalid @enderror"
                   value="1" {{ $old('is_available', true) ? 'checked' : '' }}>
            Available
        </label>
        @error('is_available') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
    </div>
</div>
