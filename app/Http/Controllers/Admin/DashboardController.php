<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $products = Product::with('category')->paginate(10);
        $categories = Category::all();
        
        $bestSellers = [];
        
        foreach ($categories as $category) {
            $bestSeller = Product::where('category_id', $category->id)
                ->withCount(['orderItems as total_sold' => function ($query) {
                    $query->select(DB::raw('SUM(quantity)'));
                }])
                ->orderByDesc('total_sold')
                ->first();
            
            $bestSellers[$category->name] = $bestSeller;
        }
        
        return view('admin.dashboard', compact('products', 'bestSellers', 'categories'));
    }

    public function categoryBestSellers($categorySlug)
    {
        $category = Category::where('name', strtolower($categorySlug))->firstOrFail();

        $products = Product::where('category_id', $category->id)
            ->withCount(['orderItems as total_sold' => function ($query) {
                $query->select(DB::raw('SUM(quantity)'));
            }])
            ->orderByDesc('total_sold')
            ->get();

        // Prepare chart data for this category
        $chartData = [
            'labels' => $products->pluck('name'),
            'data' => $products->pluck('total_sold'),
            'colors' => ['#F97316', '#FB923C', '#FDBA74', '#FED7AA', '#FFEDD5', '#FED7AA', '#FDBA74', '#FB923C', '#F97316', '#EA580C']
        ];

        return view('admin.category-best-sellers', compact('products', 'category', 'chartData'));
    }
}
