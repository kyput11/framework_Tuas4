<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome'); // Halaman awal
})->name('home');

Route::get('/about', function () {
    return view('about');
})->name('about');

Route::get('/contact', function () {
    return view('contact');
})->name('contact.page');

Route::prefix('pengguna')->group(function () {
    // Edit Profile
    Route::get('/edit-profile', function () {
        return view('manage.edit');
    })->name('pengguna.edit-profile');

    // Ubah Password
    Route::get('/ubah-password', function () {
        return view('manage.ubahPassword');
    })->name('pengguna.ubah-password');
});
