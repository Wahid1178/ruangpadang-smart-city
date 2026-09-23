@extends('layouts.dashboard')

@section('title', 'Monitoring SLA Pengaduan Warga')

@section('content')
    <div class="mb-6">
        <h1 class="font-jakarta font-bold text-[24px]">Monitoring SLA Pengaduan Warga</h1>
        <p class="text-[#64748B] text-sm mt-1">{{ $overdueCount }} pengaduan melewati batas SLA.</p>
    </div>

    <!DOCTYPE html>

<html lang="id"><head><meta charset="utf-8"/><meta content="width=device-width, initial-scale=1.0" name="viewport"/><meta content="web_dashboard" name="shell-type"/><link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet"/><link href="https://fonts.googleapis.com" rel="preconnect"/><link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/><link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&amp;family=Plus+Jakarta+Sans:wght@600;700;800&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/><style>@layer base{html,body{margin:0;padding:0;}body{overscroll-behavior:none;}main>:first-child{margin-top:0!important;}main>:last-child{margin-bottom:0!important;}}::-webkit-scrollbar{display:none;}</style><script src="https://cdn.tailwindcss.com"></script><script id="tailwind-config">tailwind.config={darkMode:"class",theme:{extend:{colors:{"tertiary-fixed":"#e1e2e6","surface-tint":"#a93539","secondary":"#795900","on-primary-container":"#ff9d9b","surface-bright":"#f9f9f6","primary-fixed":"#ffdad8","error-container":"#ffdad6","surface":"#f9f9f6","on-secondary":"#ffffff","primary":"#6b0212","outline":"#8b7170","on-tertiary-fixed":"#191c1f","on-tertiary-container":"#b6b8bc","on-surface-variant":"#574140","surface-variant":"#e2e3e0","surface-container":"#eeeeeb","background":"#f9f9f6","on-primary-fixed":"#410007","surface-container-highest":"#e2e3e0","surface-dim":"#dadad7","on-secondary-fixed":"#261a00","inverse-primary":"#ffb3b1","tertiary-container":"#46494c","surface-container-low":"#f4f4f1","on-surface":"#1a1c1b","secondary-fixed-dim":"#f6be39","primary-fixed-dim":"#ffb3b1","on-secondary-container":"#715300","error":"#ba1a1a","inverse-on-surface":"#f1f1ee","on-tertiary-fixed-variant":"#44474a","on-error-container":"#93000a","on-secondary-fixed-variant":"#5c4300","surface-container-high":"#e8e8e5","on-background":"#1a1c1b","on-primary-fixed-variant":"#881c24","on-primary":"#ffffff","secondary-fixed":"#ffdfa0","secondary-container":"#ffc641","outline-variant":"#debfbe","inverse-surface":"#2f312f","tertiary":"#303336","primary-container":"#8b1e26","surface-container-lowest":"#ffffff","tertiary-fixed-dim":"#c5c6ca","on-tertiary":"#ffffff","on-error":"#ffffff"},borderRadius:{DEFAULT:"0.25rem",lg:"0.5rem",xl:"0.75rem",full:"9999px"},spacing:{"gutter-mobile":"1rem","space-lg":"1.5rem","space-md":"1rem","space-xl":"2.5rem",margin:"2rem","margin-mobile":"1rem",gutter:"1.5rem","space-xs":"0.25rem","space-sm":"0.5rem"},fontFamily:{"display-hero-mobile":["Plus Jakarta Sans"],"label-lg":["Plus Jakarta Sans"],"headline-sm":["Plus Jakarta Sans"],"headline-md":["Plus Jakarta Sans"],"headline-lg-mobile":["Plus Jakarta Sans"],"display-hero":["Plus Jakarta Sans"],"body-lg":["Inter"],"headline-xl-mobile":["Plus Jakarta Sans"],"body-sm":["Inter"],"title-md":["Plus Jakarta Sans"],"headline-xl":["Plus Jakarta Sans"],"body-md":["Inter"],"label-caps":["Plus Jakarta Sans"],"label-md":["Plus Jakarta Sans"],"headline-lg":["Plus Jakarta Sans"]},fontSize:{"display-hero-mobile":["36px",{lineHeight:"44px",fontWeight:"800"}],"label-lg":["14px",{lineHeight:"20px",fontWeight:"600"}],"headline-sm":["20px",{lineHeight:"28px",fontWeight:"600"}],"headline-md":["24px",{lineHeight:"32px",fontWeight:"600"}],"headline-lg-mobile":["24px",{lineHeight:"32px",fontWeight:"700"}],"display-hero":["56px",{lineHeight:"64px",fontWeight:"800"}],"body-lg":["18px",{lineHeight:"28px",fontWeight:"400"}],"headline-xl-mobile":["30px",{lineHeight:"38px",fontWeight:"700"}],"body-sm":["13px",{lineHeight:"20px",fontWeight:"400"}],"title-md":["16px",{lineHeight:"24px",fontWeight:"600"}],"headline-xl":["40px",{lineHeight:"48px",fontWeight:"700"}],"body-md":["15px",{lineHeight:"24px",fontWeight:"400"}],"label-caps":["11px",{lineHeight:"16px",fontWeight:"700"}],"label-md":["12px",{lineHeight:"16px",fontWeight:"600"}],"headline-lg":["32px",{lineHeight:"40px",fontWeight:"700"}]}}}};</script></head><body class="bg-surface font-body-md text-on-surface antialiased"><aside class="fixed left-0 top-0 h-full w-72 bg-surface-container-low z-50 flex flex-col justify-between py-space-md px-space-md shadow-[0_1px_8px_rgba(0,0,0,0.04)]"><div class="flex flex-col gap-space-md"><div class="flex items-center gap-space-sm px-space-xs pb-space-sm"><img alt="Modern minimalist geometric logo for RuangPadang with stylized Minangkabau Gonjong curved roofs and clean typography. Brand logo. - Primary color: #8b1e26
- Font: plusJakartaSans
- Mode: light
- Roundness: rounded-md
" class="h-8 w-auto object-contain" src="https://lh3.googleusercontent.com/aida/AEtjO1UalgpmU81USAAlE-HwkGjhdmBKkHxKkeIYJ6TzYcQVCvcmRFloUteRddHR0jwowUfuaOiP0LMdlFhgGnT87SAswzDF6RFS5SVrCkj7od3LGDAnu0etusGMzwvoLrHa-UWBpJcnC0xvEHDMWhAHoV_xtq5pJ684aA0cIQ1spacZ06WeIRtE_FZ5SP1bcarK84mP9jD6F3Y2UUXLTpSVZMMugsSvvgTK0bQVpXBPX7N--XkorlmzB-ItT1Kk"/><div class="flex flex-col"><span class="font-title-md text-title-md text-primary leading-tight tracking-tight">RuangPadang</span><span class="font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider">Admin Diskominfo</span></div></div><nav class="flex flex-col gap-space-xs" data-active-classes="bg-primary-container text-on-primary font-title-md rounded-lg shadow-[0_1px_8px_rgba(0,0,0,0.04)]"><a class="flex items-center justify-between px-space-sm py-space-sm rounded-lg text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-colors" data-path="overview" href="#"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-[20px]">grid_view</span><span class="font-body-md text-body-md">Ringkasan Kota</span></div></a><a class="flex items-center justify-between px-space-sm py-space-sm rounded-lg text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-colors" data-path="citizen-reports" href="#"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-[20px]">mark_chat_unread</span><span class="font-body-md text-body-md">Pengaduan SP4N</span></div><span class="px-space-xs py-0.5 rounded-full bg-error text-on-error font-label-caps text-label-caps">5 Baru</span></a><a class="flex items-center justify-between px-space-sm py-space-sm rounded-lg text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-colors" data-path="destinations-curation" href="#"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-[20px]">landscape</span><span class="font-body-md text-body-md">Kurasi Destinasi</span></div></a><a class="flex items-center justify-between px-space-sm py-space-sm rounded-lg text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-colors" data-path="event-ticketing" href="#"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-[20px]">confirmation_number</span><span class="font-body-md text-body-md">Event &amp; E-Tiket</span></div></a><a class="flex items-center justify-between px-space-sm py-space-sm rounded-lg text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-colors" data-path="umkm-culinary" href="#"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-[20px]">storefront</span><span class="font-body-md text-body-md">UMKM &amp; Kuliner</span></div><span class="px-space-xs py-0.5 rounded-full bg-secondary-container text-on-secondary-container font-label-caps text-label-caps">3 Pending</span></a><a class="flex items-center justify-between px-space-sm py-space-sm rounded-lg text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-colors" data-path="opd-directory" href="#"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-[20px]">corporate_fare</span><span class="font-body-md text-body-md">Direktori OPD</span></div></a><a class="flex items-center justify-between px-space-sm py-space-sm rounded-lg text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-colors" data-path="system-settings" href="#"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-[20px]">tune</span><span class="font-body-md text-body-md">Pengaturan &amp; Audit</span></div></a></nav></div><div class="p-space-sm rounded-xl bg-surface-container flex flex-col gap-space-xs"><div class="flex items-center justify-between"><span class="font-label-caps text-label-caps uppercase text-on-surface-variant tracking-wider">Sistem Terpadu</span><span class="flex h-2 w-2 rounded-full bg-secondary"></span></div><div class="flex items-center gap-space-xs text-on-surface"><span class="material-symbols-outlined text-[18px] text-primary">hub</span><span class="font-label-lg text-label-lg font-bold">Smart City 112</span></div><p class="font-body-sm text-body-sm text-on-surface-variant leading-snug">Status Uptime: <strong class="font-label-md text-label-md text-on-surface">99.98% Normal</strong>. Koneksi fiber optik Padang Command Center stabil.</p></div></aside><div class="pl-72"><header class="fixed top-0 left-72 right-0 h-16 bg-surface/80 backdrop-blur-xl shadow-[0_1px_8px_rgba(0,0,0,0.04)] z-40 flex items-center justify-between px-space-lg"><div class="flex items-center gap-space-md flex-1 max-w-xl"><div class="flex items-center gap-space-xs bg-surface-container-low px-space-sm py-1.5 rounded-lg w-full"><span class="material-symbols-outlined text-on-surface-variant text-[20px]">search</span><input class="bg-transparent font-body-sm text-body-sm text-on-surface placeholder:text-on-surface-variant focus:outline-none w-full" placeholder="Cari tiket aduan, data destinasi, NIK pemohon, atau vendor..." type="text"/></div><div class="hidden xl:flex items-center gap-space-xs px-space-sm py-1 rounded-full bg-surface-container text-on-surface"><span class="h-2 w-2 rounded-full bg-secondary-container animate-pulse"></span><span class="font-label-caps text-label-caps whitespace-nowrap">GIS Aktif</span></div></div><div class="flex items-center gap-space-md"><button class="hidden sm:flex items-center gap-space-xs bg-primary hover:bg-primary-container text-on-primary px-space-md py-2 rounded-lg transition-colors font-label-lg text-label-lg shadow-[0_1px_8px_rgba(0,0,0,0.04)]" type="button"><span class="material-symbols-outlined text-[18px]">add</span><span>Buat Agenda</span></button><div class="relative flex items-center justify-center p-2 rounded-lg hover:bg-surface-container transition-colors text-on-surface-variant hover:text-on-surface cursor-pointer"><span class="material-symbols-outlined text-[22px]">notifications</span><span class="absolute top-1.5 right-1.5 h-2 w-2 rounded-full bg-error"></span></div><div class="flex items-center gap-space-sm pl-space-xs"><div class="w-8 h-8 rounded-full bg-primary flex items-center justify-center shadow-[0_1px_8px_rgba(0,0,0,0.04)]"><span class="material-symbols-outlined text-on-primary text-[18px]">person</span></div><div class="hidden md:flex flex-col text-left"><span class="font-title-md text-title-md leading-tight text-on-surface">Admin Utama</span><span class="font-label-md text-label-md text-on-surface-variant">Super Admin Pemkot</span></div></div></div></header><main class="w-full pt-16 bg-surface"><div class="flex flex-col w-full">
<div class="p-space-lg max-w-[1400px] mx-auto w-full flex flex-col gap-space-lg">
<!-- Breadcrumb & Ambient Top Layer -->
<div class="flex flex-col gap-space-xs">
<nav class="flex items-center gap-space-xs text-on-surface-variant font-label-md">
<span class="hover:text-primary transition-colors cursor-pointer">Super Admin</span>
<span class="material-symbols-outlined text-[16px] text-outline">chevron_right</span>
<span class="hover:text-primary transition-colors cursor-pointer">Pusat Kendali Smart City</span>
<span class="material-symbols-outlined text-[16px] text-outline">chevron_right</span>
<span class="text-primary font-bold">Manajemen Pengaduan Publik</span>
</nav>
<!-- Main Operational Header -->
<div class="flex flex-col lg:flex-row lg:items-center justify-between gap-space-md pt-space-xs">
<div class="flex flex-col">
<div class="flex items-center gap-space-sm">
<span class="h-2.5 w-2.5 rounded-full bg-error animate-ping"></span>
<span class="font-label-caps text-primary tracking-widest uppercase">SP4N-LAPOR &amp; RuangPadang Command Center</span>
</div>
<h1 class="font-headline-lg text-on-surface tracking-tight mt-0.5">Pusat Kendali Pengaduan Warga &amp; Monitoring SLA OPD Kota Padang</h1>
<p class="font-body-md text-on-surface-variant mt-1">Koordinasi respon cepat, mitigasi pelanggaran SLA dinas teknis, dan verifikasi lapangan terintegrasi 11 kecamatan.</p>
</div>
<div class="flex items-center gap-space-sm shrink-0">
<button class="flex items-center gap-space-xs bg-surface-container-high hover:bg-surface-container text-on-surface px-space-md py-2.5 rounded-lg font-label-lg transition-all shadow-sm" type="button">
<span class="material-symbols-outlined text-[18px]">sim_card_download</span>
<span>Unduh Laporan Bulanan</span>
</button>
<button class="flex items-center gap-space-xs bg-primary hover:bg-primary-container text-on-primary px-space-md py-2.5 rounded-lg font-label-lg transition-all shadow-md" type="button">
<span class="material-symbols-outlined text-[18px]">notification_important</span>
<span>Kirim Peringatan SLA Terlambat</span>
</button>
</div>
</div>
</div>
<!-- Executive Metrics Grid: High Contrast Asymmetric Visuals -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-space-md">
<!-- Total Tickets -->
<div class="bg-surface-container-lowest p-space-md rounded-xl shadow-sm flex flex-col justify-between relative overflow-hidden group">
<div class="absolute right-0 top-0 w-24 h-24 bg-primary/5 rounded-bl-full pointer-events-none transition-transform group-hover:scale-110"></div>
<div class="flex items-center justify-between">
<span class="font-label-caps text-on-surface-variant uppercase tracking-wider">Aduan Bulan Ini</span>
<span class="p-2 rounded-lg bg-surface-container text-primary">
<span class="material-symbols-outlined text-[20px]">inbox</span>
</span>
</div>
<div class="mt-space-md">
<span class="font-headline-xl text-on-surface font-bold tracking-tight">348</span>
<div class="flex items-center gap-1.5 mt-1 text-secondary">
<span class="material-symbols-outlined text-[16px]">trending_up</span>
<span class="font-label-md">+14% dari bulan lalu</span>
</div>
</div>
</div>
<!-- SLA Met on Time -->
<div class="bg-surface-container-lowest p-space-md rounded-xl shadow-sm flex flex-col justify-between relative overflow-hidden group">
<div class="flex items-center justify-between">
<span class="font-label-caps text-on-surface-variant uppercase tracking-wider">Selesai Tepat Waktu</span>
<span class="p-2 rounded-lg bg-[#F0FDF4] text-[#15803D]">
<span class="material-symbols-outlined text-[20px]">verified</span>
</span>
</div>
<div class="mt-space-md">
<div class="flex items-baseline gap-2">
<span class="font-headline-xl text-on-surface font-bold tracking-tight">289</span>
<span class="font-label-lg text-[#15803D] font-bold">83.0%</span>
</div>
<!-- Micro Bar Indicator -->
<div class="w-full bg-surface-container-high h-1.5 rounded-full mt-2 overflow-hidden">
<div class="bg-[#15803D] h-full rounded-full" style="width: 83%"></div>
</div>
</div>
</div>
<!-- In Progress Tickets -->
<div class="bg-surface-container-lowest p-space-md rounded-xl shadow-sm flex flex-col justify-between relative overflow-hidden group">
<div class="flex items-center justify-between">
<span class="font-label-caps text-on-surface-variant uppercase tracking-wider">Proses OPD Teknis</span>
<span class="p-2 rounded-lg bg-[#EEF2FF] text-[#4338CA]">
<span class="material-symbols-outlined text-[20px]">engineering</span>
</span>
</div>
<div class="mt-space-md">
<span class="font-headline-xl text-on-surface font-bold tracking-tight">47</span>
<p class="font-label-md text-on-surface-variant mt-1">Dalam mitigasi lapangan</p>
</div>
</div>
<!-- SLA Breached / Red Zone -->
<div class="bg-surface-container-lowest p-space-md rounded-xl shadow-sm flex flex-col justify-between relative overflow-hidden group">
<div class="flex items-center justify-between">
<span class="font-label-caps text-error uppercase tracking-wider">Overdue SLA / Merah</span>
<span class="p-2 rounded-lg bg-error-container text-error">
<span class="material-symbols-outlined text-[20px]">warning</span>
</span>
</div>
<div class="mt-space-md">
<div class="flex items-baseline gap-2">
<span class="font-headline-xl text-error font-bold tracking-tight">12</span>
<span class="font-label-caps px-1.5 py-0.5 rounded bg-error text-on-error uppercase">Kritis</span>
</div>
<p class="font-label-md text-on-surface-variant mt-1">Perlu eskalasi Kadis</p>
</div>
</div>
<!-- Citizen Satisfaction Score -->
<div class="bg-primary p-space-md rounded-xl shadow-md text-on-primary flex flex-col justify-between relative overflow-hidden">
<div class="absolute -right-6 -bottom-6 w-28 h-28 bg-white/10 rounded-full pointer-events-none"></div>
<div class="flex items-center justify-between">
<span class="font-label-caps text-primary-fixed uppercase tracking-wider">Indeks Kepuasan</span>
<span class="material-symbols-outlined text-secondary-container text-[20px]" style="font-variation-settings: 'FILL' 1;">star</span>
</div>
<div class="mt-space-md">
<div class="flex items-baseline gap-1">
<span class="font-headline-xl text-on-primary font-bold">4.7</span>
<span class="font-title-md text-primary-fixed">/ 5.0</span>
</div>
<p class="font-body-sm text-primary-fixed mt-1">Dari 412 tinjauan warga</p>
</div>
</div>
</div>
<!-- Main Workspace Split Grid: 8 Cols (Complaints List & Dispatch) + 4 Cols (OPD SLA Benchmarks & Spatial Radar) -->
<div class="grid grid-cols-1 xl:grid-cols-12 gap-space-lg items-start">
<!-- Left Column: Filter Panel & Incident Matrix (8 Cols) -->
<div class="xl:col-span-8 flex flex-col gap-space-md">
<!-- Interactive Search & Segment Filters -->
<div class="bg-surface-container-lowest p-space-md rounded-xl shadow-sm flex flex-col gap-space-sm">
<div class="flex flex-col lg:flex-row lg:items-center justify-between gap-space-sm">
<!-- Search bar -->
<div class="relative flex-1">
<span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline text-[20px]">search</span>
<input class="w-full bg-surface-container-low pl-10 pr-4 py-2.5 rounded-lg font-body-sm text-on-surface placeholder:text-on-surface-variant focus:outline-none focus:bg-surface-container transition-colors" placeholder="Cari nomor tiket (#RP-ADU-...), lokasi, atau kata kunci..." type="text"/>
</div>
<!-- Urgency & Status Dropdown Filters -->
<div class="flex items-center gap-space-xs shrink-0">
<div class="flex items-center gap-1.5 bg-surface-container-low px-space-sm py-2 rounded-lg text-on-surface font-label-md cursor-pointer hover:bg-surface-container transition-colors">
<span class="material-symbols-outlined text-[18px] text-primary">flag</span>
<span>Urgensi: Semua</span>
<span class="material-symbols-outlined text-[16px] text-outline">expand_more</span>
</div>
<div class="flex items-center gap-1.5 bg-surface-container-low px-space-sm py-2 rounded-lg text-on-surface font-label-md cursor-pointer hover:bg-surface-container transition-colors">
<span class="material-symbols-outlined text-[18px] text-primary">account_tree</span>
<span>OPD: Seluruh Instansi</span>
<span class="material-symbols-outlined text-[16px] text-outline">expand_more</span>
</div>
</div>
</div>
<!-- Quick Chips Bar -->
<div class="flex items-center gap-space-xs overflow-x-auto pb-1 pt-1">
<button class="px-3.5 py-1.5 rounded-full font-label-md bg-primary text-on-primary whitespace-nowrap shadow-sm" type="button">
              Semua Aduan <span class="ml-1.5 px-1.5 py-0.2 rounded-full bg-secondary-container text-on-secondary-container font-label-caps">348</span>
</button>
<button class="px-3.5 py-1.5 rounded-full font-label-md bg-surface-container-low text-on-surface-variant hover:text-on-surface whitespace-nowrap transition-colors" type="button">
              Menunggu Disposisi <span class="ml-1.5 px-1.5 py-0.2 rounded-full bg-surface-container-high font-label-caps">18</span>
</button>
<button class="px-3.5 py-1.5 rounded-full font-label-md bg-surface-container-low text-on-surface-variant hover:text-on-surface whitespace-nowrap transition-colors" type="button">
              Dikerjakan OPD <span class="ml-1.5 px-1.5 py-0.2 rounded-full bg-[#EEF2FF] text-[#4338CA] font-label-caps">47</span>
</button>
<button class="px-3.5 py-1.5 rounded-full font-label-md bg-surface-container-low text-on-surface-variant hover:text-on-surface whitespace-nowrap transition-colors" type="button">
              Selesai Terverifikasi <span class="ml-1.5 px-1.5 py-0.2 rounded-full bg-[#F0FDF4] text-[#15803D] font-label-caps">289</span>
</button>
<button class="px-3.5 py-1.5 rounded-full font-label-md bg-surface-container-low text-on-surface-variant hover:text-on-surface whitespace-nowrap transition-colors" type="button">
              Ditolak / Invalid <span class="ml-1.5 px-1.5 py-0.2 rounded-full bg-surface-container-high font-label-caps">6</span>
</button>
</div>
</div>
<!-- Ticket Card 1: Critical Overdue / Fast SLA Escalation -->
<div class="bg-surface-container-lowest rounded-xl p-space-md shadow-sm relative overflow-hidden transition-all hover:shadow-md">
<div class="absolute left-0 top-0 bottom-0 w-1.5 bg-error"></div>
<div class="flex flex-col gap-space-sm pl-2">
<!-- Card Header Metadata -->
<div class="flex flex-wrap items-center justify-between gap-space-xs">
<div class="flex items-center gap-space-xs">
<span class="font-title-md text-primary font-bold">#RP-ADU-2025-0849</span>
<span class="font-label-caps px-2 py-0.5 rounded-full bg-error-container text-on-error-container uppercase">Kritis • Sisa 4 Jam</span>
<span class="font-label-caps px-2 py-0.5 rounded-full bg-surface-container text-on-surface-variant">Fasilitas Pejalan Kaki</span>
</div>
<span class="font-body-sm text-on-surface-variant">Dilaporkan 18 jam yang lalu</span>
</div>
<!-- Title & Description -->
<div class="flex flex-col lg:flex-row gap-space-md justify-between items-start">
<div class="flex flex-col gap-1 max-w-xl">
<h3 class="font-title-md text-on-surface font-bold leading-snug">
                  Trotoar Rusak &amp; U-Ditch Terbuka di Kawasan Wisata Kota Tua Batang Arau
                </h3>
<p class="font-body-md text-on-surface-variant line-clamp-2">
                  Penutup saluran gorong-gorong pedestrian patah sedalam 1.5 meter, membahayakan wisatawan pejalan kaki malam hari depan cagar budaya De Javasche Bank.
                </p>
<div class="flex items-center gap-space-md mt-1 text-on-surface-variant font-label-md">
<div class="flex items-center gap-1">
<span class="material-symbols-outlined text-[16px] text-outline">person_check</span>
<span>Pelapor: <strong class="text-on-surface">Rahmad K.</strong> (Warga Terverifikasi PSI)</span>
</div>
<div class="flex items-center gap-1">
<span class="material-symbols-outlined text-[16px] text-outline">location_on</span>
<span>Kec. Padang Barat</span>
</div>
</div>
</div>
<!-- Evidence Thumbnail -->
<div class="relative w-full sm:w-28 sm:h-20 shrink-0 rounded-lg overflow-hidden bg-surface-container">
<img class="w-full h-full object-cover" data-alt="Close up photograph of broken concrete sidewalk with exposed drainage trench in Kota Tua heritage district Padang, warning cones placed near vintage colonial facade under warm daylight" src="https://lh3.googleusercontent.com/aida-public/AB6AXuC37OaRODUN3oFeZpwK1Yj8or0cRvThu3VTr6lNHmlez6GMqmbqxHzVPsX-Efee2Kt0i-_piFIyMAqmtJJMB59-ExquiE5eRyLKLJb6kIP_KIjcspKEQKyJZaeKmmJKJBQD5HifSjnUOLPLxQ1KVlwNMgpEwkASZslo-9kRLLVrueZeYP88sUb4ESepw_B9bcASrJkcnLpWYedxNOpnvzY6Pbl1lFRpiedIBU6o5RyYw_w6tDhFVTlBXA"/>
<div class="absolute bottom-1 right-1 px-1.5 py-0.5 rounded bg-black/60 text-white font-label-caps">2 Foto</div>
</div>
</div>
<!-- OPD Assignment & SLA Status Bar -->
<div class="bg-surface-container-low p-space-sm rounded-lg flex flex-col md:flex-row md:items-center justify-between gap-space-sm mt-1">
<div class="flex items-center gap-space-sm">
<div class="w-8 h-8 rounded-lg bg-surface-container-high flex items-center justify-center text-primary font-bold">
<span class="material-symbols-outlined text-[18px]">construction</span>
</div>
<div class="flex flex-col">
<span class="font-label-md text-on-surface font-bold">Dinas PUPR Kota Padang</span>
<span class="font-body-sm text-error font-medium">Dalam Pengerjaan Tim Reaksi Cepat PUPR (SLA 24 Jam)</span>
</div>
</div>
<!-- Action Buttons -->
<div class="flex items-center gap-space-xs shrink-0">
<button class="px-space-sm py-1.5 rounded-lg bg-surface-container-lowest hover:bg-surface-container text-on-surface font-label-md transition-colors shadow-sm" type="button">
                  Buka Detail Tiket
                </button>
<button class="px-space-sm py-1.5 rounded-lg bg-error hover:bg-on-error-container text-on-error font-label-md flex items-center gap-1 transition-colors shadow-sm" type="button">
<span class="material-symbols-outlined text-[16px]">priority_high</span>
<span>Eskalasi ke Kadis</span>
</button>
</div>
</div>
</div>
</div>
<!-- Ticket Card 2: Completed / Verified -->
<div class="bg-surface-container-lowest rounded-xl p-space-md shadow-sm relative overflow-hidden transition-all hover:shadow-md">
<div class="absolute left-0 top-0 bottom-0 w-1.5 bg-[#15803D]"></div>
<div class="flex flex-col gap-space-sm pl-2">
<div class="flex flex-wrap items-center justify-between gap-space-xs">
<div class="flex items-center gap-space-xs">
<span class="font-title-md text-primary font-bold">#RP-ADU-2025-0845</span>
<span class="font-label-caps px-2 py-0.5 rounded-full bg-[#F0FDF4] text-[#15803D] uppercase">Tuntas Diverifikasi</span>
<span class="font-label-caps px-2 py-0.5 rounded-full bg-surface-container text-on-surface-variant">Penerangan Jalan</span>
</div>
<span class="font-body-sm text-on-surface-variant">Selesai 2 jam lalu</span>
</div>
<div class="flex flex-col lg:flex-row gap-space-md justify-between items-start">
<div class="flex flex-col gap-1 max-w-xl">
<h3 class="font-title-md text-on-surface font-bold leading-snug">
                  Lampu Sorot Jembatan Siti Nurbaya Padam 3 Titik
                </h3>
<p class="font-body-md text-on-surface-variant line-clamp-2">
                  Kondisi remang-remang di bagian lengkung jembatan mengganggu estetika malam dan kenyamanan wisatawan pedagang kuliner jagung bakar.
                </p>
<div class="flex items-center gap-space-md mt-1 text-on-surface-variant font-label-md">
<div class="flex items-center gap-1">
<span class="material-symbols-outlined text-[16px] text-outline">person</span>
<span>Pelapor: <strong class="text-on-surface">Rina Novita</strong></span>
</div>
<div class="flex items-center gap-1">
<span class="material-symbols-outlined text-[16px] text-outline">verified_user</span>
<span>SLA: <strong class="text-[#15803D]">Tuntas dalam 18 Jam</strong> (Standar: 24 Jam)</span>
</div>
</div>
</div>
<!-- Evidence Thumbnail -->
<div class="relative w-full sm:w-28 sm:h-20 shrink-0 rounded-lg overflow-hidden bg-surface-container">
<img class="w-full h-full object-cover" data-alt="Illuminated colorful Siti Nurbaya Bridge in Padang at twilight with shining lamp posts reflecting on the calm Batang Arau river water with Minangkabau boats" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDGit0cJct4M39lbE047ta35w6kLbQ1Iua5rSboDCOqTZWbwhBBZiWDpPEBy7cwhSba8MuCI0lq9sOsN1E_C4IrledJOH2j2yyn0W5DIpotG_6PDlRYOCzhQHq2zyRHh8y04D_HAF8rDbGHAV7D1bA5iJmGFtvaBMLbDVWSwd7u0Ymzoih2AIhKaOmirpjx3IeLRDa-AUX_mW8EemAVZ0KvZkD0fUDjJxqvyGsPwJrHpfy_YmuzVDMs5Q"/>
<div class="absolute bottom-1 right-1 px-1.5 py-0.5 rounded bg-black/60 text-white font-label-caps">Tuntas</div>
</div>
</div>
<!-- OPD Assignment Footer -->
<div class="bg-surface-container-low p-space-sm rounded-lg flex flex-col md:flex-row md:items-center justify-between gap-space-sm mt-1">
<div class="flex items-center gap-space-sm">
<div class="w-8 h-8 rounded-lg bg-surface-container-high flex items-center justify-center text-primary font-bold">
<span class="material-symbols-outlined text-[18px]">traffic</span>
</div>
<div class="flex flex-col">
<span class="font-label-md text-on-surface font-bold">Dinas Perhubungan Kota Padang</span>
<span class="font-body-sm text-[#15803D]">Bohlam LED 150W diganti &amp; uji jaringan tegangan normal.</span>
</div>
</div>
<div class="flex items-center gap-space-xs shrink-0">
<button class="px-space-sm py-1.5 rounded-lg bg-surface-container-lowest hover:bg-surface-container text-on-surface font-label-md transition-colors shadow-sm" type="button">
                  Arsip BAP Lapangan
                </button>
</div>
</div>
</div>
</div>
<!-- Ticket Card 3: In Progress / DLH -->
<div class="bg-surface-container-lowest rounded-xl p-space-md shadow-sm relative overflow-hidden transition-all hover:shadow-md">
<div class="absolute left-0 top-0 bottom-0 w-1.5 bg-[#4338CA]"></div>
<div class="flex flex-col gap-space-sm pl-2">
<div class="flex flex-wrap items-center justify-between gap-space-xs">
<div class="flex items-center gap-space-xs">
<span class="font-title-md text-primary font-bold">#RP-ADU-2025-0842</span>
<span class="font-label-caps px-2 py-0.5 rounded-full bg-[#EEF2FF] text-[#4338CA] uppercase">Sedang Diproses • Sisa 12 Jam</span>
<span class="font-label-caps px-2 py-0.5 rounded-full bg-surface-container text-on-surface-variant">Kebersihan &amp; Sampah</span>
</div>
<span class="font-body-sm text-on-surface-variant">Dilaporkan 10 jam lalu</span>
</div>
<div class="flex flex-col lg:flex-row gap-space-md justify-between items-start">
<div class="flex flex-col gap-1 max-w-xl">
<h3 class="font-title-md text-on-surface font-bold leading-snug">
                  Tumpukan Sampah di Pesisir Pantai Muaro Lasak Taplau
                </h3>
<p class="font-body-md text-on-surface-variant line-clamp-2">
                  Sisa material ranting dan sampah plastik pasca air pasang muara menumpuk dekat area Monumen Merpati Perdamaian.
                </p>
<div class="flex items-center gap-space-md mt-1 text-on-surface-variant font-label-md">
<div class="flex items-center gap-1">
<span class="material-symbols-outlined text-[16px] text-outline">visibility_off</span>
<span>Pelapor: <strong class="text-on-surface">Anonim</strong></span>
</div>
<div class="flex items-center gap-1">
<span class="material-symbols-outlined text-[16px] text-outline">map</span>
<span>Pantai Purus / Muaro Lasak</span>
</div>
</div>
</div>
<!-- Evidence Thumbnail -->
<div class="relative w-full sm:w-28 sm:h-20 shrink-0 rounded-lg overflow-hidden bg-surface-container">
<img class="w-full h-full object-cover" data-alt="Coastline of Muaro Lasak Padang with sandy beach and distant Peace Pigeon monument with city environmental sanitation workers in uniforms handling waste cleanup" src="https://lh3.googleusercontent.com/aida-public/AB6AXuC1RCYGLb2c5oWICbT85gLYU6M8GRJjtFZpkXHAMsZafDC9Y87qzxkLJkNln_0bsxCJqSQLzWE0Ksps1-YqK6jv5Jw50p1j3X4Y4EbPBppO8S7w8UGJp82MNVB4NwEvah9txA26NES1e65ramRgk1SjyiXoeoemL9E404z4h_veeQIqDNyWFxzzH1mJBiwN9Bd4eeQnfIEt4I7ndEPygKfjBfokfoMWLXX7NashjUyArpRkufAmF5dSqg"/>
<div class="absolute bottom-1 right-1 px-1.5 py-0.5 rounded bg-black/60 text-white font-label-caps">1 Foto</div>
</div>
</div>
<div class="bg-surface-container-low p-space-sm rounded-lg flex flex-col md:flex-row md:items-center justify-between gap-space-sm mt-1">
<div class="flex items-center gap-space-sm">
<div class="w-8 h-8 rounded-lg bg-surface-container-high flex items-center justify-center text-primary font-bold">
<span class="material-symbols-outlined text-[18px]">delete_sweep</span>
</div>
<div class="flex flex-col">
<span class="font-label-md text-on-surface font-bold">Dinas Lingkungan Hidup (DLH)</span>
<span class="font-body-sm text-[#4338CA]">Armada dump truck &amp; 8 personil pesisir dalam perjalanan ke lokasi.</span>
</div>
</div>
<div class="flex items-center gap-space-xs shrink-0">
<button class="px-space-sm py-1.5 rounded-lg bg-surface-container-lowest hover:bg-surface-container text-on-surface font-label-md transition-colors shadow-sm" type="button">
                  Lacak Posisi Truk GPS
                </button>
</div>
</div>
</div>
</div>
<!-- Ticket Card 4: Resolved / Satpol PP Pariwisata -->
<div class="bg-surface-container-lowest rounded-xl p-space-md shadow-sm relative overflow-hidden transition-all hover:shadow-md">
<div class="absolute left-0 top-0 bottom-0 w-1.5 bg-[#15803D]"></div>
<div class="flex flex-col gap-space-sm pl-2">
<div class="flex flex-wrap items-center justify-between gap-space-xs">
<div class="flex items-center gap-space-xs">
<span class="font-title-md text-primary font-bold">#RP-ADU-2025-0839</span>
<span class="font-label-caps px-2 py-0.5 rounded-full bg-[#F0FDF4] text-[#15803D] uppercase">Tindakan Selesai</span>
<span class="font-label-caps px-2 py-0.5 rounded-full bg-surface-container text-on-surface-variant">Ketertiban Pariwisata</span>
</div>
<span class="font-body-sm text-on-surface-variant">Kemarin, 16:30 WIB</span>
</div>
<div class="flex flex-col lg:flex-row gap-space-md justify-between items-start">
<div class="flex flex-col gap-1 max-w-xl">
<h3 class="font-title-md text-on-surface font-bold leading-snug">
                  Pungli Parkir Ilegal di Kaki Gunung Padang
                </h3>
<p class="font-body-md text-on-surface-variant line-clamp-2">
                  Penarikan tarif parkir tidak resmi sebesar Rp 15.000 tanpa karcis Perda di gerbang pendakian makam Siti Nurbaya.
                </p>
<div class="flex items-center gap-space-md mt-1 text-on-surface-variant font-label-md">
<div class="flex items-center gap-1">
<span class="material-symbols-outlined text-[16px] text-outline">badge</span>
<span>Pelapor: <strong class="text-on-surface">Wisatawan Asal Jakarta</strong></span>
</div>
<div class="flex items-center gap-1">
<span class="material-symbols-outlined text-[16px] text-outline">policy</span>
<span>Respon Kilat: <strong class="text-primary">35 Menit</strong></span>
</div>
</div>
</div>
<!-- Spatial indicator badge -->
<div class="w-full sm:w-28 sm:h-20 shrink-0 rounded-lg bg-surface-container-high flex flex-col items-center justify-center p-2 text-center">
<span class="material-symbols-outlined text-[24px] text-primary">security</span>
<span class="font-label-caps text-on-surface font-bold mt-1">Satpol PP Respon</span>
</div>
</div>
<div class="bg-surface-container-low p-space-sm rounded-lg flex flex-col md:flex-row md:items-center justify-between gap-space-sm mt-1">
<div class="flex items-center gap-space-sm">
<div class="w-8 h-8 rounded-lg bg-surface-container-high flex items-center justify-center text-primary font-bold">
<span class="material-symbols-outlined text-[18px]">local_police</span>
</div>
<div class="flex flex-col">
<span class="font-label-md text-on-surface font-bold">Satpol PP Pariwisata Kota Padang</span>
<span class="font-body-sm text-[#15803D]">Pelaku diamankan untuk pembinaan, pos pengawasan resmi disiagakan.</span>
</div>
</div>
<div class="flex items-center gap-space-xs shrink-0">
<button class="px-space-sm py-1.5 rounded-lg bg-surface-container-lowest hover:bg-surface-container text-on-surface font-label-md transition-colors shadow-sm" type="button">
                  Lihat Berita Acara
                </button>
</div>
</div>
</div>
</div>
<!-- Pagination Controls -->
<div class="flex items-center justify-between p-space-sm bg-surface-container-lowest rounded-xl shadow-sm">
<span class="font-body-sm text-on-surface-variant">Menampilkan <strong class="text-on-surface">1 - 4</strong> dari <strong class="text-on-surface">348</strong> laporan warga</span>
<div class="flex items-center gap-1">
<button class="w-8 h-8 rounded-lg flex items-center justify-center bg-surface-container hover:bg-surface-container-high text-on-surface transition-colors" disabled="" type="button">
<span class="material-symbols-outlined text-[18px]">chevron_left</span>
</button>
<button class="w-8 h-8 rounded-lg flex items-center justify-center bg-primary text-on-primary font-label-md" type="button">1</button>
<button class="w-8 h-8 rounded-lg flex items-center justify-center hover:bg-surface-container text-on-surface font-label-md transition-colors" type="button">2</button>
<button class="w-8 h-8 rounded-lg flex items-center justify-center hover:bg-surface-container text-on-surface font-label-md transition-colors" type="button">3</button>
<span class="px-1 text-outline">...</span>
<button class="w-8 h-8 rounded-lg flex items-center justify-center hover:bg-surface-container text-on-surface font-label-md transition-colors" type="button">87</button>
<button class="w-8 h-8 rounded-lg flex items-center justify-center bg-surface-container hover:bg-surface-container-high text-on-surface transition-colors" type="button">
<span class="material-symbols-outlined text-[18px]">chevron_right</span>
</button>
</div>
</div>
</div>
<!-- Right Column: OPD SLA League & GIS Incident Heatmap (4 Cols) -->
<div class="xl:col-span-4 flex flex-col gap-space-md">
<!-- Panel 1: SLA Performance Leaderboard -->
<div class="bg-surface-container-lowest p-space-md rounded-xl shadow-sm flex flex-col gap-space-md">
<div class="flex items-center justify-between">
<div class="flex items-center gap-space-xs">
<span class="material-symbols-outlined text-primary text-[20px]">speed</span>
<h2 class="font-title-md text-on-surface font-bold">Kepatuhan SLA OPD</h2>
</div>
<span class="font-label-caps text-on-surface-variant bg-surface-container px-2 py-0.5 rounded-full">Bulan Ini</span>
</div>
<p class="font-body-sm text-on-surface-variant -mt-2">Evaluasi kecepatan penyelesaian tiket sesuai standar pelayanan minimum Pemkot Padang.</p>
<!-- Leaderboard List -->
<div class="flex flex-col gap-space-sm">
<!-- Rank 1: DLH -->
<div class="flex flex-col gap-1 p-space-sm rounded-lg bg-surface-container-low">
<div class="flex items-center justify-between font-label-md">
<div class="flex items-center gap-2">
<span class="w-5 h-5 rounded-full bg-[#15803D] text-white flex items-center justify-center text-[10px] font-bold">1</span>
<span class="text-on-surface font-bold">Dinas Lingkungan Hidup</span>
</div>
<span class="text-[#15803D] font-bold">94% Tepat Waktu</span>
</div>
<div class="w-full bg-surface-container-high h-2 rounded-full overflow-hidden">
<div class="bg-[#15803D] h-full rounded-full" style="width: 94%"></div>
</div>
<div class="flex items-center justify-between font-body-sm text-on-surface-variant text-[11px] mt-0.5">
<span>Total 124 Tiket</span>
<span>Avg: 11.2 Jam</span>
</div>
</div>
<!-- Rank 2: Dinas Pariwisata -->
<div class="flex flex-col gap-1 p-space-sm rounded-lg bg-surface-container-low">
<div class="flex items-center justify-between font-label-md">
<div class="flex items-center gap-2">
<span class="w-5 h-5 rounded-full bg-secondary text-white flex items-center justify-center text-[10px] font-bold">2</span>
<span class="text-on-surface font-bold">Dinas Pariwisata</span>
</div>
<span class="text-secondary font-bold">92% Tepat Waktu</span>
</div>
<div class="w-full bg-surface-container-high h-2 rounded-full overflow-hidden">
<div class="bg-secondary-container h-full rounded-full" style="width: 92%"></div>
</div>
<div class="flex items-center justify-between font-body-sm text-on-surface-variant text-[11px] mt-0.5">
<span>Total 68 Tiket</span>
<span>Avg: 14.5 Jam</span>
</div>
</div>
<!-- Rank 3: Dishub -->
<div class="flex flex-col gap-1 p-space-sm rounded-lg bg-surface-container-low">
<div class="flex items-center justify-between font-label-md">
<div class="flex items-center gap-2">
<span class="w-5 h-5 rounded-full bg-surface-container-high text-on-surface-variant flex items-center justify-center text-[10px] font-bold">3</span>
<span class="text-on-surface font-bold">Dinas Perhubungan</span>
</div>
<span class="text-on-surface font-bold">88% Tepat Waktu</span>
</div>
<div class="w-full bg-surface-container-high h-2 rounded-full overflow-hidden">
<div class="bg-primary-container h-full rounded-full" style="width: 88%"></div>
</div>
<div class="flex items-center justify-between font-body-sm text-on-surface-variant text-[11px] mt-0.5">
<span>Total 82 Tiket</span>
<span>Avg: 19.8 Jam</span>
</div>
</div>
<!-- Rank 4: PUPR (Alert State) -->
<div class="flex flex-col gap-1 p-space-sm rounded-lg bg-error-container/30">
<div class="flex items-center justify-between font-label-md">
<div class="flex items-center gap-2">
<span class="w-5 h-5 rounded-full bg-error text-white flex items-center justify-center text-[10px] font-bold">4</span>
<span class="text-on-surface font-bold">Dinas PUPR</span>
</div>
<span class="text-error font-bold">79% (Dibawah Target)</span>
</div>
<div class="w-full bg-surface-container-high h-2 rounded-full overflow-hidden">
<div class="bg-error h-full rounded-full" style="width: 79%"></div>
</div>
<div class="flex items-center justify-between font-body-sm text-on-surface-variant text-[11px] mt-0.5">
<span>Total 74 Tiket • 9 Overdue</span>
<span class="text-error font-semibold">Avg: 34.0 Jam</span>
</div>
</div>
</div>
<!-- Quick Action Notice -->
<div class="p-space-sm bg-surface-container rounded-lg flex items-start gap-space-xs">
<span class="material-symbols-outlined text-primary text-[18px] shrink-0 mt-0.5">auto_awesome</span>
<p class="font-body-sm text-on-surface leading-snug">
              Berdasarkan Instruksi Walikota No. 04/2024, instansi dengan SLA di bawah 80% akan menerima telaah audit otomatis setiap hari Senin.
            </p>
</div>
</div>
<!-- Panel 2: Geolocation & Tactical Command Map -->
<div class="bg-surface-container-lowest p-space-md rounded-xl shadow-sm flex flex-col gap-space-sm">
<div class="flex items-center justify-between">
<div class="flex items-center gap-space-xs">
<span class="material-symbols-outlined text-primary text-[20px]">explore</span>
<h2 class="font-title-md text-on-surface font-bold">Peta Sebaran Laporan Aktif</h2>
</div>
<span class="font-label-caps px-2 py-0.5 rounded bg-[#FEF2F2] text-error font-bold animate-pulse">4 Titik Merah</span>
</div>
<!-- Map Component with data-location -->
<div class="w-full h-52 bg-cover bg-center rounded-xl relative overflow-hidden flex flex-col justify-between p-3" data-location="Padang, West Sumatra, Indonesia" style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuBcIq7zKTcLyCKHfBLrj_m2zs3ijBKCCDH_9GXPEDFEsGv0NnKNp7SRUBF9yMo2FAJxm2UPjnXnvcwb-ybTQN72LBa_9lWl_m7QP7HqDXpkpfN--VH3JTdPAJ2PK0-prqF1KzXIQPyfjqsicjF5Z9TrRbGBjmQx7nCLC9M634pb90rg4Q9EcYokLnZRtV_0uVndf-hItEAcx-GioEBGdSq3e0r1jTVLIV_QO2AA80DFz1wxOxA-VWw-7g')">
<div class="flex justify-between items-start pointer-events-none">
<span class="font-label-caps px-2 py-1 rounded bg-inverse-surface/80 text-inverse-on-surface backdrop-blur-md">GIS Padang Live Layer</span>
<span class="material-symbols-outlined text-on-primary bg-primary/80 p-1.5 rounded-lg text-[18px]">layers</span>
</div>
<div class="flex items-center justify-between bg-surface-container-lowest/90 backdrop-blur-md p-2 rounded-lg shadow-md">
<div class="flex items-center gap-2">
<span class="w-2.5 h-2.5 rounded-full bg-error animate-ping"></span>
<span class="font-label-md text-on-surface">Konsentrasi: Padang Barat &amp; Taplau</span>
</div>
<button class="font-label-caps text-primary hover:underline font-bold" type="button">Layar Penuh</button>
</div>
</div>
<!-- Hotspot Distribution Mini Stats -->
<div class="grid grid-cols-2 gap-space-xs pt-1">
<div class="p-2 rounded-lg bg-surface-container-low flex flex-col">
<span class="font-label-caps text-on-surface-variant uppercase">Kec. Padang Barat</span>
<span class="font-title-md text-on-surface font-bold">114 Aduan</span>
</div>
<div class="p-2 rounded-lg bg-surface-container-low flex flex-col">
<span class="font-label-caps text-on-surface-variant uppercase">Kec. Koto Tangah</span>
<span class="font-title-md text-on-surface font-bold">78 Aduan</span>
</div>
</div>
</div>
<!-- Panel 3: Live Dispatch Protocol Shortcuts -->
<div class="bg-surface-container-lowest p-space-md rounded-xl shadow-sm flex flex-col gap-space-sm">
<h2 class="font-title-md text-on-surface font-bold flex items-center gap-space-xs">
<span class="material-symbols-outlined text-secondary text-[20px]">bolt</span>
            Aksi Cepat Disposisi
          </h2>
<div class="flex flex-col gap-1.5">
<button class="w-full flex items-center justify-between p-2.5 rounded-lg bg-surface-container-low hover:bg-surface-container text-left transition-colors" type="button">
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-primary text-[18px]">broadcast_on_home</span>
<span class="font-label-md text-on-surface">Broadcast Radio Satgas 112</span>
</div>
<span class="material-symbols-outlined text-[16px] text-outline">arrow_forward</span>
</button>
<button class="w-full flex items-center justify-between p-2.5 rounded-lg bg-surface-container-low hover:bg-surface-container text-left transition-colors" type="button">
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-primary text-[18px]">verified</span>
<span class="font-label-md text-on-surface">Validasi Otomatis via AI Foto Bukti</span>
</div>
<span class="material-symbols-outlined text-[16px] text-outline">arrow_forward</span>
</button>
<button class="w-full flex items-center justify-between p-2.5 rounded-lg bg-surface-container-low hover:bg-surface-container text-left transition-colors" type="button">
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-primary text-[18px]">history_edu</span>
<span class="font-label-md text-on-surface">Log Audit Disposisi Terakhir</span>
</div>
<span class="material-symbols-outlined text-[16px] text-outline">arrow_forward</span>
</button>
</div>
</div>
</div>
</div>
</div>
</div></main></div></body></html>

    <div class="mt-6">
        {{ $complaints->links() }}
    </div>
@endsection
