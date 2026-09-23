@extends('layouts.dashboard')

@section('title', 'Ringkasan Eksekutif — Smart City Command Center')

@section('content')
    <div class="mb-6">
        <h1 class="font-jakarta font-bold text-[24px]">Ringkasan Eksekutif</h1>
        <p class="text-[#64748B] text-sm mt-1">Pantauan operasional kota secara real-time.</p>
    </div>
<style>@layer base{html,body{margin:0;padding:0;}body{overscroll-behavior:none;}main>:first-child{margin-top:0!important;}main>:last-child{margin-bottom:0!important;}}::-webkit-scrollbar{display:none;}</style><link href="https://fonts.googleapis.com" rel="preconnect"/><link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/><link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&amp;family=Plus+Jakarta+Sans:wght@500;600;700;800&amp;display=swap" rel="stylesheet"/><link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/><script src="https://cdn.tailwindcss.com"></script><script id="tailwind-config">tailwind.config={darkMode:"class",theme:{extend:{colors:{"on-secondary-container":"#715300","on-primary-fixed-variant":"#881c24","on-secondary":"#ffffff","primary-fixed":"#ffdad8","surface-container":"#eeeeeb","on-primary-fixed":"#410007","surface-container-highest":"#e2e3e0","tertiary-fixed":"#e1e2e6","secondary-fixed":"#ffdfa0","on-tertiary-container":"#b6b8bc","on-surface-variant":"#574140","tertiary-fixed-dim":"#c5c6ca","secondary-container":"#ffc641","tertiary-container":"#46494c","surface-container-lowest":"#ffffff","on-tertiary-fixed-variant":"#44474a","on-primary-container":"#ff9d9b","surface":"#f9f9f6","outline-variant":"#debfbe","inverse-on-surface":"#f1f1ee","error-container":"#ffdad6","on-background":"#1a1c1b","primary":"#6b0212","on-secondary-fixed":"#261a00","inverse-surface":"#2f312f","on-tertiary-fixed":"#191c1f","on-error-container":"#93000a","inverse-primary":"#ffb3b1","surface-bright":"#f9f9f6","secondary":"#795900","surface-dim":"#dadad7","tertiary":"#303336","primary-container":"#8b1e26","surface-container-high":"#e8e8e5","on-primary":"#ffffff","on-error":"#ffffff","background":"#f9f9f6","surface-variant":"#e2e3e0","outline":"#8b7170","on-surface":"#1a1c1b","primary-fixed-dim":"#ffb3b1","surface-tint":"#a93539","surface-container-low":"#f4f4f1","error":"#ba1a1a","on-tertiary":"#ffffff","secondary-fixed-dim":"#f6be39","on-secondary-fixed-variant":"#5c4300"},borderRadius:{DEFAULT:"0.25rem",lg:"0.5rem",xl:"0.75rem",full:"9999px"},spacing:{"space-xl":"2.5rem","space-lg":"1.5rem","space-md":"1rem","gutter-mobile":"1rem",margin:"2rem","space-xs":"0.25rem","space-sm":"0.5rem","margin-mobile":"1rem",gutter:"1.5rem"},fontFamily:{"label-md":["Plus Jakarta Sans"],"body-sm":["Inter"],"headline-xl":["Plus Jakarta Sans"],"headline-xl-mobile":["Plus Jakarta Sans"],"body-md":["Inter"],"headline-lg-mobile":["Plus Jakarta Sans"],"display-hero-mobile":["Plus Jakarta Sans"],"body-lg":["Inter"],"display-hero":["Plus Jakarta Sans"],"title-md":["Plus Jakarta Sans"],"headline-md":["Plus Jakarta Sans"],"headline-sm":["Plus Jakarta Sans"],"headline-lg":["Plus Jakarta Sans"],"label-caps":["Plus Jakarta Sans"],"label-lg":["Plus Jakarta Sans"]},fontSize:{"label-md":["12px",{lineHeight:"16px",fontWeight:"600"}],"body-sm":["13px",{lineHeight:"20px",fontWeight:"400"}],"headline-xl":["40px",{lineHeight:"48px",fontWeight:"700"}],"headline-xl-mobile":["30px",{lineHeight:"38px",fontWeight:"700"}],"body-md":["15px",{lineHeight:"24px",fontWeight:"400"}],"headline-lg-mobile":["24px",{lineHeight:"32px",fontWeight:"700"}],"display-hero-mobile":["36px",{lineHeight:"44px",fontWeight:"800"}],"body-lg":["18px",{lineHeight:"28px",fontWeight:"400"}],"display-hero":["56px",{lineHeight:"64px",fontWeight:"800"}],"title-md":["16px",{lineHeight:"24px",fontWeight:"600"}],"headline-md":["24px",{lineHeight:"32px",fontWeight:"600"}],"headline-sm":["20px",{lineHeight:"28px",fontWeight:"600"}],"headline-lg":["32px",{lineHeight:"40px",fontWeight:"700"}],"label-caps":["11px",{lineHeight:"16px",fontWeight:"700"}],"label-lg":["14px",{lineHeight:"20px",fontWeight:"600"}]}}}};</script></head><body class="bg-surface font-body-md text-on-surface"><aside class="fixed left-0 top-0 h-full w-72 bg-surface-container-lowest z-50 flex flex-col justify-between shadow-[0_1px_8px_rgba(0,0,0,0.04)]"><div class="flex flex-col"><div class="px-space-lg pt-space-lg pb-space-md flex items-center gap-space-sm"><img alt="Modern minimalist geometric logo for RuangPadang with stylized Minangkabau Gonjong curved roofs and clean typography. Brand logo. - Primary color: #8b1e26
- Font: plusJakartaSans
- Mode: light
- Roundness: rounded-md
" class="h-8 w-auto object-contain" src="https://lh3.googleusercontent.com/aida/AEtjO1UBYkcSAvwhjZ7hUlgTc_KhtakFeQaI9osnIT_r7-Hwogm-wcSuwXL865KJESxFPRX2j9Q0GMsYna5s10Zq1MhbhkeFDkt88CPD4nUy_gRRDvDAmv4VLHTJfoYkoAr4kCxCMjd5b1ElRwT-sV7gx2FBthvrhEe-NjabPPAN4-T0OMxNGjonPnVZwDyH78F6rOPZp9ur_0I8v2ncH4VRq1FqqY98JixLXMFtOAtR6k7cNQzK0iRzLSTabF6E"/><div class="flex flex-col min-w-0"><div class="flex items-center gap-space-xs"><span class="font-title-md text-title-md text-primary tracking-tight truncate">RuangPadang</span><span class="px-1.5 py-0.5 rounded bg-primary-container text-on-primary font-label-caps text-[10px] tracking-wider uppercase">V2.4</span></div><span class="font-label-caps text-label-caps text-on-surface-variant tracking-wider uppercase truncate">DISKOMINFO • SUPER ADMIN</span></div></div><div class="px-space-md py-space-xs"><div class="px-space-sm py-1.5 bg-surface-container-low rounded-lg flex items-center justify-between"><span class="font-label-caps text-label-caps text-on-surface-variant uppercase">Wilayah Operasional</span><span class="font-label-caps text-label-caps text-secondary font-semibold">Kota Padang</span></div></div><nav class="flex flex-col gap-1 px-space-md py-space-sm" data-active-classes="bg-primary-container text-on-primary font-title-md shadow-sm rounded-lg"><a aria-current="page" class="group flex items-center justify-between px-space-md py-2.5 transition-all bg-primary-container text-on-primary font-title-md shadow-sm rounded-lg" data-path="ringkasan-kota" href="#"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-[20px]">dashboard</span><span class="font-label-lg text-label-lg">Ringkasan Kota</span></div><span class="material-symbols-outlined text-[16px] opacity-0 group-hover:opacity-100 transition-opacity">chevron_right</span></a><a class="group flex items-center justify-between px-space-md py-2.5 rounded-lg text-on-surface-variant hover:bg-surface-container hover:text-on-surface transition-all" data-path="pengaduan-sp4n" href="#"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-[20px]">campaign</span><span class="font-label-lg text-label-lg">Pengaduan SP4N</span></div><span class="px-2 py-0.5 rounded-full bg-error-container text-on-error-container font-label-caps text-label-caps">5 Baru</span></a><a class="group flex items-center justify-between px-space-md py-2.5 rounded-lg text-on-surface-variant hover:bg-surface-container hover:text-on-surface transition-all" data-path="kurasi-destinasi" href="#"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-[20px]">travel_explore</span><span class="font-label-lg text-label-lg">Kurasi Destinasi</span></div><span class="material-symbols-outlined text-[16px] opacity-0 group-hover:opacity-100 transition-opacity">chevron_right</span></a><a class="group flex items-center justify-between px-space-md py-2.5 rounded-lg text-on-surface-variant hover:bg-surface-container hover:text-on-surface transition-all" data-path="event-e-tiket" href="#"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-[20px]">confirmation_number</span><span class="font-label-lg text-label-lg">Event &amp; E-Tiket</span></div><span class="material-symbols-outlined text-[16px] opacity-0 group-hover:opacity-100 transition-opacity">chevron_right</span></a><a class="group flex items-center justify-between px-space-md py-2.5 rounded-lg text-on-surface-variant hover:bg-surface-container hover:text-on-surface transition-all" data-path="umkm-kuliner" href="#"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-[20px]">storefront</span><span class="font-label-lg text-label-lg">UMKM &amp; Kuliner</span></div><span class="px-2 py-0.5 rounded-full bg-secondary-container text-on-secondary-container font-label-caps text-label-caps font-bold">3 Pending</span></a><a class="group flex items-center justify-between px-space-md py-2.5 rounded-lg text-on-surface-variant hover:bg-surface-container hover:text-on-surface transition-all" data-path="direktori-opd" href="#"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-[20px]">account_balance</span><span class="font-label-lg text-label-lg">Direktori OPD</span></div><span class="material-symbols-outlined text-[16px] opacity-0 group-hover:opacity-100 transition-opacity">chevron_right</span></a><a class="group flex items-center justify-between px-space-md py-2.5 rounded-lg text-on-surface-variant hover:bg-surface-container hover:text-on-surface transition-all" data-path="pengaturan-audit" href="#"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-[20px]">admin_panel_settings</span><span class="font-label-lg text-label-lg">Pengaturan &amp; Audit</span></div><span class="material-symbols-outlined text-[16px] opacity-0 group-hover:opacity-100 transition-opacity">chevron_right</span></a></nav></div><div class="p-space-md"><div class="p-space-md bg-surface-container-low rounded-xl flex flex-col gap-space-xs shadow-[0_1px_4px_rgba(0,0,0,0.02)]"><div class="flex items-center justify-between"><div class="flex items-center gap-space-xs"><span class="relative flex h-2.5 w-2.5"><span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-secondary opacity-75"></span><span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-secondary"></span></span><span class="font-title-md text-title-md text-on-surface font-semibold">Smart City 112</span></div><span class="font-label-caps text-label-caps px-2 py-0.5 rounded-full bg-surface-container text-on-surface-variant font-bold">Normal</span></div><p class="font-body-sm text-body-sm text-on-surface-variant mt-1">Uptime Node: <span class="font-semibold text-on-surface">99.98%</span></p><div class="flex items-center gap-space-xs mt-1 text-on-surface-variant"><span class="material-symbols-outlined text-[14px]">router</span><span class="font-label-caps text-[10px] uppercase tracking-wide">Fiber Optik Command Center</span></div></div></div></aside><div class="pl-72"><header class="fixed top-0 left-72 right-0 h-16 bg-surface/85 backdrop-blur-xl z-40 shadow-[0_1px_8px_rgba(0,0,0,0.04)]"><div class="h-16 w-full px-space-lg flex items-center justify-between gap-space-lg"><div class="flex items-center gap-space-md flex-1 max-w-2xl"><img alt="Modern minimalist geometric logo for RuangPadang with stylized Minangkabau Gonjong curved roofs and clean typography. Brand logo. - Primary color: #8b1e26
- Font: plusJakartaSans
- Mode: light
- Roundness: rounded-md
" class="h-7 w-auto object-contain hidden" src="https://lh3.googleusercontent.com/aida/AEtjO1UBYkcSAvwhjZ7hUlgTc_KhtakFeQaI9osnIT_r7-Hwogm-wcSuwXL865KJESxFPRX2j9Q0GMsYna5s10Zq1MhbhkeFDkt88CPD4nUy_gRRDvDAmv4VLHTJfoYkoAr4kCxCMjd5b1ElRwT-sV7gx2FBthvrhEe-NjabPPAN4-T0OMxNGjonPnVZwDyH78F6rOPZp9ur_0I8v2ncH4VRq1FqqY98JixLXMFtOAtR6k7cNQzK0iRzLSTabF6E"/><div class="relative w-full"><span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-outline text-[20px]">search</span><input class="w-full h-10 pl-10 pr-4 bg-surface-container-lowest rounded-lg font-body-sm text-body-sm text-on-surface placeholder:text-outline focus:outline-none focus:ring-2 focus:ring-primary/20 shadow-[0_1px_3px_rgba(0,0,0,0.02)] transition-all" placeholder="Cari tiket aduan, destinasi, NIK pemohon, atau vendor..." type="text"/></div></div><div class="flex items-center gap-space-md"><div class="hidden sm:flex items-center gap-1.5 px-3 py-1.5 bg-surface-container-low rounded-full"><span class="material-symbols-outlined text-[16px] text-secondary">share_location</span><span class="font-label-caps text-label-caps text-on-surface font-bold uppercase">GIS Aktif</span><span class="h-1.5 w-1.5 rounded-full bg-secondary-fixed-dim"></span></div><button class="inline-flex items-center gap-space-xs px-3.5 py-2 bg-primary-container text-on-primary font-label-lg text-label-lg rounded-lg shadow-sm hover:opacity-95 transition-all" type="button"><span class="material-symbols-outlined text-[18px]">add_circle</span><span>+ Buat Agenda</span></button><button class="relative p-2 text-on-surface-variant hover:text-on-surface hover:bg-surface-container rounded-lg transition-colors" type="button"><span class="material-symbols-outlined text-[22px]">notifications</span><span class="absolute top-1.5 right-1.5 h-2 w-2 rounded-full bg-primary"></span></button><div class="flex items-center gap-space-sm pl-space-xs"><div class="w-8 h-8 rounded-full bg-primary flex items-center justify-center text-on-primary"><span class="material-symbols-outlined text-on-primary text-[18px]">person</span></div><div class="hidden md:flex flex-col items-start"><span class="font-label-md text-label-md text-on-surface leading-tight">Admin Utama</span><span class="font-label-caps text-[10px] text-on-surface-variant uppercase">Super Admin Pemkot</span></div><span class="material-symbols-outlined text-on-surface-variant text-[18px]">expand_more</span></div></div></div></header><main class="w-full pt-16 bg-surface"><div class="flex flex-col w-full">
<!-- Content Area Wrapper -->
<div class="p-space-lg max-w-[1560px] mx-auto w-full space-y-space-lg">
<!-- Breadcrumb & Top Bar -->
<div class="flex flex-col md:flex-row md:items-center justify-between gap-space-sm pb-space-xs">
<div class="flex items-center gap-space-xs text-on-surface-variant font-label-md text-label-md">
<span>Super Admin</span>
<span class="material-symbols-outlined text-[16px]">chevron_right</span>
<span>Pusat Kendali Smart City</span>
<span class="material-symbols-outlined text-[16px]">chevron_right</span>
<span class="text-primary font-bold">Ringkasan Eksekutif Kota</span>
</div>
<div class="flex items-center gap-space-sm">
<span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-surface-container-high text-on-surface font-label-caps text-label-caps">
<span class="h-2 w-2 rounded-full bg-secondary animate-pulse"></span>
          Sinkronisasi Terakhir: 17:42:09 WIB
        </span>
</div>
</div>
<!-- Page Header Panel -->
<div class="bg-surface-container-lowest rounded-xl p-space-lg shadow-sm flex flex-col xl:flex-row items-start xl:items-center justify-between gap-space-lg">
<div class="space-y-space-xs max-w-4xl">
<div class="flex items-center gap-space-sm flex-wrap">
<span class="px-2.5 py-0.5 rounded bg-primary-container text-on-primary font-label-caps text-label-caps uppercase tracking-wider">
            Command Center Padang Siaga
          </span>
<span class="px-2.5 py-0.5 rounded bg-surface-container text-on-surface-variant font-label-caps text-label-caps">
            Mode Eksekutif VIP
          </span>
</div>
<h1 class="font-headline-lg text-headline-lg text-on-surface tracking-tight">
          Pusat Kendali Terpadu &amp; Ringkasan Eksekutif Kota Padang
        </h1>
<p class="font-body-md text-body-md text-on-surface-variant">
          Monitoring real-time aktivitas wisatawan, perputaran ekonomi kuliner daerah, efektivitas respon aduan warga, dan performa layanan lintas 11 kecamatan.
        </p>
</div>
<div class="flex flex-wrap sm:flex-nowrap items-center gap-space-sm w-full xl:w-auto shrink-0">
<button class="flex-1 sm:flex-none inline-flex items-center justify-center gap-space-xs px-4 py-2.5 rounded-lg bg-surface-container hover:bg-surface-container-high text-on-surface font-label-lg text-label-lg transition-all shadow-sm" type="button">
<span class="material-symbols-outlined text-[20px] text-primary">picture_as_pdf</span>
<span>Unduh Rekap Eksekutif (PDF)</span>
</button>
<button class="flex-1 sm:flex-none inline-flex items-center justify-center gap-space-xs px-4 py-2.5 rounded-lg bg-primary text-on-primary hover:bg-primary-container font-label-lg text-label-lg transition-all shadow-md" type="button">
<span class="material-symbols-outlined text-[20px]">send_to_mobile</span>
<span>Kirim Laporan ke Walikota (WA Bot)</span>
</button>
</div>
</div>
<!-- 5 Top Metric KPI Cards -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-space-md">
<!-- KPI 1 -->
<div class="bg-surface-container-lowest p-space-md rounded-xl shadow-sm flex flex-col justify-between">
<div class="flex items-center justify-between">
<span class="font-label-caps text-label-caps uppercase tracking-wide text-on-surface-variant">Wisatawan Aktif</span>
<div class="w-8 h-8 rounded-lg bg-primary-fixed flex items-center justify-center text-primary">
<span class="material-symbols-outlined text-[18px]">groups</span>
</div>
</div>
<div class="my-space-sm">
<div class="font-headline-md text-headline-md text-on-surface font-bold">48.250 <span class="text-sm font-normal text-on-surface-variant">Jiwa</span></div>
<div class="flex items-center gap-1 mt-1 text-[#15803D] font-label-md text-label-md">
<span class="material-symbols-outlined text-[16px]">trending_up</span>
<span>+12.4%</span>
<span class="text-on-surface-variant font-normal">vs akhir pekan lalu</span>
</div>
</div>
<div class="pt-space-xs bg-surface-container-low px-2.5 py-1.5 rounded-lg flex justify-between items-center font-label-caps text-label-caps">
<span class="text-on-surface-variant">Dom: <strong class="text-on-surface">68%</strong></span>
<span class="text-on-surface-variant">Mancanegara: <strong class="text-primary font-bold">32%</strong></span>
</div>
</div>
<!-- KPI 2 -->
<div class="bg-surface-container-lowest p-space-md rounded-xl shadow-sm flex flex-col justify-between">
<div class="flex items-center justify-between">
<span class="font-label-caps text-label-caps uppercase tracking-wide text-on-surface-variant">Ekonomi &amp; PB1</span>
<div class="w-8 h-8 rounded-lg bg-secondary-fixed flex items-center justify-center text-on-secondary-fixed">
<span class="material-symbols-outlined text-[18px]">payments</span>
</div>
</div>
<div class="my-space-sm">
<div class="font-headline-md text-headline-md text-on-surface font-bold">Rp 4,12 <span class="text-sm font-normal text-on-surface-variant">Milyar</span></div>
<div class="flex items-center gap-1 mt-1 text-secondary font-label-md text-label-md">
<span class="material-symbols-outlined text-[16px]">query_stats</span>
<span>Realisasi Bulanan</span>
</div>
</div>
<div class="pt-space-xs bg-surface-container-low px-2.5 py-1.5 rounded-lg flex items-center justify-between font-label-caps text-label-caps">
<span class="text-on-surface-variant truncate">Sektor Kuliner &amp; Retribusi</span>
<span class="font-bold text-on-surface">84.2%</span>
</div>
</div>
<!-- KPI 3 -->
<div class="bg-surface-container-lowest p-space-md rounded-xl shadow-sm flex flex-col justify-between">
<div class="flex items-center justify-between">
<span class="font-label-caps text-label-caps uppercase tracking-wide text-on-surface-variant">Efektivitas SP4N</span>
<div class="w-8 h-8 rounded-lg bg-surface-container-high flex items-center justify-center text-on-surface">
<span class="material-symbols-outlined text-[18px]">mark_chat_read</span>
</div>
</div>
<div class="my-space-sm">
<div class="font-headline-md text-headline-md text-on-surface font-bold">92.4% <span class="text-xs font-semibold px-2 py-0.5 rounded bg-surface-container text-[#15803D]">Tepat Waktu</span></div>
<div class="flex items-center gap-1 mt-1 text-on-surface-variant font-body-sm text-body-sm">
<span>348 aduan masuk • 289 tuntas</span>
</div>
</div>
<div class="pt-space-xs bg-surface-container-low px-2.5 py-1.5 rounded-lg flex items-center justify-between font-label-caps text-label-caps">
<span class="text-on-surface-variant">Rata-rata Respon:</span>
<span class="font-bold text-on-surface">4.2 Jam</span>
</div>
</div>
<!-- KPI 4 -->
<div class="bg-surface-container-lowest p-space-md rounded-xl shadow-sm flex flex-col justify-between">
<div class="flex items-center justify-between">
<span class="font-label-caps text-label-caps uppercase tracking-wide text-on-surface-variant">Destinasi Ramai</span>
<div class="w-8 h-8 rounded-lg bg-primary-fixed flex items-center justify-center text-primary">
<span class="material-symbols-outlined text-[18px]">pin_drop</span>
</div>
</div>
<div class="my-space-sm">
<div class="font-headline-md text-headline-md text-on-surface font-bold">6 Titik <span class="text-sm font-normal text-on-surface-variant">Utama</span></div>
<div class="flex items-center gap-1 mt-1 text-on-surface-variant font-label-md text-label-md">
<span class="material-symbols-outlined text-[16px] text-secondary">check_circle</span>
<span>Status: Terkendali</span>
</div>
</div>
<div class="pt-space-xs bg-surface-container-low px-2.5 py-1.5 rounded-lg flex items-center justify-between font-label-caps text-label-caps">
<span class="text-on-surface-variant">Pantai Air Manis • Siti Nurbaya</span>
<span class="text-secondary font-bold">Padat Tertib</span>
</div>
</div>
<!-- KPI 5 -->
<div class="bg-surface-container-lowest p-space-md rounded-xl shadow-sm flex flex-col justify-between">
<div class="flex items-center justify-between">
<span class="font-label-caps text-label-caps uppercase tracking-wide text-on-surface-variant">Indeks Smart City</span>
<div class="w-8 h-8 rounded-lg bg-secondary-fixed flex items-center justify-center text-on-secondary-fixed">
<span class="material-symbols-outlined text-[18px]">speed</span>
</div>
</div>
<div class="my-space-sm">
<div class="font-headline-md text-headline-md text-on-surface font-bold">4.82 <span class="text-sm font-normal text-on-surface-variant">/ 5.0</span></div>
<div class="flex items-center gap-1 mt-1 text-[#15803D] font-label-md text-label-md">
<span class="material-symbols-outlined text-[16px]">sensors</span>
<span>Padang Siaga 112 Normal</span>
</div>
</div>
<div class="pt-space-xs bg-surface-container-low px-2.5 py-1.5 rounded-lg flex items-center justify-between font-label-caps text-label-caps">
<span class="text-on-surface-variant">FO Backbone Status</span>
<span class="font-bold text-[#15803D]">99.9% Up</span>
</div>
</div>
</div>
<!-- Main Two-Column Layout (2/3 vs 1/3) -->
<div class="grid grid-cols-1 lg:grid-cols-12 gap-space-lg items-start">
<!-- LEFT COLUMN: 8 Cols (2/3 width) -->
<div class="lg:col-span-8 space-y-space-lg">
<!-- 1. Peta Situasi GIS & Sebaran Kepadatan -->
<div class="bg-surface-container-lowest rounded-xl shadow-sm p-space-lg">
<div class="flex flex-col md:flex-row md:items-center justify-between gap-space-sm pb-space-md">
<div>
<div class="flex items-center gap-space-xs">
<span class="h-3 w-3 rounded-full bg-primary animate-ping"></span>
<h2 class="font-headline-sm text-headline-sm text-on-surface">Peta Situasi GIS &amp; Sebaran Kepadatan Real-Time</h2>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-0.5">
                Pemantauan pergerakan wisatawan, konsentrasi kerumunan, dan infrastruktur operasional terintegrasi.
              </p>
</div>
<!-- Layer Toggles -->
<div class="flex flex-wrap items-center gap-1.5">
<button class="inline-flex items-center gap-1 px-3 py-1.5 rounded-full bg-primary text-on-primary font-label-caps text-label-caps">
<span class="material-symbols-outlined text-[14px]">videocam</span>
<span>CCTV (48)</span>
</button>
<button class="inline-flex items-center gap-1 px-3 py-1.5 rounded-full bg-surface-container text-on-surface-variant hover:bg-surface-container-high font-label-caps text-label-caps">
<span class="material-symbols-outlined text-[14px]">shield</span>
<span>Satpol PP (12)</span>
</button>
<button class="inline-flex items-center gap-1 px-3 py-1.5 rounded-full bg-surface-container text-on-surface-variant hover:bg-surface-container-high font-label-caps text-label-caps">
<span class="material-symbols-outlined text-[14px]">medical_services</span>
<span>Dinkes (6)</span>
</button>
<button class="inline-flex items-center gap-1 px-3 py-1.5 rounded-full bg-surface-container text-on-surface-variant hover:bg-surface-container-high font-label-caps text-label-caps">
<span class="material-symbols-outlined text-[14px]">local_parking</span>
<span>Parkir (22)</span>
</button>
</div>
</div>
<!-- Visual Map Interface Container -->
<div class="relative w-full h-[420px] rounded-xl overflow-hidden bg-surface-container-low shadow-inner">
<!-- Simulated GIS Map Graphic (SVG Coastal vector layout of Kota Padang) -->
<svg class="w-full h-full object-cover" fill="none" viewbox="0 0 900 500" xmlns="http://www.w3.org/2000/svg">
<!-- Sea Background -->
<rect fill="#e2e8f0" height="500" width="900"></rect>
<!-- Coastal Contour / Landmass of Kota Padang -->
<path d="M260,0 C290,90 230,160 210,220 C180,310 260,370 280,500 L900,500 L900,0 Z" fill="#eeeeeb"></path>
<!-- Batang Arau River Estuary -->
<path d="M210,220 Q320,240 440,230 T680,260" fill="none" stroke="#94a3b8" stroke-linecap="round" stroke-width="14"></path>
<path d="M210,220 Q320,240 440,230 T680,260" fill="none" stroke="#cbd5e1" stroke-linecap="round" stroke-width="8"></path>
<!-- Bypass & Major Arteries -->
<path d="M380,0 L420,180 L520,380 L620,500" fill="none" stroke="#ffffff" stroke-dasharray="4 2" stroke-width="6"></path>
<path d="M220,120 L380,180 L440,230 L320,400" fill="none" stroke="#ffffff" stroke-width="4"></path>
<!-- Hill Contour (Bukit Gado-Gado / Aia Manih) -->
<path d="M210,340 C240,320 280,330 300,380 C320,430 260,480 240,480 Z" fill="#e2e3e0"></path>
<!-- Indian Ocean Typography Watermark -->
<text fill="#94a3b8" font-family="Plus Jakarta Sans" font-size="20" font-weight="700" letter-spacing="4" x="50" y="440">SAMUDERA HINDIA</text>
<text fill="#64748b" font-family="Inter" font-size="12" x="50" y="465">Perairan Pesisir Barat Sumatera Barat</text>
<!-- Radar Scan Effect -->
<circle cx="210" cy="220" fill="none" r="160" stroke="#8b1e26" stroke-opacity="0.15" stroke-width="1"></circle>
<circle cx="210" cy="220" fill="none" r="110" stroke="#8b1e26" stroke-opacity="0.2" stroke-width="1"></circle>
<!-- Heatmap Hotspot 1: Taplau Pantai Padang -->
<circle cx="230" cy="110" fill="#8b1e26" fill-opacity="0.25" r="42"></circle>
<circle cx="230" cy="110" fill="#8b1e26" fill-opacity="0.6" r="18"></circle>
<!-- Heatmap Hotspot 2: Muaro Batang Arau & Jembatan Siti Nurbaya -->
<circle cx="240" cy="230" fill="#ffc641" fill-opacity="0.35" r="38"></circle>
<circle cx="240" cy="230" fill="#795900" fill-opacity="0.7" r="16"></circle>
<!-- Heatmap Hotspot 3: Pantai Air Manis (Batu Malin Kundang) -->
<circle cx="250" cy="380" fill="#8b1e26" fill-opacity="0.2" r="34"></circle>
<circle cx="250" cy="380" fill="#8b1e26" fill-opacity="0.65" r="14"></circle>
<!-- Heatmap Hotspot 4: Kawasan Kota Tua & Pasar Gadang -->
<circle cx="340" cy="210" fill="#ffc641" fill-opacity="0.25" r="28"></circle>
<circle cx="340" cy="210" fill="#ffc641" fill-opacity="0.8" r="10"></circle>
</svg>
<!-- Interactive Marker 1: Taplau -->
<div class="absolute top-16 left-32 md:left-44 group cursor-pointer">
<div class="flex items-center gap-2 bg-surface-container-lowest/95 backdrop-blur-md px-3 py-1.5 rounded-lg shadow-md hover:scale-105 transition-transform">
<span class="w-2.5 h-2.5 rounded-full bg-primary animate-ping"></span>
<div>
<div class="font-label-md text-label-md text-on-surface">Taplau Pantai Padang</div>
<div class="font-label-caps text-[10px] text-primary font-bold">16.400 Pengunjung • Ramai</div>
</div>
</div>
</div>
<!-- Interactive Marker 2: Muaro Batang Arau -->
<div class="absolute top-[195px] left-36 md:left-52 group cursor-pointer">
<div class="flex items-center gap-2 bg-surface-container-lowest/95 backdrop-blur-md px-3 py-1.5 rounded-lg shadow-md hover:scale-105 transition-transform">
<span class="w-2.5 h-2.5 rounded-full bg-secondary"></span>
<div>
<div class="font-label-md text-label-md text-on-surface">Muaro Batang Arau</div>
<div class="font-label-caps text-[10px] text-secondary font-bold">14.200 Pengunjung • Ramai Tertib</div>
</div>
</div>
</div>
<!-- Interactive Marker 3: Pantai Air Manis -->
<div class="absolute top-[320px] left-40 md:left-56 group cursor-pointer">
<div class="flex items-center gap-2 bg-surface-container-lowest/95 backdrop-blur-md px-3 py-1.5 rounded-lg shadow-md hover:scale-105 transition-transform">
<span class="w-2.5 h-2.5 rounded-full bg-primary"></span>
<div>
<div class="font-label-md text-label-md text-on-surface">Pantai Air Manis</div>
<div class="font-label-caps text-[10px] text-on-surface-variant font-medium">11.800 Pengunjung • Lancar</div>
</div>
</div>
</div>
<!-- Interactive Marker 4: Pasar Gadang / Kota Tua -->
<div class="absolute top-[165px] left-[260px] md:left-[360px] group cursor-pointer">
<div class="flex items-center gap-2 bg-surface-container-lowest/95 backdrop-blur-md px-3 py-1.5 rounded-lg shadow-md hover:scale-105 transition-transform">
<span class="w-2.5 h-2.5 rounded-full bg-secondary-container"></span>
<div>
<div class="font-label-md text-label-md text-on-surface">Pasar Gadang Kuliner</div>
<div class="font-label-caps text-[10px] text-secondary font-bold">5.850 Penikmat Kuliner</div>
</div>
</div>
</div>
<!-- Floating Mini Card: Weather & Sea Level Warning on Taplau -->
<div class="absolute bottom-4 right-4 bg-surface-container-lowest/95 backdrop-blur-md p-3 rounded-xl shadow-lg max-w-xs">
<div class="flex items-center gap-2 text-primary font-label-md text-label-md">
<span class="material-symbols-outlined text-[18px]">waves</span>
<span>Sensor Pasang Surut Taplau</span>
</div>
<p class="font-body-sm text-[11px] text-on-surface-variant mt-1">
                Ketinggian gelombang saat ini: <strong class="text-on-surface">0.85 m</strong> (Normal Terkendali). Kecepatan angin pesisir: <strong class="text-on-surface">14 knot</strong>.
              </p>
</div>
</div>
<!-- Micro Stats below Map -->
<div class="grid grid-cols-2 sm:grid-cols-4 gap-space-sm pt-space-md mt-space-md bg-surface-container-low p-space-sm rounded-lg">
<div class="flex flex-col">
<span class="font-label-caps text-label-caps text-on-surface-variant uppercase">Padang Barat</span>
<span class="font-title-md text-title-md text-on-surface font-bold">19.230 Jiwa</span>
<span class="font-label-caps text-[10px] text-[#15803D]">Kapasitas Wilayah 64%</span>
</div>
<div class="flex flex-col">
<span class="font-label-caps text-label-caps text-on-surface-variant uppercase">Padang Selatan</span>
<span class="font-title-md text-title-md text-on-surface font-bold">15.820 Jiwa</span>
<span class="font-label-caps text-[10px] text-[#15803D]">Kapasitas Wilayah 58%</span>
</div>
<div class="flex flex-col">
<span class="font-label-caps text-label-caps text-on-surface-variant uppercase">Padang Utara</span>
<span class="font-title-md text-title-md text-on-surface font-bold">8.110 Jiwa</span>
<span class="font-label-caps text-[10px] text-[#15803D]">Kapasitas Wilayah 41%</span>
</div>
<div class="flex flex-col">
<span class="font-label-caps text-label-caps text-on-surface-variant uppercase">Koto Tangah</span>
<span class="font-title-md text-title-md text-on-surface font-bold">5.090 Jiwa</span>
<span class="font-label-caps text-[10px] text-[#15803D]">Kapasitas Wilayah 32%</span>
</div>
</div>
</div>
<!-- 2. Tren Kunjungan Wisatawan & Penerimaan Harian (7 Hari Terakhir) -->
<div class="bg-surface-container-lowest rounded-xl shadow-sm p-space-lg">
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-space-sm mb-space-md">
<div>
<h2 class="font-headline-sm text-headline-sm text-on-surface">Tren Kunjungan Wisatawan &amp; Penerimaan Harian</h2>
<p class="font-body-sm text-body-sm text-on-surface-variant">Korelasi lonjakan mobilitas wisatawan terhadap transaksi QRIS &amp; PAD non-tunai (7 Hari Terakhir).</p>
</div>
<div class="flex items-center gap-space-md text-xs">
<div class="flex items-center gap-1.5 font-label-caps text-label-caps text-on-surface">
<span class="h-3 w-3 rounded-sm bg-primary-container"></span>
<span>Wisatawan (Jiwa)</span>
</div>
<div class="flex items-center gap-1.5 font-label-caps text-label-caps text-secondary">
<span class="h-3 w-3 rounded-full bg-secondary"></span>
<span>Penerimaan (Juta Rp)</span>
</div>
</div>
</div>
<!-- High-End Responsive Inline SVG Combo Chart -->
<div class="w-full h-64 relative flex items-end pt-6 pb-6">
<svg class="w-full h-full" fill="none" preserveaspectratio="none" viewbox="0 0 700 200">
<!-- Grid Lines -->
<line stroke="#eeeeeb" stroke-width="1" x1="0" x2="700" y1="40" y2="40"></line>
<line stroke="#eeeeeb" stroke-width="1" x1="0" x2="700" y1="90" y2="90"></line>
<line stroke="#eeeeeb" stroke-width="1" x1="0" x2="700" y1="140" y2="140"></line>
<line stroke="#e2e3e0" stroke-width="1.5" x1="0" x2="700" y1="190" y2="190"></line>
<!-- Bars: Tourist volume (Deep Burgundy) -->
<!-- Sen -->
<rect class="hover:fill-primary transition-colors cursor-pointer" fill="#ffdad8" height="85" rx="4" width="40" x="30" y="105"></rect>
<!-- Sel -->
<rect class="hover:fill-primary transition-colors cursor-pointer" fill="#ffdad8" height="75" rx="4" width="40" x="130" y="115"></rect>
<!-- Rab -->
<rect class="hover:fill-primary transition-colors cursor-pointer" fill="#ffdad8" height="95" rx="4" width="40" x="230" y="95"></rect>
<!-- Kam -->
<rect class="hover:fill-primary transition-colors cursor-pointer" fill="#ffdad8" height="105" rx="4" width="40" x="330" y="85"></rect>
<!-- Jum -->
<rect class="hover:fill-primary transition-colors cursor-pointer" fill="#ffb3b1" height="130" rx="4" width="40" x="430" y="60"></rect>
<!-- Sab (Peak) -->
<rect class="hover:fill-primary-container transition-colors cursor-pointer" fill="#8b1e26" height="165" rx="4" width="40" x="530" y="25"></rect>
<!-- Min (Today) -->
<rect class="hover:fill-primary-container transition-colors cursor-pointer" fill="#8b1e26" height="158" rx="4" width="40" x="630" y="32"></rect>
<!-- Smooth Line Chart: Revenue Trend (Minang Gold) -->
<path d="M 50 135 L 150 140 L 250 115 L 350 100 L 450 70 L 550 35 L 650 42" fill="none" stroke="#795900" stroke-linecap="round" stroke-width="3"></path>
<!-- Dots on line -->
<circle cx="50" cy="135" fill="#ffc641" r="4" stroke="#795900" stroke-width="2"></circle>
<circle cx="150" cy="140" fill="#ffc641" r="4" stroke="#795900" stroke-width="2"></circle>
<circle cx="250" cy="115" fill="#ffc641" r="4" stroke="#795900" stroke-width="2"></circle>
<circle cx="350" cy="100" fill="#ffc641" r="4" stroke="#795900" stroke-width="2"></circle>
<circle cx="450" cy="70" fill="#ffc641" r="4" stroke="#795900" stroke-width="2"></circle>
<circle cx="550" cy="35" fill="#ffc641" r="5" stroke="#795900" stroke-width="2"></circle>
<circle cx="650" cy="42" fill="#ffc641" r="5" stroke="#795900" stroke-width="2"></circle>
</svg>
</div>
<!-- Chart X-Axis Labels -->
<div class="grid grid-cols-7 text-center font-label-caps text-label-caps text-on-surface-variant pt-2">
<div>Sen (24K • 410Jt)</div>
<div>Sel (21K • 380Jt)</div>
<div>Rab (27K • 490Jt)</div>
<div>Kam (31K • 540Jt)</div>
<div>Jum (39K • 690Jt)</div>
<div class="text-primary font-bold">Sab (52K • 860Jt)</div>
<div class="text-primary font-bold">Hari Ini (48K • 810Jt)</div>
</div>
</div>
<!-- 3. Feed Aktivitas Lintas Sektor Terkini (Real-time Audit Log) -->
<div class="bg-surface-container-lowest rounded-xl shadow-sm overflow-hidden">
<div class="p-space-lg pb-space-sm flex items-center justify-between">
<div>
<h2 class="font-headline-sm text-headline-sm text-on-surface">Log Aktivitas Lintas Sektor Terkini</h2>
<p class="font-body-sm text-body-sm text-on-surface-variant">Aliran data otomatis dari gerbang retribusi, gateway POS UMKM, dan kanal tiket SP4N-LAPOR.</p>
</div>
<button class="inline-flex items-center gap-1 font-label-md text-label-md text-primary hover:text-primary-container">
<span>Buka Log Lengkap</span>
<span class="material-symbols-outlined text-[16px]">arrow_forward</span>
</button>
</div>
<div class="overflow-x-auto">
<table class="w-full text-left font-body-sm text-body-sm">
<thead class="bg-surface-container-low text-on-surface-variant font-label-caps text-label-caps uppercase">
<tr>
<th class="py-3 px-space-md">Waktu</th>
<th class="py-3 px-space-md">Sektor &amp; Kanal</th>
<th class="py-3 px-space-md">Aktivitas &amp; Deskripsi Entitas</th>
<th class="py-3 px-space-md">Lokasi Wilayah</th>
<th class="py-3 px-space-md">Status Validasi</th>
</tr>
</thead>
<tbody class="divide-none">
<!-- Row 1 -->
<tr class="hover:bg-surface-container-low transition-colors">
<td class="py-3.5 px-space-md font-mono text-xs text-on-surface">17:41:12</td>
<td class="py-3.5 px-space-md">
<span class="inline-flex items-center gap-1 font-label-caps text-label-caps px-2 py-0.5 rounded bg-primary-fixed text-primary font-semibold">
<span class="material-symbols-outlined text-[14px]">confirmation_number</span>
                      E-Tiket Dispar
                    </span>
</td>
<td class="py-3.5 px-space-md">
<div class="font-semibold text-on-surface">Turnstile QR Validated #TK-89104</div>
<div class="text-xs text-on-surface-variant">Rombongan Bus Pariwisata Riau (34 Tiket Terpadu)</div>
</td>
<td class="py-3.5 px-space-md text-on-surface">Pantai Air Manis</td>
<td class="py-3.5 px-space-md">
<span class="font-label-caps text-label-caps px-2 py-0.5 rounded-full bg-[#F0FDF4] text-[#15803D] font-bold">
                      Terverifikasi
                    </span>
</td>
</tr>
<!-- Row 2 -->
<tr class="bg-surface-container-low/50 hover:bg-surface-container-low transition-colors">
<td class="py-3.5 px-space-md font-mono text-xs text-on-surface">17:39:45</td>
<td class="py-3.5 px-space-md">
<span class="inline-flex items-center gap-1 font-label-caps text-label-caps px-2 py-0.5 rounded bg-secondary-fixed text-secondary font-semibold">
<span class="material-symbols-outlined text-[14px]">point_of_sale</span>
                      PB1 • Bapenda
                    </span>
</td>
<td class="py-3.5 px-space-md">
<div class="font-semibold text-on-surface">Settlement QRIS Dinamis Resto RM Selamat</div>
<div class="text-xs text-on-surface-variant">Nilai Transaksi: Rp 1.450.000 • PB1 Restoran Otomatis Tercatat</div>
</td>
<td class="py-3.5 px-space-md text-on-surface">Kawasan Pondok, Padang Barat</td>
<td class="py-3.5 px-space-md">
<span class="font-label-caps text-label-caps px-2 py-0.5 rounded-full bg-[#F0FDF4] text-[#15803D] font-bold">
                      Settled
                    </span>
</td>
</tr>
<!-- Row 3 -->
<tr class="hover:bg-surface-container-low transition-colors">
<td class="py-3.5 px-space-md font-mono text-xs text-on-surface">17:35:10</td>
<td class="py-3.5 px-space-md">
<span class="inline-flex items-center gap-1 font-label-caps text-label-caps px-2 py-0.5 rounded bg-error-container text-on-error-container font-semibold">
<span class="material-symbols-outlined text-[14px]">campaign</span>
                      SP4N-LAPOR
                    </span>
</td>
<td class="py-3.5 px-space-md">
<div class="font-semibold text-on-surface">Eskalasi Laporan Kerusakan Trotoar &amp; Lubang Jalan</div>
<div class="text-xs text-on-surface-variant">Tiket #LPR-2024-9912 didelegasikan ke Tim URC Dinas PUPR</div>
</td>
<td class="py-3.5 px-space-md text-on-surface">Jl. Niaga, Kawasan Kota Tua</td>
<td class="py-3.5 px-space-md">
<span class="font-label-caps text-label-caps px-2 py-0.5 rounded-full bg-[#EEF2FF] text-[#4338CA] font-bold">
                      Disposisi OPD
                    </span>
</td>
</tr>
<!-- Row 4 -->
<tr class="bg-surface-container-low/50 hover:bg-surface-container-low transition-colors">
<td class="py-3.5 px-space-md font-mono text-xs text-on-surface">17:28:02</td>
<td class="py-3.5 px-space-md">
<span class="inline-flex items-center gap-1 font-label-caps text-label-caps px-2 py-0.5 rounded bg-surface-container-high text-on-surface-variant font-semibold">
<span class="material-symbols-outlined text-[14px]">storefront</span>
                      Kurasi Mitra
                    </span>
</td>
<td class="py-3.5 px-space-md">
<div class="font-semibold text-on-surface">Persetujuan Kurasi Homestay &amp; Cafe “Rumah Muaro Heritage”</div>
<div class="text-xs text-on-surface-variant">Verifikasi kelayakan CHSE dan sertifikat izin operasional Dispar</div>
</td>
<td class="py-3.5 px-space-md text-on-surface">Muaro Batang Arau</td>
<td class="py-3.5 px-space-md">
<span class="font-label-caps text-label-caps px-2 py-0.5 rounded-full bg-[#FEF9E7] text-[#B45309] font-bold">
                      Disetujui Dispar
                    </span>
</td>
</tr>
</tbody>
</table>
</div>
</div>
</div>
<!-- RIGHT COLUMN: 4 Cols (1/3 width) -->
<div class="lg:col-span-4 space-y-space-lg">
<!-- 1. Peringatan Operasional & Radar Smart City -->
<div class="bg-surface-container-lowest rounded-xl shadow-sm p-space-lg space-y-space-md">
<div class="flex items-center justify-between">
<div class="flex items-center gap-space-xs">
<span class="material-symbols-outlined text-primary text-[22px]">emergency</span>
<h2 class="font-headline-sm text-headline-sm text-on-surface">Radar Operasional</h2>
</div>
<span class="px-2 py-0.5 rounded-full bg-error-container text-on-error-container font-label-caps text-label-caps font-bold">2 Peringatan</span>
</div>
<!-- Alert 1: Traffic Bridge -->
<div class="p-space-md rounded-xl bg-surface-container-low space-y-space-xs">
<div class="flex items-center justify-between">
<span class="font-label-caps text-label-caps text-secondary font-bold uppercase flex items-center gap-1">
<span class="material-symbols-outlined text-[16px]">traffic</span>
                Kepadatan Lalu Lintas
              </span>
<span class="font-label-caps text-[10px] text-on-surface-variant">16:30 - 18:30 WIB</span>
</div>
<p class="font-title-md text-sm text-on-surface font-semibold">Jembatan Siti Nurbaya • Arus Padat Merayap</p>
<p class="font-body-sm text-xs text-on-surface-variant">
              Dishub Padang telah mengaktifkan rekayasa satu arah ke arah Seberang Pabayan untuk mengurai antrian kendaraan penikmat sunset.
            </p>
<div class="pt-1 flex items-center gap-2">
<span class="px-2 py-0.5 rounded bg-surface-container text-on-surface font-label-caps text-[10px]">Dishub Regu II di Lokasi</span>
<span class="text-[11px] text-primary font-semibold">CCTV Cam #04 Live</span>
</div>
</div>
<!-- Alert 2: BMKG Marine Warning -->
<div class="p-space-md rounded-xl bg-surface-container-low space-y-space-xs">
<div class="flex items-center justify-between">
<span class="font-label-caps text-label-caps text-primary font-bold uppercase flex items-center gap-1">
<span class="material-symbols-outlined text-[16px]">tsunami</span>
                Prakiraan BMKG Maritim
              </span>
<span class="font-label-caps text-[10px] text-error font-bold">Waspada Pasang</span>
</div>
<p class="font-title-md text-sm text-on-surface font-semibold">Gelombang 1.5m di Area Muaro Lasak &amp; Taplau</p>
<p class="font-body-sm text-xs text-on-surface-variant">
              Posko BPBD Pantai dan Balawista bersiaga dengan megaphone imbauan bagi wisatawan agar tidak berenang melewati garis batas aman bendera merah.
            </p>
<div class="pt-1 flex items-center justify-between">
<span class="text-[11px] text-on-surface-variant font-medium">Valid s/d: 20:00 WIB</span>
<button class="font-label-caps text-label-caps text-primary font-bold hover:underline">Pantau Posko BPBD</button>
</div>
</div>
</div>
<!-- 2. Performa Respons 5 OPD Prioritas -->
<div class="bg-surface-container-lowest rounded-xl shadow-sm p-space-lg space-y-space-md">
<div class="flex items-center justify-between">
<div>
<h2 class="font-headline-sm text-headline-sm text-on-surface">Kepatuhan SLA 5 OPD</h2>
<p class="font-body-sm text-xs text-on-surface-variant">Evaluasi kecepatan penyelesaian aduan warga.</p>
</div>
<div class="w-8 h-8 rounded-lg bg-surface-container flex items-center justify-center text-on-surface">
<span class="material-symbols-outlined text-[18px]">leaderboard</span>
</div>
</div>
<div class="space-y-space-md">
<!-- OPD 1: DLH -->
<div class="space-y-1">
<div class="flex justify-between items-center text-sm font-label-md">
<span class="text-on-surface font-semibold">Dinas Lingkungan Hidup (DLH)</span>
<span class="text-[#15803D] font-bold">96%</span>
</div>
<div class="w-full h-2 bg-surface-container rounded-full overflow-hidden">
<div class="h-full bg-primary" style="width: 96%"></div>
</div>
<div class="flex justify-between text-[11px] text-on-surface-variant font-body-sm">
<span>124 Tiket Aduan Sampah/Taman</span>
<span>Avg SLA: 2.4 Jam</span>
</div>
</div>
<!-- OPD 2: Dispar -->
<div class="space-y-1">
<div class="flex justify-between items-center text-sm font-label-md">
<span class="text-on-surface font-semibold">Dinas Pariwisata</span>
<span class="text-[#15803D] font-bold">94%</span>
</div>
<div class="w-full h-2 bg-surface-container rounded-full overflow-hidden">
<div class="h-full bg-primary" style="width: 94%"></div>
</div>
<div class="flex justify-between text-[11px] text-on-surface-variant font-body-sm">
<span>68 Tiket Retribusi &amp; Fasilitas</span>
<span>Avg SLA: 3.1 Jam</span>
</div>
</div>
<!-- OPD 3: Satpol PP -->
<div class="space-y-1">
<div class="flex justify-between items-center text-sm font-label-md">
<span class="text-on-surface font-semibold">Satuan Polisi Pamong Praja (Satpol PP)</span>
<span class="text-[#15803D] font-bold">98%</span>
</div>
<div class="w-full h-2 bg-surface-container rounded-full overflow-hidden">
<div class="h-full bg-primary" style="width: 98%"></div>
</div>
<div class="flex justify-between text-[11px] text-on-surface-variant font-body-sm">
<span>45 Pengaduan Ketertiban PKL</span>
<span>Avg SLA: 1.8 Jam</span>
</div>
</div>
<!-- OPD 4: PUPR -->
<div class="space-y-1">
<div class="flex justify-between items-center text-sm font-label-md">
<span class="text-on-surface font-semibold">Dinas PUPR (URC Jalan &amp; Drainase)</span>
<span class="text-secondary font-bold">81%</span>
</div>
<div class="w-full h-2 bg-surface-container rounded-full overflow-hidden">
<div class="h-full bg-secondary" style="width: 81%"></div>
</div>
<div class="flex justify-between text-[11px] text-on-surface-variant font-body-sm">
<span>74 Tiket Drainase &amp; Jalan Rusak</span>
<span class="text-secondary font-semibold">Butuh Akselerasi SLA</span>
</div>
</div>
<!-- OPD 5: Diskominfo -->
<div class="space-y-1">
<div class="flex justify-between items-center text-sm font-label-md">
<span class="text-on-surface font-semibold">Diskominfo (Jaringan &amp; CCTV)</span>
<span class="text-[#15803D] font-bold">99.5%</span>
</div>
<div class="w-full h-2 bg-surface-container rounded-full overflow-hidden">
<div class="h-full bg-primary" style="width: 99.5%"></div>
</div>
<div class="flex justify-between text-[11px] text-on-surface-variant font-body-sm">
<span>Uptime Server &amp; Gateway 112</span>
<span>Zero Major Incident</span>
</div>
</div>
</div>
</div>
<!-- 3. Aksi Cepat Tanggap Walikota (Action Hub) -->
<div class="bg-surface-container-lowest rounded-xl shadow-sm p-space-lg space-y-space-md">
<div class="flex items-center gap-space-xs">
<span class="material-symbols-outlined text-secondary text-[22px]">bolt</span>
<h2 class="font-headline-sm text-headline-sm text-on-surface">Aksi Cepat Walikota</h2>
</div>
<p class="font-body-sm text-xs text-on-surface-variant">
            Pemicu komando taktis langsung dari meja eksekutif ke instansi dan aplikasi warga.
          </p>
<div class="space-y-space-sm pt-space-xs">
<!-- CTA 1: BPBD Alert -->
<button class="w-full p-space-md rounded-xl bg-error-container/60 hover:bg-error-container text-on-error-container transition-all flex items-center justify-between text-left group" type="button">
<div class="flex items-center gap-space-sm">
<div class="w-9 h-9 rounded-lg bg-error text-on-error flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-[20px]">notifications_active</span>
</div>
<div>
<div class="font-title-md text-sm font-bold leading-tight">Aktivasi Siaga Bencana BPBD</div>
<div class="font-body-sm text-[11px] text-on-error-container/80">Kesiapan Tim Reaksi Cepat Banjir &amp; Gelombang</div>
</div>
</div>
<span class="material-symbols-outlined text-[20px] group-hover:translate-x-1 transition-transform">arrow_forward</span>
</button>
<!-- CTA 2: Citizen Push Notification -->
<button class="w-full p-space-md rounded-xl bg-surface-container hover:bg-surface-container-high text-on-surface transition-all flex items-center justify-between text-left group" type="button">
<div class="flex items-center gap-space-sm">
<div class="w-9 h-9 rounded-lg bg-primary-container text-on-primary flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-[20px]">cell_tower</span>
</div>
<div>
<div class="font-title-md text-sm font-bold leading-tight">Siarkan Broadcast ke Warga</div>
<div class="font-body-sm text-[11px] text-on-surface-variant">Push notifikasi cuaca ke aplikasi RuangPadang</div>
</div>
</div>
<span class="material-symbols-outlined text-[20px] group-hover:translate-x-1 transition-transform">arrow_forward</span>
</button>
<!-- CTA 3: Bapenda Tax Real-time -->
<button class="w-full p-space-md rounded-xl bg-surface-container hover:bg-surface-container-high text-on-surface transition-all flex items-center justify-between text-left group" type="button">
<div class="flex items-center gap-space-sm">
<div class="w-9 h-9 rounded-lg bg-secondary-fixed text-on-secondary-fixed flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-[20px]">account_balance_wallet</span>
</div>
<div>
<div class="font-title-md text-sm font-bold leading-tight">Buka Rekap Pajak Daerah</div>
<div class="font-body-sm text-[11px] text-on-surface-variant">Live streaming realisasi Bapenda (PB1 Resto/Hotel)</div>
</div>
</div>
<span class="material-symbols-outlined text-[20px] group-hover:translate-x-1 transition-transform">arrow_forward</span>
</button>
</div>
<div class="pt-space-xs">
<div class="p-3 rounded-lg bg-surface-container-low flex items-center gap-2 text-xs text-on-surface-variant">
<span class="material-symbols-outlined text-[16px] text-secondary">verified_user</span>
<span>Koneksi aman terenkripsi GovNet Diskominfo Padang</span>
</div>
</div>
</div>
</div>
</div>
<!-- Bottom Cultural & Operational Context Footer Note -->
<div class="p-space-md rounded-xl bg-surface-container-lowest flex flex-col md:flex-row items-center justify-between gap-space-md text-on-surface-variant">
<div class="flex items-center gap-space-sm">
<span class="material-symbols-outlined text-primary text-[24px]">location_city</span>
<div>
<span class="font-title-md text-sm font-semibold text-on-surface">Pusat Pengendali Operasional Pemko Padang (Smart City 112)</span>
<p class="font-body-sm text-xs">Balai Kota Padang, Aie Pacah, Koto Tangah, Kota Padang • Command Center Terpadu V2.4</p>
</div>
</div>
<div class="flex items-center gap-space-sm">
<span class="inline-flex items-center gap-1 text-xs font-label-caps text-label-caps px-2.5 py-1 rounded bg-[#F0FDF4] text-[#15803D]">
<span class="h-1.5 w-1.5 rounded-full bg-[#15803D]"></span>
          Sistem Terpusat Aktif
        </span>
</div>
</div>
</div>
</div></main></div></body></html>
@endsection
