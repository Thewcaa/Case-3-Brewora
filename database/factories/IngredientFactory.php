<?php

namespace Database\Factories;

use App\Models\Ingredient;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Ingredient>
 */
class IngredientFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->words(2, true),
            'category' => fake()->randomElement(Ingredient::CATEGORIES),
            'stock' => fake()->numberBetween(3, 50),
            'unit' => fake()->randomElement(Ingredient::UNITS),
            'price' => fake()->numberBetween(15, 250) * 1000,
            'description' => fake()->sentence(8),
            'status' => 'available',
        ];
    }
}
