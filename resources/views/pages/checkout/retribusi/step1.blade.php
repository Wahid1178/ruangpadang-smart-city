@extends('layouts.app')   {{-- atau layout yang sudah Anda pakai --}}

@section('title', 'Pilih Tiket - Checkout')

@section('content')

<main class="w-full pt-20 bg-surface min-h-screen"><div class="flex flex-col w-full">
<!-- Top Stepper Progress Navigation -->
<section class="w-full bg-surface-container-low py-space-md shadow-sm">
<div class="max-w-[1280px] mx-auto px-6 lg:px-margin">
<div class="grid grid-cols-2 md:grid-cols-4 gap-space-sm items-center">
<!-- Step 1: Active -->
<div class="flex items-center gap-space-sm p-space-sm rounded-lg bg-surface-container-lowest shadow-sm">
<div class="w-8 h-8 rounded-full bg-primary text-on-primary flex items-center justify-center font-headline-sm text-headline-sm font-bold shadow-sm">
            1
          </div>
<div class="flex flex-col min-w-0">
<span class="font-label-caps text-label-caps text-primary uppercase tracking-wider">Langkah 1 (Aktif)</span>
<span class="font-title-md text-title-md text-on-surface font-bold truncate">Pilih Tiket &amp; Kursi</span>
</div>
</div>
<!-- Step 2: Inactive -->
<div class="flex items-center gap-space-sm p-space-sm rounded-lg opacity-70">
<div class="w-8 h-8 rounded-full bg-surface-container-high text-on-surface-variant flex items-center justify-center font-title-md text-title-md font-bold">
            2
          </div>
<div class="flex flex-col min-w-0">
<span class="font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider">Langkah 2</span>
<span class="font-title-md text-title-md text-on-surface-variant truncate">Data &amp; NIK KTP</span>
</div>
</div>
<!-- Step 3: Inactive -->
<div class="flex items-center gap-space-sm p-space-sm rounded-lg opacity-70">
<div class="w-8 h-8 rounded-full bg-surface-container-high text-on-surface-variant flex items-center justify-center font-title-md text-title-md font-bold">
            3
          </div>
<div class="flex flex-col min-w-0">
<span class="font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider">Langkah 3</span>
<span class="font-title-md text-title-md text-on-surface-variant truncate">QRIS Bank Nagari</span>
</div>
</div>
<!-- Step 4: Inactive -->
<div class="flex items-center gap-space-sm p-space-sm rounded-lg opacity-70">
<div class="w-8 h-8 rounded-full bg-surface-container-high text-on-surface-variant flex items-center justify-center font-title-md text-title-md font-bold">
            4
          </div>
<div class="flex flex-col min-w-0">
<span class="font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider">Langkah 4</span>
<span class="font-title-md text-title-md text-on-surface-variant truncate">E-Tiket Diterbitkan</span>
</div>
</div>
</div>
</div>
</section>
<!-- Official Endorsement & Flash Notice Banner -->
<section class="max-w-[1280px] mx-auto w-full px-6 lg:px-margin mt-space-lg">
<div class="relative overflow-hidden rounded-xl bg-gradient-to-r from-primary via-primary-container to-tertiary p-space-md text-on-primary shadow-md">
<div class="relative z-10 flex flex-col md:flex-row items-start md:items-center justify-between gap-space-md">
<div class="flex items-start sm:items-center gap-space-md">
<div class="w-12 h-12 rounded-xl bg-on-primary/15 backdrop-blur-sm flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-secondary-fixed text-[28px]">verified</span>
</div>
<div class="flex flex-col">
<div class="flex flex-wrap items-center gap-space-xs">
<span class="bg-secondary-container text-on-secondary-container px-2 py-0.5 rounded font-label-caps text-label-caps font-bold uppercase tracking-wider">Kharisma Event Nusantara (KEN)</span>
<span class="text-on-primary/80 font-body-sm text-body-sm">Kemenparekraf RI &amp; Disparbud Padang</span>
</div>
<p class="font-title-md text-title-md text-on-primary mt-0.5 font-bold">
              Alokasi Tiket Resmi Bersubsidi Pemkot Padang 2025 • Kuota Daring Terbatas Terkoneksi Bapenda
            </p>
</div>
</div>
<div class="flex items-center gap-space-xs bg-surface-container-lowest/15 backdrop-blur-sm px-3 py-1.5 rounded-lg text-on-primary font-label-md text-label-md shrink-0">
<span class="w-2 h-2 rounded-full bg-secondary-fixed animate-ping"></span>
<span>Sisa 124 Kursi Total Online</span>
</div>
</div>
</div>
</section>
<!-- Main 2-Column Checkout Workstation -->
<section class="max-w-[1280px] mx-auto w-full px-6 lg:px-margin py-space-lg">
<div class="grid grid-cols-1 lg:grid-cols-12 gap-space-lg items-start">
<!-- Left Column: Categories & Interactive Seating (8 Cols) -->
<div class="lg:col-span-8 flex flex-col gap-space-xl">
<!-- Section Header -->
<div class="flex flex-col gap-space-xs">
<div class="flex items-center gap-space-xs text-primary font-label-caps text-label-caps uppercase tracking-wider font-bold">
<span class="material-symbols-outlined text-[16px]">confirmation_number</span>
            Kategori Tiket Resmi
          </div>
<h1 class="font-headline-lg text-headline-lg text-on-surface font-bold tracking-tight">
            Pilih Kategori &amp; Kursi Pertunjukan
          </h1>
<p class="font-body-md text-body-md text-on-surface-variant">
            Pilih paket pengalaman panggung budaya Minangkabau di kawasan Muaro Batang Arau. Maksimal 4 tiket per identitas KTP.
          </p>
</div>
<!-- 1. Ticket Categories -->
<div class="flex flex-col gap-space-md">
<!-- Category 1: VIP Grand Cultural Pass (Selected state) -->
<div class="group relative rounded-xl bg-surface-container-lowest p-space-lg shadow-md transition-all">
<div class="absolute -top-3 left-6 bg-secondary text-on-secondary px-3 py-0.5 rounded-full font-label-caps text-label-caps font-bold shadow-sm flex items-center gap-1">
<span class="material-symbols-outlined text-[14px]">star</span>
<span>Paling Diminati</span>
</div>
<div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-space-md mt-1">
<div class="flex flex-col">
<div class="flex items-center gap-space-xs">
<h2 class="font-headline-sm text-headline-sm text-primary font-bold">VIP Grand Cultural Pass</h2>
<span class="bg-primary/10 text-primary px-2 py-0.5 rounded-full font-label-caps text-label-caps font-bold">Tribun A</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-0.5">
                  Menghadap langsung aliran Batang Arau &amp; Panggung Teater Apung Siti Nurbaya
                </p>
</div>
<div class="text-left sm:text-right">
<div class="font-headline-md text-headline-md font-bold text-primary">Rp 25.000</div>
<div class="font-label-caps text-label-caps text-on-surface-variant">per pengunjung / kursi</div>
</div>
</div>
<!-- Facilities Checklist -->
<div class="grid grid-cols-1 sm:grid-cols-2 gap-space-xs my-space-md bg-surface-container-low p-space-md rounded-lg">
<div class="flex items-center gap-space-xs text-on-surface font-body-sm text-body-sm">
<span class="material-symbols-outlined text-primary text-[18px]">event_seat</span>
<span>Kursi bernomor tribun tertutup (Atap Kanopi)</span>
</div>
<div class="flex items-center gap-space-xs text-on-surface font-body-sm text-body-sm">
<span class="material-symbols-outlined text-primary text-[18px]">redeem</span>
<span>Souvenir Eksklusif Tenun Songket Minang</span>
</div>
<div class="flex items-center gap-space-xs text-on-surface font-body-sm text-body-sm">
<span class="material-symbols-outlined text-primary text-[18px]">local_bar</span>
<span>Welcome Drink Es Tebak VIP Lounge</span>
</div>
<div class="flex items-center gap-space-xs text-on-surface font-body-sm text-body-sm">
<span class="material-symbols-outlined text-primary text-[18px]">directions_walk</span>
<span>Akses Fast Track Prioritas Gate 2</span>
</div>
</div>
<!-- Bottom Counter Row -->
<div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-space-md pt-space-xs">
<div class="flex items-center gap-space-xs text-secondary font-label-md text-label-md font-semibold">
<span class="material-symbols-outlined text-[18px]">hourglass_top</span>
<span>Status: Tersedia (Sisa 48 Kuota)</span>
</div>
<!-- Interactive Ticket Counter -->
<div class="flex items-center gap-space-sm bg-surface-container p-1 rounded-lg">
<button class="w-9 h-9 rounded-md bg-surface-container-lowest text-on-surface flex items-center justify-center shadow-sm hover:bg-surface-container-high transition-colors" id="btn-vip-minus" type="button">
<span class="material-symbols-outlined text-[20px]">remove</span>
</button>
<div class="w-10 text-center font-headline-sm text-headline-sm font-bold text-primary" id="vip-count">2</div>
<button class="w-9 h-9 rounded-md bg-primary text-on-primary flex items-center justify-center shadow-sm hover:bg-primary-container transition-colors" id="btn-vip-plus" type="button">
<span class="material-symbols-outlined text-[20px]">add</span>
</button>
</div>
</div>
</div>
<!-- Category 2: Regular Cultural Pass -->
<div class="rounded-xl bg-surface-container-lowest p-space-lg shadow-sm hover:shadow-md transition-shadow">
<div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-space-md">
<div class="flex flex-col">
<div class="flex items-center gap-space-xs">
<h2 class="font-headline-sm text-headline-sm text-on-surface font-bold">Regular Cultural Pass</h2>
<span class="bg-surface-container text-on-surface-variant px-2 py-0.5 rounded-full font-label-caps text-label-caps font-bold">Tribun B &amp; C</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-0.5">
                  Tribun berundak sayap kiri dan kanan dengan sudut pandang panorama luas
                </p>
</div>
<div class="text-left sm:text-right">
<div class="font-headline-md text-headline-md font-bold text-on-surface">Rp 15.000</div>
<div class="font-label-caps text-label-caps text-on-surface-variant">per pengunjung</div>
</div>
</div>
<div class="grid grid-cols-1 sm:grid-cols-2 gap-space-xs my-space-md bg-surface-container-low p-space-md rounded-lg">
<div class="flex items-center gap-space-xs text-on-surface-variant font-body-sm text-body-sm">
<span class="material-symbols-outlined text-[18px]">chair</span>
<span>Akses Tempat Duduk Tribun Umum (First come)</span>
</div>
<div class="flex items-center gap-space-xs text-on-surface-variant font-body-sm text-body-sm">
<span class="material-symbols-outlined text-[18px]">menu_book</span>
<span>Panduan Festival &amp; Rute Kuliner Digital (PDF)</span>
</div>
<div class="flex items-center gap-space-xs text-on-surface-variant font-body-sm text-body-sm">
<span class="material-symbols-outlined text-[18px]">login</span>
<span>Akses Masuk Gate 1 &amp; Gate 3</span>
</div>
<div class="flex items-center gap-space-xs text-on-surface-variant font-body-sm text-body-sm">
<span class="material-symbols-outlined text-[18px]">volunteer_activism</span>
<span>Termasuk Asuransi Wisatawan Jasa Raharja</span>
</div>
</div>
<div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-space-md">
<div class="flex items-center gap-space-xs text-on-surface-variant font-label-md text-label-md">
<span class="material-symbols-outlined text-[18px]">check_circle</span>
<span>Status: Tersedia (Sisa 195 Kuota)</span>
</div>
<div class="flex items-center gap-space-sm bg-surface-container p-1 rounded-lg">
<button class="w-9 h-9 rounded-md bg-surface-container-lowest text-on-surface-variant flex items-center justify-center shadow-sm hover:bg-surface-container-high transition-colors" id="btn-reg-minus" type="button">
<span class="material-symbols-outlined text-[20px]">remove</span>
</button>
<div class="w-10 text-center font-headline-sm text-headline-sm font-bold text-on-surface" id="reg-count">0</div>
<button class="w-9 h-9 rounded-md bg-surface-container-lowest text-on-surface flex items-center justify-center shadow-sm hover:bg-surface-container-high transition-colors" id="btn-reg-plus" type="button">
<span class="material-symbols-outlined text-[20px]">add</span>
</button>
</div>
</div>
</div>
<!-- Category 3: Festival Standing / Pelataran Muaro -->
<div class="rounded-xl bg-surface-container-lowest p-space-lg shadow-sm hover:shadow-md transition-shadow">
<div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-space-md">
<div class="flex flex-col">
<div class="flex items-center gap-space-xs">
<h2 class="font-headline-sm text-headline-sm text-on-surface font-bold">Pelataran Dermaga Muaro</h2>
<span class="bg-surface-container text-on-surface-variant px-2 py-0.5 rounded-full font-label-caps text-label-caps font-bold">Festival Standing</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-0.5">
                  Zona berdiri bebas di bibir dermaga Batang Arau dekat bazaar UMKM kuliner
                </p>
</div>
<div class="text-left sm:text-right">
<div class="font-headline-md text-headline-md font-bold text-on-surface">Rp 10.000</div>
<div class="font-label-caps text-label-caps text-on-surface-variant">per pengunjung</div>
</div>
</div>
<div class="grid grid-cols-1 sm:grid-cols-2 gap-space-xs my-space-md bg-surface-container-low p-space-md rounded-lg">
<div class="flex items-center gap-space-xs text-on-surface-variant font-body-sm text-body-sm">
<span class="material-symbols-outlined text-[18px]">groups</span>
<span>Area berdiri bebas (Festival Standing Area)</span>
</div>
<div class="flex items-center gap-space-xs text-on-surface-variant font-body-sm text-body-sm">
<span class="material-symbols-outlined text-[18px]">storefront</span>
<span>Akses langsung ke Sentra Kuliner Rendang &amp; Minang</span>
</div>
</div>
<div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-space-md">
<div class="flex items-center gap-space-xs text-on-surface-variant font-label-md text-label-md">
<span class="material-symbols-outlined text-[18px]">check_circle</span>
<span>Status: Tersedia (Sisa 320 Kuota)</span>
</div>
<div class="flex items-center gap-space-sm bg-surface-container p-1 rounded-lg">
<button class="w-9 h-9 rounded-md bg-surface-container-lowest text-on-surface-variant flex items-center justify-center shadow-sm hover:bg-surface-container-high transition-colors" id="btn-std-minus" type="button">
<span class="material-symbols-outlined text-[20px]">remove</span>
</button>
<div class="w-10 text-center font-headline-sm text-headline-sm font-bold text-on-surface" id="std-count">0</div>
<button class="w-9 h-9 rounded-md bg-surface-container-lowest text-on-surface flex items-center justify-center shadow-sm hover:bg-surface-container-high transition-colors" id="btn-std-plus" type="button">
<span class="material-symbols-outlined text-[20px]">add</span>
</button>
</div>
</div>
</div>
</div>
<!-- 2. Interactive Seating Layout Map -->
<div class="rounded-xl bg-surface-container-lowest p-space-lg shadow-sm flex flex-col gap-space-md">
<div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-space-sm">
<div>
<span class="font-label-caps text-label-caps text-secondary font-bold uppercase tracking-wider">Visual Interactive Map</span>
<h3 class="font-headline-sm text-headline-sm text-on-surface font-bold">Denah Zona &amp; Kursi Panggung Budaya</h3>
</div>
<!-- Legend -->
<div class="flex items-center gap-space-md flex-wrap">
<div class="flex items-center gap-1 font-label-caps text-label-caps text-on-surface-variant">
<div class="w-3.5 h-3.5 rounded bg-surface-container-high"></div>
<span>Tersedia</span>
</div>
<div class="flex items-center gap-1 font-label-caps text-label-caps text-on-surface font-bold">
<div class="w-3.5 h-3.5 rounded bg-primary"></div>
<span>Pilihan Anda (2)</span>
</div>
<div class="flex items-center gap-1 font-label-caps text-label-caps text-on-surface-variant">
<div class="w-3.5 h-3.5 rounded bg-tertiary"></div>
<span>Terisi/Reserved</span>
</div>
</div>
</div>
<!-- Interactive Graphic Plan -->
<div class="w-full bg-surface-container-low rounded-xl p-space-md overflow-x-auto flex flex-col items-center">
<!-- River / Batang Arau Stage Marker -->
<div class="w-full max-w-xl py-3 rounded-lg bg-gradient-to-r from-tertiary-container via-tertiary to-tertiary-container text-on-tertiary text-center font-title-md text-title-md font-bold shadow-inner mb-6 flex items-center justify-center gap-space-sm">
<span class="material-symbols-outlined text-[20px] text-secondary-fixed">waves</span>
<span>PANGGUNG APUNG SENI BUDAYA (BATANG ARAU)</span>
<span class="material-symbols-outlined text-[20px] text-secondary-fixed">festival</span>
</div>
<!-- Stage & Area Visual Grid Layout -->
<div class="w-full max-w-xl flex flex-col gap-4">
<!-- VIP Tribun A Section (Active Area) -->
<div class="bg-surface-container-lowest p-4 rounded-xl shadow-sm">
<div class="flex items-center justify-between mb-3">
<span class="font-label-md text-label-md font-bold text-primary uppercase">Tribun A (VIP Grand Cultural) - Baris Depan</span>
<span class="font-label-caps text-label-caps bg-primary/10 text-primary px-2 py-0.5 rounded font-bold">Gate 2 Akses</span>
</div>
<!-- Seat Row 01 -->
<div class="flex items-center justify-center gap-2 mb-2">
<span class="font-label-caps text-label-caps text-on-surface-variant w-12 text-right">R-01</span>
<div class="w-8 h-8 rounded bg-tertiary text-on-tertiary flex items-center justify-center font-label-md text-label-md">01</div>
<div class="w-8 h-8 rounded bg-tertiary text-on-tertiary flex items-center justify-center font-label-md text-label-md">02</div>
<div class="w-8 h-8 rounded bg-tertiary text-on-tertiary flex items-center justify-center font-label-md text-label-md">03</div>
<div class="w-4"></div>
<div class="w-8 h-8 rounded bg-tertiary text-on-tertiary flex items-center justify-center font-label-md text-label-md">04</div>
<div class="w-8 h-8 rounded bg-surface-container-high text-on-surface flex items-center justify-center font-label-md text-label-md">05</div>
<div class="w-8 h-8 rounded bg-surface-container-high text-on-surface flex items-center justify-center font-label-md text-label-md">06</div>
</div>
<!-- Seat Row 02 -->
<div class="flex items-center justify-center gap-2 mb-2">
<span class="font-label-caps text-label-caps text-on-surface-variant w-12 text-right">R-02</span>
<div class="w-8 h-8 rounded bg-surface-container-high text-on-surface flex items-center justify-center font-label-md text-label-md">07</div>
<div class="w-8 h-8 rounded bg-surface-container-high text-on-surface flex items-center justify-center font-label-md text-label-md">08</div>
<div class="w-8 h-8 rounded bg-tertiary text-on-tertiary flex items-center justify-center font-label-md text-label-md">09</div>
<div class="w-4"></div>
<div class="w-8 h-8 rounded bg-tertiary text-on-tertiary flex items-center justify-center font-label-md text-label-md">10</div>
<div class="w-8 h-8 rounded bg-surface-container-high text-on-surface flex items-center justify-center font-label-md text-label-md">11</div>
<div class="w-8 h-8 rounded bg-surface-container-high text-on-surface flex items-center justify-center font-label-md text-label-md">12</div>
</div>
<!-- Seat Row 03 (Contains Selected Seats 11 & 12) -->
<div class="flex items-center justify-center gap-2">
<span class="font-label-caps text-label-caps text-on-surface-variant w-12 text-right font-bold text-primary">R-03</span>
<div class="w-8 h-8 rounded bg-surface-container-high text-on-surface flex items-center justify-center font-label-md text-label-md">07</div>
<div class="w-8 h-8 rounded bg-surface-container-high text-on-surface flex items-center justify-center font-label-md text-label-md">08</div>
<div class="w-8 h-8 rounded bg-tertiary text-on-tertiary flex items-center justify-center font-label-md text-label-md">09</div>
<div class="w-4"></div>
<div class="w-8 h-8 rounded bg-surface-container-high text-on-surface flex items-center justify-center font-label-md text-label-md">10</div>
<!-- Selected Seat 11 -->
<div class="w-8 h-8 rounded bg-primary text-on-primary flex items-center justify-center font-label-md text-label-md font-bold shadow-md transform scale-105 ring-2 ring-secondary-fixed">
                    11
                  </div>
<!-- Selected Seat 12 -->
<div class="w-8 h-8 rounded bg-primary text-on-primary flex items-center justify-center font-label-md text-label-md font-bold shadow-md transform scale-105 ring-2 ring-secondary-fixed">
                    12
                  </div>
</div>
</div>
<!-- Tribun Wings (B & C) and Bridges layout overview -->
<div class="grid grid-cols-2 gap-3">
<div class="bg-surface-container-lowest p-3 rounded-lg flex flex-col items-center justify-center text-center">
<span class="font-label-caps text-label-caps font-bold text-on-surface-variant">TRIBUN SAYAP B (REGULER)</span>
<span class="font-body-sm text-body-sm text-on-surface-variant mt-1">Akses Gate 1 • Kapasitas 250</span>
</div>
<div class="bg-surface-container-lowest p-3 rounded-lg flex flex-col items-center justify-center text-center">
<span class="font-label-caps text-label-caps font-bold text-on-surface-variant">TRIBUN SAYAP C (REGULER)</span>
<span class="font-body-sm text-body-sm text-on-surface-variant mt-1">Akses Gate 3 • Kapasitas 250</span>
</div>
</div>
<!-- Jembatan Siti Nurbaya & Landmark Orientations -->
<div class="py-2.5 px-4 rounded-lg bg-surface-container text-center font-label-caps text-label-caps text-on-surface-variant flex items-center justify-between">
<div class="flex items-center gap-1">
<span class="material-symbols-outlined text-[16px]">video_file</span>
<span>Arah Jembatan Siti Nurbaya (Hulu)</span>
</div>
<div class="flex items-center gap-1">
<span class="material-symbols-outlined text-[16px]">sailing</span>
<span>Muaro Pelabuhan &amp; Samudera Hindia (Hilir)</span>
</div>
</div>
</div>
</div>
<div class="flex items-center gap-space-xs text-primary font-body-sm text-body-sm bg-surface-container-low p-space-sm rounded-lg">
<span class="material-symbols-outlined text-[18px]">info</span>
<span>Anda memilih kursi bernomor: <strong>Tribun A - Baris 03: Kursi 11 &amp; 12</strong>. Tiket fisik atau gelang verifikasi ditukar pada Gate 2.</span>
</div>
</div>
<!-- 3. Terms and Restrictions -->
<div class="p-space-lg rounded-xl bg-surface-container-low flex flex-col gap-space-sm">
<h4 class="font-title-md text-title-md text-on-surface font-bold flex items-center gap-space-xs">
<span class="material-symbols-outlined text-secondary text-[20px]">policy</span>
            Ketentuan &amp; Regulasi Pembelian
          </h4>
<ul class="list-disc list-inside font-body-sm text-body-sm text-on-surface-variant flex flex-col gap-1">
<li>Anak-anak di bawah 5 tahun tidak dipungut biaya (gratis tanpa kursi tersendiri).</li>
<li>Maksimal pembelian adalah 4 tiket per nomor NIK KTP untuk pencegahan calo tiket daring.</li>
<li>E-tiket otomatis diterbitkan dan tersimpan di akun RuangPadang serta dikirim melalui WhatsApp &amp; Email terdaftar setelah validasi bayar QRIS.</li>
<li>Pengembalian dana (refund) hanya berlaku jika acara dibatalkan oleh pihak Pemkot Padang.</li>
</ul>
</div>
</div>
<!-- Right Column: Sticky Live Cart Summary (4 Cols) -->
<div class="lg:col-span-4 sticky top-24 flex flex-col gap-space-md">
<!-- Summary Card Container -->
<div class="rounded-xl bg-surface-container-lowest p-space-lg shadow-md flex flex-col gap-space-md">
<div class="flex items-center justify-between">
<span class="font-headline-sm text-headline-sm text-on-surface font-bold">Ringkasan Tiket</span>
<span class="bg-secondary/15 text-secondary px-2.5 py-0.5 rounded-full font-label-caps text-label-caps font-bold">Langkah 1/4</span>
</div>
<!-- Festival Media Thumbnail & Details -->
<div class="flex gap-space-md p-space-sm bg-surface-container-low rounded-lg">
<img alt="Festival Siti Nurbaya 2025" class="w-20 h-20 rounded-lg object-cover shrink-0" data-alt="A vibrant night festival cultural performance in Padang West Sumatra with illuminated Minangkabau gonjong architecture against the Batang Arau river with golden ambient lantern lights, professional travel photography" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBiVsHMQJinNIUAvMbF-c_7KLRb3cTbBUvPRU9hneW-r46Iz75JaIVBa2Zae3Gapt7VT-k0One5z3sY1Ceh5au5QyKTfYGrcPROcXXAGVmPVeUlMJ5roncK3S-p6umvvY6ZipfNX87HrhBVk1D7ENtYC4NfmK4OXQPPKYlGdI0hCiPg_EL8Mmm4SKjxQ6KGO9awvsuQQT5Z0FoSpHls5342dSYrJIpQR-w2dJmVuJ-BOaQ4a4Gp3yD5SA"/>
<div class="flex flex-col justify-center min-w-0">
<h3 class="font-title-md text-title-md text-on-surface font-bold truncate">Festival Siti Nurbaya 2025</h3>
<div class="flex items-center gap-1 font-body-sm text-body-sm text-on-surface-variant mt-0.5">
<span class="material-symbols-outlined text-[16px] text-primary">calendar_month</span>
<span>Sabtu, 19 Juli 2025</span>
</div>
<div class="flex items-center gap-1 font-body-sm text-body-sm text-on-surface-variant">
<span class="material-symbols-outlined text-[16px] text-primary">schedule</span>
<span>19:30 - 23:00 WIB</span>
</div>
</div>
</div>
<!-- Line items -->
<div class="flex flex-col gap-space-sm py-space-xs">
<div class="flex flex-col gap-1">
<div class="flex justify-between font-title-md text-title-md text-on-surface">
<span class="font-bold">2x VIP Cultural Pass</span>
<span class="font-bold" id="summary-subtotal">Rp 50.000</span>
</div>
<div class="font-label-caps text-label-caps text-on-surface-variant">
                Tribun A (Atap Kanopi) • Baris 03: Kursi 11, 12
              </div>
</div>
<div class="flex justify-between font-body-sm text-body-sm text-on-surface-variant pt-2">
<span>Fasilitas Souvenir Songket &amp; Drink</span>
<span class="text-secondary font-bold">Termasuk</span>
</div>
<div class="flex justify-between font-body-sm text-body-sm text-on-surface-variant">
<span>Subsidi Pemkot Padang (Pajak 0%)</span>
<span class="text-secondary font-bold">Rp 0 (Bebas PB1)</span>
</div>
<div class="flex justify-between font-body-sm text-body-sm text-on-surface-variant">
<span>Biaya Layanan &amp; QRIS Gerbang Nagari</span>
<span class="text-secondary font-bold">Gratis</span>
</div>
</div>
<!-- Total Calculation Container -->
<div class="p-space-md rounded-xl bg-surface-container-low flex flex-col gap-1">
<span class="font-label-caps text-label-caps text-on-surface-variant uppercase font-bold tracking-wider">Total Pembayaran</span>
<div class="flex items-baseline justify-between">
<span class="font-headline-lg text-headline-lg font-bold text-primary" id="summary-total">Rp 50.000</span>
<span class="font-label-caps text-label-caps text-on-surface-variant">(2 Pengunjung)</span>
</div>
</div>
<!-- Primary CTA Button to Step 2 -->
<form action="{{ route('retribusi.step1.store', ['destinasi' => $destinasi->slug]) }}"
      method="POST"
      id="checkout-step1-form">
    @csrf

    {{-- Nilai tiket akan diisi oleh JavaScript --}}
    <input type="hidden" name="quantity" id="quantity-input" value="2">

    <button type="submit"
            class="w-full py-3 px-4 rounded-lg bg-primary hover:bg-primary-container text-on-primary font-label-lg text-label-lg font-bold flex items-center justify-center gap-2 shadow-md transition-all active:scale-[0.98]">

        <span>Lanjut ke Data Pemesan</span>

        <span class="material-symbols-outlined text-[22px]">
            arrow_forward
        </span>

    </button>
</form>
<!-- Official Security Guarantee Badges -->
<div class="flex flex-col gap-space-xs pt-space-xs text-center font-label-caps text-label-caps text-on-surface-variant">
<div class="flex items-center justify-center gap-space-xs">
<span class="material-symbols-outlined text-[16px] text-primary">security</span>
<span class="font-bold">Enkripsi Resmi Diskominfo Padang</span>
</div>
<p>Terhubung langsung ke Sistem Pajak &amp; Retribusi Daerah Bapenda Kota Padang.</p>
</div>
</div>
<!-- Mini Help Widget -->
<div class="rounded-xl bg-surface-container-low p-space-md flex items-center gap-space-md">
<div class="w-10 h-10 rounded-full bg-surface-container-lowest flex items-center justify-center text-primary shadow-sm shrink-0">
<span class="material-symbols-outlined text-[20px]">support_agent</span>
</div>
<div class="flex flex-col">
<span class="font-title-md text-title-md font-bold text-on-surface">Pusat Bantuan Tiket</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">WhatsApp Panitia: 0811-660-PADANG</span>
</div>
</div>
</div>
</div>
</section>
<!-- Interactive State Script for dynamic counters -->
<script>
    (function () {
      var vipCount = 2;
      var regCount = 0;
      var stdCount = 0;

      var vipPrice = 25000;
      var regPrice = 15000;
      var stdPrice = 10000;

      var vipCountEl = document.getElementById('vip-count');
      var regCountEl = document.getElementById('reg-count');
      var stdCountEl = document.getElementById('std-count');

      var summarySubtotalEl = document.getElementById('summary-subtotal');
      var summaryTotalEl = document.getElementById('summary-total');

      function formatRupiah(num) {
        return 'Rp ' + num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
      }

      function updateSummary() {
        var total = (vipCount * vipPrice) + (regCount * regPrice) + (stdCount * stdPrice);
        summarySubtotalEl.textContent = formatRupiah(total);
        summaryTotalEl.textContent = formatRupiah(total);
      }

      // VIP Listeners
      var btnVipPlus = document.getElementById('btn-vip-plus');
      var btnVipMinus = document.getElementById('btn-vip-minus');

      if (btnVipPlus && btnVipMinus) {
        btnVipPlus.addEventListener('click', function () {
          if (vipCount + regCount + stdCount < 4) {
            vipCount++;
            vipCountEl.textContent = vipCount;
            updateSummary();
          }
        });
        btnVipMinus.addEventListener('click', function () {
          if (vipCount > 1) {
            vipCount--;
            vipCountEl.textContent = vipCount;
            updateSummary();
          }
        });
      }

      // Reguler Listeners
      var btnRegPlus = document.getElementById('btn-reg-plus');
      var btnRegMinus = document.getElementById('btn-reg-minus');

      if (btnRegPlus && btnRegMinus) {
        btnRegPlus.addEventListener('click', function () {
          if (vipCount + regCount + stdCount < 4) {
            regCount++;
            regCountEl.textContent = regCount;
            updateSummary();
          }
        });
        btnRegMinus.addEventListener('click', function () {
          if (regCount > 0) {
            regCount--;
            regCountEl.textContent = regCount;
            updateSummary();
          }
        });
      }

      // Standing Listeners
      var btnStdPlus = document.getElementById('btn-std-plus');
      var btnStdMinus = document.getElementById('btn-std-minus');

      if (btnStdPlus && btnStdMinus) {
        btnStdPlus.addEventListener('click', function () {
          if (vipCount + regCount + stdCount < 4) {
            stdCount++;
            stdCountEl.textContent = stdCount;
            updateSummary();
          }
        });
        btnStdMinus.addEventListener('click', function () {
          if (stdCount > 0) {
            stdCount--;
            stdCountEl.textContent = stdCount;
            updateSummary();
          }
        });
      }
    })();
  </script>
</div></main>
@endsection
