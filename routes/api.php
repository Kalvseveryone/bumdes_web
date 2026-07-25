<?php

use App\Http\Controllers\Api\SensorDataController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

Route::get('/latest', [SensorDataController::class, 'latest'])->name('api.latest');
Route::get('/history', [SensorDataController::class, 'history'])->name('api.history');
Route::get('/table', [SensorDataController::class, 'table'])->name('api.table');
Route::post('/simulate', [SensorDataController::class, 'simulate'])->name('api.simulate');
