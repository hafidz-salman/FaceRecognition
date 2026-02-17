<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\AttendanceController; // PENTING: Import controller ini

// Halaman Utama langsung ke daftar pegawai
Route::get('/', [EmployeeController::class, 'index'])->name('home');

// Grouping Route untuk CRUD Pegawai
Route::resource('employees', EmployeeController::class);

// Grouping Route untuk Mesin Absensi (Webcam)
Route::get('/attendance', [AttendanceController::class, 'index'])->name('attendance.index'); // Halaman Kamera
Route::post('/attendance', [AttendanceController::class, 'store'])->name('attendance.store'); // Proses Foto