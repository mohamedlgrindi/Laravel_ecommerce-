<?php

namespace App\Http\Controllers\Api;






use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    /**
     * Convert the authenticated user's cart into an order.
     */
    public function checkout(Request $request)
    {
        $order = DB::transaction(function () use ($request) {

            // Find and lock the user's cart.
            $cart = $request->user()
                ->cart()
                ->lockForUpdate()
                ->first();

            if (!$cart) {
                throw ValidationException::withMessages([
                    'cart' => 'Your cart is empty.',
                ]);
            }

            // Retrieve cart items in a consistent order.
            $cartItems = $cart->cartItems()
                ->orderBy('product_id')
                ->get();

            if ($cartItems->isEmpty()) {
                throw ValidationException::withMessages([
                    'cart' => 'Your cart is empty.',
                ]);
            }

            $total = 0;
            $products = [];

            // Check stock and calculate the total.
            foreach ($cartItems as $item) {

                $product = $item->product()
                    ->lockForUpdate()
                    ->first();

                if (!$product || $product->stock < $item->quantity) {
                    throw ValidationException::withMessages([
                        'stock' => "Insufficient stock for product ID: {$item->product_id}",
                    ]);
                }

                $total += $product->price * $item->quantity;

                // Keep the locked product for order creation.
                $products[$product->id] = $product;
            }

            // Create the order.
            $order = Order::create([
                'user_id' => $request->user()->id,
                'total' => $total,
                'status' => 'pending',
            ]);

            // Create order items and decrease stock.
            foreach ($cartItems as $item) {

                $product = $products[$item->product_id];

                $order->orderItems()->create([
                    'product_id' => $product->id,
                    'quantity' => $item->quantity,
                    'price' => $product->price,
                ]);

                $product->decrement('stock', $item->quantity);
            }

            // Empty the cart after successful checkout.
            $cart->cartItems()->delete();

            return $order;
        });

        return response()->json([
            'message' => 'Order created successfully.',
            'order' => $order->load('orderItems.product'),
        ], 201);
    }

    /**
     * Display all orders belonging to the authenticated user.
     */
    public function index(Request $request)
    {
        $orders = $request->user()
            ->orders()
            ->with('orderItems.product')
            ->latest()
            ->get();

        return response()->json([
            'orders' => $orders,
        ]);
    }

    /**
     * Display one order belonging to the authenticated user.
     */
    public function show(Request $request, Order $order)
    {
        $order = $request->user()
            ->orders()
            ->with('orderItems.product')
            ->findOrFail($order->id);

        return response()->json([
            'order' => $order,
        ]);
    }
}
