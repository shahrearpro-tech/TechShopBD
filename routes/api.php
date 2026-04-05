<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\BrandController;
use App\Http\Controllers\Api\Admin\SliderController;
use App\Http\Controllers\Api\Admin\SettingController;

// Public Routes
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::get('/products', [ProductController::class, 'index']);
Route::get('/products/{id}', [ProductController::class, 'show']);
Route::get('/categories', [CategoryController::class, 'index']);
Route::get('/categories/{id}', [CategoryController::class, 'show']);
Route::get('/brands', [BrandController::class, 'index']);
Route::get('/sliders', [SliderController::class, 'index']);

// Protected Routes
Route::group(['middleware' => ['auth:sanctum']], function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    // Admin Routes (To be protected by role middleware later)
    Route::get('/admin/stats', [\App\Http\Controllers\Api\AdminController::class, 'stats']);
    Route::get('/admin/orders', [\App\Http\Controllers\Api\AdminController::class, 'allOrders']);
    Route::get('/admin/orders/{id}', [\App\Http\Controllers\Api\AdminController::class, 'showOrder']);
    Route::put('/admin/orders/{id}/status', [\App\Http\Controllers\Api\AdminController::class, 'updateOrderStatus']);
    
    Route::post('/products', [ProductController::class, 'store']);
    Route::put('/products/{id}', [ProductController::class, 'update']);
    Route::delete('/products/{id}', [ProductController::class, 'destroy']);
    
    // Product Image Management
    Route::post('/products/{productId}/images', [\App\Http\Controllers\Api\ProductImageController::class, 'store']);
    Route::delete('/products/{productId}/images/{imageId}', [\App\Http\Controllers\Api\ProductImageController::class, 'destroy']);
    Route::put('/products/{productId}/images/reorder', [\App\Http\Controllers\Api\ProductImageController::class, 'reorder']);
    Route::put('/products/{productId}/images/{imageId}/primary', [\App\Http\Controllers\Api\ProductImageController::class, 'setPrimary']);
    
    Route::post('/categories', [CategoryController::class, 'store']);
    Route::put('/categories/{id}', [CategoryController::class, 'update']);
    Route::delete('/categories/{id}', [CategoryController::class, 'destroy']);
    
    // PC Builder (Authenticated user can save)
    Route::post('/pc-builder/save', [\App\Http\Controllers\Api\PCBuilderController::class, 'saveBuild']);

    // Reviews
    Route::post('/products/{id}/reviews', [\App\Http\Controllers\Api\ReviewController::class, 'store']);

    // Cart
    Route::get('/cart', [\App\Http\Controllers\Api\CartController::class, 'index']);
    Route::post('/cart/add', [\App\Http\Controllers\Api\CartController::class, 'addToCart']);
    Route::put('/cart/items/{id}', [\App\Http\Controllers\Api\CartController::class, 'updateItem']);
    Route::delete('/cart/items/{id}', [\App\Http\Controllers\Api\CartController::class, 'remoteItem']);

    // Slider Management
    Route::get('/admin/sliders', [SliderController::class, 'index']);
    Route::post('/admin/sliders', [SliderController::class, 'store']);
    Route::post('/admin/sliders/{id}', [SliderController::class, 'update']);
    Route::delete('/admin/sliders/{id}', [SliderController::class, 'destroy']);
    Route::post('/admin/sliders/{id}/toggle', [SliderController::class, 'toggleActive']);

    // Site Settings
    Route::get('/admin/settings', [SettingController::class, 'index']);
    Route::post('/admin/settings', [SettingController::class, 'update']);
    Route::get('/admin/slider-settings', [SettingController::class, 'getSliderSettings']);

    // Orders (Authenticated)
    Route::get('/orders', [\App\Http\Controllers\Api\OrderController::class, 'index']);
    Route::get('/orders/{id}', [\App\Http\Controllers\Api\OrderController::class, 'show']);
});

Route::get('/slider-settings', [SettingController::class, 'getSliderSettings']);

// Public Order Submission (Supports Guest Checkout)
Route::post('/orders', [\App\Http\Controllers\Api\OrderController::class, 'store']);

// Public Review Routes
Route::get('/products/{id}/reviews', [\App\Http\Controllers\Api\ReviewController::class, 'index']);

// Public PC Builder Routes
Route::get('/pc-builder/components/{type}', [\App\Http\Controllers\Api\PCBuilderController::class, 'getComponents']);
Route::post('/pc-builder/check-compatibility', [\App\Http\Controllers\Api\PCBuilderController::class, 'checkCompatibility']);
Route::post('/pc-builder/ai-recommendation', [\App\Http\Controllers\Api\PCBuilderController::class, 'getAiRecommendation']);
