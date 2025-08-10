<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Product;
use App\Models\Payment;
use App\Models\Worker;
use App\Models\TransactionHistory;
use App\Models\User;
use App\Models\Cart;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Midtrans\Snap;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule; // <-- Import Rule

class OrderController extends Controller
{
    /**
     * Display a listing of all orders for the admin dashboard.
     */
    public function index()
    {
        $orders = Order::with('user', 'products')
            ->orderBy('created_at', 'desc')
            ->get();

        $workers = Worker::with('user')
            ->where('availability_status', 'available')
            ->get();
        
        return view('dashboards.order.index', compact('orders', 'workers'));
    }

    /**
     * Display the specified order details.
     */
    public function detail($id)
    {
        $order = Order::with('user', 'products')->findOrFail($id);
        $worker = TransactionHistory::where('order_id', $id)
            ->with('worker.user')
            ->first();
            
        $workers = Worker::with('user')
            ->where('availability_status', 'available')
            ->get();

        return view('dashboards.order.detail', compact('order', 'worker', 'workers'));
    }

    /**
     * Assign a worker to a specific order.
     */
    public function setWorker(Request $request, $id)
    {
        $request->validate([
            'worker_id' => 'required|exists:workers,id',
        ]);

        $order = Order::findOrFail($id);

        DB::beginTransaction();
        try {
            TransactionHistory::create([
                'order_id' => $order->id,
                'worker_id' => $request->worker_id,
                'status' => 'ongoing',
                'confirmation_status' => 'pending'
            ]);

            
            $worker = Worker::findOrFail($request->worker_id);
            $worker->update(['availability_status' => 'working']);
            $order->update(['status' => 'shipped']);

            DB::commit();
            return back()->with('success', 'Pekerja berhasil ditugaskan.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Show the checkout page with items from the user's cart.
     */
    public function checkout()
    {
        $cartItems = Cart::with('product')
            ->where('user_id', auth()->id())->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Keranjang Anda kosong.');
        }

        return view('pages.order.checkout', compact('cartItems'));
    }

    /**
     * Process the checkout, create an order, and initiate payment.
     */
    public function processCheckout(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'required|string|max:255',
            'phone' => 'required|string|max:15',
            'shipping_fee' => 'required|numeric',
        ]);

        $cartItems = Cart::with('product')->where('user_id', auth()->id())->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Keranjang kosong.');
        }

        DB::beginTransaction();
        try {
            $subtotal = 0;
            foreach ($cartItems as $item) {
                if ($item->product && isset($item->product->price)) {
                    if($item->product->quantity < $item->quantity) {
                        throw new \Exception('Stok untuk produk ' . $item->product->name . ' tidak mencukupi.');
                    }
                    $subtotal += $item->product->price * $item->quantity;
                } else {
                    throw new \Exception('Produk dalam keranjang tidak ditemukan.');
                }
            }

            $grandTotal = $subtotal + $request->shipping_fee;

            $order = Order::create([
                'order_number' => 'ORD-' . strtoupper(Str::random(8)),
                'user_id' => auth()->id(),
                'name' => $request->name,
                'address' => $request->address,
                'phone' => $request->phone,
                'status' => 'pending',
                'subtotal' => $subtotal,
                'shipping_fee' => $request->shipping_fee,
                'total_price' => $grandTotal,
                'payment_status' => 'unpaid',
                'payment_method' => 'midtrans'
            ]);

            foreach ($cartItems as $item) {
                $order->products()->attach($item->product_id, [
                    'quantity' => $item->quantity,
                    'price' => $item->product->price,
                ]);
                $item->product->decrement('quantity', $item->quantity);
            }

            \Midtrans\Config::$serverKey = config('midtrans.server_key');
            \Midtrans\Config::$isProduction = config('midtrans.is_production');
            \Midtrans\Config::$isSanitized = true;
            \Midtrans\Config::$is3ds = true;

            $snapPayload = [
                'transaction_details' => [
                    'order_id' => $order->order_number,
                    'gross_amount' => $grandTotal,
                ],
                'customer_details' => [
                    'first_name' => $request->name,
                    'email' => auth()->user()->email,
                    'phone' => $request->phone,
                ],
            ];

            $snapToken = Snap::getSnapToken($snapPayload);

            Payment::create([
                'order_id' => $order->id,
                'payment_date' => Carbon::now(),
                'payment_amount' => $grandTotal,
                'payment_method' => 'midtrans',
                'payment_status' => 'pending',
                'payment_token' => $snapToken,
                'transaction_id' => $order->order_number,
            ]);

            Cart::where('user_id', auth()->id())->delete();

            DB::commit();
            
            return view('pages.order.pay', compact('snapToken', 'grandTotal', 'order'));

        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Checkout Error: ' . $e->getMessage() . ' at ' . $e->getFile() . ':' . $e->getLine());
            return back()->with('error', 'Terjadi kesalahan saat checkout: ' . $e->getMessage());
        }
    }

    /**
     * Handle successful payment callback/redirect.
     */
    public function success(Request $request)
    {
        $orderNumber = $request->query('order_id');
        if (!$orderNumber) {
            abort(404, 'Nomor pesanan tidak ditemukan.');
        }

        $payment = Payment::where('transaction_id', $orderNumber)->firstOrFail();
        $order = Order::findOrFail($payment->order_id);
        
        if ($order->payment_status !== 'paid') {
            $order->update([
                'payment_status' => 'paid',
                'status' => 'processing'
            ]);
            $payment->update(['payment_status' => 'success']);
        }

        return view('pages.order.payment-success');
    }

    /**
     * Handle pending payment status.
     */
    public function pending(Request $request)
    {
        return view('pages.order.payment-pending');
    }

    /**
     * Handle failed payment status.
     */
    public function failed(Request $request)
    {
        return view('pages.order.payment-failed');
    }

    /**
     * [WEB] Update the status of an order from the admin dashboard.
     */
    public function updateStatus(Request $request, Order $order)
    {
        $statusOptions = ['pending', 'processing', 'shipped', 'completed', 'canceled', 'refunded'];

        $request->validate([
            'status' => ['required', Rule::in($statusOptions)],
        ]);

        DB::beginTransaction();
        try {
            $newStatus = $request->status;
            $oldStatus = $order->status;

            // Jangan lakukan apa-apa jika statusnya sama
            if ($newStatus === $oldStatus) {
                return back()->with('info', 'Status pesanan tidak berubah.');
            }

            // Logika untuk mengembalikan stok jika pesanan dibatalkan atau di-refund
            if (in_array($newStatus, ['canceled', 'refunded']) && !in_array($oldStatus, ['canceled', 'refunded'])) {
                foreach ($order->products as $product) {
                    Product::find($product->id)->increment('quantity', $product->pivot->quantity);
                }
                 // Jika ada worker, set jadi available
                if($order->transactionHistories()->first() && $order->transactionHistories()->first()->worker){
                    $order->transactionHistories()->first()->worker->update(['availability_status' => 'available']);
                }
            }
            
            // Update status pesanan
            $order->update(['status' => $newStatus]);
            
            // Jika status completed, selesaikan juga tugas di transaction history
            if($newStatus === 'completed' && $order->transactionHistories()->first()){
                 $order->transactionHistories()->first()->update(['status' => 'completed']);
            }

            DB::commit();
            return back()->with('success', 'Status pesanan berhasil diperbarui menjadi "' . ucfirst($newStatus) . '".');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
    // ===================================================================
    // ======================== API METHOD DITAMBAHKAN DI SINI =============
    // ===================================================================

    /**
     * [API] Process the checkout from a mobile app, create an order,
     * and return payment details as JSON.
     */
    public function processCheckoutApi(Request $request)
    {
        // Set tanggal dan waktu saat ini format Y-m-d H:i:s dan wilayah waktu Asia/Jakarta
        date_default_timezone_set('Asia/Jakarta');
        \Carbon\Carbon::setLocale('id');

        $currentDateTime = Carbon::now()->format('Y-m-d H:i:s');

        $user = auth()->user();

        $validator = \Illuminate\Support\Facades\Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'address' => 'required|string|max:255',
            'phone' => 'required|string|max:15',
            'shipping_fee' => 'required|numeric',
            'order_date' => 'nullable|date_format:Y-m-d', // Tambahkan validasi untuk order_date
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }

        $cartItems = Cart::with('product')->where('user_id', $user->id)->get();

        if ($cartItems->isEmpty()) {
            return response()->json(['success' => false, 'message' => 'Keranjang belanja kosong.'], 400);
        }

        DB::beginTransaction();
        try {
            $subtotal = 0;
            foreach ($cartItems as $item) {
                if (!$item->product) {
                     throw new \Exception('Produk dengan ID ' . $item->product_id . ' tidak ditemukan.');
                }
                if ($item->product->quantity < $item->quantity) {
                    throw new \Exception('Stok untuk produk ' . $item->product->name . ' tidak mencukupi.');
                }
                $subtotal += $item->product->price * $item->quantity;
            }

            $grandTotal = $subtotal + $request->shipping_fee;

            $order = Order::create([
                'order_number' => 'ORD-' . strtoupper(Str::random(8)),
                'user_id' => $user->id,
                'name' => $request->name,
                'address' => $request->address,
                'phone' => $request->phone,
                'status' => 'pending',
                'order_date' => $request->order_date ?: $currentDateTime, // Gunakan order_date dari request atau waktu saat ini
                'subtotal' => $subtotal,
                'shipping_fee' => $request->shipping_fee,
                'total_price' => $grandTotal,
                'payment_status' => 'unpaid',
                'payment_method' => 'midtrans',
                'created_at' => $currentDateTime,
                'updated_at' => $currentDateTime,
            ]);

            foreach ($cartItems as $item) {
                $order->products()->attach($item->product_id, [
                    'quantity' => $item->quantity,
                    'price' => $item->product->price,
                ]);
                $item->product->decrement('quantity', $item->quantity);
            }

            \Midtrans\Config::$serverKey = config('midtrans.server_key');
            \Midtrans\Config::$isProduction = config('midtrans.is_production');
            \Midtrans\Config::$isSanitized = true;
            \Midtrans\Config::$is3ds = true;

            $snapPayload = [
                'transaction_details' => [
                    'order_id' => $order->order_number,
                    'gross_amount' => $grandTotal,
                ],
                'customer_details' => [
                    'first_name' => $request->name,
                    'email' => $user->email,
                    'phone' => $request->phone,
                ],
            ];

            $snapToken = Snap::getSnapToken($snapPayload);

            Payment::create([
                'order_id' => $order->id,
                'payment_date' => Carbon::now(),
                'payment_amount' => $grandTotal,
                'payment_method' => 'midtrans',
                'payment_status' => 'pending',
                'payment_token' => $snapToken,
                'transaction_id' => $order->order_number,
            ]);

            Cart::where('user_id', $user->id)->delete();

            DB::commit();
            
            return response()->json([
                'success' => true,
                'message' => 'Pesanan berhasil dibuat.',
                'data' => [
                    'order_number' => $order->order_number,
                    'total_price' => $grandTotal,
                    'payment_token' => $snapToken,
                ]
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('API Checkout Error: ' . $e->getMessage() . ' at ' . $e->getFile() . ':' . $e->getLine());
            return response()->json([
                'success' => false, 
                'message' => 'Terjadi kesalahan saat memproses pesanan: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * [API] Display a paginated history of the authenticated user's orders.
     */
    public function historyApi()
    {
        try {
            $orders = Order::where('user_id', Auth::id())
                ->latest() // Mengurutkan dari yang terbaru
                ->paginate(10); // Paginasi untuk performa


            // ganti teks payment_status paid == ' Sudah Dibayar' dan unpaid == 'Belum Dibayar'
            $orders->getCollection()->transform(function ($order) {
                $order->payment_status = $order->payment_status === 'paid' ? 'Sudah Dibayar' : 'Belum Dibayar';
               
                return $order;
            });


            return response()->json([
                'success' => true,
                'message' => 'Riwayat pesanan berhasil diambil.',
                'data' => $orders
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil riwayat pesanan.'
            ], 500);
        }
    }

    /**
     * [API] Display the specified order for the authenticated user.
     */
    public function detailApi(Order $order)
    {
        // 1. Otorisasi: Pastikan user hanya bisa melihat pesanannya sendiri
        if ($order->user_id !== Auth::id()) {
            return response()->json([
                'success' => false,
                'message' => 'Akses ditolak. Anda tidak memiliki izin untuk melihat pesanan ini.'
            ], 403); // 403 Forbidden
        }

        // Order product quantities
        $order->products->each(function ($product) {
            $product->quantity = $product->pivot->quantity;
            $product->price = $product->pivot->price;
        });

         // ganti teks payment_status paid == ' Sudah Dibayar' dan unpaid == 'Belum Dibayar' 
        $order->payment_status = $order->payment_status === 'paid' ? 'Sudah Dibayar' : 'Belum Dibayar';

        

        // 2. Eager load semua relasi yang dibutuhkan
        $order->load(['products', 'payment', 'transactionHistories.worker.user']);

        // 3. Kirim response
        return response()->json([
            'success' => true,
            'message' => 'Detail pesanan berhasil diambil.',
            'data' => $order
        ]);
    }

    /**
     * [API] Provide a tracking timeline for a specific order.
     */
    public function trackingApi(Order $order)
    {
        if ($order->user_id !== Auth::id()) {
            return response()->json(['success' => false, 'message' => 'Akses ditolak.'], 403);
        }

        $trackingData = [];
        
        $trackingData[] = [
            'status' => 'Pesanan Dibuat',
            'description' => 'Pesanan Anda telah kami terima.',
            'timestamp' => $order->created_at->toDateTimeString(),
            'icon' => 'fa-receipt'
        ];

        if ($order->payment_status === 'paid' && $order->payment) {
            $trackingData[] = [
                'status' => 'Pembayaran Diterima',
                'description' => 'Pembayaran Anda telah dikonfirmasi.',
                'timestamp' => $order->payment->payment_date->toDateTimeString(),
                'icon' => 'fa-check-circle'
            ];
        }

        if ($order->status === 'processing' || $order->transactionHistories()->exists()) {
             $trackingData[] = [
                'status' => 'Pesanan Diproses',
                'description' => 'Pesanan Anda sedang kami siapkan.',
                'timestamp' => $order->updated_at->toDateTimeString(),
                'icon' => 'fa-cogs'
            ];
        }

        if ($order->status === 'shipped' || $order->status === 'completed' ) {
             $trackingData[] = [
                'status' => 'Pesanan Dikirim',
                'description' => 'Pesanan Anda sedang dalam perjalanan.',
                'timestamp' => $order->updated_at->toDateTimeString(),
                'icon' => 'fa-truck'
            ];
        }
        
        if ($order->status === 'completed') {
            $trackingData[] = [
                'status' => 'Pesanan Selesai',
                'description' => 'Pesanan telah tiba di tujuan.',
                'timestamp' => $order->updated_at->toDateTimeString(),
                'icon' => 'fa-star'
            ];
        }
        
        if ($order->status === 'canceled' || $order->status === 'refunded') {
             $trackingData[] = [
                'status' => 'Pesanan Dibatalkan',
                'description' => 'Pesanan ini telah dibatalkan.',
                'timestamp' => $order->updated_at->toDateTimeString(),
                'icon' => 'fa-times-circle'
            ];
        }

        return response()->json([
            'success' => true,
            'message' => 'Data tracking pesanan berhasil diambil.',
            'data' => $trackingData
        ]);
    }
}
