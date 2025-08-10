<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\CartController;
use App\Http\Controllers\Api\ProfileController; // <-- TAMBAHKAN INI
use App\Http\Controllers\OrderController;
use App\Http\Controllers\Api\BannerController; // <-- TAMBAHKAN INI
use App\Http\Controllers\Api\MidtransController; // <-- TAMBAHKAN INI

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/


// ===================================================================
// RUTE PUBLIK
// ===================================================================
Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);
Route::get('/products', [ProductController::class, 'index']);
Route::get('/products/bestsellers', [ProductController::class, 'bestsellers']);
Route::get('/products/{product}', [ProductController::class, 'show']);
Route::get('/banners', [BannerController::class, 'index']); // <-- TAMBAHKAN RUTE INI UNTUK MENDAPATKAN BANNER

Route::post('/midtrans/notification', [MidtransController::class, 'handleNotification']);
// ===================================================================
// RUTE TERPROTEKSI (PERLU OTENTIKASI)
// ===================================================================
Route::middleware('auth:sanctum')->group(function () {
    
    // API Keranjang
    Route::get('/cart', [CartController::class, 'index']);
    Route::post('/cart', [CartController::class, 'store']); // <--- Tidak lagi ada parameter di URL
    Route::patch('/cart/{cart}', [CartController::class, 'update']);
    Route::delete('/cart/{cart}', [CartController::class, 'destroy']);

    // API Checkout & Pesanan
    Route::post('/checkout', [OrderController::class, 'processCheckoutApi']);
    Route::get('/orders', [OrderController::class, 'historyApi']);
    Route::get('/orders/{order}', [OrderController::class, 'detailApi']);
    Route::get('/orders/{order}/track', [OrderController::class, 'trackingApi']);

    // ===================================================================
    // ======================== RUTE BARU DI SINI ========================
    // ===================================================================
    // API untuk Profil Pengguna
    Route::prefix('profile')->name('api.profile.')->group(function () {
        Route::get('/', [ProfileController::class, 'show']);
        Route::post('/update', [ProfileController::class, 'updateProfile']);
        Route::post('/password', [ProfileController::class, 'updatePassword']);
    });
});
