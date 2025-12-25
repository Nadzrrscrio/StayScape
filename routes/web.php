<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\BookingController;
use App\Models\Room;

// ====================================================
// 1. PUBLIC ROUTES (Bisa diakses siapa saja)
// ====================================================

// Homepage
Route::get('/', function () {
    $rooms = Room::all();
    return view('home', compact('rooms'));
})->name('home');

// Auth
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);


// ====================================================
// 2. PROTECTED ROUTES (Harus Login)
// ====================================================
Route::middleware(['auth'])->group(function () {

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // --- USER ROUTE ---
    Route::get('/book/{room:slug}', [BookingController::class, 'create'])->name('book.create');
    Route::post('/book/{room:slug}', [BookingController::class, 'store'])->name('book.store');
    Route::get('/my-bookings', [BookingController::class, 'myBookings'])->name('my.bookings');
    Route::delete('/bookings/{id}', [BookingController::class, 'destroy'])->name('bookings.destroy');


    // ====================================================
    // 3. ADMIN ROUTES
    // ====================================================
    // Keamanan role 'admin' sudah ditangani di dalam Controller masing-masing

    Route::prefix('admin')->group(function () {

        // Dashboard
        Route::get('/dashboard', [RoomController::class, 'index'])->name('admin.dashboard');

        // CRUD Rooms
        Route::get('/rooms/create', [RoomController::class, 'create'])->name('admin.rooms.create');
        Route::post('/rooms', [RoomController::class, 'store'])->name('admin.rooms.store');
        Route::get('/rooms/{id}/edit', [RoomController::class, 'edit'])->name('admin.rooms.edit');
        Route::put('/rooms/{id}', [RoomController::class, 'update'])->name('admin.rooms.update');
        Route::delete('/rooms/{id}', [RoomController::class, 'destroy'])->name('admin.rooms.destroy');

        // Admin Booking List
        Route::get('/bookings', [BookingController::class, 'allBookings'])->name('admin.bookings.index');
    });

});
