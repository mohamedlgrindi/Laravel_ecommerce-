
@extends('layouts.app')

@section('title', 'Order Details | Shoply')

@section('content')
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        {{ session('success') }}

        <button type="button"
                class="btn-close"
                data-bs-dismiss="alert">
        </button>
    </div>
@endif
<div class="container-fluid">

    {{-- Page Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h2 class="fw-bold mb-1">Order #{{ $order->id }}</h2>
            <p class="text-muted mb-0">
                Order details and customer information.
            </p>
        </div>

        <a href="{{ route('admin.orders.index') }}"
           class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>
            Back to Orders
        </a>

    </div>


    {{-- Order Information --}}
    <div class="row g-4">

        {{-- Customer Information --}}
        <div class="col-lg-6">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-header bg-white py-3">
                    <h5 class="fw-bold mb-0">Customer Information</h5>
                </div>

                <div class="card-body">

                    <p class="mb-3">
                        <strong>Name:</strong>
                        {{ $order->user->name }}
                    </p>

                    <p class="mb-0">
                        <strong>Email:</strong>
                        {{ $order->user->email }}
                    </p>

                </div>

            </div>

        </div>


        {{-- Order Information --}}
        <div class="col-lg-6">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-header bg-white py-3">
                    <h5 class="fw-bold mb-0">Order Information</h5>
                </div>

                <div class="card-body">

                    <p class="mb-3">
                        <strong>Order Number:</strong>
                        #{{ $order->id }}
                    </p>

                    <p class="mb-3">
                        <strong>Date:</strong>
                        {{ $order->created_at->format('d M Y, H:i') }}
                    </p>

                    <p class="mb-0">
                        <strong>Status:</strong>

                        @if($order->status === 'pending')
                            <span class="badge bg-warning text-dark">Pending</span>
                        @elseif($order->status === 'processing')
                            <span class="badge bg-info text-dark">Processing</span>
                        @elseif($order->status === 'completed')
                            <span class="badge bg-success">Completed</span>
                        @elseif($order->status === 'cancelled')
                            <span class="badge bg-danger">Cancelled</span>
                        @else
                            <span class="badge bg-secondary">
                                {{ ucfirst($order->status) }}
                            </span>
                        @endif

                    </p>

<hr class="my-4">

<h6 class="fw-bold mb-3">Update Order Status</h6>

<form action="{{ route('admin.orders.update', $order) }}"
      method="POST">

    @csrf
    @method('PATCH')

    <div class="mb-3">

        <label for="status" class="form-label">
            Select New Status
        </label>

        <select name="status"
                id="status"
                class="form-select"
                required>

            <option value="pending"
                {{ $order->status === 'pending' ? 'selected' : '' }}>
                Pending
            </option>

            <option value="processing"
                {{ $order->status === 'processing' ? 'selected' : '' }}>
                Processing
            </option>

            <option value="completed"
                {{ $order->status === 'completed' ? 'selected' : '' }}>
                Completed
            </option>

            <option value="cancelled"
                {{ $order->status === 'cancelled' ? 'selected' : '' }}>
                Cancelled
            </option>

        </select>

        @error('status')
            <div class="text-danger small mt-1">
                {{ $message }}
            </div>
        @enderror

    </div>

    <button type="submit" class="btn btn-primary">
        <i class="bi bi-check-circle me-1"></i>
        Update Status
    </button>

</form>

                </div>

            </div>

        </div>

    </div>


    {{-- Purchased Products --}}
    <div class="card border-0 shadow-sm mt-4">

        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0">Ordered Products</h5>
        </div>

        <div class="card-body p-0">

            <div class="table-responsive">

                <table class="table align-middle mb-0">

                    <thead class="table-light">
                        <tr>
                            <th class="p-3">Product</th>
                            <th>Unit Price</th>
                            <th>Quantity</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach($order->orderItems as $item)

                            <tr>

                                <td class="p-3">

                                    <div class="d-flex align-items-center gap-3">

                                        @if($item->product->image)
                                            <img
                                                src="{{ asset('storage/' . $item->product->image) }}"
                                                alt="{{ $item->product->name }}"
                                                width="55"
                                                height="55"
                                                style="object-fit: cover; border-radius: 8px;">
                                        @else
                                            <div class="bg-light rounded d-flex align-items-center justify-content-center"
                                                 style="width: 55px; height: 55px;">
                                                <i class="bi bi-image text-muted"></i>
                                            </div>
                                        @endif

                                        <span class="fw-semibold">
                                            {{ $item->product->name }}
                                        </span>

                                    </div>

                                </td>

                                <td>
                                    {{ number_format($item->price, 2) }} MAD
                                </td>

                                <td>
                                    {{ $item->quantity }}
                                </td>

                                <td class="fw-semibold">
                                    {{ number_format($item->price * $item->quantity, 2) }} MAD
                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

        </div>


        {{-- Order Total --}}
        <div class="card-footer bg-white py-3">

            <div class="d-flex justify-content-end align-items-center">

                <h5 class="fw-bold mb-0 me-3">
                    Total:
                </h5>

                <h4 class="fw-bold text-primary mb-0">
                    {{ number_format($order->total, 2) }} MAD
                </h4>

            </div>

        </div>

    </div>

</div>

@endsection
