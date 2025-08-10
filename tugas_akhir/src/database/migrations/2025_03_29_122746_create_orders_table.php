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
        // Mengganti nama tabel dari 'bookings' menjadi 'orders'
        Schema::create('orders', function (Blueprint $table) {
            $table->id();

            // Menambahkan nomor pesanan yang unik untuk identifikasi
            $table->string('order_number')->unique();

            // Foreign key ke tabel users, jika user dihapus, pesanan juga terhapus
            $table->foreignId('user_id')->constrained()->onDelete('cascade');

            // Menyimpan informasi pengiriman langsung di tabel order
            // untuk menjaga data historis jika user mengganti profilnya
            $table->string('name');
            $table->string('address');
            $table->string('phone');
            // Tanggal pesanan dikirim kapan
            $table->date('order_date')->nullable();

            // Menyesuaikan status pesanan untuk alur e-commerce
            $table->enum('status', ['pending', 'processing', 'shipped', 'completed', 'canceled', 'refunded'])->default('pending');
            
            // Kolom untuk menyimpan total harga sebelum ongkir dan pajak
            $table->decimal('subtotal', 10, 2);
            // Biaya pengiriman
            $table->decimal('shipping_fee', 10, 2)->default(0);
            // Total harga keseluruhan (subtotal + shipping_fee)
            $table->decimal('total_price', 10, 2);
            
            // Status pembayaran
            $table->enum('payment_status', ['unpaid', 'paid', 'failed'])->default('unpaid');
            // Menyimpan metode pembayaran yang digunakan
            $table->string('payment_method')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
