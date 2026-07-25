<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ReviewController extends Controller
{
    public function index(Product $product): JsonResponse
    {
        $reviews = $product->reviews()
            ->approved()
            ->with('user:id,name,avatar')
            ->latest()
            ->paginate(10);

        $stats = [
            'average' => round($product->reviews()->approved()->avg('rating') ?? 0, 1),
            'total' => $product->reviews()->approved()->count(),
            'distribution' => [
                5 => $product->reviews()->approved()->where('rating', 5)->count(),
                4 => $product->reviews()->approved()->where('rating', 4)->count(),
                3 => $product->reviews()->approved()->where('rating', 3)->count(),
                2 => $product->reviews()->approved()->where('rating', 2)->count(),
                1 => $product->reviews()->approved()->where('rating', 1)->count(),
            ],
        ];

        return $this->respondWithSuccess('Reviews retrieved', [
            'reviews' => $reviews->items(),
            'stats' => $stats,
            'pagination' => [
                'current_page' => $reviews->currentPage(),
                'last_page' => $reviews->lastPage(),
                'total' => $reviews->total(),
            ],
        ]);
    }

    public function store(Request $request, Product $product): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['nullable', 'string', 'max:2000'],
            'images' => ['nullable', 'array'],
            'images.*' => ['image', 'max:2048'],
        ]);

        if ($validator->fails()) {
            return $this->respondWithError('Validation failed', 422, $validator->errors()->toArray());
        }

        $order = Order::where('user_id', auth()->id())
            ->whereHas('items', fn($q) => $q->where('product_id', $product->id))
            ->whereIn('status', ['delivered', 'shipped'])
            ->first();

        $existingReview = Review::where('product_id', $product->id)
            ->where('user_id', auth()->id())
            ->first();

        if ($existingReview) {
            return $this->respondWithError('You have already reviewed this product', 400);
        }

        $review = Review::create([
            'product_id' => $product->id,
            'user_id' => $request->user()->id,
            'order_id' => $order?->id,
            'rating' => $request->rating,
            'comment' => $request->comment,
            'is_approved' => !config('ecommerce.reviews.require_approval', true),
            'is_verified_purchase' => $order !== null,
        ]);

        return $this->respondWithSuccess('Review submitted successfully', [
            'review' => $review->load('user:id,name'),
        ], 201);
    }
}
