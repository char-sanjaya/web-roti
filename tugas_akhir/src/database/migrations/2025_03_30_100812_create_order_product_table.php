<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Membuat tabel pivot 'order_product' untuk menghubungkan orders dan products
        Schema::create('order_product', function (Blueprint $table) {
            $table->id();

            // Foreign key ke tabel 'orders'
            $table->foreignId('order_id')->constrained()->onDelete('cascade');
            
            // Foreign key ke tabel 'products'
            $table->foreignId('product_id')->constrained()->onDelete('cascade');

            // Menambahkan kolom quantity untuk jumlah produk yang dibeli
            $table->integer('quantity')->unsigned();

            // Menyimpan harga per-item produk pada saat transaksi
            // Ini penting agar riwayat harga tidak berubah jika harga produk diupdate
            $table->decimal('price', 10, 2); 

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_product');
    }
};
