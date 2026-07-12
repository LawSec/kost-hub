<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\Auth\Login;
use App\Livewire\Auth\Register;
use App\Livewire\Dashboard;
use App\Livewire\Admin\RoomManager;
use App\Livewire\Admin\InvoiceManager;
use App\Livewire\Admin\TenantManager;
use App\Livewire\Guest\TenantInvoice;
use App\Livewire\Guest\profileSettings;
use App\Livewire\Admin\ExpenseManager;


// Redirect halaman utama (/) langsung ke login
Route::get('/', function () {
    return redirect()->route('login');
});

// Group route untuk pengunjung yang BELUM LOGIN (Guest)
Route::middleware('guest')->group(function () {
    Route::get('/login', Login::class)->name('login');
    Route::get('/register', Register::class)->name('register');
});

// Group route untuk user yang SUDAH LOGIN (Auth)
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', Dashboard::class)->name('dashboard');
    Route::get('/kamar', RoomManager::class)->name('kamar');
    Route::get('/tagihan-masuk', InvoiceManager::class)->name('admin.tagihan');
    Route::get('/tagihan', TenantInvoice::class)->name('tenant.tagihan');
    Route::get('/penghuni', TenantManager::class)->name('penghuni');
    Route::get('/pengaturan', ProfileSettings::class)->name('tenant.pengaturan');
    Route::get('/pengeluaran', ExpenseManager::class)->name('admin.pengeluaran');

    Route::post('/logout', function () {
        \Illuminate\Support\Facades\Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();

        return redirect('/login');
    })->name('logout');
});