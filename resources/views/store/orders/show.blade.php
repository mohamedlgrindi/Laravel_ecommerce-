
@extends('layouts.store')

@section('title', 'Order Confirmation | Shoply')

@section('content')

<div class="container py-5">

    {{-- Success message --}}
    @if(session('success'))
        <div class="alert alert-success">
            <i class="bi bi-check-circle-fill me-2"></i>
            {{ session('success') }}
        </div>
    @endif

    {{-- Confirmation heading --}}
    <div class="text-center mb-5">

        <div class="mb-3">
            <i class="bi bi-check-circle-fill text-success"
               style="font-size: 65px;"></i>
        </div>

        <h1 class="fw-bold">Thank You for Your Order!</h1>

        <p class="text-muted">
            Your order has been successfully placed.
        </p>

    </div>

    <div class="row justify-content-center">

        <div class="col-lg-9">

            <div class="card border-0 shadow-sm mb-4">

                <div class="card-body p-4">

                    {{-- Order information --}}
                    <div class="d-flex justify-content-between flex-wrap mb-4">

                        <div>
                            <span class="text-muted small">Order Number</span>
                            <h5 class="fw-bold">
                                #{{ $order->id }}
                            </h5>
                        </div>

                        <div>
                            <span class="text-muted small">Order Date</span>
                            <h5 class="fw-bold">
                                {{ $order->created_at->format('d M Y') }}
                            </h5>
                        </div>

                        <div>
                            <span class="text-muted small">Status</span>
                            <div>
                                <span class="badge bg-warning text-dark">
                                    {{ ucfirst($order->status) }}
                                </span>
                            </div>
                        </div>

                    </div>

                    <hr>

                    {{-- Purchased products --}}
                    <h5 class="fw-bold mb-4">Order Items</h5>

                    @foreach($order->orderItems as $item)

                        <div class="row align-items-center mb-3">

                            {{-- Product image --}}
                            <div class="col-3 col-md-2">

                                @if($item->product->image)
                                    <img
                                        src="{{ asset('storage/' . $item->product->image) }}"
                                        alt="{{ $item->product->name }}"
                                        class="img-fluid rounded"
                                        style="height: 75px; width: 75px; object-fit: cover;"
                                    >
                                @else
                                    <div class="bg-light rounded p-3">
                                        No image
                                    </div>
                                @endif

                            </div>

                            {{-- Product name and price --}}
                            <div class="col-5 col-md-6">

                                <h6 class="fw-semibold mb-1">
                                    {{ $item->product->name }}
                                </h6>

                                <span class="text-muted small">
                                    {{ number_format($item->price, 2) }} MAD
                                    × {{ $item->quantity }}
                                </span>

                            </div>

                            {{-- Subtotal --}}
                            <div class="col-4 text-end">

                                <strong>
                                    {{ number_format($item->price * $item->quantity, 2) }}
                                    MAD
                                </strong>

                            </div>

                        </div>

                        @if(!$loop->last)
                            <hr>
                        @endif

                    @endforeach

                    <hr>

                    {{-- Final total --}}
                    <div class="d-flex justify-content-between align-items-center">

                        <h5 class="fw-bold mb-0">Total</h5>

                        <h4 class="fw-bold text-primary mb-0">
                            {{ number_format($order->total, 2) }} MAD
                        </h4>

                    </div>

                </div>

            </div>

            {{-- Navigation --}}
            <div class="text-center">

                <a href="{{ route('store.products.index') }}"
                   class="btn btn-primary btn-lg px-4">
                    Continue Shopping
                </a>

            </div>

        </div>

    </div>

</div>

@endsection
