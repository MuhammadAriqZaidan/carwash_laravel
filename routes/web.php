<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CarController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use Illuminate\Support\Facades\Auth;

Route::get('/', function () {
    if (Auth::check()) {
        return redirect()->to('/cars');
    }
    return view('auth.login');
})->name('login');

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [CarController::class, 'index'])->name('dashboard');

    Route::resource('cars', CarController::class);

    Route::get('/bookings', [BookingController::class, 'index'])->name('bookings.index');

    Route::get('/cars/{car}/bookings', [BookingController::class, 'carBookingsIndex'])->name('cars.bookings.index');

    Route::get('/cars/{car}/bookings/create', [BookingController::class, 'create'])->name('bookings.create');

    Route::post('/cars/{car}/bookings', [BookingController::class, 'store'])->name('bookings.store');

    Route::delete('/bookings/{booking}', [BookingController::class, 'destroy'])->name('bookings.destroy');

    Route::post('/bookings/{booking}/confirm', [BookingController::class, 'confirm'])->name('bookings.confirm');

});

