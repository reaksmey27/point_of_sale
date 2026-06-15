<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/test', function () {
    return response()->json([
        'message' => 'POS API Working',
    ]);
});

Route::get('/dashboard', [DashboardController::class, 'index']);

Route::apiResource('categories', CategoryController::class);
Route::apiResource('products', ProductController::class);

Route::fallback(function () {
    return response()->json([
        'message' => 'Endpoint not found.',
    ], 404);
});
