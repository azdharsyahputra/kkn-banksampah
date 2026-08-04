<?php

use App\Models\CashTransaction;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('the cash management page lists persisted cash transactions', function () {
    CashTransaction::factory()->create([
        'transaction_code' => 'KAS-001',
        'description' => 'Penjualan sampah PET',
        'type' => 'income',
    ]);

    $this->get(route('cash.index'))
        ->assertSuccessful()
        ->assertSee('KAS-001')
        ->assertSee('Penjualan sampah PET');
});

test('a manual cash transaction can be recorded', function () {
    $this->post(route('cash.store'), [
        'description' => 'Biaya transportasi',
        'category' => 'Transportasi',
        'type' => 'expense',
        'amount' => 350000,
        'transaction_date' => now()->toDateString(),
    ])->assertRedirect(route('cash.index'));

    expect(CashTransaction::query()->where('description', 'Biaya transportasi')->first())
        ->amount->toBe(350000)
        ->type->toBe('expense');
});

test('cash transaction validation rejects zero amounts', function () {
    $this->post(route('cash.store'), [
        'description' => 'Invalid',
        'category' => 'Lainnya',
        'type' => 'income',
        'amount' => 0,
        'transaction_date' => now()->toDateString(),
    ])->assertSessionHasErrors('amount');
});
