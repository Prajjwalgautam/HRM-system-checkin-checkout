<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\HomeController;

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Middleware\AdminMiddleware;
use App\Http\Middleware\EmployeeMiddleware;

/*
|--------------------------------------------------------------------------
| Public / Auth
|--------------------------------------------------------------------------
*/

// Login page (guest-only)
Route::get('/', function () {
    return view('welcome');
})->name('login')->middleware('guest:web');

Route::post('/login',  [LoginController::class, 'login'])->name('login.post')->middleware('guest:web');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth:web');

Route::middleware('guest:web')->group(function () {
    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);
});

// Password reset
Route::get('/password/reset',            [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
Route::post('/password/email',           [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');
Route::get('/password/reset/{token}',    [ResetPasswordController::class, 'showResetForm'])->name('password.reset');
Route::post('/password/reset',           [ResetPasswordController::class, 'reset'])->name('password.update');

/*
|--------------------------------------------------------------------------
| Authenticated shared
|--------------------------------------------------------------------------
*/
Route::middleware('auth:web')->group(function () {
    // Redirect to correct dashboard
    Route::get('/dashboard', function () {
        return auth('web')->user()->is_admin
            ? redirect()->route('admin.dashboard')
            : redirect()->route('employee.dashboard');
    })->name('dashboard');

    Route::get('/home', [HomeController::class, 'index'])->name('home');
});

/*
|--------------------------------------------------------------------------
| Admin routes (prefix admin.)
|--------------------------------------------------------------------------
*/
Route::prefix('admin')
    ->middleware(['auth:web', AdminMiddleware::class])
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

        // Employees
        Route::get('/employees',        [AdminController::class, 'employees'])->name('employees');
        Route::get('/employee/{id}',    [AdminController::class, 'showEmployee'])->name('employee.show');
        Route::post('/employees/store', [AdminController::class, 'storeEmployee'])->name('employee.store');

        // Attendance
        Route::post('/attendance/check-in',  [AdminController::class, 'checkIn'])->name('attendance.checkIn');
        Route::post('/attendance/check-out', [AdminController::class, 'checkOut'])->name('attendance.checkOut');

        // Tasks
        Route::get('/tasks', [AdminController::class, 'tasks'])->name('tasks');
        Route::post('/tasks', [TaskController::class, 'store'])->name('tasks.store');
        Route::post('/tasks/{id}/status', [AdminController::class, 'updateTaskStatus'])->name('tasks.updateStatus');
        // Tasks (Admin)
        Route::put('/tasks/{task}', [TaskController::class, 'update'])->name('admin.tasks.update');
        Route::delete('/tasks/{task}', [TaskController::class, 'destroy'])->name('admin.tasks.destroy');


        // Employee updates/deletes
        Route::put('/employees/{id}', [AdminController::class, 'updateEmployee'])->name('employee.update');
        Route::delete('/employees/{id}', [AdminController::class, 'destroyEmployee'])->name('employee.destroy');
    });

/*
|--------------------------------------------------------------------------
| Employee routes (prefix employee.)
|--------------------------------------------------------------------------
*/
Route::prefix('employee')
    ->middleware(['auth:web', EmployeeMiddleware::class])
    ->name('employee.')
    ->group(function () {
        Route::get('/dashboard', [EmployeeController::class, 'dashboard'])->name('dashboard');
        Route::get('/tasks',     [EmployeeController::class, 'tasks'])->name('tasks');

        // Employee changes task status
        Route::post('/tasks/{task}/update-status', [TaskController::class, 'updateStatus'])
            ->name('tasks.updateStatus');

        // Attendance (self)
        Route::get('/attendance', [EmployeeController::class, 'attendance'])->name('attendance');
        Route::post('/check-in',  [AttendanceController::class, 'checkIn'])->name('attendance.checkIn');
        Route::post('/check-out', [AttendanceController::class, 'checkOut'])->name('attendance.checkOut');
    });
