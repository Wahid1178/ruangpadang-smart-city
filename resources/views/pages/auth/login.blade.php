@extends('layouts.app')

@section('title', 'Kontak')

@section('content')

{{-- PASTE ISI UTAMA DARI code.html DI SINI --}}
<main class="w-full pt-20 bg-surface min-h-screen"><div class="flex flex-col w-full">
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-margin py-6 lg:py-10 w-full">
<!-- Breadcrumb & Top Indicator -->
<div class="flex items-center justify-between gap-space-sm mb-6">
<div class="flex items-center gap-space-xs text-on-surface-variant font-label-md text-label-md">
<a class="hover:text-primary transition-colors flex items-center gap-1" data-path="beranda" href="#">
<span class="material-symbols-outlined text-[16px]">home</span>
<span>Beranda</span>
</a>
<span class="text-outline-variant">/</span>
<span class="text-primary font-bold">Portal SSO RuangPadang</span>
</div>
<div class="hidden sm:flex items-center gap-2 px-3 py-1 rounded-full bg-surface-container font-label-caps text-label-caps text-on-surface-variant">
<span class="w-2 h-2 rounded-full bg-emerald-600 animate-pulse"></span>
<span>Sistem SSO Terintegrasi v2.4</span>
</div>
</div>
<!-- Main Asymmetric Split Layout -->
<div class="grid grid-cols-1 lg:grid-cols-12 gap-space-lg items-stretch">
<!-- LEFT COLUMN: Minang Visual Identity & Value Propositions (5 cols) -->
<div class="lg:col-span-5 relative flex flex-col justify-between overflow-hidden rounded-2xl bg-primary-container p-6 sm:p-8 lg:p-10 text-on-primary shadow-xl">
<!-- Stylized Minang Motif Background Pattern Overlay (Geometric Pucuk Rebung / Itik Pulang Patang) -->
<div class="absolute inset-0 opacity-10 pointer-events-none" style="background-image: radial-gradient(circle at 2px 2px, #ffffff 1px, transparent 0); background-size: 24px 24px;"></div>
<svg class="absolute -right-16 -top-16 w-80 h-80 text-on-primary/10 pointer-events-none" fill="currentColor" viewbox="0 0 200 200">
<polygon points="100,10 120,60 180,70 135,110 150,170 100,140 50,170 65,110 20,70 80,60"></polygon>
<polygon opacity="0.6" points="100,35 115,75 160,82 125,112 136,158 100,135 64,158 75,112 40,82 85,75"></polygon>
</svg>
<div class="absolute -bottom-24 -left-20 w-72 h-72 rounded-full bg-secondary-container/20 blur-3xl pointer-events-none"></div>
<div class="relative z-10 flex flex-col">
<!-- Minang Accent Badge -->
<div class="inline-flex items-center gap-2 self-start px-3 py-1.5 rounded-full bg-on-primary/15 backdrop-blur-md mb-6 border border-on-primary/20">
<span class="material-symbols-outlined text-secondary-fixed text-[18px]">verified_user</span>
<span class="font-label-caps text-label-caps text-secondary-fixed uppercase tracking-wider">Padang Single Identity (PSI)</span>
</div>
<!-- Headline & Narrative -->
<h1 class="font-headline-xl text-headline-xl text-on-primary tracking-tight font-bold mb-3 leading-tight">
            Gerbang Digital Terintegrasi Kota Padang
          </h1>
<p class="font-body-md text-body-md text-on-primary/85 mb-8 leading-relaxed">
            Satu ketukan identitas untuk mengecap kekayaan kuliner legendaris Minangkabau, reservasi e-tiket festival budaya, hingga kanal tanggap aspirasi warga kota.
          </p>
<!-- 3 Value Pillars / Highlights -->
<div class="space-y-4 mb-8">
<!-- Item 1 -->
<div class="flex items-start gap-3.5 p-3.5 rounded-xl bg-on-primary/10 backdrop-blur-sm transition-all hover:bg-on-primary/15">
<div class="w-10 h-10 rounded-lg bg-secondary flex items-center justify-center text-on-secondary shrink-0 shadow-sm">
<span class="material-symbols-outlined text-[22px]">confirmation_number</span>
</div>
<div class="flex flex-col">
<h2 class="font-title-md text-title-md text-on-primary font-bold">E-Tiket &amp; Paspor Festival KEN</h2>
<p class="font-body-sm text-body-sm text-on-primary/80">Akses instan Kharisma Event Nusantara &amp; Festival Siti Nurbaya via QRIS Bank Nagari terintegrasi.</p>
</div>
</div>
<!-- Item 2 -->
<div class="flex items-start gap-3.5 p-3.5 rounded-xl bg-on-primary/10 backdrop-blur-sm transition-all hover:bg-on-primary/15">
<div class="w-10 h-10 rounded-lg bg-on-primary/20 flex items-center justify-center text-secondary-fixed shrink-0">
<span class="material-symbols-outlined text-[22px]">track_changes</span>
</div>
<div class="flex flex-col">
<h2 class="font-title-md text-title-md text-on-primary font-bold">SP4N-Lapor Cepat &amp; Transparan</h2>
<p class="font-body-sm text-body-sm text-on-primary/80">Pantau progres penanganan aduan infrastruktur dan lampu jalan secara langsung sampai tuntas.</p>
</div>
</div>
<!-- Item 3 -->
<div class="flex items-start gap-3.5 p-3.5 rounded-xl bg-on-primary/10 backdrop-blur-sm transition-all hover:bg-on-primary/15">
<div class="w-10 h-10 rounded-lg bg-on-primary/20 flex items-center justify-center text-secondary-fixed shrink-0">
<span class="material-symbols-outlined text-[22px]">storefront</span>
</div>
<div class="flex flex-col">
<h2 class="font-title-md text-title-md text-on-primary font-bold">Verifikasi Usaha &amp; Mitra Wisata</h2>
<p class="font-body-sm text-body-sm text-on-primary/80">Kurasi resmi Disparbud Padang, sertifikasi halal mandiri, serta promosi spot kuliner autentik.</p>
</div>
</div>
</div>
</div>
<!-- Embedded Social Proof / Cultural Quote Card -->
<div class="relative z-10 p-4 rounded-xl bg-black/25 backdrop-blur-md mt-auto">
<div class="flex items-center gap-3 mb-2">
<div class="flex text-secondary-fixed">
<span class="material-symbols-outlined text-[18px]" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="material-symbols-outlined text-[18px]" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="material-symbols-outlined text-[18px]" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="material-symbols-outlined text-[18px]" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="material-symbols-outlined text-[18px]" style="font-variation-settings: 'FILL' 1;">star</span>
</div>
<span class="font-label-caps text-label-caps text-on-primary/70 uppercase">Warga Kuranji • Ulasan Terverifikasi</span>
</div>
<p class="font-body-sm text-body-sm text-on-primary/90 italic mb-2">
            “Lapor lampu jalan di by-pass cepat direspons, dan kemarin langsung pakai akun yang sama untuk pesan e-tiket Muaro Padang Festival. Rancak bana!”
          </p>
<div class="flex items-center justify-between text-on-primary/70 font-label-md text-label-md">
<span>Rian Syahputra, S.Kom</span>
<span>ID PSI #88219</span>
</div>
</div>
</div>
<!-- RIGHT COLUMN: Interactive Form Container (7 cols) -->
<div class="lg:col-span-7 flex flex-col justify-between bg-surface-container-lowest rounded-2xl p-6 sm:p-8 lg:p-10 shadow-sm">
<div>
<!-- Header Area -->
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-6">
<div>
<span class="font-label-caps text-label-caps text-primary tracking-widest uppercase font-bold">Portal Masuk Terpadu</span>
<h2 class="font-headline-lg text-headline-lg text-on-surface font-bold">Selamat Datang Kembali</h2>
<p class="font-body-md text-body-md text-on-surface-variant">Gunakan akun RuangPadang untuk menjangkau semua ekosistem layanan kota.</p>
</div>
<div class="flex items-center gap-1.5 self-start px-3 py-1 rounded-lg bg-surface-container text-on-surface-variant font-label-caps text-label-caps">
<span class="material-symbols-outlined text-[16px] text-primary">lock</span>
<span>256-Bit SSL</span>
</div>
</div>
<!-- Account Type / Role Selection Tabs -->
<div class="p-1.5 bg-surface-container-low rounded-xl flex flex-col sm:flex-row gap-1 mb-8" id="role-tab-container">
<button class="flex-1 flex items-center justify-center gap-2 py-2.5 px-3 rounded-lg font-label-lg text-label-lg transition-all bg-primary text-on-primary shadow-sm font-bold" id="tab-warga" onclick="switchRole('warga')" type="button">
<span class="material-symbols-outlined text-[18px]">person</span>
<span>Warga &amp; Wisatawan</span>
</button>
<button class="flex-1 flex items-center justify-center gap-2 py-2.5 px-3 rounded-lg font-label-lg text-label-lg transition-all text-on-surface-variant hover:text-on-surface hover:bg-surface-container" id="tab-mitra" onclick="switchRole('mitra')" type="button">
<span class="material-symbols-outlined text-[18px]">storefront</span>
<span>Mitra Usaha / UMKM</span>
</button>
<button class="flex-1 flex items-center justify-center gap-2 py-2.5 px-3 rounded-lg font-label-lg text-label-lg transition-all text-on-surface-variant hover:text-on-surface hover:bg-surface-container" id="tab-asn" onclick="switchRole('asn')" type="button">
<span class="material-symbols-outlined text-[18px]">badge</span>
<span>Aparatur ASN Pemkot</span>
</button>
</div>
<!-- Dynamic Role Subheading Banner -->
<div class="mb-6 px-4 py-3 rounded-xl bg-surface-container-low flex items-center justify-between gap-3 text-on-surface" id="role-description-banner">
<div class="flex items-center gap-2.5">
<span class="material-symbols-outlined text-primary text-[20px]" id="role-icon">explore</span>
<span class="font-body-sm text-body-sm" id="role-text">Akses tiket atraksi, destinasi pusaka, rute Trans Padang, dan pelaporan publik 112.</span>
</div>
<span class="font-label-caps text-label-caps px-2 py-0.5 rounded bg-primary-fixed text-on-primary-fixed uppercase" id="role-tag">Publik</span>
</div>
<!-- Quick SSO Single-Click Buttons -->
<div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mb-6">
<button class="flex items-center justify-center gap-2.5 py-3 px-4 rounded-xl bg-surface-container-lowest shadow-sm hover:bg-surface-container-low transition-all font-label-lg text-label-lg text-on-surface group" type="button">
<svg class="w-5 h-5 shrink-0" viewbox="0 0 24 24">
<path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"></path>
<path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"></path>
<path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.06H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.94l2.85-2.22.81-.63z" fill="#FBBC05"></path>
<path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.06l3.66 2.84c.87-2.6 3.3-4.52 6.16-4.52z" fill="#EA4335"></path>
</svg>
<span>Lanjutkan via Google</span>
</button>
<button class="flex items-center justify-center gap-2.5 py-3 px-4 rounded-xl bg-surface-container-lowest shadow-sm hover:bg-surface-container-low transition-all font-label-lg text-label-lg text-on-surface group" type="button">
<span class="material-symbols-outlined text-primary text-[20px] group-hover:scale-110 transition-transform">fingerprint</span>
<span>Masuk via IKD / NIK</span>
</button>
</div>
<!-- Divider -->
<div class="relative flex items-center justify-center mb-6">
<div class="w-full h-px bg-surface-container-highest"></div>
<span class="absolute bg-surface-container-lowest px-4 font-label-md text-label-md text-on-surface-variant">atau kredensial manual</span>
</div>
{{-- Error Messages --}}
@if ($errors->any())
    <div class="mb-4 p-4 rounded-xl bg-error-container text-on-error-container">
        <ul class="list-disc list-inside font-body-sm text-body-sm">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

{{-- Main Input Form --}}
<form class="space-y-4" method="POST" action="{{ route('login') }}">
    @csrf

    {{-- Identifier / Email Input --}}
    <div class="space-y-1.5">
        <label class="block font-label-lg text-label-lg text-on-surface font-semibold" for="email" id="label-identifier">
            Email
        </label>
        <div class="relative">
            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-on-surface-variant">
                <span class="material-symbols-outlined text-[20px]">account_circle</span>
            </div>
            <input
                class="w-full pl-10 pr-4 py-3 rounded-xl bg-surface-container-lowest text-on-surface font-body-md text-body-md shadow-sm focus:outline-none focus:bg-surface transition-all placeholder:text-on-surface-variant/60"
                id="email"
                name="email"
                type="email"
                value="{{ old('email') }}"
                placeholder="contoh: sutan.muda@gmail.com"
                required
                autofocus
            />
        </div>
    </div>

    {{-- Password Input --}}
    <div class="space-y-1.5">
        <div class="flex items-center justify-between">
            <label class="block font-label-lg text-label-lg text-on-surface font-semibold" for="password">Kata Sandi Akun</label>
            <a class="font-label-md text-label-md text-primary hover:underline" href="{{ route('password.request') }}">
                Lupa Kata Sandi?
            </a>
        </div>
        <div class="relative">
            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-on-surface-variant">
                <span class="material-symbols-outlined text-[20px]">key</span>
            </div>
            <input
                class="w-full pl-10 pr-12 py-3 rounded-xl bg-surface-container-lowest text-on-surface font-body-md text-body-md shadow-sm focus:outline-none focus:bg-surface transition-all placeholder:text-on-surface-variant/60"
                id="password"
                name="password"
                type="password"
                placeholder="Masukkan 8+ karakter aman"
                required
            />
            <button aria-label="Tampilkan / Sembunyikan Kata Sandi"
                    class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-on-surface-variant hover:text-on-surface transition-colors"
                    onclick="togglePasswordVisibility()"
                    type="button">
                <span class="material-symbols-outlined text-[20px]" id="eye-icon">visibility</span>
            </button>
        </div>
    </div>

    {{-- Remember Me --}}
    <div class="flex items-center justify-between pt-1">
        <label class="flex items-center gap-2 cursor-pointer select-none">
            <input class="w-4 h-4 rounded text-primary focus:ring-primary accent-primary"
                   id="remember-me"
                   name="remember"
                   type="checkbox"/>
            <span class="font-body-sm text-body-sm text-on-surface-variant">Ingat saya di peramban ini</span>
        </label>
        <div class="flex items-center gap-1 text-on-surface-variant font-body-sm text-body-sm">
            <span class="material-symbols-outlined text-[16px] text-emerald-700">format_image_left</span>
            <span class="text-emerald-700 font-medium">SSO Aktif</span>
        </div>
    </div>

    {{-- Primary Login CTA Button --}}
    <div class="pt-2">
        <button class="w-full py-3.5 px-6 rounded-xl bg-primary hover:bg-primary-container text-on-primary font-headline-sm text-headline-sm transition-all shadow-md hover:shadow-lg flex items-center justify-center gap-2 cursor-pointer group"
                id="submit-btn"
                type="submit">
            <span id="btn-text">Masuk ke RuangPadang</span>
            <span class="material-symbols-outlined text-[20px] group-hover:translate-x-1 transition-transform">arrow_forward</span>
        </button>
    </div>
</form>
<!-- Municipal Compliance & Encryption Assurance -->
<div class="mt-6 p-3.5 rounded-xl bg-surface-container-low flex items-center gap-3">
<div class="w-8 h-8 rounded-full bg-secondary-fixed flex items-center justify-center shrink-0 text-on-secondary-fixed">
<span class="material-symbols-outlined text-[18px]">verified</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant">
              Dilindungi enkripsi standar <strong>Smart City Diskominfo Padang &amp; BSSN RI</strong>. Seluruh otentikasi dipantau melalui CSIRT Pemkot Padang.
            </p>
</div>
</div>
<!-- Footer / Registration & Emergency Hotline -->
<div class="pt-8 mt-8 flex flex-col sm:flex-row items-center justify-between gap-4">
<div class="flex flex-col text-center sm:text-left">
<span class="font-body-sm text-body-sm text-on-surface-variant">Belum memiliki akun resmi?</span>
<div class="flex items-center gap-2 justify-center sm:justify-start">
<a class="font-label-lg text-label-lg text-primary font-bold hover:underline" href="#">Daftar Warga Baru</a>
<span class="text-on-surface-variant">•</span>
<a class="font-label-lg text-label-lg text-secondary font-bold hover:underline" href="#">Gabung Mitra Kuliner</a>
</div>
</div>
<!-- Quick Help / Support Hotlines -->
<div class="flex items-center gap-2">
<a class="flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-surface-container font-label-md text-label-md text-on-surface hover:bg-surface-container-high transition-colors" href="#" title="Bantuan Darurat Padang Siaga">
<span class="material-symbols-outlined text-error text-[16px]">call</span>
<span>112 Padang</span>
</a>
<a class="flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-surface-container font-label-md text-label-md text-on-surface hover:bg-surface-container-high transition-colors" href="#" title="Helpdesk WA RuangPadang">
<span class="material-symbols-outlined text-emerald-700 text-[16px]">chat</span>
<span>Helpdesk WA</span>
</a>
</div>
</div>
</div>
</div>
<!-- Supplementary Public Ecosystem Grid (Visual Cards) -->
<div class="mt-12">
<div class="flex flex-col sm:flex-row items-start sm:items-center justify-between mb-6 gap-2">
<div>
<span class="font-label-caps text-label-caps text-primary tracking-widest uppercase font-bold">Terhubung dalam Satu Ekosistem</span>
<h3 class="font-headline-md text-headline-md text-on-surface font-bold">Layanan Digital yang Langsung Dapat Diakses</h3>
</div>
<span class="font-body-sm text-body-sm text-on-surface-variant">Terintegrasi otomatis begitu Anda berhasil masuk</span>
</div>
<div class="grid grid-cols-1 md:grid-cols-3 gap-space-md">
<!-- Service Card 1 -->
<div class="p-5 rounded-xl bg-surface-container-lowest shadow-sm flex items-start gap-4">
<div class="w-12 h-12 rounded-xl bg-primary-fixed flex items-center justify-center text-on-primary-fixed shrink-0">
<span class="material-symbols-outlined text-[24px]">restaurant_menu</span>
</div>
<div>
<span class="font-label-caps text-label-caps text-secondary font-bold uppercase">Kuliner &amp; Tradisi</span>
<h4 class="font-title-md text-title-md text-on-surface font-bold">E-Katalog Rendang Legendaris</h4>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-1">Daftar kurasi warung rendang asli Padang, sertifikasi higienis &amp; jalur reservasi antrean.</p>
</div>
</div>
<!-- Service Card 2 -->
<div class="p-5 rounded-xl bg-surface-container-lowest shadow-sm flex items-start gap-4">
<div class="w-12 h-12 rounded-xl bg-secondary-fixed flex items-center justify-center text-on-secondary-fixed shrink-0">
<span class="material-symbols-outlined text-[24px]">directions_bus</span>
</div>
<div>
<span class="font-label-caps text-label-caps text-primary font-bold uppercase">Mobilitas Kota</span>
<h4 class="font-title-md text-title-md text-on-surface font-bold">Trans Padang &amp; Pariwisata</h4>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-1">Lacak koridor bus real-time, rute Taplau Pantai Padang, hingga dermaga penyeberangan pulau.</p>
</div>
</div>
<!-- Service Card 3 -->
<div class="p-5 rounded-xl bg-surface-container-lowest shadow-sm flex items-start gap-4">
<div class="w-12 h-12 rounded-xl bg-surface-container-high flex items-center justify-center text-tertiary shrink-0">
<span class="material-symbols-outlined text-[24px]">report</span>
</div>
<div>
<span class="font-label-caps text-label-caps text-on-surface-variant font-bold uppercase">Aspirasi Terbuka</span>
<h4 class="font-title-md text-title-md text-on-surface font-bold">Padang Tanggap Bencana</h4>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-1">Akses peta jalur evakuasi tsunami Padang Bay View serta peringatan dini BMKG Maritim.</p>
</div>
</div>
</div>
</div>
</div>
</div>
<script>
  // Role switching micro-interaction
  function switchRole(role) {
    const tabWarga = document.getElementById('tab-warga');
    const tabMitra = document.getElementById('tab-mitra');
    const tabAsn = document.getElementById('tab-asn');
    const labelIdentifier = document.getElementById('label-identifier');
    const inputIdentifier = document.getElementById('identifier');
    const roleBanner = document.getElementById('role-description-banner');
    const roleText = document.getElementById('role-text');
    const roleIcon = document.getElementById('role-icon');
    const roleTag = document.getElementById('role-tag');
    const btnText = document.getElementById('btn-text');

    // Reset all tabs
    [tabWarga, tabMitra, tabAsn].forEach(tab => {
      tab.className = "flex-1 flex items-center justify-center gap-2 py-2.5 px-3 rounded-lg font-label-lg text-label-lg transition-all text-on-surface-variant hover:text-on-surface hover:bg-surface-container";
    });

    const activeClasses = "flex-1 flex items-center justify-center gap-2 py-2.5 px-3 rounded-lg font-label-lg text-label-lg transition-all bg-primary text-on-primary shadow-sm font-bold";

    if (role === 'warga') {
      tabWarga.className = activeClasses;
      labelIdentifier.textContent = "Email, No. WhatsApp, atau NIK";
      inputIdentifier.placeholder = "contoh: sutan.muda@gmail.com / 1371xxxxxxxx";
      roleText.textContent = "Akses tiket atraksi, destinasi pusaka, rute Trans Padang, dan pelaporan publik 112.";
      roleIcon.textContent = "explore";
      roleTag.textContent = "Publik";
      btnText.textContent = "Masuk ke RuangPadang";
    } else if (role === 'mitra') {
      tabMitra.className = activeClasses;
      labelIdentifier.textContent = "ID Mitra Usaha / NIB / Email Bisnis";
      inputIdentifier.placeholder = "contoh: rendang.maknyus@padangbiz.id / NIB 12890001";
      roleText.textContent = "Kelola etalase UMKM, pembaruan menu kuliner, sertifikasi halal, dan laporan transaksi.";
      roleIcon.textContent = "storefront";
      roleTag.textContent = "Mitra Niaga";
      btnText.textContent = "Masuk ke Portal Mitra Usaha";
    } else if (role === 'asn') {
      tabAsn.className = activeClasses;
      labelIdentifier.textContent = "NIP ASN / Akun SSO SIMPEG Padang";
      inputIdentifier.placeholder = "contoh: 198504122010011005";
      roleText.textContent = "Akses verifikasi data SKPD, penanganan SP4N Lapor Warga, dan administrasi perizinan.";
      roleIcon.textContent = "security";
      roleTag.textContent = "Internal Pemkot";
      btnText.textContent = "Otentikasi ASN Terpadu";
    }
  }

  // Password visibility toggle
  function togglePasswordVisibility() {
    const passwordInput = document.getElementById('password');
    const eyeIcon = document.getElementById('eye-icon');
    if (passwordInput.type === 'password') {
      passwordInput.type = 'text';
      eyeIcon.textContent = 'visibility_off';
    } else {
      passwordInput.type = 'password';
      eyeIcon.textContent = 'visibility';
    }
  }

  // Visual submission feedback
  function simulateLogin() {
    const btn = document.getElementById('submit-btn');
    const originalContent = btn.innerHTML;
    btn.innerHTML = '<span class="material-symbols-outlined animate-spin text-[20px]">sync</span><span>Mengotentikasi ke Server Pemkot...</span>';
    btn.disabled = true;

    setTimeout(() => {
      btn.innerHTML = '<span class="material-symbols-outlined text-[20px]">check_circle</span><span>Berhasil Masuk! Membuka Portal...</span>';
      setTimeout(() => {
        btn.innerHTML = originalContent;
        btn.disabled = false;
      }, 2000);
    }, 1200);
  }
</script></main>
@endsection
