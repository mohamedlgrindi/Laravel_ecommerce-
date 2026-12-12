<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Models\Product;


class ProductController extends Controller
{
     public function index()
    {
        $products = Product::with('category')
            ->where('stock', '>', 0)
            ->latest()
            ->get();

        return view('store.products.index', compact('products'));
    }

    public function show(Product $product)
    {
        return view('store.products.show', compact('product'));
    }
}
