<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

/**
 * Class PaymentController
 *
 * Handles administrative tasks related to viewing and managing payments.
 *
 * @package App\Http\Controllers
 */
class PaymentController extends Controller
{
    /**
     * Display a listing of all payment records.
     */
    public function index()
    {
        // Mengganti relasi 'booking.user' menjadi 'order.user' untuk eager loading
        $payments = Payment::with('order.user')->latest()->get();
        return view('dashboards.payment.index', compact('payments'));
    }

    /**
     * Display the specified payment record and its associated order details.
     */
    public function show($id)
    {
        // Mengganti relasi 'booking.services' menjadi 'order.products'
        $payment = Payment::with('order.products')->findOrFail($id);
        return view('dashboards.payment.show', compact('payment'));
    }

    /**
     * Update the status of a specific payment and synchronize it with the order.
     */
    public function updateStatus(Request $request, $id)
    {
        // Mengambil nilai enum langsung dari migrasi tabel payments
        $paymentStatusOptions = ['pending', 'success', 'failed'];

        $request->validate([
            'payment_status' => ['required', Rule::in($paymentStatusOptions)],
        ]);

        $payment = Payment::findOrFail($id);

        DB::beginTransaction();
        try {
            $newStatus = $request->payment_status;

            // 1. Update status di tabel payments
            $payment->update(['payment_status' => $newStatus]);

            // 2. Update status di tabel orders yang terkait
            if ($payment->order) {
                $orderStatus = $payment->order->status;
                $orderPaymentStatus = 'unpaid';

                if ($newStatus === 'success') {
                    $orderPaymentStatus = 'paid';
                    // Jika order masih pending, ubah jadi processing
                    if ($payment->order->status === 'pending') {
                       $orderStatus = 'processing';
                    }
                } elseif ($newStatus === 'failed') {
                    $orderPaymentStatus = 'failed';
                    // Jika status gagal, mungkin kita ingin membatalkan pesanan
                    $orderStatus = 'canceled';
                }

                $payment->order->update([
                    'payment_status' => $orderPaymentStatus,
                    'status' => $orderStatus
                ]);
            }
            
            DB::commit();
            return back()->with('success', 'Status pembayaran berhasil diperbarui.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}
