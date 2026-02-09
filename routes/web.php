<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth'])->group(function () {
    Route::prefix('hoodies')->name('hoodies.')->group(function () {
        Route::get('/dashboard', [App\Http\Controllers\HoodieController::class, 'index'])->name('dashboard');
        Route::get('/scan', [App\Http\Controllers\HoodieController::class, 'scanView'])->name('scan');
        Route::post('/scan', [App\Http\Controllers\HoodieController::class, 'scan'])->name('scan.api');
        Route::post('/import', [App\Http\Controllers\HoodieController::class, 'import'])->name('import');
        Route::post('/deliver', [App\Http\Controllers\HoodieController::class, 'deliver'])->name('deliver');
        Route::post('/undo', [App\Http\Controllers\HoodieController::class, 'undo'])->name('undo');
    });

    Route::resource('inventory', App\Http\Controllers\InventoryController::class)->except(['show', 'destroy']);
    Route::resource('users', App\Http\Controllers\UserController::class)->except(['show']);

    // Order Management
    Route::get('orders/template', [App\Http\Controllers\OrderController::class, 'downloadTemplate'])->name('orders.template');
    Route::post('orders/import', [App\Http\Controllers\OrderController::class, 'import'])->name('orders.import');
    Route::resource('orders', App\Http\Controllers\OrderController::class)->only(['index', 'create', 'store']);
});

Route::get('/login', [App\Http\Controllers\LoginController::class, 'create'])->name('login');
Route::post('/login', [App\Http\Controllers\LoginController::class, 'store']);
Route::post('/logout', [App\Http\Controllers\LoginController::class, 'destroy'])->name('logout');
