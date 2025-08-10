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
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            // Kolom 'key' akan menjadi nama unik untuk setiap pengaturan.
            // Contoh: 'store_banner', 'free_shipping_threshold'
            // 'unique()' memastikan tidak ada nama pengaturan yang sama.
            $table->string('key')->unique(); 
            
            // Kolom 'value' akan menyimpan nilai dari pengaturan tersebut.
            // Bisa berupa path gambar (untuk banner) atau angka (untuk gratis ongkir).
            // 'nullable()' berarti boleh kosong.
            $table->text('value')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
