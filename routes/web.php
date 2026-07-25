<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HistoryController;
use App\Http\Controllers\Api\SensorDataController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
Route::get('/history', [HistoryController::class, 'index'])->name('history');

// Direct WEB API route fallbacks for convenience
Route::prefix('api')->group(function () {
    Route::get('/latest', [SensorDataController::class, 'latest'])->name('web.api.latest');
    Route::get('/history', [SensorDataController::class, 'history'])->name('web.api.history');
    Route::get('/table', [SensorDataController::class, 'table'])->name('web.api.table');
    Route::post('/simulate', [SensorDataController::class, 'simulate'])->name('web.api.simulate');
});
