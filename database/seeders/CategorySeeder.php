<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Roses', 'description' => 'Beautiful roses for every occasion', 'sort_order' => 1],
            ['name' => 'Tulips', 'description' => 'Colorful tulips to brighten any day', 'sort_order' => 2],
            ['name' => 'Orchids', 'description' => 'Exotic and elegant orchids', 'sort_order' => 3],
            ['name' => 'Sunflowers', 'description' => 'Cheerful sunflowers that bring sunshine', 'sort_order' => 4],
            ['name' => 'Lilies', 'description' => 'Graceful lilies with a heavenly fragrance', 'sort_order' => 5],
            ['name' => 'Mixed Bouquets', 'description' => 'Curated mixed flower arrangements', 'sort_order' => 6],
            ['name' => 'Houseplants', 'description' => 'Bring nature indoors with our houseplants', 'sort_order' => 7],
            ['name' => 'Gifts & Accessories', 'description' => 'Perfect gifts to accompany your flowers', 'sort_order' => 8],
            ['name' => 'Wedding Flowers', 'description' => 'Make your special day unforgettable', 'sort_order' => 9],
            ['name' => 'Seasonal', 'description' => 'Seasonal flowers and arrangements', 'sort_order' => 10],
        ];

        foreach ($categories as $category) {
            Category::create([
                'name' => $category['name'],
                'slug' => Str::slug($category['name']),
                'description' => $category['description'],
                'is_active' => true,
                'sort_order' => $category['sort_order'],
            ]);
        }

        // Create subcategories
        $roses = Category::where('slug', 'roses')->first();
        if ($roses) {
            $roseTypes = ['Red Roses', 'White Roses', 'Pink Roses', 'Yellow Roses'];
            foreach ($roseTypes as $index => $type) {
                Category::create([
                    'name' => $type,
                    'slug' => Str::slug($type),
                    'description' => "Beautiful {$type}",
                    'parent_id' => $roses->id,
                    'is_active' => true,
                    'sort_order' => $index + 1,
                ]);
            }
        }

        $this->command->info('Categories seeded successfully!');
    }
}
