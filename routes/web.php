<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\AuthController;

// Public homepage
Route::get('/', function () {
    return view('welcome');
});

// Guest routes
Route::middleware('guest')->group(function () {

    // Login
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.submit');

    // Register
    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.submit');

});

// Authenticated routes
Route::middleware('auth')->group(function () {

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    // Courses accessible to both admins and students
    Route::get('/courses', [CourseController::class, 'index'])
        ->name('courses.index');

    Route::get('/courses/{course}', [CourseController::class, 'show'])
    ->whereNumber('course')
    ->name('courses.show');

    // Admin-only routes
    Route::middleware('role:admin')->group(function () {

        // Student CRUD
        Route::resource('students', StudentController::class);

        // Course management (excluding index and show)
        Route::resource('courses', CourseController::class)
            ->except(['index', 'show']);

    });

});