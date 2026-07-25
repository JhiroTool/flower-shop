<?php

namespace Database\Factories;

use App\Models\Coupon;
use Illuminate\Database\Eloquent\Factories\Factory;

class CouponFactory extends Factory
{
    protected $model = Coupon::class;

    public function definition(): array
    {
        return [
            'code' => strtoupper(fake()->unique()->bothify('???' . rand(10, 99))),
            'type' => fake()->randomElement(['fixed', 'percentage']),
            'value' => fake()->randomElement([5, 10, 15, 20, 25, 50]),
            'min_order_amount' => fake()->optional(0.5)->randomFloat(2, 20, 100),
            'max_discount' => fake()->optional(0.3)->randomFloat(2, 25, 100),
            'usage_limit' => fake()->optional(0.6)->numberBetween(10, 100),
            'usage_per_user' => 1,
            'is_active' => true,
            'starts_at' => now(),
            'expires_at' => fake()->optional(0.7)->dateTimeBetween('now', '+6 months'),
            'description' => fake()->sentence(),
        ];
    }

    public function percentage(): static
    {
        return $this->state(fn(array $attributes) => [
            'type' => 'percentage',
            'value' => fake()->randomElement([5, 10, 15, 20, 25]),
        ]);
    }

    public function expired(): static
    {
        return $this->state(fn(array $attributes) => [
            'expires_at' => now()->subDay(),
            'is_active' => false,
        ]);
    }
}
