<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function show(Request $request, Order $order)
    {
        $order = $request->user()
            ->orders()
            ->with('orderItems.product')
            ->findOrFail($order->id);

        return view('store.orders.show', compact('order'));
    }

    public function index(Request $request)
{
    $orders = $request->user()
        ->orders()
        ->latest()
        ->get();

    return view('store.orders.index', compact('orders'));
}
}