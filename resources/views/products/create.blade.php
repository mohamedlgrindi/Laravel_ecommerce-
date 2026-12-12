
@extends('layouts.app')

@section('title', 'Add Product | Shoply')

@section('content')

<!-- PAGE HEADER -->
<div class="mb-4">
    <h2 class="fw-bold mb-1">Add New Product</h2>
    <p class="text-muted mb-0">
        Add a new product to your store inventory.
    </p>
</div>

<div class="page-card">

    <form action="{{ route('products.store') }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf

        <div class="row g-4">

            <!-- PRODUCT NAME -->
            <div class="col-md-6">
                <label class="form-label fw-semibold">
                    Product Name
                </label>

                <input type="text"
                       name="name"
                       class="form-control"
                       placeholder="Enter product name"
                       value="{{ old('name') }}">

                @error('name')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <!-- CATEGORY -->
            <div class="col-md-6">
                <label class="form-label fw-semibold">
                    Category
                </label>

                <select name="category_id" class="form-select">
                    <option value="">Select a category</option>

                    @foreach($categories as $category)
                        <option value="{{ $category->id }}"
                            {{ old('category_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>

                @error('category_id')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <!-- PRICE -->
            <div class="col-md-6">
                <label class="form-label fw-semibold">
                    Price (DH)
                </label>

                <input type="number"
                       name="price"
                       class="form-control"
                       placeholder="0.00"
                       step="0.01"
                       min="0"
                       value="{{ old('price') }}">

                @error('price')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <!-- STOCK -->
            <div class="col-md-6">
                <label class="form-label fw-semibold">
                    Available Stock
                </label>

                <input type="number"
                       name="stock"
                       class="form-control"
                       placeholder="Enter quantity"
                       min="0"
                       value="{{ old('stock', 0) }}">

                @error('stock')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <!-- DESCRIPTION -->
            <div class="col-12">
                <label class="form-label fw-semibold">
                    Description
                </label>

                <textarea name="description"
                          class="form-control"
                          rows="4"
                          placeholder="Describe your product...">{{ old('description') }}</textarea>

                @error('description')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <!-- IMAGE -->
            <div class="col-12">
                <label class="form-label fw-semibold">
                    Product Image
                </label>

                <input type="file"
                       name="image"
                       class="form-control"
                       accept="image/png,image/jpeg,image/webp">

                <small class="text-muted">
                    Accepted formats: JPG, JPEG, PNG, WEBP. Maximum size: 2 MB.
                </small>

                @error('image')
                    <br>
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

        </div>

        <!-- BUTTONS -->
        <div class="d-flex justify-content-end gap-2 mt-4">

            <a href="{{ route('products.index') }}"
               class="btn btn-light border px-4">
                Cancel
            </a>

            <button type="submit" class="btn btn-primary px-4">
                <i class="bi bi-plus-lg me-2"></i>
                Create Product
            </button>

        </div>

    </form>

</div>

@endsection
