<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'address' => 'required|string',
            'payment_method' => 'required|string',
            'items' => 'required|array',
        ]);

        $user = $request->user();
        
        // Wrap in transaction
        return \Illuminate\Support\Facades\DB::transaction(function () use ($request, $user) {
            $order = \App\Models\Order::create([
                'order_number' => 'ORD-' . strtoupper(uniqid()),
                'user_id' => $user ? $user->id : null,
                'subtotal' => 0, // Calculated below
                'shipping_cost' => 5, // Fixed for now
                'total_amount' => 0,
                'shipping_address' => json_encode([
                    'name' => $request->name,
                    'address' => $request->address,
                    'city' => $request->city,
                    'phone' => $request->phone
                ]),
                'billing_address' => json_encode([]), // Duplicate or same
                'payment_method' => $request->payment_method,
                'payment_status' => 'pending'
            ]);

            $subtotal = 0;

            foreach ($request->items as $itemData) {
                $product = \App\Models\Product::findOrFail($itemData['id']);
                $total = $product->regular_price * $itemData['quantity'];
                $subtotal += $total;

                \App\Models\OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'quantity' => $itemData['quantity'],
                    'unit_price' => $product->regular_price,
                    'subtotal' => $total,
                    'total' => $total
                ]);
            }

            $order->update([
                'subtotal' => $subtotal,
                'total_amount' => $subtotal + 5
            ]);
            
            // Clear cart for logged-in users
            if ($user) {
                \App\Models\Cart::where('user_id', $user->id)->delete();
            }

            return response()->json($order, 201);
        });
    }

    public function index(Request $request)
    {
        return $request->user()->orders()->with('items')->latest()->get();
    }

    public function show(Request $request, $id)
    {
        return $request->user()->orders()->with('items')->findOrFail($id);
    }
}
