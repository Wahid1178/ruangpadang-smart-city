<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\DestinasiController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\KulinerController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\MitraController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\TentangController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\UlasanController;
use App\Http\Controllers\RetribusiController;
use App\Http\Controllers\Mitra as MitraCtrl;
use App\Http\Controllers\Admin as AdminCtrl;
use Illuminate\Support\Facades\Route;


// ======================================================
// PUBLIC
// ======================================================

Route::get('/', [HomeController::class, 'index'])
    ->name('home');


// ======================================================
// DESTINASI
// ======================================================

Route::get('/destinasi', [DestinasiController::class, 'index'])
    ->name('destinasi.index');

Route::get('/destinasi/{slug}', [DestinasiController::class, 'show'])
    ->name('destinasi.show');


    // ======================================================
// E-RETRIBUSI DESTINASI
// ======================================================

Route::prefix('retribusi')
    ->name('retribusi.')
    ->group(function () {

        // STEP 1
        Route::get(
            '/{destinasi:slug}/step1',
            [RetribusiController::class, 'step1']
        )->name('step1');

        Route::post(
            '/{destinasi:slug}/step1',
            [RetribusiController::class, 'storeStep1']
        )->name('step1.store');

        // STEP 2
        Route::get(
            '/step2',
            [RetribusiController::class, 'step2']
        )->name('step2');

        Route::post(
            '/step2',
            [RetribusiController::class, 'storeStep2']
        )->name('step2.store');

        // PEMBAYARAN
        Route::get(
            '/pembayaran',
            [RetribusiController::class, 'pembayaran']
        )->name('pembayaran');

        Route::post(
            '/pembayaran',
            [RetribusiController::class, 'prosesPembayaran']
        )->name('pembayaran.proses');

        // E-RETRIBUSI
        Route::get(
            '/etiket/{booking_code}',
            [RetribusiController::class, 'etiket']
        )->name('etiket');
    });

// ======================================================
// EVENT & KALENDER
// ======================================================

Route::get('/event', [EventController::class, 'index'])
    ->name('event.index');

Route::get('/event/kalender', [EventController::class, 'kalender'])
    ->name('event.kalender');

Route::get('/event/tiket', [EventController::class, 'tiket'])
    ->name('event.tiket');

Route::get('/event/{slug}', [EventController::class, 'show'])
    ->name('event.show');


// ======================================================
// CHECKOUT E-TIKET
// ======================================================

Route::prefix('checkout')->name('checkout.')->group(function () {

    // STEP 1
    Route::get('/{event:slug}/step1', [CheckoutController::class, 'step1'])
        ->name('step1');

    Route::post('/{event:slug}/step1', [CheckoutController::class, 'storeStep1'])
        ->name('step1.store');

    // STEP 2
    Route::get('/step2', [CheckoutController::class, 'step2'])
        ->name('step2');

    Route::post('/step2', [CheckoutController::class, 'storeStep2'])
        ->name('step2.store');

    // PEMBAYARAN
    Route::get('/pembayaran', [CheckoutController::class, 'pembayaran'])
        ->name('pembayaran');

    Route::post('/pembayaran', [CheckoutController::class, 'prosesPembayaran'])
        ->name('pembayaran.proses');

    // E-TIKET
    Route::get('/etiket/{booking_code}', [CheckoutController::class, 'etiket'])
        ->name('etiket');
});


// ======================================================
// KULINER
// ======================================================

Route::get('/kuliner', [KulinerController::class, 'index'])
    ->name('kuliner.index');

Route::get('/kuliner/{slug}', [KulinerController::class, 'show'])
    ->name('kuliner.show');


// ======================================================
// LAPORAN WARGA
// ======================================================

Route::get('/laporan', [LaporanController::class, 'index'])
    ->name('laporan.index');

Route::post('/laporan', [LaporanController::class, 'store'])
    ->name('laporan.store');

Route::get('/laporan/lacak', [LaporanController::class, 'lacak'])
    ->name('laporan.lacak');

Route::post('/laporan/cek-status', [LaporanController::class, 'cekStatus'])
    ->name('laporan.cek');


// ======================================================
// MITRA
// ======================================================

Route::get('/mitra/daftar', [MitraController::class, 'register'])
    ->name('mitra.register');

Route::post('/mitra/daftar', [MitraController::class, 'store'])
    ->name('mitra.store');

Route::get('/mitra/dashboard', [MitraController::class, 'dashboard'])
    ->name('mitra.dashboard')
    ->middleware('auth');


// ======================================================
// PROFIL WARGA
// ======================================================

Route::get('/profil', [ProfilController::class, 'index'])
    ->name('profil.index')
    ->middleware('auth');


// ======================================================
// TENTANG & KONTAK
// ======================================================

Route::get('/tentang', [TentangController::class, 'index'])
    ->name('tentang.index');

Route::get('/kontak', [TentangController::class, 'kontak'])
    ->name('tentang.kontak');


// ======================================================
// ADMIN
// ======================================================

Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth'])
    ->group(function () {

        Route::get('/dashboard', [AdminController::class, 'dashboard'])
            ->name('dashboard');
    });


// ======================================================
// BREEZE DASHBOARD
// ======================================================

Route::get('/dashboard', function () {
    return view('dashboard');
})
    ->middleware(['auth', 'verified'])
    ->name('dashboard');


// ======================================================
// PROFILE ACCOUNT - BREEZE
// ======================================================

Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});


// ======================================================
// ULASAN
// ======================================================

Route::middleware('auth')->group(function () {

    Route::get('/ulasan/tulis/{tipe}/{slug}', [UlasanController::class, 'create'])
        ->name('ulasan.create');

    Route::post('/ulasan', [UlasanController::class, 'store'])
        ->name('ulasan.store');
});


// ======================================================
// E-TIKET MILIK USER
// ======================================================

Route::middleware('auth')->group(function () {

    Route::get('/profil/e-tiket', [ProfileController::class, 'etiketSaya'])
        ->name('profil.etiket');
});


// ======================================================
// Mitra
// ======================================================
Route::middleware(['auth', 'role:mitra'])->prefix('mitra')->name('mitra.')->group(function () {
    Route::get('/profil', [MitraCtrl\ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profil', [MitraCtrl\ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profil/dokumen', [MitraCtrl\ProfileController::class, 'uploadDocument'])->name('profile.document.upload');
    Route::put('/profil/jam-operasional', [MitraCtrl\ProfileController::class, 'updateOperationalHours'])->name('profile.hours.update');

    Route::resource('produk', MitraCtrl\ProductController::class)->except(['show']);

    Route::resource('pesanan', MitraCtrl\OrderController::class)->only(['index', 'show']);
    Route::put('/pesanan/{order}/status', [MitraCtrl\OrderController::class, 'updateStatus'])->name('pesanan.status');

    Route::resource('event', MitraCtrl\EventController::class);
    Route::resource('event.tiket', MitraCtrl\EventTicketController::class)->shallow();

    Route::get('/ulasan', [MitraCtrl\ReviewController::class, 'index'])->name('ulasan.index');
    Route::post('/ulasan/{review}/balas', [MitraCtrl\ReviewController::class, 'reply'])->name('ulasan.reply');

    Route::get('/keuangan', [MitraCtrl\FinanceController::class, 'index'])->name('keuangan.index');
    Route::get('/keuangan/export', [MitraCtrl\FinanceController::class, 'export'])->name('keuangan.export');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminCtrl\DashboardController::class, 'index'])->name('dashboard');

    Route::get('/mitra/verifikasi', [AdminCtrl\MitraVerificationController::class, 'index'])->name('mitra.verifikasi.index');
    Route::get('/mitra/verifikasi/{mitra}', [AdminCtrl\MitraVerificationController::class, 'show'])->name('mitra.verifikasi.show');
    Route::put('/mitra/verifikasi/{mitra}/setujui', [AdminCtrl\MitraVerificationController::class, 'approve'])->name('mitra.verifikasi.approve');
    Route::put('/mitra/verifikasi/{mitra}/tolak', [AdminCtrl\MitraVerificationController::class, 'reject'])->name('mitra.verifikasi.reject');
    Route::put('/mitra/verifikasi/{mitra}/revisi', [AdminCtrl\MitraVerificationController::class, 'requestRevision'])->name('mitra.verifikasi.revisi');

    Route::resource('destinasi', AdminCtrl\DestinationController::class);
    Route::resource('opd', AdminCtrl\OpdDirectoryController::class);
    Route::get('/event', [AdminCtrl\EventOversightController::class, 'index'])->name('event.index');
    Route::get('/retribusi', [AdminCtrl\RetributionController::class, 'index'])->name('retribusi.index');

    Route::get('/pengaduan', [AdminCtrl\ComplaintController::class, 'index'])->name('pengaduan.index');
    Route::put('/pengaduan/{complaint}/status', [AdminCtrl\ComplaintController::class, 'updateStatus'])->name('pengaduan.status');

    Route::get('/pengaturan-sistem', [AdminCtrl\SystemSettingController::class, 'index'])->name('sistem.index');
    Route::put('/pengaturan-sistem', [AdminCtrl\SystemSettingController::class, 'update'])->name('sistem.update');
    Route::get('/audit-log', [AdminCtrl\SystemSettingController::class, 'auditLog'])->name('sistem.audit');
});

// ======================================================
// AUTH
// ======================================================

require __DIR__ . '/auth.php';
