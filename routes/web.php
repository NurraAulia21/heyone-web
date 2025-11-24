<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Dashboard\AuthController;
use App\Http\Controllers\Dashboard\DashboardController;
use App\Http\Controllers\Dashboard\PetController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Route untuk Guest (Belum Login)
Route::middleware('guest')->group(function () {
    Route::get('/', [AuthController::class, 'index'])->name('login');
    Route::post('/login', [AuthController::class, 'authenticate'])->name('login.authenticate');

    // Register routes
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
});

// Route untuk Customer yang sudah Login
Route::middleware('customer.auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    
    // Route untuk CRUD Hewan Peliharaan (akan dikerjakan teman Anda)
    //Route::resource('pets', PetController::class);

    // ✅ ROUTE PETS - MANUAL (PUT saja, lebih standar untuk update)
    Route::get('/pets', [PetController::class, 'index'])->name('pets.index');
    Route::get('/pets/create', [PetController::class, 'create'])->name('pets.create');
    Route::post('/pets', [PetController::class, 'store'])->name('pets.store');
    Route::get('/pets/{id}/edit', [PetController::class, 'edit'])->name('pets.edit');
    Route::put('/pets/{id}', [PetController::class, 'update'])->name('pets.update');
    Route::delete('/pets/{id}', [PetController::class, 'destroy'])->name('pets.destroy');

    Route::get('/booking', [App\Http\Controllers\Dashboard\BookingController::class, 'index'])->name('booking.index');
    Route::get('/booking/clinic/{clinic_id}/schedules', [App\Http\Controllers\Dashboard\BookingController::class, 'schedules'])->name('booking.schedules');
    Route::get('/booking/schedule/{schedule_id}/create', [App\Http\Controllers\Dashboard\BookingController::class, 'create'])->name('booking.create');
    Route::post('/booking', [App\Http\Controllers\Dashboard\BookingController::class, 'store'])->name('booking.store');
    Route::get('/booking/success', [App\Http\Controllers\Dashboard\BookingController::class, 'success'])->name('booking.success');
    
    Route::get('/appointments', [App\Http\Controllers\Dashboard\AppointmentController::class, 'index'])->name('appointments.index');
    Route::get('/appointments/{id}', [App\Http\Controllers\Dashboard\AppointmentController::class, 'show'])->name('appointments.show');
    
    Route::post('/appointments/{id}/cancel', [App\Http\Controllers\Dashboard\AppointmentController::class, 'cancel'])->name('appointments.cancel');
});