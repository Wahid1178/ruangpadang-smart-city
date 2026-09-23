@extends('layouts.dashboard')

@section('title', 'Pengaturan Gerai & Profil Operasional')

@section('content')
    <div class="mb-6">
        <h1 class="font-jakarta font-bold text-[24px] text-[#1E2124]">Pengaturan Gerai & Profil Operasional</h1>
        <p class="text-[#64748B] text-sm mt-1">Kelola informasi bisnis, legalitas, dan jam operasional {{ $mitra->business_name }}.</p>
    </div>

    <form action="{{ route('mitra.profile.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PUT')

        <!DOCTYPE html>

<html lang="id"><head><meta charset="utf-8"/><meta content="width=device-width, initial-scale=1.0" name="viewport"/><meta content="web_dashboard" name="shell-type"/><link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet"/><link href="https://fonts.googleapis.com" rel="preconnect"/><link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/><link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&amp;family=Plus+Jakarta+Sans:wght@600;700;800&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/><style>@layer base{html,body{margin:0;padding:0;}body{overscroll-behavior:none;}main>:first-child{margin-top:0!important;}main>:last-child{margin-bottom:0!important;}}::-webkit-scrollbar{display:none;}</style><script src="https://cdn.tailwindcss.com"></script><script id="tailwind-config">tailwind.config={darkMode:"class",theme:{extend:{colors:{"error-container":"#ffdad6","surface-container-highest":"#e2e3e0","on-primary-fixed-variant":"#881c24","secondary":"#795900","tertiary-fixed":"#e1e2e6","primary-container":"#8b1e26","surface-bright":"#f9f9f6","on-tertiary-container":"#b6b8bc","surface-tint":"#a93539","inverse-primary":"#ffb3b1","primary":"#6b0212","on-background":"#1a1c1b","on-primary-container":"#ff9d9b","surface-variant":"#e2e3e0","on-secondary-container":"#715300","primary-fixed-dim":"#ffb3b1","surface-container-high":"#e8e8e5","on-secondary-fixed":"#261a00","surface-dim":"#dadad7","surface-container-low":"#f4f4f1","inverse-surface":"#2f312f","on-error-container":"#93000a","on-primary":"#ffffff","on-error":"#ffffff","on-surface-variant":"#574140","on-tertiary-fixed":"#191c1f","primary-fixed":"#ffdad8","on-primary-fixed":"#410007","secondary-fixed-dim":"#f6be39","tertiary-fixed-dim":"#c5c6ca","surface-container":"#eeeeeb","on-secondary-fixed-variant":"#5c4300","surface":"#f9f9f6","on-tertiary":"#ffffff","on-secondary":"#ffffff","on-tertiary-fixed-variant":"#44474a","secondary-container":"#ffc641","tertiary-container":"#46494c","outline-variant":"#debfbe","inverse-on-surface":"#f1f1ee","tertiary":"#303336","outline":"#8b7170","secondary-fixed":"#ffdfa0","error":"#ba1a1a","on-surface":"#1a1c1b","background":"#f9f9f6","surface-container-lowest":"#ffffff"},borderRadius:{"DEFAULT":"0.25rem","lg":"0.5rem","xl":"0.75rem","full":"9999px"},spacing:{"space-md":"1rem","margin":"2rem","space-xs":"0.25rem","space-sm":"0.5rem","gutter":"1.5rem","space-lg":"1.5rem","margin-mobile":"1rem","gutter-mobile":"1rem","space-xl":"2.5rem"},fontFamily:{"body-sm":["Inter"],"label-caps":["Plus Jakarta Sans"],"headline-lg":["Plus Jakarta Sans"],"label-md":["Plus Jakarta Sans"],"label-lg":["Plus Jakarta Sans"],"headline-xl":["Plus Jakarta Sans"],"headline-xl-mobile":["Plus Jakarta Sans"],"body-lg":["Inter"],"title-md":["Plus Jakarta Sans"],"body-md":["Inter"],"display-hero":["Plus Jakarta Sans"],"headline-sm":["Plus Jakarta Sans"],"headline-md":["Plus Jakarta Sans"],"headline-lg-mobile":["Plus Jakarta Sans"],"display-hero-mobile":["Plus Jakarta Sans"]},fontSize:{"body-sm":["13px",{"lineHeight":"20px","fontWeight":"400"}],"label-caps":["11px",{"lineHeight":"16px","fontWeight":"700"}],"headline-lg":["32px",{"lineHeight":"40px","fontWeight":"700"}],"label-md":["12px",{"lineHeight":"16px","fontWeight":"600"}],"label-lg":["14px",{"lineHeight":"20px","fontWeight":"600"}],"headline-xl":["40px",{"lineHeight":"48px","fontWeight":"700"}],"headline-xl-mobile":["30px",{"lineHeight":"38px","fontWeight":"700"}],"body-lg":["18px",{"lineHeight":"28px","fontWeight":"400"}],"title-md":["16px",{"lineHeight":"24px","fontWeight":"600"}],"body-md":["15px",{"lineHeight":"24px","fontWeight":"400"}],"display-hero":["56px",{"lineHeight":"64px","fontWeight":"800"}],"headline-sm":["20px",{"lineHeight":"28px","fontWeight":"600"}],"headline-md":["24px",{"lineHeight":"32px","fontWeight":"600"}],"headline-lg-mobile":["24px",{"lineHeight":"32px","fontWeight":"700"}],"display-hero-mobile":["36px",{"lineHeight":"44px","fontWeight":"800"}]}}}}</script></head><body class="bg-background font-body-md text-on-surface antialiased"><aside class="fixed left-0 top-0 h-full w-72 bg-tertiary text-on-tertiary z-50 flex flex-col justify-between shadow-[0_1px_8px_rgba(0,0,0,0.06)]"><div class="flex flex-col"><div class="h-16 px-space-lg flex items-center gap-space-sm bg-tertiary-container/30"><div class="w-9 h-9 rounded-lg bg-primary-container flex items-center justify-center text-on-primary font-headline-sm font-bold shadow-sm">RP</div><div class="flex flex-col"><span class="font-headline-sm text-title-md tracking-tight text-on-tertiary">RuangPadang</span><span class="font-label-caps text-label-caps text-secondary-fixed-dim uppercase tracking-wider">Portal Mitra Usaha</span></div></div><div class="px-space-md py-space-sm"><div class="px-space-sm py-space-xs mb-space-xs"><span class="font-label-caps text-label-caps text-tertiary-fixed-dim uppercase tracking-wider">Navigasi Kelola</span></div><nav class="flex flex-col gap-1" data-active-classes="bg-primary-container text-on-primary font-title-md shadow-sm rounded-lg"><a class="flex items-center justify-between px-space-md py-2.5 rounded-lg text-tertiary-fixed font-body-md hover:bg-tertiary-container hover:text-on-tertiary transition-all" data-path="ringkasan-overview" href="#"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-[20px]">space_dashboard</span><span>Ringkasan / Overview</span></div></a><a class="flex items-center justify-between px-space-md py-2.5 rounded-lg text-tertiary-fixed font-body-md hover:bg-tertiary-container hover:text-on-tertiary transition-all" data-path="reservasi-dan-meja" href="#"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-[20px]">table_restaurant</span><span>Reservasi &amp; Meja</span></div><span class="px-2 py-0.5 rounded-full bg-secondary-container text-on-secondary-fixed font-label-caps text-label-caps">4</span></a><a class="flex items-center justify-between px-space-md py-2.5 rounded-lg text-tertiary-fixed font-body-md hover:bg-tertiary-container hover:text-on-tertiary transition-all" data-path="manajemen-menu-katalog" href="#"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-[20px]">restaurant_menu</span><span>Manajemen Menu</span></div></a><a class="flex items-center justify-between px-space-md py-2.5 rounded-lg text-tertiary-fixed font-body-md hover:bg-tertiary-container hover:text-on-tertiary transition-all" data-path="penjualan-e-tiket-event" href="#"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-[20px]">confirmation_number</span><span>Tiket &amp; Event</span></div></a><a class="flex items-center justify-between px-space-md py-2.5 rounded-lg text-tertiary-fixed font-body-md hover:bg-tertiary-container hover:text-on-tertiary transition-all" data-path="ulasan-pengunjung" href="#"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-[20px]">reviews</span><span>Ulasan Pengunjung</span></div></a><a class="flex items-center justify-between px-space-md py-2.5 rounded-lg text-tertiary-fixed font-body-md hover:bg-tertiary-container hover:text-on-tertiary transition-all" data-path="laporan-penjualan-rekap" href="#"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-[20px]">payments</span><span>Laporan Penjualan</span></div></a><a class="flex items-center justify-between px-space-md py-2.5 rounded-lg text-tertiary-fixed font-body-md hover:bg-tertiary-container hover:text-on-tertiary transition-all" data-path="pengaturan-gerai" href="#"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-[20px]">storefront</span><span>Pengaturan Gerai</span></div></a></nav></div></div><div class="p-space-md bg-tertiary-container/40 m-space-md rounded-xl flex flex-col gap-space-xs"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-secondary-fixed-dim text-[20px]">verified</span><span class="font-label-lg text-label-md text-on-tertiary">Mitra Kuliner Sah</span></div><p class="font-body-sm text-body-sm text-tertiary-fixed-dim">Terintegrasi dengan Dinas Pariwisata Kota Padang</p></div></aside><div class="pl-72 flex flex-col min-h-screen"><header class="fixed top-0 left-72 right-0 h-16 bg-surface/90 backdrop-blur-xl z-40 shadow-[0_1px_8px_rgba(0,0,0,0.04)] px-space-lg flex items-center justify-between gap-space-md"><div class="flex items-center gap-space-md flex-1 max-w-xl"><div class="relative w-full max-w-md"><span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline text-[20px]">search</span><input class="w-full pl-10 pr-4 py-2 rounded-lg bg-surface-container-low text-on-surface font-body-sm placeholder:text-outline focus:outline-none focus:bg-surface-container-lowest transition-all" placeholder="Cari pesanan, nomor meja, tamu reservasi..." type="search"/></div></div><div class="flex items-center gap-space-md"><div class="hidden md:flex items-center gap-space-xs px-3 py-1.5 rounded-full bg-surface-container-low"><span class="w-2.5 h-2.5 rounded-full bg-secondary-fixed-dim"></span><span class="font-label-md text-label-md text-on-surface">Buka</span><span class="font-body-sm text-body-sm text-outline">•</span><span class="font-body-sm text-body-sm text-on-surface-variant">Menerima Reservasi</span></div><button class="relative p-2 rounded-lg text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface transition-colors" type="button"><span class="material-symbols-outlined text-[22px]">notifications</span><span class="absolute top-1.5 right-1.5 w-2 h-2 rounded-full bg-primary"></span></button><div class="flex items-center gap-space-sm pl-space-sm"><div class="text-right hidden sm:flex flex-col"><span class="font-title-md text-label-lg text-on-surface leading-snug">RM Selamat (Sejak 1949)</span><span class="font-body-sm text-label-md text-on-surface-variant">H. Firdaus Rajo Alam</span></div><div class="w-8 h-8 rounded-full bg-primary flex items-center justify-center shadow-sm"><span class="material-symbols-outlined text-on-primary text-[18px]">person</span></div></div></div></header><main class="relative pt-16 bg-surface flex-1 w-full px-space-lg py-space-lg"><div class="flex flex-col w-full">
<!-- Status Feedback Banner (Toast Simulation / Save Notice) -->
<div class="fixed bottom-6 right-6 z-50 transform translate-y-20 opacity-0 transition-all duration-300 pointer-events-none flex items-center gap-space-sm px-space-md py-space-sm bg-inverse-surface text-inverse-on-surface rounded-xl shadow-xl" id="saveToast">
<span class="material-symbols-outlined text-secondary-fixed text-[22px]">check_circle</span>
<span class="font-title-md text-label-lg">Perubahan profil gerai berhasil disimpan secara aman.</span>
</div>
<!-- Breadcrumbs & Quick Bar -->
<div class="flex flex-wrap items-center justify-between gap-space-md mb-space-lg">
<div class="flex flex-col gap-1">
<nav class="flex items-center gap-2 text-on-surface-variant font-label-caps text-label-caps uppercase tracking-wider">
<a class="hover:text-primary transition-colors" href="#">Dasbor Mitra</a>
<span>/</span>
<span class="text-on-surface font-semibold">Pengaturan Gerai</span>
</nav>
<div class="flex items-baseline gap-space-sm mt-1">
<h1 class="font-headline-lg text-headline-lg text-on-surface tracking-tight">Pengaturan Gerai &amp; Profil Operasional</h1>
<span class="px-2.5 py-0.5 rounded-full bg-secondary-container text-on-secondary-fixed font-label-caps text-label-caps">ID: GERAI-PDG-1949</span>
</div>
<p class="font-body-md text-body-md text-on-surface-variant max-w-3xl">
        Kelola profil etalase publik, koordinat spasial, jam operasional, sertifikasi resmi Dinas &amp; MUI, serta sinkronisasi pencairan Bank Nagari.
      </p>
</div>
<div class="flex items-center gap-space-sm self-end">
<button class="inline-flex items-center gap-2 px-space-md py-2.5 rounded-lg bg-surface-container text-on-surface font-title-md text-label-lg hover:bg-surface-container-high transition-all shadow-sm" type="button">
<span class="material-symbols-outlined text-[18px]">travel_explore</span>
<span>Lihat Tampilan Publik</span>
</button>
<button class="inline-flex items-center gap-2 px-space-lg py-2.5 rounded-lg bg-primary-container text-on-primary font-title-md text-label-lg hover:bg-primary transition-all shadow-md active:scale-95" id="saveButton" type="button">
<span class="material-symbols-outlined text-[18px]">save</span>
<span>Simpan Perubahan</span>
</button>
</div>
</div>
<!-- Internal Tabs Bar -->
<div class="flex items-center gap-2 p-1.5 bg-surface-container-low rounded-xl mb-space-lg overflow-x-auto shadow-sm">
<button class="tab-btn active px-space-md py-2 rounded-lg bg-surface-container-lowest text-primary font-title-md text-label-lg shadow-sm whitespace-nowrap transition-all flex items-center gap-2" data-target="section-profil" type="button">
<span class="material-symbols-outlined text-[18px]">store</span>
<span>Profil Usaha &amp; Kontak</span>
</button>
<button class="tab-btn px-space-md py-2 rounded-lg text-on-surface-variant hover:text-on-surface font-title-md text-label-lg whitespace-nowrap transition-all flex items-center gap-2" data-target="section-operasional" type="button">
<span class="material-symbols-outlined text-[18px]">schedule</span>
<span>Jam Operasional &amp; Layanan</span>
</button>
<button class="tab-btn px-space-md py-2 rounded-lg text-on-surface-variant hover:text-on-surface font-title-md text-label-lg whitespace-nowrap transition-all flex items-center gap-2" data-target="section-legalitas" type="button">
<span class="material-symbols-outlined text-[18px]">verified_user</span>
<span>Legalitas &amp; Sertifikasi</span>
<span class="w-2 h-2 rounded-full bg-secondary"></span>
</button>
<button class="tab-btn px-space-md py-2 rounded-lg text-on-surface-variant hover:text-on-surface font-title-md text-label-lg whitespace-nowrap transition-all flex items-center gap-2" data-target="section-fasilitas" type="button">
<span class="material-symbols-outlined text-[18px]">photo_library</span>
<span>Fasilitas &amp; Foto Gerai</span>
</button>
<button class="tab-btn px-space-md py-2 rounded-lg text-on-surface-variant hover:text-on-surface font-title-md text-label-lg whitespace-nowrap transition-all flex items-center gap-2" data-target="section-integrasi" type="button">
<span class="material-symbols-outlined text-[18px]">account_balance</span>
<span>Integrasi Pembayaran</span>
</button>
</div>
<!-- Main Bento Grid Form Layout -->
<div class="grid grid-cols-12 gap-space-lg">
<!-- Left Column: Primary Forms (8 Cols) -->
<div class="col-span-12 lg:col-span-8 flex flex-col gap-space-lg">
<!-- Section 1: Identitas & Deskripsi Usaha -->
<section class="bg-surface-container-lowest p-space-xl rounded-xl shadow-sm relative overflow-hidden" id="section-profil">
<!-- Cultural Motif Angle Bar -->
<div class="absolute top-0 left-0 w-24 h-1.5 bg-primary-container"></div>
<div class="flex items-center justify-between mb-space-lg">
<div class="flex items-center gap-space-sm">
<div class="w-10 h-10 rounded-lg bg-primary-fixed flex items-center justify-center text-primary">
<span class="material-symbols-outlined text-[24px]">storefront</span>
</div>
<div>
<h2 class="font-headline-sm text-headline-sm text-on-surface">Identitas &amp; Lokasi Gerai</h2>
<p class="font-body-sm text-body-sm text-on-surface-variant">Data ini ditampilkan langsung di etalase direktori kuliner resmi Kota Padang.</p>
</div>
</div>
<span class="font-label-caps text-label-caps uppercase tracking-wider text-secondary bg-secondary-fixed/50 px-3 py-1 rounded-full">Pusaka Heritage</span>
</div>
<div class="grid grid-cols-1 md:grid-cols-2 gap-space-md">
<!-- Nama Gerai -->
<div class="md:col-span-2 flex flex-col gap-1.5">
<label class="font-title-md text-label-lg text-on-surface">Nama Gerai Resmi</label>
<input class="w-full px-space-md py-2.5 rounded-lg bg-surface-container-low text-on-surface font-body-md focus:bg-surface-container-lowest focus:outline-none transition-all" type="text" value="Restoran RM Selamat – Pusaka Minang Sejak 1949"/>
</div>
<!-- Tagline -->
<div class="md:col-span-2 flex flex-col gap-1.5">
<label class="font-title-md text-label-lg text-on-surface">Tagline Kuliner / Ciri Khas</label>
<input class="w-full px-space-md py-2.5 rounded-lg bg-surface-container-low text-on-surface font-body-md focus:bg-surface-container-lowest focus:outline-none transition-all" type="text" value="Pusaka Gastronomi Minangkabau Tertua di Kawasan Pasar Gadang"/>
</div>
<!-- Tahun Berdiri -->
<div class="flex flex-col gap-1.5">
<label class="font-title-md text-label-lg text-on-surface">Tahun Berdiri</label>
<div class="relative">
<span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline text-[20px]">calendar_today</span>
<input class="w-full pl-10 pr-4 py-2.5 rounded-lg bg-surface-container-low text-on-surface font-body-md focus:bg-surface-container-lowest focus:outline-none transition-all" type="text" value="1949"/>
</div>
</div>
<!-- Kategori Gastronomi -->
<div class="flex flex-col gap-1.5">
<label class="font-title-md text-label-lg text-on-surface">Kategori Kuliner</label>
<div class="relative">
<span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline text-[20px]">restaurant</span>
<input class="w-full pl-10 pr-4 py-2.5 rounded-lg bg-surface-container-high/60 text-on-surface font-body-md cursor-not-allowed" readonly="" type="text" value="Rumah Makan Minang Otentik"/>
</div>
</div>
<!-- Alamat Lengkap -->
<div class="md:col-span-2 flex flex-col gap-1.5">
<label class="font-title-md text-label-lg text-on-surface">Alamat Lengkap Gerai</label>
<textarea class="w-full px-space-md py-2.5 rounded-lg bg-surface-container-low text-on-surface font-body-md focus:bg-surface-container-lowest focus:outline-none transition-all resize-none" rows="2">Jl. Pasar Gadang No. 34, Belakang Pondok, Padang Barat, Kota Padang, Sumatera Barat 25118</textarea>
</div>
<!-- Koordinat Spasial GIS Padang -->
<div class="flex flex-col gap-1.5">
<label class="font-title-md text-label-lg text-on-surface">Garis Lintang (Latitude)</label>
<div class="relative">
<span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline text-[18px]">explore</span>
<input class="w-full pl-10 pr-4 py-2 rounded-lg bg-surface-container-low text-on-surface font-body-md font-mono focus:bg-surface-container-lowest focus:outline-none" type="text" value="-0.961200"/>
</div>
</div>
<div class="flex flex-col gap-1.5">
<label class="font-title-md text-label-lg text-on-surface">Garis Bujur (Longitude)</label>
<div class="relative">
<span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline text-[18px]">explore</span>
<input class="w-full pl-10 pr-4 py-2 rounded-lg bg-surface-container-low text-on-surface font-body-md font-mono focus:bg-surface-container-lowest focus:outline-none" type="text" value="100.356700"/>
</div>
</div>
<!-- Mini Map Spasial GIS Visualizer -->
<div class="md:col-span-2 flex flex-col gap-2 pt-2">
<div class="flex items-center justify-between text-on-surface-variant">
<span class="font-label-caps text-label-caps uppercase tracking-wider">Titik Peta Spasial Terverifikasi</span>
<span class="font-body-sm text-body-sm text-primary flex items-center gap-1">
<span class="w-2 h-2 rounded-full bg-secondary-fixed-dim"></span>
                Akurat (Radius 5m Balai Kota Tua)
              </span>
</div>
<div class="w-full h-44 rounded-xl relative overflow-hidden bg-cover bg-center shadow-inner flex flex-col justify-end p-space-md" data-location="Pasar Gadang No. 34 Padang" style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuDIdkyOJMtV3HQsUA-cm62jk1I7fvvQP64-T5s9oQIJk017VUcau4vnbTZholjv0Ym26Vydnobniwfr8gSGqX_oxOZwRHB07KP9wCssxgm6rWnDBdozins70CTX0INcvzZjWwokEsWpUwNn8COqoUh79RJZfgZ2yJVSpRFIvxbL33et9XCvfJ_9Tx_avHL_L7gmAzI-60ssn6-rm2wRdg4mxIOyazzwUfHjtG1AYr4M')">
<div class="absolute inset-0 bg-gradient-to-t from-tertiary/80 via-transparent to-transparent"></div>
<div class="relative z-10 flex items-center justify-between text-surface-bright">
<div class="flex items-center gap-2">
<div class="w-7 h-7 rounded-full bg-primary flex items-center justify-center shadow-md">
<span class="material-symbols-outlined text-[16px] text-on-primary">pin_drop</span>
</div>
<div>
<p class="font-title-md text-label-lg leading-tight">RM Selamat Kawasan Pusaka Pasar Gadang</p>
<p class="font-body-sm text-body-sm text-tertiary-fixed-dim">Padang Barat • Dekat Muaro</p>
</div>
</div>
<button class="px-3 py-1 rounded bg-surface/90 text-on-surface font-label-caps text-label-caps uppercase tracking-wider backdrop-blur-sm shadow-sm hover:bg-surface" type="button">
                  Sesuaikan Pin
                </button>
</div>
</div>
</div>
<!-- Nomor Kontak Operasional -->
<div class="flex flex-col gap-1.5">
<label class="font-title-md text-label-lg text-on-surface">WhatsApp Reservasi Meja</label>
<div class="relative">
<span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline text-[20px]">chat</span>
<input class="w-full pl-10 pr-4 py-2.5 rounded-lg bg-surface-container-low text-on-surface font-body-md focus:bg-surface-container-lowest focus:outline-none" type="text" value="0812-7654-2201"/>
</div>
</div>
<div class="flex flex-col gap-1.5">
<label class="font-title-md text-label-lg text-on-surface">Nomor Telepon Gerai</label>
<div class="relative">
<span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline text-[20px]">call</span>
<input class="w-full pl-10 pr-4 py-2.5 rounded-lg bg-surface-container-low text-on-surface font-body-md focus:bg-surface-container-lowest focus:outline-none" type="text" value="0751-32456"/>
</div>
</div>
</div>
</section>
<!-- Section 2: Layanan & Jam Operasional -->
<section class="bg-surface-container-lowest p-space-xl rounded-xl shadow-sm relative overflow-hidden" id="section-operasional">
<div class="flex items-center justify-between mb-space-lg">
<div class="flex items-center gap-space-sm">
<div class="w-10 h-10 rounded-lg bg-secondary-fixed flex items-center justify-center text-on-secondary-fixed">
<span class="material-symbols-outlined text-[24px]">av_timer</span>
</div>
<div>
<h2 class="font-headline-sm text-headline-sm text-on-surface">Status &amp; Konfigurasi Operasional</h2>
<p class="font-body-sm text-body-sm text-on-surface-variant">Atur kesiapan penerimaan tamu dan skema penyajian hidangan.</p>
</div>
</div>
<!-- Master Toggle Status -->
<div class="flex items-center gap-3 bg-surface-container-low px-4 py-2 rounded-full">
<span class="font-title-md text-label-lg text-on-surface">Status Gerai:</span>
<label class="relative inline-flex items-center cursor-pointer">
<input checked="" class="sr-only peer" id="storeToggle" type="checkbox"/>
<div class="w-11 h-6 bg-surface-container-highest peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-surface-container-lowest after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-surface-container-lowest after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-primary-container"></div>
<span class="ml-2 font-label-caps text-label-caps text-on-primary-fixed-variant uppercase tracking-wider font-bold">Buka</span>
</label>
</div>
</div>
<div class="flex flex-col gap-space-lg">
<!-- Jam Operasional Harian Table Card -->
<div class="bg-surface-container-low p-space-md rounded-xl">
<div class="flex flex-wrap items-center justify-between gap-2 mb-space-sm pb-2">
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-primary text-[20px]">history_toggle_off</span>
<span class="font-title-md text-label-lg text-on-surface">Jadwal Buka Reguler (Senin - Minggu)</span>
</div>
<span class="font-label-caps text-label-caps text-on-surface-variant bg-surface-container px-2 py-0.5 rounded">Zona Waktu WIB</span>
</div>
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
<div class="bg-surface-container-lowest p-3 rounded-lg flex items-center justify-between">
<div>
<p class="font-label-caps text-label-caps text-on-surface-variant uppercase">Senin – Kamis</p>
<p class="font-title-md text-title-md text-on-surface">08:30 – 21:30</p>
</div>
<span class="material-symbols-outlined text-secondary text-[20px]">check_circle</span>
</div>
<div class="bg-surface-container-lowest p-3 rounded-lg flex items-center justify-between">
<div>
<p class="font-label-caps text-label-caps text-on-surface-variant uppercase">Jumat Berkah</p>
<p class="font-title-md text-title-md text-on-surface">08:30 – 22:00</p>
</div>
<span class="material-symbols-outlined text-secondary text-[20px]">check_circle</span>
</div>
<div class="bg-surface-container-lowest p-3 rounded-lg flex items-center justify-between">
<div>
<p class="font-label-caps text-label-caps text-on-surface-variant uppercase">Sabtu – Minggu</p>
<p class="font-title-md text-title-md text-on-surface">08:00 – 22:30</p>
</div>
<span class="material-symbols-outlined text-secondary text-[20px]">check_circle</span>
</div>
</div>
</div>
<!-- Opsi Layanan Gerai (Checkboxes) -->
<div class="flex flex-col gap-3">
<span class="font-title-md text-label-lg text-on-surface">Model Penyajian &amp; Pelayanan Wisata</span>
<div class="grid grid-cols-1 md:grid-cols-2 gap-space-sm">
<!-- Checkbox Item 1 -->
<label class="flex items-start gap-3 p-space-md rounded-xl bg-surface-container-low hover:bg-surface-container transition-all cursor-pointer">
<input checked="" class="mt-1 w-4 h-4 rounded text-primary accent-primary" type="checkbox"/>
<div class="flex flex-col">
<span class="font-title-md text-label-lg text-on-surface">Sistem Hidang Meja Penuh (Tradisional)</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Piring lauk ditumpuk bersusun di meja; tamu hanya bayar apa yang disentuh/dimakan.</span>
</div>
</label>
<!-- Checkbox Item 2 -->
<label class="flex items-start gap-3 p-space-md rounded-xl bg-surface-container-low hover:bg-surface-container transition-all cursor-pointer">
<input checked="" class="mt-1 w-4 h-4 rounded text-primary accent-primary" type="checkbox"/>
<div class="flex flex-col">
<span class="font-title-md text-label-lg text-on-surface">Sistem Rames Cepat (Bungkus Daun)</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Layanan antrean cepat paket bungkus khas daun pisang aroma asap.</span>
</div>
</label>
<!-- Checkbox Item 3 -->
<label class="flex items-start gap-3 p-space-md rounded-xl bg-surface-container-low hover:bg-surface-container transition-all cursor-pointer">
<input checked="" class="mt-1 w-4 h-4 rounded text-primary accent-primary" type="checkbox"/>
<div class="flex flex-col">
<span class="font-title-md text-label-lg text-on-surface">Layanan Paket Vakum Bandara BIM</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Pengemasan hampa udara tahan 14 hari untuk oleh-oleh penerbangan Minangkabau.</span>
</div>
</label>
<!-- Checkbox Item 4 -->
<label class="flex items-start gap-3 p-space-md rounded-xl bg-surface-container-low hover:bg-surface-container transition-all cursor-pointer">
<input checked="" class="mt-1 w-4 h-4 rounded text-primary accent-primary" type="checkbox"/>
<div class="flex flex-col">
<span class="font-title-md text-label-lg text-on-surface">Pengantaran VIP ke Hotel Tamu</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Layanan katering instan untuk delegasi tamu hotel area Padang Barat &amp; Muaro.</span>
</div>
</label>
</div>
</div>
</div>
</section>
<!-- Section 3: Legalitas & Sertifikasi Resmi -->
<section class="bg-surface-container-lowest p-space-xl rounded-xl shadow-sm" id="section-legalitas">
<div class="flex items-center justify-between mb-space-lg">
<div class="flex items-center gap-space-sm">
<div class="w-10 h-10 rounded-lg bg-tertiary-container flex items-center justify-center text-on-tertiary">
<span class="material-symbols-outlined text-[24px]">verified</span>
</div>
<div>
<h2 class="font-headline-sm text-headline-sm text-on-surface">Legalitas, Mutu &amp; Sertifikasi</h2>
<p class="font-body-sm text-body-sm text-on-surface-variant">Sertifikat validitas yang terdaftar pada sistem terpadu Pemkot Padang.</p>
</div>
</div>
<span class="font-label-caps text-label-caps uppercase tracking-wider text-on-secondary-container bg-secondary-container px-3 py-1 rounded-full">Kepatuhan 100%</span>
</div>
<div class="flex flex-col gap-space-md">
<!-- Halal Card -->
<div class="p-space-md rounded-xl bg-surface-container-low flex flex-col sm:flex-row sm:items-center justify-between gap-space-md">
<div class="flex items-start gap-space-sm">
<div class="w-12 h-12 rounded-lg bg-surface-container-lowest flex items-center justify-center text-secondary shadow-sm shrink-0">
<span class="material-symbols-outlined text-[28px]">eco</span>
</div>
<div class="flex flex-col">
<div class="flex items-center gap-2">
<span class="font-title-md text-title-md text-on-surface">Sertifikasi Halal BPJPH &amp; LPPOM MUI</span>
<span class="px-2 py-0.5 rounded-full bg-[#f0fdf4] text-[#15803d] font-label-caps text-label-caps">Terverifikasi</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-0.5">Nomor Registrasi: <span class="font-mono font-medium text-on-surface">ID13110001892019</span></p>
<p class="font-body-sm text-body-sm text-on-surface-variant">Masa Berlaku: Aktif hingga <span class="font-medium text-on-surface">18 November 2028</span></p>
</div>
</div>
<button class="self-start sm:self-center px-3 py-1.5 rounded-lg bg-surface-container-lowest text-on-surface font-title-md text-label-md hover:bg-surface-container transition-all flex items-center gap-1.5 shadow-sm" type="button">
<span class="material-symbols-outlined text-[16px]">visibility</span>
<span>Unduh Sertifikat</span>
</button>
</div>
<!-- Dinkes SLHS Card -->
<div class="p-space-md rounded-xl bg-surface-container-low flex flex-col sm:flex-row sm:items-center justify-between gap-space-md">
<div class="flex items-start gap-space-sm">
<div class="w-12 h-12 rounded-lg bg-surface-container-lowest flex items-center justify-center text-primary shadow-sm shrink-0">
<span class="material-symbols-outlined text-[28px]">health_and_safety</span>
</div>
<div class="flex flex-col">
<div class="flex items-center gap-2">
<span class="font-title-md text-title-md text-on-surface">Sertifikat Laik Higiene Sanitasi (SLHS)</span>
<span class="px-2 py-0.5 rounded-full bg-[#f0fdf4] text-[#15803d] font-label-caps text-label-caps">Grade A (Sangat Baik)</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-0.5">Dinas Kesehatan Kota Padang: <span class="font-mono font-medium text-on-surface">No. 443/Dinkes-SLHS/2024</span></p>
<p class="font-body-sm text-body-sm text-on-surface-variant">Inspeksi Sanitasi Berkala Terakhir: <span class="font-medium text-on-surface">14 Januari 2025</span></p>
</div>
</div>
<button class="self-start sm:self-center px-3 py-1.5 rounded-lg bg-surface-container-lowest text-on-surface font-title-md text-label-md hover:bg-surface-container transition-all flex items-center gap-1.5 shadow-sm" type="button">
<span class="material-symbols-outlined text-[16px]">verified</span>
<span>Lihat Rekap Mutu</span>
</button>
</div>
<!-- NIB Berbasis Risiko -->
<div class="p-space-md rounded-xl bg-surface-container-low flex flex-col sm:flex-row sm:items-center justify-between gap-space-md">
<div class="flex items-start gap-space-sm">
<div class="w-12 h-12 rounded-lg bg-surface-container-lowest flex items-center justify-center text-tertiary shadow-sm shrink-0">
<span class="material-symbols-outlined text-[28px]">badge</span>
</div>
<div class="flex flex-col">
<div class="flex items-center gap-2">
<span class="font-title-md text-title-md text-on-surface">Nomor Induk Berusaha (NIB OSS RBA)</span>
<span class="px-2 py-0.5 rounded-full bg-surface-container-highest text-on-surface font-label-caps text-label-caps">KBLI 56101</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-0.5">Kode Registrasi Nasional: <span class="font-mono font-medium text-on-surface">0220204918231</span></p>
<p class="font-body-sm text-body-sm text-on-surface-variant">Klasifikasi Usaha: Restoran Menengah Pusaka Warisan</p>
</div>
</div>
<button class="self-start sm:self-center px-3 py-1.5 rounded-lg bg-surface-container-lowest text-on-surface font-title-md text-label-md hover:bg-surface-container transition-all flex items-center gap-1.5 shadow-sm" type="button">
<span class="material-symbols-outlined text-[16px]">open_in_new</span>
<span>Sinkron OSS</span>
</button>
</div>
</div>
</section>
<!-- Section 4: Rekening Pencairan & POS Bank Nagari -->
<section class="bg-surface-container-lowest p-space-xl rounded-xl shadow-sm relative overflow-hidden" id="section-integrasi">
<div class="flex items-center justify-between mb-space-lg">
<div class="flex items-center gap-space-sm">
<div class="w-10 h-10 rounded-lg bg-primary-fixed flex items-center justify-center text-primary">
<span class="material-symbols-outlined text-[24px]">account_balance_wallet</span>
</div>
<div>
<h2 class="font-headline-sm text-headline-sm text-on-surface">Rekening Penerimaan &amp; E-PAD Bank Nagari</h2>
<p class="font-body-sm text-body-sm text-on-surface-variant">Penyelesaian transaksi non-tunai dan pelaporan pajak restoran terintegrasi otomatis.</p>
</div>
</div>
<span class="font-label-caps text-label-caps uppercase tracking-wider text-primary bg-primary-fixed px-3 py-1 rounded-full">BPD Sumbar Terhubung</span>
</div>
<div class="grid grid-cols-1 md:grid-cols-3 gap-space-md">
<!-- Nagari Visual Passbook Card -->
<div class="md:col-span-2 p-space-lg rounded-xl bg-gradient-to-br from-tertiary to-tertiary-container text-on-tertiary relative overflow-hidden flex flex-col justify-between min-h-[190px] shadow-md">
<!-- Background Decorative Ornament -->
<div class="absolute -right-6 -bottom-6 w-36 h-36 rounded-full bg-surface-container-lowest/5 pointer-events-none"></div>
<div class="flex items-center justify-between relative z-10">
<div class="flex items-center gap-2">
<span class="w-2.5 h-2.5 rounded-full bg-secondary-container animate-pulse"></span>
<span class="font-label-caps text-label-caps uppercase tracking-wider text-tertiary-fixed">Bank Nagari Rekening Giro Usaha</span>
</div>
<span class="font-title-md text-label-lg font-bold text-secondary-fixed">KASDA PADANG</span>
</div>
<div class="my-3 relative z-10">
<span class="font-label-caps text-label-caps text-tertiary-fixed-dim uppercase tracking-widest block mb-1">Nomor Rekening Giro Utama</span>
<p class="font-headline-md text-headline-md font-mono tracking-wider text-surface-bright">1002.0100.38491-0</p>
<p class="font-body-sm text-body-sm text-tertiary-fixed mt-1">a.n. <strong class="text-surface-bright">RM SELAMAT PASAR GADANG</strong></p>
</div>
<div class="flex items-center justify-between relative z-10 pt-2 text-tertiary-fixed-dim font-body-sm text-body-sm">
<span class="flex items-center gap-1 text-[#f0fdf4]">
<span class="material-symbols-outlined text-[16px]">verified</span>
                Terverifikasi Valid Bapenda
              </span>
<span>Pencairan: Harian (T+0 Jam 23:59)</span>
</div>
</div>
<!-- Status Pajak Daerah E-PAD Box -->
<div class="p-space-md rounded-xl bg-surface-container-low flex flex-col justify-between">
<div class="flex flex-col gap-1">
<div class="flex items-center gap-1 text-primary">
<span class="material-symbols-outlined text-[20px]">receipt_long</span>
<span class="font-title-md text-label-lg">E-PAD Pajak PB1</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-1">
                Koneksi langsung sistem pemungutan pajak restoran 10% Bapenda Padang.
              </p>
</div>
<div class="bg-surface-container-lowest p-3 rounded-lg flex flex-col gap-1 my-2">
<span class="font-label-caps text-label-caps text-on-surface-variant uppercase">Status Pelaporan PB1</span>
<div class="flex items-center justify-between">
<span class="font-title-md text-label-lg text-[#15803d]">Otomatis Aktif</span>
<span class="material-symbols-outlined text-[#15803d] text-[18px]">sync</span>
</div>
</div>
<button class="w-full py-2 rounded-lg bg-surface-container text-on-surface font-title-md text-label-md hover:bg-surface-container-high transition-all text-center" type="button">
              Lihat Rekap Penyetoran
            </button>
</div>
</div>
</section>
</div>
<!-- Right Column: Quick Preview & Media Management (4 Cols) -->
<div class="col-span-12 lg:col-span-4 flex flex-col gap-space-lg">
<!-- Gerai Snapshot Preview Card -->
<div class="bg-surface-container-lowest p-space-lg rounded-xl shadow-sm flex flex-col gap-space-md">
<div class="flex items-center justify-between">
<span class="font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider">Pratinjau Etalase</span>
<span class="px-2 py-0.5 rounded-full bg-secondary-container text-on-secondary-fixed font-label-caps text-label-caps font-bold">Terverifikasi 1949</span>
</div>
<div class="relative w-full h-48 rounded-xl overflow-hidden shadow-sm">
<img class="w-full h-full object-cover" data-alt="Warm welcoming front facade of traditional West Sumatran Minangkabau restaurant RM Selamat established in 1949 with classic vintage wooden architecture, warm golden ambient sunlight, diners eating traditional rendang and dendeng, editorial photography style in deep maroon and warm ochre tones." src="https://lh3.googleusercontent.com/aida-public/AB6AXuB2TdNeFuM7FMh6LjpWPloCfsNFrB_z26r8vS6_t96ivilSPO0C9yEiifi3XQW51MfSLb26gPxQSp47oRDPvylSCmlltZnB4GUQa17bYpFmFO96R4cU_zGM-yCFgOFnUG4R1XCz-xp49jiwtei9KKEYxEbMt8hTVY5s6u1LMeW3c84h1Ol7UYMyQ5AoZNygNQZGlCMJ0lyzHxZqfjdXO-Jmw-xTGJ6Fy0dEMGnzecyl"/>
<div class="absolute inset-0 bg-gradient-to-t from-black/70 via-transparent to-transparent"></div>
<div class="absolute bottom-3 left-3 right-3 text-surface-bright flex items-end justify-between">
<div>
<p class="font-title-md text-title-md leading-snug">RM Selamat</p>
<p class="font-body-sm text-body-sm opacity-90">Pasar Gadang, Kota Padang</p>
</div>
<div class="flex items-center gap-1 bg-surface/90 text-on-surface px-2 py-0.5 rounded backdrop-blur-sm">
<span class="material-symbols-outlined text-[16px] text-secondary">star</span>
<span class="font-label-md text-label-md font-bold">4.9</span>
</div>
</div>
</div>
<div class="flex flex-col gap-2 pt-1">
<div class="flex items-center justify-between text-body-sm font-body-sm">
<span class="text-on-surface-variant">Kapasitas Tempat Duduk</span>
<span class="font-title-md text-label-lg text-on-surface">140 Kursi (2 Lantai)</span>
</div>
<div class="flex items-center justify-between text-body-sm font-body-sm">
<span class="text-on-surface-variant">Menu Andalan Utama</span>
<span class="font-title-md text-label-lg text-primary">Rendang Pusaka Kayu Bakar</span>
</div>
<div class="flex items-center justify-between text-body-sm font-body-sm">
<span class="text-on-surface-variant">Status Ruang VIP</span>
<span class="font-title-md text-label-lg text-on-surface">3 Ruangan AC (AC 22°C)</span>
</div>
</div>
</div>
<!-- Section: Fasilitas Gerai Publik -->
<div class="bg-surface-container-lowest p-space-lg rounded-xl shadow-sm flex flex-col gap-space-md" id="section-fasilitas">
<div class="flex items-center justify-between">
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-primary text-[22px]">deck</span>
<h3 class="font-title-md text-title-md text-on-surface">Fasilitas Gerai Tamu</h3>
</div>
<button class="font-label-caps text-label-caps text-primary uppercase font-bold hover:underline" type="button">Kelola</button>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant">Ikon fasilitas akan muncul di kartu pencarian wisatawan pada aplikasi publik RuangPadang.</p>
<!-- Facilities Pill Badges Grid -->
<div class="flex flex-wrap gap-2 pt-1">
<span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-surface-container text-on-surface font-label-md text-label-md">
<span class="material-symbols-outlined text-[16px] text-primary">mosque</span>
            Musholla Luas Pria/Wanita
          </span>
<span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-surface-container text-on-surface font-label-md text-label-md">
<span class="material-symbols-outlined text-[16px] text-primary">wifi</span>
            Wi-Fi Gratis 100 Mbps
          </span>
<span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-surface-container text-on-surface font-label-md text-label-md">
<span class="material-symbols-outlined text-[16px] text-primary">ac_unit</span>
            Ruangan Full AC
          </span>
<span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-surface-container text-on-surface font-label-md text-label-md">
<span class="material-symbols-outlined text-[16px] text-primary">local_parking</span>
            Parkir Bus Wisatawan &amp; Valet
          </span>
<span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-surface-container text-on-surface font-label-md text-label-md">
<span class="material-symbols-outlined text-[16px] text-primary">accessible</span>
            Akses Ramah Kursi Roda
          </span>
<span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-surface-container text-on-surface font-label-md text-label-md">
<span class="material-symbols-outlined text-[16px] text-primary">baby_changing_station</span>
            Ruang Menyusui / Nursery
          </span>
</div>
</div>
<!-- Foto Galeri Gerai & Suasana -->
<div class="bg-surface-container-lowest p-space-lg rounded-xl shadow-sm flex flex-col gap-space-md">
<div class="flex items-center justify-between">
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-secondary text-[22px]">collections</span>
<h3 class="font-title-md text-title-md text-on-surface">Galeri &amp; Suasana Meja</h3>
</div>
<span class="font-label-caps text-label-caps text-on-surface-variant">4/8 Foto</span>
</div>
<div class="grid grid-cols-2 gap-2">
<div class="relative h-24 rounded-lg overflow-hidden group">
<img class="w-full h-full object-cover group-hover:scale-105 transition-all duration-300" data-alt="Traditional Padang culinary banquet with dozens of porcelain plates stacked high with beef rendang, gulai tunjang, sambal ijo, ayam pop on clean wooden dining table, natural daylight, high resolution food photography." src="https://lh3.googleusercontent.com/aida-public/AB6AXuCJpb5PuBB0iCT8i58xg0pEL95b3h6XF1JgRha4pNrWZHvUMYMVE6Yo_codlxvCYIz_CImkEo_n_MCJt-B310bD8tgK5cq5bGK5zJvBxYb3NfiAzD_Xa5VlcMdwC16YPg2Mn_7BB1lVLgAjfuYBCB64GzlszwKJMAO_aOHiAZgxyVwjtmj9lnhdXf0-k_Htb2X0mp-ECNDCQRoTRGklUzmrWnxO-nPKa9912DqQZDop"/>
<div class="absolute inset-0 bg-black/20 group-hover:bg-transparent transition-colors"></div>
</div>
<div class="relative h-24 rounded-lg overflow-hidden group">
<img class="w-full h-full object-cover group-hover:scale-105 transition-all duration-300" data-alt="Dining hall interior of historic Padang restaurant with heritage Minangkabau architectural accents, dark wood furniture, hospitable waiters carrying multiple plates on forearms, warm ambient lighting." src="https://lh3.googleusercontent.com/aida-public/AB6AXuCezDLJ-9oEZSX8TcOyhSc9DtWs37R8IJM-cPwD3lsitSYRZTU4eQaJEwXgVNkYjpcY7_GE-XnOFvnejBr9ljNNurxi6H764J_EcWR91pMRwkYbMd-43NnQra0j79cCX7QvmwX_QNjQo0IvCAhgfbc0I0OHg3_1hfzDFpRA1_2Zl03VZfxjSIJJZazoSs6wtlvl91-uYOduL8RwR0sJj2Q9L8jX2QaLe2deK1k1Unoe"/>
<div class="absolute inset-0 bg-black/20 group-hover:bg-transparent transition-colors"></div>
</div>
</div>
<button class="w-full py-2.5 rounded-lg border-2 border-dashed border-outline-variant bg-surface-container-low hover:bg-surface-container text-on-surface font-title-md text-label-lg flex items-center justify-center gap-2 transition-all" type="button">
<span class="material-symbols-outlined text-[20px] text-primary">add_photo_alternate</span>
<span>Unggah Foto Suasana Baru</span>
</button>
</div>
<!-- Card Bantuan & Tim Dinas Pariwisata Pendamping -->
<div class="p-space-lg rounded-xl bg-tertiary text-on-tertiary flex flex-col gap-space-sm relative overflow-hidden shadow-sm">
<div class="flex items-center gap-2 text-secondary-fixed">
<span class="material-symbols-outlined text-[20px]">support_agent</span>
<span class="font-label-caps text-label-caps uppercase tracking-wider font-bold">Liaison Officer Dinas</span>
</div>
<p class="font-title-md text-label-lg text-surface-bright">Butuh Pendampingan Standar Mutu SLHS &amp; Halal?</p>
<p class="font-body-sm text-body-sm text-tertiary-fixed-dim">
          Hubungi Helpdesk Mitra Kuliner Dinas Pariwisata Kota Padang di Gedung Youth Center Bagindo Aziz Chan.
        </p>
<div class="pt-2">
<a class="inline-flex items-center gap-2 px-space-md py-2 rounded-lg bg-surface-container-highest text-tertiary font-title-md text-label-md hover:bg-surface-bright transition-all" href="tel:075121111">
<span class="material-symbols-outlined text-[16px]">call</span>
<span>Hotline Panduan Mitra</span>
</a>
</div>
</div>
</div>
</div>
<!-- Bottom Floating Action Bar for Mobile/Tablet Convenience -->
<div class="mt-space-xl p-space-md bg-surface-container-low rounded-xl flex flex-wrap items-center justify-between gap-space-md shadow-sm">
<div class="flex items-center gap-2 text-on-surface-variant font-body-sm text-body-sm">
<span class="material-symbols-outlined text-secondary text-[20px]">security_update_good</span>
<span>Sinkronisasi otomatis dengan basis data geoportal Kota Padang &amp; Bapenda terjamin aman.</span>
</div>
<div class="flex items-center gap-space-sm">
<button class="px-space-md py-2 rounded-lg bg-surface text-on-surface font-title-md text-label-lg hover:bg-surface-container transition-all" type="button">
        Batal
      </button>
<button class="px-space-lg py-2 rounded-lg bg-primary-container text-on-primary font-title-md text-label-lg hover:bg-primary transition-all shadow-md active:scale-95" id="saveButtonBottom" type="button">
        Simpan Profil Gerai
      </button>
</div>
</div>
</div>
<script>
  // Tab Navigation Smooth Switcher
  const tabButtons = document.querySelectorAll('.tab-btn');
  tabButtons.forEach(button => {
    button.addEventListener('click', () => {
      tabButtons.forEach(btn => {
        btn.classList.remove('bg-surface-container-lowest', 'text-primary', 'shadow-sm');
        btn.classList.add('text-on-surface-variant');
      });
      button.classList.add('bg-surface-container-lowest', 'text-primary', 'shadow-sm');
      button.classList.remove('text-on-surface-variant');

      const targetId = button.getAttribute('data-target');
      const targetElement = document.getElementById(targetId);
      if (targetElement) {
        targetElement.scrollIntoView({ behavior: 'smooth', block: 'start' });
      }
    });
  });

  // Save Toast Simulation
  const saveBtn = document.getElementById('saveButton');
  const saveBtnBottom = document.getElementById('saveButtonBottom');
  const toast = document.getElementById('saveToast');

  function triggerSaveFeedback() {
    toast.classList.remove('translate-y-20', 'opacity-0');
    toast.classList.add('translate-y-0', 'opacity-100');
    setTimeout(() => {
      toast.classList.add('translate-y-20', 'opacity-0');
      toast.classList.remove('translate-y-0', 'opacity-100');
    }, 3200);
  }

  if (saveBtn) saveBtn.addEventListener('click', triggerSaveFeedback);
  if (saveBtnBottom) saveBtnBottom.addEventListener('click', triggerSaveFeedback);
</script></main></div></body></html>

    </form>
@endsection
