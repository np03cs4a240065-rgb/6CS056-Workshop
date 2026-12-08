
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\StudentController;

Route::get('/', function () {
    return view('welcome');
});

// Guest routes
Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.submit');

    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.submit');

});

// Authenticated routes
Route::middleware('auth')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    // Course Search Route
    Route::get('/courses/search', [CourseController::class, 'search'])
        ->name('courses.search');

    // Course Resource Routes
    Route::resource('courses', CourseController::class);

    // Student Search and Pagination Route
    Route::get('/students/data', [StudentController::class, 'data'])
        ->name('students.data');

    // Student Resource Routes
    Route::resource('students', StudentController::class);

});
