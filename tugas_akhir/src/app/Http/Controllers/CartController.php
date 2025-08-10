<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product; // Mengganti Service dengan Product
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Class CartController
 *
 * Handles all logic related to the user's shopping cart.
 * All instances of 'Service' have been replaced with 'Product'.
 * Includes stock validation.
 *
 * @package App\Http\Controllers
 */
class CartController extends Controller
{
    /**
     * Display the user's shopping cart contents.
     */
    public function index()
    {
        // Mengganti relasi 'service' menjadi 'product'
        $cartItems = Cart::with('product')
            ->where('user_id', Auth::id())
            ->get();
        
        return view('pages.cart.index', compact('cartItems'));
    }

    /**
     * Add a product to the shopping cart.
     */
    public function add(Request $request, $productId)
    {
        $product = Product::findOrFail($productId);
        $user = Auth::user();
        $quantity = $request->input('quantity', 1); // Ambil quantity dari request, default 1

        // Validasi: Pastikan produk masih ada stok
        if ($product->quantity < $quantity) {
            return back()->with('error', 'Stok produk tidak mencukupi.');
        }

        // Cari apakah produk sudah ada di keranjang user
        $cartItem = Cart::where('user_id', $user->id)
            ->where('product_id', $productId) // Mengganti service_id dengan product_id
            ->first();

        if ($cartItem) {
            // Jika sudah ada, update quantity
            $newQuantity = $cartItem->quantity + $quantity;
            
            // Validasi lagi agar total di keranjang tidak melebihi stok
            if ($product->quantity < $newQuantity) {
                return back()->with('error', 'Stok produk tidak mencukupi untuk jumlah yang diminta.');
            }
            $cartItem->quantity = $newQuantity;
            $cartItem->save();

        } else {
            // Jika belum ada, buat item baru di keranjang
            Cart::create([
                'user_id' => $user->id,
                'product_id' => $product->id, // Mengganti service_id dengan product_id
                'quantity' => $quantity,
            ]);
        }

        return redirect()->route('cart.index')->with('success', 'Produk berhasil ditambahkan ke keranjang.');
    }

    /**
     * Update the quantity of a specific item in the cart.
     */
    public function update(Request $request, $cartId)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);
        
        // Cari item di keranjang milik user yang sedang login
        $cartItem = Cart::where('id', $cartId)->where('user_id', Auth::id())->firstOrFail();
        
        // Dapatkan info produk untuk cek stok
        $product = Product::findOrFail($cartItem->product_id);

        if ($product->quantity < $request->quantity) {
             return back()->with('error', 'Stok produk tidak mencukupi.');
        }

        $cartItem->update(['quantity' => $request->quantity]);

        return back()->with('success', 'Jumlah produk di keranjang berhasil diperbarui.');
    }

    /**
     * Remove an item from the shopping cart.
     */
    public function remove($cartId)
    {
        // Pastikan item yang dihapus adalah milik user yang sedang login
        $cartItem = Cart::where('id', $cartId)->where('user_id', Auth::id())->firstOrFail();
        $cartItem->delete();

        return back()->with('success', 'Produk berhasil dihapus dari keranjang.');
    }

    // --- API Methods ---

    /**
     * [API] Add a product to the cart.
     */
    public function addApi(Request $request, $productId)
    {
        $product = Product::findOrFail($productId);
        $user = Auth::user();
        $quantity = $request->input('quantity', 1);

        if ($product->quantity < $quantity) {
            return response()->json(['success' => false, 'message' => 'Stok produk tidak mencukupi.'], 400);
        }

        $cartItem = Cart::where('user_id', $user->id)->where('product_id', $productId)->first();

        if ($cartItem) {
            $newQuantity = $cartItem->quantity + $quantity;
            if ($product->quantity < $newQuantity) {
                 return response()->json(['success' => false, 'message' => 'Stok produk tidak mencukupi untuk jumlah yang diminta.'], 400);
            }
            $cartItem->update(['quantity' => $newQuantity]);
        } else {
            Cart::create([
                'user_id' => $user->id,
                'product_id' => $product->id,
                'quantity' => $quantity,
            ]);
        }

        return response()->json(['success' => true, 'message' => 'Produk ditambahkan ke keranjang.']);
    }

    /**
     * [API] Remove an item from the cart.
     */
    public function removeApi($cartId)
    {
        $cartItem = Cart::where('id', $cartId)->where('user_id', Auth::id())->first();
        
        if (!$cartItem) {
            return response()->json(['success' => false, 'message' => 'Item tidak ditemukan di keranjang.'], 404);
        }

        $cartItem->delete();
        
        return response()->json(['success' => true, 'message' => 'Item berhasil dihapus dari keranjang.']);
    }
}
