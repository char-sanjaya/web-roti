<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product; // Mengganti Service dengan Product
use Illuminate\Support\Facades\Storage;

/**
 * Class ProductController
 *
 * Handles all CRUD (Create, Read, Update, Delete) operations for products
 * from the admin dashboard. Replaces the old ServiceController.
 *
 * @package App\Http\Controllers
 */
class ProductController extends Controller
{
    /**
     * Display a listing of the products.
     */
    public function index()
    {
        $products = Product::latest()->paginate(10); // Mengganti Service dan menambah paginasi
        return view('dashboards.product.index', compact('products'));
    }

    /**
     * Show the form for creating a new product.
     */
    public function create()
    {
        return view('dashboards.product.create');
    }

    /**
     * Store a newly created product in storage.
     */
    public function store(Request $request)
    {
        // Menyesuaikan validasi untuk skema produk
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'quantity' => 'required|integer|min:0',
            'description' => 'required|string',
            'image' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        if ($request->hasFile('image')) {
            // Path penyimpanan diubah ke 'images/products'
            $path = $request->file('image')->store('images/products', 'public');
            $validated['image'] = $path; 
        }

        Product::create($validated);

        return redirect()->route('dashboard.products.index')
                         ->with('success', 'Produk berhasil ditambahkan.');
    }

    /**
     * Display the specified product.
     */
    public function show(Product $product)
    {
        return view('dashboards.product.show', compact('product'));
    }

    /**
     * Show the form for editing the specified product.
     */
    public function edit(Product $product)
    {
        return view('dashboards.product.edit', compact('product'));
    }

    /**
     * Update the specified product in storage.
     */
    public function update(Request $request, Product $product)
    {
        // Menyesuaikan validasi untuk skema produk
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'quantity' => 'required|integer|min:0',
            'description' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        if ($request->hasFile('image')) {
            // Hapus gambar lama jika ada
            if ($product->image) {
                Storage::disk('public')->delete('images/products/' . $product->image);
            }
            // Upload gambar baru dan update nama file
            $path = $request->file('image')->store('images/products', 'public');
            $validated['image'] = $path; // <-- Simpan path lengkap
        }

        $product->update($validated);

        return redirect()->route('dashboard.products.index')
                         ->with('success', 'Produk berhasil diperbarui.');
    }

    /**
     * Remove the specified product from storage.
     */
    public function destroy(Product $product)
    {
        // Hapus gambar dari storage jika ada
        if ($product->image) {
            Storage::disk('public')->delete('images/products/' . $product->image);
        }

        // Hapus record produk dari database
        $product->delete();

        return redirect()->route('dashboard.products.index')
                         ->with('success', 'Produk berhasil dihapus.');
    }
}
