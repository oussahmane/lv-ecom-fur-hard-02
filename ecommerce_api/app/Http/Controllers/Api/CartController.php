<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CartResource;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CartController extends Controller
{
    /**
     * View the user's cart.
     */
    public function view(Request $request): CartResource
    {
        $cart = $request->user()->cart()->with('items.product.images')->firstOrCreate([
            'user_id' => $request->user()->id,
        ]);

        return new CartResource($cart);
    }

    /**
     * Add an item to the cart.
     */
    public function store(Request $request): CartResource
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $cart = $request->user()->cart()->firstOrCreate([
            'user_id' => $request->user()->id,
        ]);

        $item = $cart->items()->where('product_id', $request->product_id)->first();

        if ($item) {
            $item->update(['quantity' => $item->quantity + $request->quantity]);
        } else {
            $cart->items()->create([
                'product_id' => $request->product_id,
                'quantity' => $request->quantity,
            ]);
        }

        return new CartResource($cart->load('items.product.images'));
    }

    /**
     * Update item quantity in the cart.
     */
    public function update(Request $request, CartItem $item): CartResource
    {
        // Ensure the item belongs to the user's cart
        if ($item->cart->user_id !== $request->user()->id) {
            abort(403, 'Unauthorized');
        }

        $request->validate(['quantity' => 'required|integer|min:1']);

        $item->update(['quantity' => $request->quantity]);

        return new CartResource($item->cart->load('items.product.images'));
    }

    /**
     * Remove an item from the cart.
     */
    public function destroy(Request $request, CartItem $item): JsonResponse
    {
        if ($item->cart->user_id !== $request->user()->id) {
            abort(403, 'Unauthorized');
        }

        $item->delete();

        return response()->json(['message' => 'Item removed from cart']);
    }

    /**
     * Clear the entire cart.
     */
    public function clear(Request $request): JsonResponse
    {
        $cart = $request->user()->cart;
        if ($cart) {
            $cart->items()->delete();
        }

        return response()->json(['message' => 'Cart cleared']);
    }
}
