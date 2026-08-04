<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CashTransactionController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\WasteTransactionController;
use App\Http\Controllers\WasteTypeController;
use Illuminate\Support\Facades\Route;

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.store');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('jwt')->group(function (): void {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/transaksi-sampah', [WasteTransactionController::class, 'create'])->name('transactions.create');
    Route::post('/transaksi-sampah', [WasteTransactionController::class, 'store'])->name('transactions.store');

    Route::resource('nasabah', CustomerController::class)->only(['index', 'store', 'update', 'destroy'])->parameters(['nasabah' => 'customer'])->names('customers');

    Route::resource('harga-sampah', WasteTypeController::class)->only(['index', 'store', 'update', 'destroy'])->parameters(['harga-sampah' => 'wasteType'])->names('prices');

    Route::get('/manajemen-kas', [CashTransactionController::class, 'index'])->name('cash.index');
    Route::post('/manajemen-kas', [CashTransactionController::class, 'store'])->name('cash.store');

    Route::get('/riwayat-transaksi', [WasteTransactionController::class, 'index'])->name('history.index');

    Route::view('/manajemen-pengguna', 'users.index')->name('users.index');

    Route::get('/pengaturan', [SettingsController::class, 'index'])->name('settings.index');
    Route::post('/pengaturan', [SettingsController::class, 'update'])->name('settings.update');
    Route::post('/pengaturan/kata-sandi', [SettingsController::class, 'updatePassword'])->name('settings.password');
});
