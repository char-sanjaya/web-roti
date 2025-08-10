<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Midtrans\Notification;
use Midtrans\Config;
use App\Models\Order;
use App\Models\Payment;

class MidtransController extends Controller
{
    public function handleNotification(Request $request)
    {
        // Log notifikasi mentah yang masuk
        Log::info('Midtrans Notification:', $request->all());

        // Set konfigurasi Midtrans
        Config::$serverKey = config('midtrans.server_key');
        Config::$isProduction = config('midtrans.is_production');
        Config::$isSanitized = config('midtrans.is_sanitized');
        Config::$is3ds = config('midtrans.is_3ds');

        // Buat instance notifikasi. Ini akan membaca body request secara otomatis.
        try {
            $notification = new Notification();
        } catch (\Exception $e) {
            Log::error('Gagal membuat instance notifikasi Midtrans: ' . $e->getMessage());
            return response()->json(['status' => 'error', 'message' => 'Invalid notification'], 400);
        }

        // Ambil data dari properti objek, bukan method
        $transactionStatus = $notification->transaction_status;
        $orderId = $notification->order_id;
        $fraudStatus = $notification->fraud_status;

        // Log status notifikasi yang sudah diproses
        Log::info('Midtrans Notification Status:', [
            'order_id' => $orderId,
            'transaction_id' => $notification->transaction_id,
            'transaction_status' => $transactionStatus,
            'gross_amount' => $notification->gross_amount,
            'payment_type' => $notification->payment_type,
            'fraud_status' => $fraudStatus,
        ]);

        // Handle notifikasi berdasarkan statusnya
        switch ($transactionStatus) {
            case 'capture':
                if ($fraudStatus == 'accept') {
                    $this->handleSettlement($notification);
                } else {
                    Log::warning('Fraudulent transaction detected:', ['order_id' => $orderId, 'fraud_status' => $fraudStatus]);
                }
                break;
            case 'settlement':
                $this->handleSettlement($notification);
                break;
            case 'cancel':
            case 'deny':
            case 'expire':
                $this->handleFailure($notification);
                break;
            case 'pending':
                $this->handlePending($notification);
                break;
            default:
                Log::warning('Unhandled transaction status:', ['status' => $transactionStatus, 'order_id' => $orderId]);
                break;
        }

        return response()->json(['status' => 'success'], 200);
    }

    protected function handleSettlement(Notification $notification)
    {
        // Akses order_id sebagai properti
        $order = Order::with('payment')->where('order_number', $notification->order_id)->first();
        
        if (!$order) {
            Log::error('Order not found for settlement:', ['order_id' => $notification->order_id]);
            return;
        }

        DB::beginTransaction();
        try {
            // Update order status
            $order->update([
                'payment_status' => 'paid',
                'status' => $order->status === 'pending' ? 'processing' : $order->status
            ]);

            // Update atau create payment record
            if ($order->payment) {
                // Update payment yang sudah ada
                $order->payment->update([
                    'payment_status' => 'success',
                    'payment_date' => now(),
                    'transaction_id' => $notification->transaction_id,
                    'payment_details' => [
                        'transaction_status' => $notification->transaction_status,
                        'payment_type' => $notification->payment_type,
                        'gross_amount' => $notification->gross_amount,
                        'fraud_status' => $notification->fraud_status ?? null,
                        'settlement_time' => $notification->settlement_time ?? null,
                    ]
                ]);
            } else {
                // Create payment record baru jika belum ada
                Payment::create([
                    'order_id' => $order->id,
                    'payment_date' => now(),
                    'payment_amount' => $notification->gross_amount,
                    'payment_method' => $notification->payment_type,
                    'payment_status' => 'success',
                    'transaction_id' => $notification->transaction_id,
                    'payment_details' => [
                        'transaction_status' => $notification->transaction_status,
                        'payment_type' => $notification->payment_type,
                        'gross_amount' => $notification->gross_amount,
                        'fraud_status' => $notification->fraud_status ?? null,
                        'settlement_time' => $notification->settlement_time ?? null,
                    ]
                ]);
            }

            DB::commit();
            Log::info('Order and payment settled successfully:', [
                'order_id' => $order->id,
                'transaction_id' => $notification->transaction_id
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error settling order and payment:', [
                'order_id' => $order->id,
                'error' => $e->getMessage()
            ]);
        }
    }

    protected function handleFailure(Notification $notification)
    {
        // Akses order_id sebagai properti
        $order = Order::with('payment')->where('order_number', $notification->order_id)->first();
        
        if (!$order) {
            Log::error('Order not found for failure handling:', ['order_id' => $notification->order_id]);
            return;
        }

        DB::beginTransaction();
        try {
            // Update order status
            $order->update([
                'payment_status' => 'failed',
                'status' => 'canceled'
            ]);

            // Update atau create payment record
            if ($order->payment) {
                // Update payment yang sudah ada
                $order->payment->update([
                    'payment_status' => 'failed',
                    'payment_date' => now(),
                    'transaction_id' => $notification->transaction_id,
                    'payment_details' => [
                        'transaction_status' => $notification->transaction_status,
                        'payment_type' => $notification->payment_type ?? null,
                        'gross_amount' => $notification->gross_amount,
                        'fraud_status' => $notification->fraud_status ?? null,
                        'failure_reason' => $notification->status_message ?? null,
                    ]
                ]);
            } else {
                // Create payment record baru jika belum ada
                Payment::create([
                    'order_id' => $order->id,
                    'payment_date' => now(),
                    'payment_amount' => $notification->gross_amount,
                    'payment_method' => $notification->payment_type ?? 'unknown',
                    'payment_status' => 'failed',
                    'transaction_id' => $notification->transaction_id,
                    'payment_details' => [
                        'transaction_status' => $notification->transaction_status,
                        'payment_type' => $notification->payment_type ?? null,
                        'gross_amount' => $notification->gross_amount,
                        'fraud_status' => $notification->fraud_status ?? null,
                        'failure_reason' => $notification->status_message ?? null,
                    ]
                ]);
            }

            DB::commit();
            Log::info('Order and payment failed/canceled/expired:', [
                'order_id' => $order->id,
                'transaction_id' => $notification->transaction_id,
                'status' => $notification->transaction_status
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error handling payment failure:', [
                'order_id' => $order->id,
                'error' => $e->getMessage()
            ]);
        }
    }

    protected function handlePending(Notification $notification)
    {
        // Akses order_id sebagai properti
        $order = Order::with('payment')->where('order_number', $notification->order_id)->first();
        
        if (!$order) {
            Log::error('Order not found for pending handling:', ['order_id' => $notification->order_id]);
            return;
        }

        DB::beginTransaction();
        try {
            // Update order status - keep as pending
            $order->update([
                'payment_status' => 'unpaid',
                'status' => 'pending'
            ]);

            // Update atau create payment record
            if ($order->payment) {
                // Update payment yang sudah ada
                $order->payment->update([
                    'payment_status' => 'pending',
                    'payment_date' => now(),
                    'transaction_id' => $notification->transaction_id,
                    'payment_details' => [
                        'transaction_status' => $notification->transaction_status,
                        'payment_type' => $notification->payment_type ?? null,
                        'gross_amount' => $notification->gross_amount,
                    ]
                ]);
            } else {
                // Create payment record baru jika belum ada
                Payment::create([
                    'order_id' => $order->id,
                    'payment_date' => now(),
                    'payment_amount' => $notification->gross_amount,
                    'payment_method' => $notification->payment_type ?? 'unknown',
                    'payment_status' => 'pending',
                    'transaction_id' => $notification->transaction_id,
                    'payment_details' => [
                        'transaction_status' => $notification->transaction_status,
                        'payment_type' => $notification->payment_type ?? null,
                        'gross_amount' => $notification->gross_amount,
                    ]
                ]);
            }

            DB::commit();
            Log::info('Order and payment pending:', [
                'order_id' => $order->id,
                'transaction_id' => $notification->transaction_id
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error handling pending payment:', [
                'order_id' => $order->id,
                'error' => $e->getMessage()
            ]);
        }
    }
}