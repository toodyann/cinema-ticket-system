<?php

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\BookingController;
use App\Http\Controllers\Api\V1\MovieController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->name('api.v1.')->group(function (): void {
    Route::post('/tokens', [AuthController::class, 'store'])
        ->middleware('throttle:6,1')
        ->name('tokens.store');

    Route::middleware('throttle:api')->group(function (): void {
        Route::apiResource('movies', MovieController::class)->only(['index', 'show']);
    });

    Route::middleware(['auth:sanctum', 'throttle:api', 'abilities:bookings'])->group(function (): void {
        Route::apiResource('bookings', BookingController::class)->only(['store', 'show']);
        Route::delete('/tokens/current', [AuthController::class, 'destroy'])->name('tokens.destroy');
    });
});
