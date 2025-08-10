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
        Schema::create('payments', function (Blueprint $table) {
            $table->id();

            // Mengubah foreign key dari booking_id menjadi order_id
            // Ini akan terhubung ke tabel 'orders'
            $table->foreignId('order_id')->constrained()->onDelete('cascade');

            $table->datetime('payment_date');
            $table->decimal('payment_amount', 10, 2);
            $table->string('payment_method');
            
            // Menyesuaikan status pembayaran untuk transaksi
            $table->enum('payment_status', ['pending', 'success', 'failed'])->default('pending');
            
            // Kolom untuk integrasi dengan payment gateway seperti Midtrans
            $table->string('transaction_id')->nullable(); // ID dari payment gateway
            $table->string('payment_token')->nullable(); // Token untuk frontend (misal: Snap Token Midtrans)
            $table->json('payment_details')->nullable(); // Untuk menyimpan response lengkap dari gateway
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
