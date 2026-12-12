
@extends('layouts.app')

@section('title', $category->name . ' | Shoply')

@section('content')

<div class="page-card">

    <!-- Category information -->
    <div class="mb-4">
        <h2 class="fw-bold">{{ $category->name }}</h2>

        <p class="text-muted">
            {{ $category->description ?: 'No description available.' }}
        </p>
    </div>

    <hr>

    <!-- Products belonging to this category -->
    <h4 class="fw-bold mb-3">Products in this category</h4>

    @if($products->isEmpty())

        <p class="text-muted">
            No products belong to this category yet.
        </p>

    @else

        <div class="table-responsive">
            <table class="table table-hover align-middle">

                <thead class="table-light">
                    <tr>
                        <th>Product Name</th>
                        <th>Price</th>
                        <th>Stock</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($products as $product)

                        <tr>
                            <td>{{ $product->name }}</td>
                            <td>{{ $product->price }} DH</td>
                            <td>{{ $product->stock }}</td>
                        </tr>

                    @endforeach
                </tbody>

            </table>
        </div>

    @endif

    <a href="{{ route('categories.index') }}"
       class="btn btn-outline-secondary mt-3">
        Back to Categories
    </a>

</div>

@endsection
