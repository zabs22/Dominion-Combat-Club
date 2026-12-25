<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Admin;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Student;
use App\Http\Controllers\Public\HomeController;
use App\Http\Controllers\Public\ProgramController;
use App\Http\Controllers\Public\ScheduleController;
use App\Http\Controllers\Public\TrialBookingController;
use App\Http\Controllers\Public\CoachController;
use App\Http\Controllers\Public\ContactController;

Route::get('/', [HomeController::class, 'index'])
    ->name('home');

Route::get('/programs', [ProgramController::class, 'index'])
    ->name('programs.index');

Route::get('/programs/{program:slug}', [ProgramController::class, 'show'])
    ->name('programs.show');

Route::get('/schedule', [ScheduleController::class, 'index'])
    ->name('schedule.index');

Route::get('/trial-booking', [TrialBookingController::class, 'create'])
    ->name('trial.create');

Route::post('/trial-booking', [TrialBookingController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('trial.store');

Route::get('/trial-booking/success/{reservation}', [TrialBookingController::class, 'success'])
    ->name('trial.success');

Route::get('/coaches', [CoachController::class, 'index'])
    ->name('coaches.index');

Route::get('/contact', [ContactController::class, 'index'])
    ->name('contact');

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->middleware('throttle:20,1');
    Route::get('/register', [RegisterController::class, 'create'])->name('register');
    Route::post('/register', [RegisterController::class, 'store'])->middleware('throttle:10,1');
});

Route::post('/logout', [LoginController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

Route::middleware(['auth', 'role:student'])
    ->prefix('student')
    ->name('student.')
    ->group(function () {
        Route::get('/dashboard', [Student\DashboardController::class, 'index'])->name('dashboard');
        Route::get('/reservations', [Student\ReservationController::class, 'index'])->name('reservations.index');
        Route::post('/reservations', [Student\ReservationController::class, 'store'])->name('reservations.store');
        Route::patch('/reservations/{reservation}/cancel', [Student\ReservationController::class, 'cancel'])
            ->whereNumber('reservation')
            ->name('reservations.cancel');
        Route::get('/profile', [Student\ProfileController::class, 'edit'])->name('profile.edit');
    });

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', [Admin\DashboardController::class, 'index'])->name('dashboard');

        // Nothing is deleted here: items are hidden and sessions are cancelled, so bookings stay intact
        Route::resource('programs', Admin\ProgramController::class)->except(['show', 'destroy']);
        Route::resource('instructors', Admin\InstructorController::class)->except(['show', 'destroy']);
        Route::resource('classes', Admin\AcademyClassController::class)->except(['show', 'destroy']);
        Route::resource('sessions', Admin\ClassSessionController::class)->except(['show', 'destroy']);
        Route::patch('/sessions/{session}/cancel', [Admin\ClassSessionController::class, 'cancel'])->name('sessions.cancel');
        Route::resource('students', Admin\StudentController::class)->except(['show', 'destroy']);
    });
