<?php

use App\Http\Controllers\BookingController;
use Illuminate\Support\Facades\Route;

Route::get('/', [BookingController::class, 'index'])->name('booking.index');
Route::get('/available-slots', [BookingController::class, 'getAvailableSlots'])->name('booking.slots');
Route::post('/bookings', [BookingController::class, 'store'])->name('booking.store');
