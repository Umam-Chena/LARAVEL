<?php

use App\Http\Controllers\Api\PostController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\CategoryController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Posts
Route::apiResource('posts', PostController::class);

// Products
Route::apiResource('products', ProductController::class);

// Categories
Route::apiResource('categories', CategoryController::class);

// Checkout & Webhooks
Route::post('/checkout', [\App\Http\Controllers\Api\CheckoutController::class, 'store']);
Route::post('/webhooks/xendit', [\App\Http\Controllers\Api\XenditWebhookController::class, 'handleWebhook']);

// Profile
Route::get('/profile', [\App\Http\Controllers\Api\ProfileController::class, 'show']);

// User (Sanctum)
Route::middleware(['auth:sanctum'])->get('/user', function (Request $request) {
    return $request->user();
});
