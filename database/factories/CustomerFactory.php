<?php

namespace Database\Factories;

use App\Models\Customer;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Customer>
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
            'member_code' => fake()->unique()->bothify('EB-2024-###'),
            'name' => fake()->name(),
            'address' => fake()->address(),
            'phone' => '+62 8'.fake()->numerify('##########'),
            'village' => fake()->randomElement(['Desa Hijau', 'Desa Sukamaju', 'Desa Makmur']),
            'balance' => fake()->numberBetween(0, 3500000),
            'is_active' => true,
        ];
    }
}
