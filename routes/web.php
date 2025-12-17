<?php

use Illuminate\Support\Facades\Route;

// ------------------
// AUTH CONTROLLERS
// ------------------
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\HomeController;

// ------------------
// ADMIN CONTROLLERS
// ------------------
use App\Http\Controllers\Admin\VenueController;
use App\Http\Controllers\Admin\ScreenController;
use App\Http\Controllers\Admin\MovieController;
use App\Http\Controllers\Admin\SlotController;
use App\Http\Controllers\Admin\ScreenSlotAssignmentController;
use App\Http\Controllers\Admin\SeatLayoutController;
use App\Http\Controllers\Admin\SeatSectionController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\DelegateFormController;

/*
|--------------------------------------------------------------------------
| PUBLIC ROUTES
|--------------------------------------------------------------------------
*/

Route::get('/', fn() => view('welcome'));

Route::get('/home', [HomeController::class, 'index'])
    ->middleware('auth')
    ->name('home');

/*
|--------------------------------------------------------------------------
| AUTH ROUTES
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {

    Route::get('/login', [LoginController::class, 'showLoginForm'])
        ->name('login');

    Route::post('/login', [LoginController::class, 'login']);

    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])
        ->name('register');

    Route::post('/register', [RegisterController::class, 'register']);
});

Route::post('/logout', [LoginController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

/*
|-----------------------------
| ADMIN ROUTES------------------------------------------
*/

Route::middleware('auth', 'role:admin')->prefix('admin')->name('admin.')->group(function () {

    /*
    |------------------
    | Venues
    |------------------
    */
    Route::resource('venues', VenueController::class);

    /*
    |------------------
    | Screens
    |------------------
    */
    Route::post('screens/toggle-status', [ScreenController::class, 'toggleStatus'])
        ->name('screens.toggle-status');

    Route::resource('screens', ScreenController::class);

    /*
    |------------------
    | Seat Layouts
    |------------------
    | One layout per screen
    */
    Route::post(
        'seat-layouts',
        [SeatLayoutController::class, 'store']
    )->name('seat-layouts.store');

    Route::get(
        'seat-layouts/{seatLayout}',
        [SeatLayoutController::class, 'show']
    )->name('seat-layouts.show');

    /*
    |------------------
    | Seat Sections (Layout Builder)
    |------------------
    */
    Route::post(
        'seat-layouts/{seatLayout}/sections',
        [SeatSectionController::class, 'store']
    )->name('seat-sections.store');

    Route::put(
        'seat-layouts/{seatLayout}/sections/{seatSection}',
        [SeatSectionController::class, 'update']
    )->name('seat-sections.update');

    Route::delete(
        'seat-layouts/{seatLayout}/sections/{seatSection}',
        [SeatSectionController::class, 'destroy']
    )->name('seat-sections.destroy');

    /*
    |------------------
    | Movies
    |------------------
    */
    Route::post('movies/toggle-status', [MovieController::class, 'toggleStatus'])
        ->name('movies.toggle-status');

    Route::resource('movies', MovieController::class);

    /*
    |------------------
    | Screen Slot Assignments
    |------------------
    */
    Route::resource('ssa', ScreenSlotAssignmentController::class)
        ->names('ssa');

    /*
    |------------------
    | Slots
    |------------------
    */
    Route::resource('slots', SlotController::class);

    /*
    |------------------
    | Shows (Derived from SSA)
    |------------------
    */
    Route::get('shows', [ScreenSlotAssignmentController::class, 'showsIndex'])
        ->name('shows.index');

    Route::get('shows/{ssa}', [ScreenSlotAssignmentController::class, 'showsShow'])
        ->name('shows.show');
    Route::resource('users', UserController::class);

    Route::get('/delegates', [DelegateFormController::class, 'index'])
        ->name('delegates.index');

    Route::get('/delegates/{delegate}', [DelegateFormController::class, 'show'])
        ->name('delegates.show');
});
