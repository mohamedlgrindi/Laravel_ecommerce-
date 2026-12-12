```blade
@extends('layouts.store')

@section('title', $product->name . ' | Shoply')

@section('content')

<div class="container py-5">

    {{-- Success message --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Product details --}}
    <div class="row g-5">

        {{-- Product image --}}
        <div class="col-md-6">

            @if($product->image)
                <img
                    src="{{ asset('storage/' . $product->image) }}"
                    alt="{{ $product->name }}"
                    class="img-fluid rounded shadow-sm w-100"
                    style="max-height: 500px; object-fit: cover;"
                >
            @else
                <div class="bg-light rounded d-flex align-items-center justify-content-center"
                     style="height: 400px;">
                    <span class="text-muted">No image available</span>
                </div>
            @endif

        </div>

        {{-- Product information --}}
        <div class="col-md-6">

            <a href="{{ route('store.products.index') }}"
               class="text-decoration-none text-muted mb-4 d-inline-block">
                <i class="bi bi-arrow-left"></i> Back to Shop
            </a>

            {{-- Category --}}
            <p class="text-muted mb-2">
                {{ $product->category->name ?? 'Uncategorized' }}
            </p>

            {{-- Name --}}
            <h1 class="fw-bold mb-3">
                {{ $product->name }}
            </h1>

            {{-- Price --}}
            <h3 class="text-primary fw-bold mb-4">
                {{ number_format($product->price, 2) }} MAD
            </h3>

            {{-- Description --}}
            <h5 class="fw-semibold">Description</h5>

            <p class="text-muted mb-4">
                {{ $product->description ?? 'No description available.' }}
            </p>

            {{-- Availability --}}
            <div class="mb-4">

                @if($product->stock > 0)
                    <span class="badge bg-success">
                        In Stock ({{ $product->stock }} available)
                    </span>
                @else
                    <span class="badge bg-danger">
                        Out of Stock
                    </span>
                @endif

            </div>

            <hr>

            {{-- Add to Cart --}}
            @if($product->stock > 0)

                <form action="{{ route('cart.store') }}" method="POST">

                    @csrf

                    {{-- Identify which product the customer selected --}}
                    <input
                        type="hidden"
                        name="product_id"
                        value="{{ $product->id }}"
                    >

                    <div class="mb-3" style="max-width: 150px;">

                        <label for="quantity" class="form-label fw-semibold">
                            Quantity
                        </label>

                        <input
                            type="number"
                            id="quantity"
                            name="quantity"
                            class="form-control @error('quantity') is-invalid @enderror"
                            value="{{ old('quantity', 1) }}"
                            min="1"
                            max="{{ $product->stock }}"
                            required
                        >

                        @error('quantity')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                    <button type="submit" class="btn btn-primary btn-lg px-4">
                        <i class="bi bi-cart-plus"></i>
                        Add to Cart
                    </button>

                </form>

            @else

                <button class="btn btn-secondary btn-lg" disabled>
                    Out of Stock
                </button>

            @endif

        </div>

    </div>

</div>

@endsection
```