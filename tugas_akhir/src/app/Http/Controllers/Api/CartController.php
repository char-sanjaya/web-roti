<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use App\Models\Setting;

class CartController extends Controller
{
    /**
     * Display the authenticated user's cart contents.
     */
    public function index()
    {
        $cartItems = Cart::with('product')->where('user_id', Auth::id())->get();
        // Menghitung subtotal dari semua item di keranjang
        $subtotal = $cartItems->sum(function ($item) {
            if ($item->product) {
                return $item->product->price * $item->quantity;
            }
            return 0;
        });

        // ===================================================================
        // =================== LOGIKA GRATIS ONGKIR DI SINI ==================
        // ===================================================================
        // 2. Ambil data minimal belanja dari database settings
        $freeShippingThreshold = (float) (Setting::where('key', 'free_shipping_threshold')->first()->value ?? 0);

        // 3. Tentukan apakah pengguna berhak mendapatkan gratis ongkir
        $isEligible = ($freeShippingThreshold > 0 && $subtotal >= $freeShippingThreshold);
        
        // 4. Hitung sisa belanja yang dibutuhkan jika belum memenuhi syarat
        $amountNeeded = $isEligible ? 0 : $freeShippingThreshold - $subtotal;

        if ($amountNeeded < 0) {
            $amountNeeded = 0; // Pastikan tidak negatif
        }

        // 5. Siapkan data promo untuk dikirim ke API
        $promoInfo = [
            'free_shipping_threshold' => $freeShippingThreshold,
            'is_eligible' => $isEligible,
            'amount_needed_for_free_shipping' => $amountNeeded ,
        ];
        // ===================================================================

        if($isEligible) {
            $shipping_cost = 0; // Jika memenuhi syarat, biaya ongkir menjadi 0
        } else {
            // Jika tidak memenuhi syarat, ambil biaya ongkir dari settings
            $shippingCost = (float) (Setting::where('key', 'shipping_cost')->first()->value ?? 0);
            
            $promoInfo['shipping_cost'] = $shippingCost; // Tambahkan biaya ongkir
        }

        return response()->json([
            'success' => true,
            'message' => 'Isi keranjang berhasil diambil.',
            'data' => [
                'items' => $cartItems,
                'subtotal' => $subtotal, // Nama diubah menjadi subtotal agar lebih jelas
                'promo_info' => $promoInfo, // <-- 6. Kirim informasi promo
                'shipping_cost' => $shippingCost ?? 0 // Tambahkan biaya ongkir jika tidak memenuhi syarat gratis ongkir
            ]
        ]);
    }

    /**
     * Add a product to the cart.
     */
    public function store(Request $request) // <-- Perubahan: Tidak lagi menerima $product dari URL
    {
        // Perubahan: Validasi sekarang mencakup product_id
        $validator = Validator::make($request->all(), [
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }

        $productId = $request->input('product_id');
        $quantity = $request->input('quantity');
        $user = Auth::user();

        $product = Product::find($productId);

        // Cek stok produk
        if ($product->quantity < $quantity) {
            return response()->json(['success' => false, 'message' => 'Stok produk tidak mencukupi.'], 400);
        }

        // Cek apakah produk sudah ada di keranjang
        $cartItem = Cart::where('user_id', $user->id)
                        ->where('product_id', $product->id)
                        ->first();

        if ($cartItem) {
            // Jika ada, update kuantitasnya
            $newQuantity = $cartItem->quantity + $quantity;
            if ($product->quantity < $newQuantity) {
                return response()->json(['success' => false, 'message' => 'Stok produk tidak mencukupi untuk jumlah yang diminta.'], 400);
            }
            $cartItem->increment('quantity', $quantity);
        } else {
            // Jika tidak ada, buat item baru
            $cartItem = Cart::create([
                'user_id' => $user->id,
                'product_id' => $product->id,
                'quantity' => $quantity,
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Produk berhasil ditambahkan ke keranjang.',
            'data' => $cartItem
        ], 201);
    }

    /**
     * Update the specified item's quantity in the cart.
     */
    public function update(Request $request, Cart $cart)
    {
        if ($cart->user_id !== Auth::id()) {
            return response()->json(['success' => false, 'message' => 'Akses ditolak.'], 403);
        }

        $validator = Validator::make($request->all(), [
            'quantity' => 'required|integer|min:1',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }

        if ($cart->product->quantity < $request->input('quantity')) {
            return response()->json(['success' => false, 'message' => 'Stok produk tidak mencukupi.'], 400);
        }

        $cart->update(['quantity' => $request->input('quantity')]);

        return response()->json([
            'success' => true,
            'message' => 'Jumlah produk di keranjang berhasil diperbarui.',
            'data' => $cart
        ]);
    }

    /**
     * Remove the specified item from the cart.
     */
    public function destroy(Cart $cart)
    {
        if ($cart->user_id !== Auth::id()) {
            return response()->json(['success' => false, 'message' => 'Akses ditolak.'], 403);
        }

        $cart->delete();

        return response()->json([
            'success' => true,
            'message' => 'Item berhasil dihapus dari keranjang.'
        ]);
    }
}
