
@extends('layouts.app')

@section('title', 'Edit Product | Shoply')

@section('content')

<div class="mb-4">
    <h2 class="fw-bold mb-1">Edit Product</h2>
    <p class="text-muted mb-0">
        Update the information of {{ $product->name }}.
    </p>
</div>

<div class="page-card">

    <form action="{{ route('products.update', $product) }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf
        @method('PUT')

        <div class="row g-4">

            <!-- Product Name -->
            <div class="col-md-6">
                <label class="form-label fw-semibold">Product Name</label>

                <input type="text"
                       name="name"
                       class="form-control"
                       value="{{ old('name', $product->name) }}">

                @error('name')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <!-- Category -->
            <div class="col-md-6">
                <label class="form-label fw-semibold">Category</label>

                <select name="category_id" class="form-select">

                    <option value="">Select a category</option>

                    @foreach($categories as $category)
                        <option value="{{ $category->id }}"
                            {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach

                </select>

                @error('category_id')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <!-- Price -->
            <div class="col-md-6">
                <label class="form-label fw-semibold">Price (DH)</label>

                <input type="number"
                       name="price"
                       class="form-control"
                       step="0.01"
                       min="0"
                       value="{{ old('price', $product->price) }}">

                @error('price')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <!-- Stock -->
            <div class="col-md-6">
                <label class="form-label fw-semibold">Available Stock</label>

                <input type="number"
                       name="stock"
                       class="form-control"
                       min="0"
                       value="{{ old('stock', $product->stock) }}">

                @error('stock')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <!-- Description -->
            <div class="col-12">
                <label class="form-label fw-semibold">Description</label>

                <textarea name="description"
                          class="form-control"
                          rows="4">{{ old('description', $product->description) }}</textarea>

                @error('description')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <!-- Current Image -->
            <div class="col-12">
                <label class="form-label fw-semibold d-block">
                    Current Product Image
                </label>

                @if($product->image)
                    <img src="{{ asset('storage/' . $product->image) }}"
                         alt="{{ $product->name }}"
                         width="130"
                         height="130"
                         style="object-fit: cover; border-radius: 10px;">
                @else
                    <p class="text-muted">No image uploaded yet.</p>
                @endif
            </div>

            <!-- New Image -->
            <div class="col-12">
                <label class="form-label fw-semibold">
                    Replace Product Image
                </label>

                <input type="file"
                       name="image"
                       class="form-control"
                       accept="image/png,image/jpeg,image/webp">

                <small class="text-muted">
                    Leave empty to keep the current image.
                    Accepted formats: JPG, JPEG, PNG, WEBP. Maximum size: 2 MB.
                </small>

                @error('image')
                    <br>
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

        </div>

        <div class="d-flex justify-content-end gap-2 mt-4">

            <a href="{{ route('products.index') }}"
               class="btn btn-light border px-4">
                Cancel
            </a>

            <button type="submit" class="btn btn-primary px-4">
                <i class="bi bi-check-lg me-2"></i>
                Save Changes
            </button>

        </div>

    </form>

</div>

@endsection
