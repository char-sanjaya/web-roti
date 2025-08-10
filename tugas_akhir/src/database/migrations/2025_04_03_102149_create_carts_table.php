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
        Schema::create('carts', function (Blueprint $table) {
            $table->id();

            // Foreign key ke tabel 'users' untuk mengetahui pemilik keranjang
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            
            // Mengganti 'service_id' menjadi 'product_id'
            // untuk mereferensikan produk yang ditambahkan ke keranjang
            $table->foreignId('product_id')->constrained()->onDelete('cascade');

            // Jumlah item dari produk yang sama di dalam keranjang
            $table->integer('quantity')->default(1);
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('carts');
    }
};
