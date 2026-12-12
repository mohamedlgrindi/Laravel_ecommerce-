<?php

namespace App\Http\Controllers\Api;







use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    /**
     * Display the authenticated user's cart.
     */
    public function index(Request $request)
    {
        $cart = Cart::firstOrCreate([
            'user_id' => $request->user()->id,
        ]);

        $cart->load('cartItems.product');

        return response()->json([
            'cart' => $cart,
            'items' => $cart->cartItems,
            'total' => $cart->getTotalPrice(),
        ]);
    }

    /**
     * Add a product to the authenticated user's cart.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $product = Product::findOrFail($data['product_id']);

        $cart = Cart::firstOrCreate([
            'user_id' => $request->user()->id,
        ]);

        $cartItem = $cart->cartItems()
            ->where('product_id', $product->id)
            ->first();

        $newQuantity = ($cartItem?->quantity ?? 0) + $data['quantity'];

        if ($newQuantity > $product->stock) {
            return response()->json([
                'message' => 'Requested quantity exceeds available stock.',
            ], 422);
        }

        if ($cartItem) {
            $cartItem->update([
                'quantity' => $newQuantity,
            ]);
        } else {
            $cartItem = $cart->cartItems()->create([
                'product_id' => $product->id,
                'quantity' => $newQuantity,
            ]);
        }

        return response()->json([
            'message' => 'Product added to cart successfully.',
            'cart_item' => $cartItem->load('product'),
        ], 201);
    }

    /**
     * Update the quantity of a cart item.
     */
    public function update(Request $request, CartItem $cartItem)
    {
        $data = $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        $cart = Cart::where('user_id', $request->user()->id)
            ->first();

        if (!$cart) {
            return response()->json([
                'message' => 'Cart not found.',
            ], 404);
        }

        // Make sure this item belongs to the authenticated user's cart.
        $ownedItem = $cart->cartItems()
            ->with('product')
            ->whereKey($cartItem->id)
            ->firstOrFail();

        if ($data['quantity'] > $ownedItem->product->stock) {
            return response()->json([
                'message' => 'Requested quantity exceeds available stock.',
            ], 422);
        }

        $ownedItem->update([
            'quantity' => $data['quantity'],
        ]);

        return response()->json([
            'message' => 'Cart item updated successfully.',
            'cart_item' => $ownedItem->load('product'),
        ]);
    }

    /**
     * Remove an item from the authenticated user's cart.
     */
    public function destroy(Request $request, CartItem $cartItem)
    {
        $cart = Cart::where('user_id', $request->user()->id)
            ->first();

        if (!$cart) {
            return response()->json([
                'message' => 'Cart not found.',
            ], 404);
        }

        // A user cannot delete another user's cart item.
        $ownedItem = $cart->cartItems()
            ->whereKey($cartItem->id)
            ->firstOrFail();

        $ownedItem->delete();

        return response()->json([
            'message' => 'Product removed from cart successfully.',
        ]);
    }
}

