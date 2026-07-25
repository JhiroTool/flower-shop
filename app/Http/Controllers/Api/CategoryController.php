<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\JsonResponse;

class CategoryController extends Controller
{
    public function index(): JsonResponse
    {
        $categories = Category::active()
            ->withCount('products')
            ->parentCategories()
            ->with(['children' => function ($query) {
                $query->active()->withCount('products');
            }])
            ->orderBy('sort_order')
            ->get();

        return $this->respondWithSuccess('Categories retrieved', [
            'categories' => $categories,
        ]);
    }

    public function show(string $slug): JsonResponse
    {
        $category = Category::active()
            ->withCount('products')
            ->where('slug', $slug)
            ->firstOrFail();

        $products = $category->products()
            ->active()
            ->withAvg('reviews', 'rating')
            ->paginate(12);

        return $this->respondWithSuccess('Category retrieved', [
            'category' => $category,
            'products' => $products->items(),
            'pagination' => [
                'current_page' => $products->currentPage(),
                'last_page' => $products->lastPage(),
                'total' => $products->total(),
            ],
        ]);
    }
}
