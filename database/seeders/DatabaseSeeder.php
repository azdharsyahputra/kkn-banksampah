<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::updateOrCreate(
            ['email' => 'admin@ecobankpro.com'],
            ['name' => 'Admin Sarah', 'password' => Hash::make('password')],
        );

        $this->call(WasteTypeSeeder::class);
        $this->call(CustomerSeeder::class);
    }
}
