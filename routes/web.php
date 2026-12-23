<?php

use App\Http\Controllers\Admin as AdminCtrl;
use App\Http\Controllers\Admin\PengaduanController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\CctvController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\DestinasiController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\KulinerController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\Mitra as MitraCtrl;
use App\Http\Controllers\MitraController;
use App\Http\Controllers\PemilikController;
use App\Http\Controllers\PemilikMenuController;
use App\Http\Controllers\Pengelola\DestinasiController as PengelolaDestinasiController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RetribusiController;
use App\Http\Controllers\TentangController;
use App\Http\Controllers\TicketCheckInController;
use App\Http\Controllers\UlasanController;
use App\Http\Controllers\UlasanWisataController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;


Route::get('/', [HomeController::class, 'index'])->name('home');


Route::get('/wisata', [DestinasiController::class, 'index'])->name('wisata.index');
Route::get('/wisata/{destinasi:slug}', [DestinasiController::class, 'show'])->name('wisata.show');

Route::middleware('auth')->group(function () {
    Route::post('/wisata/{destinasi:slug}/ulasan', [UlasanWisataController::class, 'store'])->name('wisata.ulasan.store');
    Route::put('/wisata-ulasan/{ulasan}', [UlasanWisataController::class, 'update'])->name('wisata.ulasan.update');
    Route::delete('/wisata-ulasan/{ulasan}', [UlasanWisataController::class, 'destroy'])->name('wisata.ulasan.destroy');
});


Route::prefix('retribusi')->name('retribusi.')->group(function () {
    Route::get('/{destinasi}/step1', [RetribusiController::class, 'step1'])->name('step1');
    Route::post('/{destinasi}/step1', [RetribusiController::class, 'storeStep1'])->name('step1.store');

    Route::get('/step2', [RetribusiController::class, 'step2'])->name('step2');
    Route::post('/step2', [RetribusiController::class, 'storeStep2'])->name('step2.store');

    Route::get('/pembayaran', [RetribusiController::class, 'pembayaran'])->name('pembayaran');
    Route::post('/pembayaran', [RetribusiController::class, 'prosesPembayaran'])->name('pembayaran.proses');

    Route::get('/etiket/{booking_code}', [RetribusiController::class, 'etiket'])->name('etiket');
});


Route::get('/event', [EventController::class, 'index'])->name('event.index');
Route::get('/event/kalender', [EventController::class, 'kalender'])->name('event.kalender');
Route::get('/event/tiket', [EventController::class, 'tiket'])->name('event.tiket');
Route::post('/event/tiket/cek', [EventController::class, 'cekTiket'])->name('event.tiket.cek');
Route::get('/event/{slug}', [EventController::class, 'show'])->name('event.show');


Route::prefix('checkout')->name('checkout.')->group(function () {
    Route::get('/{event:slug}/step1', [CheckoutController::class, 'step1'])->name('step1');
    Route::post('/{event:slug}/step1', [CheckoutController::class, 'storeStep1'])->name('step1.store');

    Route::get('/step2', [CheckoutController::class, 'step2'])->name('step2');
    Route::post('/step2', [CheckoutController::class, 'storeStep2'])->name('step2.store');
    Route::post('/promo/check', [CheckoutController::class, 'checkPromo'])->name('promo.check');

    Route::get('/pembayaran', [CheckoutController::class, 'pembayaran'])->name('pembayaran');
    Route::get('/status/{booking_code}', [CheckoutController::class, 'checkPaymentStatus'])->name('status');

    Route::get('/etiket/{booking_code}', [CheckoutController::class, 'etiket'])->name('etiket');
});

Route::post('/midtrans/notification', [CheckoutController::class, 'midtransNotification'])
    ->name('midtrans.notification');


// ===== MODUL KULINER (laporan Bulan Derby) =====
Route::get('/kuliner', [KulinerController::class, 'index'])->name('kuliner.index');
Route::get('/kuliner/{usaha}', [KulinerController::class, 'show'])->whereNumber('usaha')->name('kuliner.show');
Route::post('/kuliner/{usaha}/ulasan', [UlasanWisataController::class, 'storeKuliner'])->whereNumber('usaha')
    ->middleware('auth')->name('kuliner.ulasan.store');
Route::get('/kuliner/{usaha}/ulasan', fn ($usaha) => redirect()->to(route('kuliner.show', $usaha) . '#ulasan'))
    ->whereNumber('usaha')->name('kuliner.ulasan');
Route::get('/makanan-khas', [KulinerController::class, 'makanan'])->name('kuliner.makanan');
Route::get('/makanan-khas/{makanan:slug}', [KulinerController::class, 'makananShow'])->name('kuliner.makanan.show');
Route::redirect('/menu', '/kuliner')->name('menu.index');
Route::get('/beranda', fn () => redirect()->route('kuliner.index', request()->query()))->name('beranda');
Route::get('/usaha/{id}', fn ($id) => redirect()->route('kuliner.show', $id))->whereNumber('id')->name('usaha.detail');
Route::get('/usaha/{id}/ulasan', fn ($id) => redirect()->to(route('kuliner.show', $id) . '#ulasan'))->whereNumber('id')->name('usaha.ulasan');

// Peta terpadu Wisata + Kuliner + Event & panduan wisata (data dari ketiga modul)
Route::get('/peta', [PageController::class, 'peta'])->name('peta');
Route::get('/panduan', [PageController::class, 'panduan'])->name('panduan');
// FR-21: data destinasi terpublikasi untuk modul Event & Kuliner (baca-saja)
Route::get('/api/destinasi', [DestinasiController::class, 'api'])->name('api.destinasi');

Route::get('/cctv', [CctvController::class, 'publicIndex'])->name('cctv.index');
Route::get('/cctv-proxy/{cctv}/{file?}', [CctvController::class, 'proxyStream'])
    ->where('file', '.*')
    ->withoutMiddleware([
        \Illuminate\Cookie\Middleware\EncryptCookies::class,
        \Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse::class,
        \Illuminate\Session\Middleware\StartSession::class,
        \Illuminate\View\Middleware\ShareErrorsFromSession::class,
        \Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class,
    ])
    ->name('cctv.proxy');


Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
Route::post('/laporan', [LaporanController::class, 'store'])->name('laporan.store');
Route::get('/laporan/lacak', [LaporanController::class, 'lacak'])->name('laporan.lacak');
Route::post('/laporan/cek-status', [LaporanController::class, 'cekStatus'])->name('laporan.cek');


Route::get('/mitra/daftar', [MitraController::class, 'register'])->name('mitra.register');
Route::post('/mitra/daftar', [MitraController::class, 'store'])->name('mitra.store');
Route::get('/mitra/dashboard', [MitraController::class, 'dashboard'])->name('mitra.dashboard')->middleware('auth');


Route::get('/profil', [ProfilController::class, 'index'])->name('profil.index')->middleware('auth');


Route::get('/tentang', [TentangController::class, 'index'])->name('tentang.index');
Route::get('/kontak', [TentangController::class, 'kontak'])->name('tentang.kontak');


Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminCtrl\DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/laporan-bulanan-pdf', [AdminCtrl\DashboardController::class, 'exportMonthlyReportPdf'])
        ->name('dashboard.laporan-pdf');

    Route::get('/pengguna', [AdminController::class, 'pengguna'])->name('pengguna');
    Route::patch('/pengguna/{id}/role', [AdminController::class, 'updateRole'])->name('pengguna.role');
    Route::delete('/pengguna/{id}', [AdminController::class, 'hapusPengguna'])->name('pengguna.hapus');
    Route::post('/pengguna', [AdminController::class, 'simpanPengguna'])->name('pengguna.store');
    Route::patch('/pengguna/{id}/aktif', [AdminController::class, 'toggleAktif'])->name('pengguna.aktif');

    // Data master: kategori wisata & katalog makanan khas
    Route::get('/kategori-wisata', [AdminCtrl\MasterDataController::class, 'kategori'])->name('kategori.index');
    Route::post('/kategori-wisata', [AdminCtrl\MasterDataController::class, 'kategoriStore'])->name('kategori.store');
    Route::put('/kategori-wisata/{kategori}', [AdminCtrl\MasterDataController::class, 'kategoriUpdate'])->name('kategori.update');
    Route::delete('/kategori-wisata/{kategori}', [AdminCtrl\MasterDataController::class, 'kategoriDestroy'])->name('kategori.destroy');
    Route::get('/makanan-khas', [AdminCtrl\MasterDataController::class, 'makanan'])->name('makanan.index');
    Route::post('/makanan-khas', [AdminCtrl\MasterDataController::class, 'makananStore'])->name('makanan.store');
    Route::put('/makanan-khas/{makanan}', [AdminCtrl\MasterDataController::class, 'makananUpdate'])->name('makanan.update');
    Route::delete('/makanan-khas/{makanan}', [AdminCtrl\MasterDataController::class, 'makananDestroy'])->name('makanan.destroy');

    Route::get('/menu-persetujuan', [AdminController::class, 'persetujuanMenu'])->name('menu.persetujuan');
    Route::patch('/menu-persetujuan/{id}/setujui', [AdminController::class, 'setujuiMenu'])->name('menu.setujui');
    Route::patch('/menu-persetujuan/{id}/tolak', [AdminController::class, 'tolakMenu'])->name('menu.tolak');

    Route::prefix('checkin')->name('checkin.')->group(function () {
        Route::get('/', [TicketCheckInController::class, 'adminIndex'])->name('index');
        Route::post('/lookup', [TicketCheckInController::class, 'adminLookup'])->name('lookup');
        Route::post('/confirm', [TicketCheckInController::class, 'adminConfirm'])->name('confirm');
    });

    Route::get('/mitra/verifikasi', [AdminCtrl\MitraVerificationController::class, 'index'])
        ->name('mitra.verifikasi.index');

    Route::get('/mitra/verifikasi/create', [AdminCtrl\MitraVerificationController::class, 'create'])
        ->name('mitra.verifikasi.create');
    Route::post('/mitra/verifikasi', [AdminCtrl\MitraVerificationController::class, 'store'])
        ->name('mitra.verifikasi.store');

    Route::get('/mitra/verifikasi/{mitra}', [AdminCtrl\MitraVerificationController::class, 'show'])
        ->name('mitra.verifikasi.show');
    Route::post('/mitra/verifikasi/{mitra}/setujui', [AdminCtrl\MitraVerificationController::class, 'approve'])
        ->name('mitra.verifikasi.approve');
    Route::post('/mitra/verifikasi/{mitra}/tolak', [AdminCtrl\MitraVerificationController::class, 'reject'])
        ->name('mitra.verifikasi.reject');
    Route::post('/mitra/verifikasi/{mitra}/revisi', [AdminCtrl\MitraVerificationController::class, 'requestRevision'])
        ->name('mitra.verifikasi.revisi');

    // ===== Modul Wisata (tabel `destinasi`, sama dengan halaman publik & pengelola) =====
    Route::get('/destinasi/verifikasi', [AdminCtrl\DestinationController::class, 'verifikasi'])->name('destinasi.verifikasi');
    Route::post('/destinasi/{destinasi}/setujui', [AdminCtrl\DestinationController::class, 'setujui'])->name('destinasi.setujui');
    Route::post('/destinasi/{destinasi}/tolak', [AdminCtrl\DestinationController::class, 'tolak'])->name('destinasi.tolak');
    Route::post('/destinasi/{destinasi}/publikasi', [AdminCtrl\DestinationController::class, 'publikasi'])->name('destinasi.publikasi');
    Route::resource('destinasi', AdminCtrl\DestinationController::class)->parameters(['destinasi' => 'destinasi']);
    Route::redirect('/wisata', '/admin/destinasi')->name('wisata.index');

    // ===== Modul Kuliner: verifikasi usaha (persetujuan menu ada di /menu-persetujuan) =====
    Route::get('/kuliner', [AdminCtrl\KulinerVerifikasiController::class, 'index'])->name('kuliner.index');
    Route::post('/kuliner/{usaha}/setujui', [AdminCtrl\KulinerVerifikasiController::class, 'setujui'])->name('kuliner.setujui');
    Route::post('/kuliner/{usaha}/tolak', [AdminCtrl\KulinerVerifikasiController::class, 'tolak'])->name('kuliner.tolak');

    // ===== Moderasi ulasan Wisata & Kuliner =====
    Route::get('/ulasan', [AdminCtrl\UlasanModerasiController::class, 'index'])->name('ulasan.index');
    Route::patch('/ulasan/{ulasan}/toggle', [AdminCtrl\UlasanModerasiController::class, 'toggle'])->name('ulasan.toggle');

    Route::resource('opd', AdminCtrl\OpdDirectoryController::class);

    Route::get('/event', [AdminCtrl\EventOversightController::class, 'index'])->name('event.index');
    Route::get('/event/create', [AdminCtrl\EventOversightController::class, 'create'])->name('event.create');
    Route::post('/event', [AdminCtrl\EventOversightController::class, 'store'])->name('event.store');

    Route::get('/event/mitra/{mitraEvent}', [AdminCtrl\EventOversightController::class, 'show'])->name('event.show');
    Route::post('/event/mitra/{mitraEvent}/approve', [AdminCtrl\EventOversightController::class, 'approve'])->name('event.approve');
    Route::post('/event/mitra/{mitraEvent}/reject', [AdminCtrl\EventOversightController::class, 'reject'])->name('event.reject');
    Route::delete('/event/mitra/{mitraEvent}', [AdminCtrl\EventOversightController::class, 'destroy'])->name('event.destroy');

    Route::get('/event/{event}/edit', [AdminCtrl\EventOversightController::class, 'edit'])->name('event.edit');
    Route::put('/event/{event}', [AdminCtrl\EventOversightController::class, 'update'])->name('event.update');
    Route::delete('/event/{event}', [AdminCtrl\EventOversightController::class, 'destroyOfficial'])->name('event.official.destroy');

    Route::post('/event/{event}/ticket-type', [AdminCtrl\EventOversightController::class, 'storeTicketType'])->name('event.ticket-type.store');
    Route::delete('/event/{event}/ticket-type/{ticketTypeId}', [AdminCtrl\EventOversightController::class, 'destroyTicketType'])->name('event.ticket-type.destroy');

    Route::get('/retribusi', [AdminCtrl\RetributionController::class, 'index'])->name('retribusi.index');

    Route::get('/pengaduan', [PengaduanController::class, 'index'])->name('pengaduan.index');
    Route::get('/pengaduan/{laporan}', [PengaduanController::class, 'show'])->name('pengaduan.show');
    Route::patch('/pengaduan/{laporan}/status', [PengaduanController::class, 'updateStatus'])->name('pengaduan.updateStatus');

    Route::get('/pengaturan-sistem', [AdminCtrl\SystemSettingController::class, 'index'])->name('sistem.index');
    Route::put('/pengaturan-sistem', [AdminCtrl\SystemSettingController::class, 'update'])->name('sistem.update');
    Route::get('/audit-log', [AdminCtrl\SystemSettingController::class, 'auditLog'])->name('sistem.audit');

    Route::get('/produk', [AdminCtrl\ProductOversightController::class, 'index'])->name('produk.index');
    Route::get('/produk/{product}', [AdminCtrl\ProductOversightController::class, 'show'])->name('produk.show');
    Route::post('/produk/{product}/toggle', [AdminCtrl\ProductOversightController::class, 'toggleAvailability'])->name('produk.toggle');
    Route::delete('/produk/{product}', [AdminCtrl\ProductOversightController::class, 'destroy'])->name('produk.destroy');

    Route::resource('cctv', AdminCtrl\CctvController::class)->except(['show', 'create', 'edit']);
    Route::patch('/cctv/{cctv}/toggle', [AdminCtrl\CctvController::class, 'toggle'])->name('cctv.toggle');
});


Route::get('/dashboard', function () {
    $role = Auth::user()->role ?? null;

    return match ($role) {
        'admin'     => redirect()->route('admin.dashboard'),
        'mitra'     => redirect()->route('mitra.event.index'),
        'pemilik'   => redirect()->route('pemilik.dashboard'),
        'pengelola' => redirect()->route('pengelola.dashboard'),
        default     => redirect()->route('home'),
    };
})->middleware(['auth', 'verified'])->name('dashboard');


Route::middleware(['auth', 'role:pemilik'])
    ->prefix('pemilik')
    ->name('pemilik.')
    ->group(function () {
        Route::get('/dashboard', [PemilikController::class, 'dashboard'])
            ->name('dashboard');

        // UC-06 / FR-08: mendaftarkan usaha kuliner (menunggu verifikasi admin)
        Route::get('/usaha/daftar', [PemilikController::class, 'create'])->name('usaha.create');
        Route::post('/usaha', [PemilikController::class, 'store'])->name('usaha.store');

        Route::get('/usaha/{id}', [PemilikController::class, 'kelolaUsaha'])
            ->whereNumber('id')
            ->name('usaha.kelola');

        Route::get('/usaha/{id}/profil/edit', [PemilikController::class, 'editProfilUsaha'])
            ->whereNumber('id')
            ->name('usaha.profil.edit');

        Route::put('/usaha/{id}/profil', [PemilikController::class, 'updateProfilUsaha'])
            ->whereNumber('id')
            ->name('usaha.profil.update');

        Route::get('/usaha/{id}/menu', [PemilikMenuController::class, 'index'])
            ->whereNumber('id')
            ->name('menu.index');

        Route::get('/usaha/{id}/menu/tambah', [PemilikMenuController::class, 'create'])
            ->whereNumber('id')
            ->name('menu.create');

        Route::post('/usaha/{id}/menu', [PemilikMenuController::class, 'store'])
            ->whereNumber('id')
            ->name('menu.store');

        Route::get('/usaha/{id}/menu/{menuId}/edit', [PemilikMenuController::class, 'edit'])
            ->whereNumber('id')
            ->whereNumber('menuId')
            ->name('menu.edit');

        Route::put('/usaha/{id}/menu/{menuId}', [PemilikMenuController::class, 'update'])
            ->whereNumber('id')
            ->whereNumber('menuId')
            ->name('menu.update');

        Route::delete('/usaha/{id}/menu/{menuId}', [PemilikMenuController::class, 'destroy'])
            ->whereNumber('id')
            ->whereNumber('menuId')
            ->name('menu.destroy');
    });


Route::middleware(['auth', 'role:pengelola'])
    ->prefix('pengelola')
    ->name('pengelola.')
    ->group(function () {
        Route::get('/dashboard', [PengelolaDestinasiController::class, 'dashboard'])
            ->name('dashboard');

        Route::resource('destinasi', PengelolaDestinasiController::class)
            ->except(['show'])
            ->parameters(['destinasi' => 'destinasi']);
    });


Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/profil/e-tiket', [ProfileController::class, 'etiketSaya'])->name('profil.etiket');

    Route::get('/ulasan/tulis/{tipe}/{slug}', [UlasanController::class, 'create'])->name('ulasan.create');
    Route::post('/ulasan', [UlasanController::class, 'store'])->name('ulasan.store');
});


Route::middleware(['auth', 'role:mitra'])
    ->prefix('mitra')
    ->name('mitra.')
    ->group(function () {
        Route::prefix('checkin')->name('checkin.')->group(function () {
            Route::get('/', [TicketCheckInController::class, 'mitraIndex'])->name('index');
            Route::post('/lookup', [TicketCheckInController::class, 'mitraLookup'])->name('lookup');
            Route::post('/confirm', [TicketCheckInController::class, 'mitraConfirm'])->name('confirm');
        });

        Route::get('/profil', [MitraCtrl\ProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/profil', [MitraCtrl\ProfileController::class, 'update'])->name('profile.update');
        Route::post('/profil/dokumen', [MitraCtrl\ProfileController::class, 'uploadDocument'])->name('profile.document.upload');
        Route::put('/profil/jam-operasional', [MitraCtrl\ProfileController::class, 'updateOperationalHours'])->name('profile.hours.update');
        Route::get('/profil/publik', [MitraCtrl\ProfileController::class, 'publicView'])->name('profile.public');
        Route::get('/profil/rekap', [MitraCtrl\ProfileController::class, 'rekap'])->name('profile.rekap');

        Route::get('/keuangan', [MitraCtrl\FinanceController::class, 'index'])->name('keuangan.index');
        Route::get('/keuangan/export', [MitraCtrl\FinanceController::class, 'export'])->name('keuangan.export');
        Route::post('/keuangan/tarik-saldo', [MitraCtrl\FinanceController::class, 'withdraw'])->name('keuangan.withdraw');

        Route::resource('produk', MitraCtrl\ProductController::class)->except(['show']);
        Route::patch('/produk/{produk}/toggle', [MitraCtrl\ProductController::class, 'toggle'])->name('produk.toggle');

        Route::resource('pesanan', MitraCtrl\OrderController::class)->only(['index', 'show']);
        Route::put('/pesanan/{order}/status', [MitraCtrl\OrderController::class, 'updateStatus'])->name('pesanan.status');

        Route::resource('event', MitraCtrl\EventController::class);
        Route::resource('event.tiket', MitraCtrl\EventTicketController::class)->only(['store', 'update', 'destroy'])->shallow();

        Route::get('/ulasan', [MitraCtrl\ReviewController::class, 'index'])->name('ulasan.index');
        Route::post('/ulasan/{review}/balas', [MitraCtrl\ReviewController::class, 'reply'])->name('ulasan.reply');
    });


require __DIR__ . '/auth.php';
