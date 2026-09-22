@extends('layouts.app')

@section('title', 'Kontak')

@section('content')

{{-- PASTE ISI UTAMA DARI code.html DI SINI --}}
<main class="w-full pt-20 bg-surface flex-1"><div class="flex flex-col w-full">
<!-- Content Canvas Container -->
<div class="w-full max-w-[1280px] mx-auto px-gutter py-space-lg flex flex-col gap-space-lg">
<!-- Nav Breadcrumb & Metadata Tracker -->
<section class="flex flex-col md:flex-row md:items-center justify-between gap-space-sm pb-space-sm">
<nav aria-label="Jalur Navigasi Tiket" class="flex flex-wrap items-center gap-space-xs font-label-md text-label-md text-on-surface-variant">
<a class="hover:text-primary transition-colors" href="#">Beranda</a>
<span class="material-symbols-outlined text-[16px] text-outline">chevron_right</span>
<a class="hover:text-primary transition-colors" href="#">Event &amp; Budaya</a>
<span class="material-symbols-outlined text-[16px] text-outline">chevron_right</span>
<a class="hover:text-primary transition-colors" href="#">Festival Siti Nurbaya 2025</a>
<span class="material-symbols-outlined text-[16px] text-outline">chevron_right</span>
<span class="text-primary font-bold">E-Tiket Resmi #RP-SNF-2025-984217</span>
</nav>
<div class="flex items-center gap-space-sm self-start md:self-auto">
<span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-surface-container-high text-on-surface-variant font-label-caps text-label-caps uppercase tracking-wider">
<span class="w-2 h-2 rounded-full bg-emerald-600 animate-pulse"></span>
          Gate Server Aktif
        </span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Sinkronisasi Realtime 112 Padang</span>
</div>
</section>
<!-- Success Feedback Ribbon & Quick Action Bar -->
<header class="bg-surface-container-lowest rounded-xl p-space-md md:p-space-lg shadow-sm flex flex-col lg:flex-row lg:items-center justify-between gap-space-md">
<div class="flex items-start sm:items-center gap-space-md">
<div class="w-12 h-12 rounded-xl bg-primary/10 flex items-center justify-center text-primary flex-shrink-0">
<span class="material-symbols-outlined text-[30px]" style="font-variation-settings: 'FILL' 1;">verified</span>
</div>
<div class="flex flex-col">
<div class="flex flex-wrap items-center gap-space-xs">
<span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-secondary-container text-on-secondary-container font-label-caps text-label-caps uppercase tracking-wider">
              Pembayaran Terverifikasi (QRIS Bank Nagari)
            </span>
<span class="font-label-caps text-label-caps text-on-surface-variant">LUNAS • REF: NAGARI-PAY-98211</span>
</div>
<h1 class="font-headline-md text-headline-md text-primary mt-1">E-Tiket Paspor Festival Telah Terbit</h1>
<p class="font-body-sm text-body-sm text-on-surface-variant">Silakan simpan atau unduh paspor digital ini untuk akses langsung Gate 2 Jembatan Siti Nurbaya.</p>
</div>
</div>
<!-- Action Utility Buttons -->
<div class="flex flex-wrap items-center gap-space-xs sm:gap-space-sm">
<button class="inline-flex items-center gap-space-xs px-3.5 py-2.5 rounded-lg bg-primary text-on-primary hover:bg-primary-container font-label-md text-label-md transition-all shadow-sm" id="btnPrintTicket" onclick="window.print()" type="button">
<span class="material-symbols-outlined text-[18px]">download</span>
<span>Unduh PDF</span>
</button>
<button class="inline-flex items-center gap-space-xs px-3.5 py-2.5 rounded-lg bg-surface-container text-on-surface hover:bg-surface-container-high font-label-md text-label-md transition-all" id="btnShareWa" type="button">
<span class="material-symbols-outlined text-[18px] text-emerald-700">chat</span>
<span>Kirim WhatsApp</span>
</button>
<button class="inline-flex items-center gap-space-xs px-3 py-2.5 rounded-lg bg-tertiary text-on-tertiary hover:bg-tertiary-container font-label-md text-label-md transition-all" id="btnWallet" type="button">
<span class="material-symbols-outlined text-[18px]">account_balance_wallet</span>
<span>Simpan ke Wallet</span>
</button>
</div>
</header>
<!-- Main Boarding Pass / Cultural Ticket Section -->
<section aria-label="Kartu Paspor Digital Festival" class="w-full relative">
<div class="w-full bg-surface-container-lowest rounded-xl shadow-md overflow-hidden grid grid-cols-1 lg:grid-cols-12">
<!-- Column Left: Cultural Boarding Pass Info (8 Cols) -->
<div class="lg:col-span-8 p-space-md md:p-space-xl flex flex-col justify-between bg-surface-container-lowest relative">
<!-- Top Tag & Brand Identity -->
<div class="flex flex-col gap-space-md">
<div class="flex flex-wrap items-center justify-between gap-space-sm pb-space-md bg-gradient-to-r from-primary/5 via-transparent to-secondary/10 p-space-sm rounded-lg">
<div class="flex items-center gap-space-sm">
<!-- Stylized Gonjong Badge -->
<div class="w-9 h-9 rounded-lg bg-primary text-secondary-container flex items-center justify-center font-bold">
<svg class="w-6 h-6 fill-current" viewbox="0 0 24 24">
<path d="M12 2L4 10V21H9V14H15V21H20V10L12 2ZM12 5.5L16 9.5H8L12 5.5Z"></path>
</svg>
</div>
<div>
<p class="font-headline-sm text-headline-sm text-primary leading-none">RuangPadang</p>
<p class="font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider">Disparbud Kota Padang</p>
</div>
</div>
<div class="flex items-center gap-space-xs">
<span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-secondary-fixed text-on-secondary-fixed font-label-caps text-label-caps uppercase">
<span class="material-symbols-outlined text-[14px]">star</span>
                  KEN 2025 • Kharisma Event Nusantara
                </span>
<span class="px-2.5 py-1 rounded-full bg-primary/10 text-primary font-label-caps text-label-caps uppercase font-bold">
                  VIP GRAND
                </span>
</div>
</div>
<!-- Title & Booking Meta -->
<div>
<span class="font-label-caps text-label-caps text-secondary uppercase tracking-widest">Pentas Teater Musikal &amp; Pawai Kolosal Bundo Kanduang</span>
<h2 class="font-headline-xl text-headline-xl text-on-surface tracking-tight mt-0.5">Festival Siti Nurbaya 2025</h2>
<div class="flex flex-wrap items-center gap-x-space-md gap-y-1 mt-space-xs font-body-sm text-body-sm text-on-surface-variant">
<span>Kode Booking: <strong class="text-on-surface font-semibold font-mono">RP-SNF-2025-984217</strong></span>
<span class="inline-block w-1.5 h-1.5 rounded-full bg-outline-variant"></span>
<span>Kategori: <strong class="text-primary font-semibold">VIP Grand Cultural Pass</strong></span>
<span class="inline-block w-1.5 h-1.5 rounded-full bg-outline-variant"></span>
<span>Tribun: <strong class="text-on-surface font-semibold">Zona A (Sisi Batang Arau)</strong></span>
</div>
</div>
</div>
<!-- Structured Grid Visitor & Schedule Data -->
<div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-space-md my-space-lg p-space-md rounded-xl bg-surface-container-low">
<div class="flex flex-col">
<span class="font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider">Nama Pemegang</span>
<span class="font-title-md text-title-md text-on-surface mt-1 truncate">Rahmad Kurniawan</span>
<span class="font-body-sm text-body-sm text-on-surface-variant font-mono">NIK: 137104******12</span>
</div>
<div class="flex flex-col">
<span class="font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider">Kapasitas Akses</span>
<span class="font-title-md text-title-md text-on-surface mt-1">2 Tiket Resmi</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">1 Dewasa VIP + 1 Rekan</span>
</div>
<div class="flex flex-col">
<span class="font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider">Waktu &amp; Tanggal</span>
<span class="font-title-md text-title-md text-primary mt-1">Sabtu, 19 Juli 2025</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">19:30 WIB (Open: 18:00)</span>
</div>
<div class="flex flex-col">
<span class="font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider">Pintu Masuk (Gate)</span>
<span class="font-title-md text-title-md text-secondary mt-1">Gate 2 Jembatan</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Sisi Selatan Muaro</span>
</div>
</div>
<!-- VIP Perks Inclusions Banner -->
<div class="flex flex-col gap-space-xs pt-space-xs">
<span class="font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider">Fasilitas Termasuk Tiket VIP (Exclusive Privileges):</span>
<div class="grid grid-cols-2 sm:grid-cols-4 gap-space-xs">
<div class="p-2.5 rounded-lg bg-surface-container flex items-center gap-space-xs">
<span class="material-symbols-outlined text-primary text-[18px]">chair</span>
<span class="font-body-sm text-body-sm text-on-surface truncate">Tribun Beratap Khusus</span>
</div>
<div class="p-2.5 rounded-lg bg-surface-container flex items-center gap-space-xs">
<span class="material-symbols-outlined text-secondary text-[18px]">shopping_bag</span>
<span class="font-body-sm text-body-sm text-on-surface truncate">Totebag Tenun Silungkang</span>
</div>
<div class="p-2.5 rounded-lg bg-surface-container flex items-center gap-space-xs">
<span class="material-symbols-outlined text-primary text-[18px]">local_cafe</span>
<span class="font-body-sm text-body-sm text-on-surface truncate">Welcome Drink Es Tebak</span>
</div>
<div class="p-2.5 rounded-lg bg-surface-container flex items-center gap-space-xs">
<span class="material-symbols-outlined text-secondary text-[18px]">percent</span>
<span class="font-body-sm text-body-sm text-on-surface truncate">Diskon 20% RM Selamat</span>
</div>
</div>
</div>
</div>
<!-- Column Right: Ticket Stub / Scanner Gate Zone (4 Cols) -->
<div class="lg:col-span-4 bg-surface-container p-space-md md:p-space-xl flex flex-col items-center justify-between text-center relative">
<!-- Dynamic Scanner Top Header -->
<div class="w-full flex items-center justify-between pb-space-sm">
<span class="font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider">Gate Check-in Stub</span>
<span class="inline-flex items-center gap-1 text-emerald-800 bg-emerald-100 font-label-caps text-label-caps px-2 py-0.5 rounded-full font-bold">
              SIAP SCAN
            </span>
</div>
<!-- Dynamic QR Code Container with Minang Watermark Center -->
<div class="my-space-md p-4 bg-surface-container-lowest rounded-2xl shadow-sm flex flex-col items-center justify-center relative w-full max-w-[240px]">
<!-- Responsive High-contrast Scalable Inline QR Code Graphic -->
<svg class="w-48 h-48 text-on-surface" fill="currentColor" viewbox="0 0 160 160">
<!-- Corner Finder 1 -->
<rect fill="currentColor" height="40" rx="6" width="40" x="10" y="10"></rect>
<rect fill="#ffffff" height="28" rx="3" width="28" x="16" y="16"></rect>
<rect fill="currentColor" height="16" rx="2" width="16" x="22" y="22"></rect>
<!-- Corner Finder 2 -->
<rect fill="currentColor" height="40" rx="6" width="40" x="110" y="10"></rect>
<rect fill="#ffffff" height="28" rx="3" width="28" x="116" y="16"></rect>
<rect fill="currentColor" height="16" rx="2" width="16" x="122" y="22"></rect>
<!-- Corner Finder 3 -->
<rect fill="currentColor" height="40" rx="6" width="40" x="10" y="110"></rect>
<rect fill="#ffffff" height="28" rx="3" width="28" x="16" y="116"></rect>
<rect fill="currentColor" height="16" rx="2" width="16" x="22" y="122"></rect>
<!-- Synthetic QR Grid Pixels -->
<rect height="8" width="8" x="58" y="14"></rect>
<rect height="8" width="16" x="74" y="14"></rect>
<rect height="10" width="12" x="58" y="28"></rect>
<rect height="8" width="8" x="78" y="30"></rect>
<rect height="20" width="8" x="94" y="18"></rect>
<rect height="8" width="18" x="14" y="58"></rect>
<rect height="16" width="8" x="38" y="58"></rect>
<rect height="8" width="12" x="54" y="50"></rect>
<rect height="14" width="20" x="70" y="50"></rect>
<rect height="16" width="14" x="98" y="50"></rect>
<rect height="8" width="14" x="118" y="58"></rect>
<rect height="18" width="12" x="138" y="58"></rect>
<rect height="18" width="12" x="14" y="80"></rect>
<rect height="8" width="14" x="34" y="84"></rect>
<rect height="8" width="24" x="54" y="94"></rect>
<rect height="18" width="8" x="86" y="94"></rect>
<rect height="10" width="18" x="100" y="74"></rect>
<rect height="18" width="14" x="124" y="74"></rect>
<rect height="14" width="14" x="58" y="116"></rect>
<rect height="8" width="12" x="78" y="120"></rect>
<rect height="8" width="18" x="96" y="116"></rect>
<rect height="24" width="14" x="120" y="116"></rect>
<rect height="14" width="24" x="62" y="136"></rect>
<rect height="18" width="12" x="92" y="132"></rect>
<!-- Center Floating Gonjong Emblem Mask -->
<circle cx="80" cy="80" fill="#ffffff" r="17"></circle>
<circle cx="80" cy="80" fill="#6b0212" r="14"></circle>
<polygon fill="#ffc641" points="80,71 85,82 82,82 82,86 78,86 78,82 75,82"></polygon>
</svg>
<!-- Dynamic Refresh Live Counter Indicator -->
<div class="mt-2 flex items-center gap-1 font-mono font-bold text-label-caps text-on-surface">
<span class="px-2 py-0.5 rounded bg-surface-container font-mono text-primary" id="qrTimerBadge">00:48</span>
<span class="font-body-sm text-body-sm text-on-surface-variant font-sans">detik update token</span>
</div>
</div>
<!-- Stub Ticket Code & Status -->
<div class="w-full flex flex-col items-center">
<p class="font-label-caps text-label-caps text-on-surface-variant uppercase tracking-widest">Serial Tiket Masuk</p>
<p class="font-headline-sm text-headline-sm text-primary font-mono tracking-wider">SNF-25-VIP-882941</p>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-1">Tunjukkan barcode ini langsung di Gate Scanner</p>
<!-- Horizontal Barcode Simulation Graphic -->
<div class="w-full max-w-[220px] h-10 mt-2 bg-on-surface/90 rounded flex items-center justify-between px-2 overflow-hidden">
<div class="h-full w-1 bg-surface"></div>
<div class="h-full w-2 bg-surface"></div>
<div class="h-full w-0.5 bg-surface"></div>
<div class="h-full w-1.5 bg-surface"></div>
<div class="h-full w-3 bg-surface"></div>
<div class="h-full w-0.5 bg-surface"></div>
<div class="h-full w-2 bg-surface"></div>
<div class="h-full w-1 bg-surface"></div>
<div class="h-full w-1 bg-surface"></div>
<div class="h-full w-3 bg-surface"></div>
<div class="h-full w-0.5 bg-surface"></div>
<div class="h-full w-2 bg-surface"></div>
<div class="h-full w-1.5 bg-surface"></div>
<div class="h-full w-0.5 bg-surface"></div>
<div class="h-full w-2.5 bg-surface"></div>
</div>
</div>
<!-- Bottom Notice -->
<div class="pt-space-sm text-center">
<span class="inline-flex items-center gap-1 font-label-caps text-label-caps text-secondary font-semibold">
<span class="material-symbols-outlined text-[14px]">security</span>
              Sistem Enkripsi Validasi Pemkot Padang
            </span>
</div>
</div>
</div>
</section>
<!-- Mid Section: Payment Summary & Gate Access Blueprint (2-Column Desktop Grid) -->
<div class="grid grid-cols-1 lg:grid-cols-12 gap-space-lg items-start">
<!-- Left Column: Formal Payment Receipt & Tax Proof (5 cols) -->
<section aria-label="Rincian Pembayaran Resmi" class="lg:col-span-5 bg-surface-container-lowest rounded-xl p-space-md md:p-space-lg shadow-sm flex flex-col gap-space-md">
<div class="flex items-center justify-between pb-space-sm">
<div class="flex items-center gap-space-xs">
<div class="w-8 h-8 rounded-lg bg-surface-container flex items-center justify-center text-primary">
<span class="material-symbols-outlined text-[20px]">receipt_long</span>
</div>
<div>
<h3 class="font-title-md text-title-md text-on-surface">Rincian Pembayaran</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">Transaksi No: TRX-20250214-9901</p>
</div>
</div>
<span class="px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-800 font-label-caps text-label-caps font-bold">
            LUNAS
          </span>
</div>
<!-- Receipt Table -->
<div class="flex flex-col gap-space-sm text-body-sm font-body-sm">
<div class="flex items-center justify-between py-1">
<span class="text-on-surface-variant">2x VIP Grand Cultural Pass (@ Rp 25.000)</span>
<span class="text-on-surface font-semibold font-mono">Rp 50.000</span>
</div>
<div class="flex items-center justify-between py-1">
<span class="text-on-surface-variant">Biaya Pemeliharaan Sistem Smart City</span>
<span class="text-on-surface font-mono">Rp 1.000</span>
</div>
<div class="flex items-center justify-between py-1 text-emerald-700">
<span class="flex items-center gap-1">
<span class="material-symbols-outlined text-[16px]">redeem</span>
              Subsidi Pariwisata Pemkot Padang (Bebas Pajak)
            </span>
<span class="font-mono font-semibold">-Rp 1.000</span>
</div>
<div class="my-space-xs p-space-md rounded-lg bg-surface-container-low flex items-center justify-between">
<div class="flex flex-col">
<span class="font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider">Total Pembayaran</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Kanal: QRIS Nagari Mobile</span>
</div>
<span class="font-headline-md text-headline-md text-primary font-mono">Rp 50.000</span>
</div>
</div>
<!-- Government Seal Badge Graphic -->
<div class="p-space-sm rounded-lg bg-surface-container flex items-center gap-space-md">
<div class="w-12 h-12 rounded-full bg-primary/10 flex items-center justify-center text-primary flex-shrink-0">
<span class="material-symbols-outlined text-[26px]">apartment</span>
</div>
<div class="flex flex-col">
<p class="font-label-caps text-label-caps text-primary uppercase font-bold tracking-wider">Stempel Digital Resmi</p>
<p class="font-body-sm text-body-sm text-on-surface-variant leading-tight">Diterbitkan oleh Dinas Pariwisata Kota Padang bersama Badan Pendapatan Daerah. Bebas Retribusi Tambahan.</p>
</div>
</div>
<div class="flex items-center justify-between font-body-sm text-body-sm text-on-surface-variant pt-space-xs">
<span>Waktu Bayar: 14 Feb 2025, 14:20 WIB</span>
<a class="text-primary font-semibold hover:underline flex items-center gap-0.5" href="#">
            Unduh Kuitansi <span class="material-symbols-outlined text-[16px]">chevron_right</span>
</a>
</div>
</section>
<!-- Right Column: Arrival Guide, Gate Map & Transit Instructions (7 cols) -->
<section aria-label="Panduan Kedatangan dan Lokasi" class="lg:col-span-7 bg-surface-container-lowest rounded-xl p-space-md md:p-space-lg shadow-sm flex flex-col gap-space-md">
<div class="flex items-center justify-between pb-space-sm">
<div class="flex items-center gap-space-xs">
<div class="w-8 h-8 rounded-lg bg-surface-container flex items-center justify-center text-secondary">
<span class="material-symbols-outlined text-[20px]">explore</span>
</div>
<div>
<h3 class="font-title-md text-title-md text-on-surface">Panduan Akses &amp; Kedatangan Gate</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">Jembatan Siti Nurbaya &amp; Kawasan Batang Arau, Padang Selatan</p>
</div>
</div>
<span class="font-label-caps text-label-caps text-on-surface-variant uppercase">Zona Cagar Budaya</span>
</div>
<!-- 3 Step Quick Entry Guide -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-space-sm">
<div class="p-space-sm rounded-lg bg-surface-container-low flex flex-col gap-1">
<div class="w-6 h-6 rounded-full bg-primary text-on-primary font-bold font-mono text-label-caps flex items-center justify-center">1</div>
<span class="font-title-md text-title-md text-on-surface mt-1">Tunjukkan QR</span>
<p class="font-body-sm text-body-sm text-on-surface-variant">Buka halaman tiket ini atau simpan versi PDF cetak ke petugas scan di Gate 2.</p>
</div>
<div class="p-space-sm rounded-lg bg-surface-container-low flex flex-col gap-1">
<div class="w-6 h-6 rounded-full bg-primary text-on-primary font-bold font-mono text-label-caps flex items-center justify-center">2</div>
<span class="font-title-md text-title-md text-on-surface mt-1">Verifikasi NIK</span>
<p class="font-body-sm text-body-sm text-on-surface-variant">Sediakan KTP/Identitas asli untuk pencocokan acak identitas pemesan utama.</p>
</div>
<div class="p-space-sm rounded-lg bg-surface-container-low flex flex-col gap-1">
<div class="w-6 h-6 rounded-full bg-secondary-container text-on-secondary-container font-bold font-mono text-label-caps flex items-center justify-center">3</div>
<span class="font-title-md text-title-md text-on-surface mt-1">Pasang Wristband</span>
<p class="font-body-sm text-body-sm text-on-surface-variant">Dapatkan gelang kain ber-RFID untuk akses keluar-masuk tribun VIP beratap.</p>
</div>
</div>
<!-- Map & Parking Hub Integration -->
<div class="grid grid-cols-1 md:grid-cols-12 gap-space-md mt-space-xs">
<!-- Static Visual Map Component -->
<div class="md:col-span-7 flex flex-col">
<div class="w-full h-56 rounded-xl bg-surface-container relative overflow-hidden flex flex-col justify-end p-space-sm" data-alt="Aerial architectural map of Batang Arau river and Siti Nurbaya Bridge in Padang at golden hour, marked with cultural event gate access points, pedestrian walkways, and riverside heritage shophouses under warm ambient evening illumination in cinematic realism." data-location="Jembatan Siti Nurbaya, Kota Padang" style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuAnb4Nfcw2xbcv2Xmn86IMQmlHxtljoEHPlxxvVM_zwxvDuPkBtU7a53j8w88ZvKlcqbOhF-BxI2A3A3lBjzHiuWsh_InXB3ojbHDAv5XhgQEnm9WmP-Mrh3ZIUPmpfahZ2vkhZI8LcmCOCoACdIlEFlqcQ_3s1JLaczBtEBVGm-ZyETACmFnB_En5B7lgO2MHviM88Lzm7WRUUP_SNZZeB8yt6O_azIGOklcO5KsRhg1hIsHxABjhBgw')">
<div class="p-space-sm rounded-lg bg-surface-container-lowest/95 backdrop-blur-md shadow-sm flex items-center justify-between">
<div>
<p class="font-label-caps text-label-caps text-primary uppercase font-bold">Pintu Masuk Terverifikasi</p>
<p class="font-title-md text-title-md text-on-surface">Gate 2 • Jembatan Sisi Selatan</p>
</div>
<a class="px-2.5 py-1.5 rounded-lg bg-primary text-on-primary font-label-md text-label-md flex items-center gap-1 hover:bg-primary-container" href="https://maps.google.com" rel="noopener noreferrer" target="_blank">
<span>Buka GPS</span>
<span class="material-symbols-outlined text-[16px]">open_in_new</span>
</a>
</div>
</div>
</div>
<!-- Transit & Parking Information List -->
<div class="md:col-span-5 flex flex-col justify-between gap-space-sm">
<div class="p-space-sm rounded-lg bg-surface-container">
<div class="flex items-center gap-space-xs text-primary mb-1">
<span class="material-symbols-outlined text-[18px]">directions_bus</span>
<span class="font-label-caps text-label-caps uppercase font-bold">Trans Padang Koridor 1</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant">Turun di <strong>Halte Jembatan Siti Nurbaya</strong>. Jalan kaki 150m menyusuri jalur pedestrian Batang Arau.</p>
</div>
<div class="p-space-sm rounded-lg bg-surface-container">
<div class="flex items-center gap-space-xs text-secondary mb-1">
<span class="material-symbols-outlined text-[18px]">local_parking</span>
<span class="font-label-caps text-label-caps uppercase font-bold">Kantong Parkir Dishub</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant leading-tight">
<strong>Parkir A:</strong> Taman Muaro (120 mobil, 300 motor)<br/>
<strong>Parkir B:</strong> Balai Gadang Batang Arau
              </p>
</div>
<div class="p-space-sm rounded-lg bg-surface-container flex items-center gap-space-xs">
<span class="material-symbols-outlined text-[18px] text-error">emergency</span>
<p class="font-body-sm text-body-sm text-on-surface-variant">Pos Medis Siaga &amp; Satpol PP bersiaga di bawah pangkal jembatan.</p>
</div>
</div>
</div>
</section>
</div>
<!-- Interactive Event Gallery & Culinary Teaser Bento -->
<section aria-label="Eksplorasi Sekitar Event" class="bg-surface-container-lowest rounded-xl p-space-md md:p-space-lg shadow-sm flex flex-col gap-space-md">
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-space-sm">
<div>
<span class="font-label-caps text-label-caps text-secondary uppercase tracking-wider font-bold">Meriahkan Perjalanan Anda</span>
<h3 class="font-headline-md text-headline-md text-on-surface">Kuliner &amp; Tradisi Sekitar Batang Arau</h3>
</div>
<a class="inline-flex items-center gap-space-xs font-label-md text-label-md text-primary font-semibold hover:underline" href="#">
<span>Lihat Rundown 3 Hari Lengkap</span>
<span class="material-symbols-outlined text-[18px]">arrow_forward</span>
</a>
</div>
<div class="grid grid-cols-1 md:grid-cols-3 gap-space-md">
<!-- Card 1 -->
<article class="group rounded-xl overflow-hidden bg-surface-container-low flex flex-col">
<div class="w-full h-44 overflow-hidden relative">
<img alt="Pentas Teater Siti Nurbaya" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" data-alt="Traditional Minangkabau theatrical performance on illuminated stage at Batang Arau waterfront Padang with colorful silken costumes, dynamic dancers holding traditional props, and dramatic stage lighting under the night sky." src="https://lh3.googleusercontent.com/aida-public/AB6AXuDYZCeXrptPjf9qmhHe3wMNmH3LKQ2m6GSIuvQ3HDcrk-RLe76LafLA13MJKIUNjkMoSZ-Qy9MdHwqzjA-xt-JS0klgB7zRyvNVyiffLJmUrMkIx_Xw-RGZTauoxt6iGpIWlHrt_1_qFhH6_2eA2Yyc9LnA562YAmS3z-Olcgw43KrlJiOIO18Ku-9tEynSJpHcxSgQdN8ZP8qtAi2vuO5lIs2jmruIkEhMLnvBT9-i1Opzxjo08Vbhgg"/>
<span class="absolute top-2 left-2 px-2.5 py-1 rounded-full bg-primary/90 text-on-primary font-label-caps text-label-caps uppercase">Panggung Budaya</span>
</div>
<div class="p-space-md flex flex-col justify-between flex-1">
<div>
<h4 class="font-title-md text-title-md text-on-surface">Pentas Kolosal Kasih Tak Sampai</h4>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-1">Dibawakan oleh 150 seniman ISI Padangpanjang di panggung terapung Sungai Batang Arau.</p>
</div>
<span class="font-label-caps text-label-caps text-primary mt-space-sm font-semibold">Mulai 20:00 WIB • Depan Tribun VIP A</span>
</div>
</article>
<!-- Card 2 -->
<article class="group rounded-xl overflow-hidden bg-surface-container-low flex flex-col">
<div class="w-full h-44 overflow-hidden relative">
<img alt="Bazar Kuliner Minang" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" data-alt="Vibrant night market food stalls on Padang riverside serving authentic Minang delicacies, authentic Es Tebak shaved ice desserts, freshly grilled Satay Padang skewers with aromatic yellow turmeric gravy and steam rising." src="https://lh3.googleusercontent.com/aida-public/AB6AXuC1egrW8rwm6sMxGF91UgvIBF3DRnDttA43PiCOlcsSlXyK2aXDQwGz8tmjt7zzisTLf6b9ND01jge7zwGx8cCJCZt2OHRdP0gi8xbgGmXGgEkfa0wcMdKGAKCzHm0bwovcXxACq2NU6iVkRyrS8UY_4C-i_dVLQgV76wufFY9wK2C2hyueWJ6NCPdqeSsc8g31Cj9LodcHQodByl7N-zpA006SMkJ8XFk978EpK9RhWrjRBgcYdMTokw"/>
<span class="absolute top-2 left-2 px-2.5 py-1 rounded-full bg-secondary-container text-on-secondary-container font-label-caps text-label-caps uppercase">Bazar Kuliner</span>
</div>
<div class="p-space-md flex flex-col justify-between flex-1">
<div>
<h4 class="font-title-md text-title-md text-on-surface">Festival Es Tebak &amp; Sate Padang</h4>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-1">Tukarkan voucher diskon tiket Anda di 40 stan kuliner legendaris bersertifikat halal BPJH.</p>
</div>
<span class="font-label-caps text-label-caps text-secondary mt-space-sm font-semibold">Buka 16:00 - 23:00 WIB • Zona Selasar Selatan</span>
</div>
</article>
<!-- Card 3 -->
<article class="group rounded-xl overflow-hidden bg-surface-container-low flex flex-col">
<div class="w-full h-44 overflow-hidden relative">
<img alt="Wisata Kota Tua Padang" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" data-alt="Historic Old Town colonial buildings along the Batang Arau canal in Padang illuminated with warm architectural lanterns and festive banners, reflection on calm river water during cultural festival weekend." src="https://lh3.googleusercontent.com/aida-public/AB6AXuBYSYCcH7Dig8ri8VqQ82z1ZsrvbCc-poTG4tcvMrgf3dkUqPlOVrfuBZpJtSesW0L-4pjHP3V36PJLF2dPRVMov2b6j7sAExQC9SbQh0f_DHlblEX2maRyyXHMCSPlG9fZ-L4kkLYB51hf2WQHXrkn0ILQil9F5Q3kzI7pzbgOV5Nh1bBoPDVugqRnV_WlmZ-cC3vwEQHKLFO79fiPsSTTVi65e2iYf2DzOg3YmrYtM6O7jqk3pwdsXQ"/>
<span class="absolute top-2 left-2 px-2.5 py-1 rounded-full bg-tertiary text-on-tertiary font-label-caps text-label-caps uppercase">Heritage Walk</span>
</div>
<div class="p-space-md flex flex-col justify-between flex-1">
<div>
<h4 class="font-title-md text-title-md text-on-surface">Jelajah Kota Tua &amp; Klenteng Padang</h4>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-1">Tur cagar budaya gratis bersama pemandu HPI Sumbar menyusuri bangunan kolonial abad ke-19.</p>
</div>
<span class="font-label-caps text-label-caps text-on-surface-variant mt-space-sm font-semibold">Setiap 30 Menit • Kumpul di Titik Nol Muaro</span>
</div>
</article>
</div>
</section>
<!-- Bottom Helpdesk & Important Regulations Collapsible/Cards -->
<section aria-label="Bantuan &amp; Aturan Tiket" class="grid grid-cols-1 md:grid-cols-12 gap-space-md">
<!-- Regulations Card -->
<div class="md:col-span-7 bg-surface-container-lowest rounded-xl p-space-md shadow-sm flex flex-col gap-space-sm">
<h4 class="font-title-md text-title-md text-on-surface flex items-center gap-space-xs">
<span class="material-symbols-outlined text-[20px] text-primary">info</span>
          Ketentuan Masuk &amp; Keamanan Festival
        </h4>
<ul class="flex flex-col gap-1.5 font-body-sm text-body-sm text-on-surface-variant">
<li class="flex items-start gap-space-xs">
<span class="material-symbols-outlined text-[16px] text-emerald-700 mt-1">check_circle</span>
<span>E-tiket sah untuk 2 orang pemegang akses sesuai nomor kursi tribun yang telah dialokasikan.</span>
</li>
<li class="flex items-start gap-space-xs">
<span class="material-symbols-outlined text-[16px] text-emerald-700 mt-1">check_circle</span>
<span>Anak berusia di bawah 5 tahun tidak dipungut biaya dan dapat duduk mendampingi wali tiket.</span>
</li>
<li class="flex items-start gap-space-xs">
<span class="material-symbols-outlined text-[16px] text-error mt-1">cancel</span>
<span>Dilarang keras membawa benda tajam, kembang api tidak berizin, dan minuman beralkohol ke dalam venue.</span>
</li>
<li class="flex items-start gap-space-xs">
<span class="material-symbols-outlined text-[16px] text-emerald-700 mt-1">check_circle</span>
<span>Jalur ramah kursi roda dan difabel tersedia khusus melalui Ramp Akses Selatan Gate 2.</span>
</li>
</ul>
</div>
<!-- Helpdesk Card -->
<div class="md:col-span-5 bg-surface-container-lowest rounded-xl p-space-md shadow-sm flex flex-col justify-between gap-space-sm">
<div>
<span class="font-label-caps text-label-caps text-on-surface-variant uppercase">Pusat Layanan Wisatawan</span>
<h4 class="font-title-md text-title-md text-on-surface mt-0.5">Kendala Tiket / Bantuan Gate?</h4>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-1">Tim desk tiket Disparbud Kota Padang bersiaga melayani bantuan cetak ulang &amp; kendala scan QR.</p>
</div>
<div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-space-xs pt-space-xs">
<a class="flex-1 inline-flex items-center justify-center gap-space-xs px-3 py-2 rounded-lg bg-emerald-700 text-white hover:bg-emerald-800 font-label-md text-label-md transition-colors" href="https://wa.me/628116600112" rel="noopener noreferrer" target="_blank">
<span class="material-symbols-outlined text-[18px]">chat</span>
<span>WhatsApp Panitia</span>
</a>
<a class="inline-flex items-center justify-center gap-space-xs px-3 py-2 rounded-lg bg-error-container text-on-error-container hover:bg-error/20 font-label-md text-label-md transition-colors" href="tel:112">
<span class="material-symbols-outlined text-[18px]">call</span>
<span>Call Center 112</span>
</a>
</div>
</div>
</section>
</div>
<!-- Interactive Client-side Script for Live Pass Refresh Simulation -->
<script>
    (function() {
      // Dynamic Countdown Timer for Live QR Token Refresh
      let secondsLeft = 50;
      const timerElement = document.getElementById('qrTimerBadge');

      if (timerElement) {
        setInterval(() => {
          secondsLeft--;
          if (secondsLeft <= 0) {
            secondsLeft = 60;
            // Visual pulse effect on token sync
            timerElement.classList.add('bg-secondary-fixed');
            setTimeout(() => {
              timerElement.classList.remove('bg-secondary-fixed');
            }, 600);
          }
          const formatted = secondsLeft < 10 ? '0' + secondsLeft : secondsLeft;
          timerElement.textContent = '00:' + formatted;
        }, 1000);
      }

      // Quick share via WhatsApp click handling
      const btnShare = document.getElementById('btnShareWa');
      if (btnShare) {
        btnShare.addEventListener('click', function() {
          const shareText = encodeURIComponent("Halo! Ini E-Tiket VIP Festival Siti Nurbaya 2025 Kota Padang atas nama Rahmad Kurniawan (Kode: RP-SNF-2025-984217). Sampai jumpa di Gate 2 Jembatan Siti Nurbaya!");
          window.open('https://api.whatsapp.com/send?text=' + shareText, '_blank');
        });
      }

      // Wallet dummy action confirmation
      const btnWallet = document.getElementById('btnWallet');
      if (btnWallet) {
        btnWallet.addEventListener('click', function() {
          const originalText = btnWallet.innerHTML;
          btnWallet.innerHTML = '<span class="material-symbols-outlined text-[18px]">check</span><span>Tersimpan di Wallet!</span>';
          setTimeout(() => {
            btnWallet.innerHTML = originalText;
          }, 3000);
        });
      }
    })();
  </script>
</div></main>
@endsection
