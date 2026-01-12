<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MaintenanceLogController;

/*
|--------------------------------------------------------------------------
| Halaman Awal (Welcome + Login + Register)
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('welcome');
});

/*
|--------------------------------------------------------------------------
| Maintenance & Dashboard (Login Required)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard', [MaintenanceLogController::class, 'index'])
        ->name('dashboard');

    Route::get('/maintenance', [MaintenanceLogController::class, 'index'])
        ->name('maintenance.index');

    Route::get('/maintenance/create', [MaintenanceLogController::class, 'create'])
        ->name('maintenance.create');

    Route::post('/maintenance', [MaintenanceLogController::class, 'store'])
        ->name('maintenance.store');

    Route::get('/maintenance/{id}/edit', [MaintenanceLogController::class, 'edit'])
        ->name('maintenance.edit');

    Route::put('/maintenance/{id}', [MaintenanceLogController::class, 'update'])
        ->name('maintenance.update');

    Route::delete('/maintenance/{id}', [MaintenanceLogController::class, 'destroy'])
        ->name('maintenance.destroy');
});

require __DIR__.'/auth.php';
