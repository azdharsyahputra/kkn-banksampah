<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdatePasswordRequest;
use App\Http\Requests\UpdateSettingsRequest;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class SettingsController extends Controller
{
    public function index(): View
    {
        $defaults = [
            'organization_name' => 'EcoBank Pro',
            'organization_code' => 'EBP-001',
            'organization_phone' => '+62 812 3456 7890',
            'organization_address' => 'Jl. Melati No. 5, Desa Sukamaju, Kecamatan Sejahtera',
            'currency' => 'IDR',
            'timezone' => 'Asia/Jakarta',
            'auto_print' => '1',
        ];
        $settings = array_merge($defaults, Setting::query()->whereIn('key', array_keys($defaults))->pluck('value', 'key')->all());

        return view('settings.index', compact('settings'));
    }

    public function update(UpdateSettingsRequest $request): RedirectResponse
    {
        foreach ($request->validated() as $key => $value) {
            Setting::updateOrCreate(['key' => $key], ['value' => (string) $value]);
        }

        Setting::updateOrCreate(['key' => 'auto_print'], ['value' => $request->boolean('auto_print') ? '1' : '0']);

        return to_route('settings.index')->with('success', 'Pengaturan berhasil disimpan.');
    }

    public function updatePassword(UpdatePasswordRequest $request): RedirectResponse
    {
        $user = auth()->user() ?? User::query()->orderBy('id')->first();
        $validated = $request->validated();

        if (! $user || ! Hash::check($validated['current_password'], $user->password)) {
            return back()->withErrors(['current_password' => 'Kata sandi saat ini tidak sesuai.'])->withInput();
        }

        $user->update(['password' => $validated['password']]);

        return to_route('settings.index')->with('success', 'Kata sandi berhasil diperbarui.');
    }
}
