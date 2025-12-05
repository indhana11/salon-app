<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\ApiController;

// Include auth routes
require __DIR__.'/auth.php';

// =========================
// API ROUTES
// =========================
Route::get('/api/available-times', [ApiController::class, 'getAvailableTimes']);

// =========================
// HOME
// =========================
// Arahkan home ke daftar services
Route::get('/', [ServiceController::class, 'index'])->name('home');

// =========================
// SERVICES CRUD
// =========================
Route::resource('services', ServiceController::class);

// =========================
// BOOKINGS
// =========================
Route::middleware('auth')->group(function () {
    Route::get('/booking', [BookingController::class, 'index'])->name('bookings.index');
    Route::get('/booking/create', [BookingController::class, 'create'])->name('bookings.create');
    Route::post('/booking', [BookingController::class, 'store'])->name('bookings.store');
    Route::get('/booking/{id}/edit', [BookingController::class, 'edit'])->name('bookings.edit');
    Route::put('/booking/{id}', [BookingController::class, 'update'])->name('bookings.update');
    Route::delete('/booking/{id}', [BookingController::class, 'destroy'])->name('bookings.destroy');
});

// =========================
// TRANSACTIONS (PEMBAYARAN)
// =========================
Route::get('/booking/{booking}/pay', [TransactionController::class, 'create'])->name('transaction.create');
Route::post('/booking/{booking}/pay', [TransactionController::class, 'store'])->name('transaction.store');

// =========================
// ADMIN BOOKINGS
// =========================
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/bookings', [BookingController::class, 'adminIndex'])->name('bookings');
    Route::post('/bookings/{id}/status', [BookingController::class, 'changeStatus'])->name('bookings.changeStatus');
});

// =========================
// AUTH SEMENTARA (DUMMY)
// =========================
// Auth routes sudah diinclude dari routes/auth.php

// =========================
// EMPLOYEES CRUD
// =========================
Route::resource('employees', EmployeeController::class);