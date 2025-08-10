<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\WorkerController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\AccountController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\TransactionHistoryController;
use App\Http\Controllers\WebhookController;
use App\Http\Controllers\SettingController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

//======================================================================
// Public Routes
//======================================================================
Route::get('/', [PageController::class, 'index'])->name('home');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');

// Product pages (formerly Services)
Route::get('/products', [PageController::class, 'products'])->name('products.index');
Route::get('/products/{product}', [PageController::class, 'productDetail'])->name('products.show');

// Authentication Routes
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Password Reset Routes
Route::get('forgot-password', [AuthController::class, 'showLinkRequestForm'])->name('password.request');
Route::post('forgot-password', [AuthController::class, 'sendResetLinkEmail'])->name('password.email');
Route::get('reset-password/{token}', [AuthController::class, 'showResetForm'])->name('password.reset');
Route::post('reset-password', [AuthController::class, 'reset'])->name('password.update');

// Payment Redirect Routes
Route::get('/payment/success', [OrderController::class, 'success'])->name('payment.success');
Route::get('/payment/pending', [OrderController::class, 'pending'])->name('payment.pending');
Route::get('/payment/failed', [OrderController::class, 'failed'])->name('payment.failed');

// Webhook Route (MUST be excluded from CSRF verification in App/Http/Middleware/VerifyCsrfToken.php)
Route::post('/webhooks/midtrans', [WebhookController::class, 'midtransCallback'])->name('webhooks.midtrans');


//======================================================================
// Authenticated User Routes
//======================================================================
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Cart Management
    Route::prefix('cart')->name('cart.')->group(function () {
        Route::get('/', [CartController::class, 'index'])->name('index');
        Route::post('/add/{product}', [CartController::class, 'add'])->name('add');
        Route::patch('/update/{cart}', [CartController::class, 'update'])->name('update');
        Route::delete('/remove/{cart}', [CartController::class, 'remove'])->name('remove');
        Route::get('/count', fn() => response()->json(['count' => \App\Models\Cart::where('user_id', auth()->id())->count()]))->name('count');
    });

    // Checkout Process
    Route::get('/checkout', [OrderController::class, 'checkout'])->name('checkout.index');
    Route::post('/checkout', [OrderController::class, 'processCheckout'])->name('checkout.process');

    // User Account Management
    Route::prefix('account')->name('account.')->group(function () {
        Route::get('/profile', [AccountController::class, 'profile'])->name('profile');
        Route::put('/profile', [AccountController::class, 'updateProfile'])->name('profile.update');
        Route::put('/password', [AccountController::class, 'updatePassword'])->name('password.update');
        
        Route::get('/orders', [AccountController::class, 'orderHistory'])->name('orders.index');
        Route::get('/orders/{order}', [AccountController::class, 'orderDetail'])->name('orders.show');
        Route::post('/orders/{order}/cancel', [AccountController::class, 'cancelOrder'])->name('orders.cancel');
    });
});

//======================================================================
// Staff & Admin Routes (Dashboard)
//======================================================================
Route::middleware(['auth', 'is_staff'])->prefix('admin')->name('dashboard.')->group(function () {

    // Worker's own task history
    Route::prefix('tasks')->name('tasks.')->group(function () {
        Route::get('/', [TransactionHistoryController::class, 'index'])->name('index');
        Route::get('/{history}', [TransactionHistoryController::class, 'show'])->name('show');
        Route::post('/{history}/complete', [TransactionHistoryController::class, 'markAsCompleted'])->name('complete');
    });

    // Admin-only Routes
    Route::middleware('is_admin')->group(function () {
        // Product Management (CRUD)
        Route::resource('products', ProductController::class)->except(['show']);

        // Worker Management (CRUD)
        Route::resource('workers', WorkerController::class)->except(['show']);
        
        // Order Management
        Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
        Route::get('/orders/{order}', [OrderController::class, 'detail'])->name('orders.detail');
        Route::post('/orders/{order}/assign-worker', [OrderController::class, 'setWorker'])->name('orders.setWorker');
        Route::patch('/orders/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.updateStatus');
        // Payment Management
        Route::get('/payments', [PaymentController::class, 'index'])->name('payments.index');
        Route::get('/payments/{payment}', [PaymentController::class, 'show'])->name('payments.show');
        Route::patch('/payments/{payment}/status', [PaymentController::class, 'updateStatus'])->name('payments.updateStatus');
        Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
        Route::post('/settings', [SettingController::class, 'update'])->name('settings.update');
        // Admin view for all transaction histories
        Route::put('/tasks/{history}', [TransactionHistoryController::class, 'update'])->name('tasks.update');
    });
});

//======================================================================
// Owner Routes
//======================================================================
Route::middleware(['auth', 'is_owner'])->prefix('owner')->name('owner.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'ownerIndex'])->name('dashboard.owner.index');
    
    // Owner-specific routes can be added here
    // For example, managing all users, workers, and viewing overall metrics
});
