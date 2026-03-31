<?php

namespace Database\Factories;

use App\Enums\OrderSource;
use App\Models\Budget;
use App\Models\Customer;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Order>
 */
class OrderFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'customer_id' => Customer::factory(),
            'budget_id' => Budget::factory(),
            'order_date' => fake()->dateTimeBetween('-6 months'),
            'source' => fake()->randomElement(OrderSource::cases()),
        ];
    }
}
