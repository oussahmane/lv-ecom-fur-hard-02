<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\OrderResource;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    /**
     * Public endpoint: Place a guest order.
     */
    public function placeOrder(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_email' => 'required|email|max:255',
            'customer_phone' => 'required|string|max:255',
            'shipping_address' => 'required|string|max:255',
            'city' => 'required|string|max:255',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
        ]);

        return DB::transaction(function () use ($validated) {
            $totalPrice = 0;
            $itemsData = [];

            // Calculate total and prep items
            foreach ($validated['items'] as $itemInput) {
                $product = Product::lockForUpdate()->find($itemInput['product_id']);
                
                if ($product->stock_quantity < $itemInput['quantity']) {
                    abort(400, "Insufficient stock for product: {$product->name}");
                }

                $totalPrice += $product->price * $itemInput['quantity'];
                
                $itemsData[] = [
                    'product_id' => $product->id,
                    'price' => $product->price,
                    'quantity' => $itemInput['quantity'],
                    'product' => $product // reference to decrement stock
                ];
            }

            // Create order
            $order = Order::create([
                'customer_name' => $validated['customer_name'],
                'customer_email' => $validated['customer_email'],
                'customer_phone' => $validated['customer_phone'],
                'shipping_address' => $validated['shipping_address'],
                'city' => $validated['city'],
                'total_price' => $totalPrice,
                'status' => 'pending',
            ]);

            // Save order items & deduct stock
            foreach ($itemsData as $item) {
                $order->items()->create([
                    'product_id' => $item['product_id'],
                    'quantity' => $item['quantity'],
                    'price' => $item['price'], 
                ]);

                $item['product']->decrement('stock_quantity', $item['quantity']);
            }

            return response()->json([
                'message' => 'Order placed successfully',
                'order' => new OrderResource($order->load('items.product'))
            ], 201);
        });
    }

    /**
     * Admin: View all orders.
     */
    public function index(): JsonResponse
    {
        $orders = Order::with(['customer', 'items.product'])->latest()->get();
        return response()->json(['data' => OrderResource::collection($orders)]);
    }

    /**
     * Admin: Update order status.
     */
    public function updateStatus(Request $request, Order $order): OrderResource
    {
        $request->validate([
            'status' => 'required|string|in:pending,confirmed,shipped,delivered,cancelled',
        ]);

        $order->update(['status' => $request->status]);

        return new OrderResource($order->load(['customer', 'items.product']));
    }

    /**
     * Admin: View a single order's details.
     */
    public function show(Request $request, Order $order): OrderResource
    {
        return new OrderResource($order->load(['customer', 'items.product']));
    }
}
