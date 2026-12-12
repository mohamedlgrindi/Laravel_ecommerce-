
@extends('layouts.store')

@section('title', 'My Orders | Shoply')

@section('content')

<div class="container py-5">

    {{-- Page Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="fw-bold mb-2">My Orders</h1>
            <p class="text-muted mb-0">
                View your previous purchases and track your orders.
            </p>
        </div>

        <a href="{{ route('store.products.index') }}"
           class="btn btn-outline-primary">
            <i class="bi bi-arrow-left me-1"></i>
            Continue Shopping
        </a>
    </div>


    {{-- Success Message --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert"
                    aria-label="Close">
            </button>
        </div>
    @endif


    {{-- Error Message --}}
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert"
                    aria-label="Close">
            </button>
        </div>
    @endif


    {{-- Orders Table --}}
    @if($orders->isNotEmpty())

        <div class="card border-0 shadow-sm">

            <div class="card-header bg-white py-3">
                <h5 class="fw-bold mb-0">
                    Order History
                </h5>
            </div>

            <div class="card-body p-0">

                <div class="table-responsive">

                    <table class="table align-middle mb-0">

                        <thead class="table-light">
                            <tr>
                                <th class="p-3">Order Number</th>
                                <th>Date</th>
                                <th>Total Amount</th>
                                <th>Status</th>
                                <th class="text-end p-3">Action</th>
                            </tr>
                        </thead>

                        <tbody>

                            @foreach($orders as $order)

                                <tr>

                                    {{-- Order ID --}}
                                    <td class="p-3">
                                        <span class="fw-semibold">
                                            #{{ $order->id }}
                                        </span>
                                    </td>


                                    {{-- Order Date --}}
                                    <td>
                                        {{ $order->created_at->format('d M Y') }}
                                    </td>


                                    {{-- Total --}}
                                    <td>
                                        <span class="fw-semibold">
                                            {{ number_format($order->total, 2) }} MAD
                                        </span>
                                    </td>


                                    {{-- Status --}}
                                    <td>

                                        @if($order->status === 'pending')

                                            <span class="badge bg-warning text-dark px-3 py-2">
                                                Pending
                                            </span>

                                        @elseif($order->status === 'processing')

                                            <span class="badge bg-info text-dark px-3 py-2">
                                                Processing
                                            </span>

                                        @elseif($order->status === 'completed')

                                            <span class="badge bg-success px-3 py-2">
                                                Completed
                                            </span>

                                        @elseif($order->status === 'cancelled')

                                            <span class="badge bg-danger px-3 py-2">
                                                Cancelled
                                            </span>

                                        @else

                                            <span class="badge bg-secondary px-3 py-2">
                                                {{ ucfirst($order->status) }}
                                            </span>

                                        @endif

                                    </td>


                                    {{-- View Order Details --}}
                                    <td class="text-end p-3">

                                        <a href="{{ route('orders.show', $order) }}"
                                           class="btn btn-outline-primary btn-sm">

                                            <i class="bi bi-eye me-1"></i>
                                            View Details

                                        </a>

                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

            </div>

        </div>


    {{-- Empty Orders --}}
    @else

        <div class="card border-0 shadow-sm">

            <div class="card-body text-center py-5">

                <div class="mb-3">
                    <i class="bi bi-bag-x text-muted"
                       style="font-size: 55px;">
                    </i>
                </div>

                <h3 class="fw-bold mb-3">
                    No Orders Yet
                </h3>

                <p class="text-muted mb-4">
                    You haven't placed any orders yet.
                    Once you make a purchase, your orders will appear here.
                </p>

                <a href="{{ route('store.products.index') }}"
                   class="btn btn-primary px-4 py-2">

                    Start Shopping

                </a>

            </div>

        </div>

    @endif

</div>

@endsection
