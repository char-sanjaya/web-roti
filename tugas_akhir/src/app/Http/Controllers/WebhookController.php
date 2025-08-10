<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Payment;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/**
 * Class WebhookController
 *
 * Handles incoming webhook notifications from Midtrans to automate
 * payment status updates.
 *
 * @package App\Http\Controllers
 */
class WebhookController extends Controller
{
    /**
     * Handle Midtrans notification callbacks.
     */
    public function midtransCallback(Request $request)
    {
        // 1. Set Server Key from environment
        $serverKey = config('midtrans.server_key');
        if (!$serverKey) {
            Log::error('Midtrans server key is not set.');
            return response()->json(['message' => 'Server configuration error.'], 500);
        }

        // 2. Validate Signature Key
        try {
            $hashed = hash('sha512', $request->order_id . $request->status_code . $request->gross_amount . $serverKey);
            if ($hashed !== $request->signature_key) {
                Log::warning('Invalid Midtrans signature key.', ['request' => $request->all()]);
                return response()->json(['message' => 'Invalid signature.'], 403);
            }
        } catch (\Exception $e) {
            Log::error('Error validating Midtrans signature.', ['error' => $e->getMessage()]);
             return response()->json(['message' => 'Invalid payload.'], 400);
        }

        // 3. Find the associated Order
        $order = Order::where('order_number', $request->order_id)->first();

        if (!$order) {
            Log::warning('Order not found for Midtrans notification.', ['order_id' => $request->order_id]);
            return response()->json(['message' => 'Order not found.'], 404);
        }

        // 4. Prevent processing the same notification multiple times
        if ($order->payment_status === 'paid') {
            Log::info('Webhook for already paid order received. Skipping.', ['order_id' => $order->order_number]);
            return response()->json(['message' => 'Webhook processed successfully.']);
        }
        
        // 5. Use Database Transaction for data consistency
        DB::beginTransaction();
        try {
            $transactionStatus = $request->transaction_status;
            $payment = Payment::where('order_id', $order->id)->first();

            // Handle various transaction statuses
            if ($transactionStatus == 'settlement' || $transactionStatus == 'capture') {
                $order->payment_status = 'paid';
                $order->status = 'processing';
                if($payment) $payment->payment_status = 'success';
                
            } else if ($transactionStatus == 'pending') {
                $order->payment_status = 'unpaid';
                $order->status = 'pending';
                if($payment) $payment->payment_status = 'pending';

            } else if (in_array($transactionStatus, ['deny', 'expire', 'cancel'])) {
                $order->payment_status = 'failed';
                $order->status = 'canceled';
                if($payment) $payment->payment_status = 'failed';
                $this->restoreProductStock($order); // Restore stock
            }

            // Save the full notification payload to the payment details for auditing
            if ($payment) {
                $payment->payment_details = json_encode($request->all());
                $payment->save();
            }

            $order->save();
            DB::commit();

            Log::info('Midtrans webhook processed successfully.', ['order_id' => $order->order_number, 'status' => $transactionStatus]);
            return response()->json(['message' => 'Webhook processed successfully.']);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::critical('Error processing Midtrans webhook.', [
                'order_id' => $order->order_number ?? $request->order_id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json(['message' => 'Internal server error.'], 500);
        }
    }

    /**
     * Helper function to restore product stock when an order is canceled.
     */
    protected function restoreProductStock(Order $order)
    {
        $order->load('products');

        foreach ($order->products as $product) {
            // pivot->quantity holds the quantity of the item in this specific order
            Product::find($product->id)->increment('quantity', $product->pivot->quantity);
            Log::info('Stock restored for product.', ['product_id' => $product->id, 'quantity' => $product->pivot->quantity]);
        }
    }
}
