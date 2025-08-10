<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage; // <-- Pastikan ini di-import
use Illuminate\Support\Facades\DB; // <-- Pastikan ini di-import

class ProductController extends Controller
{
    /**
     * Display a paginated listing of the products.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function index()
    {
        try {
            // Mengambil produk terbaru dengan paginasi (10 item per halaman)
            $products = Product::latest()->paginate(10);

            return response()->json([
                'success' => true,
                'message' => 'Data produk berhasil diambil.',
                'data' => $products
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data produk.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified product.
     *
     * @param  \App\Models\Product  $product
     * @return \Illuminate\Http\JsonResponse
     */
    public function show(Product $product)
    {
        // Laravel's route model binding akan otomatis mencari produk berdasarkan ID
        // dan akan mengirim 404 Not Found jika tidak ditemukan.

        return response()->json([
            'success' => true,
            'message' => 'Detail produk berhasil diambil.',
            'data' => $product
        ]);
    }

    /**
     * Display a listing of the best-selling products.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function bestsellers()
    {
        try {
            // 2. Query untuk mencari produk terlaris
            $bestsellers = Product::select(
                    'products.*',
                    // Menghitung total kuantitas yang terjual dari tabel pivot
                    DB::raw('SUM(order_product.quantity) as total_sold')
                )
                // Gabungkan dengan tabel pivot order_product
                ->join('order_product', 'products.id', '=', 'order_product.product_id')
                // Gabungkan juga dengan tabel orders untuk memfilter status
                ->join('orders', 'order_product.order_id', '=', 'orders.id')
                // Hanya hitung dari pesanan yang sudah 'completed'
                ->where('orders.status', 'completed')
                // Kelompokkan berdasarkan ID produk agar SUM() bekerja dengan benar
                ->groupBy('products.id')
                // Urutkan dari yang paling banyak terjual
                ->orderByDesc('total_sold')
                // Ambil 5 produk teratas
                ->limit(3)
                ->get();

            return response()->json([
                'success' => true,
                'message' => 'Data produk terlaris berhasil diambil.',
                'data' => $bestsellers
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data produk terlaris.',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
