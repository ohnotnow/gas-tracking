<?php

namespace Database\Factories;

use App\Enums\TagStatus;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\CylinderTag>
 */
class CylinderTagFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'tag_number' => fake()->unique()->numberBetween(1, 500),
            'status' => TagStatus::Available,
        ];
    }
}
