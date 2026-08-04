<?php

namespace Database\Factories;

use App\Models\CashTransaction;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CashTransaction>
 */
class CashTransactionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'transaction_code' => fake()->unique()->bothify('KAS-########'),
            'description' => fake()->sentence(4),
            'category' => fake()->randomElement(['Pendapatan Penjualan', 'Pengeluaran Operasional', 'Transportasi']),
            'type' => fake()->randomElement(['income', 'expense']),
            'amount' => fake()->numberBetween(50000, 5000000),
            'transaction_date' => fake()->date(),
        ];
    }
}
