<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\TestimonialController;

// Auth
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Rooms
Route::get('/rooms', [RoomController::class, 'index']);
Route::get('/rooms/{slug}', [RoomController::class, 'show']);

// Testimonials
Route::get('/testimonials', [TestimonialController::class, 'index']);

// PROTECTED ROUTES
Route::group(['middleware' => 'auth:api'], function () {

    // AUTH
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);

    // BOOKING SYSTEM
    // Logic "Admin lihat semua" and "User lihat sendiri"
    Route::get('/bookings', [BookingController::class, 'index']);
    Route::post('/bookings', [BookingController::class, 'store']);
    Route::get('/bookings/{uuid}', [BookingController::class, 'show']);
    Route::delete('/bookings/{uuid}', [BookingController::class, 'destroy']);

    // ROOMS (Admin Only)
    Route::post('/rooms', [RoomController::class, 'store']);
    Route::put('/rooms/{id}', [RoomController::class, 'update']);
    Route::delete('/rooms/{id}', [RoomController::class, 'destroy']);

    // TESTIMONIALS
    Route::post('/testimonials', [TestimonialController::class, 'store']);
    // Admin
    Route::delete('/testimonials/{id}', [TestimonialController::class, 'destroy']);

});
