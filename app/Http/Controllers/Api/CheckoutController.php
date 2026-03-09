<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Xendit\Configuration;
use Xendit\Invoice\InvoiceApi;
use Xendit\Invoice\CreateInvoiceRequest;
use Xendit\Invoice\InvoiceItem;

class CheckoutController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'items' => 'required|array|min:1',
            'items.*.id' => 'required|exists:products,id',
            'items.*.name' => 'required|string',
            'items.*.price' => 'required|numeric',
            'items.*.quantity' => 'required|integer|min:1',
        ]);

        $items = $request->items;

        // Calculate total price
        $totalPrice = collect($items)->sum(function ($item) {
            return $item['price'] * $item['quantity'];
        });

        // Generate a unique order number
        $orderNumber = 'ORD-' . date('Ymd') . '-' . strtoupper(uniqid());

        // Verify Xendit key is configured
        $xenditKey = config('xendit.secret_key');
        if (empty($xenditKey)) {
            Log::error('Xendit secret key is not configured.');
            return response()->json([
                'success' => false,
                'message' => 'Payment gateway belum dikonfigurasi.'
            ], 500);
        }

        DB::beginTransaction();

        try {
            // 1. Validate stock availability
            foreach ($items as $item) {
                $product = \App\Models\Product::findOrFail($item['id']);
                if ($product->stock < $item['quantity']) {
                    DB::rollBack();
                    return response()->json([
                        'success' => false,
                        'message' => 'Stok untuk "' . $product->name . '" tidak mencukupi. Sisa stok: ' . $product->stock
                    ], 422);
                }
            }

            // 2. Create Order
            $order = Order::create([
                'user_id' => $request->user() ? $request->user()->id : null,
                'order_number' => $orderNumber,
                'total_price' => $totalPrice,
                'payment_status' => 'pending',
            ]);

            // 3. Create Order Items & Reduce Stock
            $invoiceItems = [];
            foreach ($items as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item['id'],
                    'quantity' => $item['quantity'],
                    'price' => $item['price'],
                ]);

                // Reduce product stock
                \App\Models\Product::where('id', $item['id'])
                    ->decrement('stock', $item['quantity']);

                // Prepare items for Xendit
                $invoiceItems[] = new InvoiceItem([
                    'name' => $item['name'],
                    'price' => (float) $item['price'],
                    'quantity' => (int) $item['quantity'],
                ]);
            }

            // 3. Create Xendit Invoice
            Configuration::setXenditKey($xenditKey);
            $apiInstance = new InvoiceApi();

            $createInvoiceRequest = new CreateInvoiceRequest([
                'external_id' => $orderNumber,
                'description' => 'Pembayaran pesanan ' . $orderNumber,
                'amount' => (float) $totalPrice,
                'invoice_duration' => 86400, // 24 hours
                'currency' => 'IDR',
                'items' => $invoiceItems,
            ]);

            Log::info('Creating Xendit invoice for order: ' . $orderNumber, [
                'amount' => $totalPrice,
                'items_count' => count($invoiceItems),
            ]);

            $result = $apiInstance->createInvoice($createInvoiceRequest);

            // 4. Update Order with Xendit Details
            $order->update([
                'xendit_invoice_id' => $result['id'],
                'payment_url' => $result['invoice_url']
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'order_number' => $orderNumber,
                'payment_url' => $result['invoice_url']
            ]);

        } catch (\Xendit\XenditSdkException $e) {
            DB::rollBack();
            Log::error('Xendit API Error: ' . $e->getMessage(), [
                'order_number' => $orderNumber,
                'full_message' => method_exists($e, 'getFullMessage') ? $e->getFullMessage() : $e->getMessage(),
            ]);
            return response()->json([
                'success' => false,
                'message' => 'Gagal membuat invoice pembayaran. Silakan coba lagi.'
            ], 500);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Checkout Error: ' . $e->getMessage(), [
                'order_number' => $orderNumber,
                'trace' => $e->getTraceAsString(),
            ]);
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat memproses checkout: ' . $e->getMessage()
            ], 500);
        }
    }
}

