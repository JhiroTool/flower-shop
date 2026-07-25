<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    public function index(): View
    {
        $cartService = $this->getCartService();
        $cart = $cartService->getSummary();

        return view('cart.index', compact('cart'));
    }

    public function add(Request $request): RedirectResponse
    {
        $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'quantity' => ['required', 'integer', 'min:1', 'max:99'],
        ]);

        $product = Product::active()->findOrFail($request->product_id);

        if (!$product->isInStock()) {
            return redirect()->back()->with('error', 'This product is out of stock.');
        }

        $this->getCartService()->addItem($product, $request->quantity);

        return redirect()->route('cart.index')->with('success', 'Item added to cart!');
    }

    public function update(Request $request, $productId): RedirectResponse
    {
        $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:99'],
        ]);

        $this->getCartService()->updateQuantity((int) $productId, $request->quantity);

        return redirect()->route('cart.index')->with('success', 'Cart updated.');
    }

    public function remove($productId): RedirectResponse
    {
        $this->getCartService()->removeItem((int) $productId);

        return redirect()->route('cart.index')->with('success', 'Item removed from cart.');
    }

    public function applyCoupon(Request $request): RedirectResponse
    {
        $request->validate([
            'code' => ['required', 'string', 'max:50'],
        ]);

        $result = $this->getCartService()->applyCoupon($request->code);

        if (!$result['success']) {
            return redirect()->back()->with('error', $result['message']);
        }

        return redirect()->route('cart.index')->with('success', $result['message']);
    }

    public function removeCoupon(): RedirectResponse
    {
        $this->getCartService()->removeCoupon();

        return redirect()->route('cart.index')->with('success', 'Coupon removed.');
    }
}
