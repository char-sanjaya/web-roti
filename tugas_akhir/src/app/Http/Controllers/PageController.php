<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product; // Mengganti Service dengan Product
use App\Models\Cart;
use Illuminate\Support\Facades\Auth;

/**
 * Class PageController
 *
 * Handles requests for static pages and the main product listing.
 *
 * @package App\Http\Controllers
 */
class PageController extends Controller
{
    /**
     * Display the home page.
     */
    public function index()
    {
        // Mengambil beberapa produk untuk ditampilkan di halaman utama
        $featuredProducts = Product::latest()->take(4)->get();
        return view('pages.home', compact('featuredProducts'));
    }

    /**
     * Display the about page.
     */
    public function about()
    {
        return view('pages.about');
    }

    /**
     * Display the contact page.
     */
    public function contact()
    {
        return view('pages.contact');
    }

    /**
     * Display a paginated list of all products.
     * Renamed from services() to products().
     */
    public function products()
    {
        // Mengganti nama variabel dan model
        $products = Product::latest()->paginate(12); // Menambahkan paginasi
        // Mengganti nama view dari 'service' menjadi 'products'
        return view('pages.products', compact('products'));
    }

    /**
     * Display the details for a single product.
     * Renamed from serviceDetail() to productDetail().
     */
    public function productDetail($id)
    {
        // Mengganti nama variabel dan model
        $product = Product::findOrFail($id);

        // Menambahkan properti dinamis 'is_in_cart' untuk kemudahan di frontend
        $product->is_in_cart = false;
        if (Auth::check()) {
            // Cek keranjang hanya jika user sudah login
            $cartItem = Cart::where('product_id', $id) // Mengganti service_id dengan product_id
                ->where('user_id', Auth::id())
                ->first();
            if ($cartItem) {
                $product->is_in_cart = true;
            }
        }
        
        // Mengganti nama view
        return view('pages.product-detail', compact('product'));
    }
}
