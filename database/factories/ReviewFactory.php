<?php

namespace Database\Factories;

use App\Models\Product;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class ReviewFactory extends Factory
{
    protected $model = Review::class;

    public function definition(): array
    {
        return [
            'product_id' => Product::factory(),
            'user_id' => User::factory(),
            'rating' => fake()->numberBetween(1, 5),
            'comment' => fake()->optional(0.8)->realText(200),
            'is_approved' => fake()->boolean(80),
            'is_verified_purchase' => fake()->boolean(60),
        ];
    }

    public function approved(): static
    {
        return $this->state(fn(array $attributes) => [
            'is_approved' => true,
        ]);
    }

    public function highRating(): static
    {
        return $this->state(fn(array $attributes) => [
            'rating' => fake()->numberBetween(4, 5),
        ]);
    }
}
