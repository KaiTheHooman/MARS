<?php

use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use Illuminate\Support\Facades\Route;

// Public pages
Route::view('/', 'home')->name('home');
Route::view('/register', 'register')->name('register');

// 6-Step Booking Wizard (Live dari MySQL)
Route::get('/booking', [BookingController::class, 'create'])->name('booking');
Route::post('/booking', [BookingController::class, 'store'])->name('booking.store');
Route::post('/booking/check-member', [BookingController::class, 'checkMember'])->name('booking.check-member');

// Redirect /book ke /booking supaya link lama tetap jalan
Route::redirect('/book', '/booking')->name('book');

// Unified Auth (Login & Logout)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Protected Dashboards (guna auth sebenar dari MySQL)
Route::middleware('auth')->group(function () {
    Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])
        ->name('admin.dashboard');

    Route::get('/member/dashboard', function () {
        abort_unless(auth()->user()->role === 'member', 403);
        return view('member.dashboard');
    })->name('member.dashboard');

    Route::post('/admin/members', [AdminDashboardController::class, 'storeMember'])
        ->name('admin.members.store');
    Route::delete('/admin/members/{user}', [AdminDashboardController::class, 'destroyMember'])
        ->name('admin.members.destroy');
    Route::patch('/admin/equipment/{equipment}/stock', [AdminDashboardController::class, 'updateStock'])
        ->name('admin.equipment.stock');
    Route::patch('/admin/bookings/{booking}', [AdminDashboardController::class, 'updateBooking'])
        ->name('admin.bookings.update');
    Route::delete('/admin/bookings/{booking}', [AdminDashboardController::class, 'destroyBooking'])
        ->name('admin.bookings.destroy');
});