<?php

use Illuminate\Support\Facades\Route;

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

Route::middleware(['auth', 'verified'])
    ->prefix('student')
    ->name('student.')
    ->group(function () {

        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

        Route::get('/reservations', [ReservationController::class, 'index'])
            ->name('reservations.index');

        Route::post('/reservations', [ReservationController::class, 'store'])
            ->name('reservations.store');

        Route::patch(
            '/reservations/{reservation}/cancel',
            [ReservationController::class, 'cancel']
        )->name('reservations.cancel');

        Route::get('/profile', [ProfileController::class, 'edit'])
            ->name('profile.edit');
});

Route::middleware(['auth', 'verified', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

        Route::resource('students', StudentController::class);

        Route::resource('programs', ProgramController::class);

        Route::resource('classes', AcademyClassController::class);

        Route::resource('sessions', ClassSessionController::class);

        Route::resource('instructors', InstructorController::class);

        Route::resource('reservations', ReservationController::class);

        Route::resource('settings', SettingsController::class)
            ->only(['index', 'update']);
});
