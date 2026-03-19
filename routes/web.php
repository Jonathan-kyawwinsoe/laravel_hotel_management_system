<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\RoomController;
use App\Http\Controllers\Admin\RoomTypeController;
use App\Http\Controllers\Admin\OrderBoardController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Public Routes
Route::get('/', function () {
    return view('welcome');
})->name('home');

// Authenticated Routes
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', function () {
        $role = Auth::user()->role ?? 'user';
        if ($role === 'admin') {
            return redirect()->route('admin.list');
        }
        return redirect()->route('user.booking.create');
    })->name('dashboard');

    Route::controller(ProfileController::class)->group(function () {
        Route::get('/profile', 'edit')->name('profile.edit');
        Route::patch('/profile', 'update')->name('profile.update');
        Route::delete('/profile', 'destroy')->name('profile.destroy');
    });
});

Route::middleware(['auth', 'verified', 'role:admin'])->group(function () {
    Route::get('dash', [AdminController::class, 'list'])->name('admin.list');

    Route::prefix('orders')->controller(OrderBoardController::class)->group(function () {
        Route::get('/', 'index')->name('orders.index');
        Route::patch('/{id}/confirm', 'confirm')->name('orders.confirm');
        Route::patch('/{id}/cancel', 'cancel')->name('orders.cancel');
    });

    Route::prefix('rooms')->controller(RoomController::class)->group(function () {
        Route::get('/list', 'list')->name('room.list');
        Route::post('/create', 'create')->name('room.create');
    });

    Route::prefix('room-types')->controller(RoomTypeController::class)->group(function () {
        Route::get('/list', 'list')->name('roomtype.list');
        Route::post('/store', 'store')->name('room-types.store');
    });

    Route::prefix('bookings')->controller(BookingController::class)->group(function () {
        Route::get('/', 'index')->name('bookings.index');
        Route::get('/all', 'list')->name('bookings.list');
        Route::post('/store', 'store')->name('bookings.store');

        Route::get('/{id}/edit', 'edit')->name('bookings.edit');
        Route::put('/{id}', 'update')->name('bookings.update');
        Route::delete('/{id}', 'destroy')->name('bookings.destroy');
    });

    Route::prefix('payments')->controller(PaymentController::class)->group(function () {
        Route::get('/', 'index')->name('payments.index');
        Route::get('/create/{booking_id}', 'create')->name('payments.create');
        Route::post('/store', 'store')->name('payments.store');
        Route::get('/{id}/slip', 'slip')->name('payments.slip');
    });
});

Route::middleware(['auth', 'verified', 'role:user'])->prefix('booking')->controller(\App\Http\Controllers\UserBookingController::class)->group(function () {
    Route::get('/create', 'create')->name('user.booking.create');
    Route::post('/store', 'store')->name('user.booking.store');
    Route::get('/{booking}/rate', 'rate')->name('user.booking.rate');
    Route::post('/{booking}/rate', 'storeRating')->name('user.booking.rate.store');
});

Route::middleware(['auth', 'verified', 'role:user'])->prefix('payment')->controller(\App\Http\Controllers\UserPaymentController::class)->group(function () {
    Route::get('/{booking}', 'create')->name('user.payment.create');
    Route::post('/{booking}', 'store')->name('user.payment.store');
});

require __DIR__ . '/auth.php';
