<?php

use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\CouponController as AdminCouponController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Public routes
Route::get('/', [HomeController::class, 'index'])->name('home');

// Product routes
Route::prefix('products')->name('products.')->group(function () {
    Route::get('/', [\App\Http\Controllers\ProductController::class, 'index'])->name('index');
    Route::get('/{product:slug}', [\App\Http\Controllers\ProductController::class, 'show'])->name('show');
});

// Category routes
Route::get('/categories/{category:slug}', [\App\Http\Controllers\CategoryController::class, 'show'])->name('categories.show');

// Cart routes
Route::prefix('cart')->name('cart.')->group(function () {
    Route::get('/', [\App\Http\Controllers\CartController::class, 'index'])->name('index');
    Route::post('/add', [\App\Http\Controllers\CartController::class, 'add'])->name('add');
    Route::post('/update/{productId}', [\App\Http\Controllers\CartController::class, 'update'])->name('update');
    Route::post('/remove/{productId}', [\App\Http\Controllers\CartController::class, 'remove'])->name('remove');
    Route::post('/apply-coupon', [\App\Http\Controllers\CartController::class, 'applyCoupon'])->name('apply-coupon');
    Route::post('/remove-coupon', [\App\Http\Controllers\CartController::class, 'removeCoupon'])->name('remove-coupon');
});

// Authentication routes (provided by Laravel Breeze/Jetstream)
require __DIR__ . '/auth.php';

// Authenticated user routes
Route::middleware(['auth'])->group(function () {
    // Dashboard
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Checkout
    Route::prefix('checkout')->name('checkout.')->group(function () {
        Route::get('/', [\App\Http\Controllers\CheckoutController::class, 'index'])->name('index');
        Route::post('/process', [\App\Http\Controllers\CheckoutController::class, 'process'])->name('process');
        Route::get('/success/{order}', [\App\Http\Controllers\CheckoutController::class, 'success'])->name('success');
        Route::get('/cancel', [\App\Http\Controllers\CheckoutController::class, 'cancel'])->name('cancel');
    });

    // Orders
    Route::prefix('orders')->name('orders.')->group(function () {
        Route::get('/', [\App\Http\Controllers\OrderController::class, 'index'])->name('index');
        Route::get('/{order}', [\App\Http\Controllers\OrderController::class, 'show'])->name('show');
        Route::get('/track/{orderNumber}', [\App\Http\Controllers\OrderController::class, 'track'])->name('track');
    });

    // Profile
    Route::prefix('profile')->name('profile.')->group(function () {
        Route::get('/', [\App\Http\Controllers\ProfileController::class, 'index'])->name('index');
        Route::get('/edit', [\App\Http\Controllers\ProfileController::class, 'edit'])->name('edit');
        Route::put('/update', [\App\Http\Controllers\ProfileController::class, 'update'])->name('update');
        Route::put('/password', [\App\Http\Controllers\ProfileController::class, 'updatePassword'])->name('password');
    });

    // Wishlist
    Route::prefix('wishlist')->name('wishlist.')->group(function () {
        Route::get('/', [\App\Http\Controllers\WishlistController::class, 'index'])->name('index');
        Route::post('/toggle', [\App\Http\Controllers\WishlistController::class, 'toggle'])->name('toggle');
    });

    // Reviews
    Route::post('/reviews/{product}', [\App\Http\Controllers\ReviewController::class, 'store'])->name('reviews.store');
});

// Admin routes
Route::prefix('admin')->name('admin.')->middleware(['auth', \App\Http\Middleware\AdminMiddleware::class])->group(function () {
    // Dashboard
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::get('/api/stats', [AdminDashboardController::class, 'apiStats'])->name('api.stats');

    // Products
    Route::resource('products', AdminProductController::class)->except('show');
    Route::get('/products/export', [AdminProductController::class, 'export'])->name('products.export');

    // Categories
    Route::resource('categories', AdminCategoryController::class)->except('show');

    // Orders
    Route::resource('orders', AdminOrderController::class)->only(['index', 'show']);
    Route::post('/orders/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.status');
    Route::get('/orders/{order}/invoice', [AdminOrderController::class, 'invoice'])->name('orders.invoice');

    // Users
    Route::resource('users', AdminUserController::class);

    // Coupons
    Route::resource('coupons', AdminCouponController::class);

    // Analytics
    Route::get('/analytics', [AdminDashboardController::class, 'index'])->name('analytics');
});
