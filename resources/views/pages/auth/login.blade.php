@extends('layouts.app')

@section('title', 'Masuk - RuangPadang')

@section('content')
<main class="w-full pt-20 bg-surface min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-margin py-6 lg:py-10 w-full">

        <!-- Breadcrumb -->
        <div class="flex items-center justify-between gap-4 mb-6">
            <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-on-surface-variant font-label-md text-label-md">
                <a class="hover:text-primary transition-colors flex items-center gap-1" href="{{ route('home') }}">
                    <span class="material-symbols-outlined text-[16px]">home</span>
                    <span>Beranda</span>
                </a>
                <span class="text-outline-variant">/</span>
                <span class="text-primary font-bold">Masuk Akun</span>
            </nav>
        </div>

        <!-- Main Split Layout -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">

            <!-- KOLOM KIRI: Informasi Ekosistem RuangPadang (5 kolom) -->
            <div class="lg:col-span-5 relative flex flex-col justify-between overflow-hidden rounded-2xl bg-primary-container p-6 sm:p-8 lg:p-10 text-on-primary shadow-xl">
                <div class="absolute inset-0 opacity-10 pointer-events-none" style="background-image: radial-gradient(circle at 2px 2px, #ffffff 1px, transparent 0); background-size: 24px 24px;"></div>
                <div class="absolute -bottom-24 -left-20 w-72 h-72 rounded-full bg-secondary-container/20 blur-3xl pointer-events-none"></div>

                <div class="relative z-10 flex flex-col">
                    <div class="inline-flex items-center gap-2 self-start px-3 py-1.5 rounded-full bg-on-primary/15 backdrop-blur-md mb-6 border border-on-primary/20">
                        <span class="material-symbols-outlined text-secondary-fixed text-[18px]">location_city</span>
                        <span class="font-label-caps text-label-caps text-secondary-fixed uppercase tracking-wider">Portal Wisata &amp; Layanan Kota Padang</span>
                    </div>

                    <h1 class="font-headline-xl text-headline-xl text-on-primary tracking-tight font-bold mb-3 leading-tight">
                        Satu Akun untuk Ekosistem RuangPadang
                    </h1>
                    <p class="font-body-md text-body-md text-on-primary/85 mb-8 leading-relaxed">
                        Masuk untuk memesan e-tiket event budaya, membayar retribusi destinasi, mengelola usaha mitra, hingga memantau laporan warga.
                    </p>

                    <div class="space-y-4">
                        <div class="flex items-start gap-3.5 p-3.5 rounded-xl bg-on-primary/10 backdrop-blur-sm">
                            <div class="w-10 h-10 rounded-lg bg-secondary flex items-center justify-center text-on-secondary shrink-0 shadow-sm">
                                <span class="material-symbols-outlined text-[22px]">confirmation_number</span>
                            </div>
                            <div>
                                <h2 class="font-title-md text-title-md text-on-primary font-bold">E-Tiket Event &amp; Retribusi</h2>
                                <p class="font-body-sm text-body-sm text-on-primary/80">Reservasi tiket agenda budaya dan e-retribusi destinasi wisata Kota Padang.</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-3.5 p-3.5 rounded-xl bg-on-primary/10 backdrop-blur-sm">
                            <div class="w-10 h-10 rounded-lg bg-on-primary/20 flex items-center justify-center text-secondary-fixed shrink-0">
                                <span class="material-symbols-outlined text-[22px]">storefront</span>
                            </div>
                            <div>
                                <h2 class="font-title-md text-title-md text-on-primary font-bold">Portal Mitra Usaha &amp; UMKM</h2>
                                <p class="font-body-sm text-body-sm text-on-primary/80">Ajukan event baru, kelola katalog produk kuliner, dan pantau pesanan mitra.</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-3.5 p-3.5 rounded-xl bg-on-primary/10 backdrop-blur-sm">
                            <div class="w-10 h-10 rounded-lg bg-on-primary/20 flex items-center justify-center text-secondary-fixed shrink-0">
                                <span class="material-symbols-outlined text-[22px]">campaign</span>
                            </div>
                            <div>
                                <h2 class="font-title-md text-title-md text-on-primary font-bold">Kanal Laporan &amp; Aspirasi</h2>
                                <p class="font-body-sm text-body-sm text-on-primary/80">Kirim aduan fasilitas publik dan lacak status penanganannya secara langsung.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="relative z-10 mt-8 pt-4 border-t border-on-primary/15 flex items-center justify-between text-xs text-on-primary/75">
                    <span>RuangPadang • Kota Padang</span>
                    <span>Koneksi Terenkripsi</span>
                </div>
            </div>

            <!-- KOLOM KANAN: Form Login (7 kolom) -->
            <div class="lg:col-span-7 flex flex-col justify-between bg-surface-container-lowest rounded-2xl p-6 sm:p-8 lg:p-10 shadow-sm">
                <div>
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-6">
                        <div>
                            <span class="font-label-caps text-label-caps text-primary tracking-widest uppercase font-bold">Autentikasi Pengguna</span>
                            <h2 class="font-headline-lg text-headline-lg text-on-surface font-bold">Selamat Datang Kembali</h2>
                            <p class="font-body-md text-body-md text-on-surface-variant">Pilih peran akun Anda dan masukkan email beserta kata sandi.</p>
                        </div>
                        <div class="flex items-center gap-1.5 self-start px-3 py-1 rounded-lg bg-surface-container text-on-surface-variant font-label-caps text-label-caps">
                            <span class="material-symbols-outlined text-[16px] text-primary">lock</span>
                            <span>Aman</span>
                        </div>
                    </div>

                    <!-- Tab Kategori Akun -->
                    <div class="p-1.5 bg-surface-container-low rounded-xl flex flex-col sm:flex-row gap-1 mb-6">
                        <button class="flex-1 flex items-center justify-center gap-2 py-2.5 px-3 rounded-lg font-label-lg text-label-lg transition-all bg-primary text-on-primary shadow-sm font-bold"
                                id="tab-warga" onclick="switchRole('warga')" type="button">
                            <span class="material-symbols-outlined text-[18px]">person</span>
                            <span>Wisatawan / Warga</span>
                        </button>
                        <button class="flex-1 flex items-center justify-center gap-2 py-2.5 px-3 rounded-lg font-label-lg text-label-lg transition-all text-on-surface-variant hover:text-on-surface hover:bg-surface-container"
                                id="tab-mitra" onclick="switchRole('mitra')" type="button">
                            <span class="material-symbols-outlined text-[18px]">storefront</span>
                            <span>Mitra Usaha</span>
                        </button>
                        <button class="flex-1 flex items-center justify-center gap-2 py-2.5 px-3 rounded-lg font-label-lg text-label-lg transition-all text-on-surface-variant hover:text-on-surface hover:bg-surface-container"
                                id="tab-admin" onclick="switchRole('admin')" type="button">
                            <span class="material-symbols-outlined text-[18px]">admin_panel_settings</span>
                            <span>Admin</span>
                        </button>
                    </div>

                    <!-- Banner Keterangan Role -->
                    <div class="mb-6 px-4 py-3 rounded-xl bg-surface-container-low flex items-center justify-between gap-3 text-on-surface">
                        <div class="flex items-center gap-2.5">
                            <span class="material-symbols-outlined text-primary text-[20px]" id="role-icon">explore</span>
                            <span class="font-body-sm text-body-sm" id="role-text">Masuk untuk memesan tiket event, e-retribusi destinasi, dan membuat laporan warga.</span>
                        </div>
                        <span class="font-label-caps text-label-caps px-2 py-0.5 rounded bg-primary-fixed text-on-primary-fixed uppercase shrink-0" id="role-tag">Publik</span>
                    </div>

                    @if (session('status'))
                        <div class="mb-4 p-4 rounded-xl bg-green-100 text-green-800 text-sm">
                            {{ session('status') }}
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="mb-4 p-4 rounded-xl bg-error-container text-on-error-container">
                            <ul class="list-disc list-inside font-body-sm text-body-sm">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form class="space-y-4" method="POST" action="{{ route('login') }}">
                        @csrf

                        <div class="space-y-1.5">
                            <label class="block font-label-lg text-label-lg text-on-surface font-semibold" for="email" id="label-identifier">
                                Email Wisatawan / Warga
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-on-surface-variant">
                                    <span class="material-symbols-outlined text-[20px]">mail</span>
                                </div>
                                <input
                                    class="w-full pl-10 pr-4 py-3 rounded-xl bg-surface-container-low border border-surface-container-highest text-on-surface font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary focus:bg-surface-container-lowest transition-all placeholder:text-on-surface-variant/60"
                                    id="email"
                                    name="email"
                                    type="email"
                                    value="{{ old('email') }}"
                                    placeholder="nama@email.com"
                                    required
                                    autofocus
                                />
                            </div>
                        </div>

                        <div class="space-y-1.5">
                            <div class="flex items-center justify-between">
                                <label class="block font-label-lg text-label-lg text-on-surface font-semibold" for="password">
                                    Kata Sandi
                                </label>
                                @if (Route::has('password.request'))
                                    <a class="font-label-md text-label-md text-primary hover:underline" href="{{ route('password.request') }}">
                                        Lupa Kata Sandi?
                                    </a>
                                @endif
                            </div>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-on-surface-variant">
                                    <span class="material-symbols-outlined text-[20px]">key</span>
                                </div>
                                <input
                                    class="w-full pl-10 pr-12 py-3 rounded-xl bg-surface-container-low border border-surface-container-highest text-on-surface font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary focus:bg-surface-container-lowest transition-all placeholder:text-on-surface-variant/60"
                                    id="password"
                                    name="password"
                                    type="password"
                                    placeholder="Masukkan kata sandi Anda"
                                    required
                                />
                                <button aria-label="Tampilkan / Sembunyikan Kata Sandi"
                                        class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-on-surface-variant hover:text-on-surface transition-colors"
                                        onclick="togglePasswordVisibility('password', 'eye-icon')"
                                        type="button">
                                    <span class="material-symbols-outlined text-[20px]" id="eye-icon">visibility</span>
                                </button>
                            </div>
                        </div>

                        <div class="flex items-center justify-between pt-1">
                            <label class="flex items-center gap-2 cursor-pointer select-none">
                                <input class="w-4 h-4 rounded text-primary focus:ring-primary accent-primary"
                                       id="remember-me"
                                       name="remember"
                                       type="checkbox"/>
                                <span class="font-body-sm text-body-sm text-on-surface-variant">Ingat saya di perangkat ini</span>
                            </label>
                        </div>

                        <div class="pt-2">
                            <button class="w-full py-3.5 px-6 rounded-xl bg-primary hover:bg-primary-container text-on-primary font-headline-sm text-headline-sm transition-all shadow-md hover:shadow-lg flex items-center justify-center gap-2 cursor-pointer group"
                                    type="submit">
                                <span id="btn-text">Masuk ke RuangPadang</span>
                                <span class="material-symbols-outlined text-[20px] group-hover:translate-x-1 transition-transform">arrow_forward</span>
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Footer: Terhubung langsung ke route('register') dan route('mitra.register') -->
                <div class="pt-6 mt-6 border-t border-surface-container flex flex-col sm:flex-row items-center justify-between gap-4">
                    <div class="flex flex-col text-center sm:text-left">
                        <span class="font-body-sm text-body-sm text-on-surface-variant">Belum memiliki akun?</span>
                        <div class="flex flex-wrap items-center gap-2 justify-center sm:justify-start mt-0.5">
                            @if (Route::has('register'))
                                <a class="font-label-lg text-label-lg text-primary font-bold hover:underline" href="{{ route('register') }}">
                                    Daftar Warga / Wisatawan
                                </a>
                            @endif
                            @if (Route::has('register') && Route::has('mitra.register'))
                                <span class="text-on-surface-variant">•</span>
                            @endif
                            @if (Route::has('mitra.register'))
                                <a class="font-label-lg text-label-lg text-secondary font-bold hover:underline" href="{{ route('mitra.register') }}">
                                    Daftar Mitra Usaha
                                </a>
                            @endif
                        </div>
                    </div>

                    <a class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg bg-surface-container font-label-md text-label-md text-on-surface hover:bg-surface-container-high transition-colors"
                       href="{{ route('home') }}">
                        <span class="material-symbols-outlined text-[16px]">arrow_back</span>
                        <span>Beranda</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</main>

<script>
    function switchRole(role) {
        const tabs = {
            warga: document.getElementById('tab-warga'),
            mitra: document.getElementById('tab-mitra'),
            admin: document.getElementById('tab-admin'),
        };

        const labelIdentifier = document.getElementById('label-identifier');
        const inputEmail      = document.getElementById('email');
        const roleText        = document.getElementById('role-text');
        const roleIcon        = document.getElementById('role-icon');
        const roleTag         = document.getElementById('role-tag');
        const btnText         = document.getElementById('btn-text');

        const inactiveClass = "flex-1 flex items-center justify-center gap-2 py-2.5 px-3 rounded-lg font-label-lg text-label-lg transition-all text-on-surface-variant hover:text-on-surface hover:bg-surface-container";
        const activeClass   = "flex-1 flex items-center justify-center gap-2 py-2.5 px-3 rounded-lg font-label-lg text-label-lg transition-all bg-primary text-on-primary shadow-sm font-bold";

        Object.values(tabs).forEach(tab => {
            if (tab) tab.className = inactiveClass;
        });

        if (tabs[role]) {
            tabs[role].className = activeClass;
        }

        if (role === 'warga') {
            labelIdentifier.textContent = "Email Wisatawan / Warga";
            inputEmail.placeholder = "nama@email.com";
            roleText.textContent = "Masuk untuk memesan tiket event, e-retribusi destinasi, dan membuat laporan warga.";
            roleIcon.textContent = "explore";
            roleTag.textContent = "Publik";
            btnText.textContent = "Masuk ke RuangPadang";
        } else if (role === 'mitra') {
            labelIdentifier.textContent = "Email Akun Mitra Usaha";
            inputEmail.placeholder = "usaha@email.com";
            roleText.textContent = "Kelola pengajuan event budaya, katalog produk kuliner, dan operasional gerai mitra.";
            roleIcon.textContent = "storefront";
            roleTag.textContent = "Mitra";
            btnText.textContent = "Masuk ke Dashboard Mitra";
        } else if (role === 'admin') {
            labelIdentifier.textContent = "Email Admin / Pengelola";
            inputEmail.placeholder = "admin@ruangpadang.id";
            roleText.textContent = "Akses panel moderasi event mitra, verifikasi mitra, dan tindak lanjut laporan.";
            roleIcon.textContent = "admin_panel_settings";
            roleTag.textContent = "Admin";
            btnText.textContent = "Masuk ke Panel Admin";
        }
    }

    function togglePasswordVisibility(inputId, iconId) {
        const input = document.getElementById(inputId);
        const icon  = document.getElementById(iconId);
        if (input.type === 'password') {
            input.type = 'text';
            icon.textContent = 'visibility_off';
        } else {
            input.type = 'password';
            icon.textContent = 'visibility';
        }
    }
</script>
@endsection
