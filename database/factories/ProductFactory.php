<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class ProductFactory extends Factory
{
    protected $model = Product::class;

    private static array $productNames = [
        'Classic Red Rose Bouquet', 'Elegant White Lily Arrangement', 'Sunny Sunflower Bunch',
        'Romantic Mixed Roses', 'Exotic Orchid Collection', 'Wildflower Meadow Mix',
        'Pink Tulip Bundle', 'Purple Lavender Wreath', 'Rainbow Daisy Bunch',
        'Carnation Love Pack', 'Peony Perfection', 'Hydrangea Harmony',
        'Gardenia Bliss', 'Jasmine Nights', 'Cherry Blossom Branch',
        'Succulent Garden Kit', 'Bamboo Palm', 'Peace Lily Plant',
        'Snake Plant Decor', 'Fern Green Wall',
    ];

    public function definition(): array
    {
        $name = fake()->unique()->randomElement(self::$productNames);
        $price = fake()->randomFloat(2, 9.99, 149.99);

        return [
            'name' => $name,
            'slug' => Str::slug($name) . '-' . fake()->unique()->numberBetween(1, 999),
            'description' => fake()->paragraphs(3, true),
            'short_description' => fake()->sentence(15),
            'price' => $price,
            'compare_price' => fake()->boolean(30) ? $price * 1.3 : null,
            'stock' => fake()->numberBetween(0, 100),
            'stock_alert_threshold' => 5,
            'sku' => 'FLW-' . strtoupper(Str::random(8)),
            'category_id' => Category::factory(),
            'images' => ["products/" . fake()->uuid() . '.jpg'],
            'attributes' => [
                'color' => fake()->safeColorName(),
                'size' => fake()->randomElement(['Small', 'Medium', 'Large', 'Extra Large']),
                'material' => 'Fresh Flowers',
            ],
            'is_active' => true,
            'is_featured' => fake()->boolean(20),
            'weight' => fake()->randomFloat(2, 0.1, 5.0),
            'unit' => 'pcs',
        ];
    }

    public function inactive(): static
    {
        return $this->state(fn(array $attributes) => [
            'is_active' => false,
        ]);
    }

    public function featured(): static
    {
        return $this->state(fn(array $attributes) => [
            'is_featured' => true,
        ]);
    }

    public function outOfStock(): static
    {
        return $this->state(fn(array $attributes) => [
            'stock' => 0,
        ]);
    }

    public function lowStock(): static
    {
        return $this->state(fn(array $attributes) => [
            'stock' => fake()->numberBetween(1, 5),
        ]);
    }
}
