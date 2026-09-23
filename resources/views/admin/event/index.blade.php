@extends('layouts.dashboard')

@section('title', 'Manajemen Event & E-Tiket')

@section('content')
    <div class="mb-6">
        <h1 class="font-jakarta font-bold text-[24px]">Manajemen Event & E-Tiket</h1>
    </div>

    <!DOCTYPE html>

<html lang="id"><head><meta charset="utf-8"/><meta content="width=device-width, initial-scale=1.0" name="viewport"/><meta content="web_dashboard" name="shell-type"/><style>@layer base{html,body{margin:0;padding:0;}body{overscroll-behavior:none;}main>:first-child{margin-top:0!important;}main>:last-child{margin-bottom:0!important;}}::-webkit-scrollbar{display:none;}</style><link href="https://fonts.googleapis.com" rel="preconnect"/><link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/><link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&amp;family=Plus+Jakarta+Sans:wght@500;600;700;800&amp;display=swap" rel="stylesheet"/><link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/><script src="https://cdn.tailwindcss.com"></script><script id="tailwind-config">tailwind.config={darkMode:"class",theme:{extend:{colors:{"on-secondary-container":"#715300","on-primary-fixed-variant":"#881c24","on-secondary":"#ffffff","primary-fixed":"#ffdad8","surface-container":"#eeeeeb","on-primary-fixed":"#410007","surface-container-highest":"#e2e3e0","tertiary-fixed":"#e1e2e6","secondary-fixed":"#ffdfa0","on-tertiary-container":"#b6b8bc","on-surface-variant":"#574140","tertiary-fixed-dim":"#c5c6ca","secondary-container":"#ffc641","tertiary-container":"#46494c","surface-container-lowest":"#ffffff","on-tertiary-fixed-variant":"#44474a","on-primary-container":"#ff9d9b","surface":"#f9f9f6","outline-variant":"#debfbe","inverse-on-surface":"#f1f1ee","error-container":"#ffdad6","on-background":"#1a1c1b","primary":"#6b0212","on-secondary-fixed":"#261a00","inverse-surface":"#2f312f","on-tertiary-fixed":"#191c1f","on-error-container":"#93000a","inverse-primary":"#ffb3b1","surface-bright":"#f9f9f6","secondary":"#795900","surface-dim":"#dadad7","tertiary":"#303336","primary-container":"#8b1e26","surface-container-high":"#e8e8e5","on-primary":"#ffffff","on-error":"#ffffff","background":"#f9f9f6","surface-variant":"#e2e3e0","outline":"#8b7170","on-surface":"#1a1c1b","primary-fixed-dim":"#ffb3b1","surface-tint":"#a93539","surface-container-low":"#f4f4f1","error":"#ba1a1a","on-tertiary":"#ffffff","secondary-fixed-dim":"#f6be39","on-secondary-fixed-variant":"#5c4300"},borderRadius:{DEFAULT:"0.25rem",lg:"0.5rem",xl:"0.75rem",full:"9999px"},spacing:{"space-xl":"2.5rem","space-lg":"1.5rem","space-md":"1rem","gutter-mobile":"1rem",margin:"2rem","space-xs":"0.25rem","space-sm":"0.5rem","margin-mobile":"1rem",gutter:"1.5rem"},fontFamily:{"label-md":["Plus Jakarta Sans"],"body-sm":["Inter"],"headline-xl":["Plus Jakarta Sans"],"headline-xl-mobile":["Plus Jakarta Sans"],"body-md":["Inter"],"headline-lg-mobile":["Plus Jakarta Sans"],"display-hero-mobile":["Plus Jakarta Sans"],"body-lg":["Inter"],"display-hero":["Plus Jakarta Sans"],"title-md":["Plus Jakarta Sans"],"headline-md":["Plus Jakarta Sans"],"headline-sm":["Plus Jakarta Sans"],"headline-lg":["Plus Jakarta Sans"],"label-caps":["Plus Jakarta Sans"],"label-lg":["Plus Jakarta Sans"]},fontSize:{"label-md":["12px",{lineHeight:"16px",fontWeight:"600"}],"body-sm":["13px",{lineHeight:"20px",fontWeight:"400"}],"headline-xl":["40px",{lineHeight:"48px",fontWeight:"700"}],"headline-xl-mobile":["30px",{lineHeight:"38px",fontWeight:"700"}],"body-md":["15px",{lineHeight:"24px",fontWeight:"400"}],"headline-lg-mobile":["24px",{lineHeight:"32px",fontWeight:"700"}],"display-hero-mobile":["36px",{lineHeight:"44px",fontWeight:"800"}],"body-lg":["18px",{lineHeight:"28px",fontWeight:"400"}],"display-hero":["56px",{lineHeight:"64px",fontWeight:"800"}],"title-md":["16px",{lineHeight:"24px",fontWeight:"600"}],"headline-md":["24px",{lineHeight:"32px",fontWeight:"600"}],"headline-sm":["20px",{lineHeight:"28px",fontWeight:"600"}],"headline-lg":["32px",{lineHeight:"40px",fontWeight:"700"}],"label-caps":["11px",{lineHeight:"16px",fontWeight:"700"}],"label-lg":["14px",{lineHeight:"20px",fontWeight:"600"}]}}}};</script></head><body class="bg-surface font-body-md text-on-surface"><aside class="fixed left-0 top-0 h-full w-72 bg-surface-container-lowest z-50 flex flex-col justify-between shadow-[0_1px_8px_rgba(0,0,0,0.04)]"><div class="flex flex-col"><div class="px-space-lg pt-space-lg pb-space-md flex items-center gap-space-sm"><img alt="Modern minimalist geometric logo for RuangPadang with stylized Minangkabau Gonjong curved roofs and clean typography. Brand logo. - Primary color: #8b1e26
- Font: plusJakartaSans
- Mode: light
- Roundness: rounded-md
" class="h-8 w-auto object-contain" src="https://lh3.googleusercontent.com/aida/AEtjO1UBYkcSAvwhjZ7hUlgTc_KhtakFeQaI9osnIT_r7-Hwogm-wcSuwXL865KJESxFPRX2j9Q0GMsYna5s10Zq1MhbhkeFDkt88CPD4nUy_gRRDvDAmv4VLHTJfoYkoAr4kCxCMjd5b1ElRwT-sV7gx2FBthvrhEe-NjabPPAN4-T0OMxNGjonPnVZwDyH78F6rOPZp9ur_0I8v2ncH4VRq1FqqY98JixLXMFtOAtR6k7cNQzK0iRzLSTabF6E"/><div class="flex flex-col min-w-0"><div class="flex items-center gap-space-xs"><span class="font-title-md text-title-md text-primary tracking-tight truncate">RuangPadang</span><span class="px-1.5 py-0.5 rounded bg-primary-container text-on-primary font-label-caps text-[10px] tracking-wider uppercase">V2.4</span></div><span class="font-label-caps text-label-caps text-on-surface-variant tracking-wider uppercase truncate">DISKOMINFO • SUPER ADMIN</span></div></div><div class="px-space-md py-space-xs"><div class="px-space-sm py-1.5 bg-surface-container-low rounded-lg flex items-center justify-between"><span class="font-label-caps text-label-caps text-on-surface-variant uppercase">Wilayah Operasional</span><span class="font-label-caps text-label-caps text-secondary font-semibold">Kota Padang</span></div></div><nav class="flex flex-col gap-1 px-space-md py-space-sm" data-active-classes="bg-primary-container text-on-primary font-title-md shadow-sm rounded-lg"><a class="group flex items-center justify-between px-space-md py-2.5 rounded-lg text-on-surface-variant hover:bg-surface-container hover:text-on-surface transition-all" data-path="ringkasan-kota" href="#"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-[20px]">dashboard</span><span class="font-label-lg text-label-lg">Ringkasan Kota</span></div><span class="material-symbols-outlined text-[16px] opacity-0 group-hover:opacity-100 transition-opacity">chevron_right</span></a><a class="group flex items-center justify-between px-space-md py-2.5 rounded-lg text-on-surface-variant hover:bg-surface-container hover:text-on-surface transition-all" data-path="pengaduan-sp4n" href="#"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-[20px]">campaign</span><span class="font-label-lg text-label-lg">Pengaduan SP4N</span></div><span class="px-2 py-0.5 rounded-full bg-error-container text-on-error-container font-label-caps text-label-caps">5 Baru</span></a><a class="group flex items-center justify-between px-space-md py-2.5 rounded-lg text-on-surface-variant hover:bg-surface-container hover:text-on-surface transition-all" data-path="kurasi-destinasi" href="#"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-[20px]">travel_explore</span><span class="font-label-lg text-label-lg">Kurasi Destinasi</span></div><span class="material-symbols-outlined text-[16px] opacity-0 group-hover:opacity-100 transition-opacity">chevron_right</span></a><a class="group flex items-center justify-between px-space-md py-2.5 rounded-lg text-on-surface-variant hover:bg-surface-container hover:text-on-surface transition-all" data-path="event-e-tiket" href="#"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-[20px]">confirmation_number</span><span class="font-label-lg text-label-lg">Event &amp; E-Tiket</span></div><span class="material-symbols-outlined text-[16px] opacity-0 group-hover:opacity-100 transition-opacity">chevron_right</span></a><a class="group flex items-center justify-between px-space-md py-2.5 rounded-lg text-on-surface-variant hover:bg-surface-container hover:text-on-surface transition-all" data-path="umkm-kuliner" href="#"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-[20px]">storefront</span><span class="font-label-lg text-label-lg">UMKM &amp; Kuliner</span></div><span class="px-2 py-0.5 rounded-full bg-secondary-container text-on-secondary-container font-label-caps text-label-caps font-bold">3 Pending</span></a><a class="group flex items-center justify-between px-space-md py-2.5 rounded-lg text-on-surface-variant hover:bg-surface-container hover:text-on-surface transition-all" data-path="direktori-opd" href="#"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-[20px]">account_balance</span><span class="font-label-lg text-label-lg">Direktori OPD</span></div><span class="material-symbols-outlined text-[16px] opacity-0 group-hover:opacity-100 transition-opacity">chevron_right</span></a><a class="group flex items-center justify-between px-space-md py-2.5 rounded-lg text-on-surface-variant hover:bg-surface-container hover:text-on-surface transition-all" data-path="pengaturan-audit" href="#"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-[20px]">admin_panel_settings</span><span class="font-label-lg text-label-lg">Pengaturan &amp; Audit</span></div><span class="material-symbols-outlined text-[16px] opacity-0 group-hover:opacity-100 transition-opacity">chevron_right</span></a></nav></div><div class="p-space-md"><div class="p-space-md bg-surface-container-low rounded-xl flex flex-col gap-space-xs shadow-[0_1px_4px_rgba(0,0,0,0.02)]"><div class="flex items-center justify-between"><div class="flex items-center gap-space-xs"><span class="relative flex h-2.5 w-2.5"><span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-secondary opacity-75"></span><span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-secondary"></span></span><span class="font-title-md text-title-md text-on-surface font-semibold">Smart City 112</span></div><span class="font-label-caps text-label-caps px-2 py-0.5 rounded-full bg-surface-container text-on-surface-variant font-bold">Normal</span></div><p class="font-body-sm text-body-sm text-on-surface-variant mt-1">Uptime Node: <span class="font-semibold text-on-surface">99.98%</span></p><div class="flex items-center gap-space-xs mt-1 text-on-surface-variant"><span class="material-symbols-outlined text-[14px]">router</span><span class="font-label-caps text-[10px] uppercase tracking-wide">Fiber Optik Command Center</span></div></div></div></aside><div class="pl-72"><header class="fixed top-0 left-72 right-0 h-16 bg-surface/85 backdrop-blur-xl z-40 shadow-[0_1px_8px_rgba(0,0,0,0.04)]"><div class="h-16 w-full px-space-lg flex items-center justify-between gap-space-lg"><div class="flex items-center gap-space-md flex-1 max-w-2xl"><img alt="Modern minimalist geometric logo for RuangPadang with stylized Minangkabau Gonjong curved roofs and clean typography. Brand logo. - Primary color: #8b1e26
- Font: plusJakartaSans
- Mode: light
- Roundness: rounded-md
" class="h-7 w-auto object-contain hidden" src="https://lh3.googleusercontent.com/aida/AEtjO1UBYkcSAvwhjZ7hUlgTc_KhtakFeQaI9osnIT_r7-Hwogm-wcSuwXL865KJESxFPRX2j9Q0GMsYna5s10Zq1MhbhkeFDkt88CPD4nUy_gRRDvDAmv4VLHTJfoYkoAr4kCxCMjd5b1ElRwT-sV7gx2FBthvrhEe-NjabPPAN4-T0OMxNGjonPnVZwDyH78F6rOPZp9ur_0I8v2ncH4VRq1FqqY98JixLXMFtOAtR6k7cNQzK0iRzLSTabF6E"/><div class="relative w-full"><span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-outline text-[20px]">search</span><input class="w-full h-10 pl-10 pr-4 bg-surface-container-lowest rounded-lg font-body-sm text-body-sm text-on-surface placeholder:text-outline focus:outline-none focus:ring-2 focus:ring-primary/20 shadow-[0_1px_3px_rgba(0,0,0,0.02)] transition-all" placeholder="Cari tiket aduan, destinasi, NIK pemohon, atau vendor..." type="text"/></div></div><div class="flex items-center gap-space-md"><div class="hidden sm:flex items-center gap-1.5 px-3 py-1.5 bg-surface-container-low rounded-full"><span class="material-symbols-outlined text-[16px] text-secondary">share_location</span><span class="font-label-caps text-label-caps text-on-surface font-bold uppercase">GIS Aktif</span><span class="h-1.5 w-1.5 rounded-full bg-secondary-fixed-dim"></span></div><button class="inline-flex items-center gap-space-xs px-3.5 py-2 bg-primary-container text-on-primary font-label-lg text-label-lg rounded-lg shadow-sm hover:opacity-95 transition-all" type="button"><span class="material-symbols-outlined text-[18px]">add_circle</span><span>+ Buat Agenda</span></button><button class="relative p-2 text-on-surface-variant hover:text-on-surface hover:bg-surface-container rounded-lg transition-colors" type="button"><span class="material-symbols-outlined text-[22px]">notifications</span><span class="absolute top-1.5 right-1.5 h-2 w-2 rounded-full bg-primary"></span></button><div class="flex items-center gap-space-sm pl-space-xs"><div class="w-8 h-8 rounded-full bg-primary flex items-center justify-center text-on-primary"><span class="material-symbols-outlined text-on-primary text-[18px]">person</span></div><div class="hidden md:flex flex-col items-start"><span class="font-label-md text-label-md text-on-surface leading-tight">Admin Utama</span><span class="font-label-caps text-[10px] text-on-surface-variant uppercase">Super Admin Pemkot</span></div><span class="material-symbols-outlined text-on-surface-variant text-[18px]">expand_more</span></div></div></div></header><main class="w-full pt-16 bg-surface"><div class="flex flex-col w-full">
<!-- Top Breadcrumb & Administrative Metadata Strip -->
<div class="px-space-lg py-space-sm bg-surface-container-low flex flex-wrap items-center justify-between gap-space-sm">
<div class="flex items-center gap-space-xs text-on-surface-variant font-label-caps tracking-wider uppercase">
<span class="hover:text-primary transition-colors cursor-pointer">Super Admin</span>
<span class="material-symbols-outlined text-[14px]">chevron_right</span>
<span class="hover:text-primary transition-colors cursor-pointer">Event &amp; Budaya</span>
<span class="material-symbols-outlined text-[14px]">chevron_right</span>
<span class="text-primary font-bold">Pusat Kendali Event &amp; E-Tiketing Kota</span>
</div>
<div class="flex items-center gap-space-md">
<div class="flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-surface-container-highest text-on-surface">
<span class="h-2 w-2 rounded-full bg-secondary animate-pulse"></span>
<span class="font-label-caps text-[11px] font-semibold tracking-wide">KEN SYNC AKTIF • KEMENPAREKRAF RI</span>
</div>
<div class="text-on-surface-variant font-label-caps text-[11px]">
        SINKRONISASI BAPENDA: <span class="font-bold text-on-surface">HARI INI, 15:42 WIB</span>
</div>
</div>
</div>
<!-- Page Header Container -->
<div class="px-space-lg pt-space-lg pb-space-md flex flex-col xl:flex-row xl:items-start justify-between gap-space-lg bg-surface">
<div class="max-w-4xl flex flex-col gap-space-xs">
<div class="flex items-center gap-space-sm">
<div class="px-2 py-0.5 rounded bg-primary text-on-primary font-label-caps uppercase tracking-wider">
          OPD Terpadu: Dispar &amp; Bapenda
        </div>
<span class="font-label-caps text-secondary font-bold tracking-widest uppercase">Smart Ticketing Engine V2.4</span>
</div>
<h1 class="font-headline-lg text-headline-lg text-primary tracking-tight">
        Pusat Manajemen Event Budaya &amp; E-Tiket Terpadu
      </h1>
<p class="font-body-md text-body-md text-on-surface-variant leading-relaxed">
        Pengaturan kuota tiket festival, monitoring validasi gerbang turnstile real-time, rekonsiliasi penerimaan tiket QRIS Bank Nagari, dan integrasi kalender Kharisma Event Nusantara (KEN).
      </p>
</div>
<!-- Action CTAs -->
<div class="flex flex-wrap items-center gap-space-sm shrink-0">
<button class="inline-flex items-center gap-space-xs px-4 py-2.5 rounded-lg bg-surface-container-lowest text-on-surface shadow-sm hover:bg-surface-container transition-all" type="button">
<span class="material-symbols-outlined text-primary text-[20px]">picture_as_pdf</span>
<span class="font-label-lg text-label-lg font-semibold">Ekspor Rekap Tiket &amp; PAD (PDF)</span>
</button>
<button class="inline-flex items-center gap-space-xs px-5 py-2.5 rounded-lg bg-primary-container text-on-primary shadow-md hover:bg-primary transition-all" type="button">
<span class="material-symbols-outlined text-[20px]">add_circle</span>
<span class="font-label-lg text-label-lg font-bold">+ Buat Event Budaya Baru</span>
</button>
</div>
</div>
<!-- Top Metrics Overview Grid -->
<div class="px-space-lg py-space-sm grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-space-md">
<!-- Metric 1 -->
<div class="p-space-md rounded-xl bg-surface-container-lowest shadow-sm flex flex-col justify-between gap-space-sm relative overflow-hidden">
<div class="absolute right-2 -bottom-2 opacity-5 pointer-events-none">
<span class="material-symbols-outlined text-[96px] text-primary">festival</span>
</div>
<div class="flex items-center justify-between">
<span class="font-label-caps text-label-caps text-on-surface-variant tracking-wider uppercase">Total Event Tahun 2025</span>
<span class="px-2 py-0.5 rounded-full bg-surface-container font-label-caps text-on-surface-variant font-bold">12 Bulan</span>
</div>
<div class="flex flex-col">
<span class="font-headline-md text-headline-md text-primary font-bold">18 Agenda Resmi</span>
<div class="flex items-center gap-1.5 mt-1 text-on-surface-variant font-body-sm text-body-sm">
<span class="font-semibold text-secondary">4 KEN Nasional</span>
<span>•</span>
<span>6 Kota</span>
<span>•</span>
<span>8 Komunitas</span>
</div>
</div>
<div class="w-full bg-surface-container rounded-full h-1.5 overflow-hidden">
<div class="bg-primary-container h-full rounded-full" style="width: 68%;"></div>
</div>
</div>
<!-- Metric 2 -->
<div class="p-space-md rounded-xl bg-surface-container-lowest shadow-sm flex flex-col justify-between gap-space-sm relative overflow-hidden">
<div class="absolute right-2 -bottom-2 opacity-5 pointer-events-none">
<span class="material-symbols-outlined text-[96px] text-secondary">confirmation_number</span>
</div>
<div class="flex items-center justify-between">
<span class="font-label-caps text-label-caps text-on-surface-variant tracking-wider uppercase">Tiket Terjual Bulan Berjalan</span>
<span class="px-2 py-0.5 rounded-full bg-secondary-fixed text-on-secondary-fixed font-label-caps font-bold">+18.4% MoM</span>
</div>
<div class="flex flex-col">
<span class="font-headline-md text-headline-md text-on-surface font-bold">14.850 Tiket</span>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-1 truncate">
          Fest. Siti Nurbaya &amp; Dragon Boat
        </p>
</div>
<div class="flex items-center gap-2 text-on-surface-variant font-label-caps text-[11px]">
<span class="material-symbols-outlined text-[14px] text-secondary">insights</span>
<span>Target Bulanan: 18.000 Tiket (82.5%)</span>
</div>
</div>
<!-- Metric 3 -->
<div class="p-space-md rounded-xl bg-surface-container-lowest shadow-sm flex flex-col justify-between gap-space-sm relative overflow-hidden">
<div class="absolute right-2 -bottom-2 opacity-5 pointer-events-none">
<span class="material-symbols-outlined text-[96px] text-on-secondary-container">account_balance</span>
</div>
<div class="flex items-center justify-between">
<span class="font-label-caps text-label-caps text-on-surface-variant tracking-wider uppercase">Penerimaan Bruto E-Tiket</span>
<span class="px-2 py-0.5 rounded-full bg-surface-container-low text-on-surface-variant font-label-caps font-semibold">Kasda PAD</span>
</div>
<div class="flex flex-col">
<span class="font-headline-md text-headline-md text-secondary font-bold">Rp 1.120.450.000</span>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-1 leading-tight truncate">
          Kasda Bank Nagari: <span class="font-semibold text-on-surface">0100.0210.0001-9</span>
</p>
</div>
<div class="flex items-center gap-1.5 text-[11px] font-label-caps text-on-surface-variant">
<span class="inline-block w-2 h-2 rounded-full bg-secondary"></span>
<span>Rekonsiliasi Realtime QRIS Dinamis</span>
</div>
</div>
<!-- Metric 4 -->
<div class="p-space-md rounded-xl bg-surface-container-lowest shadow-sm flex flex-col justify-between gap-space-sm relative overflow-hidden">
<div class="absolute right-2 -bottom-2 opacity-5 pointer-events-none">
<span class="material-symbols-outlined text-[96px] text-tertiary">qr_code_scanner</span>
</div>
<div class="flex items-center justify-between">
<span class="font-label-caps text-label-caps text-on-surface-variant tracking-wider uppercase">Turnstile Scanner Gate</span>
<span class="flex items-center gap-1 px-2 py-0.5 rounded-full bg-surface-container font-label-caps text-secondary font-bold">
<span class="h-1.5 w-1.5 rounded-full bg-secondary"></span>
          100% Online
        </span>
</div>
<div class="flex flex-col">
<span class="font-headline-md text-headline-md text-tertiary font-bold">14 Gate Aktif</span>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-1">
          Avg. Scan Speed: <span class="font-semibold text-on-surface">1.2 detik/tiket</span>
</p>
</div>
<div class="flex items-center gap-1.5 text-[11px] font-label-caps text-on-surface-variant">
<span class="material-symbols-outlined text-[14px] text-primary">verified_user</span>
<span>Zero queue incident reported</span>
</div>
</div>
</div>
<!-- Interactive Control Tabs -->
<div class="px-space-lg pt-space-md">
<div class="flex items-center gap-space-sm p-1.5 bg-surface-container-low rounded-xl overflow-x-auto">
<button class="px-4 py-2 rounded-lg bg-surface-container-lowest text-primary font-title-md text-title-md shadow-sm flex items-center gap-2 whitespace-nowrap" type="button">
<span class="material-symbols-outlined text-[20px]">theater_comedy</span>
<span>Event Berjalan &amp; Mendatang</span>
<span class="px-2 py-0.5 rounded-full bg-primary-fixed text-on-primary-fixed font-label-caps text-label-caps font-bold">3</span>
</button>
<button class="px-4 py-2 rounded-lg text-on-surface-variant hover:text-on-surface hover:bg-surface-container transition-all font-title-md text-title-md flex items-center gap-2 whitespace-nowrap" type="button">
<span class="material-symbols-outlined text-[20px]">history</span>
<span>Riwayat Event Selesai</span>
<span class="px-2 py-0.5 rounded-full bg-surface-container-highest text-on-surface-variant font-label-caps text-label-caps">15</span>
</button>
<button class="px-4 py-2 rounded-lg text-on-surface-variant hover:text-on-surface hover:bg-surface-container transition-all font-title-md text-title-md flex items-center gap-2 whitespace-nowrap" type="button">
<span class="material-symbols-outlined text-[20px]">meeting_room</span>
<span>Monitoring Turnstile &amp; Gate Live</span>
<span class="h-2 w-2 rounded-full bg-secondary"></span>
</button>
<button class="px-4 py-2 rounded-lg text-on-surface-variant hover:text-on-surface hover:bg-surface-container transition-all font-title-md text-title-md flex items-center gap-2 whitespace-nowrap" type="button">
<span class="material-symbols-outlined text-[20px]">payments</span>
<span>Konfigurasi Tarif &amp; Subsidi PAD</span>
</button>
</div>
</div>
<!-- Main Content Mosaic (Section 1 & Side Panels) -->
<div class="px-space-lg py-space-md grid grid-cols-1 lg:grid-cols-12 gap-space-lg">
<!-- Left Column: Active Events Management Cards (8 Cols) -->
<div class="lg:col-span-8 flex flex-col gap-space-md">
<!-- Section Header -->
<div class="flex items-center justify-between">
<div class="flex items-center gap-2">
<span class="h-4 w-1 bg-primary rounded-full"></span>
<h2 class="font-headline-sm text-headline-sm text-on-surface">Event Aktif Dalam Pengawasan</h2>
</div>
<div class="flex items-center gap-2">
<button class="p-1.5 rounded-lg bg-surface-container hover:bg-surface-container-highest text-on-surface-variant" type="button">
<span class="material-symbols-outlined text-[18px]">filter_list</span>
</button>
<button class="p-1.5 rounded-lg bg-surface-container hover:bg-surface-container-highest text-on-surface-variant" type="button">
<span class="material-symbols-outlined text-[18px]">sort</span>
</button>
</div>
</div>
<!-- Card 1: Festival Siti Nurbaya 2025 -->
<div class="rounded-xl bg-surface-container-lowest shadow-sm overflow-hidden flex flex-col">
<!-- Card Hero Media / Identity -->
<div class="p-space-md flex flex-col sm:flex-row gap-space-md justify-between bg-surface-container-low/50">
<div class="flex gap-space-md">
<div class="w-24 h-24 sm:w-28 sm:h-28 rounded-xl overflow-hidden shrink-0 relative bg-surface-container">
<img class="w-full h-full object-cover" data-alt="A cinematic documentary photograph of the Siti Nurbaya cultural festival along the Batang Arau river in Padang, showing decorated illuminated traditional boats, heritage bridges, vibrant crowds in traditional Minangkabau attire with deep maroon and warm gold accents in twilight." src="https://lh3.googleusercontent.com/aida-public/AB6AXuBUVkDwRcAU0bjXBAajCj5y4n8t70G56nqdUCypoPy-Aa4HltepGdk2Xq58hJjbLLi1gujRfYLEOxAACBDSoodGigEcYMLyCkqigqE19fFW8nyKzwOFpEk-OM-ymaYJ5LzVBiKsI8IyefWrG5Ojwe5z25xfCesyHQ1kHNmyFFAYfKGB4mzKNFfhtTQ3Ptg18ehiJ_-dh2ge01IZQI3B2OX2msij_PZJ8rnMd2IqzLHQetWtPXUouzKWAA"/>
<span class="absolute bottom-1.5 left-1.5 px-2 py-0.5 rounded bg-primary text-on-primary font-label-caps text-[10px] uppercase font-bold">KEN 2025</span>
</div>
<div class="flex flex-col justify-between">
<div>
<div class="flex flex-wrap items-center gap-space-xs mb-1">
<span class="px-2 py-0.5 rounded-full bg-secondary-fixed text-on-secondary-fixed font-label-caps text-label-caps font-bold">Agenda Unggulan Nasional</span>
<span class="px-2 py-0.5 rounded-full bg-surface-container text-on-surface-variant font-label-caps text-label-caps">ID: EVT-PDG-25-001</span>
</div>
<h3 class="font-title-md text-title-md text-on-surface font-bold">Festival Siti Nurbaya 2025 (Kharisma Event Nusantara - KEN)</h3>
<div class="flex flex-wrap items-center gap-y-1 gap-x-space-md text-on-surface-variant font-body-sm text-body-sm mt-1.5">
<div class="flex items-center gap-1">
<span class="material-symbols-outlined text-[16px] text-primary">calendar_today</span>
<span>18 - 20 Juli 2025 (16:00 - 23:00 WIB)</span>
</div>
<div class="flex items-center gap-1">
<span class="material-symbols-outlined text-[16px] text-secondary">location_on</span>
<span>Kawasan Batang Arau &amp; Panggung Apung</span>
</div>
</div>
</div>
<div class="flex items-center gap-2 mt-2">
<span class="flex items-center gap-1 px-2 py-0.5 rounded-full bg-surface-container text-on-surface font-label-caps text-[11px]">
<span class="h-1.5 w-1.5 rounded-full bg-secondary"></span>
                  Turnstile Gate 1, 2, &amp; 3 Online
                </span>
<span class="px-2 py-0.5 rounded-full bg-primary-fixed text-on-primary-fixed-variant font-label-caps text-[11px] font-semibold">
                  Validasi Tiket Ready
                </span>
</div>
</div>
</div>
</div>
<!-- Quota Progress & Breakdown Section -->
<div class="p-space-md flex flex-col gap-space-md">
<div>
<div class="flex items-center justify-between mb-1.5">
<span class="font-label-md text-label-md text-on-surface">Alokasi Total Kuota Tiket Resmi</span>
<span class="font-label-md text-label-md text-primary font-bold">1.150 / 1.500 Tiket Terjual (76.6%)</span>
</div>
<div class="w-full h-3 bg-surface-container rounded-full overflow-hidden flex">
<div class="bg-primary-container h-full" style="width: 76.6%;"></div>
</div>
</div>
<!-- Category Ticket Breakdown Sub-Cards -->
<div class="grid grid-cols-1 sm:grid-cols-3 gap-space-sm">
<div class="p-space-sm rounded-lg bg-surface-container-low flex flex-col gap-1">
<div class="flex items-center justify-between">
<span class="font-label-caps text-[11px] text-on-surface-variant uppercase font-semibold">Pelataran Dermaga</span>
<span class="font-label-caps text-[11px] text-secondary font-bold">Rp 10.000</span>
</div>
<span class="font-title-md text-title-md text-on-surface font-bold">420 <span class="text-body-sm font-normal text-on-surface-variant">/ 500 terjual</span></span>
<div class="w-full bg-surface-container rounded-full h-1 mt-1">
<div class="bg-primary h-full rounded-full" style="width: 84%;"></div>
</div>
</div>
<div class="p-space-sm rounded-lg bg-surface-container-low flex flex-col gap-1">
<div class="flex items-center justify-between">
<span class="font-label-caps text-[11px] text-on-surface-variant uppercase font-semibold">Regular Cultural</span>
<span class="font-label-caps text-[11px] text-secondary font-bold">Rp 15.000</span>
</div>
<span class="font-title-md text-title-md text-on-surface font-bold">450 <span class="text-body-sm font-normal text-on-surface-variant">/ 500 terjual</span></span>
<div class="w-full bg-surface-container rounded-full h-1 mt-1">
<div class="bg-primary-container h-full rounded-full" style="width: 90%;"></div>
</div>
</div>
<div class="p-space-sm rounded-lg bg-surface-container-low flex flex-col gap-1">
<div class="flex items-center justify-between">
<span class="font-label-caps text-[11px] text-on-surface-variant uppercase font-semibold">VIP Grand Cultural</span>
<span class="font-label-caps text-[11px] text-secondary font-bold">Rp 25.000</span>
</div>
<span class="font-title-md text-title-md text-on-surface font-bold">130 <span class="text-body-sm font-normal text-on-surface-variant">/ 150 terjual</span></span>
<div class="w-full bg-surface-container rounded-full h-1 mt-1">
<div class="bg-secondary h-full rounded-full" style="width: 86.6%;"></div>
</div>
</div>
</div>
<!-- Bottom Actions Bar -->
<div class="pt-space-xs flex flex-wrap items-center justify-between gap-space-sm">
<div class="flex items-center gap-space-xs">
<button class="px-3 py-1.5 rounded-lg bg-primary-container text-on-primary font-label-md text-label-md hover:bg-primary transition-colors flex items-center gap-1.5" type="button">
<span class="material-symbols-outlined text-[16px]">edit_calendar</span>
<span>Kelola Tiket &amp; Rundown</span>
</button>
<button class="px-3 py-1.5 rounded-lg bg-surface-container-high text-on-surface font-label-md text-label-md hover:bg-surface-container-highest transition-colors flex items-center gap-1.5" type="button">
<span class="material-symbols-outlined text-[16px]">monitoring</span>
<span>Live Dashboard Penonton</span>
</button>
</div>
<button class="px-3 py-1.5 rounded-lg bg-error-container text-on-error-container font-label-caps text-[11px] uppercase tracking-wider font-bold hover:opacity-90 transition-opacity" type="button">
              Tutup Penjualan Sementara
            </button>
</div>
</div>
</div>
<!-- Card 2: Padang International Dragon Boat 2025 -->
<div class="rounded-xl bg-surface-container-lowest shadow-sm overflow-hidden flex flex-col">
<div class="p-space-md flex flex-col sm:flex-row gap-space-md justify-between bg-surface-container-low/30">
<div class="flex gap-space-md">
<div class="w-24 h-24 sm:w-28 sm:h-28 rounded-xl overflow-hidden shrink-0 relative bg-surface-container">
<img class="w-full h-full object-cover" data-alt="Dynamic shot of colorful dragon boats racing on the river in Padang with enthusiastic paddlers, splashes of water, spectators on bleachers, overcast bright daylight, documentary sports photography style with Minangkabau flags in background." src="https://lh3.googleusercontent.com/aida-public/AB6AXuCan_15fEw7kjqQ3cYHlaNjCd4zckY3Pt4xz54ZwUyxlcFOoxd9orXMIxIMlVI2_N56bwYoU2vCTlSMY3oMcFWqc8RX5uEhgj-6L9Gkvip0Ppuf7TO6kzle5zrlnooOEV6ruA9-glyoAuUsPFkX927bLm-cMxOi-72DdygL-fCvM-C0c5WQBkSn4anZ36JusuddkztjsKZnfcmPOW56pc78cJlfEhyqebxfG0reVRhpH1O3AYGi59Cw5Q"/>
<span class="absolute bottom-1.5 left-1.5 px-2 py-0.5 rounded bg-tertiary text-on-tertiary font-label-caps text-[10px] uppercase font-bold">Internasional</span>
</div>
<div class="flex flex-col justify-between">
<div>
<div class="flex flex-wrap items-center gap-space-xs mb-1">
<span class="px-2 py-0.5 rounded-full bg-surface-container-high text-on-surface-variant font-label-caps text-label-caps font-semibold">Sport Tourism Skala Global</span>
<span class="px-2 py-0.5 rounded-full bg-secondary-fixed text-on-secondary-fixed font-label-caps text-label-caps font-bold">PODSI Padang</span>
</div>
<h3 class="font-title-md text-title-md text-on-surface font-bold">Padang International Dragon Boat 2025</h3>
<div class="flex flex-wrap items-center gap-y-1 gap-x-space-md text-on-surface-variant font-body-sm text-body-sm mt-1.5">
<div class="flex items-center gap-1">
<span class="material-symbols-outlined text-[16px] text-primary">event</span>
<span>1 - 3 Agustus 2025</span>
</div>
<div class="flex items-center gap-1">
<span class="material-symbols-outlined text-[16px] text-secondary">stadium</span>
<span>Kanal Banjir Batang Arau - GOR H. Agus Salim</span>
</div>
</div>
</div>
<div class="flex items-center gap-2 mt-2">
<span class="px-2 py-0.5 rounded-full bg-surface-container text-on-surface-variant font-label-caps text-[11px]">
                  Gate Validasi: Gate Utama GOR
                </span>
<span class="px-2 py-0.5 rounded-full bg-surface-container-low text-secondary font-label-caps text-[11px] font-bold">
                  Penjualan Berlangsung
                </span>
</div>
</div>
</div>
</div>
<div class="p-space-md flex flex-col gap-space-sm">
<div class="grid grid-cols-1 sm:grid-cols-2 gap-space-md">
<div class="p-space-sm rounded-lg bg-surface-container-low flex flex-col justify-between">
<div class="flex items-center justify-between">
<span class="font-label-caps text-label-caps text-on-surface-variant uppercase">Tribun Penonton VIP</span>
<span class="font-label-caps text-label-caps text-secondary font-bold">85% Terisi</span>
</div>
<span class="font-title-md text-title-md text-on-surface font-bold mt-1">850 <span class="text-body-sm font-normal text-on-surface-variant">/ 1.000 Tiket</span></span>
<div class="w-full bg-surface-container rounded-full h-1.5 mt-2">
<div class="bg-primary h-full rounded-full" style="width: 85%;"></div>
</div>
</div>
<div class="p-space-sm rounded-lg bg-surface-container-low flex flex-col justify-between">
<div class="flex items-center justify-between">
<span class="font-label-caps text-label-caps text-on-surface-variant uppercase">Pelataran Terbuka</span>
<span class="font-label-caps text-label-caps text-on-surface-variant font-semibold">Akses Publik</span>
</div>
<span class="font-title-md text-title-md text-on-surface font-bold mt-1">Bebas Biaya <span class="text-body-sm font-normal text-on-surface-variant">(Est. 25.000 Penonton)</span></span>
<span class="font-label-caps text-[11px] text-on-surface-variant mt-2">Pengamanan Dishub &amp; Satpol PP Terpadu</span>
</div>
</div>
<div class="pt-space-xs flex items-center justify-end gap-space-xs">
<button class="px-3 py-1.5 rounded-lg bg-surface-container-high text-on-surface font-label-md text-label-md hover:bg-surface-container-highest transition-colors" type="button">
              Monitoring Turnstile GOR
            </button>
<button class="px-3 py-1.5 rounded-lg bg-primary-container text-on-primary font-label-md text-label-md hover:bg-primary transition-colors" type="button">
              Kelola Kuota &amp; VIP Pass
            </button>
</div>
</div>
</div>
<!-- Card 3: Pawai Telong-Telong HUT Kota Padang -->
<div class="rounded-xl bg-surface-container-lowest shadow-sm p-space-md flex flex-col sm:flex-row gap-space-md items-start justify-between">
<div class="flex gap-space-md">
<div class="w-20 h-20 rounded-xl overflow-hidden shrink-0 bg-surface-container relative">
<img class="w-full h-full object-cover" data-alt="Traditional Minangkabau nighttime lantern parade named Telong-Telong with illuminated giant historic dragon and gonjong paper lanterns, children marching with fire torches through Padang city center streets, deep night atmosphere with warm festive glow." src="https://lh3.googleusercontent.com/aida-public/AB6AXuCGCyYq8jHnH-6GH20OESw-R42TRvKo_wLrtMm7Y5kVAnURgyxaIsI8aEVn4juuEnz2RJb3BHqOusvnPa8aiLPzCu-r42s-vngy1l8gFtcsGaw62g-wv45dy5lQwJ4G3YNuKJh6Vr6-DKCLx3e2SMe3aJyKUJTDSBCoAAir-K9M1nSn3nCb6_2MYc_Xxux70wuoMoPdHX2CXYGO-V3WJbf6rNiqwxkdqW-kwBxQF68Jkjm9f8lp-hrWmg"/>
</div>
<div class="flex flex-col">
<div class="flex items-center gap-space-xs mb-1">
<span class="px-2 py-0.5 rounded-full bg-primary-fixed text-on-primary-fixed-variant font-label-caps text-[11px] font-bold">HUT PADANG KE-356</span>
<span class="font-label-caps text-[11px] text-on-surface-variant">Karnaval Malam Budaya</span>
</div>
<h3 class="font-title-md text-title-md text-on-surface font-bold">Pawai Telong-Telong HUT Kota Padang ke-356</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-1">
              Jadwal: 6 - 7 Agustus 2025 | Lokasi: Jl. Samudera - Lapangan Imam Bonjol
            </p>
<div class="flex items-center gap-3 mt-2 text-[12px] font-label-caps text-on-surface-variant">
<span>Sistem: <strong class="text-on-surface font-semibold">Akses Gratis (Registrasi Digital PSI)</strong></span>
<span>•</span>
<span>Kuota Terbit: <strong class="text-primary font-semibold">5.000 E-Badge</strong></span>
</div>
</div>
</div>
<button class="shrink-0 px-3.5 py-2 rounded-lg bg-surface-container text-on-surface font-label-md text-label-md hover:bg-surface-container-high transition-colors" type="button">
          Lihat Konfigurasi Pawai
        </button>
</div>
</div>
<!-- Right Column: Live Turnstile Scanner Activity Feed & Audit Sec (4 Cols) -->
<div class="lg:col-span-4 flex flex-col gap-space-md">
<!-- Live Monitoring Panel Header -->
<div class="p-space-md rounded-xl bg-surface-container-lowest shadow-sm flex flex-col gap-space-md">
<div class="flex items-center justify-between">
<div class="flex items-center gap-2">
<span class="relative flex h-3 w-3">
<span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-secondary opacity-75"></span>
<span class="relative inline-flex rounded-full h-3 w-3 bg-secondary"></span>
</span>
<h2 class="font-title-md text-title-md text-on-surface font-bold">Live Turnstile Check-In Feed</h2>
</div>
<span class="font-label-caps text-[11px] text-on-surface-variant font-semibold">WebSocket Online</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant">
          Perekaman validasi scanner gerbang masuk otomatis di seluruh lokasi event aktif kota.
        </p>
<!-- Live Activity Stream Rows -->
<div class="flex flex-col gap-space-sm">
<!-- Stream Item 1 -->
<div class="p-space-sm rounded-lg bg-surface-container-low flex flex-col gap-1.5 transition-all hover:bg-surface-container">
<div class="flex items-center justify-between">
<span class="font-label-caps text-[11px] font-bold text-primary">#RP-TKT-SNF-9941</span>
<span class="font-label-caps text-[10px] text-on-surface-variant">2 Menit Lalu</span>
</div>
<div class="flex flex-col">
<span class="font-label-md text-label-md text-on-surface">Bpk. Kurnia Ilahi</span>
<span class="font-body-sm text-[12px] text-on-surface-variant">NIK: 137101******0002 • VIP Grand Cultural</span>
</div>
<div class="flex items-center justify-between pt-1">
<span class="font-label-caps text-[11px] text-on-surface-variant flex items-center gap-1">
<span class="material-symbols-outlined text-[14px]">door_front</span>
                Gate 2 Muaro VIP
              </span>
<span class="px-2 py-0.5 rounded-full bg-surface-container text-secondary font-label-caps text-[10px] font-bold uppercase">
                Terverifikasi Masuk
              </span>
</div>
</div>
<!-- Stream Item 2 -->
<div class="p-space-sm rounded-lg bg-surface-container-low flex flex-col gap-1.5 transition-all hover:bg-surface-container">
<div class="flex items-center justify-between">
<span class="font-label-caps text-[11px] font-bold text-tertiary">#RP-TKT-PDB-1042</span>
<span class="font-label-caps text-[10px] text-on-surface-variant">5 Menit Lalu</span>
</div>
<div class="flex flex-col">
<span class="font-label-md text-label-md text-on-surface">Siti Rahmawati</span>
<span class="font-body-sm text-[12px] text-on-surface-variant">Padang Dragon Boat • Regular Tribun</span>
</div>
<div class="flex items-center justify-between pt-1">
<span class="font-label-caps text-[11px] text-on-surface-variant flex items-center gap-1">
<span class="material-symbols-outlined text-[14px]">door_front</span>
                Gate Timur GOR
              </span>
<span class="px-2 py-0.5 rounded-full bg-surface-container text-secondary font-label-caps text-[10px] font-bold uppercase">
                Terverifikasi Masuk
              </span>
</div>
</div>
<!-- Stream Item 3 -->
<div class="p-space-sm rounded-lg bg-surface-container-low flex flex-col gap-1.5 transition-all hover:bg-surface-container">
<div class="flex items-center justify-between">
<span class="font-label-caps text-[11px] font-bold text-primary">#RP-TKT-SNF-9938</span>
<span class="font-label-caps text-[10px] text-on-surface-variant">8 Menit Lalu</span>
</div>
<div class="flex flex-col">
<span class="font-label-md text-label-md text-on-surface">Ahmad Fakhri</span>
<span class="font-body-sm text-[12px] text-on-surface-variant">Festival Siti Nurbaya • Pelataran Dermaga</span>
</div>
<div class="flex items-center justify-between pt-1">
<span class="font-label-caps text-[11px] text-on-surface-variant flex items-center gap-1">
<span class="material-symbols-outlined text-[14px]">door_front</span>
                Gate 1 Batang Arau
              </span>
<span class="px-2 py-0.5 rounded-full bg-surface-container text-secondary font-label-caps text-[10px] font-bold uppercase">
                Terverifikasi Masuk
              </span>
</div>
</div>
</div>
<button class="w-full py-2 rounded-lg bg-surface-container text-on-surface font-label-md text-label-md hover:bg-surface-container-high transition-colors text-center" type="button">
          Buka Seluruh Log Gerbang (Console)
        </button>
</div>
<!-- Section 3: Security & Fraud Prevention Box (Audit Diskominfo) -->
<div class="p-space-md rounded-xl bg-surface-container-lowest shadow-sm flex flex-col gap-space-sm relative overflow-hidden">
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-primary text-[22px]">admin_panel_settings</span>
<h3 class="font-title-md text-title-md text-on-surface font-bold">Protokol Keamanan Tiket (Diskominfo)</h3>
</div>
<p class="font-body-sm text-[12px] text-on-surface-variant">
          Standar validasi anti-duplikasi e-tiket terpadu dengan enkripsi waktu nyata dan audit perbankan daerah.
        </p>
<div class="flex flex-col gap-space-xs mt-1">
<!-- Item 1 -->
<div class="p-2.5 rounded-lg bg-surface-container-low flex items-start gap-2.5">
<span class="material-symbols-outlined text-secondary text-[18px] shrink-0 mt-0.5">timer</span>
<div class="flex flex-col">
<span class="font-label-md text-label-md text-on-surface">Anti-Duplikasi Dynamic QR</span>
<span class="font-body-sm text-[12px] text-on-surface-variant">Token barcode berotasi tiap 60 detik mencegah tangkapan layar liar calo tiket.</span>
</div>
</div>
<!-- Item 2 -->
<div class="p-2.5 rounded-lg bg-surface-container-low flex items-start gap-2.5">
<span class="material-symbols-outlined text-primary text-[18px] shrink-0 mt-0.5">sync_alt</span>
<div class="flex flex-col">
<span class="font-label-md text-label-md text-on-surface">Auto-Settlement Bank Nagari</span>
<span class="font-body-sm text-[12px] text-on-surface-variant">Penerimaan QRIS otomatis masuk H+0 ke rekening Kasda resmi Bapenda Padang.</span>
</div>
</div>
<!-- Item 3 -->
<div class="p-2.5 rounded-lg bg-surface-container-low flex items-start gap-2.5">
<span class="material-symbols-outlined text-tertiary text-[18px] shrink-0 mt-0.5">shield_person</span>
<div class="flex flex-col">
<span class="font-label-md text-label-md text-on-surface">Alokasi Darurat &amp; Tamu VVIP</span>
<span class="font-body-sm text-[12px] text-on-surface-variant">Pencadangan 5% kuota khusus delegasi kedutaan &amp; pejabat Pemprov Sumbar.</span>
</div>
</div>
</div>
<div class="pt-space-xs flex items-center justify-between text-on-surface-variant font-label-caps text-[11px]">
<span>Audit Enkripsi: SHA-256 Valid</span>
<span class="text-secondary font-semibold">Sertifikasi BSSN RI</span>
</div>
</div>
</div>
</div>
<!-- Detailed Turnstile Scanner Real-Time Operational Table -->
<div class="px-space-lg pb-space-xl">
<div class="p-space-md rounded-xl bg-surface-container-lowest shadow-sm flex flex-col gap-space-md">
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-space-sm">
<div>
<h3 class="font-title-md text-title-md text-on-surface font-bold">Monitoring Gerbang Turnstile &amp; Pos Scanner Real-Time</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">Status hardware gate turnstile barcode di lokasi festival yang terhubung dengan command center Diskominfo Padang.</p>
</div>
<div class="flex items-center gap-space-xs shrink-0">
<button class="px-3 py-1.5 rounded-lg bg-surface-container text-on-surface font-label-md text-label-md hover:bg-surface-container-high transition-colors flex items-center gap-1.5" type="button">
<span class="material-symbols-outlined text-[16px]">restart_alt</span>
<span>Ping Seluruh Gate</span>
</button>
<button class="px-3 py-1.5 rounded-lg bg-surface-container text-on-surface font-label-md text-label-md hover:bg-surface-container-high transition-colors flex items-center gap-1.5" type="button">
<span class="material-symbols-outlined text-[16px]">tune</span>
<span>Konfigurasi Gate</span>
</button>
</div>
</div>
<!-- Data Density Table -->
<div class="overflow-x-auto">
<table class="w-full text-left font-body-sm text-body-sm">
<thead>
<tr class="bg-surface-container-low text-on-surface-variant font-label-caps text-[11px] uppercase tracking-wider">
<th class="py-3 px-4 rounded-l-lg">ID &amp; Nama Gate</th>
<th class="py-3 px-4">Event Terkait</th>
<th class="py-3 px-4">Posisi &amp; Lokasi</th>
<th class="py-3 px-4">Total Check-In</th>
<th class="py-3 px-4">Kecepatan Scan</th>
<th class="py-3 px-4">Koneksi Fiber</th>
<th class="py-3 px-4 rounded-r-lg text-right">Status Turnstile</th>
</tr>
</thead>
<tbody class="text-on-surface">
<!-- Row 1 -->
<tr class="hover:bg-surface-container-low/60 transition-colors">
<td class="py-3.5 px-4 font-semibold">
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-primary text-[18px]">view_stream</span>
<span>GATE-01 (Turnstile A)</span>
</div>
</td>
<td class="py-3.5 px-4">Festival Siti Nurbaya 2025</td>
<td class="py-3.5 px-4 text-on-surface-variant">Jembatan Siti Nurbaya Sisi Selatan</td>
<td class="py-3.5 px-4 font-bold">428 Tiket</td>
<td class="py-3.5 px-4 text-on-surface-variant">1.1 detik / tiket</td>
<td class="py-3.5 px-4">
<span class="flex items-center gap-1.5 font-label-caps text-[11px] text-secondary font-bold">
<span class="h-2 w-2 rounded-full bg-secondary"></span>
                  98 Mbps (Optimal)
                </span>
</td>
<td class="py-3.5 px-4 text-right">
<span class="px-2.5 py-1 rounded-full bg-surface-container text-secondary font-label-caps text-[11px] font-bold uppercase">
                  Normal Aktif
                </span>
</td>
</tr>
<!-- Row 2 -->
<tr class="hover:bg-surface-container-low/60 transition-colors">
<td class="py-3.5 px-4 font-semibold">
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-primary text-[18px]">view_stream</span>
<span>GATE-02 (VIP Fast Track)</span>
</div>
</td>
<td class="py-3.5 px-4">Festival Siti Nurbaya 2025</td>
<td class="py-3.5 px-4 text-on-surface-variant">Dermaga Apung Muaro VIP</td>
<td class="py-3.5 px-4 font-bold">114 Tiket</td>
<td class="py-3.5 px-4 text-on-surface-variant">0.9 detik / tiket</td>
<td class="py-3.5 px-4">
<span class="flex items-center gap-1.5 font-label-caps text-[11px] text-secondary font-bold">
<span class="h-2 w-2 rounded-full bg-secondary"></span>
                  110 Mbps (Optimal)
                </span>
</td>
<td class="py-3.5 px-4 text-right">
<span class="px-2.5 py-1 rounded-full bg-surface-container text-secondary font-label-caps text-[11px] font-bold uppercase">
                  Normal Aktif
                </span>
</td>
</tr>
<!-- Row 3 -->
<tr class="hover:bg-surface-container-low/60 transition-colors">
<td class="py-3.5 px-4 font-semibold">
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-primary text-[18px]">view_stream</span>
<span>GATE-03 (Pelataran Dermaga)</span>
</div>
</td>
<td class="py-3.5 px-4">Festival Siti Nurbaya 2025</td>
<td class="py-3.5 px-4 text-on-surface-variant">Sentra Kuliner Klenteng See Hin Kiong</td>
<td class="py-3.5 px-4 font-bold">382 Tiket</td>
<td class="py-3.5 px-4 text-on-surface-variant">1.3 detik / tiket</td>
<td class="py-3.5 px-4">
<span class="flex items-center gap-1.5 font-label-caps text-[11px] text-secondary font-bold">
<span class="h-2 w-2 rounded-full bg-secondary"></span>
                  84 Mbps (Optimal)
                </span>
</td>
<td class="py-3.5 px-4 text-right">
<span class="px-2.5 py-1 rounded-full bg-surface-container text-secondary font-label-caps text-[11px] font-bold uppercase">
                  Normal Aktif
                </span>
</td>
</tr>
<!-- Row 4 -->
<tr class="hover:bg-surface-container-low/60 transition-colors">
<td class="py-3.5 px-4 font-semibold">
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-primary text-[18px]">view_stream</span>
<span>GATE-GOR-01 (Tribun Barat)</span>
</div>
</td>
<td class="py-3.5 px-4">Padang Int'l Dragon Boat 2025</td>
<td class="py-3.5 px-4 text-on-surface-variant">Kanal GOR H. Agus Salim Sisi Barat</td>
<td class="py-3.5 px-4 font-bold">520 Tiket</td>
<td class="py-3.5 px-4 text-on-surface-variant">1.2 detik / tiket</td>
<td class="py-3.5 px-4">
<span class="flex items-center gap-1.5 font-label-caps text-[11px] text-secondary font-bold">
<span class="h-2 w-2 rounded-full bg-secondary"></span>
                  92 Mbps (Optimal)
                </span>
</td>
<td class="py-3.5 px-4 text-right">
<span class="px-2.5 py-1 rounded-full bg-surface-container text-secondary font-label-caps text-[11px] font-bold uppercase">
                  Standby Sesi 2
                </span>
</td>
</tr>
</tbody>
</table>
</div>
<div class="pt-space-xs flex flex-col sm:flex-row sm:items-center justify-between gap-space-sm text-on-surface-variant font-label-caps text-[11px]">
<span>Menampilkan 4 dari 14 gerbang turnstile aktif se-Kota Padang</span>
<div class="flex items-center gap-space-xs">
<button class="px-2.5 py-1 rounded bg-surface-container hover:bg-surface-container-high transition-colors" type="button">Sebelumnya</button>
<span class="font-bold text-on-surface px-1">1 / 4</span>
<button class="px-2.5 py-1 rounded bg-surface-container hover:bg-surface-container-high transition-colors" type="button">Selanjutnya</button>
</div>
</div>
</div>
</div>
</div></main></div></body></html>

    <div class="mt-6">
        {{ $events->links() }}
    </div>
@endsection
