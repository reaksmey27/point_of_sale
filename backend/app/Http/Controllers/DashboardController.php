<?php

namespace App\Http\Controllers;

use App\Http\Resources\ProductResource;
use App\Models\Category;
use App\Models\Product;

class DashboardController extends Controller
{
    public function index()
    {
        $lowStockThreshold = 5;

        return response()->json([
            'total_products' => Product::count(),
            'total_categories' => Category::count(),
            'total_stock' => (int) Product::sum('stock'),
            'total_value' => (float) Product::sum('price'),
            'low_stock_threshold' => $lowStockThreshold,
            'low_stock_products' => ProductResource::collection(
                Product::with('category')
                    ->where('stock', '<=', $lowStockThreshold)
                    ->orderBy('stock')
                    ->limit(10)
                    ->get()
            ),
        ]);
    }
}
