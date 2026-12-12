<?php

namespace App\Http\Controllers;
use App\Models\Cart;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;

use Illuminate\Http\Request;

class TestEloquentController extends Controller
{
     public function index()
    {
        return response()->json([
            'all_products'           => Product::all(),
            'product_1'              => Product::find(1),
            'category_of_product_1'  => Product::find(1)->category,
            'products_of_category_1' => Category::find(1)->products,
            'cart_of_user_1'         => User::find(1)->cart,
            'items_of_cart_1'        => Cart::find(1)->cartItem,
            'orders_of_user_1'       => User::find(1)->orders,
            'cart_total'             => Cart::first()->getTotalPrice(),
        ]);
    }
}
