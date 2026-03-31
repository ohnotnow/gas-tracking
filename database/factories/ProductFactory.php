<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Supplier;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Product>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $gas = fake()->randomElement(['Nitrogen', 'Argon', 'Helium', 'Oxygen', 'Hydrogen']);
        $size = fake()->randomElement(['W', 'K', 'L', 'N']);

        return [
            'code' => strtoupper(substr($gas, 0, 2)).'-'.$size,
            'name' => $gas.' ('.$size.' size)',
            'category_id' => Category::factory(),
            'supplier_id' => Supplier::factory(),
            'unit_size' => $size,
            'unit_price' => fake()->randomFloat(2, 15, 120),
            'account_code' => fake()->numerify('####'),
            'supplier_code' => fake()->bothify('??-####'),
            'supplier_size' => $size,
            'stock_level' => fake()->numberBetween(0, 50),
            'reorder_level' => fake()->numberBetween(2, 10),
            'is_discontinued' => false,
            'notes' => null,
        ];
    }
}
