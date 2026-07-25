<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $categories = Category::all()->keyBy('slug');

        $products = [
            // Roses category
            ['name' => 'Classic Red Rose Bouquet', 'category' => 'roses', 'price' => 49.99, 'stock' => 25, 'featured' => true],
            ['name' => 'Elegant White Rose Arrangement', 'category' => 'roses', 'price' => 59.99, 'stock' => 20, 'featured' => true],
            ['name' => 'Mixed Rainbow Roses', 'category' => 'roses', 'price' => 69.99, 'stock' => 15, 'featured' => false],

            // Tulips category
            ['name' => 'Spring Tulip Bunch', 'category' => 'tulips', 'price' => 34.99, 'stock' => 30, 'featured' => true],
            ['name' => 'Pink Tulip Delight', 'category' => 'tulips', 'price' => 29.99, 'stock' => 40, 'featured' => false],
            ['name' => 'Golden Tulip Collection', 'category' => 'tulips', 'price' => 39.99, 'stock' => 22, 'featured' => false],

            // Orchids category
            ['name' => 'Exotic Purple Orchid', 'category' => 'orchids', 'price' => 89.99, 'stock' => 12, 'featured' => true],
            ['name' => 'White Orchid Elegance', 'category' => 'orchids', 'price' => 79.99, 'stock' => 10, 'featured' => false],

            // Sunflowers category
            ['name' => 'Sunny Sunflower Bunch', 'category' => 'sunflowers', 'price' => 24.99, 'stock' => 50, 'featured' => true],
            ['name' => 'Giant Sunflower Display', 'category' => 'sunflowers', 'price' => 44.99, 'stock' => 18, 'featured' => false],

            // Lilies category
            ['name' => 'Fragrant Lily Bouquet', 'category' => 'lilies', 'price' => 54.99, 'stock' => 16, 'featured' => false],
            ['name' => 'Calla Lily Collection', 'category' => 'lilies', 'price' => 64.99, 'stock' => 14, 'featured' => true],

            // Mixed Bouquets
            ['name' => 'Wildflower Meadow Mix', 'category' => 'mixed-bouquets', 'price' => 44.99, 'stock' => 28, 'featured' => true],
            ['name' => 'Romantic Sunset Bouquet', 'category' => 'mixed-bouquets', 'price' => 59.99, 'stock' => 20, 'featured' => false],

            // Houseplants
            ['name' => 'Peace Lily Plant', 'category' => 'houseplants', 'price' => 34.99, 'stock' => 35, 'featured' => false],
            ['name' => 'Snake Plant Decor', 'category' => 'houseplants', 'price' => 29.99, 'stock' => 40, 'featured' => true],
            ['name' => 'Succulent Garden Kit', 'category' => 'houseplants', 'price' => 24.99, 'stock' => 45, 'featured' => false],

            // Wedding Flowers
            ['name' => 'Bridal Rose Cascade', 'category' => 'wedding-flowers', 'price' => 149.99, 'stock' => 8, 'featured' => true],
            ['name' => 'Wedding Arch Flowers', 'category' => 'wedding-flowers', 'price' => 199.99, 'stock' => 5, 'featured' => false],
        ];

        foreach ($products as $data) {
            $category = $categories->get($data['category']);
            Product::create([
                'name' => $data['name'],
                'slug' => Str::slug($data['name']) . '-' . Str::random(4),
                'description' => fake()->paragraphs(3, true),
                'short_description' => "Beautiful {$data['name']} - perfect for any occasion.",
                'price' => $data['price'],
                'compare_price' => fake()->boolean(30) ? $data['price'] * 1.25 : null,
                'stock' => $data['stock'],
                'stock_alert_threshold' => 5,
                'sku' => 'FLW-' . strtoupper(Str::random(8)),
                'category_id' => $category?->id ?? 1,
                'images' => null,
                'attributes' => ['size' => 'Standard', 'material' => 'Fresh Flowers'],
                'is_active' => true,
                'is_featured' => $data['featured'],
                'weight' => fake()->randomFloat(2, 0.5, 3.0),
                'unit' => 'pcs',
            ]);
        }

        $this->command->info('Products seeded successfully!');
    }
}
