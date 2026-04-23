<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\LessonController;
use App\Http\Controllers\EnrollmentController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Trang chủ
Route::get('/', function () {
    return view('welcome');
});


// =====================
// DASHBOARD
// =====================
Route::get('/dashboard', [CourseController::class, 'dashboard']);


// =====================
// COURSE (CRUD)
// =====================
Route::get('/courses', [CourseController::class, 'index']);
Route::get('/courses/create', [CourseController::class, 'create']);
Route::post('/courses/store', [CourseController::class, 'store']);
Route::get('/courses/edit/{id}', [CourseController::class, 'edit']);
Route::post('/courses/update/{id}', [CourseController::class, 'update']);
Route::get('/courses/delete/{id}', [CourseController::class, 'destroy']);


// =====================
// LESSON (theo course)
// =====================
Route::get('/lessons/{course_id}', [LessonController::class, 'index']);
Route::get('/lessons/create/{course_id}', [LessonController::class, 'create']);
Route::post('/lessons/store/{course_id}', [LessonController::class, 'store']);

Route::get('/lesson/edit/{id}', [LessonController::class, 'edit']);
Route::post('/lesson/update/{id}', [LessonController::class, 'update']);
Route::get('/lesson/delete/{id}', [LessonController::class, 'destroy']);


// =====================
// ENROLLMENT (Student)
// =====================
Route::get('/enrollments', [EnrollmentController::class, 'index']);
Route::get('/enrollments/create', [EnrollmentController::class, 'create']);
Route::post('/enrollments/store', [EnrollmentController::class, 'store']);


Route::get('/courses/trash', [CourseController::class, 'trash']);
Route::get('/courses/restore/{id}', [CourseController::class, 'restore']);