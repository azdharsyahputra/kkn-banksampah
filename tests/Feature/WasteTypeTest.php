<?php

use App\Models\WasteType;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('the master waste types page lists persisted waste types', function () {
    WasteType::factory()->create([
        'name' => 'Botol Plastik PET',
        'code' => 'PLS-001',
    ]);

    $this->get('/harga-sampah')
        ->assertSuccessful()
        ->assertSee('Botol Plastik PET')
        ->assertSee('PLS-001');
});

test('a waste type can be created through the resource endpoint', function () {
    $this->post('/harga-sampah', [
        'code' => 'KRT-001',
        'name' => 'Kertas Campur',
        'category' => 'Kertas',
        'buying_price' => 1800,
        'unit' => 'Kg',
        'is_active' => true,
    ])->assertRedirect('/harga-sampah');

    expect(WasteType::query()->where('code', 'KRT-001')->first())
        ->name->toBe('Kertas Campur');
});

test('a waste type requires a unique code and valid buying price', function () {
    WasteType::factory()->create(['code' => 'DUP-001']);

    $this->post('/harga-sampah', [
        'code' => 'DUP-001',
        'name' => 'Duplikat',
        'category' => 'Lainnya',
        'buying_price' => -1,
        'unit' => 'Kg',
    ])->assertSessionHasErrors(['code', 'buying_price']);
});

test('a waste type can be updated and deleted', function () {
    $wasteType = WasteType::factory()->create();

    $this->put(route('prices.update', $wasteType), [
        'code' => $wasteType->code,
        'name' => 'Updated Waste Type',
        'category' => 'Plastik',
        'buying_price' => 4200,
        'unit' => 'Kg',
        'is_active' => false,
    ])->assertRedirect(route('prices.index'));

    expect($wasteType->fresh())
        ->name->toBe('Updated Waste Type')
        ->is_active->toBeFalse();

    $this->delete(route('prices.destroy', $wasteType))
        ->assertRedirect(route('prices.index'));

    expect(WasteType::query()->find($wasteType->id))->toBeNull();
});
