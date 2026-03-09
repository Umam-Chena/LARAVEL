<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Support\Facades\Log;

class XenditWebhookController extends Controller
{
    public function handleWebhook(Request $request)
    {
        // 1. Verify Webhook Token from Xendit
        $xenditXCallbackToken = $request->header('x-callback-token');
        $serverToken = config('xendit.webhook_token');

        if ($xenditXCallbackToken !== $serverToken) {
            Log::warning('Xendit Webhook Warning: Invalid callback token');
            return response()->json(['message' => 'Invalid token'], 403);
        }

        // 2. Parse Payload
        $payload = $request->all();
        $invoiceId = $payload['id'] ?? null;
        $status = $payload['status'] ?? null;

        if (!$invoiceId || !$status) {
            return response()->json(['message' => 'Invalid payload format'], 400);
        }

        // 3. Find Order
        $order = Order::where('xendit_invoice_id', $invoiceId)->first();

        if (!$order) {
            Log::info("Xendit Webhook Info: Order with invoice $invoiceId not found.");
            return response()->json(['message' => 'Order not found'], 404);
        }

        // 4. Update Order Status
        if ($status === 'PAID' || $status === 'SETTLED') {
            $order->update(['payment_status' => 'paid']);
        } elseif ($status === 'EXPIRED' || $status === 'FAILED') {
            $newStatus = strtolower($status);
            $order->update(['payment_status' => $newStatus]);

            // Restore stock for expired/failed payments
            $orderItems = OrderItem::where('order_id', $order->id)->get();
            foreach ($orderItems as $orderItem) {
                Product::where('id', $orderItem->product_id)
                    ->increment('stock', $orderItem->quantity);
            }

            Log::info("Stock restored for order {$order->order_number} due to {$status} payment.");
        }

        return response()->json(['message' => 'Webhook received and processed successfully']);
    }
}

