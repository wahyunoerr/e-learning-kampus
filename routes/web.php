<?php

use App\Http\Controllers\AuthViewController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::controller(AuthViewController::class)->group(function () {
    Route::get('/login', 'login')->name('login');
    Route::get('/register', 'register')->name('register');
});

Route::controller(PageController::class)->group(function () {
    Route::get('/dashboard', 'dashboard')->name('dashboard');

    Route::prefix('courses')->name('courses.')->group(function () {
        Route::get('/', 'courses')->name('index');
    });

    Route::prefix('materies')->name('materies.')->group(function () {
        Route::get('/', 'materies')->name('index');
    });

    Route::prefix('assignments')->name('assignments.')->group(function () {
        Route::get('/', 'assignments')->name('index');
    });

    Route::prefix('submissions')->name('submissions.')->group(function () {
        Route::get('/', 'submissions')->name('index');
    });

    Route::prefix('discussions')->name('discussions.')->group(function () {
        Route::get('/', 'discussions')->name('index');
    });

    Route::prefix('reports')->name('reports.')->group(function () {
        Route::get('/', 'reports')->name('index');
    });
});
