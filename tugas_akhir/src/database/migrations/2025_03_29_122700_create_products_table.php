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
        // Membuat tabel bernama 'products'
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('image')->nullable();
            // Mengganti 'service_name' menjadi 'name' yang lebih umum untuk produk
            $table->string('name');
            $table->text('description')->nullable();
            // Mengubah presisi harga untuk jangkauan yang lebih luas
            $table->decimal('price', 10, 2);
            $table->string('rating')->default('0');
            $table->integer('quantity')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Menyesuaikan agar menghapus tabel 'products' jika migrasi di-rollback
        Schema::dropIfExists('products');
    }
};