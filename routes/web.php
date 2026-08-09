<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\VerifikasiController;
use App\Http\Controllers\AdminController;

// Portal Publik — Verifikasi Ijazah
Route::middleware('throttle:verifikasi')->group(function () {
    Route::get('/', [VerifikasiController::class, 'index'])->name('verifikasi.index');
    Route::get('/verifikasi', [VerifikasiController::class, 'index']);
    Route::post('/verifikasi', [VerifikasiController::class, 'verify'])->name('verifikasi.verify');
    Route::post('/verifikasi-pdf', [VerifikasiController::class, 'verifyPdf'])->name('verifikasi.verifyPdf');
});

// Auth
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Admin Panel
Route::prefix('admin')->middleware('auth:admin')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/registry', [AdminController::class, 'registry'])->name('admin.registry');
    Route::get('/logs', [AdminController::class, 'logs'])->name('admin.logs');
});
