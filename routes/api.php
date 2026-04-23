<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\PostController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Task 1 - Products (public)
Route::apiResource('products', ProductController::class);

// Task 2 - Posts (protected, requires login)
Route::apiResource('posts', PostController::class)->middleware('auth:sanctum');