<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CustomerDashboardController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\ServiceController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    if (auth()->user()->role === 'admin') {
        return redirect()->route('admin.dashboard');
    }

    return redirect()->route('customer.dashboard');
})->middleware(['auth'])->name('dashboard');

Route::middleware(['auth', 'role:customer'])->group(function () {
    Route::get('/customer/dashboard', [CustomerDashboardController::class, 'index'])
        ->name('customer.dashboard');

    Route::get('/booking', [BookingController::class, 'create'])
        ->name('booking.create');

    Route::post('/booking', [BookingController::class, 'store'])
        ->name('booking.store');

    Route::get('/booking/history', [BookingController::class, 'history'])
        ->name('booking.history');
});

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])
        ->name('admin.dashboard');

    Route::resource('/admin/services', ServiceController::class);

    Route::get('/admin/bookings', [BookingController::class, 'adminIndex'])
        ->name('admin.bookings');

    Route::post('/admin/bookings/{booking}/confirm', [BookingController::class, 'confirm'])
        ->name('admin.bookings.confirm');

    Route::post('/admin/bookings/{booking}/reject', [BookingController::class, 'reject'])
        ->name('admin.bookings.reject');
});

require __DIR__.'/auth.php';