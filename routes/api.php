<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CartController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\ReviewController;
use App\Http\Controllers\Api\WishlistController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::prefix('auth')->group(function () {
        Route::post('/register', [AuthController::class, 'register']);
        Route::post('/login', [AuthController::class, 'login']);
        Route::post('/forgot-password', [AuthController::class, 'forgotPassword']);
        Route::post('/reset-password', [AuthController::class, 'resetPassword']);
    });

    Route::get('/products', [ProductController::class, 'index']);
    Route::get('/products/{slug}', [ProductController::class, 'show']);
    Route::get('/categories', [CategoryController::class, 'index']);
    Route::get('/categories/{slug}', [CategoryController::class, 'show']);
    Route::get('/products/{product}/reviews', [ReviewController::class, 'index']);

    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/auth/logout', [AuthController::class, 'logout']);
        Route::get('/auth/profile', [AuthController::class, 'profile']);
        Route::put('/auth/profile', [AuthController::class, 'updateProfile']);

        Route::get('/cart', [CartController::class, 'index']);
        Route::post('/cart/add', [CartController::class, 'add']);
        Route::put('/cart/update/{productId}', [CartController::class, 'update']);
        Route::delete('/cart/remove/{productId}', [CartController::class, 'remove']);
        Route::post('/cart/clear', [CartController::class, 'clear']);
        Route::post('/cart/apply-coupon', [CartController::class, 'applyCoupon']);
        Route::post('/cart/remove-coupon', [CartController::class, 'removeCoupon']);

        Route::get('/orders', [OrderController::class, 'index']);
        Route::post('/orders', [OrderController::class, 'store']);
        Route::get('/orders/{order}', [OrderController::class, 'show']);
        Route::get('/orders/track/{orderNumber}', [OrderController::class, 'track']);

        Route::post('/products/{product}/reviews', [ReviewController::class, 'store']);

        Route::get('/wishlist', [WishlistController::class, 'index']);
        Route::post('/wishlist/toggle', [WishlistController::class, 'toggle']);
        Route::post('/wishlist/check', [WishlistController::class, 'check']);

        Route::middleware(\App\Http\Middleware\AdminMiddleware::class)->prefix('admin')->group(function () {
            Route::apiResource('products', \App\Http\Controllers\Admin\ProductController::class)->except(['create', 'edit']);
            Route::apiResource('categories', \App\Http\Controllers\Admin\CategoryController::class)->except(['create', 'edit']);
            Route::get('orders', [\App\Http\Controllers\Admin\OrderController::class, 'index']);
            Route::get('orders/{order}', [\App\Http\Controllers\Admin\OrderController::class, 'show']);
            Route::post('orders/{order}/status', [\App\Http\Controllers\Admin\OrderController::class, 'updateStatus']);
            Route::apiResource('users', \App\Http\Controllers\Admin\UserController::class)->except(['create', 'edit']);
            Route::apiResource('coupons', \App\Http\Controllers\Admin\CouponController::class)->except(['create', 'edit']);
            Route::get('dashboard/stats', [\App\Http\Controllers\Admin\DashboardController::class, 'apiStats']);
        });
    });
});
