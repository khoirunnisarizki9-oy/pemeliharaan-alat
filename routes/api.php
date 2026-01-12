<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MaintenanceLogController;

Route::get('/maintenance', [MaintenanceLogController::class, 'index']);
Route::post('/maintenance', [MaintenanceLogController::class, 'store']);
Route::put('/maintenance/{id}', [MaintenanceLogController::class, 'update']);
Route::delete('/maintenance/{id}', [MaintenanceLogController::class, 'destroy']);