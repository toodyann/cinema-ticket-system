<?php

use App\Http\Controllers\Web\WebAuthController;
use App\Http\Controllers\Web\WebBookingController;
use App\Http\Controllers\Web\WebMovieController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/movies');
Route::resource('movies', WebMovieController::class)->only(['index', 'show']);

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [WebAuthController::class, 'create'])->name('login');
    Route::post('/login', [WebAuthController::class, 'store'])
        ->middleware('throttle:6,1')
        ->name('login.store');
});

Route::middleware('auth')->group(function (): void {
    Route::resource('bookings', WebBookingController::class)->only(['store', 'show']);
    Route::post('/logout', [WebAuthController::class, 'destroy'])->name('logout');
});
