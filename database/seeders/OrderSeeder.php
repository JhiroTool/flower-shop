<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        $customers = User::where('role', 'customer')->get();
        $products = Product::active()->get();

        if ($customers->isEmpty()) {
            $customers = User::factory(3)->create(['role' => 'customer']);
        }

        $statuses = ['pending', 'confirmed', 'processing', 'shipped', 'delivered', 'delivered', 'delivered'];
        $paymentMethods = ['stripe', 'paypal', 'bank_transfer', 'cod'];

        for ($i = 0; $i < 15; $i++) {
            $user = $customers->random();
            $status = $statuses[array_rand($statuses)];
            $itemCount = rand(1, 4);
            $subtotal = 0;
            $items = [];

            $selectedProducts = $products->random(min($itemCount, $products->count()));

            foreach ($selectedProducts as $product) {
                $qty = rand(1, 3);
                $price = $product->price;
                $items[] = [
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'product_sku' => $product->sku,
                    'price' => $price,
                    'quantity' => $qty,
                    'subtotal' => $price * $qty,
                ];
                $subtotal += $price * $qty;
            }

            $tax = round($subtotal * 0.08, 2);
            $shipping = $subtotal > 50 ? 0 : 9.99;
            $total = $subtotal + $tax + $shipping;

            $order = Order::create([
                'user_id' => $user->id,
                'order_number' => Order::generateOrderNumber(),
                'status' => $status,
                'subtotal' => $subtotal,
                'tax' => $tax,
                'shipping_cost' => $shipping,
                'discount' => 0,
                'total' => $total,
                'currency' => 'USD',
                'payment_status' => in_array($status, ['shipped', 'delivered']) ? 'paid' : 'pending',
                'payment_method' => $paymentMethods[array_rand($paymentMethods)],
                'shipping_method' => 'Standard Shipping',
                'shipping_address' => [
                    'name' => $user->name,
                    'email' => $user->email,
                    'phone' => $user->phone ?? '+1234567890',
                    'address' => fake()->streetAddress(),
                    'city' => fake()->city(),
                    'state' => fake()->state(),
                    'zip' => fake()->postcode(),
                    'country' => 'US',
                ],
                'billing_address' => [
                    'name' => $user->name,
                    'email' => $user->email,
                    'phone' => $user->phone ?? '+1234567890',
                    'address' => fake()->streetAddress(),
                    'city' => fake()->city(),
                    'state' => fake()->state(),
                    'zip' => fake()->postcode(),
                    'country' => 'US',
                ],
                'paid_at' => in_array($status, ['shipped', 'delivered']) ? now()->subDays(rand(1, 10)) : null,
                'shipped_at' => $status === 'delivered' ? now()->subDays(rand(3, 7)) : null,
                'delivered_at' => $status === 'delivered' ? now()->subDays(rand(1, 3)) : null,
            ]);

            foreach ($items as $item) {
                OrderItem::create(array_merge($item, ['order_id' => $order->id]));
            }

            if (in_array($status, ['shipped', 'delivered'])) {
                Payment::create([
                    'order_id' => $order->id,
                    'method' => $order->payment_method,
                    'status' => 'completed',
                    'transaction_id' => 'txn_' . strtoupper(fake()->bothify('??##??##')),
                    'amount' => $total,
                    'currency' => 'USD',
                    'paid_at' => $order->paid_at,
                ]);
            }
        }

        $this->command->info('Orders seeded successfully!');
    }
}
