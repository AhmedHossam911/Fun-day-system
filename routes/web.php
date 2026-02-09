<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth'])->group(function () {
    Route::prefix('hoodies')->name('hoodies.')->group(function () {
        Route::get('/dashboard', [App\Http\Controllers\HoodieController::class, 'index'])->name('dashboard');
        Route::post('/import', [App\Http\Controllers\HoodieController::class, 'import'])->name('import');
        Route::post('/scan', [App\Http\Controllers\HoodieController::class, 'scan'])->name('scan');
        Route::post('/deliver', [App\Http\Controllers\HoodieController::class, 'deliver'])->name('deliver');
    });
});
