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


/*
|--------------------------------------------------------------------------
| Guest auth
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {
    Route::get('/', fn() => view('welcome'))->name('welcome');

    Route::get('/login',  [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.post');

    Route::get('/register',  [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);
});

// Password reset (OTP-based)
Route::get('/password/reset', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
Route::post('/password/email', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');
Route::get('/password/otp',   [ForgotPasswordController::class, 'showOtpForm'])->name('password.otp.form');
Route::post('/password/otp',  [ForgotPasswordController::class, 'verifyOtpAndReset'])->name('password.otp.verify');

/*
|--------------------------------------------------------------------------
| Shared (JWT-protected)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {
    // redirect to correct dashboard
    Route::get('/dashboard', function () {
        return auth()->user()->is_admin
            ? redirect()->route('admin.dashboard')
            : redirect()->route('employee.dashboard');
    })->name('dashboard');

    Route::get('/home', [HomeController::class, 'index'])->name('home');
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
});

/*
|--------------------------------------------------------------------------
| Admin (prefix admin.)
|--------------------------------------------------------------------------
*/
Route::prefix('admin')
    ->middleware(['auth', \App\Http\Middleware\AdminMiddleware::class])
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

        // Employees
        Route::get('/employees',         [AdminController::class, 'employees'])->name('employees');
        Route::get('/employee/{id}',     [AdminController::class, 'showEmployee'])->name('employee.show');
        Route::post('/employees/store',  [AdminController::class, 'storeEmployee'])->name('employee.store');
        Route::put('/employees/{id}',    [AdminController::class, 'updateEmployee'])->name('employee.update');
        Route::delete('/employees/{id}', [AdminController::class, 'destroyEmployee'])->name('employee.destroy');

        // Attendance (admin managing attendance)
        Route::post('/attendance/check-in',  [AdminController::class, 'checkIn'])->name('attendance.checkIn');
        Route::post('/attendance/check-out', [AdminController::class, 'checkOut'])->name('attendance.checkOut');

        // Tasks (admin manages)
        Route::get('/tasks',                [AdminController::class, 'tasks'])->name('tasks');
        Route::post('/tasks',               [TaskController::class, 'store'])->name('tasks.store');
        Route::post('/tasks/{task}/status', [TaskController::class, 'updateStatus'])->name('tasks.updateStatus');
        Route::put('/tasks/{task}',         [TaskController::class, 'update'])->name('tasks.update');
        Route::delete('/tasks/{task}',      [TaskController::class, 'destroy'])->name('tasks.destroy');
    });

/*
|--------------------------------------------------------------------------
| Employee (prefix employee.)
|--------------------------------------------------------------------------
*/
Route::prefix('employee')
    ->middleware(['auth', \App\Http\Middleware\EmployeeMiddleware::class])
    ->name('employee.')
    ->group(function () {
        Route::get('/dashboard', [EmployeeController::class, 'dashboard'])->name('dashboard');
        Route::get('/tasks',     [EmployeeController::class, 'tasks'])->name('tasks');

        // Employee updates own task status
        Route::post('/tasks/{task}/status', [TaskController::class, 'updateStatus'])->name('tasks.updateStatus');

        // Self attendance
        Route::get('/attendance', [EmployeeController::class, 'attendance'])->name('attendance');
        Route::post('/check-in',  [AttendanceController::class, 'checkIn'])->name('attendance.checkIn');
        Route::post('/check-out', [AttendanceController::class, 'checkOut'])->name('attendance.checkOut');
    });
