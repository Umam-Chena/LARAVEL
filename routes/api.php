<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\PostController;

// Posts
Route::apiResource('posts', PostController::class);

// Products
Route::apiResource('products', ProductController::class);

// User (Sanctum)
Route::middleware(['auth:sanctum'])->get('/user', function (Request $request) {
    return $request->user();
});