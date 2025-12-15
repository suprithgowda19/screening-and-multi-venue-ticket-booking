<?php

use Illuminate\Support\Facades\Route;

// Controllers
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\HomeController;

use App\Http\Controllers\Admin\VenueController;
use App\Http\Controllers\Admin\ScreenController;
use App\Http\Controllers\Admin\MovieController;
use App\Http\Controllers\Admin\SlotController;
use App\Http\Controllers\Admin\ScreenSlotAssignmentController;
use App\Http\Controllers\Admin\Seats\SeatController;

// ------------------
// PUBLIC ROUTES
// ------------------

Route::get('/', fn() => view('welcome'));

Route::get('/home', [HomeController::class, 'index'])
    ->middleware('auth')
    ->name('home');

// ------------------
// AUTH ROUTES
// ------------------

Route::middleware('guest')->group(function () {

    // Login
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);

    // Register
    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);
});

// Logout
Route::post('/logout', [LoginController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// ------------------
// ADMIN PANEL
// ------------------

Route::prefix('admin')->name('admin.')->group(function () {

    // ------------------
    // Venues
    // ------------------
    Route::resource('venues', VenueController::class);

    // ------------------
    // Screens
    // ------------------
    Route::post('/screens/toggle-status', [ScreenController::class, 'toggleStatus'])
        ->name('screens.toggle-status');

    Route::resource('screens', ScreenController::class);
    Route::prefix('screens/{screen}/seats')
        ->name('screens.seats.')
        ->group(function () {

            Route::get('create', [SeatController::class, 'create'])
                ->name('create');

            Route::post('/', [SeatController::class, 'store'])
                ->name('store');

            Route::get('edit', [SeatController::class, 'edit'])
                ->name('edit');

            Route::put('/', [SeatController::class, 'update'])
                ->name('update');
        });


    // ------------------
    // Movies
    // ------------------
    Route::post('/movies/toggle-status', [MovieController::class, 'toggleStatus'])
        ->name('movies.toggle-status');

    Route::resource('movies', MovieController::class);

    // ------------------
    // Screen Slot Assignments
    // ------------------
    Route::resource('ssa', ScreenSlotAssignmentController::class)->names('ssa');

    // ------------------
    // Slots
    // ------------------
    Route::resource('slots', SlotController::class);
    // ------------------
    Route::get('shows', [ScreenSlotAssignmentController::class, 'showsIndex'])
        ->name('shows.index');

    Route::get('shows/{ssa}', [ScreenSlotAssignmentController::class, 'showsShow'])
        ->name('shows.show');
});
