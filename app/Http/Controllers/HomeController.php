<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $featuredProducts = Product::active()
            ->featured()
            ->with(['category:id,name,slug'])
            ->withAvg('reviews', 'rating')
            ->take(8)
            ->get();

        $categories = Category::active()
            ->withCount('products')
            ->with(['children' => function ($q) {
                $q->active()->withCount('products');
            }])
            ->parentCategories()
            ->orderBy('sort_order')
            ->take(6)
            ->get();

        $newProducts = Product::active()
            ->withAvg('reviews', 'rating')
            ->latest()
            ->take(4)
            ->get();

        return view('home', compact('featuredProducts', 'categories', 'newProducts'));
    }
}
