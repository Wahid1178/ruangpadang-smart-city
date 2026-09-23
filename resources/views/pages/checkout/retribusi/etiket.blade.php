{{-- resources/views/pages/checkout/step1.blade.php --}}

@extends('layouts.app')   {{-- atau layout yang sudah Anda pakai --}}

@section('title', 'Pilih Tiket - Checkout')

@section('content')
<main class="w-full pt-20 bg-surface min-h-screen"><div class="flex flex-col w-full">
<!-- Stepper Section (Step 4 of 4 Completed) -->
<section class="w-full bg-surface-container-lowest shadow-sm">
<div class="max-w-[1280px] mx-auto px-6 lg:px-margin py-space-lg">
<div class="flex flex-col gap-space-sm">
<div class="flex items-center justify-between">
<span class="font-label-caps text-label-caps uppercase text-secondary font-bold tracking-widest">Transaksi Resmi Tiket Pariwisata &amp; Budaya</span>
<div class="inline-flex items-center gap-space-xs bg-surface-container px-3 py-1 rounded-full text-on-surface-variant font-label-caps text-label-caps">
<span class="w-2 h-2 rounded-full bg-emerald-600 animate-pulse"></span>
<span>Terverifikasi Bank Nagari &amp; Bapenda</span>
</div>
</div>
<!-- 4-Step Flow Stepper -->
<div class="grid grid-cols-2 md:grid-cols-4 gap-space-sm pt-space-xs">
<!-- Step 1: Done -->
<div class="flex items-center gap-space-sm p-space-sm rounded-xl bg-surface-container-low transition-all">
<div class="w-8 h-8 rounded-full bg-emerald-600 text-on-primary flex items-center justify-center shrink-0 shadow-sm">
<span class="material-symbols-outlined text-[18px]">check</span>
</div>
<div class="flex flex-col min-w-0">
<span class="font-label-caps text-label-caps text-emerald-700 font-bold uppercase tracking-wider">Langkah 1</span>
<span class="font-title-md text-title-md text-on-surface truncate">Pilih Tiket &amp; Jumlah</span>
</div>
</div>
<!-- Step 2: Done -->
<div class="flex items-center gap-space-sm p-space-sm rounded-xl bg-surface-container-low transition-all">
<div class="w-8 h-8 rounded-full bg-emerald-600 text-on-primary flex items-center justify-center shrink-0 shadow-sm">
<span class="material-symbols-outlined text-[18px]">check</span>
</div>
<div class="flex flex-col min-w-0">
<span class="font-label-caps text-label-caps text-emerald-700 font-bold uppercase tracking-wider">Langkah 2</span>
<span class="font-title-md text-title-md text-on-surface truncate">Data Pemesan &amp; NIK</span>
</div>
</div>
<!-- Step 3: Done -->
<div class="flex items-center gap-space-sm p-space-sm rounded-xl bg-surface-container-low transition-all">
<div class="w-8 h-8 rounded-full bg-emerald-600 text-on-primary flex items-center justify-center shrink-0 shadow-sm">
<span class="material-symbols-outlined text-[18px]">check</span>
</div>
<div class="flex flex-col min-w-0">
<span class="font-label-caps text-label-caps text-emerald-700 font-bold uppercase tracking-wider">Langkah 3</span>
<span class="font-title-md text-title-md text-on-surface truncate">QRIS Bank Nagari</span>
</div>
</div>
<!-- Step 4: Active / Success Highlight -->
<div class="flex items-center gap-space-sm p-space-sm rounded-xl bg-primary-fixed transition-all shadow-sm">
<div class="w-8 h-8 rounded-full bg-primary text-on-primary flex items-center justify-center shrink-0 shadow-sm">
<span class="material-symbols-outlined text-[18px]">confirmation_number</span>
</div>
<div class="flex flex-col min-w-0">
<span class="font-label-caps text-label-caps text-primary font-bold uppercase tracking-wider">Langkah 4 • Sukses</span>
<span class="font-title-md text-title-md text-on-primary-fixed font-bold truncate">E-Tiket Diterbitkan</span>
</div>
</div>
</div>
</div>
</div>
</section>
<!-- Success Hero Banner -->
<section class="w-full py-space-xl bg-surface">
<div class="max-w-[1280px] mx-auto px-6 lg:px-margin">
<!-- Success Card -->
<div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-surface-container-lowest via-surface-container-lowest to-surface-container-low p-space-lg md:p-space-xl shadow-md">
<div class="absolute -top-16 -right-16 w-56 h-56 rounded-full bg-emerald-500/10 blur-3xl pointer-events-none"></div>
<div class="absolute -bottom-20 -left-20 w-64 h-64 rounded-full bg-primary/5 blur-3xl pointer-events-none"></div>
<div class="relative z-10 flex flex-col md:flex-row items-start md:items-center justify-between gap-space-lg">
<div class="flex items-start gap-space-md">
<div class="w-14 h-14 rounded-2xl bg-emerald-500 text-on-primary flex items-center justify-center shrink-0 shadow-lg shadow-emerald-500/25">
<span class="material-symbols-outlined text-[32px]">verified</span>
</div>
<div class="flex flex-col gap-space-xs">
<div class="inline-flex items-center gap-space-xs">
<span class="px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-800 font-label-caps text-label-caps uppercase font-bold">Pembayaran Diterima</span>
<span class="text-on-surface-variant font-label-md text-label-md">• E-Tiket Sah &amp; Siap Dipakai</span>
</div>
<h1 class="font-headline-lg text-headline-lg text-on-surface font-bold">
                Alhamdulillah, Pembayaran QRIS Berhasil!
              </h1>
<p class="font-body-md text-body-md text-on-surface-variant max-w-2xl">
                E-Tiket resmi <span class="font-bold text-primary">Festival Siti Nurbaya 2025</span> (Kharisma Event Nusantara) telah diterbitkan dan dikaitkan langsung dengan NIK valid terdaftar. Silakan simpan dan tunjukkan barcode di Gate Masuk.
              </p>
</div>
</div>
<!-- Transaction Identifiers -->
<div class="w-full md:w-auto shrink-0 bg-surface-container-low p-space-md rounded-xl flex flex-col gap-space-xs font-body-sm text-body-sm shadow-inner">
<div class="flex items-center justify-between gap-space-md text-on-surface-variant">
<span class="font-label-caps text-label-caps uppercase">Kode Transaksi:</span>
<span class="font-title-md text-title-md text-primary font-bold">RP-SNF-2025-984217</span>
</div>
<div class="flex items-center justify-between gap-space-md text-on-surface-variant">
<span class="font-label-caps text-label-caps uppercase">Ref Bapenda:</span>
<span class="font-label-md text-label-md text-on-surface font-semibold">BPND-PDG-778219</span>
</div>
<div class="flex items-center justify-between gap-space-md text-on-surface-variant">
<span class="font-label-caps text-label-caps uppercase">Waktu Pembayaran:</span>
<span class="font-body-sm text-body-sm text-on-surface">19 Juli 2025, 14:15 WIB</span>
</div>
<div class="flex items-center justify-between gap-space-md text-on-surface-variant pt-space-xs border-t border-surface-container-high">
<span class="font-label-caps text-label-caps uppercase">Kanal Bayar:</span>
<span class="inline-flex items-center gap-1 font-label-md text-label-md text-secondary font-bold">
<span class="material-symbols-outlined text-[16px]">qr_code_2</span>
                QRIS Bank Nagari (Lunas)
              </span>
</div>
</div>
</div>
</div>
</div>
</section>
<!-- Quick Action Command Bar -->
<section class="w-full pb-space-lg bg-surface">
<div class="max-w-[1280px] mx-auto px-6 lg:px-margin">
<div class="bg-surface-container-lowest p-space-md rounded-xl shadow-sm flex flex-wrap items-center justify-between gap-space-md">
<div class="flex items-center gap-space-sm text-on-surface-variant">
<span class="material-symbols-outlined text-primary text-[24px]">electric_bolt</span>
<div>
<p class="font-title-md text-title-md text-on-surface">Aksi Cepat Dokumen Tiket</p>
<p class="font-body-sm text-body-sm">Simpan salinan tiket digital Anda sebelum tiba di lokasi pertunjukan.</p>
</div>
</div>
<div class="flex flex-wrap items-center gap-space-sm">
<!-- Download All PDF -->
<button class="inline-flex items-center gap-space-xs bg-primary text-on-primary px-4 py-2.5 rounded-lg font-label-lg text-label-lg shadow-sm hover:bg-primary-container transition-all" id="btnDownloadPDF" type="button">
<span class="material-symbols-outlined text-[20px]">file_download</span>
<span>Unduh Semua E-Tiket (PDF Resmi Pemkot)</span>
</button>
<!-- Send WhatsApp -->
<button class="inline-flex items-center gap-space-xs bg-emerald-600 text-on-primary px-4 py-2.5 rounded-lg font-label-lg text-label-lg shadow-sm hover:bg-emerald-700 transition-all" id="btnSendWA" type="button">
<span class="material-symbols-outlined text-[20px]">chat</span>
<span>Kirim Tiket ke WhatsApp (+62 812-7654-xxxx)</span>
</button>
<!-- Wallet / Print Subactions -->
<button class="inline-flex items-center gap-space-xs bg-surface-container text-on-surface px-3 py-2.5 rounded-lg font-label-md text-label-md hover:bg-surface-container-high transition-all" id="btnSaveWallet" type="button">
<span class="material-symbols-outlined text-[18px]">wallet</span>
<span>Google / Apple Wallet</span>
</button>
<button class="inline-flex items-center gap-space-xs bg-surface-container text-on-surface px-3 py-2.5 rounded-lg font-label-md text-label-md hover:bg-surface-container-high transition-all" id="btnPrintInvoice" type="button">
<span class="material-symbols-outlined text-[18px]">print</span>
<span>Cetak Bukti Pajak Bapenda</span>
</button>
</div>
</div>
</div>
</section>
<!-- Interactive Digital Boarding Passes & Details Grid -->
<section class="w-full pb-space-xl bg-surface">
<div class="max-w-[1280px] mx-auto px-6 lg:px-margin">
<div class="grid grid-cols-1 lg:grid-cols-12 gap-space-lg">
<!-- Left Column: The 2 Digital Boarding Passes (8 cols) -->
<div class="lg:col-span-8 flex flex-col gap-space-lg">
<div class="flex items-center justify-between">
<div class="flex items-center gap-space-sm">
<span class="w-3 h-3 rounded-full bg-secondary-container"></span>
<h2 class="font-headline-md text-headline-md text-on-surface">Boarding Pass Resmi (2 Pengunjung)</h2>
</div>
<span class="font-label-caps text-label-caps text-on-surface-variant bg-surface-container px-3 py-1 rounded-full uppercase">Kategori: VIP Kharisma Nusantara</span>
</div>
<!-- Boarding Pass 1: Rahmad Kurniawan -->
<article class="relative rounded-2xl bg-surface-container-lowest shadow-md overflow-hidden transition-all hover:shadow-lg">
<!-- Gonjong architectural motif accent stripe -->
<div class="h-2.5 w-full bg-gradient-to-r from-primary via-primary-container to-secondary-container"></div>
<div class="p-space-lg flex flex-col md:flex-row gap-space-lg">
<!-- Left Ticket Info -->
<div class="flex-1 flex flex-col justify-between gap-space-md">
<div class="flex flex-col gap-space-xs">
<div class="flex items-center justify-between">
<span class="px-2.5 py-0.5 rounded-full bg-primary-fixed text-primary font-label-caps text-label-caps uppercase font-bold">Tiket #1 • VIP Platinum</span>
<span class="font-label-caps text-label-caps text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded-full font-bold">Aktif &amp; Siap Masuk</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface font-bold pt-1">Festival Siti Nurbaya 2025</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">Malam Kolosal Teatrikal Legenda Siti Nurbaya &amp; Konser Musik Akustik Minang</p>
</div>
<!-- Event Specs -->
<div class="grid grid-cols-2 sm:grid-cols-4 gap-space-sm p-space-sm rounded-xl bg-surface-container-low">
<div class="flex flex-col">
<span class="font-label-caps text-label-caps text-on-surface-variant uppercase">Pemegang Tiket</span>
<span class="font-title-md text-title-md text-on-surface font-bold truncate">Rahmad Kurniawan</span>
<span class="font-body-sm text-body-sm text-on-surface-variant text-[11px]">NIK: 13710209****0001</span>
</div>
<div class="flex flex-col">
<span class="font-label-caps text-label-caps text-on-surface-variant uppercase">Zona / Kursi</span>
<span class="font-headline-sm text-headline-sm text-primary font-extrabold">Tribun A</span>
<span class="font-label-md text-label-md text-secondary font-bold">Nomor Kursi 11</span>
</div>
<div class="flex flex-col">
<span class="font-label-caps text-label-caps text-on-surface-variant uppercase">Jalur Akses</span>
<span class="font-title-md text-title-md text-on-surface font-bold">Gate 2 Muaro</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Jalur Khusus VIP</span>
</div>
<div class="flex flex-col">
<span class="font-label-caps text-label-caps text-on-surface-variant uppercase">Jadwal Acara</span>
<span class="font-title-md text-title-md text-on-surface font-bold">19 Juli 2025</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Pukul 19:30 WIB</span>
</div>
</div>
<!-- Perforated Tear Line Visual (MD up) -->
<div class="flex items-center justify-between text-on-surface-variant font-label-caps text-label-caps">
<span class="flex items-center gap-1"><span class="material-symbols-outlined text-[16px] text-primary">verified_user</span> Disahkan Dinas Pariwisata Kota Padang</span>
<span class="font-mono text-on-surface font-bold">ID: SNF-25-VIP-882941</span>
</div>
</div>
<!-- Right Dynamic QR Box -->
<div class="w-full md:w-56 shrink-0 flex flex-col items-center justify-center p-space-md rounded-xl bg-surface-container-low text-center shadow-inner">
<div class="relative p-2 bg-surface-container-lowest rounded-xl shadow-sm mb-2">
<!-- Vector QR Mockup -->
<svg class="w-36 h-36 text-primary" fill="currentColor" viewbox="0 0 120 120">
<!-- Outer Markers -->
<rect fill="none" height="30" rx="4" stroke="currentColor" stroke-width="6" width="30" x="10" y="10"></rect>
<rect fill="currentColor" height="12" rx="2" width="12" x="19" y="19"></rect>
<rect fill="none" height="30" rx="4" stroke="currentColor" stroke-width="6" width="30" x="80" y="10"></rect>
<rect fill="currentColor" height="12" rx="2" width="12" x="89" y="19"></rect>
<rect fill="none" height="30" rx="4" stroke="currentColor" stroke-width="6" width="30" x="10" y="80"></rect>
<rect fill="currentColor" height="12" rx="2" width="12" x="19" y="89"></rect>
<!-- Data Matrices -->
<circle cx="48" cy="20" r="3"></circle>
<circle cx="60" cy="20" r="3"></circle>
<circle cx="70" cy="20" r="3"></circle>
<circle cx="48" cy="35" r="3"></circle>
<circle cx="60" cy="35" r="3"></circle>
<circle cx="70" cy="35" r="3"></circle>
<circle cx="20" cy="50" r="3"></circle>
<circle cx="35" cy="50" r="3"></circle>
<circle cx="50" cy="50" r="4"></circle>
<circle cx="65" cy="50" r="3"></circle>
<circle cx="85" cy="50" r="3"></circle>
<circle cx="100" cy="50" r="3"></circle>
<circle cx="20" cy="65" r="3"></circle>
<circle cx="35" cy="65" r="3"></circle>
<circle cx="50" cy="65" r="3"></circle>
<circle cx="65" cy="65" r="4"></circle>
<circle cx="80" cy="65" r="3"></circle>
<circle cx="95" cy="65" r="3"></circle>
<circle cx="48" cy="85" r="3"></circle>
<circle cx="60" cy="85" r="3"></circle>
<circle cx="75" cy="85" r="3"></circle>
<circle cx="90" cy="85" r="3"></circle>
<circle cx="105" cy="85" r="3"></circle>
<circle cx="50" cy="100" r="3"></circle>
<circle cx="68" cy="100" r="3"></circle>
<circle cx="85" cy="100" r="3"></circle>
<circle cx="100" cy="100" r="3"></circle>
</svg>
<div class="absolute inset-0 flex items-center justify-center pointer-events-none">
<span class="w-8 h-8 rounded-full bg-surface-container-lowest shadow-sm flex items-center justify-center">
<img alt="RP Mini Icon" class="w-5 h-5 object-contain" src="https://lh3.googleusercontent.com/aida/AEtjO1UalgpmU81USAAlE-HwkGjhdmBKkHxKkeIYJ6TzYcQVCvcmRFloUteRddHR0jwowUfuaOiP0LMdlFhgGnT87SAswzDF6RFS5SVrCkj7od3LGDAnu0etusGMzwvoLrHa-UWBpJcnC0xvEHDMWhAHoV_xtq5pJ684aA0cIQ1spacZ06WeIRtE_FZ5SP1bcarK84mP9jD6F3Y2UUXLTpSVZMMugsSvvgTK0bQVpXBPX7N--XkorlmzB-ItT1Kk"/>
</span>
</div>
</div>
<span class="font-label-caps text-label-caps text-on-surface-variant font-bold uppercase tracking-wider">Dynamic Gate QR</span>
<div class="flex items-center gap-1 text-[11px] text-emerald-700 font-medium mt-1">
<span class="material-symbols-outlined text-[14px] animate-spin">sync</span>
<span id="qrTimer1">Segar dalam 45s</span>
</div>
<button class="mt-2 text-primary hover:underline font-label-caps text-label-caps" type="button">Tampilkan Layar Penuh</button>
</div>
</div>
</article>
<!-- Boarding Pass 2: Siti Nurhaliza -->
<article class="relative rounded-2xl bg-surface-container-lowest shadow-md overflow-hidden transition-all hover:shadow-lg">
<!-- Gonjong architectural motif accent stripe -->
<div class="h-2.5 w-full bg-gradient-to-r from-secondary-container via-primary-container to-primary"></div>
<div class="p-space-lg flex flex-col md:flex-row gap-space-lg">
<!-- Left Ticket Info -->
<div class="flex-1 flex flex-col justify-between gap-space-md">
<div class="flex flex-col gap-space-xs">
<div class="flex items-center justify-between">
<span class="px-2.5 py-0.5 rounded-full bg-secondary-fixed text-on-secondary-fixed font-label-caps text-label-caps uppercase font-bold">Tiket #2 • VIP Platinum</span>
<span class="font-label-caps text-label-caps text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded-full font-bold">Aktif &amp; Siap Masuk</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface font-bold pt-1">Festival Siti Nurbaya 2025</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">Malam Kolosal Teatrikal Legenda Siti Nurbaya &amp; Konser Musik Akustik Minang</p>
</div>
<!-- Event Specs -->
<div class="grid grid-cols-2 sm:grid-cols-4 gap-space-sm p-space-sm rounded-xl bg-surface-container-low">
<div class="flex flex-col">
<span class="font-label-caps text-label-caps text-on-surface-variant uppercase">Pemegang Tiket</span>
<span class="font-title-md text-title-md text-on-surface font-bold truncate">Siti Nurhaliza</span>
<span class="font-body-sm text-body-sm text-on-surface-variant text-[11px]">NIK: 13710255****0004</span>
</div>
<div class="flex flex-col">
<span class="font-label-caps text-label-caps text-on-surface-variant uppercase">Zona / Kursi</span>
<span class="font-headline-sm text-headline-sm text-primary font-extrabold">Tribun A</span>
<span class="font-label-md text-label-md text-secondary font-bold">Nomor Kursi 12</span>
</div>
<div class="flex flex-col">
<span class="font-label-caps text-label-caps text-on-surface-variant uppercase">Jalur Akses</span>
<span class="font-title-md text-title-md text-on-surface font-bold">Gate 2 Muaro</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Jalur Khusus VIP</span>
</div>
<div class="flex flex-col">
<span class="font-label-caps text-label-caps text-on-surface-variant uppercase">Jadwal Acara</span>
<span class="font-title-md text-title-md text-on-surface font-bold">19 Juli 2025</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Pukul 19:30 WIB</span>
</div>
</div>
<!-- Perforated Tear Line Visual -->
<div class="flex items-center justify-between text-on-surface-variant font-label-caps text-label-caps">
<span class="flex items-center gap-1"><span class="material-symbols-outlined text-[16px] text-primary">verified_user</span> Disahkan Dinas Pariwisata Kota Padang</span>
<span class="font-mono text-on-surface font-bold">ID: SNF-25-VIP-882942</span>
</div>
</div>
<!-- Right Dynamic QR Box -->
<div class="w-full md:w-56 shrink-0 flex flex-col items-center justify-center p-space-md rounded-xl bg-surface-container-low text-center shadow-inner">
<div class="relative p-2 bg-surface-container-lowest rounded-xl shadow-sm mb-2">
<!-- Vector QR Mockup -->
<svg class="w-36 h-36 text-primary" fill="currentColor" viewbox="0 0 120 120">
<!-- Outer Markers -->
<rect fill="none" height="30" rx="4" stroke="currentColor" stroke-width="6" width="30" x="10" y="10"></rect>
<rect fill="currentColor" height="12" rx="2" width="12" x="19" y="19"></rect>
<rect fill="none" height="30" rx="4" stroke="currentColor" stroke-width="6" width="30" x="80" y="10"></rect>
<rect fill="currentColor" height="12" rx="2" width="12" x="89" y="19"></rect>
<rect fill="none" height="30" rx="4" stroke="currentColor" stroke-width="6" width="30" x="10" y="80"></rect>
<rect fill="currentColor" height="12" rx="2" width="12" x="19" y="89"></rect>
<!-- Alternative Matrix layout for Ticket 2 -->
<circle cx="50" cy="18" r="3"></circle>
<circle cx="62" cy="22" r="3"></circle>
<circle cx="70" cy="16" r="3"></circle>
<circle cx="46" cy="32" r="3"></circle>
<circle cx="62" cy="36" r="3"></circle>
<circle cx="72" cy="30" r="3"></circle>
<circle cx="18" cy="52" r="3"></circle>
<circle cx="32" cy="52" r="3"></circle>
<circle cx="48" cy="52" r="4"></circle>
<circle cx="68" cy="52" r="3"></circle>
<circle cx="82" cy="52" r="3"></circle>
<circle cx="102" cy="52" r="3"></circle>
<circle cx="18" cy="68" r="3"></circle>
<circle cx="34" cy="66" r="3"></circle>
<circle cx="52" cy="68" r="3"></circle>
<circle cx="68" cy="64" r="4"></circle>
<circle cx="82" cy="66" r="3"></circle>
<circle cx="98" cy="68" r="3"></circle>
<circle cx="48" cy="82" r="3"></circle>
<circle cx="62" cy="84" r="3"></circle>
<circle cx="74" cy="82" r="3"></circle>
<circle cx="92" cy="86" r="3"></circle>
<circle cx="104" cy="84" r="3"></circle>
<circle cx="48" cy="102" r="3"></circle>
<circle cx="66" cy="98" r="3"></circle>
<circle cx="84" cy="102" r="3"></circle>
<circle cx="102" cy="100" r="3"></circle>
</svg>
<div class="absolute inset-0 flex items-center justify-center pointer-events-none">
<span class="w-8 h-8 rounded-full bg-surface-container-lowest shadow-sm flex items-center justify-center">
<img alt="RP Mini Icon" class="w-5 h-5 object-contain" src="https://lh3.googleusercontent.com/aida/AEtjO1UalgpmU81USAAlE-HwkGjhdmBKkHxKkeIYJ6TzYcQVCvcmRFloUteRddHR0jwowUfuaOiP0LMdlFhgGnT87SAswzDF6RFS5SVrCkj7od3LGDAnu0etusGMzwvoLrHa-UWBpJcnC0xvEHDMWhAHoV_xtq5pJ684aA0cIQ1spacZ06WeIRtE_FZ5SP1bcarK84mP9jD6F3Y2UUXLTpSVZMMugsSvvgTK0bQVpXBPX7N--XkorlmzB-ItT1Kk"/>
</span>
</div>
</div>
<span class="font-label-caps text-label-caps text-on-surface-variant font-bold uppercase tracking-wider">Dynamic Gate QR</span>
<div class="flex items-center gap-1 text-[11px] text-emerald-700 font-medium mt-1">
<span class="material-symbols-outlined text-[14px] animate-spin">sync</span>
<span id="qrTimer2">Segar dalam 45s</span>
</div>
<button class="mt-2 text-primary hover:underline font-label-caps text-label-caps" type="button">Tampilkan Layar Penuh</button>
</div>
</div>
</article>
<!-- Visual Atmosphere / Venue Backdrop Preview -->
<div class="rounded-2xl overflow-hidden bg-surface-container-lowest shadow-sm p-space-lg flex flex-col md:flex-row items-center gap-space-lg">
<div class="w-full md:w-1/3 h-44 rounded-xl overflow-hidden relative shrink-0">
<img class="w-full h-full object-cover" data-alt="Vibrant nocturnal celebration at Siti Nurbaya Bridge Padang illuminated with warm festive lanterns and cultural stage lighting reflecting onto the calm Muaro Batang Arau river under a twilight sky." src="https://lh3.googleusercontent.com/aida-public/AB6AXuBk1KTklsb93q7aFOJhFdBuhXyOPumFTh8W2U9pWVBYqGIWWNDU85sVksavMsqzlMcGcfraSSjALYryYFCBgIz1pHTaENkIwB4ayvCwywhs6iAls9Gmtm-EGJPW7rE72IlvGDav_hnAlC8zKmp68sh4A_7ltVRYIdjCxtqbPHGPtsLWakvLF660fPpjDbFOv7sCpUQ0C-VcYHjkxim8Qw7OmeWnoFDpU30rOyMSupIP0mma_phgpUjEPA"/>
<div class="absolute bottom-2 left-2 px-2.5 py-1 rounded bg-surface/90 backdrop-blur-sm text-primary font-label-caps text-label-caps font-bold">
                Jembatan Siti Nurbaya
              </div>
</div>
<div class="flex-1 flex flex-col gap-space-xs">
<span class="font-label-caps text-label-caps text-secondary font-bold uppercase">Panduan Titik Kumpul</span>
<h4 class="font-title-md text-title-md text-on-surface font-bold">Panggung Apung Batang Arau &amp; Kawasan Kota Tua Padang</h4>
<p class="font-body-md text-body-md text-on-surface-variant">
                Acara inti akan dipusatkan di atas panggung tematik bernuansa Rumah Gadang modern di bantaran Batang Arau. Gate dibuka mulai pukul 18:00 WIB untuk registrasi fisik, pengambilan cenderamata, dan penyambutan musik Saluang Minang.
              </p>
<div class="flex items-center gap-space-md pt-2 text-on-surface-variant font-body-sm text-body-sm">
<span class="inline-flex items-center gap-1 text-primary font-semibold">
<span class="material-symbols-outlined text-[18px]">near_me</span>
                  Kawasan Muaro Padang
                </span>
<span>•</span>
<span>Latitude: -0.9634, 100.3541</span>
</div>
</div>
</div>
</div>
<!-- Right Column: VIP Privileges, Map Guide & Navigation (4 cols) -->
<div class="lg:col-span-4 flex flex-col gap-space-lg">
<!-- VIP Privileges Card -->
<div class="rounded-2xl bg-surface-container-lowest shadow-md p-space-lg flex flex-col gap-space-md">
<div class="flex items-center justify-between pb-space-xs border-b border-surface-container">
<div class="flex items-center gap-space-xs text-secondary">
<span class="material-symbols-outlined text-[22px]">workspace_premium</span>
<h3 class="font-title-md text-title-md text-on-surface font-bold">Fasilitas VIP Anda</h3>
</div>
<span class="px-2 py-0.5 rounded-full bg-secondary-fixed text-on-secondary-fixed font-label-caps text-label-caps font-bold">2 Pax Termasuk</span>
</div>
<ul class="flex flex-col gap-space-md">
<!-- Benefit 1 -->
<li class="flex items-start gap-space-sm">
<div class="w-8 h-8 rounded-lg bg-secondary-fixed/50 text-secondary flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-[18px]">card_giftcard</span>
</div>
<div class="flex flex-col">
<span class="font-title-md text-title-md text-on-surface">Souvenir Tenun Songket Asli</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Dapat ditukarkan di Booth Dinas Pariwisata Gate 2 dengan memindai QR E-Tiket.</span>
</div>
</li>
<!-- Benefit 2 -->
<li class="flex items-start gap-space-sm">
<div class="w-8 h-8 rounded-lg bg-secondary-fixed/50 text-secondary flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-[18px]">local_bar</span>
</div>
<div class="flex flex-col">
<span class="font-title-md text-title-md text-on-surface">Welcome Drink Es Tebak VIP Lounge</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Akses bebas ke Lounge Beratap Kuliner Jembatan Siti Nurbaya mulai 18:00 WIB.</span>
</div>
</li>
<!-- Benefit 3 -->
<li class="flex items-start gap-space-sm">
<div class="w-8 h-8 rounded-lg bg-primary-fixed text-primary flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-[18px]">speed</span>
</div>
<div class="flex flex-col">
<span class="font-title-md text-title-md text-on-surface">Jalur Cepat (Fast-Track) Gate 2</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Antrean terpisah bebas hambatan langsung mengarah ke baris depan Tribun A.</span>
</div>
</li>
</ul>
<!-- Notice box inside privileges -->
<div class="p-space-sm rounded-xl bg-surface-container text-on-surface-variant font-body-sm text-body-sm flex items-start gap-space-xs">
<span class="material-symbols-outlined text-primary text-[18px] shrink-0 mt-0.5">info</span>
<span>Pastikan baterai smartphone Anda terisi minimal 30% atau siapkan salinan cetak jika diperlukan.</span>
</div>
</div>
<!-- Transport & Arrival Logistics -->
<div class="rounded-2xl bg-surface-container-lowest shadow-md p-space-lg flex flex-col gap-space-md">
<div class="flex items-center gap-space-xs text-primary">
<span class="material-symbols-outlined text-[22px]">directions_bus</span>
<h3 class="font-title-md text-title-md text-on-surface font-bold">Panduan Kedatangan &amp; Parkir</h3>
</div>
<!-- Map View Container -->
<div class="w-full h-44 rounded-xl overflow-hidden relative shadow-inner" data-location="Jembatan Siti Nurbaya, Batang Arau, Padang Selatan, Kota Padang" style="">
<div class="bg-cover bg-center w-full h-full" data-alt="High quality aerial cartographic view of Batang Arau river harbor and Siti Nurbaya Bridge in Padang showing parking zones and rapid bus transit hubs marked in warm red and gold icons." style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuBTXhNAop08BBIvwkdSCLn5-p3z-FLZU4ueWpO39zMX8tpb0ADs5g-WdZSmkqgXcFauzEsBCzgQJuPZuhoQ9_dmx-rklNlMCyw8dOQdA1SOOIYu0AjmWtXi-8uGeeaoCPXuWWgF6t8pHzT7GtOMa0vzWrOwCMKoWSDwatCDgVvZoUQ8nxVZHsvEzDzPtV_zf3TgYp-L5N1JDNamUVNJvTEjryOsii0vT-wfK0AcSPJShhiGFXJRtBrapA')"></div>
<div class="absolute bottom-2 left-2 right-2 bg-surface/95 backdrop-blur-md p-2 rounded-lg flex items-center justify-between text-on-surface">
<div class="flex items-center gap-1 text-[12px] font-semibold truncate">
<span class="material-symbols-outlined text-primary text-[16px]">location_on</span>
<span>Taman Muaro &amp; Jembatan Siti Nurbaya</span>
</div>
<a class="text-primary hover:underline font-label-caps text-label-caps font-bold shrink-0" href="#">Buka Maps</a>
</div>
</div>
<div class="flex flex-col gap-space-sm font-body-sm text-body-sm text-on-surface-variant">
<div class="flex items-start gap-space-xs">
<span class="material-symbols-outlined text-secondary text-[18px] shrink-0 mt-0.5">local_parking</span>
<div>
<span class="font-bold text-on-surface">Area Parkir Khusus VIP:</span>
                  Tersedia di Lapangan Gedung Joang 45 dan Dermaga Muaro (Stiker Parkir terlampir di tiket).
                </div>
</div>
<div class="flex items-start gap-space-xs">
<span class="material-symbols-outlined text-secondary text-[18px] shrink-0 mt-0.5">directions_transit</span>
<div>
<span class="font-bold text-on-surface">Trans Padang Koridor 1:</span>
                  Turun di Halte Muaro Padang (berjarak 150 meter dari Gate 2). Operasional diperpanjang s.d 23:30 WIB.
                </div>
</div>
</div>
</div>
<!-- Customer Helpdesk Callout -->
<div class="rounded-2xl bg-surface-container-low p-space-md flex items-center justify-between gap-space-sm">
<div class="flex items-center gap-space-sm">
<div class="w-10 h-10 rounded-full bg-surface-container-lowest flex items-center justify-center text-primary shadow-sm">
<span class="material-symbols-outlined text-[20px]">support_agent</span>
</div>
<div>
<p class="font-label-md text-label-md text-on-surface font-bold">Butuh Bantuan Check-In?</p>
<p class="font-body-sm text-body-sm text-on-surface-variant">Layanan Helpdesk Tiket Gate 2</p>
</div>
</div>
<a class="px-3 py-1.5 rounded-lg bg-surface-container-lowest hover:bg-surface-container-high text-primary font-label-md text-label-md font-bold shadow-sm transition-all" href="tel:112">
              Hubungi
            </a>
</div>
</div>
</div>
</div>
</section>
<!-- Next Step Navigations / Post-Checkout Gateway -->
<section class="w-full py-space-xl bg-surface-container-low">
<div class="max-w-[1280px] mx-auto px-6 lg:px-margin">
<div class="flex flex-col md:flex-row items-center justify-between gap-space-md bg-surface-container-lowest p-space-lg rounded-2xl shadow-sm">
<div class="flex flex-col gap-space-xs">
<span class="font-label-caps text-label-caps uppercase text-secondary font-bold">Portal RuangPadang Terintegrasi</span>
<h3 class="font-headline-sm text-headline-sm text-on-surface font-bold">Apa yang Ingin Anda Lakukan Selanjutnya?</h3>
<p class="font-body-md text-body-md text-on-surface-variant">Akses e-tiket kapan pun di akun Anda atau temukan rekomendasi kuliner Padang sebelum acara dimulai.</p>
</div>
<div class="flex flex-wrap items-center gap-space-md">
<!-- Go to Profile / Tickets -->
<a class="inline-flex items-center gap-space-xs bg-surface-container hover:bg-surface-container-high text-on-surface px-5 py-3 rounded-lg font-label-lg text-label-lg transition-colors" data-path="profil-akun" href="#">
<span class="material-symbols-outlined text-[20px] text-primary">account_circle</span>
<span>Lihat di Menu Profil Akun Saya</span>
</a>
<!-- Return to Explore -->
<a
    href="{{ route('destinasi.index') }}"
    class="inline-flex items-center gap-space-xs bg-primary text-on-primary hover:bg-primary-container px-6 py-3 rounded-lg font-label-lg text-label-lg shadow-sm transition-all"
>
    <span class="material-symbols-outlined text-[20px]">explore</span>
    <span>Kembali ke Jelajah Wisata &amp; Event</span>
</a>
</div>
</div>
</div>
</section>
<!-- Dynamic Refresh Micro-interaction Script -->
<script>
    (function() {
      // Dynamic Countdown for Security QR Refresh simulation
      let timeLeft = 45;
      const timerElem1 = document.getElementById('qrTimer1');
      const timerElem2 = document.getElementById('qrTimer2');

      setInterval(function() {
        timeLeft--;
        if (timeLeft <= 0) {
          timeLeft = 60;
          if (timerElem1) timerElem1.innerText = 'Kode QR diperbarui';
          if (timerElem2) timerElem2.innerText = 'Kode QR diperbarui';
        } else {
          if (timerElem1) timerElem1.innerText = 'Segar dalam ' + timeLeft + 's';
          if (timerElem2) timerElem2.innerText = 'Segar dalam ' + timeLeft + 's';
        }
      }, 1000);

      // Simple Feedback Triggers for User Action Buttons
      const btnWA = document.getElementById('btnSendWA');
      if (btnWA) {
        btnWA.addEventListener('click', function() {
          const originalText = this.innerHTML;
          this.innerHTML = '<span class="material-symbols-outlined text-[20px] animate-spin">sync</span><span>Mengirim PDF ke WA...</span>';
          setTimeout(() => {
            this.innerHTML = '<span class="material-symbols-outlined text-[20px]">done_all</span><span>Terkirim ke WhatsApp!</span>';
            setTimeout(() => { this.innerHTML = originalText; }, 3000);
          }, 1200);
        });
      }

      const btnDownload = document.getElementById('btnDownloadPDF');
      if (btnDownload) {
        btnDownload.addEventListener('click', function() {
          const original = this.innerHTML;
          this.innerHTML = '<span class="material-symbols-outlined text-[20px] animate-bounce">downloading</span><span>Menyiapkan PDF...</span>';
          setTimeout(() => {
            this.innerHTML = '<span class="material-symbols-outlined text-[20px]">check</span><span>PDF Siap Diunduh</span>';
            setTimeout(() => { this.innerHTML = original; }, 2500);
          }, 1000);
        });
      }

      const btnPrint = document.getElementById('btnPrintInvoice');
      if (btnPrint) {
        btnPrint.addEventListener('click', function() {
          window.print();
        });
      }
    })();
  </script>
</div></main>
@endsection
