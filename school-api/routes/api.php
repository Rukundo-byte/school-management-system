<?php

use Illuminate\Support\Facades\Route;

Route::post('/auth/login', [App\Http\Controllers\Api\AuthController::class, 'login']);
Route::post('/auth/register', [App\Http\Controllers\Api\AuthController::class, 'register']);
Route::post('/auth/forgot-password', [App\Http\Controllers\Api\AuthController::class, 'forgotPassword']);
Route::post('/auth/reset-password', [App\Http\Controllers\Api\AuthController::class, 'resetPassword']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/auth/user', [App\Http\Controllers\Api\AuthController::class, 'user']);
    Route::post('/auth/logout', [App\Http\Controllers\Api\AuthController::class, 'logout']);
    Route::post('/auth/impersonate/{id}', [App\Http\Controllers\Api\AuthController::class, 'impersonate']);

    Route::apiResource('schools', App\Http\Controllers\Api\SchoolController::class);
    Route::apiResource('students', App\Http\Controllers\Api\StudentController::class);
    Route::apiResource('teachers', App\Http\Controllers\Api\TeacherController::class);
    Route::apiResource('classes', App\Http\Controllers\Api\ClassController::class);
    Route::apiResource('subjects', App\Http\Controllers\Api\SubjectController::class);
    Route::apiResource('exams', App\Http\Controllers\Api\ExamController::class);
    Route::apiResource('fees', App\Http\Controllers\Api\FeeController::class);
    Route::apiResource('payments', App\Http\Controllers\Api\PaymentController::class);
    Route::apiResource('assignments', App\Http\Controllers\Api\AssignmentController::class);
    Route::apiResource('timetable', App\Http\Controllers\Api\TimetableController::class);
    Route::apiResource('books', App\Http\Controllers\Api\LibraryController::class);
    Route::apiResource('messages', App\Http\Controllers\Api\MessageController::class);
    Route::apiResource('notifications', App\Http\Controllers\Api\NotificationController::class);
    Route::apiResource('parents', App\Http\Controllers\Api\ParentController::class);

    Route::post('/attendance/bulk', [App\Http\Controllers\Api\AttendanceController::class, 'markBulk']);
    Route::apiResource('attendance', App\Http\Controllers\Api\AttendanceController::class);

    Route::get('/grades/student-report/{studentId}', [App\Http\Controllers\Api\GradeController::class, 'studentReport']);
    Route::apiResource('grades', App\Http\Controllers\Api\GradeController::class);

    Route::post('/books/{id}/borrow', [App\Http\Controllers\Api\LibraryController::class, 'borrow']);
    Route::post('/books/{id}/return', [App\Http\Controllers\Api\LibraryController::class, 'returnBook']);
    Route::get('/books/{id}', [App\Http\Controllers\Api\LibraryController::class, 'show']);

    Route::post('/messages/{id}/read', [App\Http\Controllers\Api\MessageController::class, 'markAsRead']);
    Route::delete('/messages/{id}', [App\Http\Controllers\Api\MessageController::class, 'destroy']);

    Route::post('/notifications/mark-all-read', [App\Http\Controllers\Api\NotificationController::class, 'markAllRead']);
    Route::post('/notifications/{id}/read', [App\Http\Controllers\Api\NotificationController::class, 'markAsRead']);
    Route::delete('/notifications/{id}', [App\Http\Controllers\Api\NotificationController::class, 'destroy']);

    Route::get('/dashboard', [App\Http\Controllers\Api\DashboardController::class, 'index']);

    Route::get('/admins', [App\Http\Controllers\Api\AdminController::class, 'index']);
    Route::post('/admins', [App\Http\Controllers\Api\AdminController::class, 'store']);
    Route::put('/admins/{id}', [App\Http\Controllers\Api\AdminController::class, 'update']);
    Route::delete('/admins/{id}', [App\Http\Controllers\Api\AdminController::class, 'destroy']);
    Route::patch('/admins/{id}/toggle-status', [App\Http\Controllers\Api\AdminController::class, 'toggleStatus']);
});
