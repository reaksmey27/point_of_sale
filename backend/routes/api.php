<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\DashboardController;


Route::get('/test', function () {
    return response()->json([
        'message' => 'POS API Working'
    ]);
});

Route::apiResource('categories', CategoryController::class);
Route::apiResource('products', ProductController::class);
Route::get('/dashboard', [DashboardController::class, 'index']);