
@extends('layouts.app')

@section('title', 'Orders | Shoply')

@section('content')

<div class="container-fluid">

    {{-- Page Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">Orders</h2>
            <p class="text-muted mb-0">
                Manage and monitor customer orders.
            </p>
        </div>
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


    {{-- Orders Table Card --}}
    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white py-3">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="fw-bold mb-0">All Orders</h5>

                <span class="text-muted small">
                    {{ $orders->total() }} orders found
                </span>
            </div>
        </div>


        <div class="card-body p-0">

            <div class="table-responsive">

                <table class="table align-middle mb-0">

                    {{-- Table Header --}}
                    <thead class="table-light">
                        <tr>
                            <th class="p-3">Order ID</th>
                            <th>Customer</th>
                            <th>Email</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th class="text-end p-3">Action</th>
                        </tr>
                    </thead>


                    {{-- Table Body --}}
                    <tbody>

                        @forelse($orders as $order)

                            <tr>

                                {{-- Order ID --}}
                                <td class="p-3">
                                    <span class="fw-semibold">
                                        #{{ $order->id }}
                                    </span>
                                </td>


                                {{-- Customer Name --}}
                                <td>
                                    <div class="fw-semibold">
                                        {{ $order->user->name }}
                                    </div>
                                </td>


                                {{-- Customer Email --}}
                                <td>
                                    <span class="text-muted">
                                        {{ $order->user->email }}
                                    </span>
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


                                {{-- Order Date --}}
                                <td>
                                    {{ $order->created_at->format('d M Y') }}
                                </td>


                                {{-- View Details --}}
                                <td class="text-end p-3">

                                    <a href="{{ route('admin.orders.show', $order) }}"
                                       class="btn btn-outline-primary btn-sm">

                                        <i class="bi bi-eye me-1"></i>
                                        View Details

                                    </a>

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="7" class="text-center py-5">

                                    <i class="bi bi-inbox text-muted"
                                       style="font-size: 45px;">
                                    </i>

                                    <h5 class="text-muted mt-3">
                                        No orders found
                                    </h5>

                                    <p class="text-muted mb-0">
                                        Customer orders will appear here once they place an order.
                                    </p>

                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>


        {{-- Pagination --}}
        @if($orders->hasPages())

            <div class="card-footer bg-white py-3">

                {{ $orders->links() }}

            </div>

        @endif

    </div>

</div>

@endsection
