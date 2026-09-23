@extends('layouts.dashboard')

@section('title', 'Kurasi Destinasi Wisata & Cagar Budaya')

@section('content')
    <div class="flex items-center justify-between mb-6">
        <h1 class="font-jakarta font-bold text-[24px]">Kurasi Destinasi Wisata & Cagar Budaya</h1>
        <a href="{{ route('admin.destinasi.create') }}" class="bg-[#8B1E26] text-white text-sm font-semibold px-5 py-2.5 rounded-lg">
            + Tambah Destinasi
        </a>
    </div>

    <!DOCTYPE html>

<html lang="id"><head><meta charset="utf-8"/><meta content="width=device-width, initial-scale=1.0" name="viewport"/><meta content="web_dashboard" name="shell-type"/><style>@layer base{html,body{margin:0;padding:0;}body{overscroll-behavior:none;}main>:first-child{margin-top:0!important;}main>:last-child{margin-bottom:0!important;}}::-webkit-scrollbar{display:none;}</style><link href="https://fonts.googleapis.com" rel="preconnect"/><link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/><link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&amp;family=Plus+Jakarta+Sans:wght@500;600;700;800&amp;display=swap" rel="stylesheet"/><link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/><script src="https://cdn.tailwindcss.com"></script><script id="tailwind-config">tailwind.config={darkMode:"class",theme:{extend:{colors:{"on-secondary-container":"#715300","on-primary-fixed-variant":"#881c24","on-secondary":"#ffffff","primary-fixed":"#ffdad8","surface-container":"#eeeeeb","on-primary-fixed":"#410007","surface-container-highest":"#e2e3e0","tertiary-fixed":"#e1e2e6","secondary-fixed":"#ffdfa0","on-tertiary-container":"#b6b8bc","on-surface-variant":"#574140","tertiary-fixed-dim":"#c5c6ca","secondary-container":"#ffc641","tertiary-container":"#46494c","surface-container-lowest":"#ffffff","on-tertiary-fixed-variant":"#44474a","on-primary-container":"#ff9d9b","surface":"#f9f9f6","outline-variant":"#debfbe","inverse-on-surface":"#f1f1ee","error-container":"#ffdad6","on-background":"#1a1c1b","primary":"#6b0212","on-secondary-fixed":"#261a00","inverse-surface":"#2f312f","on-tertiary-fixed":"#191c1f","on-error-container":"#93000a","inverse-primary":"#ffb3b1","surface-bright":"#f9f9f6","secondary":"#795900","surface-dim":"#dadad7","tertiary":"#303336","primary-container":"#8b1e26","surface-container-high":"#e8e8e5","on-primary":"#ffffff","on-error":"#ffffff","background":"#f9f9f6","surface-variant":"#e2e3e0","outline":"#8b7170","on-surface":"#1a1c1b","primary-fixed-dim":"#ffb3b1","surface-tint":"#a93539","surface-container-low":"#f4f4f1","error":"#ba1a1a","on-tertiary":"#ffffff","secondary-fixed-dim":"#f6be39","on-secondary-fixed-variant":"#5c4300"},borderRadius:{DEFAULT:"0.25rem",lg:"0.5rem",xl:"0.75rem",full:"9999px"},spacing:{"space-xl":"2.5rem","space-lg":"1.5rem","space-md":"1rem","gutter-mobile":"1rem",margin:"2rem","space-xs":"0.25rem","space-sm":"0.5rem","margin-mobile":"1rem",gutter:"1.5rem"},fontFamily:{"label-md":["Plus Jakarta Sans"],"body-sm":["Inter"],"headline-xl":["Plus Jakarta Sans"],"headline-xl-mobile":["Plus Jakarta Sans"],"body-md":["Inter"],"headline-lg-mobile":["Plus Jakarta Sans"],"display-hero-mobile":["Plus Jakarta Sans"],"body-lg":["Inter"],"display-hero":["Plus Jakarta Sans"],"title-md":["Plus Jakarta Sans"],"headline-md":["Plus Jakarta Sans"],"headline-sm":["Plus Jakarta Sans"],"headline-lg":["Plus Jakarta Sans"],"label-caps":["Plus Jakarta Sans"],"label-lg":["Plus Jakarta Sans"]},fontSize:{"label-md":["12px",{lineHeight:"16px",fontWeight:"600"}],"body-sm":["13px",{lineHeight:"20px",fontWeight:"400"}],"headline-xl":["40px",{lineHeight:"48px",fontWeight:"700"}],"headline-xl-mobile":["30px",{lineHeight:"38px",fontWeight:"700"}],"body-md":["15px",{lineHeight:"24px",fontWeight:"400"}],"headline-lg-mobile":["24px",{lineHeight:"32px",fontWeight:"700"}],"display-hero-mobile":["36px",{lineHeight:"44px",fontWeight:"800"}],"body-lg":["18px",{lineHeight:"28px",fontWeight:"400"}],"display-hero":["56px",{lineHeight:"64px",fontWeight:"800"}],"title-md":["16px",{lineHeight:"24px",fontWeight:"600"}],"headline-md":["24px",{lineHeight:"32px",fontWeight:"600"}],"headline-sm":["20px",{lineHeight:"28px",fontWeight:"600"}],"headline-lg":["32px",{lineHeight:"40px",fontWeight:"700"}],"label-caps":["11px",{lineHeight:"16px",fontWeight:"700"}],"label-lg":["14px",{lineHeight:"20px",fontWeight:"600"}]}}}};</script></head><body class="bg-surface font-body-md text-on-surface"><aside class="fixed left-0 top-0 h-full w-72 bg-surface-container-lowest z-50 flex flex-col justify-between shadow-[0_1px_8px_rgba(0,0,0,0.04)]"><div class="flex flex-col"><div class="px-space-lg pt-space-lg pb-space-md flex items-center gap-space-sm"><img alt="Modern minimalist geometric logo for RuangPadang with stylized Minangkabau Gonjong curved roofs and clean typography. Brand logo. - Primary color: #8b1e26
- Font: plusJakartaSans
- Mode: light
- Roundness: rounded-md
" class="h-8 w-auto object-contain" src="https://lh3.googleusercontent.com/aida/AEtjO1UBYkcSAvwhjZ7hUlgTc_KhtakFeQaI9osnIT_r7-Hwogm-wcSuwXL865KJESxFPRX2j9Q0GMsYna5s10Zq1MhbhkeFDkt88CPD4nUy_gRRDvDAmv4VLHTJfoYkoAr4kCxCMjd5b1ElRwT-sV7gx2FBthvrhEe-NjabPPAN4-T0OMxNGjonPnVZwDyH78F6rOPZp9ur_0I8v2ncH4VRq1FqqY98JixLXMFtOAtR6k7cNQzK0iRzLSTabF6E"/><div class="flex flex-col min-w-0"><div class="flex items-center gap-space-xs"><span class="font-title-md text-title-md text-primary tracking-tight truncate">RuangPadang</span><span class="px-1.5 py-0.5 rounded bg-primary-container text-on-primary font-label-caps text-[10px] tracking-wider uppercase">V2.4</span></div><span class="font-label-caps text-label-caps text-on-surface-variant tracking-wider uppercase truncate">DISKOMINFO • SUPER ADMIN</span></div></div><div class="px-space-md py-space-xs"><div class="px-space-sm py-1.5 bg-surface-container-low rounded-lg flex items-center justify-between"><span class="font-label-caps text-label-caps text-on-surface-variant uppercase">Wilayah Operasional</span><span class="font-label-caps text-label-caps text-secondary font-semibold">Kota Padang</span></div></div><nav class="flex flex-col gap-1 px-space-md py-space-sm" data-active-classes="bg-primary-container text-on-primary font-title-md shadow-sm rounded-lg"><a class="group flex items-center justify-between px-space-md py-2.5 rounded-lg text-on-surface-variant hover:bg-surface-container hover:text-on-surface transition-all" data-path="ringkasan-kota" href="#"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-[20px]">dashboard</span><span class="font-label-lg text-label-lg">Ringkasan Kota</span></div><span class="material-symbols-outlined text-[16px] opacity-0 group-hover:opacity-100 transition-opacity">chevron_right</span></a><a class="group flex items-center justify-between px-space-md py-2.5 rounded-lg text-on-surface-variant hover:bg-surface-container hover:text-on-surface transition-all" data-path="pengaduan-sp4n" href="#"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-[20px]">campaign</span><span class="font-label-lg text-label-lg">Pengaduan SP4N</span></div><span class="px-2 py-0.5 rounded-full bg-error-container text-on-error-container font-label-caps text-label-caps">5 Baru</span></a><a aria-current="page" class="group flex items-center justify-between px-space-md py-2.5 transition-all bg-primary-container text-on-primary font-title-md shadow-sm rounded-lg" data-path="kurasi-destinasi" href="#"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-[20px]">travel_explore</span><span class="font-label-lg text-label-lg">Kurasi Destinasi</span></div><span class="material-symbols-outlined text-[16px] opacity-0 group-hover:opacity-100 transition-opacity">chevron_right</span></a><a class="group flex items-center justify-between px-space-md py-2.5 rounded-lg text-on-surface-variant hover:bg-surface-container hover:text-on-surface transition-all" data-path="event-e-tiket" href="#"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-[20px]">confirmation_number</span><span class="font-label-lg text-label-lg">Event &amp; E-Tiket</span></div><span class="material-symbols-outlined text-[16px] opacity-0 group-hover:opacity-100 transition-opacity">chevron_right</span></a><a class="group flex items-center justify-between px-space-md py-2.5 rounded-lg text-on-surface-variant hover:bg-surface-container hover:text-on-surface transition-all" data-path="umkm-kuliner" href="#"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-[20px]">storefront</span><span class="font-label-lg text-label-lg">UMKM &amp; Kuliner</span></div><span class="px-2 py-0.5 rounded-full bg-secondary-container text-on-secondary-container font-label-caps text-label-caps font-bold">3 Pending</span></a><a class="group flex items-center justify-between px-space-md py-2.5 rounded-lg text-on-surface-variant hover:bg-surface-container hover:text-on-surface transition-all" data-path="direktori-opd" href="#"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-[20px]">account_balance</span><span class="font-label-lg text-label-lg">Direktori OPD</span></div><span class="material-symbols-outlined text-[16px] opacity-0 group-hover:opacity-100 transition-opacity">chevron_right</span></a><a class="group flex items-center justify-between px-space-md py-2.5 rounded-lg text-on-surface-variant hover:bg-surface-container hover:text-on-surface transition-all" data-path="pengaturan-audit" href="#"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-[20px]">admin_panel_settings</span><span class="font-label-lg text-label-lg">Pengaturan &amp; Audit</span></div><span class="material-symbols-outlined text-[16px] opacity-0 group-hover:opacity-100 transition-opacity">chevron_right</span></a></nav></div><div class="p-space-md"><div class="p-space-md bg-surface-container-low rounded-xl flex flex-col gap-space-xs shadow-[0_1px_4px_rgba(0,0,0,0.02)]"><div class="flex items-center justify-between"><div class="flex items-center gap-space-xs"><span class="relative flex h-2.5 w-2.5"><span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-secondary opacity-75"></span><span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-secondary"></span></span><span class="font-title-md text-title-md text-on-surface font-semibold">Smart City 112</span></div><span class="font-label-caps text-label-caps px-2 py-0.5 rounded-full bg-surface-container text-on-surface-variant font-bold">Normal</span></div><p class="font-body-sm text-body-sm text-on-surface-variant mt-1">Uptime Node: <span class="font-semibold text-on-surface">99.98%</span></p><div class="flex items-center gap-space-xs mt-1 text-on-surface-variant"><span class="material-symbols-outlined text-[14px]">router</span><span class="font-label-caps text-[10px] uppercase tracking-wide">Fiber Optik Command Center</span></div></div></div></aside><div class="pl-72"><header class="fixed top-0 left-72 right-0 h-16 bg-surface/85 backdrop-blur-xl z-40 shadow-[0_1px_8px_rgba(0,0,0,0.04)]"><div class="h-16 w-full px-space-lg flex items-center justify-between gap-space-lg"><div class="flex items-center gap-space-md flex-1 max-w-2xl"><img alt="Modern minimalist geometric logo for RuangPadang with stylized Minangkabau Gonjong curved roofs and clean typography. Brand logo. - Primary color: #8b1e26
- Font: plusJakartaSans
- Mode: light
- Roundness: rounded-md
" class="h-7 w-auto object-contain hidden" src="https://lh3.googleusercontent.com/aida/AEtjO1UBYkcSAvwhjZ7hUlgTc_KhtakFeQaI9osnIT_r7-Hwogm-wcSuwXL865KJESxFPRX2j9Q0GMsYna5s10Zq1MhbhkeFDkt88CPD4nUy_gRRDvDAmv4VLHTJfoYkoAr4kCxCMjd5b1ElRwT-sV7gx2FBthvrhEe-NjabPPAN4-T0OMxNGjonPnVZwDyH78F6rOPZp9ur_0I8v2ncH4VRq1FqqY98JixLXMFtOAtR6k7cNQzK0iRzLSTabF6E"/><div class="relative w-full"><span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-outline text-[20px]">search</span><input class="w-full h-10 pl-10 pr-4 bg-surface-container-lowest rounded-lg font-body-sm text-body-sm text-on-surface placeholder:text-outline focus:outline-none focus:ring-2 focus:ring-primary/20 shadow-[0_1px_3px_rgba(0,0,0,0.02)] transition-all" placeholder="Cari tiket aduan, destinasi, NIK pemohon, atau vendor..." type="text"/></div></div><div class="flex items-center gap-space-md"><div class="hidden sm:flex items-center gap-1.5 px-3 py-1.5 bg-surface-container-low rounded-full"><span class="material-symbols-outlined text-[16px] text-secondary">share_location</span><span class="font-label-caps text-label-caps text-on-surface font-bold uppercase">GIS Aktif</span><span class="h-1.5 w-1.5 rounded-full bg-secondary-fixed-dim"></span></div><button class="inline-flex items-center gap-space-xs px-3.5 py-2 bg-primary-container text-on-primary font-label-lg text-label-lg rounded-lg shadow-sm hover:opacity-95 transition-all" type="button"><span class="material-symbols-outlined text-[18px]">add_circle</span><span>+ Buat Agenda</span></button><button class="relative p-2 text-on-surface-variant hover:text-on-surface hover:bg-surface-container rounded-lg transition-colors" type="button"><span class="material-symbols-outlined text-[22px]">notifications</span><span class="absolute top-1.5 right-1.5 h-2 w-2 rounded-full bg-primary"></span></button><div class="flex items-center gap-space-sm pl-space-xs"><div class="w-8 h-8 rounded-full bg-primary flex items-center justify-center text-on-primary"><span class="material-symbols-outlined text-on-primary text-[18px]">person</span></div><div class="hidden md:flex flex-col items-start"><span class="font-label-md text-label-md text-on-surface leading-tight">Admin Utama</span><span class="font-label-caps text-[10px] text-on-surface-variant uppercase">Super Admin Pemkot</span></div><span class="material-symbols-outlined text-on-surface-variant text-[18px]">expand_more</span></div></div></div></header><main class="w-full pt-16 bg-surface"><div class="flex flex-col w-full">
<!-- Top Heritage Ribbon Bar -->
<div class="w-full bg-surface-container-high px-space-lg py-2.5 flex items-center justify-between text-on-surface-variant">
<div class="flex items-center gap-space-sm">
<span class="font-label-caps text-label-caps uppercase tracking-wider text-primary">Sistem Pengawasan Pariwisata Terpadu</span>
<span class="text-outline-variant font-label-caps">•</span>
<div class="flex items-center gap-1.5">
<span class="inline-block w-2 h-2 rounded-full bg-secondary"></span>
<span class="font-body-sm text-body-sm text-on-surface font-medium">Sinkronisasi E-PAD Bapenda &amp; Disparbud Real-Time</span>
</div>
</div>
<div class="hidden lg:flex items-center gap-space-md font-label-caps text-label-caps">
<span class="px-2 py-0.5 rounded bg-surface-container-lowest text-on-surface">PERDA KOTA PADANG NO. 3 TAHUN 2023</span>
<span class="text-on-surface-variant">Zona Waktu: WIB (UTC+7)</span>
</div>
</div>
<div class="p-space-lg lg:p-margin flex flex-col gap-space-xl">
<!-- Breadcrumb & Action Header -->
<div class="flex flex-col gap-space-sm">
<div class="flex items-center gap-space-xs text-on-surface-variant font-label-md text-label-md">
<a class="hover:text-primary transition-colors" href="#">Super Admin</a>
<span class="material-symbols-outlined text-[16px] text-outline">chevron_right</span>
<a class="hover:text-primary transition-colors" href="#">Tata Kelola Pariwisata</a>
<span class="material-symbols-outlined text-[16px] text-outline">chevron_right</span>
<span class="text-primary font-semibold">Kurasi &amp; Kontrol Destinasi Wisata</span>
</div>
<div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-space-md pt-space-xs">
<div class="flex flex-col max-w-4xl">
<div class="flex items-center gap-space-sm">
<h1 class="font-headline-lg text-headline-lg text-on-surface font-bold tracking-tight">Manajemen &amp; Kurasi Destinasi Wisata Kota Padang</h1>
<span class="px-2.5 py-1 rounded-full bg-secondary-container text-on-secondary-container font-label-caps text-label-caps uppercase">11 Kecamatan</span>
</div>
<p class="font-body-md text-body-md text-on-surface-variant mt-1 leading-relaxed">
            Verifikasi cagar budaya, pemutakhiran tarif retribusi resmi Perda, manajemen fasilitas umum, serta aktivasi status operasional destinasi wisata 11 kecamatan.
          </p>
</div>
<div class="flex items-center gap-space-sm self-start lg:self-center shrink-0">
<button class="inline-flex items-center gap-2 px-4 py-2.5 bg-surface-container-lowest text-on-surface font-label-lg text-label-lg rounded-lg shadow-sm hover:bg-surface-container transition-all" type="button">
<span class="material-symbols-outlined text-[20px] text-secondary">table_view</span>
<span>Ekspor Katalog Destinasi (Excel)</span>
</button>
<button class="inline-flex items-center gap-2 px-5 py-2.5 bg-primary-container text-on-primary font-label-lg text-label-lg rounded-lg shadow-sm hover:opacity-95 transition-all" type="button">
<span class="material-symbols-outlined text-[20px]">add_location_alt</span>
<span>+ Tambah Destinasi Baru</span>
</button>
</div>
</div>
</div>
<!-- Top Key Performance Metrics -->
<div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-space-md">
<!-- Metric 1 -->
<div class="p-space-md bg-surface-container-lowest rounded-xl shadow-sm flex flex-col justify-between relative overflow-hidden">
<div class="absolute top-0 right-0 w-24 h-24 bg-primary/5 rounded-full -mr-6 -mt-6 pointer-events-none"></div>
<div class="flex items-center justify-between">
<span class="font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider">Total Destinasi Terdaftar</span>
<div class="w-9 h-9 rounded-lg bg-surface-container-low flex items-center justify-center text-primary">
<span class="material-symbols-outlined text-[20px]">holiday_village</span>
</div>
</div>
<div class="mt-space-md">
<div class="flex items-baseline gap-2">
<span class="font-headline-lg text-headline-lg font-bold text-on-surface">42</span>
<span class="font-title-md text-title-md text-on-surface-variant">Objek Wisata</span>
</div>
<div class="flex items-center gap-2 mt-2 pt-2 bg-surface-container-low rounded-lg px-2.5 py-1.5 text-on-surface-variant font-label-caps text-[11px]">
<span class="text-primary font-bold">28 Aktif</span>
<span>•</span>
<span class="text-secondary font-bold">10 Binaan Cagar Budaya</span>
<span>•</span>
<span class="text-on-surface-variant">4 Revitalisasi</span>
</div>
</div>
</div>
<!-- Metric 2 -->
<div class="p-space-md bg-surface-container-lowest rounded-xl shadow-sm flex flex-col justify-between relative overflow-hidden">
<div class="flex items-center justify-between">
<span class="font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider">Kunjungan Terbanyak Bulan Ini</span>
<div class="w-9 h-9 rounded-lg bg-secondary-container/30 flex items-center justify-center text-secondary">
<span class="material-symbols-outlined text-[20px]">stars</span>
</div>
</div>
<div class="mt-space-md">
<div class="font-title-md text-title-md font-bold text-on-surface truncate" title="Pantai Air Manis &amp; Batu Malin Kundang">
            Pantai Air Manis &amp; Malin Kundang
          </div>
<div class="flex items-center justify-between mt-2 pt-1">
<span class="font-body-sm text-body-sm text-on-surface-variant">Volume Tiket Terverifikasi</span>
<span class="font-title-md text-title-md font-bold text-primary">42.800</span>
</div>
<div class="w-full bg-surface-container-high h-1.5 rounded-full mt-1.5 overflow-hidden">
<div class="bg-primary-container h-full rounded-full w-[82%]"></div>
</div>
</div>
</div>
<!-- Metric 3 -->
<div class="p-space-md bg-surface-container-lowest rounded-xl shadow-sm flex flex-col justify-between relative overflow-hidden">
<div class="flex items-center justify-between">
<span class="font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider">Nilai Retribusi Terkumpul</span>
<div class="w-9 h-9 rounded-lg bg-surface-container-low flex items-center justify-center text-secondary">
<span class="material-symbols-outlined text-[20px]">payments</span>
</div>
</div>
<div class="mt-space-md">
<div class="font-headline-lg text-headline-lg font-bold text-on-surface">Rp 845.2 jt</div>
<div class="flex items-center justify-between mt-2 pt-1">
<div class="flex items-center gap-1 text-on-secondary-container font-label-caps text-label-caps">
<span class="material-symbols-outlined text-[15px] text-secondary">trending_up</span>
<span class="font-bold">107% Realisasi Target</span>
</div>
<span class="font-body-sm text-body-sm text-on-surface-variant">E-PAD Terkoneksi</span>
</div>
</div>
</div>
<!-- Metric 4 -->
<div class="p-space-md bg-surface-container-lowest rounded-xl shadow-sm flex flex-col justify-between relative overflow-hidden">
<div class="flex items-center justify-between">
<span class="font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider">Kesiapan Fasilitas &amp; Sanitasi</span>
<div class="w-9 h-9 rounded-lg bg-surface-container-low flex items-center justify-center text-primary">
<span class="material-symbols-outlined text-[20px]">verified_user</span>
</div>
</div>
<div class="mt-space-md">
<div class="flex items-baseline gap-2">
<span class="font-headline-lg text-headline-lg font-bold text-on-surface">94.2%</span>
<span class="font-label-caps text-label-caps text-on-surface-variant uppercase">Layak Kunjung</span>
</div>
<div class="flex items-center justify-between mt-2 pt-1 font-body-sm text-body-sm text-on-surface-variant">
<span>Audit Disparbud &amp; Dinkes</span>
<span class="text-primary font-semibold">Triwulan II Selesai</span>
</div>
</div>
</div>
</div>
<!-- Main Content & Inspector Split Layout -->
<div class="grid grid-cols-1 xl:grid-cols-12 gap-space-lg items-start">
<!-- Left: Search, Filters, and Destinations Grid (8 Columns) -->
<div class="xl:col-span-8 flex flex-col gap-space-md">
<!-- Interactive Filter & Tool Bar -->
<div class="p-space-md bg-surface-container-lowest rounded-xl shadow-sm flex flex-col gap-space-md">
<div class="flex flex-col lg:flex-row items-stretch lg:items-center gap-space-sm">
<div class="relative flex-1">
<span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-outline text-[20px]">search</span>
<input class="w-full h-11 pl-10 pr-4 bg-surface-container-low rounded-lg font-body-sm text-body-sm text-on-surface placeholder:text-outline focus:outline-none focus:ring-2 focus:ring-primary/20 transition-all" id="destSearchInput" placeholder="Cari nama destinasi, cagar budaya, atau kelurahan..." type="text"/>
</div>
<div class="flex flex-wrap sm:flex-nowrap items-center gap-space-xs">
<select class="h-11 px-3 bg-surface-container-low text-on-surface font-label-md text-label-md rounded-lg focus:outline-none cursor-pointer" id="kecamatanSelect">
<option value="all">Semua Kecamatan (11)</option>
<option value="Padang Selatan">Padang Selatan</option>
<option value="Padang Barat">Padang Barat</option>
<option value="Padang Utara">Padang Utara</option>
<option value="Koto Tangah">Koto Tangah</option>
<option value="Bungus Teluk Kabung">Bungus Teluk Kabung</option>
<option value="Lubuk Begalung">Lubuk Begalung</option>
</select>
<select class="h-11 px-3 bg-surface-container-low text-on-surface font-label-md text-label-md rounded-lg focus:outline-none cursor-pointer" id="statusSelect">
<option value="all">Semua Status Operasional</option>
<option value="aktif">Aktif Beroperasi</option>
<option value="pemeliharaan">Pemeliharaan / Revitalisasi</option>
<option value="nonaktif">Nonaktif Sementara</option>
</select>
<button class="h-11 w-11 flex items-center justify-center bg-surface-container-low text-on-surface-variant hover:text-on-surface rounded-lg transition-colors" title="Muat Ulang Filter" type="button">
<span class="material-symbols-outlined text-[20px]">restart_alt</span>
</button>
</div>
</div>
<!-- Category Pills -->
<div class="flex items-center gap-2 overflow-x-auto pb-1 text-nowrap">
<button class="px-3.5 py-1.5 rounded-full bg-primary-container text-on-primary font-label-md text-label-md shadow-sm" type="button">
              Semua Kategori (42)
            </button>
<button class="px-3.5 py-1.5 rounded-full bg-surface-container-low text-on-surface-variant hover:bg-surface-container hover:text-on-surface font-label-md text-label-md transition-all" type="button">
              Bahari &amp; Pantai (14)
            </button>
<button class="px-3.5 py-1.5 rounded-full bg-surface-container-low text-on-surface-variant hover:bg-surface-container hover:text-on-surface font-label-md text-label-md transition-all" type="button">
              Cagar Budaya &amp; Sejarah (10)
            </button>
<button class="px-3.5 py-1.5 rounded-full bg-surface-container-low text-on-surface-variant hover:bg-surface-container hover:text-on-surface font-label-md text-label-md transition-all" type="button">
              Alam &amp; Pegunungan (9)
            </button>
<button class="px-3.5 py-1.5 rounded-full bg-surface-container-low text-on-surface-variant hover:bg-surface-container hover:text-on-surface font-label-md text-label-md transition-all" type="button">
              Religi &amp; Makam Tokoh (5)
            </button>
<button class="px-3.5 py-1.5 rounded-full bg-surface-container-low text-on-surface-variant hover:bg-surface-container hover:text-on-surface font-label-md text-label-md transition-all" type="button">
              Kuliner &amp; Rekreasi (4)
            </button>
</div>
</div>
<!-- Destination Cards List -->
<div class="flex flex-col gap-space-md">
<!-- Destination 1: Pantai Air Manis -->
<article class="p-space-md bg-surface-container-lowest rounded-xl shadow-sm hover:shadow-md transition-all flex flex-col md:flex-row gap-space-md relative overflow-hidden group">
<div class="w-full md:w-56 h-48 md:h-auto rounded-lg overflow-hidden shrink-0 relative bg-surface-container">
<img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" data-alt="Stunning aerial coastal shot of Pantai Air Manis in Padang with waves breaking on gray sand, the iconic stone of Malin Kundang in the foreground, lush green tropical hills in the background, warm golden hour Minangkabau sunlight, civic photography tone." src="https://lh3.googleusercontent.com/aida-public/AB6AXuCTuClD7CIvHvnLARjh17hKJLvgxH2s3DOtTOzCBAmXwBqheD-PIDgGfy-cKwdds2vp2tYsR05UooOpJh_9tyZlTj7HRz4GpNy1Ad663Wt1qfsJHV5JdCfM_nENZuK9ob2Z3tnyb8RAIbGHSiZjEcHGFyxiJH4tkUXia8efo7tL-p6kH_PJC_gto6i6ZO_Dh1dBUuyH-PqA76Kfyj0GoFenpOAhvDBFDP-bDJSKxL8RtsoDxdVV04Whew"/>
<span class="absolute top-2.5 left-2.5 px-2.5 py-1 rounded-full bg-surface-container-lowest/90 backdrop-blur text-primary font-label-caps text-label-caps uppercase font-bold">
                Bahari &amp; Legenda
              </span>
</div>
<div class="flex-1 flex flex-col justify-between min-w-0">
<div>
<div class="flex flex-wrap items-center justify-between gap-2">
<div class="flex items-center gap-2">
<span class="px-2 py-0.5 rounded-full bg-surface-container text-on-surface font-label-caps text-label-caps">SK Walikota No. 142/2021</span>
<span class="inline-flex items-center gap-1 text-xs font-semibold text-secondary">
<span class="material-symbols-outlined text-[14px]">sensors</span> Turnstile Online (2 Gate)
                    </span>
</div>
<span class="px-2.5 py-0.5 rounded-full bg-surface-container-low text-on-surface font-label-caps text-label-caps font-semibold flex items-center gap-1">
<span class="w-1.5 h-1.5 rounded-full bg-secondary"></span> Aktif Beroperasi
                  </span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface font-bold mt-1.5 group-hover:text-primary transition-colors">
                  Pantai Air Manis &amp; Batu Malin Kundang
                </h3>
<div class="flex flex-wrap items-center gap-y-1 gap-x-3 mt-1 text-on-surface-variant font-body-sm text-body-sm">
<div class="flex items-center gap-1">
<span class="material-symbols-outlined text-[16px] text-primary">location_on</span>
<span>Kec. Padang Selatan, Kel. Air Manis</span>
</div>
<span>•</span>
<div class="flex items-center gap-1 font-label-caps text-label-caps text-outline">
<span>GPS: -0.985633, 100.354189</span>
</div>
</div>
<!-- Retribusi & E-PAD Matrix -->
<div class="grid grid-cols-1 sm:grid-cols-2 gap-2 mt-3 p-2.5 bg-surface-container-low rounded-lg text-on-surface font-body-sm text-body-sm">
<div class="flex flex-col">
<span class="font-label-caps text-label-caps text-on-surface-variant uppercase">Tarif Retribusi Perda</span>
<span class="font-semibold text-primary">Rp 10.000 <span class="font-normal text-on-surface-variant">(Lokal)</span> / Rp 25.000 <span class="font-normal text-on-surface-variant">(WNA)</span></span>
</div>
<div class="flex flex-col">
<span class="font-label-caps text-label-caps text-on-surface-variant uppercase">Fasilitas Utama Terdata</span>
<span class="truncate" title="Musholla, Jalur ATV, Gazebo, Sentra UMKM, Pos SAR BPBD, Toilet Bilas">Musholla, Jalur ATV, Pos SAR, 8 Toilet Bilas</span>
</div>
</div>
</div>
<!-- Action Toolbar -->
<div class="flex flex-wrap items-center justify-between gap-2 mt-4 pt-3 bg-surface-container-low rounded-lg px-3 py-2">
<div class="flex items-center gap-2">
<span class="font-label-caps text-label-caps text-on-surface-variant">Gate Uptime: <strong class="text-on-surface">99.9%</strong></span>
<span class="text-outline">•</span>
<span class="font-label-caps text-label-caps text-on-surface-variant">Kapasitas: <strong class="text-on-surface">3.500 org/hari</strong></span>
</div>
<div class="flex items-center gap-1.5">
<button class="px-2.5 py-1.5 rounded-lg bg-surface-container text-on-surface hover:bg-surface-container-high font-label-md text-label-md transition-all" type="button">
                    Atur Retribusi
                  </button>
<button class="px-2.5 py-1.5 rounded-lg bg-surface-container text-on-surface hover:bg-surface-container-high font-label-md text-label-md transition-all" type="button">
                    Audit Lapangan
                  </button>
<button class="px-3 py-1.5 rounded-lg bg-primary-container text-on-primary font-label-md text-label-md shadow-sm hover:opacity-95 transition-all" type="button">
                    Kelola Detail &amp; Fasilitas
                  </button>
</div>
</div>
</div>
</article>
<!-- Destination 2: Kawasan Kota Tua Batang Arau -->
<article class="p-space-md bg-surface-container-lowest rounded-xl shadow-sm hover:shadow-md transition-all flex flex-col md:flex-row gap-space-md relative overflow-hidden group">
<div class="w-full md:w-56 h-48 md:h-auto rounded-lg overflow-hidden shrink-0 relative bg-surface-container">
<img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" data-alt="Colonial heritage architecture along Batang Arau river in Old Town Padang, historic Dutch trade warehouses with wooden shutters, tranquil river reflection with traditional colorful boats, warm daylight, elegant civic heritage documentary photograph." src="https://lh3.googleusercontent.com/aida-public/AB6AXuC3vbhS1vWQVUojxZjUBT_gxMuWzyCVEV8n8kzaOJIsSCz0VPNdOzuXaBtB--OZjJN2La9VQ2PuKqQWIm64gcJ38HgscNOwXnkkuSaAXQGkvvPXRa6C3cu3dQ3CUYou5WuZ8UYjWefTC5bam0NRBsZ4IfKMDSBTXC7xPlVP48KI6ntnkXl3ZYXgWmJ5TKZ4QGai9cYvNr8Dn8LM4RKWsBW0gjuVtoj6VlTCzsoaEQFbAKAl1MgI96ZJ4g"/>
<span class="absolute top-2.5 left-2.5 px-2.5 py-1 rounded-full bg-surface-container-lowest/90 backdrop-blur text-secondary font-label-caps text-label-caps uppercase font-bold">
                Cagar Budaya Abad 17
              </span>
</div>
<div class="flex-1 flex flex-col justify-between min-w-0">
<div>
<div class="flex flex-wrap items-center justify-between gap-2">
<div class="flex items-center gap-2">
<span class="px-2 py-0.5 rounded-full bg-secondary-container/40 text-on-secondary-container font-label-caps text-label-caps font-bold">Zona Heritage Kelas A</span>
<span class="inline-flex items-center gap-1 text-xs font-medium text-on-surface-variant">
<span class="material-symbols-outlined text-[14px] text-primary">videocam</span> 8 CCTV Command Center
                    </span>
</div>
<span class="px-2.5 py-0.5 rounded-full bg-surface-container-low text-on-surface font-label-caps text-label-caps font-semibold flex items-center gap-1">
<span class="w-1.5 h-1.5 rounded-full bg-secondary"></span> Kawasan Terbuka
                  </span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface font-bold mt-1.5 group-hover:text-primary transition-colors">
                  Kawasan Kota Tua Batang Arau &amp; Cagar Budaya
                </h3>
<div class="flex flex-wrap items-center gap-y-1 gap-x-3 mt-1 text-on-surface-variant font-body-sm text-body-sm">
<div class="flex items-center gap-1">
<span class="material-symbols-outlined text-[16px] text-primary">location_on</span>
<span>Kec. Padang Selatan &amp; Padang Barat, Kel. Belakang Pondok</span>
</div>
<span>•</span>
<div class="flex items-center gap-1 font-label-caps text-label-caps text-outline">
<span>Reg. Nasional CB-PDG-008</span>
</div>
</div>
<!-- Retribusi & E-PAD Matrix -->
<div class="grid grid-cols-1 sm:grid-cols-2 gap-2 mt-3 p-2.5 bg-surface-container-low rounded-lg text-on-surface font-body-sm text-body-sm">
<div class="flex flex-col">
<span class="font-label-caps text-label-caps text-on-surface-variant uppercase">Status Akses Masuk</span>
<span class="font-semibold text-secondary">Bebas Biaya <span class="font-normal text-on-surface-variant">(Ruang Publik / Revitalisasi BWS)</span></span>
</div>
<div class="flex flex-col">
<span class="font-label-caps text-label-caps text-on-surface-variant uppercase">Fasilitas Penunjang</span>
<span class="truncate" title="Jalur Pedestrian Difabel, Rental Sepeda Listrik, Kafe Heritage, Pusat Info PPID">Jalur Pedestrian Difabel, Kafe Heritage, PPID Wisata</span>
</div>
</div>
</div>
<!-- Action Toolbar -->
<div class="flex flex-wrap items-center justify-between gap-2 mt-4 pt-3 bg-surface-container-low rounded-lg px-3 py-2">
<div class="flex items-center gap-2">
<span class="font-label-caps text-label-caps text-on-surface-variant">Patroli: <strong class="text-on-surface">Satpol PP Wisata</strong></span>
<span class="text-outline">•</span>
<span class="font-label-caps text-label-caps text-on-surface-variant">Bangunan Binaan: <strong class="text-on-surface">34 Unit</strong></span>
</div>
<div class="flex items-center gap-1.5">
<button class="px-2.5 py-1.5 rounded-lg bg-surface-container text-on-surface hover:bg-surface-container-high font-label-md text-label-md transition-all" type="button">
                    Log Cagar Budaya
                  </button>
<button class="px-3 py-1.5 rounded-lg bg-primary-container text-on-primary font-label-md text-label-md shadow-sm hover:opacity-95 transition-all" type="button">
                    Kelola Kawasan &amp; Revitalisasi
                  </button>
</div>
</div>
</div>
</article>
<!-- Destination 3: Jembatan Siti Nurbaya & Gunung Padang -->
<article class="p-space-md bg-surface-container-lowest rounded-xl shadow-sm hover:shadow-md transition-all flex flex-col md:flex-row gap-space-md relative overflow-hidden group">
<div class="w-full md:w-56 h-48 md:h-auto rounded-lg overflow-hidden shrink-0 relative bg-surface-container">
<img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" data-alt="Iconic Siti Nurbaya bridge illuminated at twilight with Minangkabau gonjong styled decorative street lights, leading toward the green ridge of Mount Padang over Batang Arau estuary, evening city view, cinematic municipal tourism capture." src="https://lh3.googleusercontent.com/aida-public/AB6AXuDmioXM5Ov2YoUNiE1I3ztYjncw-Z5HOac60VnTqSwfOXm6xGQUBDUF5Y6CYckMHpL-ElzSLZX-N7VkzZoskYeiLWyQi4mFXWJFTu9ky51kODNkJ8k3LWGKxmjrcZAE-_g5utdFwpBmIbudGxmXO0mUz5QDkysIWQxOPrDBORwHMsKmpqywUamGqu6euZPoJdwE0BvSUIVISuaDs-ELwQhtRZLqyJT6cKiCfZWvi7ITsnEzKqsUJq70yw"/>
<span class="absolute top-2.5 left-2.5 px-2.5 py-1 rounded-full bg-surface-container-lowest/90 backdrop-blur text-primary font-label-caps text-label-caps uppercase font-bold">
                Sastra &amp; Panorama
              </span>
</div>
<div class="flex-1 flex flex-col justify-between min-w-0">
<div>
<div class="flex flex-wrap items-center justify-between gap-2">
<div class="flex items-center gap-2">
<span class="px-2 py-0.5 rounded-full bg-surface-container text-on-surface font-label-caps text-label-caps">Ikon Budaya Sastra</span>
<span class="inline-flex items-center gap-1 text-xs text-on-surface-variant font-medium">
<span class="material-symbols-outlined text-[14px] text-secondary">hiking</span> Trekking Jalur Puncak
                    </span>
</div>
<span class="px-2.5 py-0.5 rounded-full bg-surface-container-low text-on-surface font-label-caps text-label-caps font-semibold flex items-center gap-1">
<span class="w-1.5 h-1.5 rounded-full bg-secondary"></span> Aktif Beroperasi
                  </span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface font-bold mt-1.5 group-hover:text-primary transition-colors">
                  Jembatan Siti Nurbaya &amp; Trek Gunung Padang
                </h3>
<div class="flex flex-wrap items-center gap-y-1 gap-x-3 mt-1 text-on-surface-variant font-body-sm text-body-sm">
<div class="flex items-center gap-1">
<span class="material-symbols-outlined text-[16px] text-primary">location_on</span>
<span>Kec. Padang Selatan, Kel. Batang Arau</span>
</div>
<span>•</span>
<div class="flex items-center gap-1 font-label-caps text-label-caps text-outline">
<span>Makam Siti Nurbaya &amp; Kubah Meriam Jepang</span>
</div>
</div>
<!-- Retribusi & E-PAD Matrix -->
<div class="grid grid-cols-1 sm:grid-cols-2 gap-2 mt-3 p-2.5 bg-surface-container-low rounded-lg text-on-surface font-body-sm text-body-sm">
<div class="flex flex-col">
<span class="font-label-caps text-label-caps text-on-surface-variant uppercase">Tarif Retribusi Perda</span>
<span class="font-semibold text-primary">Jembatan Gratis <span class="text-on-surface-variant font-normal">/ Trekking Puncak Rp 10.000</span></span>
</div>
<div class="flex flex-col">
<span class="font-label-caps text-label-caps text-on-surface-variant uppercase">Fasilitas Wisatawan</span>
<span class="truncate" title="Lampu Sorot Gonjong, Pos Satpol PP, Gazebo Puncak Siti Nurbaya, Sentra Kuliner Jagung Bakar">Lampu Gonjong, Sentra Jagung Bakar, Pos Jaga</span>
</div>
</div>
</div>
<!-- Action Toolbar -->
<div class="flex flex-wrap items-center justify-between gap-2 mt-4 pt-3 bg-surface-container-low rounded-lg px-3 py-2">
<div class="flex items-center gap-2">
<span class="font-label-caps text-label-caps text-on-surface-variant">Laporan Aktif: <strong class="text-primary">1 Aduan Tangga</strong></span>
<span class="text-outline">•</span>
<span class="font-label-caps text-label-caps text-on-surface-variant">Penerangan: <strong class="text-on-surface">100% Menyala</strong></span>
</div>
<div class="flex items-center gap-1.5">
<button class="px-2.5 py-1.5 rounded-lg bg-surface-container text-on-surface hover:bg-surface-container-high font-label-md text-label-md transition-all" type="button">
                    Tiket E-PAD
                  </button>
<button class="px-3 py-1.5 rounded-lg bg-primary-container text-on-primary font-label-md text-label-md shadow-sm hover:opacity-95 transition-all" type="button">
                    Kelola Detail &amp; Fasilitas
                  </button>
</div>
</div>
</div>
</article>
<!-- Destination 4: Pantai Padang (Taplau) -->
<article class="p-space-md bg-surface-container-lowest rounded-xl shadow-sm hover:shadow-md transition-all flex flex-col md:flex-row gap-space-md relative overflow-hidden group">
<div class="w-full md:w-56 h-48 md:h-auto rounded-lg overflow-hidden shrink-0 relative bg-surface-container">
<img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" data-alt="Vibrant wide view of Taplau Pantai Padang shoreline promenade with the modern floating mosque Masjid Al-Hakim in the distance against Indian ocean horizon, pristine paved pedestrian sidewalk with palm trees, bright sunny day in Padang." src="https://lh3.googleusercontent.com/aida-public/AB6AXuDfgoFCRDCE7fJyYOituy527LBt5TY8vJkmJlzccTLIJgB_3jGvXHLTeHbyTuBFgkPYJ3iqLmTrK5W8tsDLSeonri1yadPXroRmButIdvqo2NzZ6Kx17z-7ioMH0cpPhktURMuNPlGFOHmotQ_FP9rWlVniTuDzzFoNKAdVVaX27FYBJDt7hxxLwajTIj2GPkkrOGfQi0q2oO0GD3k4VEFU9ivmeWJ9jFhaDQyHZsFAqzUBWQFRo40N0A"/>
<span class="absolute top-2.5 left-2.5 px-2.5 py-1 rounded-full bg-surface-container-lowest/90 backdrop-blur text-primary font-label-caps text-label-caps uppercase font-bold">
                Bahari &amp; Rekreasi
              </span>
</div>
<div class="flex-1 flex flex-col justify-between min-w-0">
<div>
<div class="flex flex-wrap items-center justify-between gap-2">
<div class="flex items-center gap-2">
<span class="px-2 py-0.5 rounded-full bg-surface-container text-on-surface font-label-caps text-label-caps">Sentra Rekreasi Utama</span>
<span class="inline-flex items-center gap-1 text-xs text-secondary font-medium">
<span class="material-symbols-outlined text-[14px]">directions_run</span> Jogging Track 5 KM
                    </span>
</div>
<span class="px-2.5 py-0.5 rounded-full bg-surface-container-low text-on-surface font-label-caps text-label-caps font-semibold flex items-center gap-1">
<span class="w-1.5 h-1.5 rounded-full bg-secondary"></span> Aktif Beroperasi
                  </span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface font-bold mt-1.5 group-hover:text-primary transition-colors">
                  Pantai Padang (Taplau - Danau Cimpago &amp; Muaro Lasak)
                </h3>
<div class="flex flex-wrap items-center gap-y-1 gap-x-3 mt-1 text-on-surface-variant font-body-sm text-body-sm">
<div class="flex items-center gap-1">
<span class="material-symbols-outlined text-[16px] text-primary">location_on</span>
<span>Kec. Padang Barat, Kel. Purus &amp; Olo</span>
</div>
<span>•</span>
<div class="flex items-center gap-1 font-label-caps text-label-caps text-outline">
<span>Monumen Merpati Perdamaian &amp; Masjid Al-Hakim</span>
</div>
</div>
<div class="grid grid-cols-1 sm:grid-cols-2 gap-2 mt-3 p-2.5 bg-surface-container-low rounded-lg text-on-surface font-body-sm text-body-sm">
<div class="flex flex-col">
<span class="font-label-caps text-label-caps text-on-surface-variant uppercase">Tarif Kawasan</span>
<span class="font-semibold text-secondary">Bebas Biaya <span class="text-on-surface-variant font-normal">(Parkir Terintegrasi E-Retribusi Dishub)</span></span>
</div>
<div class="flex flex-col">
<span class="font-label-caps text-label-caps text-on-surface-variant uppercase">Fasilitas Terpasang</span>
<span class="truncate" title="Masjid Terapung Al-Hakim, Plaza Kuliner Lasak, Pusat Oleh-Oleh, Toilet Portable Smart City">Masjid Terapung, Kuliner Lasak, Smart Toilet</span>
</div>
</div>
</div>
<!-- Action Toolbar -->
<div class="flex flex-wrap items-center justify-between gap-2 mt-4 pt-3 bg-surface-container-low rounded-lg px-3 py-2">
<div class="flex items-center gap-2">
<span class="font-label-caps text-label-caps text-on-surface-variant">Lapak UMKM: <strong class="text-on-surface">184 Terdata</strong></span>
<span class="text-outline">•</span>
<span class="font-label-caps text-label-caps text-on-surface-variant">Pos Siaga: <strong class="text-on-surface">BPBD &amp; Satpol PP</strong></span>
</div>
<div class="flex items-center gap-1.5">
<button class="px-2.5 py-1.5 rounded-lg bg-surface-container text-on-surface hover:bg-surface-container-high font-label-md text-label-md transition-all" type="button">
                    Plotting Zona UMKM
                  </button>
<button class="px-3 py-1.5 rounded-lg bg-primary-container text-on-primary font-label-md text-label-md shadow-sm hover:opacity-95 transition-all" type="button">
                    Kelola Detail &amp; Fasilitas
                  </button>
</div>
</div>
</div>
</article>
<!-- Destination 5: Museum Adityawarman -->
<article class="p-space-md bg-surface-container-lowest rounded-xl shadow-sm hover:shadow-md transition-all flex flex-col md:flex-row gap-space-md relative overflow-hidden group">
<div class="w-full md:w-56 h-48 md:h-auto rounded-lg overflow-hidden shrink-0 relative bg-surface-container">
<img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" data-alt="Majestic authentic Rumah Gadang architecture of Museum Adityawarman in Padang featuring sweeping curved gonjong roofs, carved wooden facade panels with Minang floral patterns, lush manicured garden grounds in foreground, museum civic photography." src="https://lh3.googleusercontent.com/aida-public/AB6AXuCrgVK_r4vgwLjmz8CnzHTWOMlFQW6yNkNc5YxHvAgqcdhsKhT3Hrzw6kjLReVp_LinTYzy_YQVjB4cAAcLZ_Lnn98_JMBj8q7lSLwbitMZqaYd1jUzjd1Oc-zu3OQPUVB1PzZbEv0Owfjuw_Guv28aWPvTc4SgmnN4uYfPm7d-2_OH_loC4-S64LOvzgcMgsPbI_jukVuA4Ragl8gHUvSOmcBAceBIYBMW6XwMU6LSVn2jEFuf8Lmlpg"/>
<span class="absolute top-2.5 left-2.5 px-2.5 py-1 rounded-full bg-surface-container-lowest/90 backdrop-blur text-secondary font-label-caps text-label-caps uppercase font-bold">
                Edukasi &amp; Etnografi
              </span>
</div>
<div class="flex-1 flex flex-col justify-between min-w-0">
<div>
<div class="flex flex-wrap items-center justify-between gap-2">
<div class="flex items-center gap-2">
<span class="px-2 py-0.5 rounded-full bg-secondary-container/40 text-on-secondary-container font-label-caps text-label-caps font-bold">Museum Kebudayaan Terakreditasi A</span>
<span class="inline-flex items-center gap-1 text-xs text-on-surface-variant font-medium">
<span class="material-symbols-outlined text-[14px] text-primary">auto_stories</span> 6.240 Benda Pusaka
                    </span>
</div>
<span class="px-2.5 py-0.5 rounded-full bg-surface-container-low text-on-surface font-label-caps text-label-caps font-semibold flex items-center gap-1">
<span class="w-1.5 h-1.5 rounded-full bg-secondary"></span> Aktif Beroperasi
                  </span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface font-bold mt-1.5 group-hover:text-primary transition-colors">
                  Museum Adityawarman (Taman Miniatur Minangkabau)
                </h3>
<div class="flex flex-wrap items-center gap-y-1 gap-x-3 mt-1 text-on-surface-variant font-body-sm text-body-sm">
<div class="flex items-center gap-1">
<span class="material-symbols-outlined text-[16px] text-primary">location_on</span>
<span>Kec. Padang Barat, Kel. Belakang Pondok (Jl. Diponegoro)</span>
</div>
<span>•</span>
<div class="flex items-center gap-1 font-label-caps text-label-caps text-outline">
<span>Ruang Pameran Utama Rumah Gadang Bagonjong 7</span>
</div>
</div>
<div class="grid grid-cols-1 sm:grid-cols-2 gap-2 mt-3 p-2.5 bg-surface-container-low rounded-lg text-on-surface font-body-sm text-body-sm">
<div class="flex flex-col">
<span class="font-label-caps text-label-caps text-on-surface-variant uppercase">Tarif Retribusi Resmi Perda</span>
<span class="font-semibold text-primary">Rp 3.000 <span class="text-on-surface-variant font-normal">(Pelajar)</span> / Rp 5.000 <span class="text-on-surface-variant font-normal">(Dewasa)</span> / Rp 15.000 <span class="text-on-surface-variant font-normal">(WNA)</span></span>
</div>
<div class="flex flex-col">
<span class="font-label-caps text-label-caps text-on-surface-variant uppercase">Fasilitas Utama</span>
<span class="truncate" title="Audio Visual Teater, Ruang Koleksi Tekstil Tenun Silungkang, Taman Miniatur, Audio Tour QR">Audio Visual, Tenun Silungkang, Audio QR</span>
</div>
</div>
</div>
<!-- Action Toolbar -->
<div class="flex flex-wrap items-center justify-between gap-2 mt-4 pt-3 bg-surface-container-low rounded-lg px-3 py-2">
<div class="flex items-center gap-2">
<span class="font-label-caps text-label-caps text-on-surface-variant">Reservasi Rombongan: <strong class="text-on-surface">14 Sekolah Bulan Ini</strong></span>
<span class="text-outline">•</span>
<span class="font-label-caps text-label-caps text-on-surface-variant">E-Tiket: <strong class="text-secondary font-bold">Online</strong></span>
</div>
<div class="flex items-center gap-1.5">
<button class="px-2.5 py-1.5 rounded-lg bg-surface-container text-on-surface hover:bg-surface-container-high font-label-md text-label-md transition-all" type="button">
                    Katalog Koleksi
                  </button>
<button class="px-3 py-1.5 rounded-lg bg-primary-container text-on-primary font-label-md text-label-md shadow-sm hover:opacity-95 transition-all" type="button">
                    Kelola Detail &amp; Fasilitas
                  </button>
</div>
</div>
</div>
</article>
</div>
<!-- Pagination Section -->
<div class="p-space-md bg-surface-container-lowest rounded-xl shadow-sm flex items-center justify-between font-label-md text-label-md text-on-surface-variant">
<span>Menampilkan <strong class="text-on-surface">1 - 5</strong> dari <strong class="text-on-surface">42</strong> objek wisata terverifikasi</span>
<div class="flex items-center gap-1">
<button class="px-3 py-1.5 rounded-lg bg-surface-container hover:bg-surface-container-high text-on-surface transition-all disabled:opacity-40" disabled="" type="button">
              Sebelumnya
            </button>
<button class="w-8 h-8 rounded-lg bg-primary-container text-on-primary font-bold flex items-center justify-center shadow-sm" type="button">1</button>
<button class="w-8 h-8 rounded-lg bg-surface-container-low text-on-surface hover:bg-surface-container flex items-center justify-center transition-all" type="button">2</button>
<button class="w-8 h-8 rounded-lg bg-surface-container-low text-on-surface hover:bg-surface-container flex items-center justify-center transition-all" type="button">3</button>
<span class="px-1 text-outline">…</span>
<button class="w-8 h-8 rounded-lg bg-surface-container-low text-on-surface hover:bg-surface-container flex items-center justify-center transition-all" type="button">9</button>
<button class="px-3 py-1.5 rounded-lg bg-surface-container hover:bg-surface-container-high text-on-surface transition-all" type="button">
              Berikutnya
            </button>
</div>
</div>
</div>
<!-- Right: Inspector Panel & SOP Compliance Standards (4 Columns) -->
<aside class="xl:col-span-4 flex flex-col gap-space-md">
<!-- Main Inspector Card -->
<div class="p-space-lg bg-surface-container-lowest rounded-xl shadow-sm flex flex-col gap-space-md">
<div class="flex items-center justify-between pb-space-sm bg-surface-container-low -mx-space-lg -mt-space-lg p-space-md rounded-t-xl">
<div class="flex items-center gap-2">
<div class="w-8 h-8 rounded-lg bg-primary-container text-on-primary flex items-center justify-center">
<span class="material-symbols-outlined text-[18px]">verified</span>
</div>
<div class="flex flex-col">
<span class="font-title-md text-title-md text-on-surface font-bold">Standar SOP Disparbud</span>
<span class="font-label-caps text-[10px] text-on-surface-variant uppercase">Audit Kepatuhan Kawasan Wisata</span>
</div>
</div>
<span class="px-2 py-0.5 rounded bg-surface-container-lowest text-secondary font-label-caps text-label-caps font-bold">2024 ACTIVE</span>
</div>
<!-- Compliance Indicator 1 -->
<div class="flex flex-col gap-1.5">
<div class="flex items-center justify-between">
<div class="flex items-center gap-1.5">
<span class="material-symbols-outlined text-[18px] text-primary">gavel</span>
<span class="font-label-lg text-label-lg text-on-surface font-semibold">Kepatuhan Perda No. 3/2023</span>
</div>
<span class="font-label-caps text-label-caps text-secondary font-bold">98% Patuh</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant">
              Kesesuaian tarif karcis fisik dan digital E-PAD terhadap regulasi retribusi resmi Pemkot Padang.
            </p>
<div class="w-full bg-surface-container-high h-2 rounded-full overflow-hidden mt-1">
<div class="bg-primary-container h-full rounded-full w-[98%]"></div>
</div>
</div>
<!-- Compliance Indicator 2 -->
<div class="flex flex-col gap-1.5 pt-2">
<div class="flex items-center justify-between">
<div class="flex items-center gap-1.5">
<span class="material-symbols-outlined text-[18px] text-secondary">health_and_safety</span>
<span class="font-label-lg text-label-lg text-on-surface font-semibold">Sertifikasi Keselamatan &amp; CHSE</span>
</div>
<span class="font-label-caps text-label-caps text-on-surface-variant font-bold">36 / 42 Objek</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant">
              Standar pelampung Pos SAR, jalur evakuasi gempa/tsunami (Shelter Tsunami Padang), serta fasilitas P3K.
            </p>
<div class="w-full bg-surface-container-high h-2 rounded-full overflow-hidden mt-1">
<div class="bg-secondary h-full rounded-full w-[85%]"></div>
</div>
</div>
<!-- Live Citizen Complaints Box -->
<div class="flex flex-col gap-2 pt-2">
<div class="flex items-center justify-between">
<span class="font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wide">Rekap Aduan Warga Aktif</span>
<span class="px-2 py-0.5 rounded-full bg-surface-container-high text-on-surface font-label-caps text-label-caps">SP4N Lapor</span>
</div>
<div class="p-3 bg-surface-container-low rounded-lg flex flex-col gap-2">
<div class="flex items-start justify-between gap-2">
<div class="flex items-center gap-1.5">
<span class="material-symbols-outlined text-[16px] text-primary">warning</span>
<span class="font-label-md text-label-md font-bold text-on-surface">Trek Tangga Gunung Padang</span>
</div>
<span class="font-label-caps text-[10px] px-2 py-0.5 rounded bg-surface-container-high text-on-surface font-semibold">Sedang Ditangani</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant">
                "Anak tangga nomor 142 menuju makam Siti Nurbaya licin tertutup lumut pasca hujan lebat."
              </p>
<div class="flex items-center justify-between text-on-surface-variant font-label-caps text-[10px] pt-1">
<span>Pelapor: Rian P. (Aplikasi Padang Sejahtera)</span>
<span>Ditangani Disparbud</span>
</div>
</div>
</div>
<!-- Interactive Field Audit Action CTA -->
<div class="pt-space-xs flex flex-col gap-2">
<button class="w-full py-3 bg-primary-container text-on-primary font-label-lg text-label-lg rounded-lg shadow-sm hover:opacity-95 transition-all flex items-center justify-center gap-2" type="button">
<span class="material-symbols-outlined text-[20px]">assignment_turned_in</span>
<span>Verifikasi Audit Lapangan Triwulan III</span>
</button>
<p class="font-label-caps text-center text-on-surface-variant text-[11px]">
              Jadwal Inspeksi Terdekat: 18 Juli 2024 • Wilayah Teluk Kabung
            </p>
</div>
</div>
<!-- GIS Spatial Distribution Snapshot -->
<div class="p-space-md bg-surface-container-lowest rounded-xl shadow-sm flex flex-col gap-space-sm">
<div class="flex items-center justify-between">
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-[18px] text-secondary">map</span>
<span class="font-title-md text-title-md font-bold text-on-surface">Peta Geospasial Kawasan</span>
</div>
<a class="font-label-caps text-label-caps text-primary hover:underline" href="#">Buka WebGIS</a>
</div>
<div class="w-full h-44 bg-surface-container rounded-lg overflow-hidden relative shadow-inner" data-location="Kota Padang, Sumatera Barat" style="">
<div class="absolute inset-0 flex items-center justify-center bg-surface-container-low/60 pointer-events-none">
<div class="flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-surface-container-lowest shadow-sm">
<span class="w-2 h-2 rounded-full bg-primary animate-pulse"></span>
<span class="font-label-caps text-label-caps text-on-surface font-semibold">42 Titik Koordinat Terplot</span>
</div>
</div>
</div>
<div class="grid grid-cols-2 gap-2 text-on-surface-variant font-label-caps text-label-caps pt-1">
<div class="p-2 bg-surface-container-low rounded-lg">
<span class="block text-on-surface font-bold text-sm">22 Objek</span>
<span>Zona Pesisir &amp; Pulau</span>
</div>
<div class="p-2 bg-surface-container-low rounded-lg">
<span class="block text-on-surface font-bold text-sm">20 Objek</span>
<span>Zona Perkotaan &amp; Budaya</span>
</div>
</div>
</div>
</aside>
</div>
</div>
</div>
<script>
  // Simple filter simulation
  const searchInput = document.getElementById('destSearchInput');
  const kecamatanSelect = document.getElementById('kecamatanSelect');

  function applyQuickFilter() {
    const query = (searchInput?.value || '').toLowerCase();
    const articles = document.querySelectorAll('article');

    articles.forEach(article => {
      const text = article.innerText.toLowerCase();
      if (text.includes(query)) {
        article.style.display = 'flex';
      } else {
        article.style.display = 'none';
      }
    });
  }

  if (searchInput) {
    searchInput.addEventListener('input', applyQuickFilter);
  }
</script></main></div></body></html>

    <div class="mt-6">
        {{ $destinations->links() }}
    </div>
@endsection
