{{-- Sidebar dashboard tunggal untuk semua peran (admin, mitra/event, pengelola/wisata, pemilik/kuliner). --}}
@php
    $u = auth()->user();
    $role = $u->role ?? '';
    $r = fn ($name, ...$p) => \Illuminate\Support\Facades\Route::has($name) ? route($name, ...$p) : null;

    $menu = match ($role) {
        'admin' => [
            'Ringkasan' => [
                ['Dashboard Kota', 'dashboard', 'admin.dashboard', 'admin.dashboard'],
                ['Pengguna & Akun', 'group', 'admin.pengguna', 'admin.pengguna*'],
            ],
            'Modul Wisata' => [
                ['Kelola Destinasi', 'travel_explore', 'admin.destinasi.index', 'admin.destinasi.index|admin.destinasi.create|admin.destinasi.edit'],
                ['Verifikasi Destinasi', 'fact_check', 'admin.destinasi.verifikasi', 'admin.destinasi.verifikasi'],
                ['Kategori Wisata', 'category', 'admin.kategori.index', 'admin.kategori.*'],
            ],
            'Modul Kuliner' => [
                ['Verifikasi Usaha', 'storefront', 'admin.kuliner.index', 'admin.kuliner.*'],
                ['Persetujuan Menu', 'restaurant_menu', 'admin.menu.persetujuan', 'admin.menu.*'],
                ['Makanan Khas', 'menu_book', 'admin.makanan.index', 'admin.makanan.*'],
            ],
            'Modul Event' => [
                ['Event & E-Tiket', 'confirmation_number', 'admin.event.index', 'admin.event.*'],
                ['Verifikasi Mitra Event', 'verified_user', 'admin.mitra.verifikasi.index', 'admin.mitra.*'],
                ['Check-in Tiket', 'qr_code_scanner', 'admin.checkin.index', 'admin.checkin.*'],
            ],
            'Layanan Kota' => [
                ['Moderasi Ulasan', 'reviews', 'admin.ulasan.index', 'admin.ulasan.*'],
                ['Pengaduan Warga', 'campaign', 'admin.pengaduan.index', 'admin.pengaduan.*'],
                ['Monitoring Retribusi', 'payments', 'admin.retribusi.index', 'admin.retribusi.*'],
                ['CCTV Kota', 'videocam', 'admin.cctv.index', 'admin.cctv.*'],
                ['Direktori OPD', 'account_balance', 'admin.opd.index', 'admin.opd.*'],
                ['Pengaturan & Audit', 'admin_panel_settings', 'admin.sistem.index', 'admin.sistem.*'],
            ],
        ],
        'pengelola' => [
            'Modul Wisata' => [
                ['Dashboard', 'dashboard', 'pengelola.dashboard', 'pengelola.dashboard'],
                ['Destinasi Saya', 'travel_explore', 'pengelola.destinasi.index', 'pengelola.destinasi.index|pengelola.destinasi.edit'],
                ['Ajukan Destinasi', 'add_location_alt', 'pengelola.destinasi.create', 'pengelola.destinasi.create'],
            ],
        ],
        'pemilik' => [
            'Modul Kuliner' => [
                ['Dashboard', 'dashboard', 'pemilik.dashboard', 'pemilik.dashboard'],
                ['Daftarkan Usaha', 'add_business', 'pemilik.usaha.create', 'pemilik.usaha.create'],
            ],
        ],
        'mitra' => [
            'Modul Event' => [
                ['Ringkasan', 'space_dashboard', 'mitra.dashboard', 'mitra.dashboard'],
                ['Event Saya', 'confirmation_number', 'mitra.event.index', 'mitra.event.index|mitra.event.show|mitra.event.edit'],
                ['Buat Event', 'add_circle', 'mitra.event.create', 'mitra.event.create'],
                ['Check-in Tiket', 'qr_code_scanner', 'mitra.checkin.index', 'mitra.checkin.*'],
                ['Ulasan Peserta', 'reviews', 'mitra.ulasan.index', 'mitra.ulasan.*'],
                ['Laporan Penjualan', 'payments', 'mitra.keuangan.index', 'mitra.keuangan.*'],
                ['Profil Mitra', 'storefront', 'mitra.profile.edit', 'mitra.profile.*'],
            ],
        ],
        default => [],
    };

    // Pemilik: tautan langsung ke setiap usaha miliknya.
    if ($role === 'pemilik') {
        foreach (\App\Models\Usaha::where('user_id', $u->id)->orderBy('nama')->get(['id', 'nama']) as $us) {
            $menu['Usaha Saya'][] = [$us->nama, 'storefront', ['pemilik.usaha.kelola', $us->id], 'pemilik.usaha.*|pemilik.menu.*', $us->id];
        }
    }

    $peran = ['admin' => 'Administrator', 'pengelola' => 'Pengelola Wisata', 'pemilik' => 'Pemilik Usaha Kuliner', 'mitra' => 'Mitra Event'][$role] ?? 'Pengguna';
@endphp
<aside class="w-full min-h-full bg-surface-container-lowest flex flex-col justify-between shadow-[0_1px_8px_rgba(0,0,0,0.04)]">
    <div class="flex flex-col">
        <a href="{{ route('home') }}" class="px-6 pt-6 pb-4 flex items-center gap-3">
            <img alt="RuangPadang" class="h-8 w-auto max-w-[120px] object-contain" src="{{ asset('images/logo-ruangpadang.png') }}">
            <div class="flex flex-col leading-tight">
                <span class="font-label-caps text-[10px] text-on-surface-variant tracking-wider uppercase">RuangPadang</span>
                <span class="font-label-caps text-[10px] text-primary font-bold tracking-wider uppercase">{{ $peran }}</span>
            </div>
        </a>

        <nav class="flex flex-col gap-0.5 px-4 pb-4">
            @foreach ($menu as $grup => $items)
                <p class="px-3 pt-4 pb-1 font-label-caps text-[10px] uppercase tracking-widest text-outline">{{ $grup }}</p>
                @foreach ($items as $it)
                    @php
                        [$label, $icon, $route, $pola] = $it;
                        $href = is_array($route) ? $r($route[0], $route[1]) : $r($route);
                        $aktif = collect(explode('|', $pola))->contains(fn ($p) => request()->routeIs($p));
                        if (isset($it[4])) { $aktif = $aktif && (int) request()->route('id') === (int) $it[4]; }
                    @endphp
                    @if ($href)
                        <a href="{{ $href }}"
                           class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition-all font-label-lg text-label-lg
                                  {{ $aktif ? 'bg-primary-container text-on-primary shadow-sm' : 'text-on-surface-variant hover:bg-surface-container hover:text-on-surface' }}">
                            <span class="material-symbols-outlined text-[20px]">{{ $icon }}</span>
                            <span class="truncate">{{ $label }}</span>
                        </a>
                    @endif
                @endforeach
            @endforeach
        </nav>
    </div>

    <div class="p-4 space-y-2">
        <a href="{{ route('home') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-on-surface-variant hover:bg-surface-container font-label-lg text-label-lg">
            <span class="material-symbols-outlined text-[20px]">public</span> Lihat situs publik
        </a>
        <div class="p-4 bg-surface-container-low rounded-xl">
            <p class="font-label-lg text-label-lg text-on-surface truncate">{{ $u->name }}</p>
            <p class="text-xs text-on-surface-variant truncate">{{ $u->email }}</p>
            <form method="POST" action="{{ route('logout') }}" class="mt-3">
                @csrf
                <button type="submit" class="btn-outline btn-sm w-full"><span class="material-symbols-outlined text-[16px]">logout</span> Keluar</button>
            </form>
        </div>
    </div>
</aside>
