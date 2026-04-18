<?php

use App\Http\Controllers\Api\AddressController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CartController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\MessageController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// --- Public Routes ---
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::get('/categories', [CategoryController::class, 'index']);
Route::get('/categories/{category}', [CategoryController::class, 'show']);

Route::get('/products', [ProductController::class, 'index']);
Route::get('/products/{slug}', [ProductController::class, 'show']);

// Guest Checkout Route
Route::post('/orders/checkout', [OrderController::class, 'placeOrder']);

// Public Message Route
Route::post('/messages', [MessageController::class, 'store']);

// --- Authenticated Routes (Sanctum) ---
Route::middleware('auth:sanctum')->group(function () {
    // User Profile
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);

    // Admin-Only Routes
    Route::middleware('admin')->group(function () {
        // Categories CRUD
        Route::post('/categories', [CategoryController::class, 'store']);
        Route::put('/categories/{category}', [CategoryController::class, 'update']);
        Route::delete('/categories/{category}', [CategoryController::class, 'destroy']);

        // Products CRUD
        Route::post('/products', [ProductController::class, 'store']);
        Route::put('/products/{product}', [ProductController::class, 'update']);
        Route::delete('/products/{product}', [ProductController::class, 'destroy']);
        Route::delete('/products/{product}/images/{image}', [ProductController::class, 'deleteImage']);

        // Order Management
        Route::get('/admin/orders', [OrderController::class, 'index']);
        Route::get('/admin/orders/{order}', [OrderController::class, 'show']);
        Route::patch('/admin/orders/{order}/status', [OrderController::class, 'updateStatus']);

        // Message Management
        Route::get('/admin/messages', [MessageController::class, 'index']);
        Route::get('/admin/messages/{message}', [MessageController::class, 'show']);
        Route::patch('/admin/messages/{message}/status', [MessageController::class, 'updateStatus']);
        Route::delete('/admin/messages/{message}', [MessageController::class, 'destroy']);
    });
});
