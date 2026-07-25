<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Product::active()->with(['category:id,name,slug']);

        // Search
        if ($request->filled('search')) {
            $query->search($request->search);
        }

        // Category filter
        if ($request->filled('category')) {
            $query->whereHas('category', function ($q) use ($request) {
                $q->where('slug', $request->category);
            });
        }

        // Price range filter
        if ($request->filled('min_price')) {
            $query->where('price', '>=', $request->min_price);
        }
        if ($request->filled('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }

        // Feature filter
        if ($request->boolean('featured')) {
            $query->featured();
        }

        // In stock filter
        if ($request->boolean('in_stock')) {
            $query->inStock();
        }

        // Sorting
        $sortField = $request->sort ?? 'created_at';
        $sortDir = $request->direction ?? 'desc';
        $allowedSorts = ['name', 'price', 'created_at', 'rating'];
        if (in_array($sortField, $allowedSorts)) {
            if ($sortField === 'rating') {
                $query->withAvg('reviews', 'rating')->orderBy('reviews_avg_rating', $sortDir);
            } else {
                $query->orderBy($sortField, $sortDir);
            }
        }

        $perPage = min((int) $request->per_page, 50) ?: 12;

        $products = $query->paginate($perPage);

        return $this->respondWithSuccess('Products retrieved', [
            'products' => $products->items(),
            'pagination' => [
                'current_page' => $products->currentPage(),
                'last_page' => $products->lastPage(),
                'per_page' => $products->perPage(),
                'total' => $products->total(),
                'has_more' => $products->hasMorePages(),
            ],
        ]);
    }

    public function show(string $slug): JsonResponse
    {
        $product = Product::active()
            ->with([
                'category:id,name,slug',
                'reviews' => function ($query) {
                    $query->approved()->with('user:id,name')->latest()->limit(10);
                },
            ])
            ->where('slug', $slug)
            ->firstOrFail();

        $product->loadAvg('reviews', 'rating');

        $relatedProducts = Product::active()
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->limit(4)
            ->get();

        return $this->respondWithSuccess('Product retrieved', [
            'product' => $product,
            'related_products' => $relatedProducts,
        ]);
    }
}
