<?php

use App\Http\Controllers\Api\CourseController;
use App\Http\Controllers\Api\StudentController;
use App\Http\Controllers\Api\TaskController;
use Illuminate\Support\Facades\Route;

// API routes get their own names (api.courses.index, api.students.index ...)
// so they don't clash with the web page routes (courses.index, students.index ...).
// Without this, route('courses.index') would point to /api/courses.
Route::apiResource('tasks', TaskController::class)->names('api.tasks');
Route::apiResource('students', StudentController::class)->names('api.students');
Route::apiResource('courses', CourseController::class)->names('api.courses');
