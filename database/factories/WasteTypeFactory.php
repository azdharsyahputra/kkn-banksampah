<?php

namespace Database\Factories;

use App\Models\WasteType;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<WasteType>
 */
class WasteTypeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'code' => fake()->unique()->bothify('WST-###'),
            'name' => fake()->randomElement(['Botol Plastik PET', 'Kardus', 'Kertas Campur', 'Kaleng Aluminium', 'Wadah Kaca']),
            'category' => fake()->randomElement(['Plastik', 'Kertas', 'Logam', 'Kaca']),
            'buying_price' => fake()->numberBetween(1000, 15000),
            'unit' => 'Kg',
            'is_active' => true,
        ];
    }
}
