<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

// Public: the home page sends people to the courses list
// (guests get bounced to the login page by the auth middleware)
Route::get('/', function () {
    return redirect()->route('courses.index');
});

// Only for visitors who are NOT logged in
Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);

    // The login page route must be named 'login'
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

// Only for logged-in users
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // NEW: custom routes MUST come before the resource routes, otherwise
    // /courses/search would be read as /courses/{course} with id = "search".
    Route::get('courses/search', [CourseController::class, 'search'])->name('courses.search');
    Route::get('students/data', [StudentController::class, 'data'])->name('students.data');

    Route::resource('courses', CourseController::class);
    Route::resource('students', StudentController::class);

    // Task pages from the starter code - kept, but now login protected too
    Route::resource('tasks', TaskController::class);
});