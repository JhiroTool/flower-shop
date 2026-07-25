<?php

namespace App\Services;

use App\Models\Coupon;
use App\Models\Product;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Session;

class CartService
{
    protected string $sessionKey = 'cart';

    public function getCart(): Collection
    {
        return collect(Session::get($this->sessionKey, []));
    }

    public function addItem(Product $product, int $quantity = 1, array $options = []): void
    {
        $cart = $this->getCart();

        $existingItem = $cart->firstWhere('product_id', $product->id);

        if ($existingItem) {
            $existingItem['quantity'] += $quantity;
            $existingItem['subtotal'] = $existingItem['price'] * $existingItem['quantity'];
            $cart = $cart->map(function ($item) use ($existingItem) {
                return $item['product_id'] === $existingItem['product_id'] ? $existingItem : $item;
            });
        } else {
            $cart->push([
                'product_id' => $product->id,
                'name' => $product->name,
                'slug' => $product->slug,
                'price' => $product->price,
                'quantity' => $quantity,
                'subtotal' => $product->price * $quantity,
                'image' => $product->image_url,
                'options' => $options,
                'stock' => $product->stock,
            ]);
        }

        Session::put($this->sessionKey, $cart->values()->toArray());
    }

    public function updateQuantity(int $productId, int $quantity): void
    {
        $cart = $this->getCart();

        $cart = $cart->map(function ($item) use ($productId, $quantity) {
            if ($item['product_id'] === $productId) {
                $item['quantity'] = max(1, min($quantity, $item['stock']));
                $item['subtotal'] = $item['price'] * $item['quantity'];
            }
            return $item;
        });

        Session::put($this->sessionKey, $cart->values()->toArray());
    }

    public function removeItem(int $productId): void
    {
        $cart = $this->getCart()->filter(fn($item) => $item['product_id'] !== $productId);
        Session::put($this->sessionKey, $cart->values()->toArray());
    }

    public function clearCart(): void
    {
        Session::forget($this->sessionKey);
        Session::forget('coupon');
    }

    public function getItemCount(): int
    {
        return $this->getCart()->sum('quantity');
    }

    public function getSubtotal(): float
    {
        return $this->getCart()->sum('subtotal');
    }

    public function getTotal(): float
    {
        $subtotal = $this->getSubtotal();
        $discount = $this->getDiscountAmount();
        return max(0, $subtotal - $discount);
    }

    public function isEmpty(): bool
    {
        return $this->getCart()->isEmpty();
    }

    public function applyCoupon(string $code): array
    {
        $coupon = Coupon::active()->where('code', $code)->first();

        if (!$coupon) {
            return ['success' => false, 'message' => 'Invalid coupon code.'];
        }

        if (!$coupon->isValid()) {
            return ['success' => false, 'message' => 'This coupon has expired or is no longer valid.'];
        }

        if ($this->getSubtotal() < ($coupon->min_order_amount ?? 0)) {
            return [
                'success' => false,
                'message' => "Minimum order amount of \${$coupon->min_order_amount} required for this coupon."
            ];
        }

        Session::put('coupon', [
            'id' => $coupon->id,
            'code' => $coupon->code,
            'type' => $coupon->type,
            'value' => $coupon->value,
            'max_discount' => $coupon->max_discount,
        ]);

        return ['success' => true, 'message' => 'Coupon applied successfully!'];
    }

    public function removeCoupon(): void
    {
        Session::forget('coupon');
    }

    public function getAppliedCoupon(): ?array
    {
        return Session::get('coupon');
    }

    public function getDiscountAmount(): float
    {
        $coupon = $this->getAppliedCoupon();
        if (!$coupon) return 0;

        $subtotal = $this->getSubtotal();

        if ($coupon['type'] === 'percentage') {
            $discount = $subtotal * ($coupon['value'] / 100);
            if ($coupon['max_discount']) {
                $discount = min($discount, $coupon['max_discount']);
            }
            return round($discount, 2);
        }

        if ($coupon['type'] === 'fixed') {
            return min($coupon['value'], $subtotal);
        }

        return 0;
    }

    public function getShippingCost(): float
    {
        $subtotal = $this->getSubtotal();
        $coupon = $this->getAppliedCoupon();

        if ($coupon && $coupon['type'] === 'free_shipping') {
            return 0;
        }

        return $subtotal > 50 ? 0 : 9.99;
    }

    public function getGrandTotal(): float
    {
        $subtotal = $this->getSubtotal();
        $discount = $this->getDiscountAmount();
        $shipping = $this->getShippingCost();
        $tax = $this->getTax();

        return max(0, $subtotal - $discount + $shipping + $tax);
    }

    public function getTax(float $rate = 0.08): float
    {
        return round(($this->getSubtotal() - $this->getDiscountAmount()) * $rate, 2);
    }

    public function getSummary(): array
    {
        return [
            'items' => $this->getCart(),
            'item_count' => $this->getItemCount(),
            'subtotal' => $this->getSubtotal(),
            'discount' => $this->getDiscountAmount(),
            'coupon' => $this->getAppliedCoupon(),
            'shipping' => $this->getShippingCost(),
            'tax' => $this->getTax(),
            'total' => $this->getGrandTotal(),
        ];
    }
}
