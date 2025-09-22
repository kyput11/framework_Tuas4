<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
| Semua route aplikasi. Sudah termasuk pengecekan role user
| menggunakan middleware 'role' yang kita buat sendiri.
|
*/

// ========================= HALAMAN UTAMA =========================
Route::get('/', function () {
    // Jika sudah login langsung ke dashboard sesuai role
    if (Auth::check()) {
        return redirect()->route('dashboard');
    }

    // Jika belum login arahkan ke halaman login (bawaan Breeze)
    return redirect()->route('login');
});

// ========================= DASHBOARD SESUAI ROLE =========================
Route::get('/dashboard', function () {

    // Pastikan sudah login (middleware auth akan jaga ini)
    $user = Auth::user();

    // Cek role user yang tersimpan di tabel users
    switch ($user->role) {
        case 'admin':
            return view('admin.dashboard', ['role' => $user->role]);

        case 'owner':
            return view('owner.dashboard', ['role' => $user->role]);

        default: // user biasa
            return view('user.dashboard', ['role' => $user->role]);
    }

})->middleware(['auth', 'verified'])->name('dashboard');


// ========================= CONTOH ROUTE KHUSUS ROLE =========================

// Hanya bisa diakses oleh admin
Route::get('/admin-only', function () {
    return 'Halaman khusus Admin';
})->middleware(['auth','role:admin']);

// Hanya bisa diakses oleh owner
Route::get('/owner-only', function () {
    return 'Halaman khusus Owner';
})->middleware(['auth','role:owner']);

// Bisa diakses oleh admin dan owner
Route::get('/management', function () {
    return 'Halaman manajemen untuk Admin & Owner';
})->middleware(['auth','role:admin,owner']);


// ========================= AUTH ROUTES (BREEZE) =========================
require __DIR__.'/auth.php';
