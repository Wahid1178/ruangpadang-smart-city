@extends('layouts.dashboard')

@section('title', 'Manajemen Event & Tiket')

@section('content')
    <div class="flex items-center justify-between mb-6">
        <h1 class="font-jakarta font-bold text-[24px]">Manajemen Event & Tiket</h1>
        <a href="{{ route('mitra.event.create') }}" class="bg-[#8B1E26] text-white text-sm font-semibold px-5 py-2.5 rounded-lg">
            + Buat Event
        </a>
    </div>

    <!DOCTYPE html>

<html lang="id"><head><meta charset="utf-8"/><meta content="width=device-width, initial-scale=1.0" name="viewport"/><meta content="web_dashboard" name="shell-type"/><link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet"/><link href="https://fonts.googleapis.com" rel="preconnect"/><link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/><link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&amp;family=Plus+Jakarta+Sans:wght@600;700;800&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/><style>@layer base{html,body{margin:0;padding:0;}body{overscroll-behavior:none;}main>:first-child{margin-top:0!important;}main>:last-child{margin-bottom:0!important;}}::-webkit-scrollbar{display:none;}</style><script src="https://cdn.tailwindcss.com"></script><script id="tailwind-config">tailwind.config={darkMode:"class",theme:{extend:{colors:{"error-container":"#ffdad6","surface-container-highest":"#e2e3e0","on-primary-fixed-variant":"#881c24","secondary":"#795900","tertiary-fixed":"#e1e2e6","primary-container":"#8b1e26","surface-bright":"#f9f9f6","on-tertiary-container":"#b6b8bc","surface-tint":"#a93539","inverse-primary":"#ffb3b1","primary":"#6b0212","on-background":"#1a1c1b","on-primary-container":"#ff9d9b","surface-variant":"#e2e3e0","on-secondary-container":"#715300","primary-fixed-dim":"#ffb3b1","surface-container-high":"#e8e8e5","on-secondary-fixed":"#261a00","surface-dim":"#dadad7","surface-container-low":"#f4f4f1","inverse-surface":"#2f312f","on-error-container":"#93000a","on-primary":"#ffffff","on-error":"#ffffff","on-surface-variant":"#574140","on-tertiary-fixed":"#191c1f","primary-fixed":"#ffdad8","on-primary-fixed":"#410007","secondary-fixed-dim":"#f6be39","tertiary-fixed-dim":"#c5c6ca","surface-container":"#eeeeeb","on-secondary-fixed-variant":"#5c4300","surface":"#f9f9f6","on-tertiary":"#ffffff","on-secondary":"#ffffff","on-tertiary-fixed-variant":"#44474a","secondary-container":"#ffc641","tertiary-container":"#46494c","outline-variant":"#debfbe","inverse-on-surface":"#f1f1ee","tertiary":"#303336","outline":"#8b7170","secondary-fixed":"#ffdfa0","error":"#ba1a1a","on-surface":"#1a1c1b","background":"#f9f9f6","surface-container-lowest":"#ffffff"},borderRadius:{"DEFAULT":"0.25rem","lg":"0.5rem","xl":"0.75rem","full":"9999px"},spacing:{"space-md":"1rem","margin":"2rem","space-xs":"0.25rem","space-sm":"0.5rem","gutter":"1.5rem","space-lg":"1.5rem","margin-mobile":"1rem","gutter-mobile":"1rem","space-xl":"2.5rem"},fontFamily:{"body-sm":["Inter"],"label-caps":["Plus Jakarta Sans"],"headline-lg":["Plus Jakarta Sans"],"label-md":["Plus Jakarta Sans"],"label-lg":["Plus Jakarta Sans"],"headline-xl":["Plus Jakarta Sans"],"headline-xl-mobile":["Plus Jakarta Sans"],"body-lg":["Inter"],"title-md":["Plus Jakarta Sans"],"body-md":["Inter"],"display-hero":["Plus Jakarta Sans"],"headline-sm":["Plus Jakarta Sans"],"headline-md":["Plus Jakarta Sans"],"headline-lg-mobile":["Plus Jakarta Sans"],"display-hero-mobile":["Plus Jakarta Sans"]},fontSize:{"body-sm":["13px",{"lineHeight":"20px","fontWeight":"400"}],"label-caps":["11px",{"lineHeight":"16px","fontWeight":"700"}],"headline-lg":["32px",{"lineHeight":"40px","fontWeight":"700"}],"label-md":["12px",{"lineHeight":"16px","fontWeight":"600"}],"label-lg":["14px",{"lineHeight":"20px","fontWeight":"600"}],"headline-xl":["40px",{"lineHeight":"48px","fontWeight":"700"}],"headline-xl-mobile":["30px",{"lineHeight":"38px","fontWeight":"700"}],"body-lg":["18px",{"lineHeight":"28px","fontWeight":"400"}],"title-md":["16px",{"lineHeight":"24px","fontWeight":"600"}],"body-md":["15px",{"lineHeight":"24px","fontWeight":"400"}],"display-hero":["56px",{"lineHeight":"64px","fontWeight":"800"}],"headline-sm":["20px",{"lineHeight":"28px","fontWeight":"600"}],"headline-md":["24px",{"lineHeight":"32px","fontWeight":"600"}],"headline-lg-mobile":["24px",{"lineHeight":"32px","fontWeight":"700"}],"display-hero-mobile":["36px",{"lineHeight":"44px","fontWeight":"800"}]}}}}</script></head><body class="bg-background font-body-md text-on-surface antialiased"><aside class="fixed left-0 top-0 h-full w-72 bg-tertiary text-on-tertiary z-50 flex flex-col justify-between shadow-[0_1px_8px_rgba(0,0,0,0.06)]"><div class="flex flex-col"><div class="h-16 px-space-lg flex items-center gap-space-sm bg-tertiary-container/30"><div class="w-9 h-9 rounded-lg bg-primary-container flex items-center justify-center text-on-primary font-headline-sm font-bold shadow-sm">RP</div><div class="flex flex-col"><span class="font-headline-sm text-title-md tracking-tight text-on-tertiary">RuangPadang</span><span class="font-label-caps text-label-caps text-secondary-fixed-dim uppercase tracking-wider">Portal Mitra Usaha</span></div></div><div class="px-space-md py-space-sm"><div class="px-space-sm py-space-xs mb-space-xs"><span class="font-label-caps text-label-caps text-tertiary-fixed-dim uppercase tracking-wider">Navigasi Kelola</span></div><nav class="flex flex-col gap-1" data-active-classes="bg-primary-container text-on-primary font-title-md shadow-sm rounded-lg"><a class="flex items-center justify-between px-space-md py-2.5 rounded-lg text-tertiary-fixed font-body-md hover:bg-tertiary-container hover:text-on-tertiary transition-all" data-path="ringkasan-overview" href="#"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-[20px]">space_dashboard</span><span>Ringkasan / Overview</span></div></a><a class="flex items-center justify-between px-space-md py-2.5 rounded-lg text-tertiary-fixed font-body-md hover:bg-tertiary-container hover:text-on-tertiary transition-all" data-path="reservasi-dan-meja" href="#"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-[20px]">table_restaurant</span><span>Reservasi &amp; Meja</span></div><span class="px-2 py-0.5 rounded-full bg-secondary-container text-on-secondary-fixed font-label-caps text-label-caps">4</span></a><a class="flex items-center justify-between px-space-md py-2.5 rounded-lg text-tertiary-fixed font-body-md hover:bg-tertiary-container hover:text-on-tertiary transition-all" data-path="manajemen-menu-katalog" href="#"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-[20px]">restaurant_menu</span><span>Manajemen Menu</span></div></a><a class="flex items-center justify-between px-space-md py-2.5 rounded-lg text-tertiary-fixed font-body-md hover:bg-tertiary-container hover:text-on-tertiary transition-all" data-path="penjualan-e-tiket-event" href="#"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-[20px]">confirmation_number</span><span>Tiket &amp; Event</span></div></a><a class="flex items-center justify-between px-space-md py-2.5 rounded-lg text-tertiary-fixed font-body-md hover:bg-tertiary-container hover:text-on-tertiary transition-all" data-path="ulasan-pengunjung" href="#"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-[20px]">reviews</span><span>Ulasan Pengunjung</span></div></a><a class="flex items-center justify-between px-space-md py-2.5 rounded-lg text-tertiary-fixed font-body-md hover:bg-tertiary-container hover:text-on-tertiary transition-all" data-path="laporan-penjualan-rekap" href="#"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-[20px]">payments</span><span>Laporan Penjualan</span></div></a><a class="flex items-center justify-between px-space-md py-2.5 rounded-lg text-tertiary-fixed font-body-md hover:bg-tertiary-container hover:text-on-tertiary transition-all" data-path="pengaturan-gerai" href="#"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-[20px]">storefront</span><span>Pengaturan Gerai</span></div></a></nav></div></div><div class="p-space-md bg-tertiary-container/40 m-space-md rounded-xl flex flex-col gap-space-xs"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-secondary-fixed-dim text-[20px]">verified</span><span class="font-label-lg text-label-md text-on-tertiary">Mitra Kuliner Sah</span></div><p class="font-body-sm text-body-sm text-tertiary-fixed-dim">Terintegrasi dengan Dinas Pariwisata Kota Padang</p></div></aside><div class="pl-72 flex flex-col min-h-screen"><header class="fixed top-0 left-72 right-0 h-16 bg-surface/90 backdrop-blur-xl z-40 shadow-[0_1px_8px_rgba(0,0,0,0.04)] px-space-lg flex items-center justify-between gap-space-md"><div class="flex items-center gap-space-md flex-1 max-w-xl"><div class="relative w-full max-w-md"><span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline text-[20px]">search</span><input class="w-full pl-10 pr-4 py-2 rounded-lg bg-surface-container-low text-on-surface font-body-sm placeholder:text-outline focus:outline-none focus:bg-surface-container-lowest transition-all" placeholder="Cari pesanan, nomor meja, tamu reservasi..." type="search"/></div></div><div class="flex items-center gap-space-md"><div class="hidden md:flex items-center gap-space-xs px-3 py-1.5 rounded-full bg-surface-container-low"><span class="w-2.5 h-2.5 rounded-full bg-secondary-fixed-dim"></span><span class="font-label-md text-label-md text-on-surface">Buka</span><span class="font-body-sm text-body-sm text-outline">•</span><span class="font-body-sm text-body-sm text-on-surface-variant">Menerima Reservasi</span></div><button class="relative p-2 rounded-lg text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface transition-colors" type="button"><span class="material-symbols-outlined text-[22px]">notifications</span><span class="absolute top-1.5 right-1.5 w-2 h-2 rounded-full bg-primary"></span></button><div class="flex items-center gap-space-sm pl-space-sm"><div class="text-right hidden sm:flex flex-col"><span class="font-title-md text-label-lg text-on-surface leading-snug">RM Selamat (Sejak 1949)</span><span class="font-body-sm text-label-md text-on-surface-variant">H. Firdaus Rajo Alam</span></div><div class="w-8 h-8 rounded-full bg-primary flex items-center justify-center shadow-sm"><span class="material-symbols-outlined text-on-primary text-[18px]">person</span></div></div></div></header><main class="relative pt-16 bg-surface flex-1 w-full px-space-lg py-space-lg"><div class="flex flex-col w-full">
<!-- Script for Interactivity -->
<script>
    function switchTab(tabId) {
      document.querySelectorAll('.tab-btn').forEach(btn => {
        btn.classList.remove('bg-primary', 'text-on-primary', 'shadow-sm');
        btn.classList.add('text-on-surface-variant', 'hover:bg-surface-container');
      });
      document.getElementById('btn-' + tabId).classList.add('bg-primary', 'text-on-primary', 'shadow-sm');
      document.getElementById('btn-' + tabId).classList.remove('text-on-surface-variant', 'hover:bg-surface-container');
    }

    function verifyVoucher(event) {
      event.preventDefault();
      const code = document.getElementById('voucher-code-input').value.trim();
      const resultBox = document.getElementById('verification-feedback');
      const textMsg = document.getElementById('feedback-message');

      if (!code) return;
      resultBox.classList.remove('hidden');
      textMsg.innerHTML = '<span class="font-bold">Kode Tiket ' + code + ' Terverifikasi Sah!</span> Paket: Ayam Pop + Teh Talua Special RM Selamat. Subsidi otomatis tercatat ke Bapenda Padang.';
    }

    function toggleScannerModal() {
      const modal = document.getElementById('scanner-modal');
      modal.classList.toggle('hidden');
      modal.classList.toggle('flex');
    }
  </script>
<!-- Breadcrumb & Top Action Header -->
<div class="flex flex-col gap-space-sm mb-space-lg">
<div class="flex items-center gap-space-xs text-body-sm text-on-surface-variant font-body-sm">
<span class="hover:text-primary transition-colors cursor-pointer">Dasbor Mitra</span>
<span class="material-symbols-outlined text-[16px] text-outline">chevron_right</span>
<span class="hover:text-primary transition-colors cursor-pointer">Program Pemkot</span>
<span class="material-symbols-outlined text-[16px] text-outline">chevron_right</span>
<span class="text-primary font-semibold">Tiket &amp; Event</span>
</div>
<div class="flex flex-col lg:flex-row lg:items-center justify-between gap-space-md">
<div class="max-w-3xl">
<div class="flex items-center gap-space-sm mb-1">
<span class="px-2.5 py-0.5 rounded-full bg-secondary-fixed text-on-secondary-fixed font-label-caps text-label-caps uppercase tracking-wider flex items-center gap-1">
<span class="material-symbols-outlined text-[14px]">verified_user</span> Dispar Padang Verified
          </span>
<span class="text-on-surface-variant font-label-caps text-label-caps">• Musim Festival 2025</span>
</div>
<h1 class="font-headline-lg text-headline-lg text-on-surface tracking-tight">Manajemen Tiket &amp; Voucher Event Budaya</h1>
<p class="font-body-md text-body-md text-on-surface-variant mt-1">
          Kelola kuota voucher kuliner pusaka, bundling paket tiket festival Pemkot Padang, serta validasi instan QR kasir untuk pencairan subsidi resmi.
        </p>
</div>
<!-- Action Buttons -->
<div class="flex flex-wrap items-center gap-space-sm">
<button class="px-4 py-2.5 rounded-lg bg-surface-container-high text-on-surface hover:bg-surface-container-highest transition-all flex items-center gap-space-xs font-label-lg text-label-lg shadow-sm" onclick="toggleScannerModal()" type="button">
<span class="material-symbols-outlined text-[20px] text-primary">qr_code_scanner</span>
<span>Validator Kasir POS</span>
</button>
<button class="px-4 py-2.5 rounded-lg bg-surface-container-lowest text-on-surface hover:bg-surface-container transition-all flex items-center gap-space-xs font-label-lg text-label-lg shadow-sm" type="button">
<span class="material-symbols-outlined text-[20px] text-secondary">file_download</span>
<span>Unduh Rekap Klaim</span>
</button>
<button class="px-5 py-2.5 rounded-lg bg-primary text-on-primary hover:bg-primary-container transition-all flex items-center gap-space-xs font-label-lg text-label-lg shadow-sm" type="button">
<span class="material-symbols-outlined text-[20px]">add_circle</span>
<span>Ikuti Program Baru</span>
</button>
</div>
</div>
</div>
<!-- 4 Ringkasan Metrik / Key Metrics Cards -->
<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-space-md mb-space-lg">
<!-- Card 1: Total Voucher Terjual -->
<div class="p-space-lg rounded-xl bg-surface-container-lowest shadow-sm flex flex-col justify-between relative overflow-hidden group">
<div class="absolute -right-4 -top-4 w-24 h-24 rounded-full bg-primary/5 group-hover:scale-110 transition-transform pointer-events-none"></div>
<div class="flex items-center justify-between mb-space-sm">
<span class="font-label-caps text-label-caps uppercase text-on-surface-variant tracking-wider">Total Voucher Bundling</span>
<div class="w-10 h-10 rounded-lg bg-primary-fixed flex items-center justify-center text-on-primary-fixed">
<span class="material-symbols-outlined text-[22px]">confirmation_number</span>
</div>
</div>
<div>
<div class="flex items-baseline gap-2">
<span class="font-headline-lg text-headline-lg text-on-surface tracking-tight">420</span>
<span class="font-label-md text-label-md text-secondary-fixed-variant bg-secondary-fixed/50 px-2 py-0.5 rounded-full font-bold">+18.5% mo/mo</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-1">Dari 450 kuota total yang dialokasikan RM Selamat</p>
</div>
<div class="mt-space-md pt-space-xs flex items-center gap-1.5 text-body-sm text-on-surface-variant">
<span class="w-2 h-2 rounded-full bg-primary"></span>
<span>Tersebar di 2 festival resmi Pemkot</span>
</div>
</div>
<!-- Card 2: Voucher Terklaim / Digunakan -->
<div class="p-space-lg rounded-xl bg-surface-container-lowest shadow-sm flex flex-col justify-between relative overflow-hidden group">
<div class="absolute -right-4 -top-4 w-24 h-24 rounded-full bg-secondary/5 group-hover:scale-110 transition-transform pointer-events-none"></div>
<div class="flex items-center justify-between mb-space-sm">
<span class="font-label-caps text-label-caps uppercase text-on-surface-variant tracking-wider">Klaim Redemptions</span>
<div class="w-10 h-10 rounded-lg bg-secondary-fixed flex items-center justify-center text-on-secondary-fixed">
<span class="material-symbols-outlined text-[22px]">restaurant</span>
</div>
</div>
<div>
<div class="flex items-baseline gap-2">
<span class="font-headline-lg text-headline-lg text-on-surface tracking-tight">312</span>
<span class="font-label-md text-label-md text-on-surface-variant bg-surface-container px-2 py-0.5 rounded-full">74.2% Rate</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-1">Hidangan pusaka dinikmati langsung di gerai</p>
</div>
<!-- Mini Progress Meter -->
<div class="mt-space-md pt-space-xs flex flex-col gap-1">
<div class="w-full bg-surface-container rounded-full h-2 overflow-hidden">
<div class="bg-secondary-fixed-dim h-full rounded-full" style="width: 74.2%"></div>
</div>
<span class="font-label-caps text-label-caps text-on-surface-variant">108 voucher sisa belum dicairkan</span>
</div>
</div>
<!-- Card 3: Nilai Klaim Subsidi -->
<div class="p-space-lg rounded-xl bg-surface-container-lowest shadow-sm flex flex-col justify-between relative overflow-hidden group">
<div class="absolute -right-4 -top-4 w-24 h-24 rounded-full bg-primary-container/5 group-hover:scale-110 transition-transform pointer-events-none"></div>
<div class="flex items-center justify-between mb-space-sm">
<span class="font-label-caps text-label-caps uppercase text-on-surface-variant tracking-wider">Nilai Subsidi Pemkot</span>
<div class="w-10 h-10 rounded-lg bg-surface-container-high flex items-center justify-center text-primary">
<span class="material-symbols-outlined text-[22px]">account_balance_wallet</span>
</div>
</div>
<div>
<div class="flex items-baseline gap-1">
<span class="font-headline-md text-headline-md text-primary font-bold">Rp 15.600.000</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-1">Status: Siap Pencairan (Settlement H+2 Event)</p>
</div>
<div class="mt-space-md pt-space-xs flex items-center gap-1.5 text-body-sm text-primary font-medium">
<span class="material-symbols-outlined text-[16px]">check_circle</span>
<span>Rekening Giro Nagari Padang Siap</span>
</div>
</div>
<!-- Card 4: Event Aktif -->
<div class="p-space-lg rounded-xl bg-surface-container-lowest shadow-sm flex flex-col justify-between relative overflow-hidden group">
<div class="absolute -right-4 -top-4 w-24 h-24 rounded-full bg-tertiary/5 group-hover:scale-110 transition-transform pointer-events-none"></div>
<div class="flex items-center justify-between mb-space-sm">
<span class="font-label-caps text-label-caps uppercase text-on-surface-variant tracking-wider">Program Aktif Diikuti</span>
<div class="w-10 h-10 rounded-lg bg-surface-container-low flex items-center justify-center text-on-surface">
<span class="material-symbols-outlined text-[22px]">festival</span>
</div>
</div>
<div>
<div class="flex items-baseline gap-2">
<span class="font-headline-lg text-headline-lg text-on-surface tracking-tight">2</span>
<span class="font-label-md text-label-md text-on-tertiary bg-tertiary px-2 py-0.5 rounded-full">Event Prioritas</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-1">Festival Siti Nurbaya &amp; Padang Dragon Boat</p>
</div>
<div class="mt-space-md pt-space-xs flex items-center justify-between text-body-sm">
<span class="text-on-surface-variant">Batch Berikutnya:</span>
<span class="font-label-md text-label-md text-primary font-bold">Serak Gulo 2025</span>
</div>
</div>
</div>
<!-- Validasi Cepat Voucher QR Pengunjung (Cashier Quick Terminal) -->
<div class="rounded-xl bg-surface-container-lowest shadow-sm p-space-lg mb-space-lg relative overflow-hidden">
<div class="flex flex-col lg:flex-row items-start lg:items-center justify-between gap-space-lg">
<div class="flex items-center gap-space-md max-w-lg">
<div class="w-14 h-14 rounded-xl bg-primary flex-shrink-0 flex items-center justify-center text-on-primary shadow-sm">
<span class="material-symbols-outlined text-[32px]">qr_code_scanner</span>
</div>
<div>
<div class="flex items-center gap-2">
<h2 class="font-title-md text-title-md text-on-surface">Validator Kasir Cepat</h2>
<span class="px-2 py-0.5 rounded-full bg-surface-container-high text-primary font-label-caps text-label-caps font-bold">Live POS</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-0.5">
            Gunakan kamera kasir atau ketik kode 12 digit dari e-tiket pengunjung untuk validasi porsi menu bundling.
          </p>
</div>
</div>
<!-- Quick Input Form -->
<form class="w-full lg:max-w-2xl flex flex-col sm:flex-row gap-space-sm" onsubmit="verifyVoucher(event)">
<div class="relative flex-1">
<span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-outline text-[20px]">pin</span>
<input class="w-full pl-11 pr-4 py-3 rounded-lg bg-surface-container-low text-on-surface font-title-md text-title-md placeholder:text-outline focus:outline-none focus:bg-surface-container-lowest shadow-inner uppercase tracking-wider" id="voucher-code-input" placeholder="Masukkan ID Tiket (Contoh: RP-EVT-SNF-8821)..." type="text" value="RP-EVT-SNF-8821"/>
</div>
<button class="px-6 py-3 rounded-lg bg-primary text-on-primary font-label-lg text-label-lg hover:bg-primary-container transition-all flex items-center justify-center gap-space-xs shadow-sm flex-shrink-0" type="submit">
<span class="material-symbols-outlined text-[20px]">check_circle</span>
<span>Verifikasi &amp; Klaim Hidangan</span>
</button>
</form>
</div>
<!-- Dynamic Feedback Banner -->
<div class="mt-space-md p-space-md rounded-lg bg-surface-container-low flex items-start gap-space-sm animate-fade-in" id="verification-feedback">
<span class="material-symbols-outlined text-primary text-[22px] flex-shrink-0">verified</span>
<div class="flex-1">
<p class="font-body-sm text-body-sm text-on-surface" id="feedback-message">
<span class="font-bold">Kode Tiket RP-EVT-SNF-8821 Terverifikasi Sah!</span> Paket VIP: Gulai Otak &amp; Rendang Pusaka + Es Tebak. Wisatawan atas nama <span class="font-semibold">Bpk. Kurnia Ilahi</span>. Subsidi Bapenda Rp 50.000 tercatat.
        </p>
</div>
<button class="text-on-surface-variant hover:text-on-surface" onclick="document.getElementById('verification-feedback').classList.add('hidden')" type="button">
<span class="material-symbols-outlined text-[18px]">close</span>
</button>
</div>
</div>
<!-- Section 4: Program Bundling & Kerjasama Event Berjalan -->
<div class="flex flex-col gap-space-md mb-space-lg">
<div class="flex items-center justify-between">
<div>
<h2 class="font-headline-md text-headline-md text-on-surface">Program Bundling Event Resmi</h2>
<p class="font-body-sm text-body-sm text-on-surface-variant">Kerjasama aktif bersama Dinas Pariwisata &amp; Kebudayaan Kota Padang</p>
</div>
<div class="flex items-center gap-1 bg-surface-container-low p-1 rounded-lg">
<button class="tab-btn px-3 py-1.5 rounded font-label-md text-label-md bg-primary text-on-primary shadow-sm transition-all" id="btn-semua" onclick="switchTab('semua')">Semua Program (2)</button>
<button class="tab-btn px-3 py-1.5 rounded font-label-md text-label-md text-on-surface-variant hover:bg-surface-container transition-all" id="btn-aktif" onclick="switchTab('aktif')">Berjalan</button>
<button class="tab-btn px-3 py-1.5 rounded font-label-md text-label-md text-on-surface-variant hover:bg-surface-container transition-all" id="btn-mendatang" onclick="switchTab('mendatang')">Selesai / Arsip</button>
</div>
</div>
<!-- 2 Bento Featured Event Cards -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-space-lg">
<!-- Card 1: Festival Siti Nurbaya 2025 -->
<div class="rounded-xl bg-surface-container-lowest shadow-sm overflow-hidden flex flex-col justify-between">
<!-- Event Top Image + Banner -->
<div class="relative h-48 w-full bg-cover bg-center" data-alt="Vibrant cultural Padang West Sumatra festival Siti Nurbaya with traditional Minangkabau attire gonjong stage lighting dramatic evening ambiance warm golden culinary presentation" style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuBOhVCsZXC8BFkAy5RtrImFogzuOB1PMnpdSSmBtU12ikdMg8j4nrQ3fU5rA8qTtDoeqSW7WbLptVNH4Ue-O1edkBKLnK0vuf_vmanSqNRjo0hqvXlwlLo6ERpr8CheMA9tTxAusGiRh6gYh9jhIaU3rXVDQoqsY6H-fZvXlVo6KsNfqb-LQq_984_AFbdWy189KE6LDdPOHN77Um1t2o5ZPD0Yy4or5KHvlZCnXBjB')">
<div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/30 to-transparent"></div>
<div class="absolute top-4 left-4">
<span class="px-3 py-1 rounded-full bg-primary text-on-primary font-label-caps text-label-caps tracking-wider uppercase font-bold shadow-md">
              Festival Tahunan Prioritas
            </span>
</div>
<div class="absolute top-4 right-4">
<span class="px-3 py-1 rounded-full bg-secondary-container text-on-secondary-container font-label-caps text-label-caps font-bold">
              18 - 20 Juli 2025
            </span>
</div>
<div class="absolute bottom-4 left-4 right-4 text-surface-bright">
<span class="font-label-caps text-label-caps uppercase text-secondary-fixed-dim tracking-wider font-semibold">Bundling Kuliner Restoran #1</span>
<h3 class="font-headline-sm text-headline-sm text-surface-bright">Festival Siti Nurbaya 2025</h3>
<p class="font-body-sm text-body-sm text-tertiary-fixed opacity-90">Kawasan Batang Arau &amp; Jembatan Siti Nurbaya, Kota Padang</p>
</div>
</div>
<!-- Event Body Details -->
<div class="p-space-lg flex-1 flex flex-col justify-between">
<div class="flex flex-col gap-space-sm">
<div class="flex items-center justify-between pb-space-xs">
<span class="font-label-lg text-label-lg text-on-surface font-bold">Paket: Makan Rendang Pusaka + Tiket Masuk VIP</span>
<span class="font-label-caps text-label-caps px-2.5 py-1 rounded-full bg-surface-container-high text-primary font-bold">Aktif &amp; Terbuka</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant">
              Tamu pemegang tiket VIP festival berhak menukar 1 set lengkap Rendang Pusaka Daging Hitam khas RM Selamat, Es Tebak Limau Manis, serta akses tribun parade kapal hias Batang Arau.
            </p>
<!-- Quota Bar -->
<div class="p-space-md rounded-lg bg-surface-container-low mt-space-xs">
<div class="flex items-center justify-between text-label-md font-label-md mb-1.5">
<span class="text-on-surface-variant">Alokasi Kuota Mitra</span>
<span class="text-on-surface font-bold">198 / 250 Voucher Terpakai (79%)</span>
</div>
<div class="w-full bg-surface-container-high rounded-full h-2.5 overflow-hidden">
<div class="bg-primary h-full rounded-full transition-all duration-500" style="width: 79.2%"></div>
</div>
<div class="flex items-center justify-between text-body-sm font-body-sm mt-2 text-on-surface-variant">
<span>Nilai per Voucher: <strong>Rp 50.000</strong></span>
<span class="text-primary font-semibold">Subsidi Cair: Rp 9.900.000</span>
</div>
</div>
</div>
<!-- Bottom CTAs -->
<div class="mt-space-lg pt-space-sm flex items-center justify-end gap-space-sm">
<button class="px-4 py-2 rounded-lg bg-surface-container text-on-surface hover:bg-surface-container-high font-label-md text-label-md transition-colors" type="button">
              Atur Menu Paket
            </button>
<button class="px-4 py-2 rounded-lg bg-primary text-on-primary hover:bg-primary-container font-label-md text-label-md shadow-sm transition-colors flex items-center gap-1" type="button">
<span>Detail Bundling</span>
<span class="material-symbols-outlined text-[16px]">arrow_forward</span>
</button>
</div>
</div>
</div>
<!-- Card 2: Padang International Dragon Boat 2025 -->
<div class="rounded-xl bg-surface-container-lowest shadow-sm overflow-hidden flex flex-col justify-between">
<!-- Event Top Image + Banner -->
<div class="relative h-48 w-full bg-cover bg-center" data-alt="Padang International Dragon Boat racing event scenic marine competition river backdrop rowing teams vibrant water splash sports event sunny daylight Padang Sumatra" style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuDLzLvu73Yaf5rb3A-ZTZF25BoOF8Nq5xHmP3oiC78vEhM_3Yt3uCsN30vT-fBSa1HGb24-yfV3c2WwjVY_6dno2_HEnhAHlcRKngk6reSMzGkj2m2vZsoR6ox2FNyuYTnQlhH1fDASpuBXp8ficnDD82Dl5S-RpqMsmSssE80-RiYeUBhg_2dUiNXSatgctY7sbMPHtdh-Qrqzdf8MCwsNBgXDaRrxqORI91YSOiUB')">
<div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/30 to-transparent"></div>
<div class="absolute top-4 left-4">
<span class="px-3 py-1 rounded-full bg-secondary text-on-secondary font-label-caps text-label-caps tracking-wider uppercase font-bold shadow-md">
              Sport Tourism Internasional
            </span>
</div>
<div class="absolute top-4 right-4">
<span class="px-3 py-1 rounded-full bg-surface-container-lowest/90 text-on-surface font-label-caps text-label-caps font-bold">
              1 - 3 Agustus 2025
            </span>
</div>
<div class="absolute bottom-4 left-4 right-4 text-surface-bright">
<span class="font-label-caps text-label-caps uppercase text-secondary-fixed-dim tracking-wider font-semibold">Catering &amp; Hospitality Resmi</span>
<h3 class="font-headline-sm text-headline-sm text-surface-bright">Padang International Dragon Boat 2025</h3>
<p class="font-body-sm text-body-sm text-tertiary-fixed opacity-90">Banjir Kanal GOR H. Agus Salim &amp; Muaro Paninggahan</p>
</div>
</div>
<!-- Event Body Details -->
<div class="p-space-lg flex-1 flex flex-col justify-between">
<div class="flex flex-col gap-space-sm">
<div class="flex items-center justify-between pb-space-xs">
<span class="font-label-lg text-label-lg text-on-surface font-bold">Paket: Voucher Konsumsi Atlet &amp; Official Rp 50.000</span>
<span class="font-label-caps text-label-caps px-2.5 py-1 rounded-full bg-surface-container text-on-surface-variant font-bold">Kuota Terpenuhi</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant">
              Voucher makan bergizi tinggi bagi kontingen atlet dayung antar-provinsi dan mancanegara. Dispar memberikan garansi pembayaran langsung per batch 50 voucher.
            </p>
<!-- Quota Bar -->
<div class="p-space-md rounded-lg bg-surface-container-low mt-space-xs">
<div class="flex items-center justify-between text-label-md font-label-md mb-1.5">
<span class="text-on-surface-variant">Alokasi Kuota Mitra</span>
<span class="text-on-surface font-bold">114 / 200 Voucher Terpakai (57%)</span>
</div>
<div class="w-full bg-surface-container-high rounded-full h-2.5 overflow-hidden">
<div class="bg-secondary h-full rounded-full transition-all duration-500" style="width: 57%"></div>
</div>
<div class="flex items-center justify-between text-body-sm font-body-sm mt-2 text-on-surface-variant">
<span>Nilai per Voucher: <strong>Rp 50.000</strong></span>
<span class="text-secondary font-semibold">Subsidi Cair: Rp 5.700.000</span>
</div>
</div>
</div>
<!-- Bottom CTAs -->
<div class="mt-space-lg pt-space-sm flex items-center justify-end gap-space-sm">
<button class="px-4 py-2 rounded-lg bg-surface-container text-on-surface hover:bg-surface-container-high font-label-md text-label-md transition-colors" type="button">
              Data Kontingen
            </button>
<button class="px-4 py-2 rounded-lg bg-primary text-on-primary hover:bg-primary-container font-label-md text-label-md shadow-sm transition-colors flex items-center gap-1" type="button">
<span>Detail Penukaran</span>
<span class="material-symbols-outlined text-[16px]">arrow_forward</span>
</button>
</div>
</div>
</div>
</div>
</div>
<!-- Section 5: Riwayat Penukaran / Redemptions Voucher Terkini -->
<div class="rounded-xl bg-surface-container-lowest shadow-sm p-space-lg">
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-space-sm mb-space-md">
<div>
<h2 class="font-headline-sm text-headline-sm text-on-surface">Riwayat Penukaran Voucher Terkini</h2>
<p class="font-body-sm text-body-sm text-on-surface-variant">Data real-time klaim hidangan di kasir RM Selamat hari ini</p>
</div>
<div class="flex items-center gap-space-xs">
<div class="relative">
<span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline text-[18px]">filter_list</span>
<select class="pl-9 pr-8 py-2 rounded-lg bg-surface-container-low text-on-surface font-label-md text-label-md appearance-none focus:outline-none">
<option>Semua Event</option>
<option>Festival Siti Nurbaya</option>
<option>Padang Dragon Boat</option>
</select>
<span class="material-symbols-outlined absolute right-2.5 top-1/2 -translate-y-1/2 text-outline text-[16px] pointer-events-none">expand_more</span>
</div>
<button class="p-2 rounded-lg bg-surface-container-low text-on-surface hover:bg-surface-container transition-colors" title="Muat Ulang" type="button">
<span class="material-symbols-outlined text-[20px]">refresh</span>
</button>
</div>
</div>
<!-- Data Table Container -->
<div class="overflow-x-auto">
<table class="w-full text-left">
<thead>
<tr class="bg-surface-container-low text-on-surface-variant font-label-caps text-label-caps uppercase tracking-wider">
<th class="px-4 py-3 rounded-l-lg">ID Tiket / Voucher</th>
<th class="px-4 py-3">Waktu Penukaran</th>
<th class="px-4 py-3">Nama Wisatawan / Tamu</th>
<th class="px-4 py-3">Program Event</th>
<th class="px-4 py-3">Menu / Paket Klaim</th>
<th class="px-4 py-3 text-right">Subsidi Pemkot</th>
<th class="px-4 py-3 text-center rounded-r-lg">Status Validasi</th>
</tr>
</thead>
<tbody class="divide-y divide-surface-container font-body-sm text-body-sm text-on-surface">
<!-- Row 1 -->
<tr class="hover:bg-surface-container-low/50 transition-colors">
<td class="px-4 py-3.5 font-label-md text-label-md text-primary font-bold">
              RP-EVT-SNF-8821
            </td>
<td class="px-4 py-3.5 text-on-surface-variant">
              Hari ini, 13:42 WIB
            </td>
<td class="px-4 py-3.5 font-semibold text-on-surface">
              Bpk. Kurnia Ilahi
              <span class="block text-[11px] text-on-surface-variant font-normal">Domisili: Bandung (Wisatawan VIP)</span>
</td>
<td class="px-4 py-3.5">
<span class="px-2 py-0.5 rounded-full bg-primary-fixed text-on-primary-fixed font-label-caps text-label-caps font-semibold">Festival Siti Nurbaya</span>
</td>
<td class="px-4 py-3.5">
              Paket Ayam Pop + Es Teh Talua Spesial
            </td>
<td class="px-4 py-3.5 text-right font-semibold text-primary">
              Rp 50.000
            </td>
<td class="px-4 py-3.5 text-center">
<span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-surface-container-high text-on-surface font-label-caps text-label-caps font-bold">
<span class="w-1.5 h-1.5 rounded-full bg-secondary"></span> Sah / Terklaim
              </span>
</td>
</tr>
<!-- Row 2 -->
<tr class="hover:bg-surface-container-low/50 transition-colors">
<td class="px-4 py-3.5 font-label-md text-label-md text-primary font-bold">
              RP-EVT-PDB-0429
            </td>
<td class="px-4 py-3.5 text-on-surface-variant">
              Hari ini, 12:15 WIB
            </td>
<td class="px-4 py-3.5 font-semibold text-on-surface">
              Sdr. Kevin Sanjaya
              <span class="block text-[11px] text-on-surface-variant font-normal">Kontingen Dayung Riau</span>
</td>
<td class="px-4 py-3.5">
<span class="px-2 py-0.5 rounded-full bg-secondary-fixed text-on-secondary-fixed font-label-caps text-label-caps font-semibold">Padang Dragon Boat</span>
</td>
<td class="px-4 py-3.5">
              Voucher Makan Atlet (Gulai Kikil + Nasi Tambah)
            </td>
<td class="px-4 py-3.5 text-right font-semibold text-primary">
              Rp 50.000
            </td>
<td class="px-4 py-3.5 text-center">
<span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-surface-container-high text-on-surface font-label-caps text-label-caps font-bold">
<span class="w-1.5 h-1.5 rounded-full bg-secondary"></span> Sah / Terklaim
              </span>
</td>
</tr>
<!-- Row 3 -->
<tr class="hover:bg-surface-container-low/50 transition-colors">
<td class="px-4 py-3.5 font-label-md text-label-md text-primary font-bold">
              RP-EVT-SNF-8819
            </td>
<td class="px-4 py-3.5 text-on-surface-variant">
              Hari ini, 11:50 WIB
            </td>
<td class="px-4 py-3.5 font-semibold text-on-surface">
              Ibu Nurul Halimah
              <span class="block text-[11px] text-on-surface-variant font-normal">Domisili: Bukittinggi (Rombongan)</span>
</td>
<td class="px-4 py-3.5">
<span class="px-2 py-0.5 rounded-full bg-primary-fixed text-on-primary-fixed font-label-caps text-label-caps font-semibold">Festival Siti Nurbaya</span>
</td>
<td class="px-4 py-3.5">
              Paket Rendang Daging Sapi + Jus Pinang Muda
            </td>
<td class="px-4 py-3.5 text-right font-semibold text-primary">
              Rp 50.000
            </td>
<td class="px-4 py-3.5 text-center">
<span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-surface-container-high text-on-surface font-label-caps text-label-caps font-bold">
<span class="w-1.5 h-1.5 rounded-full bg-secondary"></span> Sah / Terklaim
              </span>
</td>
</tr>
<!-- Row 4 -->
<tr class="hover:bg-surface-container-low/50 transition-colors">
<td class="px-4 py-3.5 font-label-md text-label-md text-primary font-bold">
              RP-EVT-PDB-0418
            </td>
<td class="px-4 py-3.5 text-on-surface-variant">
              Kemarin, 19:30 WIB
            </td>
<td class="px-4 py-3.5 font-semibold text-on-surface">
              Tuan David Lee
              <span class="block text-[11px] text-on-surface-variant font-normal">Official Delegasi Singapura</span>
</td>
<td class="px-4 py-3.5">
<span class="px-2 py-0.5 rounded-full bg-secondary-fixed text-on-secondary-fixed font-label-caps text-label-caps font-semibold">Padang Dragon Boat</span>
</td>
<td class="px-4 py-3.5">
              Voucher Makan Hospitality (Dendeng Batokok)
            </td>
<td class="px-4 py-3.5 text-right font-semibold text-primary">
              Rp 50.000
            </td>
<td class="px-4 py-3.5 text-center">
<span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-surface-container text-on-surface-variant font-label-caps text-label-caps font-bold">
<span class="w-1.5 h-1.5 rounded-full bg-outline"></span> Settlement Cair
              </span>
</td>
</tr>
</tbody>
</table>
</div>
<!-- Table Pagination -->
<div class="mt-space-md pt-space-sm flex flex-col sm:flex-row items-center justify-between gap-space-sm">
<span class="font-body-sm text-body-sm text-on-surface-variant">Menampilkan 4 dari 312 transaksi penukaran voucher</span>
<div class="flex items-center gap-1">
<button class="px-3 py-1.5 rounded-lg bg-surface-container text-on-surface hover:bg-surface-container-high font-label-md text-label-md disabled:opacity-40" disabled="">Sebelumnya</button>
<button class="px-3 py-1.5 rounded-lg bg-primary text-on-primary font-label-md text-label-md">1</button>
<button class="px-3 py-1.5 rounded-lg bg-surface-container text-on-surface hover:bg-surface-container-high font-label-md text-label-md">2</button>
<button class="px-3 py-1.5 rounded-lg bg-surface-container text-on-surface hover:bg-surface-container-high font-label-md text-label-md">3</button>
<button class="px-3 py-1.5 rounded-lg bg-surface-container text-on-surface hover:bg-surface-container-high font-label-md text-label-md">Selanjutnya</button>
</div>
</div>
</div>
<!-- Interactive Camera QR Scanner Modal Overlay -->
<div class="fixed inset-0 bg-inverse-surface/60 backdrop-blur-sm z-50 hidden items-center justify-center p-space-md" id="scanner-modal">
<div class="bg-surface-container-lowest rounded-xl max-w-md w-full p-space-lg shadow-xl relative">
<div class="flex items-center justify-between mb-space-md">
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-primary text-[24px]">qr_code_scanner</span>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Kamera Validator Kasir</h3>
</div>
<button class="text-on-surface-variant hover:text-on-surface" onclick="toggleScannerModal()" type="button">
<span class="material-symbols-outlined text-[20px]">close</span>
</button>
</div>
<!-- Simulated Viewfinder -->
<div class="relative w-full aspect-square bg-inverse-surface rounded-xl overflow-hidden flex flex-col items-center justify-center p-6">
<div class="absolute inset-8 border-2 border-dashed border-secondary-fixed-dim/80 rounded-lg pointer-events-none animate-pulse"></div>
<div class="w-16 h-16 rounded-full bg-surface/20 flex items-center justify-center text-on-primary mb-2">
<span class="material-symbols-outlined text-[32px]">videocam</span>
</div>
<span class="font-label-md text-label-md text-on-tertiary text-center">Arahkan Kode QR Pengunjung ke Dalam Kotak Fokus</span>
<span class="font-label-caps text-label-caps text-secondary-fixed-dim uppercase tracking-wider mt-2">Sensor POS Aktif</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-space-md text-center">
        Kompatibel dengan kamera barcode USB &amp; webcam tablet kasir RuangPadang.
      </p>
<div class="mt-space-lg flex gap-space-sm">
<button class="w-full py-2.5 rounded-lg bg-surface-container text-on-surface font-label-md text-label-md hover:bg-surface-container-high transition-colors" onclick="toggleScannerModal()" type="button">
          Batal
        </button>
<button class="w-full py-2.5 rounded-lg bg-primary text-on-primary font-label-md text-label-md hover:bg-primary-container transition-colors shadow-sm" onclick="toggleScannerModal(); document.getElementById('verification-feedback').classList.remove('hidden')" type="button">
          Simulasi Scan Berhasil
        </button>
</div>
</div>
</div>
</div></main></div></body></html>
    <div class="mt-6">
        {{ $events->links() }}
    </div>
@endsection
