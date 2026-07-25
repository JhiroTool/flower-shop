<?php

namespace App\Http\Controllers;

use App\Services\CartService;

abstract class Controller extends \Illuminate\Routing\Controller
{
    protected ?CartService $cartService = null;

    protected function getCartService(): CartService
    {
        if (!$this->cartService) {
            $this->cartService = app(CartService::class);
        }
        return $this->cartService;
    }

    protected function respondWithSuccess(string $message, array $data = [], int $code = 200)
    {
        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => $data,
        ], $code);
    }

    protected function respondWithError(string $message, int $code = 400, array $errors = [])
    {
        return response()->json([
            'success' => false,
            'message' => $message,
            'errors' => $errors,
        ], $code);
    }
}
