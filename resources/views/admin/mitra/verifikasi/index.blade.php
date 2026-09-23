@extends('layouts.dashboard')

@section('title', 'Verifikasi & Kurasi Mitra Usaha')

@section('content')
    <div class="mb-6">
        <h1 class="font-jakarta font-bold text-[24px]">Verifikasi & Kurasi Mitra Usaha</h1>
        <p class="text-[#64748B] text-sm mt-1">{{ $stats['baru'] }} pengajuan baru menunggu peninjauan.</p>
    </div>

    <!DOCTYPE html>

<html lang="id"><head><meta charset="utf-8"/><meta content="width=device-width, initial-scale=1.0" name="viewport"/><meta content="web_dashboard" name="shell-type"/><link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet"/><link href="https://fonts.googleapis.com" rel="preconnect"/><link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/><link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&amp;family=Plus+Jakarta+Sans:wght@600;700;800&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/><style>@layer base{html,body{margin:0;padding:0;}body{overscroll-behavior:none;}main>:first-child{margin-top:0!important;}main>:last-child{margin-bottom:0!important;}}::-webkit-scrollbar{display:none;}</style><script src="https://cdn.tailwindcss.com"></script><script id="tailwind-config">tailwind.config={darkMode:"class",theme:{extend:{colors:{"tertiary-fixed":"#e1e2e6","surface-tint":"#a93539","secondary":"#795900","on-primary-container":"#ff9d9b","surface-bright":"#f9f9f6","primary-fixed":"#ffdad8","error-container":"#ffdad6","surface":"#f9f9f6","on-secondary":"#ffffff","primary":"#6b0212","outline":"#8b7170","on-tertiary-fixed":"#191c1f","on-tertiary-container":"#b6b8bc","on-surface-variant":"#574140","surface-variant":"#e2e3e0","surface-container":"#eeeeeb","background":"#f9f9f6","on-primary-fixed":"#410007","surface-container-highest":"#e2e3e0","surface-dim":"#dadad7","on-secondary-fixed":"#261a00","inverse-primary":"#ffb3b1","tertiary-container":"#46494c","surface-container-low":"#f4f4f1","on-surface":"#1a1c1b","secondary-fixed-dim":"#f6be39","primary-fixed-dim":"#ffb3b1","on-secondary-container":"#715300","error":"#ba1a1a","inverse-on-surface":"#f1f1ee","on-tertiary-fixed-variant":"#44474a","on-error-container":"#93000a","on-secondary-fixed-variant":"#5c4300","surface-container-high":"#e8e8e5","on-background":"#1a1c1b","on-primary-fixed-variant":"#881c24","on-primary":"#ffffff","secondary-fixed":"#ffdfa0","secondary-container":"#ffc641","outline-variant":"#debfbe","inverse-surface":"#2f312f","tertiary":"#303336","primary-container":"#8b1e26","surface-container-lowest":"#ffffff","tertiary-fixed-dim":"#c5c6ca","on-tertiary":"#ffffff","on-error":"#ffffff"},borderRadius:{DEFAULT:"0.25rem",lg:"0.5rem",xl:"0.75rem",full:"9999px"},spacing:{"gutter-mobile":"1rem","space-lg":"1.5rem","space-md":"1rem","space-xl":"2.5rem",margin:"2rem","margin-mobile":"1rem",gutter:"1.5rem","space-xs":"0.25rem","space-sm":"0.5rem"},fontFamily:{"display-hero-mobile":["Plus Jakarta Sans"],"label-lg":["Plus Jakarta Sans"],"headline-sm":["Plus Jakarta Sans"],"headline-md":["Plus Jakarta Sans"],"headline-lg-mobile":["Plus Jakarta Sans"],"display-hero":["Plus Jakarta Sans"],"body-lg":["Inter"],"headline-xl-mobile":["Plus Jakarta Sans"],"body-sm":["Inter"],"title-md":["Plus Jakarta Sans"],"headline-xl":["Plus Jakarta Sans"],"body-md":["Inter"],"label-caps":["Plus Jakarta Sans"],"label-md":["Plus Jakarta Sans"],"headline-lg":["Plus Jakarta Sans"]},fontSize:{"display-hero-mobile":["36px",{lineHeight:"44px",fontWeight:"800"}],"label-lg":["14px",{lineHeight:"20px",fontWeight:"600"}],"headline-sm":["20px",{lineHeight:"28px",fontWeight:"600"}],"headline-md":["24px",{lineHeight:"32px",fontWeight:"600"}],"headline-lg-mobile":["24px",{lineHeight:"32px",fontWeight:"700"}],"display-hero":["56px",{lineHeight:"64px",fontWeight:"800"}],"body-lg":["18px",{lineHeight:"28px",fontWeight:"400"}],"headline-xl-mobile":["30px",{lineHeight:"38px",fontWeight:"700"}],"body-sm":["13px",{lineHeight:"20px",fontWeight:"400"}],"title-md":["16px",{lineHeight:"24px",fontWeight:"600"}],"headline-xl":["40px",{lineHeight:"48px",fontWeight:"700"}],"body-md":["15px",{lineHeight:"24px",fontWeight:"400"}],"label-caps":["11px",{lineHeight:"16px",fontWeight:"700"}],"label-md":["12px",{lineHeight:"16px",fontWeight:"600"}],"headline-lg":["32px",{lineHeight:"40px",fontWeight:"700"}]}}}};</script></head><body class="bg-surface font-body-md text-on-surface antialiased"><aside class="fixed left-0 top-0 h-full w-72 bg-surface-container-low z-50 flex flex-col justify-between py-space-md px-space-md shadow-[0_1px_8px_rgba(0,0,0,0.04)]"><div class="flex flex-col gap-space-md"><div class="flex items-center gap-space-sm px-space-xs pb-space-sm"><img alt="Modern minimalist geometric logo for RuangPadang with stylized Minangkabau Gonjong curved roofs and clean typography. Brand logo. - Primary color: #8b1e26
- Font: plusJakartaSans
- Mode: light
- Roundness: rounded-md
" class="h-8 w-auto object-contain" src="https://lh3.googleusercontent.com/aida/AEtjO1UalgpmU81USAAlE-HwkGjhdmBKkHxKkeIYJ6TzYcQVCvcmRFloUteRddHR0jwowUfuaOiP0LMdlFhgGnT87SAswzDF6RFS5SVrCkj7od3LGDAnu0etusGMzwvoLrHa-UWBpJcnC0xvEHDMWhAHoV_xtq5pJ684aA0cIQ1spacZ06WeIRtE_FZ5SP1bcarK84mP9jD6F3Y2UUXLTpSVZMMugsSvvgTK0bQVpXBPX7N--XkorlmzB-ItT1Kk"/><div class="flex flex-col"><span class="font-title-md text-title-md text-primary leading-tight tracking-tight">RuangPadang</span><span class="font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider">Admin Diskominfo</span></div></div><nav class="flex flex-col gap-space-xs" data-active-classes="bg-primary-container text-on-primary font-title-md rounded-lg shadow-[0_1px_8px_rgba(0,0,0,0.04)]"><a class="flex items-center justify-between px-space-sm py-space-sm rounded-lg text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-colors" data-path="overview" href="#"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-[20px]">grid_view</span><span class="font-body-md text-body-md">Ringkasan Kota</span></div></a><a class="flex items-center justify-between px-space-sm py-space-sm rounded-lg text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-colors" data-path="citizen-reports" href="#"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-[20px]">mark_chat_unread</span><span class="font-body-md text-body-md">Pengaduan SP4N</span></div><span class="px-space-xs py-0.5 rounded-full bg-error text-on-error font-label-caps text-label-caps">5 Baru</span></a><a class="flex items-center justify-between px-space-sm py-space-sm rounded-lg text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-colors" data-path="destinations-curation" href="#"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-[20px]">landscape</span><span class="font-body-md text-body-md">Kurasi Destinasi</span></div></a><a class="flex items-center justify-between px-space-sm py-space-sm rounded-lg text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-colors" data-path="event-ticketing" href="#"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-[20px]">confirmation_number</span><span class="font-body-md text-body-md">Event &amp; E-Tiket</span></div></a><a class="flex items-center justify-between px-space-sm py-space-sm rounded-lg text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-colors" data-path="umkm-culinary" href="#"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-[20px]">storefront</span><span class="font-body-md text-body-md">UMKM &amp; Kuliner</span></div><span class="px-space-xs py-0.5 rounded-full bg-secondary-container text-on-secondary-container font-label-caps text-label-caps">3 Pending</span></a><a class="flex items-center justify-between px-space-sm py-space-sm rounded-lg text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-colors" data-path="opd-directory" href="#"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-[20px]">corporate_fare</span><span class="font-body-md text-body-md">Direktori OPD</span></div></a><a class="flex items-center justify-between px-space-sm py-space-sm rounded-lg text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-colors" data-path="system-settings" href="#"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-[20px]">tune</span><span class="font-body-md text-body-md">Pengaturan &amp; Audit</span></div></a></nav></div><div class="p-space-sm rounded-xl bg-surface-container flex flex-col gap-space-xs"><div class="flex items-center justify-between"><span class="font-label-caps text-label-caps uppercase text-on-surface-variant tracking-wider">Sistem Terpadu</span><span class="flex h-2 w-2 rounded-full bg-secondary"></span></div><div class="flex items-center gap-space-xs text-on-surface"><span class="material-symbols-outlined text-[18px] text-primary">hub</span><span class="font-label-lg text-label-lg font-bold">Smart City 112</span></div><p class="font-body-sm text-body-sm text-on-surface-variant leading-snug">Status Uptime: <strong class="font-label-md text-label-md text-on-surface">99.98% Normal</strong>. Koneksi fiber optik Padang Command Center stabil.</p></div></aside><div class="pl-72"><header class="fixed top-0 left-72 right-0 h-16 bg-surface/80 backdrop-blur-xl shadow-[0_1px_8px_rgba(0,0,0,0.04)] z-40 flex items-center justify-between px-space-lg"><div class="flex items-center gap-space-md flex-1 max-w-xl"><div class="flex items-center gap-space-xs bg-surface-container-low px-space-sm py-1.5 rounded-lg w-full"><span class="material-symbols-outlined text-on-surface-variant text-[20px]">search</span><input class="bg-transparent font-body-sm text-body-sm text-on-surface placeholder:text-on-surface-variant focus:outline-none w-full" placeholder="Cari tiket aduan, data destinasi, NIK pemohon, atau vendor..." type="text"/></div><div class="hidden xl:flex items-center gap-space-xs px-space-sm py-1 rounded-full bg-surface-container text-on-surface"><span class="h-2 w-2 rounded-full bg-secondary-container animate-pulse"></span><span class="font-label-caps text-label-caps whitespace-nowrap">GIS Aktif</span></div></div><div class="flex items-center gap-space-md"><button class="hidden sm:flex items-center gap-space-xs bg-primary hover:bg-primary-container text-on-primary px-space-md py-2 rounded-lg transition-colors font-label-lg text-label-lg shadow-[0_1px_8px_rgba(0,0,0,0.04)]" type="button"><span class="material-symbols-outlined text-[18px]">add</span><span>Buat Agenda</span></button><div class="relative flex items-center justify-center p-2 rounded-lg hover:bg-surface-container transition-colors text-on-surface-variant hover:text-on-surface cursor-pointer"><span class="material-symbols-outlined text-[22px]">notifications</span><span class="absolute top-1.5 right-1.5 h-2 w-2 rounded-full bg-error"></span></div><div class="flex items-center gap-space-sm pl-space-xs"><div class="w-8 h-8 rounded-full bg-primary flex items-center justify-center shadow-[0_1px_8px_rgba(0,0,0,0.04)]"><span class="material-symbols-outlined text-on-primary text-[18px]">person</span></div><div class="hidden md:flex flex-col text-left"><span class="font-title-md text-title-md leading-tight text-on-surface">Admin Utama</span><span class="font-label-md text-label-md text-on-surface-variant">Super Admin Pemkot</span></div></div></div></header><main class="w-full pt-16 bg-surface"><div class="flex flex-col w-full">
<!-- Top Breadcrumb & Live System Beacon -->
<section class="px-space-lg pt-space-md pb-space-xs flex flex-wrap items-center justify-between gap-space-sm">
<nav class="flex items-center gap-space-xs font-label-md text-label-md text-on-surface-variant">
<span class="hover:text-primary cursor-pointer transition-colors">Super Admin</span>
<span class="material-symbols-outlined text-[16px] text-outline">chevron_right</span>
<span class="hover:text-primary cursor-pointer transition-colors">Manajemen Mitra</span>
<span class="material-symbols-outlined text-[16px] text-outline">chevron_right</span>
<span class="font-title-md text-title-md text-primary font-bold">Verifikasi Pendaftaran Vendor</span>
</nav>
<div class="flex items-center gap-space-sm bg-surface-container-lowest px-space-md py-1.5 rounded-full shadow-sm">
<span class="relative flex h-2.5 w-2.5">
<span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-secondary opacity-75"></span>
<span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-secondary-container"></span>
</span>
<span class="font-label-caps text-label-caps uppercase tracking-wider text-on-surface-variant font-semibold">Integrasi Aktif: OSS RBA • SIHALAL BPJPH • SIMKES Dinkes</span>
</div>
</section>
<!-- Header Banner & Action Bar -->
<section class="px-space-lg py-space-md">
<div class="bg-surface-container-lowest rounded-xl p-space-lg shadow-sm flex flex-col xl:flex-row xl:items-center justify-between gap-space-lg relative overflow-hidden">
<div class="absolute right-0 top-0 w-96 h-full opacity-5 pointer-events-none flex items-center justify-end pr-space-lg">
<svg class="h-44 w-44 text-primary" fill="currentColor" viewbox="0 0 100 100">
<path d="M50 0 L58 35 L95 40 L65 65 L75 100 L50 80 L25 100 L35 65 L5 40 L42 35 Z"></path>
</svg>
</div>
<div class="flex flex-col gap-space-xs z-10 max-w-2xl">
<div class="flex items-center gap-space-xs">
<span class="px-2.5 py-0.5 rounded-full bg-primary-fixed text-on-primary-fixed-variant font-label-caps text-label-caps uppercase tracking-widest font-bold">Dinas Pariwisata &amp; Perdagangan</span>
<span class="text-outline text-label-md">•</span>
<span class="font-label-md text-label-md text-on-surface-variant">Batch Verifikasi Q3 #2024-PAD</span>
</div>
<h1 class="font-headline-lg text-headline-lg text-primary tracking-tight">Pusat Verifikasi &amp; Kurasi Mitra Usaha Pariwisata &amp; Kuliner</h1>
<p class="font-body-md text-body-md text-on-surface-variant leading-relaxed">
          Validasi kepatuhan legalitas NIB, sertifikasi halal LPPOM MUI, kelayakan higienitas pangan sanitasi Dinkes, serta kurasi estetika cagar budaya Kota Padang.
        </p>
</div>
<div class="flex flex-wrap items-center gap-space-sm z-10">
<button class="flex items-center gap-space-xs px-space-md py-2.5 rounded-lg bg-surface-container text-on-surface hover:bg-surface-container-high transition-colors font-label-lg text-label-lg shadow-sm" type="button">
<span class="material-symbols-outlined text-[20px] text-secondary">menu_book</span>
<span>Panduan Kurasi LPPOM &amp; Dispar</span>
</button>
<button class="flex items-center gap-space-xs px-space-md py-2.5 rounded-lg bg-primary-container text-on-primary hover:bg-primary transition-colors font-label-lg text-label-lg shadow-sm" type="button">
<span class="material-symbols-outlined text-[20px]">download_for_offline</span>
<span>Ekspor Log Audit</span>
</button>
</div>
</div>
</section>
<!-- Metric Badges & Status Tabs -->
<section class="px-space-lg pb-space-md">
<div class="grid grid-cols-2 lg:grid-cols-4 gap-space-md mb-space-md">
<div class="bg-surface-container-lowest p-space-md rounded-xl shadow-sm flex items-center justify-between">
<div>
<span class="font-label-caps text-label-caps uppercase text-on-surface-variant tracking-wider">Antrean Review</span>
<div class="font-headline-md text-headline-md text-primary font-bold mt-1">14 <span class="font-body-sm text-body-sm font-normal text-on-surface-variant">Berkas</span></div>
</div>
<div class="w-11 h-11 rounded-lg bg-primary-fixed flex items-center justify-center text-primary">
<span class="material-symbols-outlined text-[24px]">pending_actions</span>
</div>
</div>
<div class="bg-surface-container-lowest p-space-md rounded-xl shadow-sm flex items-center justify-between">
<div>
<span class="font-label-caps text-label-caps uppercase text-on-surface-variant tracking-wider">Perlu Tindak Lanjut</span>
<div class="font-headline-md text-headline-md text-secondary font-bold mt-1">6 <span class="font-body-sm text-body-sm font-normal text-on-surface-variant">Revisi</span></div>
</div>
<div class="w-11 h-11 rounded-lg bg-secondary-fixed flex items-center justify-center text-on-secondary-fixed">
<span class="material-symbols-outlined text-[24px]">assignment_late</span>
</div>
</div>
<div class="bg-surface-container-lowest p-space-md rounded-xl shadow-sm flex items-center justify-between">
<div>
<span class="font-label-caps text-label-caps uppercase text-on-surface-variant tracking-wider">Terdaftar Aktif</span>
<div class="font-headline-md text-headline-md text-on-surface font-bold mt-1">142 <span class="font-body-sm text-body-sm font-normal text-on-surface-variant">Mitra Padang</span></div>
</div>
<div class="w-11 h-11 rounded-lg bg-surface-container-highest flex items-center justify-center text-on-surface">
<span class="material-symbols-outlined text-[24px]">verified</span>
</div>
</div>
<div class="bg-surface-container-lowest p-space-md rounded-xl shadow-sm flex items-center justify-between">
<div>
<span class="font-label-caps text-label-caps uppercase text-on-surface-variant tracking-wider">Tingkat Kelulusan AI</span>
<div class="font-headline-md text-headline-md text-primary-container font-bold mt-1">91.4% <span class="font-body-sm text-body-sm font-normal text-on-surface-variant">Skor Rata2</span></div>
</div>
<div class="w-11 h-11 rounded-lg bg-surface-container-high flex items-center justify-center text-primary">
<span class="material-symbols-outlined text-[24px]">psychology</span>
</div>
</div>
</div>
<!-- Tab Bar -->
<div class="bg-surface-container-low p-1.5 rounded-xl flex flex-wrap items-center gap-1">
<button class="tab-btn active-tab flex items-center gap-space-xs px-space-md py-2.5 rounded-lg bg-primary text-on-primary font-label-lg text-label-lg transition-all shadow-sm" type="button">
<span class="material-symbols-outlined text-[18px]">inbox</span>
<span>Menunggu Verifikasi</span>
<span class="px-2 py-0.5 rounded-full bg-secondary-container text-on-secondary-container font-label-caps text-label-caps font-bold">14 Pengajuan Baru</span>
</button>
<button class="tab-btn flex items-center gap-space-xs px-space-md py-2.5 rounded-lg text-on-surface-variant hover:text-on-surface hover:bg-surface-container-high font-label-lg text-label-lg transition-all" type="button">
<span class="material-symbols-outlined text-[18px]">drive_file_rename_outline</span>
<span>Butuh Dokumen Tambahan</span>
<span class="px-2 py-0.5 rounded-full bg-surface-container-highest text-on-surface-variant font-label-caps text-label-caps font-bold">6</span>
</button>
<button class="tab-btn flex items-center gap-space-xs px-space-md py-2.5 rounded-lg text-on-surface-variant hover:text-on-surface hover:bg-surface-container-high font-label-lg text-label-lg transition-all" type="button">
<span class="material-symbols-outlined text-[18px]">verified_user</span>
<span>Disetujui / Aktif</span>
<span class="px-2 py-0.5 rounded-full bg-surface-container-highest text-on-surface-variant font-label-caps text-label-caps font-bold">142</span>
</button>
<button class="tab-btn flex items-center gap-space-xs px-space-md py-2.5 rounded-lg text-on-surface-variant hover:text-on-surface hover:bg-surface-container-high font-label-lg text-label-lg transition-all" type="button">
<span class="material-symbols-outlined text-[18px]">block</span>
<span>Ditolak / Tidak Memenuhi Standar</span>
<span class="px-2 py-0.5 rounded-full bg-surface-container-highest text-on-surface-variant font-label-caps text-label-caps font-bold">8</span>
</button>
</div>
</section>
<!-- Filter & Spatial Scope Strip -->
<section class="px-space-lg pb-space-md">
<div class="bg-surface-container-lowest p-space-md rounded-xl shadow-sm flex flex-col lg:flex-row items-stretch lg:items-center justify-between gap-space-md">
<div class="flex flex-wrap items-center gap-space-sm flex-1">
<!-- Filter Kecamatan -->
<div class="flex items-center gap-space-xs bg-surface-container-low px-space-sm py-2 rounded-lg min-w-[210px]">
<span class="material-symbols-outlined text-secondary text-[20px]">location_city</span>
<div class="flex flex-col flex-1">
<label class="font-label-caps text-label-caps uppercase text-on-surface-variant font-bold leading-none">Wilayah Kecamatan</label>
<select class="bg-transparent font-label-md text-label-md text-on-surface focus:outline-none cursor-pointer mt-0.5">
<option value="all">Semua Kecamatan (11 Wilayah)</option>
<option value="padang-barat">Padang Barat (Kawasan Heritage &amp; Pantai)</option>
<option value="padang-selatan">Padang Selatan (Muaro &amp; Gunung Padang)</option>
<option value="padang-utara">Padang Utara (Pusat Edukasi &amp; Kuliner)</option>
<option value="padang-timur">Padang Timur (Sentra Bisnis)</option>
<option value="kuranji">Kuranji (Sentra UMKM Lokal)</option>
<option value="koto-tangah">Koto Tangah (Agrowisata &amp; Pesisir)</option>
<option value="lubuk-begalung">Lubuk Begalung</option>
<option value="lubuk-kilangan">Lubuk Kilangan</option>
<option value="bungus-teluk-kabung">Bungus Teluk Kabung (Wisata Bahari)</option>
<option value="pauh">Pauh (Kampus &amp; Pegunungan)</option>
<option value="nanggalo">Nanggalo</option>
</select>
</div>
</div>
<!-- Filter Jenis Usaha -->
<div class="flex items-center gap-space-xs bg-surface-container-low px-space-sm py-2 rounded-lg min-w-[220px]">
<span class="material-symbols-outlined text-primary text-[20px]">category</span>
<div class="flex flex-col flex-1">
<label class="font-label-caps text-label-caps uppercase text-on-surface-variant font-bold leading-none">Klaster Sektor Usaha</label>
<select class="bg-transparent font-label-md text-label-md text-on-surface focus:outline-none cursor-pointer mt-0.5">
<option value="all">Semua Sektor Terdaftar</option>
<option value="resto">Restoran / Rumah Makan Minang</option>
<option value="homestay">Penginapan &amp; Homestay Rumah Gadang</option>
<option value="guide">Pemandu Wisata &amp; Tour Operator</option>
<option value="oleholeh">Oleh-Oleh &amp; Kerajinan Tradisional</option>
</select>
</div>
</div>
<!-- Filter Kepatuhan Halal & Dinkes -->
<div class="flex items-center gap-space-xs bg-surface-container-low px-space-sm py-2 rounded-lg">
<span class="material-symbols-outlined text-on-surface-variant text-[20px]">fact_check</span>
<div class="flex flex-col">
<label class="font-label-caps text-label-caps uppercase text-on-surface-variant font-bold leading-none">Status Dokumen</label>
<select class="bg-transparent font-label-md text-label-md text-on-surface focus:outline-none cursor-pointer mt-0.5">
<option value="all">Semua Status Legalitas</option>
<option value="complete">Lengkap 4/4 Berkas</option>
<option value="partial">Parsial (3/4 Berkas)</option>
<option value="flagged">Dinkes Memerlukan Tinjau Lapang</option>
</select>
</div>
</div>
</div>
<div class="flex items-center gap-space-xs text-on-surface-variant">
<span class="font-label-md text-label-md">Menampilkan: <strong class="text-on-surface">4 Usaha Prioritas Hari Ini</strong></span>
</div>
</div>
</section>
<!-- Interactive Verification Table & Sidebar Detail Grid -->
<section class="px-space-lg pb-space-xl grid grid-cols-1 xl:grid-cols-12 gap-space-lg items-start">
<!-- Main Interactive Table (8 Cols) -->
<div class="xl:col-span-8 flex flex-col gap-space-md">
<div class="bg-surface-container-lowest rounded-xl shadow-sm overflow-hidden">
<!-- Table Header Info Bar -->
<div class="px-space-md py-space-sm bg-surface-container-low flex items-center justify-between">
<div class="flex items-center gap-space-sm">
<span class="material-symbols-outlined text-primary text-[20px]">checklist_rtl</span>
<span class="font-title-md text-title-md text-on-surface font-bold">Daftar Antrean Permohonan Mitra Baru</span>
</div>
<span class="font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider">Sinkronisasi Realtime: 2 Menit Lalu</span>
</div>
<div class="overflow-x-auto">
<table class="w-full text-left">
<thead>
<tr class="bg-surface-container text-on-surface-variant font-label-caps text-label-caps uppercase tracking-wider">
<th class="py-3.5 px-space-md">Usaha &amp; Pemilik</th>
<th class="py-3.5 px-space-md">Sektor &amp; Wilayah</th>
<th class="py-3.5 px-space-md">Kelengkapan Legalitas</th>
<th class="py-3.5 px-space-md text-center">AI Fit</th>
<th class="py-3.5 px-space-md text-right">Aksi Verifikasi</th>
</tr>
</thead>
<tbody class="font-body-sm text-body-sm divide-y-0">
<!-- Baris 1: Kripik Balado Shirley -->
<tr class="vendor-row bg-surface-container-lowest hover:bg-surface-container-low/70 transition-colors cursor-pointer" onclick="selectVendor('shirley')">
<td class="py-space-md px-space-md">
<div class="flex items-start gap-space-sm">
<img class="w-12 h-12 rounded-lg object-cover shadow-sm flex-shrink-0" data-alt="Authentic traditional Minangkabau crispy chili crackers packaging and retail outlet in Padang, West Sumatra. Warm ambient interior lighting, elegant red and gold branding aesthetic, high-end commercial souvenir presentation." src="https://lh3.googleusercontent.com/aida-public/AB6AXuC4Q890LCgselbeQ2FY7bDN03-yNglsl9KdSMZax9JUQ38FdOj5E2YeEB0sdMMZhfdxBO_hPHeLshHWURqyYZioEm0vpNqDdWfZVUW04TNNxp7tIjioVeoAvS-LJosmaAplYulICrQtCTMvEz25TM3iHkG93pAVaboZzvk2LmPRDvuED23ibZ3eMX1V_LtqAn2Hk9wyA1Mb8KayD_Vynuftm-tao5wLGPL_GvHGULbMsxdl1ibngi6fqw"/>
<div class="flex flex-col min-w-0">
<div class="flex items-center gap-1.5">
<span class="font-title-md text-title-md text-on-surface font-bold truncate">Kripik Balado Shirley</span>
<span class="material-symbols-outlined text-[16px] text-secondary" title="UMKM Unggulan Kota">workspace_premium</span>
</div>
<span class="text-on-surface-variant font-label-md text-label-md">Pemilik: <span class="text-on-surface font-medium">Shirley Wijaya</span></span>
<span class="font-label-caps text-label-caps text-on-surface-variant mt-0.5">ID: VEND-PDG-2024-089</span>
</div>
</div>
</td>
<td class="py-space-md px-space-md">
<div class="flex flex-col">
<span class="font-label-md text-label-md text-on-surface font-semibold">Oleh-Oleh Khas Minang</span>
<span class="text-on-surface-variant flex items-center gap-0.5 mt-0.5">
<span class="material-symbols-outlined text-[14px] text-primary">pin_drop</span>
                      Jl. Gereja, Padang Barat
                    </span>
<span class="font-label-caps text-label-caps text-on-surface-variant mt-0.5">Tgl: 24 Okt 2024 (09:15)</span>
</div>
</td>
<td class="py-space-md px-space-md">
<div class="flex flex-col gap-1.5">
<div class="flex items-center gap-1.5">
<span class="px-2 py-0.5 rounded-full bg-secondary-fixed text-on-secondary-fixed font-label-caps text-label-caps font-bold">4 / 4 Berkas</span>
<span class="font-label-caps text-label-caps text-primary font-bold">Siap Verifikasi</span>
</div>
<div class="flex items-center gap-1 text-[11px] text-on-surface-variant">
<span class="material-symbols-outlined text-[14px] text-secondary">check_circle</span> NIB OSS
                      <span class="material-symbols-outlined text-[14px] text-secondary ml-1">check_circle</span> Halal MUI
                      <span class="material-symbols-outlined text-[14px] text-secondary ml-1">check_circle</span> P-IRT
                    </div>
</div>
</td>
<td class="py-space-md px-space-md text-center">
<div class="inline-flex flex-col items-center">
<span class="px-2 py-1 rounded-md bg-surface-container-high font-label-md text-label-md font-bold text-primary">98/100</span>
<span class="font-label-caps text-label-caps text-on-surface-variant mt-0.5">Kepatuhan Tinggi</span>
</div>
</td>
<td class="py-space-md px-space-md text-right">
<div class="flex items-center justify-end gap-1.5">
<button class="p-2 rounded-lg bg-surface-container text-on-surface hover:bg-surface-container-high transition-colors" onclick="event.stopPropagation(); previewVendor('shirley')" title="Lihat Berkas &amp; Dokumen" type="button">
<span class="material-symbols-outlined text-[18px]">visibility</span>
</button>
<button class="px-space-sm py-1.5 rounded-lg bg-primary text-on-primary hover:bg-primary-container transition-colors font-label-md text-label-md font-bold shadow-sm" onclick="event.stopPropagation(); approveVendor('Kripik Balado Shirley')" title="Terbitkan Akun Resmi" type="button">
                      Setujui
                    </button>
<button class="p-2 rounded-lg bg-surface-container-low text-error hover:bg-error-container transition-colors" onclick="event.stopPropagation(); rejectVendor('Kripik Balado Shirley')" title="Tolak" type="button">
<span class="material-symbols-outlined text-[18px]">close</span>
</button>
</div>
</td>
</tr>
<!-- Baris 2: Soto Simpang Minang Baru -->
<tr class="vendor-row bg-surface-container-low/40 hover:bg-surface-container-low/80 transition-colors cursor-pointer" onclick="selectVendor('soto')">
<td class="py-space-md px-space-md">
<div class="flex items-start gap-space-sm">
<img class="w-12 h-12 rounded-lg object-cover shadow-sm flex-shrink-0" data-alt="Traditional steaming bowl of authentic Minang Soto Padang with fried vermicelli, tender perkedel beef croquette, sliced crisp beef jerky dendeng, and rich aromatic broth on clean wooden tabletop in Padang restaurant." src="https://lh3.googleusercontent.com/aida-public/AB6AXuDCd3YyZ9KIkzZ_nkhxPP7fXluNo-ZpRw8XNdsR2K9_ueBJ2OkA_m7XZzaTyzSfDCqL9cVum99eeLH6qsyMV28nb-nAg3IUGxLgc5u5e9WzE_tIDq2xsa75WJra7KZG8RZNn9mFVrMksiSItohZQkBaopbjVV7NUJpQ2-hBvG4vc0ahB-m2gR_3BD0_Ss5YO4r1-6zeIMqrmfQWOLc-zwg05RZXRir_gnXfNLoQQ6BOt_7FjeUqwrQuyA"/>
<div class="flex flex-col min-w-0">
<span class="font-title-md text-title-md text-on-surface font-bold truncate">Soto Simpang Minang Baru</span>
<span class="text-on-surface-variant font-label-md text-label-md">Pemilik: <span class="text-on-surface font-medium">Zulhamdi</span></span>
<span class="font-label-caps text-label-caps text-on-surface-variant mt-0.5">ID: VEND-PDG-2024-091</span>
</div>
</div>
</td>
<td class="py-space-md px-space-md">
<div class="flex flex-col">
<span class="font-label-md text-label-md text-on-surface font-semibold">Kuliner Soto Padang</span>
<span class="text-on-surface-variant flex items-center gap-0.5 mt-0.5">
<span class="material-symbols-outlined text-[14px] text-primary">pin_drop</span>
                      Kuranji, Kota Padang
                    </span>
<span class="font-label-caps text-label-caps text-on-surface-variant mt-0.5">Tgl: 23 Okt 2024 (14:30)</span>
</div>
</td>
<td class="py-space-md px-space-md">
<div class="flex flex-col gap-1.5">
<div class="flex items-center gap-1.5">
<span class="px-2 py-0.5 rounded-full bg-secondary-fixed-dim text-on-secondary-fixed font-label-caps text-label-caps font-bold">3 / 4 Berkas</span>
<span class="font-label-caps text-label-caps text-secondary font-bold">Perlu Revisi Dokumen</span>
</div>
<div class="flex items-center gap-1 text-[11px] text-error font-medium">
<span class="material-symbols-outlined text-[14px]">warning</span> Menunggu Sertifikat Halal
                    </div>
</div>
</td>
<td class="py-space-md px-space-md text-center">
<div class="inline-flex flex-col items-center">
<span class="px-2 py-1 rounded-md bg-surface-container font-label-md text-label-md font-bold text-secondary">74/100</span>
<span class="font-label-caps text-label-caps text-on-surface-variant mt-0.5">Sertifikasi Tertunda</span>
</div>
</td>
<td class="py-space-md px-space-md text-right">
<div class="flex items-center justify-end gap-1.5">
<button class="p-2 rounded-lg bg-surface-container text-on-surface hover:bg-surface-container-high transition-colors" onclick="event.stopPropagation(); previewVendor('soto')" title="Periksa Dokumen" type="button">
<span class="material-symbols-outlined text-[18px]">visibility</span>
</button>
<button class="px-space-sm py-1.5 rounded-lg bg-secondary text-on-secondary hover:bg-secondary/90 transition-colors font-label-md text-label-md font-bold shadow-sm flex items-center gap-1" onclick="event.stopPropagation(); sendNotification('Zulhamdi')" type="button">
<span class="material-symbols-outlined text-[16px]">sms</span>
<span>Kirim SMS/WA</span>
</button>
</div>
</td>
</tr>
<!-- Baris 3: Homestay Rumah Gadang Muaro -->
<tr class="vendor-row bg-surface-container-lowest hover:bg-surface-container-low/70 transition-colors cursor-pointer" onclick="selectVendor('homestay')">
<td class="py-space-md px-space-md">
<div class="flex items-start gap-space-sm">
<img class="w-12 h-12 rounded-lg object-cover shadow-sm flex-shrink-0" data-alt="Majestic authentic traditional Minangkabau Rumah Gadang guest house in Muaro Padang, curved Gonjong roofs soaring against clear blue tropical sky, hand-carved wood facades, lush bougainvillea landscaping." src="https://lh3.googleusercontent.com/aida-public/AB6AXuAbKMx2FFczghNRp8T7bfXU9WvikL47oUui7fHPaniZTKr_xamKiJwJvFbcno2pIoo_REKhfCmguI3ZvjG-dpFxk66U1lRHT_NFAhBpLrNw4gfQrj_hWAwEB_1pQ2EvUTSErUZDiTFeKwyNmWq1Nc3PE848mX_FGjfaYlrYL0fL4wz1fSYgE-7Xv1c9oEx9nGgIXiKDYaZrlSmM9taBme5w87HsVJA2ihnu4wtiqz88FhZkzS78k95nag"/>
<div class="flex flex-col min-w-0">
<div class="flex items-center gap-1.5">
<span class="font-title-md text-title-md text-on-surface font-bold truncate">Homestay Rumah Gadang Muaro</span>
<span class="px-1.5 py-0.5 rounded bg-primary-fixed text-on-primary-fixed-variant font-label-caps text-label-caps font-bold">Heritage</span>
</div>
<span class="text-on-surface-variant font-label-md text-label-md">Pemilik: <span class="text-on-surface font-medium">Bundo Erawati</span></span>
<span class="font-label-caps text-label-caps text-on-surface-variant mt-0.5">ID: VEND-PDG-2024-094</span>
</div>
</div>
</td>
<td class="py-space-md px-space-md">
<div class="flex flex-col">
<span class="font-label-md text-label-md text-on-surface font-semibold">Akomodasi Tradisional</span>
<span class="text-on-surface-variant flex items-center gap-0.5 mt-0.5">
<span class="material-symbols-outlined text-[14px] text-primary">pin_drop</span>
                      Kawasan Muaro, Padang Selatan
                    </span>
<span class="font-label-caps text-label-caps text-on-surface-variant mt-0.5">Tgl: 22 Okt 2024 (17:40)</span>
</div>
</td>
<td class="py-space-md px-space-md">
<div class="flex flex-col gap-1.5">
<div class="flex items-center gap-1.5">
<span class="px-2 py-0.5 rounded-full bg-secondary-fixed text-on-secondary-fixed font-label-caps text-label-caps font-bold">4 / 4 Lengkap</span>
<span class="font-label-caps text-label-caps text-primary font-bold">Terverifikasi Dispar</span>
</div>
<div class="flex items-center gap-1 text-[11px] text-on-surface-variant">
<span class="material-symbols-outlined text-[14px] text-secondary">check_circle</span> NIB Homestay
                      <span class="material-symbols-outlined text-[14px] text-secondary ml-1">check_circle</span> CHSE Dispar
                    </div>
</div>
</td>
<td class="py-space-md px-space-md text-center">
<div class="inline-flex flex-col items-center">
<span class="px-2 py-1 rounded-md bg-surface-container-high font-label-md text-label-md font-bold text-primary">96/100</span>
<span class="font-label-caps text-label-caps text-on-surface-variant mt-0.5">Sangat Direkomendasikan</span>
</div>
</td>
<td class="py-space-md px-space-md text-right">
<div class="flex items-center justify-end gap-1.5">
<button class="p-2 rounded-lg bg-surface-container text-on-surface hover:bg-surface-container-high transition-colors" onclick="event.stopPropagation(); previewVendor('homestay')" title="Lihat Berkas &amp; Dokumen" type="button">
<span class="material-symbols-outlined text-[18px]">visibility</span>
</button>
<button class="px-space-sm py-1.5 rounded-lg bg-primary text-on-primary hover:bg-primary-container transition-colors font-label-md text-label-md font-bold shadow-sm" onclick="event.stopPropagation(); approveVendor('Homestay Rumah Gadang Muaro')" type="button">
                      Setujui
                    </button>
<button class="p-2 rounded-lg bg-surface-container-low text-error hover:bg-error-container transition-colors" onclick="event.stopPropagation(); rejectVendor('Homestay Rumah Gadang Muaro')" type="button">
<span class="material-symbols-outlined text-[18px]">close</span>
</button>
</div>
</td>
</tr>
<!-- Baris 4: Kafe Kopi Batang Arau Vintage -->
<tr class="vendor-row bg-surface-container-low/40 hover:bg-surface-container-low/80 transition-colors cursor-pointer" onclick="selectVendor('kafe')">
<td class="py-space-md px-space-md">
<div class="flex items-start gap-space-sm">
<img class="w-12 h-12 rounded-lg object-cover shadow-sm flex-shrink-0" data-alt="Charming colonial riverside cafe along Batang Arau canal in old town Padang, vintage wooden decor, baristas brewing specialty Solok Radjo espresso, patrons seated near rustic wooden shutter windows." src="https://lh3.googleusercontent.com/aida-public/AB6AXuApRftbwV2TDgPOBVUVF2ZzFQtMCSGTXvF1B-olBnRW8ZuETaePXVG1mpTVImZyhYAERkSMpxtQumgNwdPsXcsfYmybg4CLvxpqfBWVGg_gAzVkCEfEk9ZyI30d404JYpUZ-R7I3rgO0YLP4u7K5apViHbzpxPk1v-xztAHUdYuhvvGI79yVc1RQ7f6bAPGxmEtC3qVR_NGhfNIZ0GcCVoTKdv75pMgOZp3Hymb6XQKdHa0t6CoTpu8LQ"/>
<div class="flex flex-col min-w-0">
<span class="font-title-md text-title-md text-on-surface font-bold truncate">Kafe Kopi Batang Arau Vintage</span>
<span class="text-on-surface-variant font-label-md text-label-md">Pemilik: <span class="text-on-surface font-medium">Dimas Pratama</span></span>
<span class="font-label-caps text-label-caps text-on-surface-variant mt-0.5">ID: VEND-PDG-2024-098</span>
</div>
</div>
</td>
<td class="py-space-md px-space-md">
<div class="flex flex-col">
<span class="font-label-md text-label-md text-on-surface font-semibold">Kafe Waterfront Heritage</span>
<span class="text-on-surface-variant flex items-center gap-0.5 mt-0.5">
<span class="material-symbols-outlined text-[14px] text-primary">pin_drop</span>
                      Batang Arau, Padang Selatan
                    </span>
<span class="font-label-caps text-label-caps text-on-surface-variant mt-0.5">Tgl: 21 Okt 2024 (11:05)</span>
</div>
</td>
<td class="py-space-md px-space-md">
<div class="flex flex-col gap-1.5">
<div class="flex items-center gap-1.5">
<span class="px-2 py-0.5 rounded-full bg-surface-container-high text-on-surface font-label-caps text-label-caps font-bold">4 / 4 Berkas</span>
<span class="font-label-caps text-label-caps text-on-surface-variant font-bold">Menunggu Verifikasi</span>
</div>
<div class="flex items-center gap-1 text-[11px] text-on-surface-variant">
<span class="material-symbols-outlined text-[14px] text-secondary">schedule</span> Tim Dinkes Terjadwal (26 Okt)
                    </div>
</div>
</td>
<td class="py-space-md px-space-md text-center">
<div class="inline-flex flex-col items-center">
<span class="px-2 py-1 rounded-md bg-surface-container font-label-md text-label-md font-bold text-on-surface">88/100</span>
<span class="font-label-caps text-label-caps text-on-surface-variant mt-0.5">Inspeksi Sanitasi</span>
</div>
</td>
<td class="py-space-md px-space-md text-right">
<div class="flex items-center justify-end gap-1.5">
<button class="p-2 rounded-lg bg-surface-container text-on-surface hover:bg-surface-container-high transition-colors" onclick="event.stopPropagation(); previewVendor('kafe')" title="Lihat Berkas &amp; Dokumen" type="button">
<span class="material-symbols-outlined text-[18px]">visibility</span>
</button>
<button class="px-space-sm py-1.5 rounded-lg bg-primary text-on-primary hover:bg-primary-container transition-colors font-label-md text-label-md font-bold shadow-sm" onclick="event.stopPropagation(); approveVendor('Kafe Kopi Batang Arau Vintage')" type="button">
                      Setujui
                    </button>
<button class="p-2 rounded-lg bg-surface-container-low text-error hover:bg-error-container transition-colors" onclick="event.stopPropagation(); rejectVendor('Kafe Kopi Batang Arau Vintage')" type="button">
<span class="material-symbols-outlined text-[18px]">close</span>
</button>
</div>
</td>
</tr>
</tbody>
</table>
</div>
<!-- Table Pagination Footer -->
<div class="px-space-md py-space-sm bg-surface-container-low flex flex-wrap items-center justify-between gap-space-sm">
<span class="font-body-sm text-body-sm text-on-surface-variant">Menampilkan <strong class="text-on-surface">1 - 4</strong> dari 14 antrean vendor baru</span>
<div class="flex items-center gap-space-xs">
<button class="p-1.5 rounded-lg bg-surface-container text-on-surface-variant hover:text-on-surface disabled:opacity-40" disabled="" type="button">
<span class="material-symbols-outlined text-[18px]">chevron_left</span>
</button>
<span class="px-3 py-1 rounded-lg bg-primary text-on-primary font-label-md text-label-md font-bold">1</span>
<button class="px-3 py-1 rounded-lg hover:bg-surface-container text-on-surface font-label-md text-label-md" type="button">2</button>
<button class="px-3 py-1 rounded-lg hover:bg-surface-container text-on-surface font-label-md text-label-md" type="button">3</button>
<button class="p-1.5 rounded-lg bg-surface-container text-on-surface-variant hover:text-on-surface" type="button">
<span class="material-symbols-outlined text-[18px]">chevron_right</span>
</button>
</div>
</div>
</div>
<!-- Quick Operational Guideline Box -->
<div class="bg-surface-container-lowest p-space-md rounded-xl shadow-sm flex flex-col md:flex-row items-center justify-between gap-space-md">
<div class="flex items-center gap-space-sm">
<div class="w-10 h-10 rounded-lg bg-secondary-fixed flex items-center justify-center text-on-secondary-fixed flex-shrink-0">
<span class="material-symbols-outlined text-[22px]">policy</span>
</div>
<div>
<h4 class="font-title-md text-title-md text-on-surface font-bold">Standar Kurasi Sertifikasi Halal Perda No. 3 Th. 2023</h4>
<p class="font-body-sm text-body-sm text-on-surface-variant">Setiap pengajuan kategori kuliner wajib mengantongi ID Sihalal aktif atau tanda terima pendaftaran Self-Declare BPJPH.</p>
</div>
</div>
<a class="font-label-md text-label-md text-primary font-bold hover:underline whitespace-nowrap flex items-center gap-1" href="#">
          Unduh SOP Diskominfo
          <span class="material-symbols-outlined text-[16px]">open_in_new</span>
</a>
</div>
</div>
<!-- Active Vendor Quick Dossier / Live Summary Panel (4 Cols) -->
<div class="xl:col-span-4 flex flex-col gap-space-md">
<div class="bg-surface-container-lowest rounded-xl p-space-lg shadow-sm flex flex-col gap-space-md relative">
<div class="flex items-center justify-between">
<div class="flex items-center gap-space-xs">
<span class="material-symbols-outlined text-primary text-[22px]">badge</span>
<span class="font-title-md text-title-md text-on-surface font-bold">Dossier Legalitas Mitra</span>
</div>
<span class="px-2.5 py-0.5 rounded-full bg-secondary-fixed text-on-secondary-fixed font-label-caps text-label-caps font-bold" id="dossier-status-pill">
            Siap Rilis Akun
          </span>
</div>
<!-- Vendor Profile Header -->
<div class="flex items-center gap-space-sm bg-surface-container-low p-space-sm rounded-lg">
<div class="w-12 h-12 rounded-lg bg-primary-fixed text-on-primary-fixed-variant flex items-center justify-center font-headline-sm text-headline-sm font-bold flex-shrink-0" id="dossier-avatar">
            SB
          </div>
<div class="flex flex-col min-w-0">
<span class="font-title-md text-title-md text-on-surface font-bold truncate" id="dossier-title">Kripik Balado Shirley</span>
<span class="font-body-sm text-body-sm text-on-surface-variant" id="dossier-owner">Shirley Wijaya • NIK: 137101******0004</span>
<span class="font-label-caps text-label-caps text-secondary font-semibold" id="dossier-address">Jl. Gereja No. 34, Padang Barat</span>
</div>
</div>
<!-- Mini AI Audit Meter -->
<div class="flex flex-col gap-1.5 p-space-sm rounded-lg bg-surface-container">
<div class="flex items-center justify-between font-label-md text-label-md">
<span class="text-on-surface font-semibold flex items-center gap-1">
<span class="material-symbols-outlined text-[16px] text-primary">model_training</span>
              Skor Kelayakan AI Pemkot Padang
            </span>
<span class="font-bold text-primary" id="dossier-score">98 / 100</span>
</div>
<div class="w-full bg-surface-container-highest rounded-full h-2 overflow-hidden">
<div class="bg-primary h-full rounded-full transition-all duration-500" id="dossier-bar" style="width: 98%;"></div>
</div>
<p class="font-label-caps text-label-caps text-on-surface-variant leading-snug">
            Data terverifikasi melalui sinkronisasi NIB OSS &amp; P-IRT Dinkes Kota Padang secara otomatis.
          </p>
</div>
<!-- Document Checklist Cards -->
<div class="flex flex-col gap-space-xs">
<span class="font-label-caps text-label-caps uppercase text-on-surface-variant font-bold tracking-wider">Verifikasi Berkas Inti</span>
<!-- Item 1: NIB -->
<div class="flex items-center justify-between p-space-xs bg-surface-container-low rounded-lg">
<div class="flex items-center gap-space-xs">
<span class="material-symbols-outlined text-secondary text-[20px]">description</span>
<div class="flex flex-col">
<span class="font-label-md text-label-md text-on-surface font-semibold">NIB Berbasis Risiko OSS</span>
<span class="font-label-caps text-label-caps text-on-surface-variant">0220204918231 • Valid s/d 2029</span>
</div>
</div>
<button class="px-2 py-1 rounded bg-surface-container hover:bg-surface-container-high text-primary font-label-caps text-label-caps font-bold" onclick="previewSingleDoc('nib')" type="button">
              Lihat PDF
            </button>
</div>
<!-- Item 2: Sertifikat Halal -->
<div class="flex items-center justify-between p-space-xs bg-surface-container-low rounded-lg">
<div class="flex items-center gap-space-xs">
<span class="material-symbols-outlined text-secondary text-[20px]">verified</span>
<div class="flex flex-col">
<span class="font-label-md text-label-md text-on-surface font-semibold">Sertifikasi Halal LPPOM MUI</span>
<span class="font-label-caps text-label-caps text-on-surface-variant">ID13110001892019 • Aktif</span>
</div>
</div>
<button class="px-2 py-1 rounded bg-surface-container hover:bg-surface-container-high text-primary font-label-caps text-label-caps font-bold" onclick="previewSingleDoc('halal')" type="button">
              Periksa
            </button>
</div>
<!-- Item 3: Higienitas Dinkes -->
<div class="flex items-center justify-between p-space-xs bg-surface-container-low rounded-lg">
<div class="flex items-center gap-space-xs">
<span class="material-symbols-outlined text-secondary text-[20px]">sanitizer</span>
<div class="flex flex-col">
<span class="font-label-md text-label-md text-on-surface font-semibold">Uji Higienitas &amp; Sanitasi Dinkes</span>
<span class="font-label-caps text-label-caps text-on-surface-variant">Sertifikat Laik Higiene Sanitasi (SLHS)</span>
</div>
</div>
<button class="px-2 py-1 rounded bg-surface-container hover:bg-surface-container-high text-primary font-label-caps text-label-caps font-bold" onclick="previewSingleDoc('dinkes')" type="button">
              Audit
            </button>
</div>
<!-- Item 4: Foto Fisik Outlet -->
<div class="flex items-center justify-between p-space-xs bg-surface-container-low rounded-lg">
<div class="flex items-center gap-space-xs">
<span class="material-symbols-outlined text-secondary text-[20px]">store</span>
<div class="flex flex-col">
<span class="font-label-md text-label-md text-on-surface font-semibold">Foto Gerai &amp; Ruang Produksi</span>
<span class="font-label-caps text-label-caps text-on-surface-variant">4 Foto HD Geolocated Padang</span>
</div>
</div>
<button class="px-2 py-1 rounded bg-surface-container hover:bg-surface-container-high text-primary font-label-caps text-label-caps font-bold" onclick="previewSingleDoc('outlet')" type="button">
              Galeri
            </button>
</div>
</div>
<!-- Action Control Buttons -->
<div class="pt-space-xs flex flex-col gap-space-xs">
<button class="w-full py-2.5 rounded-lg bg-primary text-on-primary hover:bg-primary-container transition-colors font-title-md text-title-md font-bold shadow-sm flex items-center justify-center gap-2" onclick="approveCurrentVendor()" type="button">
<span class="material-symbols-outlined text-[20px]">verified_user</span>
<span>Setujui &amp; Terbitkan Kredensial</span>
</button>
<div class="grid grid-cols-2 gap-space-xs">
<button class="py-2 rounded-lg bg-surface-container text-on-surface hover:bg-surface-container-high transition-colors font-label-md text-label-md font-semibold flex items-center justify-center gap-1" onclick="requestDocumentCorrection()" type="button">
<span class="material-symbols-outlined text-[16px] text-secondary">edit_note</span>
<span>Minta Revisi</span>
</button>
<button class="py-2 rounded-lg bg-surface-container text-error hover:bg-error-container transition-colors font-label-md text-label-md font-semibold flex items-center justify-center gap-1" onclick="rejectCurrentVendor()" type="button">
<span class="material-symbols-outlined text-[16px]">close</span>
<span>Tolak Aplikasi</span>
</button>
</div>
</div>
</div>
<!-- Quick GIS Map Location Verification Container -->
<div class="bg-surface-container-lowest rounded-xl p-space-md shadow-sm flex flex-col gap-space-xs">
<div class="flex items-center justify-between">
<span class="font-title-md text-title-md text-on-surface font-bold flex items-center gap-1">
<span class="material-symbols-outlined text-primary text-[18px]">map</span>
            Validasi Titik Zonasi GIS
          </span>
<span class="font-label-caps text-label-caps bg-surface-container px-2 py-0.5 rounded text-on-surface-variant font-bold">Sesuai RTRW</span>
</div>
<div class="w-full h-36 bg-cover bg-center rounded-lg relative overflow-hidden flex items-end p-space-sm" data-alt="High-resolution aerial satellite map visualization of Kota Padang heritage district, showing coastal roads, street grid lines, and geographic boundaries of Padang Barat with gold civic pin markers." data-location="Jl. Gereja, Padang Barat, Kota Padang, Sumatera Barat" style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuA4WYy6zA6U5Fq33j3q_87NkTpe_gXsd9Oy0psuowKnAhNKT2Lbwm_61-mSsBvHUACJzck-NQVkuM5f_QflES2SECVcEupB3llwmnoikJrwJoGT2ocQxl7RVyXblrVAlMRagHwWlA75jeoAQuUhIcvtXRyWKB00Zord2Nu2B0A2n_3niY-Gng-NsNQtVNegEziVXJtwCZv_d-u4LY7y0-5Saxc63wSOKCnMhmnke1CWbKqUaKVCk2PQdw')">
<div class="bg-surface-container-lowest/90 backdrop-blur-md px- space-sm py-1 rounded-md text-on-surface shadow-sm">
<span class="font-label-caps text-label-caps font-bold text-primary flex items-center gap-1">
<span class="material-symbols-outlined text-[14px]">my_location</span>
              Koordinat: -0.9572° S, 100.3541° E (Zona Wisata)
            </span>
</div>
</div>
</div>
</div>
</section>
<!-- Document Preview Modal Dialog (Triggered via action button) -->
<div class="fixed inset-0 z-50 bg-black/50 backdrop-blur-sm hidden flex items-center justify-center p-space-md" id="doc-modal">
<div class="bg-surface-container-lowest w-full max-w-4xl rounded-2xl shadow-2xl overflow-hidden flex flex-col max-h-[921px] animate-in fade-in zoom-in duration-200">
<!-- Modal Header -->
<div class="bg-surface-container-low px-space-lg py-space-md flex items-center justify-between">
<div class="flex items-center gap-space-sm">
<div class="w-10 h-10 rounded-lg bg-primary-fixed flex items-center justify-center text-primary">
<span class="material-symbols-outlined text-[24px]">folder_shared</span>
</div>
<div>
<h3 class="font-headline-sm text-headline-sm text-primary font-bold" id="modal-vendor-name">Kripik Balado Shirley — Berkas Legalitas</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">Pratinjau Dokumen Asli untuk Kepatuhan Regulasi Pemkot Padang</p>
</div>
</div>
<button class="p-2 rounded-lg text-on-surface-variant hover:text-on-surface hover:bg-surface-container transition-colors" onclick="closeDocModal()" type="button">
<span class="material-symbols-outlined text-[24px]">close</span>
</button>
</div>
<!-- Modal Body: Tabs of Documents -->
<div class="flex-1 overflow-y-auto p-space-lg flex flex-col gap-space-md">
<!-- Sub Tabs inside modal -->
<div class="flex flex-wrap items-center gap-space-xs bg-surface-container p-1 rounded-lg">
<button class="modal-subtab active-subtab px-space-md py-1.5 rounded-md bg-surface-container-lowest text-primary font-label-md text-label-md font-bold shadow-sm" onclick="showModalSubTab('tab-ktp')" type="button">
            1. KTP Pemilik Usaha
          </button>
<button class="modal-subtab px-space-md py-1.5 rounded-md text-on-surface-variant hover:text-on-surface font-label-md text-label-md font-medium" onclick="showModalSubTab('tab-nib')" type="button">
            2. NIB OSS RBA
          </button>
<button class="modal-subtab px-space-md py-1.5 rounded-md text-on-surface-variant hover:text-on-surface font-label-md text-label-md font-medium" onclick="showModalSubTab('tab-halal')" type="button">
            3. Sertifikat Halal LPPOM MUI
          </button>
<button class="modal-subtab px-space-md py-1.5 rounded-md text-on-surface-variant hover:text-on-surface font-label-md text-label-md font-medium" onclick="showModalSubTab('tab-outlet')" type="button">
            4. Foto Dapur &amp; Ruang Layanan
          </button>
</div>
<!-- Document Preview Canvas Area -->
<div class="modal-content-panel flex flex-col items-center justify-center p-space-lg bg-surface-container-low rounded-xl" id="tab-ktp">
<div class="max-w-md w-full bg-surface-container-lowest p-space-md rounded-xl shadow-md flex flex-col gap-space-sm">
<div class="flex items-center justify-between pb-space-xs bg-primary-fixed/20 p-space-xs rounded-lg">
<span class="font-label-caps text-label-caps uppercase text-primary font-bold">Republik Indonesia • e-KTP Padang</span>
<span class="material-symbols-outlined text-[18px] text-secondary">verified</span>
</div>
<div class="grid grid-cols-3 gap-space-sm items-center">
<div class="col-span-1">
<img class="w-full h-32 rounded-lg object-cover bg-surface-container" data-alt="Official Indonesian civilian formal ID card identification photo of an adult woman in business professional attire, white background, neutral lighting, high-security standard portrait." src="https://lh3.googleusercontent.com/aida-public/AB6AXuCeIvnSaeEwShnDuOIjCN0BFGZpu62nHKYOhrigyZOCZZeR_OVrIPTuDTPmkrgk0X4QnEeq6qYOlfvvCkyJwauPhnJA9wlTtqyHHsS076mi9rHQQffU5Em0ktcBZDfmwdx2SJ2vl36DVLfvzQHNPtHnzRrFyJlQifsEJLZ1cWmW-yI3Xx3ZvFtCtDWr5tPrUCsltY1LWwU5S0djAzesodRGpk8zpeXXg_jRovhJcQmj1OboiWNT3ZxkYg"/>
</div>
<div class="col-span-2 flex flex-col gap-1 font-body-sm text-body-sm">
<div class="font-label-md text-label-md font-bold text-on-surface">Shirley Wijaya</div>
<div class="font-label-caps text-label-caps text-on-surface-variant">NIK: 1371015609870004</div>
<div class="text-on-surface-variant text-[12px]">Tempat/Tgl Lahir: Padang, 16-09-1987</div>
<div class="text-on-surface-variant text-[12px]">Alamat: Jl. Gereja No. 34 RT 02 / RW 04, Padang Barat</div>
<span class="inline-flex mt-1 px-2 py-0.5 rounded bg-surface-container text-on-surface font-label-caps text-label-caps font-bold">Kependudukan Dukcapil: Valid</span>
</div>
</div>
</div>
</div>
<div class="modal-content-panel hidden flex flex-col items-center justify-center p-space-lg bg-surface-container-low rounded-xl" id="tab-nib">
<div class="w-full max-w-lg bg-surface-container-lowest p-space-lg rounded-xl shadow-md flex flex-col gap-space-md">
<div class="flex items-center justify-between">
<div class="flex items-center gap-space-xs">
<span class="material-symbols-outlined text-primary text-[28px]">account_balance</span>
<div>
<h4 class="font-title-md text-title-md text-on-surface font-bold">Nomor Induk Berusaha (NIB)</h4>
<span class="font-label-caps text-label-caps text-on-surface-variant">Lembaga OSS - Kementerian Investasi / BKPM</span>
</div>
</div>
<span class="px-2.5 py-1 rounded bg-secondary-fixed text-on-secondary-fixed font-label-caps text-label-caps font-bold">OSS Terverifikasi</span>
</div>
<div class="p-space-sm bg-surface-container rounded-lg flex flex-col gap-1 font-body-sm text-body-sm">
<div><strong class="text-on-surface">Nama Usaha:</strong> CV Shirley Balado Sejahtera</div>
<div><strong class="text-on-surface">KBLI:</strong> 10794 (Industri Kerupuk, Keripik, Peyek dan Sejenisnya)</div>
<div><strong class="text-on-surface">Skala Usaha:</strong> Usaha Kecil (UKM Mandiri)</div>
<div><strong class="text-on-surface">Status Pajak:</strong> NPWP Aktif &amp; Taat SPT Kota Padang</div>
</div>
</div>
</div>
<div class="modal-content-panel hidden flex flex-col items-center justify-center p-space-lg bg-surface-container-low rounded-xl" id="tab-halal">
<div class="w-full max-w-lg bg-surface-container-lowest p-space-lg rounded-xl shadow-md flex flex-col gap-space-md">
<div class="flex items-center justify-between">
<div class="flex items-center gap-space-xs">
<span class="material-symbols-outlined text-secondary text-[28px]">verified</span>
<div>
<h4 class="font-title-md text-title-md text-on-surface font-bold">Ketetapan Halal LPPOM MUI</h4>
<span class="font-label-caps text-label-caps text-on-surface-variant">Badan Penyelenggara Jaminan Produk Halal (BPJPH)</span>
</div>
</div>
<span class="px-2.5 py-1 rounded bg-secondary text-on-secondary font-label-caps text-label-caps font-bold">Halal 100%</span>
</div>
<div class="p-space-sm bg-surface-container rounded-lg flex flex-col gap-1 font-body-sm text-body-sm">
<div><strong class="text-on-surface">Nomor Sertifikat:</strong> ID13110001892019</div>
<div><strong class="text-on-surface">Auditor Halal:</strong> Tim Pemeriksa LPPOM MUI Sumatera Barat</div>
<div><strong class="text-on-surface">Bahan Baku:</strong> Cabai Lokal Alahan Panjang, Minyak Sawit Terakreditasi, Singkong Bukittinggi</div>
<div><strong class="text-on-surface">Masa Berlaku:</strong> 14 November 2027</div>
</div>
</div>
</div>
<div class="modal-content-panel hidden flex flex-col gap-space-md" id="tab-outlet">
<div class="grid grid-cols-1 md:grid-cols-2 gap-space-md">
<div class="flex flex-col gap-space-xs">
<img class="w-full h-44 rounded-xl object-cover shadow-sm" data-alt="Clean and hygienic modern kitchen production space of a traditional Minang chili cracker factory, stainless steel fryers, organized packaging counters, neat tile walls." src="https://lh3.googleusercontent.com/aida-public/AB6AXuC3eWM1eEVhdmcyY1eP4p7XfTDj2ku0LWAKb_oNa1MvbxWbK6hSkGvwt4-jym18E5rHbuXREiSzF2sN7Yy-WedEujJeWCZUmPG7BA2NeTiGeBa1YJB9LYrielNSpBhBUmPkL73dUjnfrifX4WDUJFZ0Ji8HHoIt40s3Ih3DzTIeeXwyqIk40GsIjrcZiVCX2hdOU-IBGNXx8vygVuI9_QzSyrNUZY9mt3ygflesAxUgo4VGK7Ol_hDlTA"/>
<span class="font-label-md text-label-md text-on-surface font-semibold">Area Dapur &amp; Penggorengan Higienis (Standar Dinkes)</span>
</div>
<div class="flex flex-col gap-space-xs">
<img class="w-full h-44 rounded-xl object-cover shadow-sm" data-alt="Welcoming and organized retail front showroom of a souvenir food store in Padang, displaying neatly stacked boxes of crackers, polite service staff behind counter, clean Minangkabau aesthetic." src="https://lh3.googleusercontent.com/aida-public/AB6AXuDzVhOJ5lwJavvXfzpWP_fp3ujNiteR7EdPYnkXEr1i-pIL-LLO1li1SAGn7EdvDhIJdNMXd4r-pFfI-kSKmmVebhpTh03Ux7rospd9HFiiELE_YRDQ7yYKlH5jt_KUtYCUKYRXa7iCV7d_UzAELkvNB_626AGN-qdDGa4-vN2zeHwuzRSt3SRj4Gdnno5vjFbas5sYDnbY_b2j7dnj6y5nwMdliojC9mfnlQ5B90ComOeyablEOPZzrA"/>
<span class="font-label-md text-label-md text-on-surface font-semibold">Etalase Toko Utama &amp; Ruang Layanan Konsumen</span>
</div>
</div>
</div>
</div>
<!-- Modal Footer -->
<div class="bg-surface-container-low px-space-lg py-space-sm flex items-center justify-between">
<span class="font-body-sm text-body-sm text-on-surface-variant flex items-center gap-1">
<span class="material-symbols-outlined text-[16px] text-secondary">security</span>
          Diinspeksi oleh Diskominfo Padang Smart City
        </span>
<div class="flex items-center gap-space-sm">
<button class="px-space-md py-2 rounded-lg bg-surface-container hover:bg-surface-container-high text-on-surface font-label-md text-label-md font-semibold transition-colors" onclick="closeDocModal()" type="button">
            Tutup Pratinjau
          </button>
<button class="px-space-md py-2 rounded-lg bg-primary text-on-primary hover:bg-primary-container font-label-md text-label-md font-bold transition-colors shadow-sm" onclick="approveFromModal()" type="button">
            Setujui Permohonan Ini
          </button>
</div>
</div>
</div>
</div>
<!-- Notification Toast Simulation -->
<div class="fixed bottom-6 right-6 z-50 bg-inverse-surface text-inverse-on-surface px-space-md py-space-sm rounded-xl shadow-xl hidden flex items-center gap-space-sm transition-all transform duration-300" id="toast-notif">
<span class="material-symbols-outlined text-[20px] text-secondary-container" id="toast-icon">check_circle</span>
<span class="font-body-sm text-body-sm" id="toast-message">Operasi berhasil dilakukan.</span>
</div>
</div>
<script>
  let currentActiveVendorKey = 'shirley';

  const vendorDataMap = {
    shirley: {
      name: 'Kripik Balado Shirley',
      owner: 'Shirley Wijaya • NIK: 137101******0004',
      address: 'Jl. Gereja No. 34, Padang Barat',
      score: '98 / 100',
      barWidth: '98%',
      statusText: 'Siap Rilis Akun',
      initials: 'SB'
    },
    soto: {
      name: 'Soto Simpang Minang Baru',
      owner: 'Zulhamdi • NIK: 137106******0012',
      address: 'Jl. Bypass KM 7, Kuranji',
      score: '74 / 100',
      barWidth: '74%',
      statusText: 'Perlu Dokumen Halal',
      initials: 'SM'
    },
    homestay: {
      name: 'Homestay Rumah Gadang Muaro',
      owner: 'Bundo Erawati • NIK: 137102******0008',
      address: 'Kawasan Kota Tua Muaro, Padang Selatan',
      score: '96 / 100',
      barWidth: '96%',
      statusText: 'Terverifikasi Dispar',
      initials: 'HM'
    },
    kafe: {
      name: 'Kafe Kopi Batang Arau Vintage',
      owner: 'Dimas Pratama • NIK: 137103******0019',
      address: 'Jl. Batang Arau No. 12, Padang Selatan',
      score: '88 / 100',
      barWidth: '88%',
      statusText: 'Jadwal Tim Dinkes',
      initials: 'KB'
    }
  };

  function selectVendor(key) {
    currentActiveVendorKey = key;
    const v = vendorDataMap[key];
    if (!v) return;

    document.getElementById('dossier-title').textContent = v.name;
    document.getElementById('dossier-owner').textContent = v.owner;
    document.getElementById('dossier-address').textContent = v.address;
    document.getElementById('dossier-score').textContent = v.score;
    document.getElementById('dossier-bar').style.width = v.barWidth;
    document.getElementById('dossier-status-pill').textContent = v.statusText;
    document.getElementById('dossier-avatar').textContent = v.initials;
    document.getElementById('modal-vendor-name').textContent = v.name + ' — Berkas Legalitas';
  }

  function previewVendor(key) {
    selectVendor(key);
    const modal = document.getElementById('doc-modal');
    modal.classList.remove('hidden');
  }

  function previewSingleDoc(docType) {
    const modal = document.getElementById('doc-modal');
    modal.classList.remove('hidden');
    if (docType === 'nib') showModalSubTab('tab-nib');
    else if (docType === 'halal') showModalSubTab('tab-halal');
    else if (docType === 'dinkes') showModalSubTab('tab-ktp');
    else if (docType === 'outlet') showModalSubTab('tab-outlet');
  }

  function closeDocModal() {
    document.getElementById('doc-modal').classList.add('hidden');
  }

  function showModalSubTab(tabId) {
    document.querySelectorAll('.modal-content-panel').forEach(p => p.classList.add('hidden'));
    document.querySelectorAll('.modal-subtab').forEach(b => {
      b.classList.remove('bg-surface-container-lowest', 'text-primary', 'font-bold', 'shadow-sm');
      b.classList.add('text-on-surface-variant');
    });

    const activeContent = document.getElementById(tabId);
    if (activeContent) activeContent.classList.remove('hidden');

    if (event && event.currentTarget) {
      event.currentTarget.classList.add('bg-surface-container-lowest', 'text-primary', 'font-bold', 'shadow-sm');
      event.currentTarget.classList.remove('text-on-surface-variant');
    }
  }

  function showToast(message, icon = 'check_circle') {
    const toast = document.getElementById('toast-notif');
    document.getElementById('toast-message').textContent = message;
    document.getElementById('toast-icon').textContent = icon;
    toast.classList.remove('hidden');
    setTimeout(() => {
      toast.classList.add('hidden');
    }, 3800);
  }

  function approveVendor(name) {
    showToast(`Akun mitra "${name}" berhasil disetujui! Kredensial telah dikirimkan ke email terdaftar.`);
  }

  function approveCurrentVendor() {
    const v = vendorDataMap[currentActiveVendorKey];
    approveVendor(v.name);
  }

  function approveFromModal() {
    closeDocModal();
    approveCurrentVendor();
  }

  function rejectVendor(name) {
    showToast(`Permohonan "${name}" ditandai Ditolak. Surat penolakan resmi diterbitkan.`, 'cancel');
  }

  function rejectCurrentVendor() {
    const v = vendorDataMap[currentActiveVendorKey];
    rejectVendor(v.name);
  }

  function sendNotification(ownerName) {
    showToast(`Notifikasi SMS & WhatsApp revisi berhasil dikirim ke nomor kontak ${ownerName}.`, 'send');
  }

  function requestDocumentCorrection() {
    showToast(`Formulir revisi kelengkapan dokumen telah dikirimkan ke mitra.`, 'edit');
  }

  // Tab Switching Micro-interaction for top status tabs
  document.querySelectorAll('.tab-btn').forEach(btn => {
    btn.addEventListener('click', function() {
      document.querySelectorAll('.tab-btn').forEach(b => {
        b.classList.remove('bg-primary', 'text-on-primary', 'shadow-sm');
        b.classList.add('text-on-surface-variant');
      });
      this.classList.remove('text-on-surface-variant');
      this.classList.add('bg-primary', 'text-on-primary', 'shadow-sm');
      showToast(`Memfilter daftar: ${this.querySelector('span:nth-child(2)').textContent}`);
    });
  });
</script></main></div></body></html>
    <div class="mt-6">
        {{ $mitras->links() }}
    </div>
@endsection
