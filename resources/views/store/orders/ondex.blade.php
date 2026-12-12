
@extends('layouts.store')

@section('title', 'My Orders | Shoply')

@section('content')

<div class="container py-5">

    <div class="mb-4">
        <h1 class="fw-bold">My Orders</h1>
        <p class="text-muted">
            View your previous purchases and order details.
        </p>
    </div>

    @if($orders->isNotEmpty())

        <div class="card border-0 shadow-sm">

            <div class="card-body p-0">

                <div class="table-responsive">

                    <table class="table align-middle mb-0">

                        <thead class="table-light">
                            <tr>
                                <th class="p-3">Order</th>
                                <th>Date</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th class="text-end p-3">Details</th>
                            </tr>
                        </thead>

                        <tbody>

                            @foreach($orders as $order)

                                <tr>

                                    <td class="p-3 fw-semibold">
                                        #{{ $order->id }}
                                    </td>

                                    <td>
                                        {{ $order->created_at->format('d M Y') }}
                                    </td>

                                    <td class="fw-semibold">
                                        {{ number_format($order->total, 2) }} MAD
                                    </td>

                                    <td>
                                        @if($order->status === 'pending')
                                            <span class="badge bg-warning text-dark">
                                                Pending
                                            </span>
                                        @elseif($order->status === 'completed')
                                            <span class="badge bg-success">
                                                Completed
                                            </span>
                                        @elseif($order->status === 'cancelled')
                                            <span class="badge bg-danger">
                                                Cancelled
                                            </span>
                                        @else
                                            <span class="badge bg-secondary">
                                                {{ ucfirst($order->status) }}
                                            </span>
                                        @endif
                                    </td>

                                    <td class="text-end p-3">

                                        <a
                                            href="{{ route('orders.show', $order) }}"
                                            class="btn btn-outline-primary btn-sm"
                                        >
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

    @else

        <div class="text-center py-5">

            <h3 class="fw-semibold mb-3">
                You haven't placed any orders yet.
            </h3>

            <p class="text-muted mb-4">
                Your purchases will appear here once you place an order.
            </p>

            <a
                href="{{ route('store.products.index') }}"
                class="btn btn-primary btn-lg"
            >
                Start Shopping
            </a>

        </div>

    @endif

</div>

@endsection
