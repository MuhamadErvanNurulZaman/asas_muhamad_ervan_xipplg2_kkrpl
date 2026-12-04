<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('dashboard');
})->name('dashboard');

Route::get('/', function () {
    return view('data_guru');
})->name('data_guru');

Route::get('/', function () {
    return view('about');
})->name('about');