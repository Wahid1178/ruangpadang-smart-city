@extends('layouts.dashboard')

@section('title', 'Kelola Pesanan & Reservasi')

@section('content')
    <div class="mb-6">
        <h1 class="font-jakarta font-bold text-[24px]">Kelola Pesanan & Reservasi</h1>
        <p class="text-[#64748B] text-sm mt-1">Pantau dan perbarui status pesanan pelanggan secara real-time.</p>
    </div>

    <!DOCTYPE html>

<html lang="id"><head><meta charset="utf-8"/><meta content="width=device-width, initial-scale=1.0" name="viewport"/><meta content="web_dashboard" name="shell-type"/><link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet"/><link href="https://fonts.googleapis.com" rel="preconnect"/><link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/><link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&amp;family=Plus+Jakarta+Sans:wght@600;700;800&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/><style>@layer base{html,body{margin:0;padding:0;}body{overscroll-behavior:none;}main>:first-child{margin-top:0!important;}main>:last-child{margin-bottom:0!important;}}::-webkit-scrollbar{display:none;}</style><script src="https://cdn.tailwindcss.com"></script><script id="tailwind-config">tailwind.config={darkMode:"class",theme:{extend:{colors:{"error-container":"#ffdad6","surface-container-highest":"#e2e3e0","on-primary-fixed-variant":"#881c24","secondary":"#795900","tertiary-fixed":"#e1e2e6","primary-container":"#8b1e26","surface-bright":"#f9f9f6","on-tertiary-container":"#b6b8bc","surface-tint":"#a93539","inverse-primary":"#ffb3b1","primary":"#6b0212","on-background":"#1a1c1b","on-primary-container":"#ff9d9b","surface-variant":"#e2e3e0","on-secondary-container":"#715300","primary-fixed-dim":"#ffb3b1","surface-container-high":"#e8e8e5","on-secondary-fixed":"#261a00","surface-dim":"#dadad7","surface-container-low":"#f4f4f1","inverse-surface":"#2f312f","on-error-container":"#93000a","on-primary":"#ffffff","on-error":"#ffffff","on-surface-variant":"#574140","on-tertiary-fixed":"#191c1f","primary-fixed":"#ffdad8","on-primary-fixed":"#410007","secondary-fixed-dim":"#f6be39","tertiary-fixed-dim":"#c5c6ca","surface-container":"#eeeeeb","on-secondary-fixed-variant":"#5c4300","surface":"#f9f9f6","on-tertiary":"#ffffff","on-secondary":"#ffffff","on-tertiary-fixed-variant":"#44474a","secondary-container":"#ffc641","tertiary-container":"#46494c","outline-variant":"#debfbe","inverse-on-surface":"#f1f1ee","tertiary":"#303336","outline":"#8b7170","secondary-fixed":"#ffdfa0","error":"#ba1a1a","on-surface":"#1a1c1b","background":"#f9f9f6","surface-container-lowest":"#ffffff"},borderRadius:{"DEFAULT":"0.25rem","lg":"0.5rem","xl":"0.75rem","full":"9999px"},spacing:{"space-md":"1rem","margin":"2rem","space-xs":"0.25rem","space-sm":"0.5rem","gutter":"1.5rem","space-lg":"1.5rem","margin-mobile":"1rem","gutter-mobile":"1rem","space-xl":"2.5rem"},fontFamily:{"body-sm":["Inter"],"label-caps":["Plus Jakarta Sans"],"headline-lg":["Plus Jakarta Sans"],"label-md":["Plus Jakarta Sans"],"label-lg":["Plus Jakarta Sans"],"headline-xl":["Plus Jakarta Sans"],"headline-xl-mobile":["Plus Jakarta Sans"],"body-lg":["Inter"],"title-md":["Plus Jakarta Sans"],"body-md":["Inter"],"display-hero":["Plus Jakarta Sans"],"headline-sm":["Plus Jakarta Sans"],"headline-md":["Plus Jakarta Sans"],"headline-lg-mobile":["Plus Jakarta Sans"],"display-hero-mobile":["Plus Jakarta Sans"]},fontSize:{"body-sm":["13px",{"lineHeight":"20px","fontWeight":"400"}],"label-caps":["11px",{"lineHeight":"16px","fontWeight":"700"}],"headline-lg":["32px",{"lineHeight":"40px","fontWeight":"700"}],"label-md":["12px",{"lineHeight":"16px","fontWeight":"600"}],"label-lg":["14px",{"lineHeight":"20px","fontWeight":"600"}],"headline-xl":["40px",{"lineHeight":"48px","fontWeight":"700"}],"headline-xl-mobile":["30px",{"lineHeight":"38px","fontWeight":"700"}],"body-lg":["18px",{"lineHeight":"28px","fontWeight":"400"}],"title-md":["16px",{"lineHeight":"24px","fontWeight":"600"}],"body-md":["15px",{"lineHeight":"24px","fontWeight":"400"}],"display-hero":["56px",{"lineHeight":"64px","fontWeight":"800"}],"headline-sm":["20px",{"lineHeight":"28px","fontWeight":"600"}],"headline-md":["24px",{"lineHeight":"32px","fontWeight":"600"}],"headline-lg-mobile":["24px",{"lineHeight":"32px","fontWeight":"700"}],"display-hero-mobile":["36px",{"lineHeight":"44px","fontWeight":"800"}]}}}}</script></head><body class="bg-background font-body-md text-on-surface antialiased"><aside class="fixed left-0 top-0 h-full w-72 bg-tertiary text-on-tertiary z-50 flex flex-col justify-between shadow-[0_1px_8px_rgba(0,0,0,0.06)]"><div class="flex flex-col"><div class="h-16 px-space-lg flex items-center gap-space-sm bg-tertiary-container/30"><div class="w-9 h-9 rounded-lg bg-primary-container flex items-center justify-center text-on-primary font-headline-sm font-bold shadow-sm">RP</div><div class="flex flex-col"><span class="font-headline-sm text-title-md tracking-tight text-on-tertiary">RuangPadang</span><span class="font-label-caps text-label-caps text-secondary-fixed-dim uppercase tracking-wider">Portal Mitra Usaha</span></div></div><div class="px-space-md py-space-sm"><div class="px-space-sm py-space-xs mb-space-xs"><span class="font-label-caps text-label-caps text-tertiary-fixed-dim uppercase tracking-wider">Navigasi Kelola</span></div><nav class="flex flex-col gap-1" data-active-classes="bg-primary-container text-on-primary font-title-md shadow-sm rounded-lg"><a class="flex items-center justify-between px-space-md py-2.5 rounded-lg text-tertiary-fixed font-body-md hover:bg-tertiary-container hover:text-on-tertiary transition-all" data-path="ringkasan-overview" href="#"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-[20px]">space_dashboard</span><span>Ringkasan / Overview</span></div></a><a class="flex items-center justify-between px-space-md py-2.5 rounded-lg text-tertiary-fixed font-body-md hover:bg-tertiary-container hover:text-on-tertiary transition-all" data-path="reservasi-dan-meja" href="#"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-[20px]">table_restaurant</span><span>Reservasi &amp; Meja</span></div><span class="px-2 py-0.5 rounded-full bg-secondary-container text-on-secondary-fixed font-label-caps text-label-caps">4</span></a><a class="flex items-center justify-between px-space-md py-2.5 rounded-lg text-tertiary-fixed font-body-md hover:bg-tertiary-container hover:text-on-tertiary transition-all" data-path="manajemen-menu-katalog" href="#"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-[20px]">restaurant_menu</span><span>Manajemen Menu</span></div></a><a class="flex items-center justify-between px-space-md py-2.5 rounded-lg text-tertiary-fixed font-body-md hover:bg-tertiary-container hover:text-on-tertiary transition-all" data-path="penjualan-e-tiket-event" href="#"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-[20px]">confirmation_number</span><span>Tiket &amp; Event</span></div></a><a class="flex items-center justify-between px-space-md py-2.5 rounded-lg text-tertiary-fixed font-body-md hover:bg-tertiary-container hover:text-on-tertiary transition-all" data-path="ulasan-pengunjung" href="#"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-[20px]">reviews</span><span>Ulasan Pengunjung</span></div></a><a class="flex items-center justify-between px-space-md py-2.5 rounded-lg text-tertiary-fixed font-body-md hover:bg-tertiary-container hover:text-on-tertiary transition-all" data-path="laporan-penjualan-rekap" href="#"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-[20px]">payments</span><span>Laporan Penjualan</span></div></a><a class="flex items-center justify-between px-space-md py-2.5 rounded-lg text-tertiary-fixed font-body-md hover:bg-tertiary-container hover:text-on-tertiary transition-all" data-path="pengaturan-gerai" href="#"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-[20px]">storefront</span><span>Pengaturan Gerai</span></div></a></nav></div></div><div class="p-space-md bg-tertiary-container/40 m-space-md rounded-xl flex flex-col gap-space-xs"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-secondary-fixed-dim text-[20px]">verified</span><span class="font-label-lg text-label-md text-on-tertiary">Mitra Kuliner Sah</span></div><p class="font-body-sm text-body-sm text-tertiary-fixed-dim">Terintegrasi dengan Dinas Pariwisata Kota Padang</p></div></aside><div class="pl-72 flex flex-col min-h-screen"><header class="fixed top-0 left-72 right-0 h-16 bg-surface/90 backdrop-blur-xl z-40 shadow-[0_1px_8px_rgba(0,0,0,0.04)] px-space-lg flex items-center justify-between gap-space-md"><div class="flex items-center gap-space-md flex-1 max-w-xl"><div class="relative w-full max-w-md"><span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline text-[20px]">search</span><input class="w-full pl-10 pr-4 py-2 rounded-lg bg-surface-container-low text-on-surface font-body-sm placeholder:text-outline focus:outline-none focus:bg-surface-container-lowest transition-all" placeholder="Cari pesanan, nomor meja, tamu reservasi..." type="search"/></div></div><div class="flex items-center gap-space-md"><div class="hidden md:flex items-center gap-space-xs px-3 py-1.5 rounded-full bg-surface-container-low"><span class="w-2.5 h-2.5 rounded-full bg-secondary-fixed-dim"></span><span class="font-label-md text-label-md text-on-surface">Buka</span><span class="font-body-sm text-body-sm text-outline">•</span><span class="font-body-sm text-body-sm text-on-surface-variant">Menerima Reservasi</span></div><button class="relative p-2 rounded-lg text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface transition-colors" type="button"><span class="material-symbols-outlined text-[22px]">notifications</span><span class="absolute top-1.5 right-1.5 w-2 h-2 rounded-full bg-primary"></span></button><div class="flex items-center gap-space-sm pl-space-sm"><div class="text-right hidden sm:flex flex-col"><span class="font-title-md text-label-lg text-on-surface leading-snug">RM Selamat (Sejak 1949)</span><span class="font-body-sm text-label-md text-on-surface-variant">H. Firdaus Rajo Alam</span></div><div class="w-8 h-8 rounded-full bg-primary flex items-center justify-center shadow-sm"><span class="material-symbols-outlined text-on-primary text-[18px]">person</span></div></div></div></header><main class="relative pt-16 bg-surface flex-1 w-full px-space-lg py-space-lg"><div class="flex flex-col w-full gap-space-lg">
<!-- Breadcrumb & Top Bar -->
<div class="flex flex-col md:flex-row md:items-center justify-between gap-space-sm">
<div class="flex items-center gap-2 text-on-surface-variant">
<span class="font-label-md text-label-md text-on-surface-variant flex items-center gap-1.5">
<span class="material-symbols-outlined text-[16px]">storefront</span>
        Dasbor Mitra
      </span>
<span class="material-symbols-outlined text-[14px] text-outline">chevron_right</span>
<span class="font-label-md text-label-md text-primary font-semibold">Pesanan &amp; Reservasi Meja</span>
</div>
<!-- Live Status Quick Control -->
<div class="flex items-center gap-space-sm bg-surface-container-lowest px-3 py-1.5 rounded-full shadow-sm">
<span class="relative flex h-2.5 w-2.5">
<span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-secondary-fixed-dim opacity-75"></span>
<span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-secondary"></span>
</span>
<span class="font-label-caps text-label-caps text-on-surface uppercase tracking-wider">Sistem Dapur Aktif</span>
<span class="text-outline text-body-sm">•</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Printer Thermal Dapur Online</span>
</div>
</div>
<!-- Header & Tab Navigation -->
<div class="flex flex-col gap-space-md">
<div class="flex flex-col lg:flex-row lg:items-center justify-between gap-space-md">
<div>
<h1 class="font-headline-lg text-headline-lg text-primary tracking-tight">
          Kelola Pesanan Masuk, Reservasi &amp; Paket Vakum BIM
        </h1>
<p class="font-body-md text-body-md text-on-surface-variant mt-1">
          Pusat kendali operasional rumah makan, paket oleh-oleh kurir bandara, dan manajemen reservasi hidang adat.
        </p>
</div>
<div class="flex items-center gap-space-sm">
<button class="flex items-center gap-2 px-4 py-2.5 rounded-lg bg-surface-container-low hover:bg-surface-container text-on-surface font-title-md text-label-lg transition-colors shadow-sm" type="button">
<span class="material-symbols-outlined text-[18px]">history</span>
<span>Riwayat Transaksi</span>
</button>
<button class="flex items-center gap-2 px-4 py-2.5 rounded-lg bg-primary-container hover:bg-primary text-on-primary font-title-md text-label-lg transition-all shadow-sm hover:shadow-md" type="button">
<span class="material-symbols-outlined text-[18px]">add_circle</span>
<span>Reservasi Walk-in Manual</span>
</button>
</div>
</div>
<!-- Status Tabs -->
<div class="flex items-center gap-2 overflow-x-auto pb-1">
<button class="flex items-center gap-2 px-4 py-2 rounded-full bg-primary-container text-on-primary font-label-lg text-label-lg shadow-sm whitespace-nowrap transition-transform active:scale-95" type="button">
<span>Semua Pesanan</span>
<span class="px-2 py-0.5 rounded-full bg-on-primary text-primary-container font-label-caps text-label-caps font-bold">42</span>
</button>
<button class="flex items-center gap-2 px-4 py-2 rounded-full bg-surface-container-lowest hover:bg-surface-container text-on-surface font-label-lg text-label-lg whitespace-nowrap transition-colors" type="button">
<span>Menunggu Konfirmasi</span>
<span class="px-2 py-0.5 rounded-full bg-error-container text-on-error-container font-label-caps text-label-caps font-bold">5</span>
</button>
<button class="flex items-center gap-2 px-4 py-2 rounded-full bg-surface-container-lowest hover:bg-surface-container text-on-surface font-label-lg text-label-lg whitespace-nowrap transition-colors" type="button">
<span>Diproses / Dimasak</span>
<span class="px-2 py-0.5 rounded-full bg-secondary-fixed text-on-secondary-fixed font-label-caps text-label-caps font-bold">8</span>
</button>
<button class="flex items-center gap-2 px-4 py-2 rounded-full bg-surface-container-lowest hover:bg-surface-container text-on-surface font-label-lg text-label-lg whitespace-nowrap transition-colors" type="button">
<span>Siap Saji / Kirim BIM</span>
<span class="px-2 py-0.5 rounded-full bg-surface-container-high text-on-surface font-label-caps text-label-caps font-bold">4</span>
</button>
<button class="flex items-center gap-2 px-4 py-2 rounded-full bg-surface-container-lowest hover:bg-surface-container text-on-surface font-label-lg text-label-lg whitespace-nowrap transition-colors" type="button">
<span>Selesai</span>
<span class="px-2 py-0.5 rounded-full bg-surface-container-high text-on-surface-variant font-label-caps text-label-caps font-bold">25</span>
</button>
</div>
</div>
<!-- Live Order Notification Banner -->
<div class="relative overflow-hidden bg-primary-container text-on-primary p-space-md rounded-xl shadow-md flex flex-col md:flex-row md:items-center justify-between gap-space-md">
<div class="flex items-center gap-space-md">
<div class="w-12 h-12 rounded-xl bg-on-primary/10 flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-[26px] text-secondary-container animate-pulse" style="font-variation-settings: 'FILL' 1;">notifications_active</span>
</div>
<div>
<div class="flex items-center gap-2">
<span class="font-headline-sm text-title-md font-bold tracking-tight">Audio Dering Pesanan Baru Aktif</span>
<span class="px-2 py-0.5 rounded-full bg-secondary-container text-on-secondary-fixed font-label-caps text-label-caps">LIVE BUSY</span>
</div>
<p class="font-body-sm text-body-sm text-on-primary-container mt-0.5">
          Ada 2 reservasi meja rombongan baru memerlukan penentuan nomor meja hidang utama.
        </p>
</div>
</div>
<div class="flex items-center gap-space-sm self-end md:self-auto">
<button class="px-3.5 py-2 rounded-lg bg-on-primary/10 hover:bg-on-primary/20 text-on-primary font-label-lg text-label-md flex items-center gap-1.5 transition-colors" type="button">
<span class="material-symbols-outlined text-[18px]">volume_up</span>
<span>Uji Nada</span>
</button>
<button class="px-4 py-2 rounded-lg bg-secondary-container hover:bg-secondary-fixed text-on-secondary-fixed font-title-md text-label-lg flex items-center gap-2 shadow transition-all hover:scale-[1.02]" type="button">
<span class="material-symbols-outlined text-[20px]">table_bar</span>
<span>Terima Otomatis Hidang Meja</span>
</button>
</div>
</div>
<!-- Metrik Cepat -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-space-md">
<!-- Card 1 -->
<div class="bg-surface-container-lowest p-space-md rounded-xl shadow-sm flex flex-col justify-between hover:shadow-md transition-shadow">
<div class="flex items-center justify-between">
<span class="font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider">Pesanan Hari Ini</span>
<div class="w-8 h-8 rounded-lg bg-surface-container-low flex items-center justify-center text-primary">
<span class="material-symbols-outlined text-[20px]">receipt_long</span>
</div>
</div>
<div class="mt-space-md">
<div class="flex items-baseline gap-2">
<span class="font-headline-xl text-headline-lg font-bold text-on-surface">42</span>
<span class="font-label-md text-label-md text-primary font-semibold">+18% dari kemarin</span>
</div>
<div class="w-full bg-surface-container-high h-1.5 rounded-full mt-3 overflow-hidden">
<div class="bg-primary-container h-full rounded-full" style="width: 78%;"></div>
</div>
<span class="font-body-sm text-body-sm text-on-surface-variant mt-2 block">Target harian: 55 transaksi</span>
</div>
</div>
<!-- Card 2 -->
<div class="bg-surface-container-lowest p-space-md rounded-xl shadow-sm flex flex-col justify-between hover:shadow-md transition-shadow">
<div class="flex items-center justify-between">
<span class="font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider">Total Omzet Harian</span>
<div class="w-8 h-8 rounded-lg bg-secondary-fixed/50 flex items-center justify-center text-secondary">
<span class="material-symbols-outlined text-[20px]">payments</span>
</div>
</div>
<div class="mt-space-md">
<div class="flex items-baseline gap-1">
<span class="font-headline-sm text-title-md text-on-surface-variant">Rp</span>
<span class="font-headline-xl text-headline-lg font-bold text-on-surface">4.850.000</span>
</div>
<div class="flex items-center gap-1.5 text-secondary font-label-md text-label-md mt-2">
<span class="material-symbols-outlined text-[16px]">qr_code_2</span>
<span>85% QRIS Nagari • 15% Tunai</span>
</div>
<span class="font-body-sm text-body-sm text-on-surface-variant mt-1 block">Termasuk titipan kurir BIM</span>
</div>
</div>
<!-- Card 3 -->
<div class="bg-surface-container-lowest p-space-md rounded-xl shadow-sm flex flex-col justify-between hover:shadow-md transition-shadow">
<div class="flex items-center justify-between">
<span class="font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider">Reservasi Meja Hidang</span>
<div class="w-8 h-8 rounded-lg bg-surface-container-low flex items-center justify-center text-primary-container">
<span class="material-symbols-outlined text-[20px]">room_service</span>
</div>
</div>
<div class="mt-space-md">
<div class="flex items-baseline gap-2">
<span class="font-headline-xl text-headline-lg font-bold text-on-surface">7</span>
<span class="font-title-md text-title-md text-on-surface-variant">Rombongan</span>
</div>
<div class="flex items-center gap-2 mt-2">
<span class="px-2 py-0.5 rounded-full bg-secondary-container text-on-secondary-fixed font-label-caps text-label-caps font-bold">5 VIP AC</span>
<span class="px-2 py-0.5 rounded-full bg-surface-container-high text-on-surface font-label-caps text-label-caps">2 Hall Utama</span>
</div>
<span class="font-body-sm text-body-sm text-on-surface-variant mt-2 block">Total estimasi 58 porsi hidang</span>
</div>
</div>
<!-- Card 4 -->
<div class="bg-surface-container-lowest p-space-md rounded-xl shadow-sm flex flex-col justify-between hover:shadow-md transition-shadow">
<div class="flex items-center justify-between">
<span class="font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider">Paket Oleh-Oleh BIM</span>
<div class="w-8 h-8 rounded-lg bg-primary-fixed flex items-center justify-center text-primary">
<span class="material-symbols-outlined text-[20px]">flight_takeoff</span>
</div>
</div>
<div class="mt-space-md">
<div class="flex items-baseline gap-2">
<span class="font-headline-xl text-headline-lg font-bold text-on-surface">6</span>
<span class="font-title-md text-title-md text-on-surface-variant">Paket Box</span>
</div>
<div class="flex items-center gap-1.5 text-on-surface-variant font-label-md text-label-md mt-2">
<span class="material-symbols-outlined text-[16px] text-secondary">verified</span>
<span>Standar Maskapai &amp; Vakum Foodgrade</span>
</div>
<span class="font-body-sm text-body-sm text-primary font-medium mt-1 block">4 Dijemput Driver Siang Ini</span>
</div>
</div>
</div>
<!-- Main Content Grid: Interactive List & Detail Side Panel -->
<div class="grid grid-cols-1 lg:grid-cols-12 gap-space-lg">
<!-- Kolom Utama: List Pesanan Interaktif (8 Kolom) -->
<div class="lg:col-span-8 flex flex-col gap-space-md">
<div class="flex items-center justify-between px-1">
<div class="flex items-center gap-space-sm">
<h2 class="font-title-md text-title-md text-on-surface">Antrean Aktif Berjalan</h2>
<span class="px-2 py-0.5 rounded-full bg-primary-fixed text-primary font-label-caps text-label-caps">Real-time Sinkron</span>
</div>
<div class="flex items-center gap-2">
<button class="p-2 rounded-lg bg-surface-container-lowest hover:bg-surface-container text-on-surface-variant" title="Urutkan Waktu">
<span class="material-symbols-outlined text-[18px]">swap_vert</span>
</button>
<button class="p-2 rounded-lg bg-surface-container-lowest hover:bg-surface-container text-on-surface-variant" title="Filter Menu">
<span class="material-symbols-outlined text-[18px]">filter_list</span>
</button>
</div>
</div>
<!-- Item 1: Pesanan Vakum Hendra Gunawan (High Priority Kurir BIM) -->
<div class="bg-surface-container-lowest rounded-xl p-space-md shadow-sm hover:shadow-md transition-all flex flex-col gap-space-md">
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-space-sm pb-space-sm border-b border-surface-container-high">
<div class="flex items-center gap-space-sm">
<div class="w-10 h-10 rounded-lg bg-primary-container text-on-primary flex items-center justify-center font-title-md text-label-lg font-bold">
              BIM
            </div>
<div>
<div class="flex items-center gap-2">
<span class="font-title-md text-title-md text-on-surface">#RP-ORD-8821</span>
<span class="px-2.5 py-0.5 rounded-full bg-secondary-fixed text-on-secondary-fixed font-label-caps text-label-caps uppercase font-bold">
                  Dipacking Vakum
                </span>
<span class="px-2 py-0.5 rounded-full bg-surface-container-high text-on-surface-variant font-label-caps text-label-caps">
                  Oleh-Oleh Terbang
                </span>
</div>
<span class="font-body-sm text-body-sm text-on-surface-variant">Dipesan 25 menit lalu • Target Selesai: 15:00 WIB</span>
</div>
</div>
<div class="text-right sm:self-center">
<span class="font-headline-sm text-headline-sm font-bold text-primary">Rp 720.000</span>
<div class="flex items-center justify-end gap-1 text-on-surface-variant font-label-caps text-label-caps">
<span class="material-symbols-outlined text-[14px] text-secondary">check_circle</span>
<span>LUNAS (QRIS NAGARI)</span>
</div>
</div>
</div>
<div class="grid grid-cols-1 sm:grid-cols-12 gap-space-md items-center">
<div class="sm:col-span-7 flex flex-col gap-1.5">
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-[18px] text-primary">person</span>
<span class="font-title-md text-label-lg text-on-surface font-semibold">Bpk. Hendra Gunawan</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">(Hotel Santika Padang, Kamar 412)</span>
</div>
<div class="bg-surface-container-low p-2.5 rounded-lg flex flex-col gap-1 text-on-surface">
<div class="flex items-center justify-between font-body-sm text-body-sm">
<span class="font-semibold text-on-surface">• 4 Kotak Rendang Daging Sapi Vakum 1 Kg</span>
<span class="text-on-surface-variant">Rp 480.000</span>
</div>
<div class="flex items-center justify-between font-body-sm text-body-sm">
<span class="font-semibold text-on-surface">• 2 Kotak Dendeng Batokok Kering Balado</span>
<span class="text-on-surface-variant">Rp 240.000</span>
</div>
<div class="flex items-center gap-1.5 text-on-surface-variant font-label-caps text-label-caps mt-1">
<span class="material-symbols-outlined text-[14px] text-primary">flight</span>
<span>Untuk Bagasi Lion Air JT-354 (PDG - CGK) Besok 06:15 WIB</span>
</div>
</div>
</div>
<div class="sm:col-span-5 flex flex-col gap-2">
<div class="p-2.5 rounded-lg bg-surface-container-high/60 flex items-center justify-between">
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-secondary text-[20px]">local_shipping</span>
<div class="flex flex-col">
<span class="font-label-md text-label-md text-on-surface">Kurir Khusus Pariwisata</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Romi Tanjung (PTP-04)</span>
</div>
</div>
<span class="px-2 py-0.5 rounded bg-surface-container-lowest text-on-surface font-label-caps text-label-caps">Pickup 15:30</span>
</div>
<div class="flex items-center gap-2">
<button class="flex-1 py-2 px-3 rounded-lg bg-surface-container-low hover:bg-surface-container text-on-surface font-title-md text-label-md flex items-center justify-center gap-1.5 transition-colors" type="button">
<span class="material-symbols-outlined text-[16px]">print</span>
<span>Cetak Resi Bandara</span>
</button>
<button class="flex-1 py-2 px-3 rounded-lg bg-primary-container hover:bg-primary text-on-primary font-title-md text-label-md flex items-center justify-center gap-1.5 transition-colors shadow-sm" type="button">
<span class="material-symbols-outlined text-[16px]">call</span>
<span>Hubungi Driver BIM</span>
</button>
</div>
</div>
</div>
</div>
<!-- Item 2: Reservasi Rombongan Meja Hidang dr. Farhan (Action Required) -->
<div class="bg-surface-container-lowest rounded-xl p-space-md shadow-sm hover:shadow-md transition-all flex flex-col gap-space-md">
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-space-sm pb-space-sm border-b border-surface-container-high">
<div class="flex items-center gap-space-sm">
<div class="w-10 h-10 rounded-lg bg-error-container text-on-error-container flex items-center justify-center font-title-md text-label-lg font-bold">
<span class="material-symbols-outlined text-[22px]">table_bar</span>
</div>
<div>
<div class="flex items-center gap-2">
<span class="font-title-md text-title-md text-on-surface">#RP-RES-3091</span>
<span class="px-2.5 py-0.5 rounded-full bg-error-container text-on-error-container font-label-caps text-label-caps uppercase font-bold animate-pulse">
                  Menunggu Konfirmasi Meja
                </span>
<span class="px-2 py-0.5 rounded-full bg-secondary-fixed text-on-secondary-fixed font-label-caps text-label-caps">
                  Malam Ini 18:30 WIB
                </span>
</div>
<span class="font-body-sm text-body-sm text-on-surface-variant">Reservasi masuk 8 menit lalu via RuangPadang Apps</span>
</div>
</div>
<div class="text-right sm:self-center">
<span class="font-headline-sm text-title-md font-bold text-on-surface">8 Tamu (1 Rombongan)</span>
<div class="text-on-surface-variant font-label-caps text-label-caps">
<span>SISTEM HIDANG PENUH 12 PIRING</span>
</div>
</div>
</div>
<div class="grid grid-cols-1 sm:grid-cols-12 gap-space-md items-center">
<div class="sm:col-span-7 flex flex-col gap-1.5">
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-[18px] text-primary">group</span>
<span class="font-title-md text-label-lg text-on-surface font-semibold">Keluarga dr. Farhan (Jakarta)</span>
<span class="px-2 py-0.5 rounded-full bg-surface-container-high font-label-caps text-label-caps text-on-surface">VIP AC Utama</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant">
              Catatan Tamu: "Mohon siapkan Gulai Otak dan Ayam Pop segar tanpa kulit cabai banyak untuk anak. Meja digabung agar muat 8 kursi."
            </p>
<div class="flex items-center gap-3 text-body-sm text-on-surface mt-1">
<span class="flex items-center gap-1 font-label-md text-label-md text-secondary">
<span class="material-symbols-outlined text-[16px]">stars</span>
                Tamu Wisata Terverifikasi
              </span>
<span class="text-outline">•</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Estimasi Hidang: Meja 4 &amp; 5 Terkoneksi</span>
</div>
</div>
<div class="sm:col-span-5 flex flex-col gap-2">
<button class="w-full py-2.5 px-4 rounded-lg bg-primary-container hover:bg-primary text-on-primary font-title-md text-label-lg flex items-center justify-center gap-2 transition-all shadow-sm" type="button">
<span class="material-symbols-outlined text-[18px]">check</span>
<span>Konfirmasi Meja 4 &amp; 5</span>
</button>
<div class="flex items-center gap-2">
<button class="flex-1 py-2 px-3 rounded-lg bg-surface-container-low hover:bg-surface-container text-on-surface font-title-md text-label-md transition-colors" type="button">
<span>Pindahkan Meja</span>
</button>
<button class="flex-1 py-2 px-3 rounded-lg bg-error-container hover:bg-error hover:text-on-error text-on-error-container font-title-md text-label-md transition-colors" type="button">
<span>Tolak / Penuh</span>
</button>
</div>
</div>
</div>
</div>
<!-- Item 3: Pesanan Meja Makan di Tempat (Selesai/Terhidang) -->
<div class="bg-surface-container-lowest rounded-xl p-space-md shadow-sm hover:shadow-md transition-all flex flex-col gap-space-sm opacity-90 hover:opacity-100">
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-space-sm pb-space-sm border-b border-surface-container-high">
<div class="flex items-center gap-space-sm">
<div class="w-10 h-10 rounded-lg bg-surface-container-high text-on-surface flex items-center justify-center font-title-md text-label-lg font-bold">
              M-07
            </div>
<div>
<div class="flex items-center gap-2">
<span class="font-title-md text-title-md text-on-surface">#RP-ORD-8819</span>
<span class="px-2.5 py-0.5 rounded-full bg-surface-container-high text-on-surface-variant font-label-caps text-label-caps uppercase font-bold">
                  Selesai / Terhidang
                </span>
<span class="px-2 py-0.5 rounded-full bg-surface-container text-on-surface font-label-caps text-label-caps">
                  Dine-in
                </span>
</div>
<span class="font-body-sm text-body-sm text-on-surface-variant">Pelayan: Buyung Idrus • Meja Kasir Selesai</span>
</div>
</div>
<div class="text-right sm:self-center">
<span class="font-headline-sm text-headline-sm font-bold text-on-surface">Rp 96.000</span>
<div class="flex items-center justify-end gap-1 text-on-surface-variant font-label-caps text-label-caps">
<span class="material-symbols-outlined text-[14px]">done_all</span>
<span>TUNAI KASIR MEJA</span>
</div>
</div>
</div>
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-space-sm pt-1">
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-[18px] text-on-surface-variant">person</span>
<span class="font-title-md text-label-lg text-on-surface">Ibu Ratna Dewi</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">• 3 Nasi Rames Ayam Pop, 2 Es Teh Talua</span>
</div>
<button class="py-1 px-3 rounded-lg bg-surface-container-low hover:bg-surface-container text-on-surface-variant font-label-md text-label-md flex items-center gap-1 self-start sm:self-auto transition-colors" type="button">
<span class="material-symbols-outlined text-[16px]">receipt</span>
<span>Cetak Ulang Struk</span>
</button>
</div>
</div>
<!-- Item 4: Tour Travel Minang Pesona (Besok Siang) -->
<div class="bg-surface-container-lowest rounded-xl p-space-md shadow-sm hover:shadow-md transition-all flex flex-col gap-space-md">
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-space-sm pb-space-sm border-b border-surface-container-high">
<div class="flex items-center gap-space-sm">
<div class="w-10 h-10 rounded-lg bg-secondary-container text-on-secondary-fixed flex items-center justify-center font-title-md text-label-lg font-bold">
              BUS
            </div>
<div>
<div class="flex items-center gap-2">
<span class="font-title-md text-title-md text-on-surface">#RP-ORD-8815</span>
<span class="px-2.5 py-0.5 rounded-full bg-secondary-fixed-dim text-on-secondary-fixed-variant font-label-caps text-label-caps uppercase font-bold">
                  DP Masuk Rp 1.500.000
                </span>
<span class="px-2 py-0.5 rounded-full bg-surface-container-high text-on-surface-variant font-label-caps text-label-caps">
                  Besok Siang 12:30 WIB
                </span>
</div>
<span class="font-body-sm text-body-sm text-on-surface-variant">Grup Wisata Nusantara • Bus Pariwisata Medium</span>
</div>
</div>
<div class="text-right sm:self-center">
<span class="font-headline-sm text-title-md font-bold text-on-surface">25 Porsi Lengkap</span>
<div class="text-secondary font-label-caps text-label-caps font-semibold">
<span>SISA TAGIHAN SAAT MAKAN</span>
</div>
</div>
</div>
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-space-md">
<div class="flex items-center gap-space-md">
<img class="w-12 h-12 rounded-lg object-cover shadow-sm shrink-0" data-alt="Tampak depan armada bus pariwisata Minang Pesona dengan logo etnik modern Minangkabau berlatar belakang perbukitan hijau ranah Minang yang cerah." src="https://lh3.googleusercontent.com/aida-public/AB6AXuBMX1vcXK75d2VCHY2gh1677ANBN3g_cG2dacQgV2l_yeKEFKCdILVgDtKF14FkwcBBIcl4dFJ0Spwc-DCK5jr6JW7KcJmUyn1br2TDxeFjYa6kULlkSeuR7SJYuSIlC8iSMGfKvA0jZ1L5wKpj2lGg7QI83Fzf0UlKe1zu1QN8Z1nj5nxhIf_PyvdEJXaYc_w2FFhbqUbFscOZIyTSKCDyHWdoAQx_FhZgeKv0EWI7zCYWiqgNViiGwQ"/>
<div>
<span class="font-title-md text-label-lg text-on-surface font-semibold">Tour Travel Minang Pesona</span>
<p class="font-body-sm text-body-sm text-on-surface-variant">Koordinator: Pak Syafrizal (+62 812-7721-998)</p>
</div>
</div>
<div class="flex items-center gap-2">
<button class="py-2 px-3 rounded-lg bg-surface-container-low hover:bg-surface-container text-on-surface font-title-md text-label-md flex items-center gap-1.5 transition-colors" type="button">
<span class="material-symbols-outlined text-[16px]">menu_book</span>
<span>Daftar Hidangan Spesial</span>
</button>
<button class="py-2 px-3 rounded-lg bg-primary-container hover:bg-primary text-on-primary font-title-md text-label-md flex items-center gap-1.5 transition-colors shadow-sm" type="button">
<span class="material-symbols-outlined text-[16px]">chat</span>
<span>Hubungi Tour Leader</span>
</button>
</div>
</div>
</div>
</div>
<!-- Kolom Samping: Panel Detail Kurir & Jemputan Bandara BIM (4 Kolom) -->
<div class="lg:col-span-4 flex flex-col gap-space-md">
<!-- Panel Pengiriman BIM Khusus -->
<div class="bg-surface-container-lowest rounded-xl p-space-md shadow-sm flex flex-col gap-space-md">
<div class="flex items-center justify-between">
<div class="flex items-center gap-2">
<div class="w-8 h-8 rounded-lg bg-primary-container text-on-primary flex items-center justify-center">
<span class="material-symbols-outlined text-[18px]">airplane_ticket</span>
</div>
<h3 class="font-title-md text-title-md text-on-surface">Layanan Oleh-Oleh BIM</h3>
</div>
<span class="px-2 py-0.5 rounded-full bg-secondary-fixed text-on-secondary-fixed font-label-caps text-label-caps font-bold">
            Prioritas Wisata
          </span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant">
          Penyaluran langsung rendang vakum ke counter jemputan Bandara Internasional Minangkabau atau pengantaran bagasi ke hotel tamu.
        </p>
<!-- Driver Pool Status -->
<div class="bg-surface-container-low p-space-sm rounded-lg flex flex-col gap-space-sm">
<div class="flex items-center justify-between">
<span class="font-label-caps text-label-caps text-on-surface-variant uppercase">Driver Kurir Pemkot Padang</span>
<span class="font-label-caps text-label-caps text-primary font-bold">3 Siaga</span>
</div>
<div class="flex items-center gap-3">
<img class="w-10 h-10 rounded-full object-cover shadow-sm shrink-0" data-alt="Potret pengemudi kurir pariwisata profesional berseragam batik Minang kasual ramah tersenyum dengan latar belakang stasiun kota Padang." src="https://lh3.googleusercontent.com/aida-public/AB6AXuBlVIDLaiDklAUC6DB9Io8HaJBW09tImmQgIFKQPnoHWquIUu-NCY8SCpVoWQr_ZCiVKNLfbkG3KdipWt9SIkDzsr3Bs4ZiCObntBQYiE0MuhJHoBKHJ8Re1fv5wTT2AGdiGZU522_GvEV7Dc70ZOsbgtUah53zappXRqpu91uaz8IshHHn7b0WbIxS-v-d9XBZSSElDzGhHiouEXRP7FIFhhkWNcHRRuvOSnnN8N532WQ9e_tGpSm9Rw"/>
<div class="flex-1 min-w-0">
<span class="font-title-md text-label-md text-on-surface block truncate">Romi Tanjung (PTP-04)</span>
<span class="font-body-sm text-body-sm text-on-surface-variant block">Motor Box Pendingin • Siap 15:30</span>
</div>
<span class="material-symbols-outlined text-secondary text-[20px]">two_wheeler</span>
</div>
</div>
<!-- Jadwal Pengantaran Bandara Hari Ini -->
<div class="flex flex-col gap-2">
<span class="font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider">Jadwal Kloter Bandara</span>
<div class="flex items-center justify-between p-2 rounded-lg bg-surface-container-high/50 text-body-sm">
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-[16px] text-primary">schedule</span>
<span class="font-semibold text-on-surface">Kloter Siang (14:30)</span>
</div>
<span class="font-label-caps text-label-caps text-on-surface-variant">2 Paket Terkirim</span>
</div>
<div class="flex items-center justify-between p-2 rounded-lg bg-surface-container text-body-sm">
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-[16px] text-secondary">pending_actions</span>
<span class="font-semibold text-on-surface">Kloter Sore (17:00)</span>
</div>
<span class="font-label-caps text-label-caps text-primary font-bold">4 Paket Dipacking</span>
</div>
</div>
<!-- Tombol Aksi Kurir -->
<button class="w-full py-2.5 px-4 rounded-lg bg-surface-container-low hover:bg-surface-container text-on-surface font-title-md text-label-md flex items-center justify-center gap-2 transition-colors" type="button">
<span class="material-symbols-outlined text-[18px]">add_box</span>
<span>Request Kurir Tambahan Pemkot</span>
</button>
</div>
<!-- Panduan Meja Hidang Ranah Minang -->
<div class="bg-surface-container-lowest rounded-xl p-space-md shadow-sm flex flex-col gap-space-sm">
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-[20px] text-secondary">restaurant</span>
<h3 class="font-title-md text-title-md text-on-surface">Standar Hidang Meja Minang</h3>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant">
          Penyajian piring bertingkat 12 lauk utama untuk pesanan rombongan wisatawan.
        </p>
<!-- SVG Mini Diagram Piring Meja -->
<div class="bg-surface-container-low p-space-md rounded-lg flex flex-col items-center justify-center">
<svg class="w-48 h-20 text-primary-container" fill="none" viewbox="0 0 200 80" xmlns="http://www.w3.org/2000/svg">
<rect fill="currentColor" fill-opacity="0.1" height="50" rx="8" width="180" x="10" y="15"></rect>
<!-- Piring-piring hidang representasi visual -->
<circle cx="35" cy="40" fill="currentColor" r="10"></circle>
<circle cx="65" cy="40" fill="currentColor" r="10"></circle>
<circle cx="95" cy="40" fill="currentColor" r="10"></circle>
<circle cx="125" cy="40" fill="currentColor" r="10"></circle>
<circle cx="155" cy="40" fill="currentColor" r="10"></circle>
<circle cx="50" cy="25" fill="#f6be39" r="7"></circle>
<circle cx="80" cy="25" fill="#f6be39" r="7"></circle>
<circle cx="110" cy="25" fill="#f6be39" r="7"></circle>
<circle cx="140" cy="25" fill="#f6be39" r="7"></circle>
</svg>
<span class="font-label-caps text-label-caps text-on-surface-variant mt-2">Diagram Penataan 12 Piring Bertingkat</span>
</div>
<div class="flex items-center justify-between pt-2">
<span class="font-body-sm text-body-sm text-on-surface-variant">Kapasitas VIP AC Terisi:</span>
<span class="font-title-md text-label-lg font-bold text-primary">85% (Kritis)</span>
</div>
</div>
<!-- Dukungan Dinas Pariwisata Kota Padang -->
<div class="bg-primary/5 p-space-md rounded-xl flex items-center gap-space-sm">
<span class="material-symbols-outlined text-[24px] text-primary shrink-0">verified_user</span>
<div class="flex flex-col">
<span class="font-title-md text-label-md text-on-surface">Jaminan Higienitas &amp; Halal</span>
<p class="font-body-sm text-body-sm text-on-surface-variant">Sertifikat Halal No. 13-098/MUI-SB/2021</p>
</div>
</div>
</div>
</div>
</div>
<script>
  // Micro-interaction untuk simulasi live toggle dan konfirmasi meja
  document.addEventListener('DOMContentLoaded', () => {
    const confirmButtons = document.querySelectorAll('button');
    confirmButtons.forEach(btn => {
      btn.addEventListener('click', function(e) {
        if (this.textContent.includes('Konfirmasi Meja 4 & 5')) {
          this.innerHTML = '<span class="material-symbols-outlined text-[18px]">done_all</span><span>Terkonfirmasi &amp; Disiapkan</span>';
          this.classList.remove('bg-primary-container', 'hover:bg-primary');
          this.classList.add('bg-surface-container-high', 'text-on-surface');
          alert('Reservasi #RP-RES-3091 (dr. Farhan) berhasil dikonfirmasi untuk Meja 4 & 5 VIP AC.');
        } else if (this.textContent.includes('Terima Otomatis Hidang Meja')) {
          this.classList.toggle('bg-secondary-container');
          this.classList.toggle('bg-surface-container-high');
          alert('Mode Terima Otomatis Reservasi Meja telah diaktifkan untuk shift malam ini.');
        }
      });
    });
  });
</script></main></div></body></html>

    <div class="mt-6">
        {{ $orders->links() }}
    </div>
@endsection
