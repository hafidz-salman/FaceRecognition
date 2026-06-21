<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\EmployeeManagementController;
use App\Http\Controllers\Employee\DashboardController as EmployeeDashboardController;
use App\Http\Controllers\Employee\AttendanceController as EmployeeAttendanceController;

// Public Landing Page with redirect logic
Route::get('/', function () {
    if (auth()->check()) {
        if (auth()->user()->isAdmin()) {
            return redirect()->route('admin.dashboard');
        } elseif (auth()->user()->isEmployee()) {
            return redirect()->route('employee.dashboard');
        }
    }
    return view('welcome');
})->name('home');

Route::get('/dashboard', function () {
    if (auth()->user()->isAdmin()) {
        return redirect()->route('admin.dashboard');
    } elseif (auth()->user()->isEmployee()) {
        return redirect()->route('employee.dashboard');
    }
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

// Admin Routes - Protected by 'auth' and 'admin' middleware
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    
    // Employee Management
    Route::get('/employees', [EmployeeManagementController::class, 'index'])->name('employees.index');
    Route::get('/employees/create', [EmployeeManagementController::class, 'create'])->name('employees.create');
    Route::post('/employees', [EmployeeManagementController::class, 'store'])->name('employees.store');
    Route::delete('/employees/{employee}', [EmployeeManagementController::class, 'destroy'])->name('employees.destroy');
    
    // Reports
    Route::get('/reports', [EmployeeManagementController::class, 'reports'])->name('reports');
});

// Employee Routes - Protected by 'auth' and 'employee' middleware
Route::middleware(['auth', 'employee'])->prefix('employee')->name('employee.')->group(function () {
    Route::get('/dashboard', [EmployeeDashboardController::class, 'index'])->name('dashboard');
    
    // Attendance
    Route::get('/attendance', [EmployeeAttendanceController::class, 'index'])->name('attendance.index');
    Route::post('/attendance', [EmployeeAttendanceController::class, 'store'])->name('attendance.store');
});
