<?php

use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

uses(RefreshDatabase::class);

test('settings page loads persisted defaults', function () {
    $this->get(route('settings.index'))
        ->assertSuccessful()
        ->assertSee('EcoBank Pro')
        ->assertSee('EBP-001');
});

test('profile and system preferences can be saved', function () {
    $this->post(route('settings.update'), [
        'organization_name' => 'Bank Sampah Hijau',
        'organization_code' => 'BSH-001',
        'organization_phone' => '+62 811 2222 3333',
        'organization_address' => 'Jl. Mawar No. 2',
        'currency' => 'IDR',
        'timezone' => 'Asia/Makassar',
        'auto_print' => true,
    ])->assertRedirect(route('settings.index'));

    expect(Setting::query()->where('key', 'organization_name')->value('value'))->toBe('Bank Sampah Hijau')
        ->and(Setting::query()->where('key', 'timezone')->value('value'))->toBe('Asia/Makassar')
        ->and(Setting::query()->where('key', 'auto_print')->value('value'))->toBe('1');
});

test('administrator password can be changed', function () {
    $user = User::query()->first();

    $this->post(route('settings.password'), [
        'current_password' => 'password',
        'password' => 'new-password-123',
        'password_confirmation' => 'new-password-123',
    ])->assertRedirect(route('settings.index'));

    expect(Hash::check('new-password-123', $user->fresh()->password))->toBeTrue();
});

test('administrator password requires the current password', function () {
    $this->post(route('settings.password'), [
        'current_password' => 'wrong-password',
        'password' => 'new-password-123',
        'password_confirmation' => 'new-password-123',
    ])->assertSessionHasErrors('current_password');
});
