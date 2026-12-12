
@extends('layouts.app')

@section('title', 'Products | Shoply')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold mb-1">Products</h2>
        <p class="text-muted mb-0">Manage your store inventory and products.</p>
    </div>

    <a href="{{ route('products.create') }}" class="btn btn-primary px-4">
        <i class="bi bi-plus-lg me-2"></i>
        Add Product
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
@endif

<div class="page-card">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h5 class="fw-bold mb-1">Product Inventory</h5>
            <small class="text-muted">
                {{ $products->count() }} products in your store
            </small>
        </div>

        <span class="badge bg-primary-subtle text-primary px-3 py-2">
            All products
        </span>
    </div>

    @if($products->isEmpty())

        <div class="text-center py-5">
            <i class="bi bi-box-seam display-4 text-secondary"></i>
            <h5 class="mt-3">No products yet</h5>
            <p class="text-muted">Start by adding your first product.</p>

            <a href="{{ route('products.create') }}" class="btn btn-primary">
                Add your first product
            </a>
        </div>

    @else

        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr class="text-muted">
                        <th class="py-3">ID</th>
                        <th class="py-3">Product Name</th>
                        <th class="py-3">Category</th>
                        <th class="py-3">Price</th>
                        <th class="py-3 text-end">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($products as $product)
                        <tr>
                            <td class="text-muted">
                                #{{ $product->id }}
                            </td>

                            <td>
                                <span class="fw-semibold">
                                    {{ $product->name }}
                                </span>
                            </td>

                            <td>
                                <span class="badge bg-light text-dark border">
                                    {{ $product->category->name ?? 'No category' }}
                                </span>
                            </td>

                            <td class="fw-semibold">
                                {{ number_format($product->price, 2) }} DH
                            </td>

                            <td class="text-end">
                                <a href="{{ route('products.show', $product) }}"
                                   class="btn btn-sm btn-light border"
                                   title="View">
                                    <i class="bi bi-eye"></i>
                                </a>

                                <a href="{{ route('products.edit', $product) }}"
                                   class="btn btn-sm btn-light border text-primary"
                                   title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>

                                <form action="{{ route('products.destroy', $product) }}"
                                      method="POST"
                                      class="d-inline">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="btn btn-sm btn-light border text-danger"
                                            onclick="return confirm('Delete this product?')"
                                            title="Delete">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

    @endif

</div>

@endsection
