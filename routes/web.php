<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\ClassController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserBookingController;
use App\Http\Controllers\UserClassController;
use App\Http\Controllers\UserDashboardController;

/*
|--------------------------------------------------------------------------
| LANDING PAGE
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('landing');
})->name('landing');

/*
|--------------------------------------------------------------------------
| AUTH USER (LOGIN & REGISTER)
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {

    // LOGIN
    Route::get('/login', [AuthController::class, 'login'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'authenticate'])
        ->name('login.post');

    // REGISTER (WAJIB)
    Route::get('/register', [AuthController::class, 'register'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'store'])
        ->name('register.post');
});

// LOGOUT
Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout')
    ->middleware('auth');

/*
|--------------------------------------------------------------------------
| USER / SISWA (WAJIB LOGIN)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    // Dashboard User
    Route::get('/dashboard', [UserDashboardController::class, 'index'])
        ->name('user.dashboard');

    // Kelas
    Route::get('/kelas', [UserClassController::class, 'index'])
        ->name('user.classes.index');

    // Booking
    Route::get('/booking', [UserBookingController::class, 'create'])
        ->name('user.booking.create');

    Route::post('/booking', [UserBookingController::class, 'store'])
        ->name('user.booking.store');

    // Status Booking
    Route::get('/booking/status', [UserBookingController::class, 'statusForm'])
        ->name('user.booking.status.form');

    Route::post('/booking/status', [UserBookingController::class, 'checkStatus'])
        ->name('user.booking.status.check');
});

/*
|--------------------------------------------------------------------------
| ADMIN (WAJIB LOGIN)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // Booking
    Route::get('/bookings', [BookingController::class, 'index'])
        ->name('booking.index');

    Route::put('/bookings/{id}', [BookingController::class, 'update'])
        ->name('booking.update');

    // Jadwal
    Route::resource('schedules', ScheduleController::class);

    // Kelas
    Route::resource('classes', ClassController::class);
});
/*
|--------------------------------------------------
| USER PROFILE
|--------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    Route::get('/profile/edit', [ProfileController::class, 'editUser'])
        ->name('user.profile.edit');

    Route::put('/profile/update', [ProfileController::class, 'updateUser'])
        ->name('user.profile.update');
});

/*
|--------------------------------------------------
| ADMIN PROFILE
|--------------------------------------------------
*/
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {

    Route::get('/profile/edit', [ProfileController::class, 'editAdmin'])
        ->name('profile.edit');

    Route::put('/profile/update', [ProfileController::class, 'updateAdmin'])
        ->name('profile.update');
});
