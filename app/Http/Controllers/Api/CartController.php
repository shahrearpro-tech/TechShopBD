<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        if (!$user) {
            return response()->json(['items' => []]); // Or handle session cart
        }
        $cart = \App\Models\Cart::firstOrCreate(['user_id' => $user->id]);
        $items = $cart->cartItems()->with('product.images')->get();
        return response()->json(['items' => $items]);
    }

    public function addToCart(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1'
        ]);

        $user = $request->user();
        $cart = \App\Models\Cart::firstOrCreate(['user_id' => $user->id]);
        
        $cartItem = $cart->cartItems()->where('product_id', $request->product_id)->first();
        
        if ($cartItem) {
            $cartItem->increment('quantity', $request->quantity);
        } else {
            $cart->cartItems()->create([
                'product_id' => $request->product_id,
                'quantity' => $request->quantity,
                'price' => \App\Models\Product::find($request->product_id)->regular_price
            ]);
        }

        return response()->json(['message' => 'Added to cart']);
    }

    public function updateItem(Request $request, $itemId)
    {
        $request->validate(['quantity' => 'required|integer|min:1']);
        $item = \App\Models\CartItem::findOrFail($itemId);
        // Verify ownership/cart
        $item->update(['quantity' => $request->quantity]);
        return response()->json(['message' => 'Cart updated']);
    }

    public function remoteItem($itemId)
    {
        $item = \App\Models\CartItem::findOrFail($itemId);
        $item->delete();
        return response()->json(['message' => 'Item removed']);
    }
}
