@extends('layouts.app')

@section('content')
    <h1>Products in {{ $category->name }}</h1>
    <a href="{{ route('categories.index') }}">Back to categories</a>

    <table border="1" cellpadding="6">
        <tr><th>Name</th><th>Price</th></tr>
        @forelse ($products as $product)
            <tr>
                <td>{{ $product->name }}</td>
                <td>{{ $product->price }}</td>
            </tr>
        @empty
            <tr><td colspan="2">No products in this category.</td></tr>
        @endforelse
    </table>
@endsection