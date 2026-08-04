<?php

namespace Database\Seeders;

use App\Models\WasteType;
use Illuminate\Database\Seeder;

class WasteTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $wasteTypes = [
            ['code' => 'PLS-001', 'name' => 'Botol Plastik PET', 'category' => 'Plastik', 'buying_price' => 3500],
            ['code' => 'KDS-002', 'name' => 'Kardus', 'category' => 'Kertas', 'buying_price' => 2000],
            ['code' => 'LOG-003', 'name' => 'Besi Tua & Aluminium', 'category' => 'Logam', 'buying_price' => 12500],
            ['code' => 'KCA-004', 'name' => 'Wadah Kaca', 'category' => 'Kaca', 'buying_price' => 1200, 'is_active' => false],
            ['code' => 'KRT-005', 'name' => 'Kertas Campur', 'category' => 'Kertas', 'buying_price' => 1800],
            ['code' => 'PLS-006', 'name' => 'Gelas Plastik', 'category' => 'Plastik', 'buying_price' => 2500],
            ['code' => 'KRT-007', 'name' => 'Koran Bekas', 'category' => 'Kertas', 'buying_price' => 2200],
            ['code' => 'LOG-008', 'name' => 'Kaleng Minuman', 'category' => 'Logam', 'buying_price' => 8500],
            ['code' => 'KCA-009', 'name' => 'Botol Kaca', 'category' => 'Kaca', 'buying_price' => 1400],
            ['code' => 'PLS-010', 'name' => 'Plastik Kresek', 'category' => 'Plastik', 'buying_price' => 1200],
            ['code' => 'ORG-011', 'name' => 'Minyak Jelantah', 'category' => 'Organik', 'buying_price' => 5000, 'unit' => 'Liter'],
            ['code' => 'ORG-012', 'name' => 'Kompos Rumah Tangga', 'category' => 'Organik', 'buying_price' => 1000],
        ];

        foreach ($wasteTypes as $wasteType) {
            WasteType::updateOrCreate(['code' => $wasteType['code']], $wasteType + ['unit' => 'Kg']);
        }
    }
}
