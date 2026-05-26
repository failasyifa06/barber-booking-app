<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ApiAuthController;
use App\Http\Controllers\Api\ApiServiceController;
use App\Http\Controllers\Api\ApiBookingController;

Route::post('/login', [ApiAuthController::class, 'login']);
Route::post('/register', [ApiAuthController::class, 'register']);

// Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [ApiAuthController::class, 'logout']);

    Route::post('/services/store', [ApiServiceController::class, 'store'])->name('services.store');
    Route::put('/services/update/{service}', [ApiServiceController::class, 'update'])->name('services.update');
    Route::delete('/services/destroy/{service}', [ApiServiceController::class, 'destroy'])->name('services.destroy');

    Route::get('/bookings', [ApiBookingController::class, 'index'])->name('api.booking.index');
    Route::post('/bookings', [ApiBookingController::class, 'store'])->name('api.booking.store');
    Route::post('/bookings/{booking}/confirm', [ApiBookingController::class, 'confirm'])->name('api.booking.confirm');
    Route::post('/bookings/{booking}/reject', [ApiBookingController::class, 'reject'])->name('api.booking.reject');
// });
