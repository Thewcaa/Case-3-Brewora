<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->words(2, true),
            'category_id' => Category::factory(),
            'price' => fake()->numberBetween(18, 55) * 1000,
            'description' => fake()->sentence(10),
            'image' => null,
            'status' => fake()->randomElement(['available', 'available', 'unavailable']),
        ];
    }
}
