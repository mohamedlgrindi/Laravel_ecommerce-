<?php

namespace App\Http\Controllers;



use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\CartItem;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CartController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
        ]);

        DB::transaction(function () use ($request, $data) {

            $user = $request->user();

            $cart = $user->cart()->firstOrCreate([]);

            // Lock the cart before changing its contents.
            $cart = $user->cart()
                ->lockForUpdate()
                ->findOrFail($cart->id);

            $cartItem = $cart->cartItems()
                ->where('product_id', $data['product_id'])
                ->lockForUpdate()
                ->first();

            $product = Product::whereKey($data['product_id'])
                ->lockForUpdate()
                ->firstOrFail();

            $newQuantity = $data['quantity'] + ($cartItem?->quantity ?? 0);

            if ($newQuantity > $product->stock) {
                throw ValidationException::withMessages([
                    'quantity' => 'Not enough stock available.',
                ]);
            }

            if ($cartItem) {
                $cartItem->update([
                    'quantity' => $newQuantity,
                ]);
            } else {
                $cart->cartItems()->create([
                    'product_id' => $product->id,
                    'quantity' => $data['quantity'],
                ]);
            }
        });

        return back()->with('success', 'Product added to your cart!');
    }

    public function index(Request $request)
    {
        $cart = $request->user()
            ->cart()
            ->with('cartItems.product')
            ->first();

        return view('store.cart.index', compact('cart'));
    }

    public function update(Request $request, CartItem $cartItem)
    {
        $data = $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        DB::transaction(function () use ($request, $cartItem, $data) {

            $user = $request->user();

            $cart = $user->cart()
                ->lockForUpdate()
                ->firstOrFail();

            // Ensure the item belongs to this user's cart.
            $ownedItem = $cart->cartItems()
                ->lockForUpdate()
                ->findOrFail($cartItem->id);

            $product = Product::whereKey($ownedItem->product_id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($data['quantity'] > $product->stock) {
                throw ValidationException::withMessages([
                    'quantity' => 'The requested quantity exceeds available stock.',
                ]);
            }

            $ownedItem->update([
                'quantity' => $data['quantity'],
            ]);
        });

        return back()->with('success', 'Cart updated successfully!');
    }

    public function destroy(Request $request, CartItem $cartItem)
    {
        DB::transaction(function () use ($request, $cartItem) {

            $cart = $request->user()
                ->cart()
                ->lockForUpdate()
                ->firstOrFail();

            $ownedItem = $cart->cartItems()
                ->lockForUpdate()
                ->findOrFail($cartItem->id);

            $ownedItem->delete();
        });

        return back()->with('success', 'Product removed from your cart!');
    }

    public function checkout(Request $request)
    {
        $user = $request->user();

        $order = DB::transaction(function () use ($user) {

            // 1. Lock the customer's cart.
            $cart = $user->cart()
                ->lockForUpdate()
                ->first();

            if (!$cart) {
                throw ValidationException::withMessages([
                    'cart' => 'Your cart is empty.',
                ]);
            }

            // 2. Lock cart items in a consistent order.
            $cartItems = $cart->cartItems()
                ->orderBy('product_id')
                ->lockForUpdate()
                ->get();

            if ($cartItems->isEmpty()) {
                throw ValidationException::withMessages([
                    'cart' => 'Your cart is empty.',
                ]);
            }

            $total = 0;
            $products = [];

            // 3. Lock products and verify stock before creating the order.
            foreach ($cartItems as $item) {

                $product = Product::whereKey($item->product_id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($product->stock < $item->quantity) {
                    throw ValidationException::withMessages([
                        'cart' => "Not enough stock available for {$product->name}.",
                    ]);
                }

                $products[$product->id] = $product;

                $total += (float) $product->price * $item->quantity;
            }

            // 4. Create the order after all stock checks pass.
            $order = $user->orders()->create([
                'total' => round($total, 2),
                'status' => 'pending',
            ]);

            // 5. Create order items and reduce stock.
            foreach ($cartItems as $item) {

                $product = $products[$item->product_id];

                $order->orderItems()->create([
                    'product_id' => $product->id,
                    'quantity' => $item->quantity,
                    'price' => $product->price,
                ]);

                $product->decrement('stock', $item->quantity);
            }

            // 6. Empty the cart only after successful order processing.
            $cart->cartItems()->delete();

            return $order;
        });

        return redirect()
            ->route('orders.show', $order)
            ->with('success', 'Your order has been placed successfully!');
    }
}

