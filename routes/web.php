<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

// Route khusus tamu (belum login)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('proses_login');
});

// Route yang diproteksi middleware auth
Route::middleware('auth')->group(function () {

    // Halaman Dashboard
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Halaman Data Guru
    Route::get('/data_guru', function () {
        return view('data_guru');
    })->name('data_guru');

    // Halaman About
    Route::get('/about', function () {
        return view('about');
    })->name('about');

    // Proses Logout
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');
});