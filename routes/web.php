<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MantisController;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('dashboard', [MantisController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::view('nuevo', 'nuevo-mantis')
    ->middleware(['auth', 'verified'])
    ->name('nuevo');

//Route::post('mantis/nuevo', 'App\Http\Controllers\MantisController@store')
Route::post('mantis/nuevo', [MantisController::class, 'store'])
    ->middleware(['auth', 'verified'])
    ->name('mantis.store');

Route::get('mantis/edit/{id}', [MantisController::class, 'edit'])
->middleware(['auth', 'verified'])
->name('mantis.edit');

Route::get('mantis/{id}/features', [MantisController::class, 'featuresIndex'])
->middleware(['auth', 'verified'])
->name('mantis.features');

Route::delete('mantis/delete/{id}', [MantisController::class, 'destroy'])
->middleware(['auth', 'verified'])
->name('mantis.destroy');

Route::post('mantis/{mantis}/features', [MantisController::class, 'addFeature'])
->middleware(['auth', 'verified'])
->name('mantis.feature.store');

require __DIR__ . '/settings.php';
