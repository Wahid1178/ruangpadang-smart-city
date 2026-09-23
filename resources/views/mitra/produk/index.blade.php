@extends('layouts.dashboard')

@section('title', 'Manajemen Produk & Stok')

@section('content')
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="font-jakarta font-bold text-[24px]">Manajemen Produk & Layanan</h1>
            <p class="text-[#64748B] text-sm mt-1">Kelola katalog produk, harga, dan ketersediaan stok.</p>
        </div>
        <a href="{{ route('mitra.produk.create') }}" class="bg-[#8B1E26] text-white text-sm font-semibold px-5 py-2.5 rounded-lg hover:bg-[#A6242D] transition">
            + Tambah Produk
        </a>
    </div>

    <!DOCTYPE html>

<html lang="id"><head><meta charset="utf-8"/><meta content="width=device-width, initial-scale=1.0" name="viewport"/><meta content="web_dashboard" name="shell-type"/><link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet"/><link href="https://fonts.googleapis.com" rel="preconnect"/><link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/><link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&amp;family=Plus+Jakarta+Sans:wght@600;700;800&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/><style>@layer base{html,body{margin:0;padding:0;}body{overscroll-behavior:none;}main>:first-child{margin-top:0!important;}main>:last-child{margin-bottom:0!important;}}::-webkit-scrollbar{display:none;}</style><script src="https://cdn.tailwindcss.com"></script><script id="tailwind-config">tailwind.config={darkMode:"class",theme:{extend:{colors:{"error-container":"#ffdad6","surface-container-highest":"#e2e3e0","on-primary-fixed-variant":"#881c24","secondary":"#795900","tertiary-fixed":"#e1e2e6","primary-container":"#8b1e26","surface-bright":"#f9f9f6","on-tertiary-container":"#b6b8bc","surface-tint":"#a93539","inverse-primary":"#ffb3b1","primary":"#6b0212","on-background":"#1a1c1b","on-primary-container":"#ff9d9b","surface-variant":"#e2e3e0","on-secondary-container":"#715300","primary-fixed-dim":"#ffb3b1","surface-container-high":"#e8e8e5","on-secondary-fixed":"#261a00","surface-dim":"#dadad7","surface-container-low":"#f4f4f1","inverse-surface":"#2f312f","on-error-container":"#93000a","on-primary":"#ffffff","on-error":"#ffffff","on-surface-variant":"#574140","on-tertiary-fixed":"#191c1f","primary-fixed":"#ffdad8","on-primary-fixed":"#410007","secondary-fixed-dim":"#f6be39","tertiary-fixed-dim":"#c5c6ca","surface-container":"#eeeeeb","on-secondary-fixed-variant":"#5c4300","surface":"#f9f9f6","on-tertiary":"#ffffff","on-secondary":"#ffffff","on-tertiary-fixed-variant":"#44474a","secondary-container":"#ffc641","tertiary-container":"#46494c","outline-variant":"#debfbe","inverse-on-surface":"#f1f1ee","tertiary":"#303336","outline":"#8b7170","secondary-fixed":"#ffdfa0","error":"#ba1a1a","on-surface":"#1a1c1b","background":"#f9f9f6","surface-container-lowest":"#ffffff"},borderRadius:{"DEFAULT":"0.25rem","lg":"0.5rem","xl":"0.75rem","full":"9999px"},spacing:{"space-md":"1rem","margin":"2rem","space-xs":"0.25rem","space-sm":"0.5rem","gutter":"1.5rem","space-lg":"1.5rem","margin-mobile":"1rem","gutter-mobile":"1rem","space-xl":"2.5rem"},fontFamily:{"body-sm":["Inter"],"label-caps":["Plus Jakarta Sans"],"headline-lg":["Plus Jakarta Sans"],"label-md":["Plus Jakarta Sans"],"label-lg":["Plus Jakarta Sans"],"headline-xl":["Plus Jakarta Sans"],"headline-xl-mobile":["Plus Jakarta Sans"],"body-lg":["Inter"],"title-md":["Plus Jakarta Sans"],"body-md":["Inter"],"display-hero":["Plus Jakarta Sans"],"headline-sm":["Plus Jakarta Sans"],"headline-md":["Plus Jakarta Sans"],"headline-lg-mobile":["Plus Jakarta Sans"],"display-hero-mobile":["Plus Jakarta Sans"]},fontSize:{"body-sm":["13px",{"lineHeight":"20px","fontWeight":"400"}],"label-caps":["11px",{"lineHeight":"16px","fontWeight":"700"}],"headline-lg":["32px",{"lineHeight":"40px","fontWeight":"700"}],"label-md":["12px",{"lineHeight":"16px","fontWeight":"600"}],"label-lg":["14px",{"lineHeight":"20px","fontWeight":"600"}],"headline-xl":["40px",{"lineHeight":"48px","fontWeight":"700"}],"headline-xl-mobile":["30px",{"lineHeight":"38px","fontWeight":"700"}],"body-lg":["18px",{"lineHeight":"28px","fontWeight":"400"}],"title-md":["16px",{"lineHeight":"24px","fontWeight":"600"}],"body-md":["15px",{"lineHeight":"24px","fontWeight":"400"}],"display-hero":["56px",{"lineHeight":"64px","fontWeight":"800"}],"headline-sm":["20px",{"lineHeight":"28px","fontWeight":"600"}],"headline-md":["24px",{"lineHeight":"32px","fontWeight":"600"}],"headline-lg-mobile":["24px",{"lineHeight":"32px","fontWeight":"700"}],"display-hero-mobile":["36px",{"lineHeight":"44px","fontWeight":"800"}]}}}}</script></head><body class="bg-background font-body-md text-on-surface antialiased"><aside class="fixed left-0 top-0 h-full w-72 bg-tertiary text-on-tertiary z-50 flex flex-col justify-between shadow-[0_1px_8px_rgba(0,0,0,0.06)]"><div class="flex flex-col"><div class="h-16 px-space-lg flex items-center gap-space-sm bg-tertiary-container/30"><div class="w-9 h-9 rounded-lg bg-primary-container flex items-center justify-center text-on-primary font-headline-sm font-bold shadow-sm">RP</div><div class="flex flex-col"><span class="font-headline-sm text-title-md tracking-tight text-on-tertiary">RuangPadang</span><span class="font-label-caps text-label-caps text-secondary-fixed-dim uppercase tracking-wider">Portal Mitra Usaha</span></div></div><div class="px-space-md py-space-sm"><div class="px-space-sm py-space-xs mb-space-xs"><span class="font-label-caps text-label-caps text-tertiary-fixed-dim uppercase tracking-wider">Navigasi Kelola</span></div><nav class="flex flex-col gap-1" data-active-classes="bg-primary-container text-on-primary font-title-md shadow-sm rounded-lg"><a class="flex items-center justify-between px-space-md py-2.5 rounded-lg text-tertiary-fixed font-body-md hover:bg-tertiary-container hover:text-on-tertiary transition-all" data-path="ringkasan-overview" href="#"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-[20px]">space_dashboard</span><span>Ringkasan / Overview</span></div></a><a class="flex items-center justify-between px-space-md py-2.5 rounded-lg text-tertiary-fixed font-body-md hover:bg-tertiary-container hover:text-on-tertiary transition-all" data-path="reservasi-dan-meja" href="#"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-[20px]">table_restaurant</span><span>Reservasi &amp; Meja</span></div><span class="px-2 py-0.5 rounded-full bg-secondary-container text-on-secondary-fixed font-label-caps text-label-caps">4</span></a><a class="flex items-center justify-between px-space-md py-2.5 rounded-lg text-tertiary-fixed font-body-md hover:bg-tertiary-container hover:text-on-tertiary transition-all" data-path="manajemen-menu-katalog" href="#"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-[20px]">restaurant_menu</span><span>Manajemen Menu</span></div></a><a class="flex items-center justify-between px-space-md py-2.5 rounded-lg text-tertiary-fixed font-body-md hover:bg-tertiary-container hover:text-on-tertiary transition-all" data-path="penjualan-e-tiket-event" href="#"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-[20px]">confirmation_number</span><span>Tiket &amp; Event</span></div></a><a class="flex items-center justify-between px-space-md py-2.5 rounded-lg text-tertiary-fixed font-body-md hover:bg-tertiary-container hover:text-on-tertiary transition-all" data-path="ulasan-pengunjung" href="#"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-[20px]">reviews</span><span>Ulasan Pengunjung</span></div></a><a class="flex items-center justify-between px-space-md py-2.5 rounded-lg text-tertiary-fixed font-body-md hover:bg-tertiary-container hover:text-on-tertiary transition-all" data-path="laporan-penjualan-rekap" href="#"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-[20px]">payments</span><span>Laporan Penjualan</span></div></a><a class="flex items-center justify-between px-space-md py-2.5 rounded-lg text-tertiary-fixed font-body-md hover:bg-tertiary-container hover:text-on-tertiary transition-all" data-path="pengaturan-gerai" href="#"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-[20px]">storefront</span><span>Pengaturan Gerai</span></div></a></nav></div></div><div class="p-space-md bg-tertiary-container/40 m-space-md rounded-xl flex flex-col gap-space-xs"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-secondary-fixed-dim text-[20px]">verified</span><span class="font-label-lg text-label-md text-on-tertiary">Mitra Kuliner Sah</span></div><p class="font-body-sm text-body-sm text-tertiary-fixed-dim">Terintegrasi dengan Dinas Pariwisata Kota Padang</p></div></aside><div class="pl-72 flex flex-col min-h-screen"><header class="fixed top-0 left-72 right-0 h-16 bg-surface/90 backdrop-blur-xl z-40 shadow-[0_1px_8px_rgba(0,0,0,0.04)] px-space-lg flex items-center justify-between gap-space-md"><div class="flex items-center gap-space-md flex-1 max-w-xl"><div class="relative w-full max-w-md"><span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline text-[20px]">search</span><input class="w-full pl-10 pr-4 py-2 rounded-lg bg-surface-container-low text-on-surface font-body-sm placeholder:text-outline focus:outline-none focus:bg-surface-container-lowest transition-all" placeholder="Cari pesanan, nomor meja, tamu reservasi..." type="search"/></div></div><div class="flex items-center gap-space-md"><div class="hidden md:flex items-center gap-space-xs px-3 py-1.5 rounded-full bg-surface-container-low"><span class="w-2.5 h-2.5 rounded-full bg-secondary-fixed-dim"></span><span class="font-label-md text-label-md text-on-surface">Buka</span><span class="font-body-sm text-body-sm text-outline">•</span><span class="font-body-sm text-body-sm text-on-surface-variant">Menerima Reservasi</span></div><button class="relative p-2 rounded-lg text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface transition-colors" type="button"><span class="material-symbols-outlined text-[22px]">notifications</span><span class="absolute top-1.5 right-1.5 w-2 h-2 rounded-full bg-primary"></span></button><div class="flex items-center gap-space-sm pl-space-sm"><div class="text-right hidden sm:flex flex-col"><span class="font-title-md text-label-lg text-on-surface leading-snug">RM Selamat (Sejak 1949)</span><span class="font-body-sm text-label-md text-on-surface-variant">H. Firdaus Rajo Alam</span></div><div class="w-8 h-8 rounded-full bg-primary flex items-center justify-center shadow-sm"><span class="material-symbols-outlined text-on-primary text-[18px]">person</span></div></div></div></header><main class="relative pt-16 bg-surface flex-1 w-full px-space-lg py-space-lg"><div class="flex flex-col w-full">
<!-- Micro Top Context / Breadcrumb -->
<div class="flex flex-wrap items-center justify-between gap-y-space-sm mb-space-md">
<nav class="flex items-center gap-space-xs text-on-surface-variant font-label-md text-label-md">
<span class="hover:text-primary transition-colors cursor-pointer">Dasbor Mitra</span>
<span class="material-symbols-outlined text-[16px] text-outline">chevron_right</span>
<span class="text-primary font-title-md">Manajemen Menu &amp; Katalog Makanan</span>
</nav>
<div class="flex items-center gap-space-sm">
<span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-secondary-container/40 text-on-secondary-container font-label-caps text-label-caps">
<span class="w-2 h-2 rounded-full bg-secondary"></span>
        SINKRONISASI BUKU MENU DIGITAL AKTIF
      </span>
<span class="text-on-surface-variant font-body-sm text-body-sm">Diperbarui: 11.42 WIB</span>
</div>
</div>
<!-- Primary Page Header With Action Group -->
<div class="relative bg-surface-container-lowest rounded-xl p-space-lg shadow-sm mb-space-lg overflow-hidden">
<div class="absolute -right-12 -top-12 w-64 h-64 bg-primary/5 rounded-full blur-2xl pointer-events-none"></div>
<div class="relative z-10 flex flex-col lg:flex-row lg:items-center justify-between gap-space-lg">
<div class="flex flex-col gap-1 max-w-2xl">
<div class="flex items-center gap-space-sm">
<h1 class="font-headline-lg text-headline-lg text-on-surface tracking-tight">
            Manajemen Menu &amp; Stok Masakan Pusaka
          </h1>
<span class="hidden sm:inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-surface-container-high text-primary font-label-caps text-label-caps">
            RM SELAMAT 1949
          </span>
</div>
<div class="flex flex-wrap items-center gap-x-space-md gap-y-1 mt-1">
<span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-surface-container-high text-on-surface font-label-md text-label-md">
<span class="w-2 h-2 rounded-full bg-secondary animate-pulse"></span>
            Buka / Menerima Pesanan &amp; Hidang Meja
          </span>
<span class="text-on-surface-variant font-body-sm text-body-sm">Dapur Utama: Jl. Pasar Gadang No. 18, Padang</span>
</div>
</div>
<div class="flex flex-wrap items-center gap-space-sm">
<button class="flex items-center gap-space-xs px-space-md py-2.5 rounded-lg bg-surface-container-high hover:bg-surface-container-highest text-on-surface font-label-lg text-label-lg transition-all shadow-sm" id="btn-export-pdf" type="button">
<span class="material-symbols-outlined text-[18px]">picture_as_pdf</span>
<span>Ekspor PDF Menu</span>
</button>
<button class="flex items-center gap-space-xs px-space-md py-2.5 rounded-lg bg-secondary-fixed text-on-secondary-fixed hover:bg-secondary-fixed-dim font-label-lg text-label-lg transition-all shadow-sm" id="btn-bulk-stock" type="button">
<span class="material-symbols-outlined text-[18px]">inventory_2</span>
<span>Update Stok Sekaligus</span>
</button>
<button class="flex items-center gap-space-xs px-space-md py-2.5 rounded-lg bg-primary-container text-on-primary font-label-lg text-label-lg hover:bg-primary transition-all shadow-md" id="btn-add-menu" type="button">
<span class="material-symbols-outlined text-[20px]">add_circle</span>
<span>Tambah Menu Baru</span>
</button>
</div>
</div>
</div>
<!-- Key Metrics Row -->
<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-space-md mb-space-lg">
<!-- Card 1 -->
<div class="bg-surface-container-lowest p-space-md rounded-xl shadow-sm flex items-center justify-between">
<div class="flex flex-col">
<span class="font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider">Total Menu Aktif</span>
<div class="flex items-baseline gap-2 mt-1">
<span class="font-headline-xl text-headline-xl text-primary font-bold">28</span>
<span class="font-label-md text-label-md text-secondary font-semibold">Resep Terdaftar</span>
</div>
<span class="font-body-sm text-body-sm text-on-surface-variant mt-0.5">Semua hidangan tayang di etalase</span>
</div>
<div class="w-12 h-12 rounded-xl bg-surface-container-low flex items-center justify-center text-primary">
<span class="material-symbols-outlined text-[28px]">restaurant</span>
</div>
</div>
<!-- Card 2 -->
<div class="bg-surface-container-lowest p-space-md rounded-xl shadow-sm flex items-center justify-between">
<div class="flex flex-col">
<span class="font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider">Menu Andalan (Signature)</span>
<div class="flex items-baseline gap-2 mt-1">
<span class="font-headline-xl text-headline-xl text-on-surface font-bold">4</span>
<span class="font-label-md text-label-md text-secondary-container text-secondary font-semibold">Pusaka Minang</span>
</div>
<span class="font-body-sm text-body-sm text-on-surface-variant mt-0.5">Tingkat kepuasan 98.4%</span>
</div>
<div class="w-12 h-12 rounded-xl bg-secondary-container/30 flex items-center justify-center text-secondary">
<span class="material-symbols-outlined text-[28px]" style="font-variation-settings: 'FILL' 1;">stars</span>
</div>
</div>
<!-- Card 3 -->
<div class="bg-surface-container-lowest p-space-md rounded-xl shadow-sm flex items-center justify-between">
<div class="flex flex-col">
<span class="font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider">Perhatian Stok</span>
<div class="flex items-baseline gap-2 mt-1">
<span class="font-headline-xl text-headline-xl text-error font-bold">2</span>
<span class="font-label-md text-label-md text-error font-semibold">Menipis (&lt;10 Porsi)</span>
</div>
<span class="font-body-sm text-body-sm text-on-surface-variant mt-0.5">Gulai Tambusu &amp; Cincang Kikil</span>
</div>
<div class="w-12 h-12 rounded-xl bg-error-container/60 flex items-center justify-center text-error">
<span class="material-symbols-outlined text-[28px]">warning</span>
</div>
</div>
<!-- Card 4 -->
<div class="bg-surface-container-lowest p-space-md rounded-xl shadow-sm flex items-center justify-between">
<div class="flex flex-col">
<span class="font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider">Laju Penjualan</span>
<div class="flex items-baseline gap-2 mt-1">
<span class="font-headline-xl text-headline-xl text-on-surface font-bold">180</span>
<span class="font-label-md text-label-md text-on-surface-variant font-semibold">Porsi / Hari</span>
</div>
<div class="flex items-center gap-1 text-secondary text-label-caps font-label-caps mt-0.5">
<span class="material-symbols-outlined text-[14px]">trending_up</span>
<span>+14% dibanding minggu lalu</span>
</div>
</div>
<div class="w-12 h-12 rounded-xl bg-surface-container-low flex items-center justify-center text-primary-container">
<svg class="w-8 h-8 text-primary" fill="none" viewbox="0 0 36 36">
<path d="M4 26 L12 18 L18 22 L32 8" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"></path>
<path d="M24 8 H32 V16" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"></path>
</svg>
</div>
</div>
</div>
<!-- Main Content Grid: Catalog Workspace & Side Panels -->
<div class="grid grid-cols-1 xl:grid-cols-12 gap-space-lg items-start">
<!-- Left / Center 8-Cols: Filters & Menu Master Catalog -->
<div class="xl:col-span-8 flex flex-col gap-space-md">
<!-- Filter Rail & Category Selector -->
<div class="bg-surface-container-lowest p-space-md rounded-xl shadow-sm flex flex-col gap-space-md">
<!-- Horizontal Scrollable Tabs -->
<div class="flex items-center justify-between gap-space-sm pb-1 overflow-x-auto no-scrollbar">
<div class="flex items-center gap-space-xs shrink-0" id="category-tabs">
<button class="px-space-md py-2 rounded-full bg-primary-container text-on-primary font-label-md text-label-md transition-all shadow-sm shrink-0 flex items-center gap-1.5" data-filter="all">
<span>Semua Menu</span>
<span class="px-1.5 py-0.2 rounded-full bg-surface-container-lowest/20 text-on-primary text-[10px]">28</span>
</button>
<button class="px-space-md py-2 rounded-full bg-surface-container-low hover:bg-surface-container-high text-on-surface font-label-md text-label-md transition-all shrink-0 flex items-center gap-1.5" data-filter="utama">
<span>Makanan Utama &amp; Rendang</span>
<span class="px-1.5 py-0.2 rounded-full bg-surface-container text-on-surface-variant text-[10px]">12</span>
</button>
<button class="px-space-md py-2 rounded-full bg-surface-container-low hover:bg-surface-container-high text-on-surface font-label-md text-label-md transition-all shrink-0 flex items-center gap-1.5" data-filter="ayam-daging">
<span>Lauk Ayam &amp; Daging</span>
<span class="px-1.5 py-0.2 rounded-full bg-surface-container text-on-surface-variant text-[10px]">8</span>
</button>
<button class="px-space-md py-2 rounded-full bg-surface-container-low hover:bg-surface-container-high text-on-surface font-label-md text-label-md transition-all shrink-0 flex items-center gap-1.5" data-filter="sayur-gulai">
<span>Sayur &amp; Gulai</span>
<span class="px-1.5 py-0.2 rounded-full bg-surface-container text-on-surface-variant text-[10px]">5</span>
</button>
<button class="px-space-md py-2 rounded-full bg-surface-container-low hover:bg-surface-container-high text-on-surface font-label-md text-label-md transition-all shrink-0 flex items-center gap-1.5" data-filter="minuman">
<span>Minuman Tradisional</span>
<span class="px-1.5 py-0.2 rounded-full bg-surface-container text-on-surface-variant text-[10px]">3</span>
</button>
</div>
</div>
<!-- Search Bar and Secondary Stock Status Filter -->
<div class="flex flex-col sm:flex-row items-center justify-between gap-space-sm pt-2 bg-surface-container-low/40 p-space-sm rounded-lg">
<div class="relative w-full sm:w-80">
<span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline text-[18px]">search</span>
<input class="w-full pl-9 pr-3 py-2 rounded-lg bg-surface-container-lowest text-on-surface font-body-sm text-body-sm placeholder:text-outline focus:outline-none shadow-sm" id="search-menu-input" placeholder="Cari nama lauk, bumbu, nomor SKU..." type="text"/>
</div>
<div class="flex items-center gap-space-xs w-full sm:w-auto justify-end">
<span class="text-on-surface-variant font-label-caps text-label-caps shrink-0">Status Stok:</span>
<select class="bg-surface-container-lowest font-label-md text-label-md text-on-surface px-3 py-2 rounded-lg shadow-sm focus:outline-none" id="stock-filter">
<option value="all">Semua Ketersediaan</option>
<option value="ready">Tersedia Banyak</option>
<option value="low">Stok Menipis (&lt;10)</option>
<option value="out">Habis (Sold Out)</option>
</select>
<button class="p-2 bg-surface-container-lowest rounded-lg text-on-surface-variant hover:text-on-surface shadow-sm" title="Pilihan Susunan">
<span class="material-symbols-outlined text-[18px]">swap_vert</span>
</button>
</div>
</div>
</div>
<!-- Menu Items List -->
<div class="flex flex-col gap-space-sm" id="menu-items-container">
<!-- Item 1: Ayam Pop Resep 1949 -->
<div class="bg-surface-container-lowest p-space-md rounded-xl shadow-sm hover:shadow-md transition-shadow flex flex-col md:flex-row md:items-center justify-between gap-space-md relative overflow-hidden group">
<div class="absolute left-0 top-0 bottom-0 w-1.5 bg-primary-container"></div>
<div class="flex items-start sm:items-center gap-space-md min-w-0">
<div class="relative w-20 h-20 sm:w-24 sm:h-24 rounded-lg overflow-hidden shrink-0 bg-surface-container">
<img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" data-alt="Close-up photograph of authentic Minang Ayam Pop cooked with garlic and coconut water, served with deep red tomato sambal lado, rustic heritage plate, warm ambient culinary light, high definition food photography." src="https://lh3.googleusercontent.com/aida-public/AB6AXuCFMGMzrhlm0g2oUGMjW2mhLrjpCk0oK_BnSX-ZEl4j6QpRCdae9Xuy4CwfvYreqxpSk_jAVlW_65jO1l25GB4Vq1SiXkWel_E1nKChoT4XiRleRfom2_sK2F9aMvnl55Kmi0VaFGDYjSDNv5mPi6k1sQeI6ofNdwtHbjlyBbidKZTu-HxzFtSTvNWtOzVI3h78IwQA6RwMv2b3GbYoAOz79lcgpZmi3P-mPx2T4FhoaApNqFl8b32buQ"/>
<span class="absolute bottom-1 right-1 px-1.5 py-0.5 rounded bg-surface/90 font-label-caps text-[10px] font-bold text-primary">#1 Best</span>
</div>
<div class="flex flex-col gap-1 min-w-0">
<div class="flex flex-wrap items-center gap-1.5">
<span class="px-2 py-0.5 rounded-full bg-secondary-container text-on-secondary-container font-label-caps text-label-caps">Signature / Terlaris</span>
<span class="px-2 py-0.5 rounded-full bg-surface-container-low text-on-surface-variant font-label-caps text-label-caps">Lauk Ayam</span>
<span class="text-on-surface-variant font-body-sm text-[11px]">SKU: AP-1949-01</span>
</div>
<h3 class="font-title-md text-title-md text-on-surface truncate">Ayam Pop Resep Asli 1949</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant line-clamp-1">Ayam kampung muda dimasak air kelapa segar, disajikan bersama saus cabai tomat khas Bukit Tinggi.</p>
<div class="flex items-center gap-space-md mt-1">
<span class="font-headline-sm text-headline-sm text-primary font-bold">Rp 22.000 <span class="text-body-sm text-on-surface-variant font-normal">/ potong</span></span>
<span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-surface-container-high text-on-surface font-label-md text-label-md">
<span class="w-2 h-2 rounded-full bg-secondary"></span>
                  Tersedia (Sisa 45 potong)
                </span>
</div>
</div>
</div>
<div class="flex items-center justify-between md:justify-end gap-space-md pt-space-xs md:pt-0 shrink-0">
<!-- Toggle Switch -->
<div class="flex flex-col items-end gap-1">
<label class="relative inline-flex items-center cursor-pointer">
<input checked="" class="sr-only peer" type="checkbox"/>
<div class="w-11 h-6 bg-surface-container-high peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-surface peer-checked:bg-primary-container after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-surface after:rounded-full after:h-5 after:w-5 after:transition-all"></div>
</label>
<span class="font-label-caps text-[10px] text-primary font-semibold">Tersedia di Menu</span>
</div>
<div class="flex items-center gap-1">
<button class="p-2 rounded-lg bg-surface-container-low hover:bg-surface-container-high text-on-surface transition-colors" title="Ubah Resep &amp; Harga">
<span class="material-symbols-outlined text-[18px]">edit</span>
</button>
<button class="p-2 rounded-lg bg-surface-container-low hover:bg-surface-container-high text-on-surface-variant hover:text-error transition-colors" title="Nonaktifkan / Hapus">
<span class="material-symbols-outlined text-[18px]">delete</span>
</button>
</div>
</div>
</div>
<!-- Item 2: Rendang Darek Daging Sapi -->
<div class="bg-surface-container-lowest p-space-md rounded-xl shadow-sm hover:shadow-md transition-shadow flex flex-col md:flex-row md:items-center justify-between gap-space-md relative overflow-hidden group">
<div class="absolute left-0 top-0 bottom-0 w-1.5 bg-secondary"></div>
<div class="flex items-start sm:items-center gap-space-md min-w-0">
<div class="relative w-20 h-20 sm:w-24 sm:h-24 rounded-lg overflow-hidden shrink-0 bg-surface-container">
<img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" data-alt="Traditional dark caramelized Minangkabau beef rendang cubes glistening with rich coconut oil spices, cooked slowly over firewood, authentic Padang restaurant plating, deep dark brown tones, ultra detailed culinary shot." src="https://lh3.googleusercontent.com/aida-public/AB6AXuDQLFk5XXkQkbpipKKtNwuLurpgUQOwTrlZBHfAzxjglA9YEEMX5YvL3SpdnShfP-ZGTg9-9jKXy4nWTziN5v5Hc-fFOBR2TMf-Woz-rtsxg7J3dcCHxwJe8J4ih4m_g3M0MvZ4XuzOwVDxmlNgBhQ5wh-GUD_lzVoU9gTJ4FGox4jjB_gWq3DfcBif1jUd7YgoQ7vaOac84W728sDEzYVUalES7hcfBh4monoNH2PAYTWL_hfhslaDKw"/>
<span class="absolute bottom-1 right-1 px-1.5 py-0.5 rounded bg-surface/90 font-label-caps text-[10px] font-bold text-secondary">Pusaka</span>
</div>
<div class="flex flex-col gap-1 min-w-0">
<div class="flex flex-wrap items-center gap-1.5">
<span class="px-2 py-0.5 rounded-full bg-secondary-fixed text-on-secondary-fixed font-label-caps text-label-caps">Resep Warisan Pusaka</span>
<span class="px-2 py-0.5 rounded-full bg-surface-container-high text-primary font-label-caps text-label-caps flex items-center gap-0.5">
<span class="material-symbols-outlined text-[12px]">flight_takeoff</span>
                  Vakum Bandara Aktif
                </span>
<span class="text-on-surface-variant font-body-sm text-[11px]">SKU: RD-DAREK-02</span>
</div>
<h3 class="font-title-md text-title-md text-on-surface truncate">Rendang Darek Daging Sapi Pilihan</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant line-clamp-1">Dimasak perlahan 8 jam dengan kelapa parut santan kental dan 16 macam rempah Luhak Nan Tigo.</p>
<div class="flex items-center gap-space-md mt-1">
<span class="font-headline-sm text-headline-sm text-primary font-bold">Rp 24.000 <span class="text-body-sm text-on-surface-variant font-normal">/ potong</span></span>
<span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-surface-container-high text-on-surface font-label-md text-label-md">
<span class="w-2 h-2 rounded-full bg-secondary"></span>
                  Tersedia (Sisa 60 potong)
                </span>
</div>
</div>
</div>
<div class="flex items-center justify-between md:justify-end gap-space-md pt-space-xs md:pt-0 shrink-0">
<div class="flex flex-col items-end gap-1">
<label class="relative inline-flex items-center cursor-pointer">
<input checked="" class="sr-only peer" type="checkbox"/>
<div class="w-11 h-6 bg-surface-container-high peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-surface peer-checked:bg-primary-container after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-surface after:rounded-full after:h-5 after:w-5 after:transition-all"></div>
</label>
<span class="font-label-caps text-[10px] text-primary font-semibold">Tersedia di Menu</span>
</div>
<div class="flex items-center gap-1">
<button class="p-2 rounded-lg bg-surface-container-low hover:bg-surface-container-high text-on-surface transition-colors" title="Ubah Resep &amp; Harga">
<span class="material-symbols-outlined text-[18px]">edit</span>
</button>
<button class="p-2 rounded-lg bg-surface-container-low hover:bg-surface-container-high text-on-surface-variant hover:text-error transition-colors" title="Nonaktifkan / Hapus">
<span class="material-symbols-outlined text-[18px]">delete</span>
</button>
</div>
</div>
</div>
<!-- Item 3: Gulai Tambusu Telur (STOK MENIPIS) -->
<div class="bg-surface-container-lowest p-space-md rounded-xl shadow-sm hover:shadow-md transition-shadow flex flex-col md:flex-row md:items-center justify-between gap-space-md relative overflow-hidden group">
<div class="absolute left-0 top-0 bottom-0 w-1.5 bg-error"></div>
<div class="flex items-start sm:items-center gap-space-md min-w-0">
<div class="relative w-20 h-20 sm:w-24 sm:h-24 rounded-lg overflow-hidden shrink-0 bg-surface-container">
<img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" data-alt="Traditional Sumatran Gulai Tambusu beef intestine stuffed with egg and tofu mix simmering in thick yellow turmeric and coconut curry broth, steaming hot, authentic Minang culinary presentation." src="https://lh3.googleusercontent.com/aida-public/AB6AXuAuODuHCA6jdXxzW6bvfOOYvozxI5oKjwxWdU4fp5EBIw5yYTqmZHuSCVT6brHRplHCYSAs5r9AA6xyZ7rcOcZGm_Mxq4z84lZSL_ZeWtuy-PLbHwkroLa7SLjBUIJHBPYuhkm7I4pw_AbxTxdA6E6JGY-IZgQR5JiZWQ3PBcXDkr0LP8INJC_iS2tCemNd3G9nc2n9WEay3xeNMzcWrMSZlb8tSdAThYrJaWbddpnyPD6Ch7XEK2pt9g"/>
<span class="absolute bottom-1 right-1 px-1.5 py-0.5 rounded bg-error-container text-on-error-container font-label-caps text-[10px] font-bold">Kritis</span>
</div>
<div class="flex flex-col gap-1 min-w-0">
<div class="flex flex-wrap items-center gap-1.5">
<span class="px-2 py-0.5 rounded-full bg-error-container text-on-error-container font-label-caps text-label-caps flex items-center gap-1">
<span class="material-symbols-outlined text-[12px]">priority_high</span>
                  Stok Menipis
                </span>
<span class="px-2 py-0.5 rounded-full bg-surface-container-low text-on-surface-variant font-label-caps text-label-caps">Sayur &amp; Gulai</span>
<span class="text-on-surface-variant font-body-sm text-[11px]">SKU: GL-TAMB-03</span>
</div>
<h3 class="font-title-md text-title-md text-on-surface truncate">Gulai Tambusu Isian Telur &amp; Tahu</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant line-clamp-1">Usus sapi muda empuk dengan isian adonan telur bebek rempah dalam kuah santan kuning kental gurih.</p>
<div class="flex items-center gap-space-md mt-1">
<span class="font-headline-sm text-headline-sm text-primary font-bold">Rp 22.000 <span class="text-body-sm text-on-surface-variant font-normal">/ porsi</span></span>
<span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-error-container text-on-error-container font-label-md text-label-md font-semibold">
<span class="w-2 h-2 rounded-full bg-error animate-ping"></span>
                  Sisa 6 porsi (Segera Habis)
                </span>
</div>
</div>
</div>
<div class="flex items-center justify-between md:justify-end gap-space-md pt-space-xs md:pt-0 shrink-0">
<div class="flex flex-col items-end gap-1">
<label class="relative inline-flex items-center cursor-pointer">
<input checked="" class="sr-only peer" type="checkbox"/>
<div class="w-11 h-6 bg-surface-container-high peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-surface peer-checked:bg-primary-container after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-surface after:rounded-full after:h-5 after:w-5 after:transition-all"></div>
</label>
<span class="font-label-caps text-[10px] text-error font-semibold">Perlu Restok Dapur</span>
</div>
<div class="flex items-center gap-1">
<button class="p-2 rounded-lg bg-surface-container-low hover:bg-surface-container-high text-on-surface transition-colors" title="Ubah Resep &amp; Harga">
<span class="material-symbols-outlined text-[18px]">edit</span>
</button>
<button class="p-2 rounded-lg bg-surface-container-low hover:bg-surface-container-high text-on-surface-variant hover:text-error transition-colors" title="Nonaktifkan / Hapus">
<span class="material-symbols-outlined text-[18px]">delete</span>
</button>
</div>
</div>
</div>
<!-- Item 4: Dendeng Batokok Lado Mudo -->
<div class="bg-surface-container-lowest p-space-md rounded-xl shadow-sm hover:shadow-md transition-shadow flex flex-col md:flex-row md:items-center justify-between gap-space-md relative overflow-hidden group">
<div class="absolute left-0 top-0 bottom-0 w-1.5 bg-outline-variant"></div>
<div class="flex items-start sm:items-center gap-space-md min-w-0">
<div class="relative w-20 h-20 sm:w-24 sm:h-24 rounded-lg overflow-hidden shrink-0 bg-surface-container">
<img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" data-alt="Traditional Sumatran Dendeng Batokok, tender pounded beef slice topped generously with coarse crushed green chili sambal lado mudo, olive green accents, vibrant appetizing street food presentation." src="https://lh3.googleusercontent.com/aida-public/AB6AXuB0cMBMdXvjDtJGtbRa1XfS7KMzNIpAMq8vyUY3OeBr4N2DmcKkxjgxwzSNcMB1iZB-1uc5u0GTwODQgKqyYxoPzTSfQrLXE2bd8pPNOpF0YuPf-LPDfTPlI_8Jyqcqwjj3YOCsnoimFAnr6lAO78M6BSKHjYbnH2pLZieXmhSpuBf9FYT_xR1qc4IjjG8nI5MeaUoTPTG_0BnAHRsuXiK9ZHMPJMXDheXSZ4JOb5maKkILT64irXZeQQ"/>
</div>
<div class="flex flex-col gap-1 min-w-0">
<div class="flex flex-wrap items-center gap-1.5">
<span class="px-2 py-0.5 rounded-full bg-surface-container-low text-on-surface font-label-caps text-label-caps">Lauk Daging</span>
<span class="px-2 py-0.5 rounded-full bg-surface-container-low text-on-surface-variant font-label-caps text-label-caps">Pedas Segar</span>
<span class="text-on-surface-variant font-body-sm text-[11px]">SKU: DD-BTM-04</span>
</div>
<h3 class="font-title-md text-title-md text-on-surface truncate">Dendeng Batokok Lado Mudo</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant line-clamp-1">Daging sapi bagian gandik dipukul pipih lembut, dibakar di atas arang kelapa dan dilumuri cabai hijau uleg kasar.</p>
<div class="flex items-center gap-space-md mt-1">
<span class="font-headline-sm text-headline-sm text-primary font-bold">Rp 23.000 <span class="text-body-sm text-on-surface-variant font-normal">/ porsi</span></span>
<span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-surface-container-high text-on-surface font-label-md text-label-md">
<span class="w-2 h-2 rounded-full bg-secondary"></span>
                  Tersedia (Sisa 30 potong)
                </span>
</div>
</div>
</div>
<div class="flex items-center justify-between md:justify-end gap-space-md pt-space-xs md:pt-0 shrink-0">
<div class="flex flex-col items-end gap-1">
<label class="relative inline-flex items-center cursor-pointer">
<input checked="" class="sr-only peer" type="checkbox"/>
<div class="w-11 h-6 bg-surface-container-high peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-surface peer-checked:bg-primary-container after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-surface after:rounded-full after:h-5 after:w-5 after:transition-all"></div>
</label>
<span class="font-label-caps text-[10px] text-primary font-semibold">Tersedia di Menu</span>
</div>
<div class="flex items-center gap-1">
<button class="p-2 rounded-lg bg-surface-container-low hover:bg-surface-container-high text-on-surface transition-colors" title="Ubah Resep &amp; Harga">
<span class="material-symbols-outlined text-[18px]">edit</span>
</button>
<button class="p-2 rounded-lg bg-surface-container-low hover:bg-surface-container-high text-on-surface-variant hover:text-error transition-colors" title="Nonaktifkan / Hapus">
<span class="material-symbols-outlined text-[18px]">delete</span>
</button>
</div>
</div>
</div>
<!-- Item 5: Teh Talua 5 Tingkat -->
<div class="bg-surface-container-lowest p-space-md rounded-xl shadow-sm hover:shadow-md transition-shadow flex flex-col md:flex-row md:items-center justify-between gap-space-md relative overflow-hidden group">
<div class="absolute left-0 top-0 bottom-0 w-1.5 bg-secondary-container"></div>
<div class="flex items-start sm:items-center gap-space-md min-w-0">
<div class="relative w-20 h-20 sm:w-24 sm:h-24 rounded-lg overflow-hidden shrink-0 bg-surface-container">
<img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" data-alt="Traditional West Sumatran Teh Talua egg tea in a tall clear glass showing distinct layered gradients from frothy crema foam to dark brewed black tea, garnished with fresh lime wedge, warm morning lighting." src="https://lh3.googleusercontent.com/aida-public/AB6AXuC0mybED7zpWS1ZB9nYyOcJY01QcFPbdLnVH6PdA7m0JdvYOAyk6EJwsXIpHzLMy8HeDuLK8tcpIMl1jY7MBVyV8IjniKN8sZcgbKaRUIAeRWSilR5E64H2iDwYrtRgoqRibXGkrD0M5nlElEFmOKMB0yQTwD4sd4UjmVQQgEpcvPUzim9a-kWWnfeStZK6i0eu8i0nycWeE0HuMaIK5muerBW9a2roC0PZesiwoXRoeByRXr5oebgywg"/>
</div>
<div class="flex flex-col gap-1 min-w-0">
<div class="flex flex-wrap items-center gap-1.5">
<span class="px-2 py-0.5 rounded-full bg-surface-container-low text-on-surface font-label-caps text-label-caps">Minuman Tradisional</span>
<span class="px-2 py-0.5 rounded-full bg-secondary-fixed text-on-secondary-fixed font-label-caps text-label-caps">Khas Bukittinggi</span>
<span class="text-on-surface-variant font-body-sm text-[11px]">SKU: MN-TT5-05</span>
</div>
<h3 class="font-title-md text-title-md text-on-surface truncate">Teh Talua 5 Tingkat Jeruk Nipis</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant line-clamp-1">Seduhan teh hitam pekat dikocok telur bebek dan gula tebu alami hingga berbusa tebal lima gradasi.</p>
<div class="flex items-center gap-space-md mt-1">
<span class="font-headline-sm text-headline-sm text-primary font-bold">Rp 15.000 <span class="text-body-sm text-on-surface-variant font-normal">/ gelas</span></span>
<span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-surface-container-high text-on-surface font-label-md text-label-md">
<span class="w-2 h-2 rounded-full bg-secondary"></span>
                  Tersedia Tanpa Batas (Bahan Siap)
                </span>
</div>
</div>
</div>
<div class="flex items-center justify-between md:justify-end gap-space-md pt-space-xs md:pt-0 shrink-0">
<div class="flex flex-col items-end gap-1">
<label class="relative inline-flex items-center cursor-pointer">
<input checked="" class="sr-only peer" type="checkbox"/>
<div class="w-11 h-6 bg-surface-container-high peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-surface peer-checked:bg-primary-container after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-surface after:rounded-full after:h-5 after:w-5 after:transition-all"></div>
</label>
<span class="font-label-caps text-[10px] text-primary font-semibold">Tersedia di Menu</span>
</div>
<div class="flex items-center gap-1">
<button class="p-2 rounded-lg bg-surface-container-low hover:bg-surface-container-high text-on-surface transition-colors" title="Ubah Resep &amp; Harga">
<span class="material-symbols-outlined text-[18px]">edit</span>
</button>
<button class="p-2 rounded-lg bg-surface-container-low hover:bg-surface-container-high text-on-surface-variant hover:text-error transition-colors" title="Nonaktifkan / Hapus">
<span class="material-symbols-outlined text-[18px]">delete</span>
</button>
</div>
</div>
</div>
<!-- Item 6: Es Tebak Minang (HABIS / SOLD OUT) -->
<div class="bg-surface-container-lowest p-space-md rounded-xl shadow-sm opacity-80 hover:opacity-100 transition-all flex flex-col md:flex-row md:items-center justify-between gap-space-md relative overflow-hidden group">
<div class="absolute left-0 top-0 bottom-0 w-1.5 bg-outline"></div>
<div class="flex items-start sm:items-center gap-space-md min-w-0">
<div class="relative w-20 h-20 sm:w-24 sm:h-24 rounded-lg overflow-hidden shrink-0 bg-surface-container-high">
<img class="w-full h-full object-cover grayscale group-hover:grayscale-0 transition-all duration-300" data-alt="Traditional Minang iced dessert Es Tebak in a glass bowl filled with shaved ice, cendol tebak, fermented black glutinous rice tapai ketan hitam, condensed milk and red syrup." src="https://lh3.googleusercontent.com/aida-public/AB6AXuCe6qEkiEjRg4VkdrZZXBYjtF5irR-0ObTHxf7Px8d5FYm9Nt4FNUQWpPp0MbsrTdJ1vDEDu9UYbs7prSCx1iv6XGyE84b33F9H9jEcRNGLP9QXVevzkq-zYyhYfOsk_sHoH5IJ0D3OTXpQRT7QAls-YHG8YUdDg0Q44HQJQQUKqAqtdjkDDwH_GeXutl-GlHX-9tQud4QB-E0cYA_pT_Unnleix1A4ENLOQ63CTePx7qO9dB3y0lmm_A"/>
<div class="absolute inset-0 bg-surface-dim/60 flex items-center justify-center">
<span class="px-2 py-0.5 rounded bg-tertiary text-on-tertiary font-label-caps text-[10px] font-bold">HABIS</span>
</div>
</div>
<div class="flex flex-col gap-1 min-w-0">
<div class="flex flex-wrap items-center gap-1.5">
<span class="px-2 py-0.5 rounded-full bg-surface-container-high text-on-surface-variant font-label-caps text-label-caps">Minuman Dingin</span>
<span class="px-2 py-0.5 rounded-full bg-surface-container-highest text-on-surface-variant font-label-caps text-label-caps">Pencuci Mulut</span>
<span class="text-on-surface-variant font-body-sm text-[11px]">SKU: MN-TBK-06</span>
</div>
<h3 class="font-title-md text-title-md text-on-surface truncate line-through decoration-outline">Es Tebak Minang Komplit</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant line-clamp-1">Olahan tebak kenyal tepung beras, tapai ketan hitam legit, cincau hijau, santan gurih, dan sirup merah.</p>
<div class="flex items-center gap-space-md mt-1">
<span class="font-headline-sm text-headline-sm text-outline font-bold">Rp 18.000 <span class="text-body-sm text-on-surface-variant font-normal">/ mangkuk</span></span>
<span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-surface-container-highest text-on-surface-variant font-label-md text-label-md">
<span class="w-2 h-2 rounded-full bg-outline"></span>
                  Habis (Sold Out Sementara)
                </span>
</div>
</div>
</div>
<div class="flex items-center justify-between md:justify-end gap-space-md pt-space-xs md:pt-0 shrink-0">
<div class="flex flex-col items-end gap-1">
<label class="relative inline-flex items-center cursor-pointer">
<input class="sr-only peer" type="checkbox"/>
<div class="w-11 h-6 bg-surface-container-high peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-surface peer-checked:bg-primary-container after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-surface after:rounded-full after:h-5 after:w-5 after:transition-all"></div>
</label>
<span class="font-label-caps text-[10px] text-outline font-semibold">Nonaktif</span>
</div>
<div class="flex items-center gap-1">
<button class="p-2 rounded-lg bg-surface-container-low hover:bg-surface-container-high text-on-surface transition-colors" title="Ubah Resep &amp; Harga">
<span class="material-symbols-outlined text-[18px]">edit</span>
</button>
<button class="p-2 rounded-lg bg-surface-container-low hover:bg-surface-container-high text-on-surface-variant hover:text-error transition-colors" title="Nonaktifkan / Hapus">
<span class="material-symbols-outlined text-[18px]">delete</span>
</button>
</div>
</div>
</div>
</div>
<!-- Pagination / Footer Catalog Data -->
<div class="flex items-center justify-between p-space-md bg-surface-container-lowest rounded-xl shadow-sm mt-space-sm">
<span class="font-body-sm text-body-sm text-on-surface-variant">Menampilkan 6 dari 28 resep kuliner aktif</span>
<div class="flex items-center gap-1">
<button class="px-3 py-1.5 rounded-lg bg-surface-container-high text-on-surface font-label-md text-label-md disabled:opacity-50" disabled="">Sebelumnya</button>
<button class="w-8 h-8 rounded-lg bg-primary-container text-on-primary font-label-md text-label-md flex items-center justify-center">1</button>
<button class="w-8 h-8 rounded-lg bg-surface-container-low text-on-surface hover:bg-surface-container-high font-label-md text-label-md flex items-center justify-center">2</button>
<button class="w-8 h-8 rounded-lg bg-surface-container-low text-on-surface hover:bg-surface-container-high font-label-md text-label-md flex items-center justify-center">3</button>
<button class="px-3 py-1.5 rounded-lg bg-surface-container-high text-on-surface font-label-md text-label-md">Berikutnya</button>
</div>
</div>
</div>
<!-- Right 4-Cols: Operational Stock Control & Specialized Service Panel -->
<div class="xl:col-span-4 flex flex-col gap-space-md">
<!-- BIM Airport Vacuum Ready Card -->
<div class="bg-gradient-to-br from-primary-container to-primary text-on-primary p-space-lg rounded-xl shadow-md relative overflow-hidden">
<div class="absolute -right-8 -bottom-8 w-36 h-36 bg-surface-container-lowest/10 rounded-full blur-xl pointer-events-none"></div>
<div class="relative z-10 flex flex-col gap-space-sm">
<div class="flex items-center justify-between">
<span class="px-2.5 py-1 rounded-full bg-secondary-container text-on-secondary-container font-label-caps text-label-caps flex items-center gap-1">
<span class="material-symbols-outlined text-[14px]">flight</span>
              PROGRAM KHUSUS
            </span>
<label class="relative inline-flex items-center cursor-pointer">
<input checked="" class="sr-only peer" type="checkbox"/>
<div class="w-9 h-5 bg-tertiary-container/80 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-surface peer-checked:bg-secondary-container after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-surface after:rounded-full after:h-4 after:w-4 after:transition-all"></div>
</label>
</div>
<h2 class="font-headline-sm text-headline-sm font-bold text-on-primary">Layanan Siap Terbang (Vakum Bandara BIM)</h2>
<p class="font-body-sm text-body-sm text-tertiary-fixed opacity-90 leading-relaxed">
            Aktifkan pemesanan kemasan vakum anti-bocor berstandar aviasi untuk rendang dan dendeng bagi wisatawan yang terbang lewat Bandara Minangkabau.
          </p>
<div class="pt-2 flex flex-col gap-2">
<div class="flex items-center justify-between text-body-sm">
<span class="text-tertiary-fixed">Biaya Tambahan Vakum:</span>
<span class="font-title-md text-secondary-fixed">Rp 5.000 / paket</span>
</div>
<div class="flex items-center justify-between text-body-sm">
<span class="text-tertiary-fixed">Kapasitas Box Pesawat Hari Ini:</span>
<span class="font-title-md text-on-primary">Sisa 24 Box</span>
</div>
</div>
</div>
</div>
<!-- Quick Kitchen Preparation Parameters -->
<div class="bg-surface-container-lowest p-space-md rounded-xl shadow-sm flex flex-col gap-space-md">
<div class="flex items-center justify-between pb-2 border-b border-surface-container-high/60">
<div class="flex items-center gap-space-xs">
<span class="material-symbols-outlined text-primary text-[20px]">timer</span>
<h3 class="font-title-md text-title-md text-on-surface">Parameter Dapur &amp; Waktu</h3>
</div>
<span class="font-label-caps text-label-caps text-secondary font-bold">LIVE SYNC</span>
</div>
<div class="flex flex-col gap-space-sm">
<div class="flex flex-col gap-1">
<label class="font-label-md text-label-md text-on-surface">Estimasi Waktu Hidang Meja</label>
<div class="flex items-center gap-space-xs">
<button class="px-3 py-1.5 rounded-lg bg-surface-container text-on-surface hover:bg-surface-container-high font-label-md text-label-md">-</button>
<div class="flex-1 py-1.5 px-3 rounded-lg bg-surface-container-low text-center font-title-md text-on-surface">
                10 - 15 Menit
              </div>
<button class="px-3 py-1.5 rounded-lg bg-surface-container text-on-surface hover:bg-surface-container-high font-label-md text-label-md">+</button>
</div>
<span class="font-body-sm text-[11px] text-on-surface-variant">Ditampilkan pada aplikasi pelanggan saat memilih meja.</span>
</div>
<div class="flex flex-col gap-1 pt-2">
<label class="font-label-md text-label-md text-on-surface">Diskon Paket Rombongan (Min. 8 Orang)</label>
<div class="flex items-center justify-between p-space-sm rounded-lg bg-surface-container-low">
<div class="flex flex-col">
<span class="font-title-md text-title-md text-primary font-bold">10% Potongan</span>
<span class="font-body-sm text-[12px] text-on-surface-variant">Khusus Reservasi Meja Gadang</span>
</div>
<label class="relative inline-flex items-center cursor-pointer">
<input checked="" class="sr-only peer" type="checkbox"/>
<div class="w-10 h-5 bg-surface-container-high peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-surface peer-checked:bg-primary after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-surface after:rounded-full after:h-4 after:w-4 after:transition-all"></div>
</label>
</div>
</div>
<div class="flex flex-col gap-1 pt-2">
<label class="font-label-md text-label-md text-on-surface">Status Pengawasan Kebersihan Dapur (Halal)</label>
<div class="flex items-center gap-space-sm p-space-sm rounded-lg bg-surface-container-low">
<span class="material-symbols-outlined text-secondary text-[24px]">verified_user</span>
<div class="flex flex-col">
<span class="font-label-md text-label-md text-on-surface">Sertifikasi Halal MUI Sumbar</span>
<span class="font-body-sm text-[11px] text-on-surface-variant">No: ID13110000492190822 (Aktif)</span>
</div>
</div>
</div>
</div>
<button class="w-full py-2.5 rounded-lg bg-surface-container-high hover:bg-surface-container-highest text-on-surface font-label-lg text-label-lg transition-all text-center">
          Simpan Preferensi Dapur
        </button>
</div>
<!-- Quick Operational Stock Restock Notice -->
<div class="bg-surface-container-lowest p-space-md rounded-xl shadow-sm flex flex-col gap-space-sm">
<div class="flex items-center gap-space-xs text-error">
<span class="material-symbols-outlined text-[20px]">notifications_active</span>
<h3 class="font-title-md text-title-md text-on-surface">Peringatan Pengadaan Bahan Baku</h3>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant">
          Pemasok santan segar dari Pasar Lubuk Buaya dijadwalkan tiba pukul 14.30 WIB untuk persiapan gulai sesi santap malam.
        </p>
<div class="flex items-center justify-between p-2 rounded-lg bg-surface-container-low text-body-sm">
<span class="text-on-surface">Kebutuhan Kelapa Parut:</span>
<span class="font-title-md text-on-surface">40 Butir Sisa</span>
</div>
<button class="mt-1 w-full py-2 rounded-lg bg-secondary text-on-secondary font-label-md text-label-md hover:bg-secondary/90 transition-colors">
          Kontak Pemasok Bahan Baku
        </button>
</div>
</div>
</div>
<!-- Inline Script for Interactive Dashboard Functions -->
<script>
    // Tab switching micro-interactions
    const tabButtons = document.querySelectorAll('#category-tabs button');
    tabButtons.forEach(btn => {
      btn.addEventListener('click', () => {
        tabButtons.forEach(b => {
          b.className = 'px-space-md py-2 rounded-full bg-surface-container-low hover:bg-surface-container-high text-on-surface font-label-md text-label-md transition-all shrink-0 flex items-center gap-1.5';
        });
        btn.className = 'px-space-md py-2 rounded-full bg-primary-container text-on-primary font-label-md text-label-md transition-all shadow-sm shrink-0 flex items-center gap-1.5';
      });
    });

    // Quick Search Filtering demo
    const searchInput = document.getElementById('search-menu-input');
    const menuContainer = document.getElementById('menu-items-container');
    if (searchInput && menuContainer) {
      searchInput.addEventListener('input', (e) => {
        const query = e.target.value.toLowerCase();
        const items = menuContainer.children;
        Array.from(items).forEach(item => {
          const text = item.textContent.toLowerCase();
          if (text.includes(query)) {
            item.style.display = 'flex';
          } else {
            item.style.display = 'none';
          }
        });
      });
    }

    // Modal / Toast Trigger mockup for Tambah Menu Baru
    const addMenuBtn = document.getElementById('btn-add-menu');
    if (addMenuBtn) {
      addMenuBtn.addEventListener('click', () => {
        alert('Membuka Form Tambah Menu Masakan Minang Baru: Siapkan nama lauk, takaran bumbu resep, dan foto resolusi tinggi.');
      });
    }

    // Bulk Stock Modal mockup
    const bulkBtn = document.getElementById('btn-bulk-stock');
    if (bulkBtn) {
      bulkBtn.addEventListener('click', () => {
        alert('Mode Update Stok Cepat Aktif: Anda dapat mengubah kuota porsi harian secara langsung.');
      });
    }

    // PDF Export mockup
    const exportBtn = document.getElementById('btn-export-pdf');
    if (exportBtn) {
      exportBtn.addEventListener('click', () => {
        alert('Mempersiapkan dokumen PDF Katalog Menu RM Selamat berlogo resmi RuangPadang...');
      });
    }
  </script>
</div></main></div></body></html>

    <div class="mt-6">
        {{ $products->links() }}
    </div>
@endsection
