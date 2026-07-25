<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class WishlistController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $products = $request->user()
            ->wishlistItems()
            ->with('category')
            ->paginate(12);

        return $this->respondWithSuccess('Wishlist retrieved', [
            'products' => $products->items(),
            'pagination' => [
                'current_page' => $products->currentPage(),
                'last_page' => $products->lastPage(),
                'total' => $products->total(),
            ],
        ]);
    }

    public function toggle(Request $request): JsonResponse
    {
        $request->validate([
            'product_id' => ['required', 'exists:products,id'],
        ]);

        $product = Product::findOrFail($request->product_id);

        $exists = $request->user()->wishlistItems()
            ->where('product_id', $product->id)
            ->exists();

        if ($exists) {
            $request->user()->wishlistItems()->detach($product->id);
            $message = 'Removed from wishlist';
            $isWishlisted = false;
        } else {
            $request->user()->wishlistItems()->attach($product->id);
            $message = 'Added to wishlist';
            $isWishlisted = true;
        }

        return $this->respondWithSuccess($message, [
            'is_wishlisted' => $isWishlisted,
        ]);
    }

    public function check(Request $request): JsonResponse
    {
        $request->validate([
            'product_ids' => ['required', 'array'],
            'product_ids.*' => ['exists:products,id'],
        ]);

        $wishlistedIds = $request->user()
            ->wishlistItems()
            ->whereIn('product_id', $request->product_ids)
            ->pluck('product_id')
            ->toArray();

        return $this->respondWithSuccess('Wishlist status retrieved', [
            'wishlisted_ids' => $wishlistedIds,
        ]);
    }
}
