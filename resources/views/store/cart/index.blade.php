@extends('layouts.store')

@section('title', 'My Cart | Shoply')

@section('content')

<div class="container py-5">

    <h1 class="fw-bold mb-4">My Shopping Cart</h1>

    {{-- Success message --}}
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($cart && $cart->cartItems->isNotEmpty())

        <div class="row g-4">

            {{-- Cart products --}}
            <div class="col-lg-8">

                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4">

                        @foreach($cart->cartItems as $item)

                            <div class="row align-items-center g-3 py-3">

                                {{-- Image --}}
                                <div class="col-4 col-md-2">
                                    @if($item->product->image)
                                        <img
                                            src="{{ asset('storage/' . $item->product->image) }}"
                                            alt="{{ $item->product->name }}"
                                            class="img-fluid rounded"
                                            style="width: 100px; height: 90px; object-fit: cover;"
                                        >
                                    @else
                                        <div class="bg-light rounded text-center p-3">
                                            No image
                                        </div>
                                    @endif
                                </div>

                                {{-- Product information --}}
                                <div class="col-8 col-md-3">
                                    <h5 class="fw-semibold mb-2">
                                        {{ $item->product->name }}
                                    </h5>

                                    <p class="text-muted mb-0">
                                        {{ number_format($item->product->price, 2) }} MAD
                                    </p>
                                </div>

                                {{-- Update quantity --}}
                                <div class="col-6 col-md-4">

                                    <form
                                        action="{{ route('cart.update', $item) }}"
                                        method="POST"
                                    >
                                        @csrf
                                        @method('PATCH')

                                        <label class="form-label text-muted small">
                                            Quantity
                                        </label>

                                        <div class="d-flex gap-2">

                                            <input
                                                type="number"
                                                name="quantity"
                                                value="{{ $item->quantity }}"
                                                min="1"
                                                max="{{ $item->product->stock }}"
                                                class="form-control"
                                                style="width: 85px; color: #212529;"
                                                required
                                            >

                                            <button
                                                type="submit"
                                                class="btn btn-outline-primary"
                                            >
                                                Update
                                            </button>

                                        </div>

                                        @error('quantity')
                                            <small class="text-danger">
                                                {{ $message }}
                                            </small>
                                        @enderror

                                    </form>

                                </div>

                                {{-- Subtotal and remove --}}
                                <div class="col-6 col-md-3 text-md-end">

                                    <span class="text-muted small">
                                        Subtotal
                                    </span>

                                    <p class="fw-bold mb-2">
                                        {{ number_format($item->quantity * $item->product->price, 2) }}
                                        MAD
                                    </p>

                                    <form
                                        action="{{ route('cart.destroy', $item) }}"
                                        method="POST"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="btn btn-sm btn-outline-danger"
                                        >
                                            Remove
                                        </button>

                                    </form>

                                </div>

                            </div>

                            @if(!$loop->last)
                                <hr>
                            @endif

                        @endforeach

                    </div>
                </div>

            </div>

            {{-- Order summary --}}
            <div class="col-lg-4">

                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4">

                        <h4 class="fw-bold mb-4">Order Summary</h4>

                        <div class="d-flex justify-content-between mb-3">
                            <span class="text-muted">Subtotal</span>

                            <span>
                                {{ number_format($cart->getTotalPrice(), 2) }} MAD
                            </span>
                        </div>

                        <hr>

                        <div class="d-flex justify-content-between mb-4">
                            <span class="fw-bold">Total</span>

                            <span class="fw-bold text-primary fs-5">
                                {{ number_format($cart->getTotalPrice(), 2) }} MAD
                            </span>
                        </div>

                       <form action="{{ route('checkout') }}" method="POST">
    @csrf

    <button type="submit" class="btn btn-primary btn-lg w-100">
        Proceed to Checkout
    </button>
</form>

                        <p class="text-muted small text-center mt-3 mb-0">
                            Checkout will be implemented next.
                        </p>

                    </div>
                </div>

            </div>

        </div>

    @else

        {{-- Empty cart --}}
        <div class="text-center py-5">

            <h3 class="fw-semibold mb-3">
                Your cart is empty
            </h3>

            <p class="text-muted mb-4">
                You haven't added any products to your cart yet.
            </p>

            <a
                href="{{ route('store.products.index') }}"
                class="btn btn-primary btn-lg"
            >
                Continue Shopping
            </a>

        </div>

    @endif

</div>

@endsection