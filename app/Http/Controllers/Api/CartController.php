<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CartController extends Controller
{
    public function index(): JsonResponse
    {
        $cart = $this->getCartService()->getSummary();

        return $this->respondWithSuccess('Cart retrieved', [
            'cart' => $cart,
        ]);
    }

    public function add(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'product_id' => ['required', 'exists:products,id'],
            'quantity' => ['required', 'integer', 'min:1', 'max:99'],
        ]);

        if ($validator->fails()) {
            return $this->respondWithError('Validation failed', 422, $validator->errors()->toArray());
        }

        $product = Product::active()->findOrFail($request->product_id);

        if (!$product->isInStock()) {
            return $this->respondWithError('Product is out of stock', 400);
        }

        if ($request->quantity > $product->stock) {
            return $this->respondWithError("Only {$product->stock} items available", 400);
        }

        $this->getCartService()->addItem($product, $request->quantity);

        return $this->respondWithSuccess('Item added to cart', [
            'cart' => $this->getCartService()->getSummary(),
        ]);
    }

    public function update(Request $request, int $productId): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'quantity' => ['required', 'integer', 'min:1', 'max:99'],
        ]);

        if ($validator->fails()) {
            return $this->respondWithError('Validation failed', 422, $validator->errors()->toArray());
        }

        $product = Product::active()->findOrFail($productId);

        $this->getCartService()->updateQuantity($product->id, $request->quantity);

        return $this->respondWithSuccess('Cart updated', [
            'cart' => $this->getCartService()->getSummary(),
        ]);
    }

    public function remove(int $productId): JsonResponse
    {
        $this->getCartService()->removeItem($productId);

        return $this->respondWithSuccess('Item removed from cart', [
            'cart' => $this->getCartService()->getSummary(),
        ]);
    }

    public function clear(): JsonResponse
    {
        $this->getCartService()->clearCart();

        return $this->respondWithSuccess('Cart cleared', [
            'cart' => $this->getCartService()->getSummary(),
        ]);
    }

    public function applyCoupon(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'code' => ['required', 'string', 'max:50'],
        ]);

        if ($validator->fails()) {
            return $this->respondWithError('Validation failed', 422, $validator->errors()->toArray());
        }

        $result = $this->getCartService()->applyCoupon($request->code);

        if (!$result['success']) {
            return $this->respondWithError($result['message'], 400);
        }

        return $this->respondWithSuccess($result['message'], [
            'cart' => $this->getCartService()->getSummary(),
        ]);
    }

    public function removeCoupon(): JsonResponse
    {
        $this->getCartService()->removeCoupon();

        return $this->respondWithSuccess('Coupon removed', [
            'cart' => $this->getCartService()->getSummary(),
        ]);
    }
}
