<?php

use App\Models\CashTransaction;
use App\Models\Customer;
use App\Models\WasteTransaction;
use App\Models\WasteType;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('the dashboard uses current database metrics and recent transactions', function () {
    $customer = Customer::factory()->create(['name' => 'Agus Setiawan']);
    $wasteType = WasteType::factory()->create(['name' => 'Botol Plastik PET', 'category' => 'Plastik']);
    $transaction = WasteTransaction::factory()->for($customer)->create([
        'total_weight' => 12.5,
        'total_amount' => 43750,
        'status' => 'completed',
    ]);
    $transaction->items()->create([
        'waste_type_id' => $wasteType->id,
        'weight' => 12.5,
        'unit_price' => 3500,
        'subtotal' => 43750,
    ]);
    CashTransaction::factory()->create(['type' => 'income', 'amount' => 100000]);
    CashTransaction::factory()->create(['type' => 'expense', 'amount' => 43750]);

    $this->get(route('dashboard'))
        ->assertSuccessful()
        ->assertSee('Agus Setiawan')
        ->assertSee('Botol Plastik PET')
        ->assertSee('Rp 56.250')
        ->assertSee('12,5');
});
