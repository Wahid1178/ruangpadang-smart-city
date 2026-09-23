{{-- resources/views/pages/checkout/step1.blade.php --}}

@extends('layouts.app')   {{-- atau layout yang sudah Anda pakai --}}

@section('title', 'Pilih Tiket - Checkout')

@section('content')
<main class="w-full pt-20 bg-surface min-h-screen"><div class="flex flex-col w-full">
<!-- BREADCRUMB & HEADER STATUS TRANSAKSI -->
<section class="w-full bg-surface-container-low py-space-lg">
<div class="max-w-[1280px] mx-auto px-6 lg:px-margin flex flex-col gap-space-md">
<!-- Breadcrumb Nav -->
<nav class="flex items-center flex-wrap gap-space-xs font-label-md text-label-md text-on-surface-variant">
<a class="hover:text-primary transition-colors flex items-center gap-1" href="#">
<span class="material-symbols-outlined text-[16px]">home</span>
<span>Beranda</span>
</a>
<span class="material-symbols-outlined text-[14px]">chevron_right</span>
<a class="hover:text-primary transition-colors" href="#">Event &amp; Budaya</a>
<span class="material-symbols-outlined text-[14px]">chevron_right</span>
<a class="hover:text-primary transition-colors" href="#">Festival Siti Nurbaya 2025</a>
<span class="material-symbols-outlined text-[14px]">chevron_right</span>
<span class="text-primary font-bold">Konfirmasi Pesanan &amp; Pembayaran</span>
</nav>
<!-- Stepper Alur -->
<div class="bg-surface-container-lowest p-space-md lg:p-space-lg rounded-xl shadow-sm">
<div class="grid grid-cols-2 lg:grid-cols-4 gap-space-md">
<!-- Step 1 -->
<div class="flex items-center gap-space-sm">
<div class="w-9 h-9 rounded-full bg-green-100 text-green-700 flex items-center justify-center font-headline-sm text-[16px] font-bold flex-shrink-0">
<span class="material-symbols-outlined text-[20px]">check</span>
</div>
<div class="flex flex-col">
<span class="font-label-caps text-label-caps text-green-700 uppercase tracking-wider font-bold">Langkah 1</span>
<span class="font-title-md text-[13px] text-on-surface font-semibold leading-tight">Pilih Tiket &amp; Jumlah</span>
</div>
</div>
<!-- Step 2 -->
<div class="flex items-center gap-space-sm">
<div class="w-9 h-9 rounded-full bg-green-100 text-green-700 flex items-center justify-center font-headline-sm text-[16px] font-bold flex-shrink-0">
<span class="material-symbols-outlined text-[20px]">check</span>
</div>
<div class="flex flex-col">
<span class="font-label-caps text-label-caps text-green-700 uppercase tracking-wider font-bold">Langkah 2</span>
<span class="font-title-md text-[13px] text-on-surface font-semibold leading-tight">Data Pemesan &amp; NIK</span>
</div>
</div>
<!-- Step 3 (Active) -->
<div class="flex items-center gap-space-sm">
<div class="w-9 h-9 rounded-full bg-primary text-on-primary flex items-center justify-center font-headline-sm text-[15px] font-bold flex-shrink-0 shadow-md">
<span>3</span>
</div>
<div class="flex flex-col">
<span class="font-label-caps text-label-caps text-primary uppercase tracking-wider font-bold">Langkah 3</span>
<span class="font-title-md text-[13px] text-primary font-bold leading-tight">Pembayaran QRIS Nagari</span>
</div>
</div>
<!-- Step 4 -->
<div class="flex items-center gap-space-sm opacity-60">
<div class="w-9 h-9 rounded-full bg-surface-container-high text-on-surface-variant flex items-center justify-center font-headline-sm text-[15px] font-bold flex-shrink-0">
<span>4</span>
</div>
<div class="flex flex-col">
<span class="font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider">Langkah 4</span>
<span class="font-title-md text-[13px] text-on-surface-variant font-semibold leading-tight">E-Tiket Diterbitkan</span>
</div>
</div>
</div>
</div>
<!-- Badge Status & Live Countdown Bar -->
<div class="bg-primary-container text-on-primary p-space-md rounded-xl flex flex-col md:flex-row items-center justify-between gap-space-md shadow-md">
<div class="flex items-center gap-space-sm w-full md:w-auto">
<span class="material-symbols-outlined text-[24px] text-secondary-fixed animate-pulse">pending</span>
<div class="flex flex-col">
<div class="flex items-center gap-2">
<span class="bg-secondary-fixed text-on-secondary-fixed font-label-caps text-label-caps px-2 py-0.5 rounded uppercase font-bold tracking-wide">Status: Menunggu Pembayaran</span>
<span class="font-label-md text-label-md opacity-90 hidden sm:inline">• Edisi Kharisma Event Nusantara (KEN)</span>
</div>
<p class="font-body-sm text-body-sm opacity-90 mt-0.5">Selesaikan transaksi sebelum batas waktu berakhir agar alokasi kursi tribun terlindungi.</p>
</div>
</div>
<div class="flex items-center justify-between md:justify-end gap-space-md w-full md:w-auto bg-primary/40 px-space-md py-space-sm rounded-lg backdrop-blur-sm">
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-[20px] text-secondary-fixed">timer</span>
<span class="font-label-md text-label-md">Sisa Waktu:</span>
</div>
<div class="font-headline-sm text-headline-sm font-bold text-secondary-fixed tracking-wider font-mono" id="countdownTimer">
            14:52
          </div>
</div>
</div>
</div>
</section>
<!-- MAIN CHECKOUT 2-COLUMN VIEW -->
<section class="w-full py-space-xl">
<div class="max-w-[1280px] mx-auto px-6 lg:px-margin">
<div class="grid grid-cols-1 lg:grid-cols-12 gap-space-lg items-start">
<!-- KOLOM KIRI (7/12) - PUSAT PEMBAYARAN QRIS BANK NAGARI RESMI -->
<div class="lg:col-span-7 flex flex-col gap-space-lg">
<!-- KARTU PEMBAYARAN UTAMA QRIS -->
<div class="bg-surface-container-lowest rounded-xl shadow-md p-space-lg flex flex-col gap-space-lg relative overflow-hidden">
<!-- Decorative Gonjong Motif Scrim -->
<div class="absolute -right-8 -top-8 w-40 h-40 bg-primary/5 rounded-full pointer-events-none"></div>
<!-- Header Mitra Perbankan Resmi -->
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-space-sm pb-space-md bg-surface-container-low p-space-md rounded-xl">
<div class="flex items-center gap-space-sm">
<div class="w-10 h-10 rounded-lg bg-primary flex items-center justify-center text-on-primary font-bold text-[18px] shadow-sm">
<span class="material-symbols-outlined text-[24px]">account_balance</span>
</div>
<div class="flex flex-col">
<div class="flex items-center gap-1.5">
<span class="font-headline-sm text-[16px] text-primary font-bold">Bank Nagari</span>
<span class="bg-secondary-fixed text-on-secondary-fixed text-[10px] font-bold px-1.5 py-0.2 rounded uppercase">BPD Sumbar</span>
</div>
<span class="font-label-caps text-[11px] text-on-surface-variant font-medium">Bank Kebanggaan Ranah Minang</span>
</div>
</div>
<div class="flex items-center gap-space-xs self-start sm:self-center">
<span class="bg-surface-container-lowest px-2.5 py-1 rounded text-primary font-label-caps text-label-caps font-bold">QRIS NASIONAL (BI/ASPI)</span>
<span class="bg-surface-container-lowest px-2.5 py-1 rounded text-on-surface-variant font-label-caps text-label-caps">RuangPadang Gateway</span>
</div>
</div>
<!-- Identitas Billing & Kode Referensi Bapenda -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-space-md bg-surface-container-low p-space-md rounded-xl">
<div class="flex flex-col gap-1">
<span class="font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider">KODE BILLING TRANSAKSI</span>
<div class="flex items-center justify-between gap-2">
<span class="font-title-md text-[14px] text-on-surface font-mono font-bold tracking-tight" id="billingCode">NAGARI-PADANG-2025-984217</span>
<button class="text-primary hover:text-primary-container p-1 rounded hover:bg-surface-container transition-colors flex items-center gap-1 font-label-md text-label-md" id="btnCopyBilling" onclick="copyToClipboard('NAGARI-PADANG-2025-984217', 'btnCopyBilling')" title="Salin Kode">
<span class="material-symbols-outlined text-[16px]">content_copy</span>
<span>Salin</span>
</button>
</div>
</div>
<div class="flex flex-col gap-1">
<span class="font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider">KODE REFERENSI BAPENDA</span>
<div class="flex items-center justify-between gap-2">
<span class="font-title-md text-[14px] text-on-surface font-mono font-bold tracking-tight">BPND-PDG-778219</span>
<span class="bg-green-100 text-green-800 font-label-caps text-[10px] px-2 py-0.5 rounded font-bold">Resmi Terdata</span>
</div>
</div>
</div>
<!-- Total Nominal Tagihan High-Contrast -->
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-space-sm p-space-md bg-primary-fixed/30 rounded-xl">
<div class="flex flex-col">
<span class="font-label-md text-label-md text-primary font-semibold">Total Nominal Tagihan Pembayaran:</span>
<div class="flex items-baseline gap-2">
<span class="font-headline-lg text-headline-lg font-bold text-primary" id="totalNominal">Rp 50.000</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">(Termasuk 3 digit unik verifikasi otomatis)</span>
</div>
</div>
<button class="self-start sm:self-center bg-surface-container-lowest text-primary hover:bg-primary hover:text-on-primary px-3.5 py-2 rounded-lg font-label-md text-label-md transition-all shadow-sm flex items-center gap-1.5 font-bold" id="btnCopyNominal" onclick="copyToClipboard('50000', 'btnCopyNominal')">
<span class="material-symbols-outlined text-[16px]">content_copy</span>
<span>Salin Nominal</span>
</button>
</div>
<!-- BOX QRIS DYNAMIC HIGH CONTRAST & RESMI -->
<div class="flex flex-col items-center justify-center p-space-lg bg-surface rounded-xl shadow-sm text-center">
<!-- Brand Header Frame QR -->
<div class="flex items-center justify-center gap-3 mb-space-md w-full max-w-[320px]">
<div class="bg-primary text-on-primary font-headline-sm text-[12px] font-bold px-3 py-1 rounded tracking-widest uppercase shadow-sm">
                  QRIS NASIONAL
                </div>
<div class="font-label-caps text-label-caps text-on-surface-variant font-bold">
                  NMID: ID102025091823901
                </div>
</div>
<!-- Bingkai QR Code & Visual SVG Interaktif -->
<div class="relative bg-surface-container-lowest p-5 rounded-xl shadow-md">
<!-- Decorative Maroon Corner Accents Inspired by Minang Architectural Gonjong points -->
<div class="absolute top-2 left-2 w-3 h-3 bg-primary rounded-tl"></div>
<div class="absolute top-2 right-2 w-3 h-3 bg-primary rounded-tr"></div>
<div class="absolute bottom-2 left-2 w-3 h-3 bg-primary rounded-bl"></div>
<div class="absolute bottom-2 right-2 w-3 h-3 bg-primary rounded-br"></div>
<!-- SVG QR Code Vector -->
<svg class="w-56 h-56 md:w-64 md:h-64 mx-auto text-tertiary" fill="none" viewbox="0 0 240 240" xmlns="http://www.w3.org/2000/svg">
<!-- QR Finder Pattern: Top Left -->
<rect fill="currentColor" height="56" rx="4" width="56" x="10" y="10"></rect>
<rect fill="#ffffff" height="36" rx="2" width="36" x="20" y="20"></rect>
<rect fill="#8b1e26" height="20" rx="1" width="20" x="28" y="28"></rect>
<!-- QR Finder Pattern: Top Right -->
<rect fill="currentColor" height="56" rx="4" width="56" x="174" y="10"></rect>
<rect fill="#ffffff" height="36" rx="2" width="36" x="184" y="20"></rect>
<rect fill="#8b1e26" height="20" rx="1" width="20" x="192" y="28"></rect>
<!-- QR Finder Pattern: Bottom Left -->
<rect fill="currentColor" height="56" rx="4" width="56" x="10" y="174"></rect>
<rect fill="#ffffff" height="36" rx="2" width="36" x="20" y="184"></rect>
<rect fill="#8b1e26" height="20" rx="1" width="20" x="28" y="192"></rect>
<!-- Timing and Alignment Patterns -->
<rect fill="currentColor" height="8" width="8" x="76" y="24"></rect>
<rect fill="currentColor" height="8" width="8" x="92" y="24"></rect>
<rect fill="currentColor" height="8" width="8" x="108" y="24"></rect>
<rect fill="currentColor" height="8" width="8" x="124" y="24"></rect>
<rect fill="currentColor" height="8" width="8" x="140" y="24"></rect>
<rect fill="currentColor" height="8" width="8" x="156" y="24"></rect>
<rect fill="currentColor" height="8" width="8" x="24" y="76"></rect>
<rect fill="currentColor" height="8" width="8" x="24" y="92"></rect>
<rect fill="currentColor" height="8" width="8" x="24" y="108"></rect>
<rect fill="currentColor" height="8" width="8" x="24" y="124"></rect>
<rect fill="currentColor" height="8" width="8" x="24" y="140"></rect>
<rect fill="currentColor" height="8" width="8" x="24" y="156"></rect>
<!-- Dense Realistic QR Data Matrix Blocks -->
<rect fill="currentColor" height="12" width="12" x="76" y="76"></rect>
<rect fill="currentColor" height="8" width="8" x="96" y="76"></rect>
<rect fill="currentColor" height="8" width="16" x="112" y="76"></rect>
<rect fill="currentColor" height="16" width="8" x="136" y="76"></rect>
<rect fill="currentColor" height="12" width="12" x="152" y="76"></rect>
<rect fill="currentColor" height="16" width="8" x="76" y="96"></rect>
<rect fill="currentColor" height="8" width="16" x="92" y="92"></rect>
<rect fill="currentColor" height="8" width="16" x="148" y="96"></rect>
<rect fill="currentColor" height="8" width="16" x="76" y="120"></rect>
<rect fill="currentColor" height="16" width="8" x="100" y="112"></rect>
<rect fill="currentColor" height="8" width="16" x="136" y="120"></rect>
<rect fill="currentColor" height="16" width="8" x="160" y="112"></rect>
<rect fill="currentColor" height="12" width="12" x="180" y="76"></rect>
<rect fill="currentColor" height="8" width="16" x="200" y="84"></rect>
<rect fill="currentColor" height="16" width="8" x="180" y="104"></rect>
<rect fill="currentColor" height="12" width="12" x="204" y="108"></rect>
<rect fill="currentColor" height="8" width="16" x="184" y="132"></rect>
<rect fill="currentColor" height="16" width="8" x="208" y="128"></rect>
<rect fill="currentColor" height="8" width="12" x="76" y="144"></rect>
<rect fill="currentColor" height="12" width="16" x="96" y="140"></rect>
<rect fill="currentColor" height="8" width="8" x="120" y="144"></rect>
<rect fill="currentColor" height="16" width="16" x="136" y="136"></rect>
<rect fill="currentColor" height="8" width="8" x="160" y="144"></rect>
<rect fill="currentColor" height="12" width="16" x="76" y="168"></rect>
<rect fill="currentColor" height="16" width="8" x="100" y="160"></rect>
<rect fill="currentColor" height="8" width="16" x="116" y="168"></rect>
<rect fill="currentColor" height="16" width="8" x="140" y="164"></rect>
<rect fill="currentColor" height="12" width="16" x="156" y="168"></rect>
<rect fill="currentColor" height="16" width="8" x="76" y="192"></rect>
<rect fill="currentColor" height="8" width="16" x="92" y="188"></rect>
<rect fill="currentColor" height="16" width="8" x="116" y="192"></rect>
<rect fill="currentColor" height="8" width="16" x="132" y="188"></rect>
<rect fill="currentColor" height="16" width="8" x="156" y="192"></rect>
<rect fill="currentColor" height="8" width="16" x="172" y="188"></rect>
<rect fill="currentColor" height="12" width="12" x="196" y="192"></rect>
<rect fill="currentColor" height="8" width="12" x="180" y="160"></rect>
<rect fill="currentColor" height="16" width="16" x="200" y="152"></rect>
<rect fill="currentColor" height="8" width="8" x="180" y="216"></rect>
<rect fill="currentColor" height="8" width="16" x="196" y="212"></rect>
<rect fill="currentColor" height="16" width="8" x="220" y="208"></rect>
<!-- Central Custom Badge (Minangkabau Gonjong Silhouette Centerpiece) -->
<rect fill="#8b1e26" height="52" rx="8" width="52" x="94" y="94"></rect>
<!-- Simplified Gonjong Silhouette Polyline -->
<path d="M102 128 L110 114 L114 122 L120 106 L126 122 L130 114 L138 128 Z" fill="#ffc641"></path>
<circle cx="120" cy="134" fill="#ffffff" r="2.5"></circle>
</svg>
<div class="mt-3 font-label-caps text-label-caps text-on-surface-variant font-semibold">
                  NAMA MERCHANT: <span class="text-primary font-bold">PEMKOT PADANG - RUANGPADANG</span>
</div>
</div>
<!-- Pindai Deskripsi Kompatibilitas Bank & E-Wallet -->
<div class="mt-space-md max-w-md flex flex-col gap-space-xs">
<p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed">
                  Pindai QRIS ini menggunakan <span class="font-bold text-on-surface">Nagari Mobile</span>, BCA Mobile, Livin’ by Mandiri, BRImo, BNI Mobile, GoPay, OVO, ShopeePay, DANA, atau aplikasi transaksi berlogo QRIS lainnya.
                </p>
<div class="flex items-center justify-center flex-wrap gap-2 text-[11px] font-label-caps text-on-surface-variant mt-1">
<span class="bg-surface-container px-2 py-0.5 rounded font-semibold">Bank Nagari</span>
<span class="bg-surface-container px-2 py-0.5 rounded">BCA</span>
<span class="bg-surface-container px-2 py-0.5 rounded">Mandiri</span>
<span class="bg-surface-container px-2 py-0.5 rounded">BRI</span>
<span class="bg-surface-container px-2 py-0.5 rounded">BNI</span>
<span class="bg-surface-container px-2 py-0.5 rounded">GoPay</span>
<span class="bg-surface-container px-2 py-0.5 rounded">DANA</span>
<span class="bg-surface-container px-2 py-0.5 rounded">OVO</span>
</div>
</div>
<!-- Tombol Aksi QRIS -->
<div class="mt-space-lg w-full flex flex-col sm:flex-row items-center justify-center gap-space-sm">
<!-- Unduh QR -->
<button class="w-full sm:w-auto bg-surface-container hover:bg-surface-container-high text-on-surface px-4 py-2.5 rounded-lg font-label-md text-label-md font-semibold transition-colors flex items-center justify-center gap-2" onclick="downloadQR()">
<span class="material-symbols-outlined text-[18px] text-primary">download</span>
<span>Unduh QR Code (PNG)</span>
</button>
<!-- Cek Status Pembayaran Otomatis -->
<button class="w-full sm:w-auto bg-surface-container hover:bg-surface-container-high text-on-surface px-4 py-2.5 rounded-lg font-label-md text-label-md font-semibold transition-colors flex items-center justify-center gap-2" id="btnCheckStatus" onclick="checkPaymentStatus()">
<span class="material-symbols-outlined text-[18px] text-secondary" id="spinnerIcon">sync</span>
<span id="checkStatusText">Cek Status Otomatis</span>
</button>
<!-- CTA Primer: Saya Sudah Bayar -->
<form action="{{ route('retribusi.pembayaran.proses') }}" method="POST">
    @csrf

    <button
        type="submit"
        class="w-full sm:w-auto bg-primary text-on-primary hover:bg-primary-container px-6 py-2.5 rounded-lg font-label-lg text-label-lg font-bold transition-all shadow-md flex items-center justify-center gap-2"
    >
        <span class="material-symbols-outlined text-[18px]">verified</span>
        <span>Saya Sudah Bayar</span>
    </button>
</form>
</div>
<!-- Alert Toast Notification (Hidden by default) -->
<div class="hidden mt-space-md p-space-sm bg-green-100 text-green-900 rounded-lg font-label-md text-label-md flex items-center gap-2 w-full" id="paymentNotification">
<span class="material-symbols-outlined text-[20px] text-green-700">check_circle</span>
<span id="notificationMessage">Sistem mendeteksi saluran transaksi aktif. Sinkronisasi dengan Bank Nagari...</span>
</div>
</div>
<!-- PILIHAN METODE PEMBAYARAN LAIN (TAB ACCORDION) -->
<div class="flex flex-col gap-space-sm pt-space-sm">
<div class="flex items-center justify-between">
<h3 class="font-title-md text-title-md font-bold text-on-surface">Metode Pembayaran Tersedia</h3>
<span class="font-label-caps text-label-caps text-on-surface-variant">4 Opsi Terverifikasi</span>
</div>
<div class="flex flex-col gap-2">
<!-- Option 1: QRIS (Aktif) -->
<div class="p-space-sm bg-primary-fixed/20 rounded-lg flex items-center justify-between cursor-pointer">
<div class="flex items-center gap-space-sm">
<span class="material-symbols-outlined text-primary text-[22px]">qr_code_scanner</span>
<div class="flex flex-col">
<span class="font-title-md text-[14px] font-bold text-primary">QRIS Bank Nagari &amp; All E-Wallet</span>
<span class="font-body-sm text-[12px] text-on-surface-variant">Konfirmasi instan tanpa biaya admin</span>
</div>
</div>
<span class="material-symbols-outlined text-primary">radio_button_checked</span>
</div>
<!-- Option 2: Virtual Account -->
<div class="p-space-sm bg-surface-container-low hover:bg-surface-container rounded-lg flex items-center justify-between cursor-pointer transition-colors" onclick="toggleAccordion('vaSection')">
<div class="flex items-center gap-space-sm">
<span class="material-symbols-outlined text-on-surface-variant text-[22px]">account_balance_wallet</span>
<div class="flex flex-col">
<span class="font-title-md text-[14px] font-semibold text-on-surface">Virtual Account Bank Nagari</span>
<span class="font-body-sm text-[12px] text-on-surface-variant">Nomor VA: 988-1371-0498-4217</span>
</div>
</div>
<span class="material-symbols-outlined text-on-surface-variant" id="vaChevron">expand_more</span>
</div>
<!-- VA Details Collapse -->
<div class="hidden p-space-md bg-surface rounded-lg flex flex-col gap-2" id="vaSection">
<div class="flex items-center justify-between">
<span class="font-label-caps text-label-caps text-on-surface-variant">NOMOR VIRTUAL ACCOUNT:</span>
<button class="text-primary font-label-md text-[12px] font-bold flex items-center gap-1" id="btnCopyVA" onclick="copyToClipboard('988137104984217', 'btnCopyVA')">
<span class="material-symbols-outlined text-[14px]">content_copy</span>
<span>Salin VA</span>
</button>
</div>
<div class="font-headline-sm text-[18px] font-mono font-bold text-on-surface">988-1371-0498-4217</div>
<p class="font-body-sm text-[12px] text-on-surface-variant">Dapat dibayar dari ATM Bank Nagari, Nagari Mobile, atau Transfer Antar Bank (pilih Bank Nagari kode 118).</p>
</div>
<!-- Option 3: Nagari Mobile Direct Pay -->
<div class="p-space-sm bg-surface-container-low hover:bg-surface-container rounded-lg flex items-center justify-between cursor-pointer transition-colors">
<div class="flex items-center gap-space-sm">
<span class="material-symbols-outlined text-on-surface-variant text-[22px]">phonelink_ring</span>
<div class="flex flex-col">
<span class="font-title-md text-[14px] font-semibold text-on-surface">Nagari Mobile Direct Pay</span>
<span class="font-body-sm text-[12px] text-on-surface-variant">Integrasi deep-link instan aplikasi nasabah</span>
</div>
</div>
<span class="material-symbols-outlined text-on-surface-variant">chevron_right</span>
</div>
<!-- Option 4: Kartu Debit / Kredit -->
<div class="p-space-sm bg-surface-container-low hover:bg-surface-container rounded-lg flex items-center justify-between cursor-pointer transition-colors">
<div class="flex items-center gap-space-sm">
<span class="material-symbols-outlined text-on-surface-variant text-[22px]">credit_card</span>
<div class="flex flex-col">
<span class="font-title-md text-[14px] font-semibold text-on-surface">Kartu Debit / Kredit (Visa &amp; Mastercard)</span>
<span class="font-body-sm text-[12px] text-on-surface-variant">Didukung 3D-Secure 256-Bit</span>
</div>
</div>
<span class="material-symbols-outlined text-on-surface-variant">chevron_right</span>
</div>
</div>
</div>
<!-- PANDUAN CARA PEMBAYARAN (ACCORDION BERTAHAP) -->
<div class="flex flex-col gap-space-sm pt-space-sm">
<h3 class="font-title-md text-title-md font-bold text-on-surface">Panduan Pembayaran QRIS Praktis</h3>
<div class="space-y-2">
<!-- Panduan 1: Bank Nagari Mobile -->
<div class="rounded-lg bg-surface-container-low overflow-hidden">
<button class="w-full p-space-sm text-left flex items-center justify-between hover:bg-surface-container transition-colors" onclick="toggleGuide('guideNagari')">
<div class="flex items-center gap-2">
<span class="w-6 h-6 rounded-full bg-primary text-on-primary font-bold text-[11px] flex items-center justify-center">1</span>
<span class="font-title-md text-[14px] text-on-surface font-semibold">Cara Bayar via Nagari Mobile</span>
</div>
<span class="material-symbols-outlined text-[20px] text-on-surface-variant" id="iconGuideNagari">expand_more</span>
</button>
<div class="p-space-md bg-surface font-body-sm text-[13px] text-on-surface-variant flex flex-col gap-2" id="guideNagari">
<p>1. Buka aplikasi <strong>Nagari Mobile</strong> di ponsel pintar Anda dan lakukan otentikasi login.</p>
<p>2. Pilih menu <strong>QRIS</strong> yang terletak di tengah navigation bar bawah.</p>
<p>3. Arahkan kamera smartphone ke kode QR di layar ini atau unggah file tangkapan layar jika memilih tombol Unduh QR.</p>
<p>4. Pastikan nama penerima tertulis <strong>PEMKOT PADANG - RUANGPADANG</strong> dan total nominal <strong>Rp 50.000</strong>.</p>
<p>5. Konfirmasi transaksi dengan memasukkan 6 digit <strong>MPIN Nagari Mobile</strong> Anda.</p>
<p>6. Selesai! Simpan bukti bayar dan e-tiket otomatis terbit di halaman konfirmasi.</p>
</div>
</div>
<!-- Panduan 2: Mobile Banking Lain & E-Wallet -->
<div class="rounded-lg bg-surface-container-low overflow-hidden">
<button class="w-full p-space-sm text-left flex items-center justify-between hover:bg-surface-container transition-colors" onclick="toggleGuide('guideOther')">
<div class="flex items-center gap-2">
<span class="w-6 h-6 rounded-full bg-secondary-container text-on-secondary-container font-bold text-[11px] flex items-center justify-center">2</span>
<span class="font-title-md text-[14px] text-on-surface font-semibold">Cara Bayar via BCA, Mandiri, GoPay, OVO, DANA</span>
</div>
<span class="material-symbols-outlined text-[20px] text-on-surface-variant" id="iconGuideOther">expand_more</span>
</button>
<div class="hidden p-space-md bg-surface font-body-sm text-[13px] text-on-surface-variant flex flex-col gap-2" id="guideOther">
<p>1. Buka aplikasi m-Banking atau dompet digital pilihan Anda (BCA Mobile, Livin Mandiri, BRImo, BNI, GoPay, DANA, OVO, ShopeePay).</p>
<p>2. Pilih menu <strong>Bayar / QR / Scan</strong>.</p>
<p>3. Pindai kode QR pada layar ini.</p>
<p>4. Periksa kecocokan rincian merchant <strong>PEMKOT PADANG - RUANGPADANG</strong> serta nominal tagihan.</p>
<p>5. Masukkan PIN keamanan e-wallet/bank Anda dan selesaikan transaksi.</p>
</div>
</div>
</div>
</div>
</div>
</div>
<!-- KOLOM KANAN (5/12) - RINGKASAN PESANAN & PERLINDUNGAN PEMESAN -->
<div class="lg:col-span-5 flex flex-col gap-space-lg">
<!-- KARTU DETAIL EVENT & TIKET -->
<div class="bg-surface-container-lowest rounded-xl shadow-md overflow-hidden flex flex-col">
<!-- Event Thumbnail Image -->
<div class="relative h-44 w-full overflow-hidden bg-surface-container">
<img alt="Festival Siti Nurbaya 2025" class="w-full h-full object-cover" data-alt="Dusk panoramic view of Siti Nurbaya Bridge in Padang West Sumatra with warm illuminated traditional Minangkabau gonjong arches, Batang Arau river boats glowing in sunset ambiance, deep maroon and golden lighting reflecting on water, cinematic photography" src="https://lh3.googleusercontent.com/aida-public/AB6AXuD04aCigzCvI-9aASPJgYiygjPhaktglw_3E2UKa-AYVs_1_j8VKbYVDm9-50ctUaatMUEBQxRAgtsct4W390Mwf6gFQzDyrNG0Gj5shp2CY6a-lZ4c_4D9d5OPy-Cojlnj4WiXhR9_MHm_8D_jvkgpI5K9czTxQMh9Ub3jNzdj95jDjgfxDDhAio_pfOU4z_8VFhf-S9fMPi2y3-AdNol91-j4RjfkfqP6LmxjTLBP0LbWSb2nz61wCQ"/>
<div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/30 to-transparent"></div>
<div class="absolute top-3 left-3 bg-primary text-on-primary font-label-caps text-label-caps px-2.5 py-1 rounded shadow-md font-bold uppercase tracking-wider">
                KEN KEMENPAREKRAF 2025
              </div>
<div class="absolute bottom-3 left-3 right-3 text-white">
<span class="font-label-caps text-secondary-fixed text-[11px] uppercase font-bold tracking-wider">Acara Budaya Terbesar Ranah Minang</span>
<h3 class="font-headline-sm text-[18px] text-white font-bold leading-snug">Festival Siti Nurbaya 2025</h3>
</div>
</div>
<!-- Detail Event Metadata -->
<div class="p-space-md flex flex-col gap-space-md">
<div class="flex flex-col gap-space-xs">
<!-- Waktu -->
<div class="flex items-start gap-space-sm">
<span class="material-symbols-outlined text-primary text-[20px] mt-0.5">event</span>
<div class="flex flex-col">
<span class="font-label-caps text-label-caps text-on-surface-variant font-semibold">JADWAL PELAKSANAAN</span>
<span class="font-title-md text-[14px] text-on-surface font-bold">Sabtu, 19 Juli 2025 • 19:30 - 23:00 WIB</span>
</div>
</div>
<!-- Lokasi -->
<div class="flex items-start gap-space-sm mt-1">
<span class="material-symbols-outlined text-primary text-[20px] mt-0.5">location_on</span>
<div class="flex flex-col">
<span class="font-label-caps text-label-caps text-on-surface-variant font-semibold">LOKASI EVENT &amp; AKSES</span>
<span class="font-title-md text-[14px] text-on-surface font-bold">Pintu Masuk Gate 2 (Muaro - Sisi Selatan Jembatan)</span>
<span class="font-body-sm text-[12px] text-on-surface-variant">Kawasan Kota Tua Batang Arau, Padang</span>
</div>
</div>
</div>
<!-- Detail Alokasi Tiket -->
<div class="p-space-sm bg-surface-container-low rounded-lg flex flex-col gap-2">
<div class="flex items-center justify-between">
<span class="bg-secondary-fixed text-on-secondary-fixed font-label-caps text-label-caps px-2 py-0.5 rounded font-bold uppercase">VIP Pass</span>
<span class="font-label-md text-label-md text-primary font-bold">2 Tiket Dewasa</span>
</div>
<div class="font-title-md text-[14px] text-on-surface font-bold">VIP Grand Cultural Pass (Tribun A)</div>
<div class="flex items-center gap-2 font-label-md text-label-md text-on-surface-variant">
<span class="material-symbols-outlined text-[16px] text-secondary">chair</span>
<span>Nomor Kursi: <strong>Baris 03, Kursi 11 &amp; 12</strong></span>
</div>
<!-- Fasilitas VIP -->
<div class="mt-1 pt-2 bg-surface-container-lowest/70 p-2 rounded flex flex-col gap-1 font-body-sm text-[12px] text-on-surface-variant">
<span class="font-bold text-on-surface text-[11px] uppercase tracking-wide">Fasilitas Termasuk:</span>
<div class="flex items-center gap-1.5">
<span class="material-symbols-outlined text-[14px] text-green-700">check_circle</span>
<span>Free Souvenir Tenun Songket Minang Resmi</span>
</div>
<div class="flex items-center gap-1.5">
<span class="material-symbols-outlined text-[14px] text-green-700">check_circle</span>
<span>Welcome Drink Khas Es Tebak Padang VIP Lounge</span>
</div>
<div class="flex items-center gap-1.5">
<span class="material-symbols-outlined text-[14px] text-green-700">check_circle</span>
<span>Akses Jalur Cepat VIP Gate &amp; Parkir Khusus Muaro</span>
</div>
</div>
</div>
</div>
</div>
<!-- KARTU DATA PEMESAN TERVERIFIKASI -->
<div class="bg-surface-container-lowest rounded-xl shadow-md p-space-md flex flex-col gap-space-sm">
<div class="flex items-center justify-between">
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-primary text-[20px]">badge</span>
<h4 class="font-title-md text-title-md font-bold text-on-surface">Data Pemesan Resmi</h4>
</div>
<span class="bg-green-100 text-green-800 font-label-caps text-[10px] px-2 py-0.5 rounded font-bold flex items-center gap-1">
<span class="material-symbols-outlined text-[12px]">verified</span>
<span>IKD Terverifikasi</span>
</span>
</div>
<div class="grid grid-cols-1 gap-2 pt-1 font-body-sm text-[13px]">
<div class="flex items-center justify-between py-1 bg-surface-container-low px-2.5 rounded">
<span class="text-on-surface-variant font-medium">Nama Lengkap</span>
<span class="text-on-surface font-bold">Rahmad Kurniawan</span>
</div>
<div class="flex items-center justify-between py-1 bg-surface-container-low px-2.5 rounded">
<span class="text-on-surface-variant font-medium">Nomor Induk Kependudukan (NIK)</span>
<span class="text-on-surface font-mono font-semibold">137104******12</span>
</div>
<div class="flex items-center justify-between py-1 bg-surface-container-low px-2.5 rounded">
<span class="text-on-surface-variant font-medium">Alamat Email</span>
<span class="text-on-surface font-semibold truncate max-w-[200px]">rahmad.kurniawan@gmail.com</span>
</div>
<div class="flex items-center justify-between py-1 bg-surface-container-low px-2.5 rounded">
<span class="text-on-surface-variant font-medium">WhatsApp Aktif</span>
<span class="text-on-surface font-mono font-semibold">+62 812-7654-xxxx</span>
</div>
</div>
</div>
<!-- KARTU RINCIAN BIAYA & SUBSIDI SMART CITY -->
<div class="bg-surface-container-lowest rounded-xl shadow-md p-space-md flex flex-col gap-space-sm">
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-primary text-[20px]">receipt_long</span>
<h4 class="font-title-md text-title-md font-bold text-on-surface">Rincian Pembayaran</h4>
</div>
<div class="flex flex-col gap-2 pt-2 font-body-sm text-body-sm">
<div class="flex items-center justify-between">
<span class="text-on-surface-variant">2x VIP Grand Cultural Pass (@ Rp 25.000)</span>
<span class="text-on-surface font-semibold font-mono">Rp 50.000</span>
</div>
<div class="flex items-center justify-between">
<span class="text-on-surface-variant">Biaya Pemeliharaan Sistem Diskominfo</span>
<span class="text-on-surface font-semibold font-mono">Rp 1.000</span>
</div>
<div class="flex items-center justify-between text-green-700 bg-green-50 p-1.5 rounded">
<div class="flex items-center gap-1">
<span class="material-symbols-outlined text-[16px]">local_offer</span>
<span class="font-medium text-[12px]">Subsidi Wisata Bebas Pajak Pemkot Padang</span>
</div>
<span class="font-bold font-mono text-[13px]">-Rp 1.000</span>
</div>
<div class="pt-3 mt-1 bg-surface-container-low p-space-sm rounded-lg flex items-center justify-between">
<div class="flex flex-col">
<span class="font-label-caps text-label-caps text-on-surface-variant uppercase font-bold">TOTAL TAGIHAN AKHIR</span>
<span class="font-body-sm text-[11px] text-green-700 font-semibold">Bebas Bea Admin QRIS Bank Nagari</span>
</div>
<span class="font-headline-sm text-headline-sm font-bold text-primary font-mono">Rp 50.000</span>
</div>
</div>
</div>
<!-- JAMINAN KEAMANAN & KEBIJAKAN PEMKOT -->
<div class="bg-surface-container-low p-space-md rounded-xl flex flex-col gap-space-sm">
<div class="flex items-center gap-2 text-primary font-bold font-label-md text-label-md">
<span class="material-symbols-outlined text-[18px]">verified_user</span>
<span>Jaminan Keamanan &amp; Kebijakan Pemkot Padang</span>
</div>
<p class="font-body-sm text-[12px] text-on-surface-variant leading-relaxed">
              Transaksi dilindungi standar sertifikasi enkripsi <strong>256-Bit SSL</strong> Bank Indonesia &amp; BSSN RI. Dana masuk ke Kas Daerah Rekening Kas Umum Pemkot Padang secara transparan dan akuntabel.
            </p>
<div class="flex items-start gap-2 bg-surface-container-lowest p-2 rounded font-body-sm text-[12px] text-on-surface-variant">
<span class="material-symbols-outlined text-secondary text-[18px] mt-0.5">policy</span>
<div>
<strong class="text-on-surface font-semibold">Kebijakan Garansi Resmi:</strong> Pengembalian dana 100% dari Disparbud Kota Padang apabila terjadi penundaan atau pembatalan event akibat faktor force majeure / cuaca ekstrem.
              </div>
</div>
<!-- Bantuan CS Cepat -->
<div class="pt-2 flex flex-col gap-2">
<span class="font-label-caps text-label-caps text-on-surface-variant uppercase font-bold">Butuh Bantuan Kendala Transaksi?</span>
<div class="grid grid-cols-2 gap-2">
<a class="bg-green-700 text-white hover:bg-green-800 p-2 rounded-lg text-center font-label-md text-[12px] font-bold flex items-center justify-center gap-1 transition-colors" href="https://wa.me/62811666112" target="_blank">
<span class="material-symbols-outlined text-[16px]">chat</span>
<span>WhatsApp CS</span>
</a>
<a class="bg-surface-container-highest hover:bg-surface-dim text-on-surface p-2 rounded-lg text-center font-label-md text-[12px] font-bold flex items-center justify-center gap-1 transition-colors" href="tel:112">
<span class="material-symbols-outlined text-[16px] text-error">emergency</span>
<span>Call Center 112</span>
</a>
</div>
</div>
</div>
</div>
</div>
</div>
</section>
<!-- SCRIPT INTERAKTIFITAS TRANSAKSI -->
<script>
    // Live Countdown Timer (14:52 Menit)
    let timeRemaining = 14 * 60 + 52;
    const timerElement = document.getElementById('countdownTimer');

    const countdownInterval = setInterval(() => {
      if (timeRemaining <= 0) {
        clearInterval(countdownInterval);
        if (timerElement) {
          timerElement.innerHTML = "00:00 (Kadaluarsa)";
          timerElement.classList.add("text-error");
        }
        alert("Waktu sesi pembayaran telah habis. Silakan perbarui kode QR.");
        return;
      }
      timeRemaining--;
      const minutes = Math.floor(timeRemaining / 60);
      const seconds = timeRemaining % 60;
      if (timerElement) {
        timerElement.textContent =
          `${String(minutes).padStart(2, '0')}:${String(seconds).padStart(2, '0')}`;
      }
    }, 1000);

    // Salin ke Clipboard Function
    function copyToClipboard(text, buttonId) {
      navigator.clipboard.writeText(text).then(() => {
        const btn = document.getElementById(buttonId);
        if (btn) {
          const originalHTML = btn.innerHTML;
          btn.innerHTML = '<span class="material-symbols-outlined text-[16px]">check</span><span>Tersalin!</span>';
          setTimeout(() => {
            btn.innerHTML = originalHTML;
          }, 2000);
        }
      }).catch(err => {
        console.error('Gagal menyalin:', err);
      });
    }

    // Toggle Accordion Virtual Account
    function toggleAccordion(id) {
      const el = document.getElementById(id);
      const chevron = document.getElementById('vaChevron');
      if (el) {
        const isHidden = el.classList.contains('hidden');
        if (isHidden) {
          el.classList.remove('hidden');
          if (chevron) chevron.textContent = 'expand_less';
        } else {
          el.classList.add('hidden');
          if (chevron) chevron.textContent = 'expand_more';
        }
      }
    }

    // Toggle Panduan Berbayar
    function toggleGuide(id) {
      const el = document.getElementById(id);
      const iconId = id === 'guideNagari' ? 'iconGuideNagari' : 'iconGuideOther';
      const icon = document.getElementById(iconId);
      if (el) {
        const isHidden = el.classList.contains('hidden');
        if (isHidden) {
          el.classList.remove('hidden');
          if (icon) icon.textContent = 'expand_less';
        } else {
          el.classList.add('hidden');
          if (icon) icon.textContent = 'expand_more';
        }
      }
    }

    // Unduh QR Code Trigger
    function downloadQR() {
      const toast = document.getElementById('paymentNotification');
      const msg = document.getElementById('notificationMessage');
      if (toast && msg) {
        toast.classList.remove('hidden');
        msg.textContent = 'Mengunduh file QRIS-Nagari-SitiNurbaya2025.png ke perangkat Anda...';
        setTimeout(() => {
          toast.classList.add('hidden');
        }, 3000);
      }
    }

    // Cek Status Pembayaran Simulasi
    function checkPaymentStatus() {
      const spinner = document.getElementById('spinnerIcon');
      const text = document.getElementById('checkStatusText');
      const toast = document.getElementById('paymentNotification');
      const msg = document.getElementById('notificationMessage');

      if (spinner && text) {
        spinner.classList.add('animate-spin');
        text.textContent = 'Memeriksa ke Bank Nagari...';

        setTimeout(() => {
          spinner.classList.remove('animate-spin');
          text.textContent = 'Cek Status Otomatis';
          if (toast && msg) {
            toast.classList.remove('hidden');
            msg.textContent = 'Server Bank Nagari: Menunggu konfirmasi masuk dari aplikasi pembayar...';
            setTimeout(() => {
              toast.classList.add('hidden');
            }, 4000);
          }
        }, 1500);
      }
    }

    // Konfirmasi Pembayaran Selesai
    function confirmPayment() {
      const toast = document.getElementById('paymentNotification');
      const msg = document.getElementById('notificationMessage');
      if (toast && msg) {
        toast.classList.remove('hidden');
        toast.className = 'mt-space-md p-space-sm bg-primary text-on-primary rounded-lg font-label-md text-label-md flex items-center gap-2 w-full shadow-lg';
        msg.textContent = 'Sukses! Pembayaran terverifikasi oleh Sistem Bapenda Padang & Bank Nagari. Menerbitkan E-Tiket...';
        setTimeout(() => {
          alert('Terima kasih! Tiket Festival Siti Nurbaya 2025 berhasil diterbitkan. Bukti konfirmasi resmi telah dikirim ke email dan WhatsApp Anda.');
        }, 1000);
      }
    }
  </script>
</div></main>
@endsection
