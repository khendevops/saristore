<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $categorySlug = $request->get('category');
        
        $query = Product::with('category');
        $categories = Category::all();
        
        if ($categorySlug) {
            $category = Category::where('name', 'like', $categorySlug)->first();
            if ($category) {
                $query->where('category_id', $category->id);
            }
        }
        
        $products = $query->paginate(12);
        
        // Get best sellers per category for the homepage
        $categoryProducts = [];
        foreach ($categories as $category) {
            $categoryProducts[$category->name] = Product::with('category')
                ->where('category_id', $category->id)
                ->where('stock', '>', 0)
                ->orderBy('created_at', 'desc')
                ->limit(4)
                ->get();
        }
        
        return view('home', compact('products', 'categories', 'categorySlug', 'categoryProducts'));
    }
}
