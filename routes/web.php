<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\DestinasiController;
use App\Http\Controllers\KulinerController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\MitraController;
use App\Http\Controllers\TentangController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

// Destinasi
Route::prefix('destinasi')->name('destinasi.')->group(function () {
    Route::get('/', [DestinasiController::class, 'index'])->name('index');
    Route::get('/{slug}', [DestinasiController::class, 'show'])->name('show');
});

// Kuliner
Route::prefix('kuliner')->name('kuliner.')->group(function () {
    Route::get('/', [KulinerController::class, 'index'])->name('index');
    Route::get('/{slug}', [KulinerController::class, 'show'])->name('show');
});

// Event & Budaya
Route::prefix('event')->name('event.')->group(function () {
    Route::get('/', [EventController::class, 'index'])->name('index');
    Route::get('/kalender', [EventController::class, 'kalender'])->name('kalender');
    Route::get('/tiket/{kode?}', [EventController::class, 'tiket'])->name('tiket');
});

// Laporan Warga
Route::prefix('laporan')->name('laporan.')->group(function () {
    Route::get('/', [LaporanController::class, 'index'])->name('index');
    Route::post('/', [LaporanController::class, 'store'])->name('store');
    Route::get('/lacak', [LaporanController::class, 'lacak'])->name('lacak');
    Route::post('/lacak', [LaporanController::class, 'cekStatus'])->name('cek');
});

// Mitra
Route::prefix('mitra')->name('mitra.')->group(function () {
    Route::get('/daftar', [MitraController::class, 'register'])->name('register');
    Route::post('/daftar', [MitraController::class, 'store'])->name('store');
    Route::get('/dashboard', [MitraController::class, 'dashboard'])->name('dashboard');
});

// Tentang & Kontak
Route::get('/tentang', [TentangController::class, 'index'])->name('tentang.index');
Route::get('/kontak', [TentangController::class, 'kontak'])->name('kontak');

// Auth
Route::get('/masuk', [AuthController::class, 'login'])->name('login');
Route::post('/masuk', [AuthController::class, 'authenticate'])->name('login.post');
Route::post('/keluar', [AuthController::class, 'logout'])->name('logout');

// Profil
Route::get('/profil', [ProfilController::class, 'index'])->name('profil.index');

// Admin
Route::get('/admin', [AdminController::class, 'dashboard'])->name('admin.dashboard');
