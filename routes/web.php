<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\JokiController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\LeaderboardController;
use App\Http\Controllers\PayoutController;
use App\Http\Controllers\WorkerController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Halaman utama
Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

// Resource routes
Route::resource('jokis', JokiController::class);
Route::resource('orders', OrderController::class);
Route::resource('workers', WorkerController::class);

// Leaderboard
Route::get('/leaderboard', [LeaderboardController::class, 'index'])->name('leaderboard');

// Payout routes
Route::prefix('payouts')->name('payouts.')->group(function () {
    Route::get('/', [PayoutController::class, 'index'])->name('index');
    Route::get('/request', [PayoutController::class, 'request'])->name('request');
    Route::post('/', [PayoutController::class, 'store'])->name('store');
    Route::put('/{payoutRequest}/approve', [PayoutController::class, 'approve'])->name('approve');
    Route::put('/{payoutRequest}/reject', [PayoutController::class, 'reject'])->name('reject');
});

// API routes untuk ambil worker berdasarkan game
Route::get('/api/workers-by-game/{gameId}', [OrderController::class, 'getWorkersByGame'])->name('api.workers.by-game');