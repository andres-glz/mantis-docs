<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

    Route::view('nuevo', 'nuevo-mantis')
    ->middleware(['auth', 'verified'])
    ->name('nuevo');

require __DIR__.'/settings.php';
