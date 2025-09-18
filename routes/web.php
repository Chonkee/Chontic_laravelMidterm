<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\EnrollmentController;

Route::get('/', function () {
    return view('app');
});

Route::get('/home', function () {
    return view('home');
});

Route::get('students', StudentController::class);

Route::get('courses', CourseController::class);

Route::get('enrollments', EnrollmentController::class);

Route::get('/about', function () {
    return view('about');
});


