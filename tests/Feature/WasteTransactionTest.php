<?php

use App\Models\CashTransaction;
use App\Models\Customer;
use App\Models\WasteTransaction;
use App\Models\WasteTransactionItem;
use App\Models\WasteType;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('the transaction page loads active customers and waste prices', function () {
    $customer = Customer::factory()->create(['name' => 'Budi Santoso']);
    $wasteType = WasteType::factory()->create(['name' => 'Botol Plastik PET', 'buying_price' => 3500]);

    $this->get(route('transactions.create'))
        ->assertSuccessful()
        ->assertSee($customer->name)
        ->assertSee($wasteType->name);
});

test('a transaction stores line items and credits the customer balance', function () {
    $customer = Customer::factory()->create(['balance' => 100000]);
    $wasteType = WasteType::factory()->create(['buying_price' => 3500]);

    $this->post(route('transactions.store'), [
        'customer_id' => $customer->id,
        'items' => [
            ['waste_type_id' => $wasteType->id, 'weight' => 12.5],
        ],
    ])->assertRedirect(route('transactions.create'));

    $transaction = WasteTransaction::query()->first();

    expect($transaction)
        ->not->toBeNull()
        ->total_weight->toBe('12.50')
        ->total_amount->toBe(43750);

    expect(WasteTransactionItem::query()->where('waste_transaction_id', $transaction->id)->count())->toBe(1)
        ->and($customer->fresh()->balance)->toBe(143750)
        ->and(CashTransaction::query()->where('waste_transaction_id', $transaction->id)->value('amount'))->toBe(43750);
});

test('a transaction requires at least one positive item', function () {
    $customer = Customer::factory()->create();

    $this->from(route('transactions.create'))
        ->post(route('transactions.store'), [
            'customer_id' => $customer->id,
            'items' => [],
        ])
        ->assertRedirect(route('transactions.create'))
        ->assertSessionHasErrors(['items']);
});

test('the transaction history lists persisted transactions with filters', function () {
    $customer = Customer::factory()->create([
        'name' => 'Siti Pertiwi',
        'member_code' => 'EB-2024-082',
    ]);
    $wasteType = WasteType::factory()->create([
        'name' => 'Kertas Campur',
        'category' => 'Kertas',
    ]);
    $transaction = WasteTransaction::factory()->for($customer)->create([
        'transaction_code' => 'TRX-HISTORY-001',
        'status' => 'completed',
    ]);
    $transaction->items()->create([
        'waste_type_id' => $wasteType->id,
        'weight' => 4.5,
        'unit_price' => 1800,
        'subtotal' => 8100,
    ]);

    $this->get(route('history.index', ['search' => 'Siti', 'category' => 'Kertas', 'status' => 'completed']))
        ->assertSuccessful()
        ->assertSee('TRX-HISTORY-001')
        ->assertSee('Siti Pertiwi')
        ->assertSee('Kertas Campur');
});

test('transaction history opens a persisted transaction detail', function () {
    $transaction = WasteTransaction::factory()->create([
        'transaction_code' => 'TRX-HISTORY-DETAIL',
        'total_amount' => 22500,
    ]);
    $wasteType = WasteType::factory()->create(['name' => 'Kardus', 'buying_price' => 1500]);
    $transaction->items()->create([
        'waste_type_id' => $wasteType->id,
        'weight' => 15,
        'unit_price' => 1500,
        'subtotal' => 22500,
    ]);

    $this->get(route('history.index', ['detail' => $transaction->id]))
        ->assertSuccessful()
        ->assertSee('TRX-HISTORY-DETAIL')
        ->assertSee('Kardus')
        ->assertSee('Rp 22.500');
});

test('transaction history can filter by transaction date', function () {
    $transaction = WasteTransaction::factory()->create(['transaction_code' => 'TRX-TODAY']);
    $transaction->created_at = Carbon::yesterday();
    $transaction->save();

    $this->get(route('history.index', ['date' => Carbon::today()->toDateString()]))
        ->assertSuccessful()
        ->assertDontSee('TRX-TODAY');
});
