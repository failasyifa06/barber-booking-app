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

    // Route::post('/booking', [BookingController::class, 'store'])
    //     ->name('booking.store');

    Route::get('/booking/history', [BookingController::class, 'history'])
        ->name('booking.history');
});

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])
        ->name('admin.dashboard');

    Route::get('/admin/services', [ServiceController::class, 'index'])
        ->name('admin.services.index');

    Route::get('/admin/services/create', [ServiceController::class, 'create'])
        ->name('admin.services.create');

    // Route::post('/admin/services/store', [ServiceController::class, 'store'])
    //     ->name('admin.services.store');

    Route::get('/admin/services/edit/{service}', [ServiceController::class, 'edit'])
        ->name('admin.services.edit');

    // Route::post('/admin/services/update/{service}', [ServiceController::class, 'update'])
    //     ->name('admin.services.update');

    // Route::post('/admin/services/destroy/{service}', [ServiceController::class, 'destroy'])
    //     ->name('admin.services.destroy');

    Route::get('/admin/bookings', [BookingController::class, 'adminIndex'])
->name('admin.bookings.index');

    // Route::post('/admin/bookings/{booking}/confirm', [BookingController::class, 'confirm'])
    //     ->name('admin.bookings.confirm');

    // Route::post('/admin/bookings/{booking}/reject', [BookingController::class, 'reject'])
    //     ->name('admin.bookings.reject');
});

require __DIR__.'/auth.php';