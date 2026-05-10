<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController; // Wajib ditambahkan untuk Login
use App\Http\Controllers\ReservasiController; // Tambahkan ini di deretan paling atas

// ==========================================
// RUTE PUBLIK (Bisa diakses siapa saja)
// ==========================================
Route::get('/', function () { return view('welcome'); });
Route::get('/menu', [MenuController::class, 'index']);
Route::get('/tentang', function () { return view('tentang'); });
Route::get('/galeri', function () { return view('galeri'); });
// Rute untuk Reservasi (Form dan Proses Simpan)
Route::get('/reservasi', [ReservasiController::class, 'create']);
Route::post('/reservasi/store', [ReservasiController::class, 'store']);

// ==========================================
// RUTE AUTENTIKASI (Login & Logout)
// ==========================================
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout']);


// ==========================================
// RUTE ADMIN (Dikunci dengan Middleware Auth)
// ==========================================
Route::middleware('auth')->group(function () {
    
    // Semua rute di dalam blok kurung kurawal ini HANYA bisa diakses jika sudah login!
    
    Route::get('/admin', [AdminController::class, 'index']);
    // Tambahkan ini di dalam grup middleware auth:
    Route::get('/admin/dashboard', [AdminController::class, 'dashboard']);
    Route::get('/admin/reservasi', [AdminController::class, 'daftarReservasi']);
    Route::get('/admin/create', [AdminController::class, 'create']);
    Route::post('/admin/store', [AdminController::class, 'store']);
    Route::get('/admin/edit/{id}', [AdminController::class, 'edit']);
    Route::put('/admin/update/{id}', [AdminController::class, 'update']);
    Route::delete('/admin/destroy/{id}', [AdminController::class, 'destroy']);
    
});