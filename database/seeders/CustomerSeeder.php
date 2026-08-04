<?php

namespace Database\Seeders;

use App\Models\Customer;
use Illuminate\Database\Seeder;

class CustomerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $customers = [
            ['member_code' => 'EB-2024-001', 'name' => 'Agus Setiawan', 'address' => 'Jl. Merdeka No. 45, Desa Hijau', 'phone' => '+62 812 3456 7890', 'village' => 'Desa Hijau', 'balance' => 1240000],
            ['member_code' => 'EB-2024-002', 'name' => 'Siti Pertiwi', 'address' => 'Blok C2, Perumahan Riverside', 'phone' => '+62 813 9988 7766', 'village' => 'Desa Sukamaju', 'balance' => 450200],
            ['member_code' => 'EB-2024-005', 'name' => 'Budi Mulyono', 'address' => 'Gg. Kelinci 12, Distrik Kota Lama', 'phone' => '+62 811 2233 4455', 'village' => 'Desa Makmur', 'balance' => 12500, 'is_active' => false],
            ['member_code' => 'EB-2024-009', 'name' => 'Dewi Hapsari', 'address' => 'Apartemen EcoLife #402, Area EcoPark', 'phone' => '+62 856 4738 2910', 'village' => 'Desa Sukamaju', 'balance' => 3120000],
            ['member_code' => 'EB-2024-012', 'name' => 'Randi Pangestu', 'address' => 'Villa Indah Blok B-9, Desa Hijau', 'phone' => '+62 822 1122 3344', 'village' => 'Desa Hijau', 'balance' => 89000],
        ];

        foreach ($customers as $customer) {
            Customer::updateOrCreate(['member_code' => $customer['member_code']], $customer);
        }

        Customer::factory(7)->create();
    }
}
