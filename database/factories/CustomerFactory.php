<?php

namespace Database\Factories;

use App\Enums\CustomerSource;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Customer>
 */
class CustomerFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'surname' => fake()->lastName(),
            'initial' => fake()->randomLetter(),
            'location' => fake()->randomElement(['Lab 101', 'Lab 204', 'Lab 305', 'Office 12', 'Building A']),
            'source' => fake()->randomElement(CustomerSource::cases()),
        ];
    }
}
