
@extends('layouts.app')

@section('title', 'Product Details | Shoply')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold mb-1">Product Details</h2>
        <p class="text-muted mb-0">
            View complete information about this product.
        </p>
    </div>

    <div class="d-flex gap-2">
        <a href="{{ route('products.index') }}"
           class="btn btn-light border">
            Back to Products
        </a>

        <a href="{{ route('products.edit', $product) }}"
           class="btn btn-primary">
            <i class="bi bi-pencil me-2"></i>
            Edit Product
        </a>
    </div>
</div>

<div class="page-card">

    <div class="row g-4">

        <!-- Product Image -->
        <div class="col-md-5">
            @if($product->image)
                <img src="{{ asset('storage/' . $product->image) }}"
                     alt="{{ $product->name }}"
                     class="img-fluid rounded"
                     style="width: 100%; height: 350px; object-fit: cover;">
            @else
                <div class="bg-light rounded d-flex align-items-center justify-content-center"
                     style="height: 350px;">
                    <i class="bi bi-image display-1 text-secondary"></i>
                </div>
            @endif
        </div>

        <!-- Product Information -->
        <div class="col-md-7">

            <span class="badge bg-primary-subtle text-primary mb-3">
                {{ $product->category->name ?? 'No category' }}
            </span>

            <h3 class="fw-bold mb-3">
                {{ $product->name }}
            </h3>

            <h4 class="text-primary fw-bold mb-4">
                {{ number_format($product->price, 2) }} DH
            </h4>

            <hr>

            <h6 class="fw-bold">Description</h6>

            <p class="text-muted">
                {{ $product->description ?? 'No description available.' }}
            </p>

            <hr>

            <h6 class="fw-bold">Inventory Information</h6>

            <p>
                Available Stock:

                @if($product->stock > 0)
                    <span class="badge bg-success-subtle text-success">
                        {{ $product->stock }} units
                    </span>
                @else
                    <span class="badge bg-danger-subtle text-danger">
                        Out of stock
                    </span>
                @endif
            </p>

            <p class="text-muted">
                Product ID: #{{ $product->id }}
            </p>

            <p class="text-muted">
                Created: {{ $product->created_at->format('d M Y') }}
            </p>

        </div>

    </div>

</div>

@endsection
