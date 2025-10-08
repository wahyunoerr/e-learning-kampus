<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CourseController;
use App\Http\Controllers\Api\AssignmentController;
use App\Http\Controllers\Api\SubmissionController;
use App\Http\Controllers\Api\DiscussionController;
use App\Http\Controllers\Api\MateriesController;
use App\Http\Controllers\Api\ReportController;
use Illuminate\Support\Facades\Route;

Route::prefix('auth')->controller(AuthController::class)->group(function () {
    Route::post('/register', 'register');
    Route::post('/login', 'login');
    Route::post('/logout', 'logout')->middleware('auth:sanctum');
});

Route::middleware('auth:sanctum')->group(function () {

    Route::prefix('courses')->controller(CourseController::class)->group(function () {
        Route::get('/', 'index');
        Route::get('/{id}', 'show');

        Route::middleware('role:mahasiswa')->group(function () {
            Route::post('/{id}/enroll', 'enroll');
        });

        Route::middleware('role:dosen')->group(function () {
            Route::post('/', 'store');
            Route::put('/{id}', 'update');
            Route::delete('/{id}', 'destroy');
        });
    });

    Route::prefix('materials')->controller(MateriesController::class)->group(function () {
        Route::get('/', 'index');
        Route::get('/{id}/download', 'download');

        Route::middleware('role:dosen')->group(function () {
            Route::post('/', 'store');
            Route::delete('/{id}', 'destroy');
        });
    });

    Route::prefix('assignments')->controller(AssignmentController::class)->group(function () {
        Route::get('/', 'index');
        Route::get('/{id}', 'show');

        Route::middleware('role:dosen')->group(function () {
            Route::post('/', 'store');
            Route::put('/{id}', 'update');
            Route::delete('/{id}', 'destroy');
        });
    });

    Route::prefix('submissions')->controller(SubmissionController::class)->group(function () {
        Route::middleware('role:mahasiswa')->group(function () {
            Route::get('/by-assignment/{assignmentId}', 'getByAssignment');
            Route::post('/', 'store');
        });

        Route::middleware('role:dosen')->group(function () {
            Route::get('/by-assignment-all/{assignmentId}', 'getAllByAssignment');
            Route::post('/{id}/grade', 'grade');
        });

        Route::get('/{id}/download', 'download');
    });

    Route::prefix('discussions')->controller(DiscussionController::class)->group(function () {
        Route::get('/', 'index');
        Route::get('/{id}', 'show');
        Route::post('/', 'store');
        Route::post('/{id}/replies', 'reply');
    });

    Route::prefix('reports')->controller(ReportController::class)->middleware('role:dosen')->group(function () {
        Route::get('/courses', 'courses');
        Route::get('/assignments', 'assignments');
        Route::get('/students/{id}', 'student');
    });
});
