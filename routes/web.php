<?php

use App\Http\Controllers\Admin\BookingManagementController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PsUnitController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use Illuminate\Support\Facades\Route;

Route::get('/', [BookingController::class, 'units'])->name('booking.units');
Route::get('/schedule/{unit}', [BookingController::class, 'schedule'])->name('booking.schedule');
Route::get('/api/availability/{unit}', [BookingController::class, 'apiAvailability'])->name('api.availability');
Route::get('/book/{unit}', [BookingController::class, 'form'])->name('booking.form');
Route::post('/book/{unit}', [BookingController::class, 'store'])->name('booking.store');
Route::get('/summary/{booking}', [BookingController::class, 'summary'])->name('booking.summary')->middleware('signed');

// Admin Auth
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1')->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Admin routes (Protected)
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Booking Management
    Route::get('/bookings', [BookingManagementController::class, 'index'])->name('bookings.index');
    Route::post('/bookings/{booking}/confirm', [BookingManagementController::class, 'confirm'])->name('bookings.confirm');
    Route::post('/bookings/{booking}/cancel', [BookingManagementController::class, 'cancel'])->name('bookings.cancel');
    Route::post('/bookings/{booking}/complete', [BookingManagementController::class, 'complete'])->name('bookings.complete');

    Route::get('/units', [PsUnitController::class, 'index'])->name('units.index');
    Route::get('/units/create', [PsUnitController::class, 'create'])->name('units.create');
    Route::post('/units', [PsUnitController::class, 'store'])->name('units.store');
    Route::get('/units/{unit}/edit', [PsUnitController::class, 'edit'])->name('units.edit');
    Route::put('/units/{unit}', [PsUnitController::class, 'update'])->name('units.update');
});
