<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\KelasController;

// Rute Login & Register
Route::get('/', function () { return view('login'); });
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', function () { return view('register'); });
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Rute Dashboard (Tambahkan ini agar bisa diakses setelah login)
Route::get('/guru/dashboard', function () { return view('dashboard_guru'); });
Route::get('/siswa/dashboard', function () { return view('dashboard_siswa'); });

// Rute Dashboard & Kelas
Route::post('/guru/kelas/store', [KelasController::class, 'store']);