<?php

use App\Models\Customer;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('the customer page lists persisted customers', function () {
    Customer::factory()->create([
        'member_code' => 'EB-2024-001',
        'name' => 'Agus Setiawan',
    ]);

    $this->get('/nasabah')
        ->assertSuccessful()
        ->assertSee('Agus Setiawan')
        ->assertSee('EB-2024-001');
});

test('a customer can be created through the resource endpoint', function () {
    $this->post('/nasabah', [
        'member_code' => 'EB-2024-100',
        'name' => 'Siti Pertiwi',
        'address' => 'Desa Sukamaju',
        'phone' => '+62 812 0000 1111',
        'village' => 'Desa Sukamaju',
        'balance' => 450200,
        'is_active' => true,
    ])->assertRedirect('/nasabah');

    expect(Customer::query()->where('member_code', 'EB-2024-100')->first())
        ->name->toBe('Siti Pertiwi');
});

test('a customer member code must be unique', function () {
    Customer::factory()->create(['member_code' => 'EB-2024-001']);

    $this->post('/nasabah', [
        'member_code' => 'EB-2024-001',
        'name' => 'Duplicate Customer',
        'address' => 'Desa Hijau',
        'phone' => '+62 812 0000 2222',
        'village' => 'Desa Hijau',
    ])->assertSessionHasErrors('member_code');
});

test('a customer can be updated and deleted', function () {
    $customer = Customer::factory()->create();

    $this->put(route('customers.update', $customer), [
        'member_code' => $customer->member_code,
        'name' => 'Updated Customer',
        'address' => 'Updated Address',
        'phone' => '+62 812 9999 1111',
        'village' => 'Desa Makmur',
        'balance' => 100000,
        'is_active' => false,
    ])->assertRedirect(route('customers.index'));

    expect($customer->fresh())
        ->name->toBe('Updated Customer')
        ->is_active->toBeFalse();

    $this->delete(route('customers.destroy', $customer))
        ->assertRedirect(route('customers.index'));

    expect(Customer::query()->find($customer->id))->toBeNull();
});
