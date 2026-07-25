<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class CategoryFactory extends Factory
{
    protected $model = Category::class;

    public function definition(): array
    {
        $name = fake()->unique()->randomElement([
            'Flowers', 'Roses', 'Tulips', 'Orchids', 'Sunflowers',
            'Lilies', 'Daisies', 'Carnations', 'Houseplants', 'Succulents',
            'Gifts', 'Bouquets', 'Wedding Flowers', 'Seasonal'
        ]);

        return [
            'name' => $name,
            'slug' => Str::slug($name),
            'description' => fake()->sentence(),
            'is_active' => true,
            'sort_order' => fake()->numberBetween(1, 20),
        ];
    }

    public function inactive(): static
    {
        return $this->state(fn(array $attributes) => [
            'is_active' => false,
        ]);
    }

    public function childOf(?Category $parent = null): static
    {
        return $this->state(fn(array $attributes) => [
            'parent_id' => $parent ? $parent->id : Category::factory(),
        ]);
    }
}
