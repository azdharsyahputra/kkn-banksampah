<?php

namespace Database\Factories;

use App\Models\WasteTransaction;
use App\Models\WasteTransactionItem;
use App\Models\WasteType;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<WasteTransactionItem>
 */
class WasteTransactionItemFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'waste_transaction_id' => WasteTransaction::factory(),
            'waste_type_id' => WasteType::factory(),
            'weight' => fake()->randomFloat(2, 1, 20),
            'unit_price' => 5000,
            'subtotal' => 50000,
        ];
    }
}
