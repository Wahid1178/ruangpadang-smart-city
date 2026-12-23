<aside
    style="position:fixed; left:0; top:0; height:100%; width:288px; z-index:50; display:flex; flex-direction:column; justify-content:space-between; background:#303336; color:#fff; box-shadow:0 1px 8px rgba(0,0,0,0.06);"
>
    <div>
        {{-- Brand --}}
        <div style="height:64px; padding:0 24px; display:flex; align-items:center; gap:12px; background:rgba(70,73,76,0.4);">
            <img
                src="{{ asset('images/logo-ruangpadang.png') }}"
                alt="RuangPadang"
                style="height:36px; width:auto; object-fit:contain;"
                onerror="this.style.display='none';"
            />
            <div>
                <div style="font-weight:600; font-size:16px; color:#fff;">RuangPadang</div>
                <div style="font-size:10px; text-transform:uppercase; letter-spacing:0.05em; color:#f6be39;">Portal Mitra Usaha</div>
            </div>
        </div>

        {{-- Menu --}}
        <div style="padding:12px 16px;">
            <div style="padding:4px 8px; margin-bottom:4px; font-size:10px; font-weight:700; text-transform:uppercase; color:#b6b8bc;">
                Navigasi Kelola
            </div>

            @php
                $url = function ($name) {
                    try {
                        return \Illuminate\Support\Facades\Route::has($name) ? route($name) : '#';
                    } catch (\Throwable $e) {
                        return '#';
                    }
                };
                $active = request()->routeIs('mitra.dashboard');
            @endphp

            <nav style="display:flex; flex-direction:column; gap:4px;">
                <a href="{{ $url('mitra.dashboard') }}"
                   style="display:flex; align-items:center; gap:12px; padding:10px 16px; border-radius:8px; text-decoration:none; font-size:14px; font-weight:500; {{ request()->routeIs('mitra.dashboard') ? 'background:#8b1e26;color:#fff;' : 'color:#c5c6ca;' }}">
                    <span class="material-symbols-outlined" style="font-size:20px;">space_dashboard</span>
                    Ringkasan / Overview
                </a>

                <a href="{{ $url('mitra.pesanan.index') }}"
                   style="display:flex; align-items:center; gap:12px; padding:10px 16px; border-radius:8px; text-decoration:none; font-size:14px; font-weight:500; {{ request()->routeIs('mitra.pesanan.*') ? 'background:#8b1e26;color:#fff;' : 'color:#c5c6ca;' }}">
                    <span class="material-symbols-outlined" style="font-size:20px;">table_restaurant</span>
                    Reservasi &amp; Pesanan
                </a>

                <a href="{{ $url('mitra.produk.index') }}"
                   style="display:flex; align-items:center; gap:12px; padding:10px 16px; border-radius:8px; text-decoration:none; font-size:14px; font-weight:500; {{ request()->routeIs('mitra.produk.*') ? 'background:#8b1e26;color:#fff;' : 'color:#c5c6ca;' }}">
                    <span class="material-symbols-outlined" style="font-size:20px;">restaurant_menu</span>
                    Manajemen Produk
                </a>

                <a href="{{ $url('mitra.event.index') }}"
                   style="display:flex; align-items:center; gap:12px; padding:10px 16px; border-radius:8px; text-decoration:none; font-size:14px; font-weight:500; {{ request()->routeIs('mitra.event.*') ? 'background:#8b1e26;color:#fff;' : 'color:#c5c6ca;' }}">
                    <span class="material-symbols-outlined" style="font-size:20px;">confirmation_number</span>
                    Tiket &amp; Event
                </a>

                <a href="{{ $url('mitra.ulasan.index') }}"
                   style="display:flex; align-items:center; gap:12px; padding:10px 16px; border-radius:8px; text-decoration:none; font-size:14px; font-weight:500; {{ request()->routeIs('mitra.ulasan.*') ? 'background:#8b1e26;color:#fff;' : 'color:#c5c6ca;' }}">
                    <span class="material-symbols-outlined" style="font-size:20px;">reviews</span>
                    Ulasan Pengunjung
                </a>

                <a href="{{ $url('mitra.keuangan.index') }}"
                   style="display:flex; align-items:center; gap:12px; padding:10px 16px; border-radius:8px; text-decoration:none; font-size:14px; font-weight:500; {{ request()->routeIs('mitra.keuangan.*') ? 'background:#8b1e26;color:#fff;' : 'color:#c5c6ca;' }}">
                    <span class="material-symbols-outlined" style="font-size:20px;">payments</span>
                    Laporan Penjualan
                </a>

                <a href="{{ $url('mitra.profile.edit') }}"
                   style="display:flex; align-items:center; gap:12px; padding:10px 16px; border-radius:8px; text-decoration:none; font-size:14px; font-weight:500; {{ request()->routeIs('mitra.profile.*') ? 'background:#8b1e26;color:#fff;' : 'color:#c5c6ca;' }}">
                    <span class="material-symbols-outlined" style="font-size:20px;">storefront</span>
                    Pengaturan Gerai
                </a>
            </nav>
        </div>
    </div>

    <div style="padding:16px;">
        <div style="padding:16px; border-radius:12px; background:rgba(70,73,76,0.5);">
            <div style="display:flex; align-items:center; gap:8px; margin-bottom:4px;">
                <span class="material-symbols-outlined" style="font-size:20px; color:#f6be39;">verified</span>
                <span style="font-size:14px; font-weight:600; color:#fff;">Mitra Terverifikasi</span>
            </div>
            <p style="font-size:12px; color:#b6b8bc; margin:0;">{{ auth()->user()->name ?? 'Mitra Usaha' }}</p>
        </div>
    </div>
</aside>
