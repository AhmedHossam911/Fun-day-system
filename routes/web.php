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

    // Inventory Routes
    Route::get('inventory', [App\Http\Controllers\InventoryController::class, 'index'])->name('inventory.index');
    Route::get('inventory/create', [App\Http\Controllers\InventoryController::class, 'create'])->name('inventory.create');
    Route::post('inventory', [App\Http\Controllers\InventoryController::class, 'store'])->name('inventory.store');
    Route::get('inventory/{hoodie}/edit', [App\Http\Controllers\InventoryController::class, 'edit'])->name('inventory.edit');
    Route::put('/inventory/{hoodie}', [App\Http\Controllers\InventoryController::class, 'update'])->name('inventory.update');

    // Email
    Route::get('/orders/email', [App\Http\Controllers\HoodieController::class, 'emailView'])->name('orders.email');
    Route::post('/orders/email', [App\Http\Controllers\HoodieController::class, 'sendEmail'])->name('orders.email.send');

    Route::resource('users', App\Http\Controllers\UserController::class)->except(['show']);

    // Order Management
    Route::get('orders/template', [App\Http\Controllers\OrderController::class, 'downloadTemplate'])->name('orders.template');
    Route::get('orders/export-qrs', [App\Http\Controllers\OrderController::class, 'exportQrs'])->name('orders.export-qrs');
    Route::get('orders/{order}/qr', [App\Http\Controllers\OrderController::class, 'showQr'])->name('orders.qr');
    Route::post('orders/import', [App\Http\Controllers\OrderController::class, 'import'])->name('orders.import');
    Route::resource('orders', App\Http\Controllers\OrderController::class)->only(['index', 'create', 'store', 'edit', 'update']);
});

Route::get('/login', [App\Http\Controllers\LoginController::class, 'create'])->name('login');
Route::post('/login', [App\Http\Controllers\LoginController::class, 'store']);
Route::post('/logout', [App\Http\Controllers\LoginController::class, 'destroy'])->name('logout');

Route::get('/run-queue', function () {
    \Illuminate\Support\Facades\Artisan::call('queue:work', ['--stop-when-empty' => true]);
    return 'Queue processed successfully';
});
