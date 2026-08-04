<?php

namespace Database\Factories;

use App\Models\Customer;
use App\Models\WasteTransaction;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<WasteTransaction>
 */
class WasteTransactionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'transaction_code' => fake()->unique()->bothify('TRX-########'),
            'customer_id' => Customer::factory(),
            'total_weight' => fake()->randomFloat(2, 1, 100),
            'total_amount' => fake()->numberBetween(1000, 500000),
            'status' => 'completed',
        ];
    }
}
