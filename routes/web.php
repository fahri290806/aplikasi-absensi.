<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AttendanceController;

// Jalur untuk membuka halaman utama
Route::get('/', [AttendanceController::class, 'index']);

// Jalur untuk memproses form absensi
Route::post('/store', [AttendanceController::class, 'store'])->name('absensi.store');