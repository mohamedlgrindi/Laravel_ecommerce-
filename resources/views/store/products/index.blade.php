
@extends('layouts.store')

@section('title', 'Shop - Shoply')

@section('content')

    <!-- Page heading -->
    <div class="mb-4">
        <h1 class="fw-bold">Discover Our Products</h1>
        <p class="text-muted">
            Find the products you love at great prices.
        </p>
    </div>

    <!-- Products grid -->
    <div class="row g-4">

        @forelse($products as $product)

            <div class="col-12 col-sm-6 col-lg-4 col-xl-3">

                <div class="card h-100 border-0 shadow-sm">

                    <!-- Product image -->
                    @if($product->image)

                        <img
                            src="{{ asset('storage/' . $product->image) }}"
                            class="card-img-top"
                            alt="{{ $product->name }}"
                            style="height: 220px; object-fit: cover;"
                        >

                    @else

                        <div class="bg-light d-flex justify-content-center align-items-center"
                             style="height: 220px;">
                            <span class="text-muted">No image available</span>
                        </div>

                    @endif

                    <!-- Product information -->
                    <div class="card-body d-flex flex-column">

                        <small class="text-muted mb-2">
                            {{ $product->category->name ?? 'Uncategorized' }}
                        </small>

                        <h5 class="card-title fw-bold">
                            {{ $product->name }}
                        </h5>

                        <p class="text-muted small">
                            {{ Str::limit($product->description, 75) }}
                        </p>

                        <div class="mt-auto">

                            <h5 class="fw-bold text-primary">
                                ${{ number_format($product->price, 2) }}
                            </h5>

                            <a href="{{ route('store.products.show', $product) }}"
                               class="btn btn-dark w-100 mt-2">
                                View Details
                            </a>

                        </div>

                    </div>

                </div>

            </div>

        @empty

            <div class="col-12 text-center py-5">

                <h4>No products available</h4>

                <p class="text-muted">
                    Please check back later. We are adding new products!
                </p>

            </div>

        @endforelse

    </div>

@endsection
