<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;

class AdminController extends Controller
{
    public function stats()
    {
        $totalSales = Order::where('payment_status', 'completed')->sum('total_amount');
        $totalOrders = Order::count();
        $totalProducts = Product::count();
        $activeProducts = Product::where('status', 'published')->count();
        $totalUsers = User::count();

        $recentOrders = Order::with('user')
            ->latest()
            ->take(5)
            ->get()
            ->map(function ($order) {
                return [
                    'id' => $order->id,
                    'customer' => $order->user ? $order->user->name : 'Guest',
                    'total' => $order->total_amount,
                    'status' => ucfirst($order->order_status),
                    'date' => $order->created_at->toFormattedDateString()
                ];
            });

        return response()->json([
            'stats' => [
                'totalSales' => $totalSales,
                'totalOrders' => $totalOrders,
                'totalProducts' => $totalProducts,
                'activeProducts' => $activeProducts,
                'totalUsers' => $totalUsers
            ],
            'recentOrders' => $recentOrders
        ]);
    }

    public function allOrders()
    {
        return Order::with('user')
            ->latest()
            ->get()
            ->map(function ($order) {
                return [
                    'id' => $order->id,
                    'order_number' => $order->order_number,
                    'customer' => ($order->user && $order->user->name) ? $order->user->name : 'Guest',
                    'total' => $order->total_amount,
                    'status' => $order->order_status ? ucfirst($order->order_status) : 'Pending',
                    'date' => $order->created_at ? $order->created_at->toFormattedDateString() : 'N/A'
                ];
            });
    }

    public function updateOrderStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'nullable|string',
            'tracking_number' => 'nullable|string',
            'order_notes' => 'nullable|string'
        ]);

        $order = Order::findOrFail($id);
        
        $updateData = [];
        if ($request->has('status')) $updateData['order_status'] = strtolower($request->status);
        if ($request->has('tracking_number')) $updateData['tracking_number'] = $request->tracking_number;
        if ($request->has('order_notes')) $updateData['order_notes'] = $request->order_notes;

        $order->update($updateData);

        return response()->json(['message' => 'Order updated successfully', 'order' => $order]);
    }

    public function showOrder($id)
    {
        try {
            return Order::with(['user', 'items.product.images'])->findOrFail($id);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Order not found or relationship error: ' . $e->getMessage()], 404);
        }
    }
}
