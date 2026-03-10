<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function show(Request $request)
    {
        // Fetch orders with their items and product details
        $orders = Order::with(['items.product'])
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($order) {
                $bookNames = $order->items->map(function ($item) {
                    return $item->product ? $item->product->name : 'Produk tidak ditemukan';
                })->toArray();

                $totalBooks = $order->items->sum('quantity');

                return [
                    'id' => $order->id,
                    'order_number' => $order->order_number,
                    'total_price' => $order->total_price,
                    'created_at' => $order->created_at->toISOString(),
                    'total_books' => $totalBooks,
                    'book_names' => $bookNames,
                ];
            });

        return response()->json([
            'success' => true,
            'orders' => $orders,
        ]);
    }
}
