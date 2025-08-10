<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\Order;
use App\Models\TransactionHistory;
use App\Models\User;

/**
 * Class AccountController
 *
 * Manages user-specific data including profile information and order history.
 * Replaces and refactors the old CustomerController.
 *
 * @package App\Http\Controllers
 */
class AccountController extends Controller
{
    //======================================================================
    // User Profile Management Methods
    //======================================================================

    /**
     * Display the user's profile page.
     */
    public function profile()
    {
        $user = Auth::user();
        // Suggestion: Standardize view paths, e.g., 'account.profile.index'
        return view('dashboards.profile.index', compact('user'));
    }

    /**
     * Update the user's profile information.
     */
    public function updateProfile(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
        ]);

        $user = Auth::user();
        $user->update($request->only('name', 'phone', 'address'));

        return redirect()->route('profile.index')->with('success', 'Profil berhasil diperbarui.');
    }

    /**
     * Update the user's password.
     */
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required|string',
            'new_password' => 'required|string|min:8|confirmed',
        ]);

        $user = Auth::user();

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Password saat ini tidak cocok.']);
        }

        $user->update(['password' => Hash::make($request->new_password)]);

        return redirect()->route('profile.index')->with('success', 'Password berhasil diperbarui.');
    }


    //======================================================================
    // User Order History Methods
    //======================================================================

    /**
     * Display the user's order history.
     */
    public function orderHistory()
    {
        // Changed variable and model from Booking to Order
        $orders = Order::with('products') // Changed relation from 'services' to 'products'
            ->where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();
        
        // Suggestion: Standardize view paths, e.g., 'account.orders.index'
        return view('dashboards.user-histories.index', compact('orders'));
    }

    /**
     * Display the details of a specific order.
     */
    public function orderDetail($id)
    {
        // Changed Model and variable from Booking to Order
        $order = Order::with('products') // Changed relation
            ->where('user_id', Auth::id())
            ->where('id', $id)
            ->firstOrFail();

        // Find the worker assigned to this order
        $transaction = TransactionHistory::with('worker.user')
            ->where('order_id', $order->id) // Changed 'booking_id' to 'order_id'
            ->first();
        
        // Suggestion: Standardize view paths, e.g., 'account.orders.detail'
        return view('dashboards.user-histories.detail', compact('order', 'transaction'));
    }

    /**
     * Process a user's request to cancel an order.
     */
    public function cancelOrder(Request $request, $id)
    {
        // Find the order belonging to the authenticated user
        $order = Order::where('user_id', Auth::id())
            ->where('id', $id)
            ->firstOrFail();

        // Check if the order is still in a cancellable state
        if (!in_array($order->status, ['pending', 'processing'])) {
            return back()->with('error', 'Pesanan dengan status ' . $order->status . ' tidak dapat dibatalkan.');
        }

        // Optional: Business logic for cancellation window (e.g., within 30 minutes)
        if ($order->created_at->diffInMinutes(now()) > 30 && $order->payment_status == 'paid') {
            return back()->with('error', 'Pembatalan harus dilakukan dalam 30 menit setelah pembayaran.');
        }
        
        // Update order status to 'canceled'
        $order->update(['status' => 'canceled']);
        
        // TODO: Add logic here to refund payment if it's already paid.
        // TODO: Add logic to restore product stock.
        
        // For example:
        // foreach($order->products as $product) {
        //     Product::find($product->id)->increment('quantity', $product->pivot->quantity);
        // }

        return back()->with('success', 'Pesanan berhasil dibatalkan.');
    }
}
