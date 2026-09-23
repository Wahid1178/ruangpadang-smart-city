@extends('layouts.dashboard')

@section('title', 'Laporan Finansial & Rekonsiliasi QRIS')

@section('content')
    <div class="flex items-center justify-between mb-6">
        <h1 class="font-jakarta font-bold text-[24px]">Laporan Finansial & Rekonsiliasi QRIS</h1>
        <a href="{{ route('mitra.keuangan.export') }}" class="border border-[#8B1E26] text-[#8B1E26] text-sm font-semibold px-5 py-2.5 rounded-lg">
            Ekspor Laporan
        </a>
    </div>

    <!DOCTYPE html>

<html lang="id"><head><meta charset="utf-8"/><meta content="width=device-width, initial-scale=1.0" name="viewport"/><meta content="web_dashboard" name="shell-type"/><link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet"/><link href="https://fonts.googleapis.com" rel="preconnect"/><link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/><link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&amp;family=Plus+Jakarta+Sans:wght@600;700;800&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/><style>@layer base{html,body{margin:0;padding:0;}body{overscroll-behavior:none;}main>:first-child{margin-top:0!important;}main>:last-child{margin-bottom:0!important;}}::-webkit-scrollbar{display:none;}</style><script src="https://cdn.tailwindcss.com"></script><script id="tailwind-config">tailwind.config={darkMode:"class",theme:{extend:{colors:{"outline":"#8b7170","primary":"#6b0212","tertiary-fixed-dim":"#c5c6ca","on-primary":"#ffffff","tertiary-container":"#46494c","on-primary-container":"#ff9d9b","error":"#ba1a1a","on-secondary-container":"#715300","inverse-primary":"#ffb3b1","surface":"#f9f9f6","secondary-container":"#ffc641","surface-variant":"#e2e3e0","primary-fixed":"#ffdad8","error-container":"#ffdad6","on-primary-fixed":"#410007","background":"#f9f9f6","on-error-container":"#93000a","secondary-fixed":"#ffdfa0","on-background":"#1a1c1b","primary-fixed-dim":"#ffb3b1","surface-dim":"#dadad7","primary-container":"#8b1e26","surface-container-low":"#f4f4f1","on-tertiary-fixed":"#191c1f","secondary":"#795900","on-surface-variant":"#574140","on-secondary-fixed":"#261a00","on-secondary-fixed-variant":"#5c4300","surface-bright":"#f9f9f6","outline-variant":"#debfbe","on-secondary":"#ffffff","tertiary":"#303336","inverse-surface":"#2f312f","on-error":"#ffffff","on-tertiary-fixed-variant":"#44474a","secondary-fixed-dim":"#f6be39","inverse-on-surface":"#f1f1ee","tertiary-fixed":"#e1e2e6","surface-container-highest":"#e2e3e0","on-tertiary":"#ffffff","on-primary-fixed-variant":"#881c24","surface-container":"#eeeeeb","on-tertiary-container":"#b6b8bc","surface-container-high":"#e8e8e5","surface-tint":"#a93539","surface-container-lowest":"#ffffff","on-surface":"#1a1c1b"},borderRadius:{"DEFAULT":"0.25rem","lg":"0.5rem","xl":"0.75rem","full":"9999px"},spacing:{"space-xl":"2.5rem","gutter":"1.5rem","margin":"2rem","margin-mobile":"1rem","space-lg":"1.5rem","space-sm":"0.5rem","space-xs":"0.25rem","gutter-mobile":"1rem","space-md":"1rem"},fontFamily:{"headline-xl-mobile":["Plus Jakarta Sans"],"body-lg":["Inter"],"headline-xl":["Plus Jakarta Sans"],"headline-md":["Plus Jakarta Sans"],"headline-lg-mobile":["Plus Jakarta Sans"],"body-sm":["Inter"],"body-md":["Inter"],"display-hero":["Plus Jakarta Sans"],"label-lg":["Plus Jakarta Sans"],"headline-lg":["Plus Jakarta Sans"],"title-md":["Plus Jakarta Sans"],"display-hero-mobile":["Plus Jakarta Sans"],"label-caps":["Plus Jakarta Sans"],"headline-sm":["Plus Jakarta Sans"],"label-md":["Plus Jakarta Sans"]},fontSize:{"headline-xl-mobile":["30px",{"lineHeight":"38px","fontWeight":"700"}],"body-lg":["18px",{"lineHeight":"28px","fontWeight":"400"}],"headline-xl":["40px",{"lineHeight":"48px","fontWeight":"700"}],"headline-md":["24px",{"lineHeight":"32px","fontWeight":"600"}],"headline-lg-mobile":["24px",{"lineHeight":"32px","fontWeight":"700"}],"body-sm":["13px",{"lineHeight":"20px","fontWeight":"400"}],"body-md":["15px",{"lineHeight":"24px","fontWeight":"400"}],"display-hero":["56px",{"lineHeight":"64px","fontWeight":"800"}],"label-lg":["14px",{"lineHeight":"20px","fontWeight":"600"}],"headline-lg":["32px",{"lineHeight":"40px","fontWeight":"700"}],"title-md":["16px",{"lineHeight":"24px","fontWeight":"600"}],"display-hero-mobile":["36px",{"lineHeight":"44px","fontWeight":"800"}],"label-caps":["11px",{"lineHeight":"16px","fontWeight":"700"}],"headline-sm":["20px",{"lineHeight":"28px","fontWeight":"600"}],"label-md":["12px",{"lineHeight":"16px","fontWeight":"600"}]}}}}</script></head><body class="bg-background font-body-md text-on-surface antialiased"><aside class="fixed left-0 top-0 h-full w-72 bg-tertiary text-on-tertiary z-50 flex flex-col justify-between shadow-[0_1px_8px_rgba(0,0,0,0.06)] overflow-y-auto"><div class="flex flex-col"><div class="h-16 px-space-lg flex items-center gap-space-sm bg-tertiary-container/30"><div class="w-9 h-9 rounded-lg bg-primary-container flex items-center justify-center text-on-primary font-headline-sm font-bold shadow-sm">RP</div><div class="flex flex-col"><span class="font-headline-sm text-title-md tracking-tight text-on-tertiary">RuangPadang</span><span class="font-label-caps text-label-caps text-secondary-fixed-dim uppercase tracking-wider">Portal Tata Kelola &amp; Mitra</span></div></div><div class="px-space-md py-space-sm"><div class="px-space-sm py-space-xs mb-space-xs"><span class="font-label-caps text-label-caps text-tertiary-fixed-dim uppercase tracking-wider">Layanan &amp; Operasional</span></div><nav class="flex flex-col gap-1" data-active-classes="bg-primary-container text-on-primary font-title-md shadow-sm rounded-lg"><a class="flex items-center px-space-md py-2.5 rounded-lg text-tertiary-fixed font-body-md hover:bg-tertiary-container hover:text-on-tertiary transition-all" data-path="ruangpadang-admin-monitoring-sla-pengaduan-wargastatus" href="#">SLA &amp; Pengaduan Warga</a><a class="flex items-center px-space-md py-2.5 rounded-lg text-tertiary-fixed font-body-md hover:bg-tertiary-container hover:text-on-tertiary transition-all" data-path="monitoring-retribusi-dan-e-ticketing-pad" href="#">Monitoring Retribusi &amp; PAD</a><a class="flex items-center px-space-md py-2.5 rounded-lg text-tertiary-fixed font-body-md hover:bg-tertiary-container hover:text-on-tertiary transition-all" data-path="ruangpadang-mitra-manajemen-menu-stok-kuliner" href="#">Manajemen Menu &amp; Stok</a><a class="flex items-center px-space-md py-2.5 rounded-lg text-tertiary-fixed font-body-md hover:bg-tertiary-container hover:text-on-tertiary transition-all" data-path="laporan-finansial-penjualan-dan-rekonsiliasi-qris" href="#">Finansial &amp; QRIS Nagari</a></nav></div></div><div class="p-space-md bg-tertiary-container/40 m-space-md rounded-xl flex flex-col gap-space-xs"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-secondary-fixed-dim text-[20px]">verified</span><span class="font-label-lg text-label-md text-on-tertiary">Sistem Resmi Pemko Padang</span></div><p class="font-body-sm text-body-sm text-tertiary-fixed-dim">Terintegrasi Bapenda &amp; Bank Nagari</p></div></aside><div class="pl-72 flex flex-col min-h-screen"><header class="fixed top-0 left-72 right-0 h-16 bg-surface/90 backdrop-blur-xl z-40 shadow-[0_1px_8px_rgba(0,0,0,0.04)] px-space-lg flex items-center justify-between gap-space-md"><div class="flex items-center gap-space-md flex-1 max-w-xl"><div class="relative w-full max-w-md"><span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline text-[20px]">search</span><input class="w-full pl-10 pr-4 py-2 rounded-lg bg-surface-container-low text-on-surface font-body-sm placeholder:text-outline focus:outline-none focus:bg-surface-container-lowest transition-all" placeholder="Cari transaksi QRIS, tiket wisata, nomor register PAD..." type="search"/></div></div><div class="flex items-center gap-space-md"><div class="hidden md:flex items-center gap-space-xs px-3 py-1.5 rounded-full bg-surface-container-low"><span class="w-2.5 h-2.5 rounded-full bg-secondary-fixed-dim"></span><span class="font-label-md text-label-md text-on-surface">Host QRIS Aktif</span><span class="font-body-sm text-body-sm text-outline">•</span><span class="font-body-sm text-body-sm text-on-surface-variant">Bank Nagari Live</span></div><button class="relative p-2 rounded-lg text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface transition-colors" type="button"><span class="material-symbols-outlined text-[22px]">notifications</span><span class="absolute top-1.5 right-1.5 w-2 h-2 rounded-full bg-primary"></span></button><div class="flex items-center gap-space-sm pl-space-sm"><div class="text-right hidden sm:flex flex-col"><span class="font-title-md text-label-lg text-on-surface leading-snug">Bapenda &amp; Pariwisata</span><span class="font-body-sm text-label-md text-on-surface-variant">Seksi Penerimaan Daerah</span></div><div class="w-8 h-8 rounded-full bg-primary flex items-center justify-center shadow-sm"><span class="material-symbols-outlined text-on-primary text-[18px]">account_balance</span></div></div></div></header><main class="relative pt-16 bg-surface flex-1 w-full px-space-lg py-space-lg"><div class="flex flex-col w-full gap-space-lg">
<!-- Breadcrumbs & Identity Bar -->
<div class="flex flex-col md:flex-row md:items-center justify-between gap-space-sm">
<div class="flex items-center gap-space-xs text-on-surface-variant">
<a class="font-body-sm text-body-sm hover:text-primary transition-colors" href="#">Dasbor Mitra</a>
<span class="material-symbols-outlined text-[16px] text-outline">chevron_right</span>
<span class="font-body-sm text-body-sm text-on-surface">Laporan Finansial &amp; Rekonsiliasi Saldo</span>
</div>
<div class="flex items-center gap-space-xs px-3 py-1 rounded-full bg-secondary-fixed/40 self-start md:self-auto">
<span class="w-2 h-2 rounded-full bg-secondary"></span>
<span class="font-label-caps text-label-caps text-on-secondary-fixed uppercase tracking-wider">Mitra Pusaka Kuliner Sejak 1949 • RM Selamat Pasar Raya</span>
</div>
</div>
<!-- Header Section with Actions -->
<div class="flex flex-col xl:flex-row xl:items-end justify-between gap-space-md pb-space-xs">
<div class="flex flex-col gap-space-xs">
<div class="flex items-center gap-3">
<h1 class="font-headline-lg text-headline-lg text-on-surface tracking-tight">Laporan Finansial, Penjualan &amp; Rekonsiliasi QRIS</h1>
<span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-surface-container-highest text-secondary font-label-md text-label-md">
<span class="material-symbols-outlined text-[16px]">sync</span>
          Auto-Settlement H+0 Bank Nagari Aktif
        </span>
</div>
<p class="font-body-md text-body-md text-on-surface-variant">
        Pantau perputaran omzet harian, distribusi kanal hidang vs paket oleh-oleh bandara, serta status pencairan kasir realtime.
      </p>
</div>
<!-- Controls / Filters -->
<div class="flex flex-wrap items-center gap-space-sm">
<div class="inline-flex p-1 rounded-lg bg-surface-container-high">
<button class="px-3 py-1.5 rounded-md font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors" type="button">Hari Ini</button>
<button class="px-3 py-1.5 rounded-md font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors" type="button">Minggu Ini</button>
<button class="px-3 py-1.5 rounded-md bg-surface-container-lowest text-primary font-label-md text-label-md shadow-sm" type="button">Bulan Ini (Juli 2025)</button>
</div>
<button class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-surface-container-lowest text-on-surface hover:bg-surface-container transition-colors shadow-sm font-label-lg text-label-lg" type="button">
<span class="material-symbols-outlined text-[18px]">download</span>
        Unduh Rekap (PDF/Excel)
      </button>
<button class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-primary-container text-on-primary hover:bg-primary transition-all shadow-md font-label-lg text-label-lg" onclick="document.getElementById('tarik-saldo-modal').classList.remove('hidden')" type="button">
<span class="material-symbols-outlined text-[18px]">account_balance_wallet</span>
        Tarik Saldo ke Rekening
      </button>
</div>
</div>
<!-- Key Financial Metric Cards (4 Bento Cards) -->
<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-space-md">
<!-- Card 1: Total Omzet -->
<div class="relative overflow-hidden rounded-xl bg-surface-container-lowest p-space-md shadow-sm flex flex-col justify-between">
<div class="flex items-start justify-between">
<div class="flex flex-col">
<span class="font-label-caps text-label-caps uppercase text-outline tracking-wider">Total Omzet Bulan Ini</span>
<span class="font-headline-lg text-headline-lg text-on-surface tracking-tight mt-1">Rp 142.850.000</span>
</div>
<div class="w-10 h-10 rounded-lg bg-primary-fixed flex items-center justify-center text-primary">
<span class="material-symbols-outlined text-[22px]">payments</span>
</div>
</div>
<div class="mt-space-md flex items-center gap-2 text-primary font-label-md text-label-md">
<span class="material-symbols-outlined text-[18px]">trending_up</span>
<span class="font-bold">+18.4%</span>
<span class="text-on-surface-variant font-normal">vs Juni 2025 (Rp 120.6M)</span>
</div>
<div class="absolute -right-4 -bottom-4 w-24 h-24 rounded-full bg-primary/5 pointer-events-none"></div>
</div>
<!-- Card 2: Saldo Tersedia -->
<div class="relative overflow-hidden rounded-xl bg-primary-container text-on-primary p-space-md shadow-md flex flex-col justify-between">
<div class="flex items-start justify-between">
<div class="flex flex-col">
<span class="font-label-caps text-label-caps uppercase text-on-primary-container tracking-wider">Saldo Tersedia (Dapat Ditarik)</span>
<span class="font-headline-lg text-headline-lg text-on-primary tracking-tight mt-1">Rp 24.680.000</span>
</div>
<div class="w-10 h-10 rounded-lg bg-surface-container-lowest/20 flex items-center justify-center text-on-primary">
<span class="material-symbols-outlined text-[22px]">assured_workload</span>
</div>
</div>
<div class="mt-space-md flex flex-col gap-0.5">
<span class="font-label-caps text-label-caps text-on-primary-container uppercase">Rek. Giro Bank Nagari</span>
<span class="font-label-md text-label-md text-on-primary flex items-center gap-1">
          1002.0100.38491-0
          <span class="material-symbols-outlined text-[14px] text-secondary-fixed">verified</span>
</span>
</div>
<div class="absolute -right-6 -bottom-6 w-28 h-28 rounded-full bg-on-primary/10 pointer-events-none"></div>
</div>
<!-- Card 3: QRIS Bank Nagari -->
<div class="relative overflow-hidden rounded-xl bg-surface-container-lowest p-space-md shadow-sm flex flex-col justify-between">
<div class="flex items-start justify-between">
<div class="flex flex-col">
<span class="font-label-caps text-label-caps uppercase text-outline tracking-wider">QRIS Bank Nagari Berhasil</span>
<span class="font-headline-lg text-headline-lg text-on-surface tracking-tight mt-1">Rp 118.400.000</span>
</div>
<div class="w-10 h-10 rounded-lg bg-secondary-fixed flex items-center justify-center text-secondary">
<span class="material-symbols-outlined text-[22px]">qr_code_scanner</span>
</div>
</div>
<div class="mt-space-md flex items-center justify-between">
<div class="flex items-center gap-1.5">
<span class="px-2 py-0.5 rounded bg-surface-container-high text-secondary font-label-caps text-label-caps font-bold">82.8%</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Adopsi Non-Tunai</span>
</div>
<span class="font-label-caps text-label-caps text-outline">0% Biaya MDR</span>
</div>
</div>
<!-- Card 4: Paket Khusus BIM -->
<div class="relative overflow-hidden rounded-xl bg-surface-container-lowest p-space-md shadow-sm flex flex-col justify-between">
<div class="flex items-start justify-between">
<div class="flex flex-col">
<span class="font-label-caps text-label-caps uppercase text-outline tracking-wider">Paket Oleh-Oleh BIM &amp; Hotel</span>
<span class="font-headline-lg text-headline-lg text-on-surface tracking-tight mt-1">Rp 24.450.000</span>
</div>
<div class="w-10 h-10 rounded-lg bg-surface-container-high flex items-center justify-center text-primary-container">
<span class="material-symbols-outlined text-[22px]">flight_takeoff</span>
</div>
</div>
<div class="mt-space-md flex items-center justify-between text-on-surface-variant">
<span class="font-body-sm text-body-sm"><strong class="text-on-surface font-label-md">104 Box</strong> Vakum Rendang</span>
<span class="font-label-caps text-label-caps text-primary uppercase font-bold tracking-wider">Prioritas Transit</span>
</div>
</div>
</div>
<!-- Main Analytics Grid & Layout -->
<div class="grid grid-cols-1 lg:grid-cols-12 gap-space-lg">
<!-- Left 8 Columns: Charts, Trend & Realtime Transaction Table -->
<div class="lg:col-span-8 flex flex-col gap-space-lg">
<!-- Revenue Visual Analytics (Bento Chart) -->
<div class="rounded-xl bg-surface-container-lowest p-space-lg shadow-sm flex flex-col gap-space-md">
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
<div>
<h2 class="font-headline-sm text-headline-sm text-on-surface">Tren Omzet Harian &amp; Kanal Pendapatan</h2>
<p class="font-body-sm text-body-sm text-on-surface-variant">Rata-rata pemasukan harian Rp 4.760.000 (Puncak ramai akhir pekan &amp; penerbangan sore)</p>
</div>
<div class="flex items-center gap-4 text-body-sm text-on-surface-variant">
<div class="flex items-center gap-1.5">
<span class="w-3 h-3 rounded-full bg-primary"></span>
<span class="font-label-caps text-label-caps">Makan di Tempat (58%)</span>
</div>
<div class="flex items-center gap-1.5">
<span class="w-3 h-3 rounded-full bg-secondary-fixed-dim"></span>
<span class="font-label-caps text-label-caps">Oleh-Oleh Bandara (26%)</span>
</div>
<div class="flex items-center gap-1.5">
<span class="w-3 h-3 rounded-full bg-tertiary-container"></span>
<span class="font-label-caps text-label-caps">Rombongan (16%)</span>
</div>
</div>
</div>
<!-- Visual Mini SVG Chart: 14 Days Pulse -->
<div class="w-full h-44 bg-surface-container-low/60 rounded-lg p-3 flex flex-col justify-between">
<div class="flex justify-between items-center text-outline font-label-caps text-label-caps">
<span>Rp 7.000.000</span>
<span>Target Harian: Rp 4.500.000</span>
</div>
<!-- Bar Graph Visualization -->
<div class="h-28 w-full flex items-end justify-between gap-1.5 px-1">
<!-- Day 1 -->
<div class="flex-1 flex flex-col items-center gap-1 h-full justify-end group cursor-pointer">
<div class="w-full bg-primary-container/30 hover:bg-primary-container rounded-t transition-all" style="height: 48%;"></div>
<span class="font-label-caps text-[10px] text-outline">18</span>
</div>
<!-- Day 2 -->
<div class="flex-1 flex flex-col items-center gap-1 h-full justify-end group cursor-pointer">
<div class="w-full bg-primary-container/30 hover:bg-primary-container rounded-t transition-all" style="height: 52%;"></div>
<span class="font-label-caps text-[10px] text-outline">19</span>
</div>
<!-- Day 3 -->
<div class="flex-1 flex flex-col items-center gap-1 h-full justify-end group cursor-pointer">
<div class="w-full bg-primary-container/40 hover:bg-primary-container rounded-t transition-all" style="height: 60%;"></div>
<span class="font-label-caps text-[10px] text-outline">20</span>
</div>
<!-- Day 4 -->
<div class="flex-1 flex flex-col items-center gap-1 h-full justify-end group cursor-pointer">
<div class="w-full bg-primary-container/50 hover:bg-primary-container rounded-t transition-all" style="height: 64%;"></div>
<span class="font-label-caps text-[10px] text-outline">21</span>
</div>
<!-- Day 5 (Weekend Spike) -->
<div class="flex-1 flex flex-col items-center gap-1 h-full justify-end group cursor-pointer">
<div class="w-full bg-secondary-fixed-dim hover:bg-secondary rounded-t transition-all" style="height: 88%;"></div>
<span class="font-label-caps text-[10px] text-secondary font-bold">22</span>
</div>
<!-- Day 6 (Sunday Spike) -->
<div class="flex-1 flex flex-col items-center gap-1 h-full justify-end group cursor-pointer">
<div class="w-full bg-secondary-fixed-dim hover:bg-secondary rounded-t transition-all" style="height: 96%;"></div>
<span class="font-label-caps text-[10px] text-secondary font-bold">23</span>
</div>
<!-- Day 7 -->
<div class="flex-1 flex flex-col items-center gap-1 h-full justify-end group cursor-pointer">
<div class="w-full bg-primary-container/40 hover:bg-primary-container rounded-t transition-all" style="height: 55%;"></div>
<span class="font-label-caps text-[10px] text-outline">24</span>
</div>
<!-- Day 8 -->
<div class="flex-1 flex flex-col items-center gap-1 h-full justify-end group cursor-pointer">
<div class="w-full bg-primary-container/40 hover:bg-primary-container rounded-t transition-all" style="height: 58%;"></div>
<span class="font-label-caps text-[10px] text-outline">25</span>
</div>
<!-- Day 9 -->
<div class="flex-1 flex flex-col items-center gap-1 h-full justify-end group cursor-pointer">
<div class="w-full bg-primary-container/45 hover:bg-primary-container rounded-t transition-all" style="height: 62%;"></div>
<span class="font-label-caps text-[10px] text-outline">26</span>
</div>
<!-- Day 10 -->
<div class="flex-1 flex flex-col items-center gap-1 h-full justify-end group cursor-pointer">
<div class="w-full bg-primary-container/50 hover:bg-primary-container rounded-t transition-all" style="height: 70%;"></div>
<span class="font-label-caps text-[10px] text-outline">27</span>
</div>
<!-- Day 11 (Sabtu) -->
<div class="flex-1 flex flex-col items-center gap-1 h-full justify-end group cursor-pointer">
<div class="w-full bg-primary hover:bg-primary-container rounded-t transition-all shadow-sm" style="height: 94%;"></div>
<span class="font-label-caps text-[10px] text-primary font-bold">28</span>
</div>
<!-- Day 12 (Minggu) -->
<div class="flex-1 flex flex-col items-center gap-1 h-full justify-end group cursor-pointer">
<div class="w-full bg-primary hover:bg-primary-container rounded-t transition-all shadow-sm" style="height: 100%;"></div>
<span class="font-label-caps text-[10px] text-primary font-bold">29</span>
</div>
<!-- Day 13 (Senin) -->
<div class="flex-1 flex flex-col items-center gap-1 h-full justify-end group cursor-pointer">
<div class="w-full bg-primary-container/40 hover:bg-primary-container rounded-t transition-all" style="height: 50%;"></div>
<span class="font-label-caps text-[10px] text-outline">30</span>
</div>
<!-- Day 14 (Hari Ini) -->
<div class="flex-1 flex flex-col items-center gap-1 h-full justify-end group cursor-pointer">
<div class="w-full bg-secondary-fixed-dim hover:bg-secondary rounded-t transition-all relative" style="height: 76%;">
<span class="absolute -top-6 left-1/2 -translate-x-1/2 px-1.5 py-0.5 rounded bg-on-surface text-surface text-[9px] font-bold">Live</span>
</div>
<span class="font-label-caps text-[10px] text-secondary font-bold">31</span>
</div>
</div>
</div>
<!-- Channel Composition Progress Bars -->
<div class="grid grid-cols-1 sm:grid-cols-3 gap-space-sm pt-2">
<div class="p-space-sm rounded-lg bg-surface-container-low flex flex-col gap-1">
<div class="flex items-center justify-between font-label-md text-label-md">
<span class="text-on-surface">Hidang Meja / Resto</span>
<span class="font-bold text-primary">Rp 82.85M</span>
</div>
<div class="w-full bg-surface-variant h-1.5 rounded-full overflow-hidden">
<div class="bg-primary h-full rounded-full" style="width: 58%"></div>
</div>
<span class="font-body-sm text-[12px] text-outline">58% Total Volume Transaksi</span>
</div>
<div class="p-space-sm rounded-lg bg-surface-container-low flex flex-col gap-1">
<div class="flex items-center justify-between font-label-md text-label-md">
<span class="text-on-surface">Vakum Bandara BIM</span>
<span class="font-bold text-secondary">Rp 37.14M</span>
</div>
<div class="w-full bg-surface-variant h-1.5 rounded-full overflow-hidden">
<div class="bg-secondary-fixed-dim h-full rounded-full" style="width: 26%"></div>
</div>
<span class="font-body-sm text-[12px] text-outline">26% Kemasan Awet Luar Kota</span>
</div>
<div class="p-space-sm rounded-lg bg-surface-container-low flex flex-col gap-1">
<div class="flex items-center justify-between font-label-md text-label-md">
<span class="text-on-surface">Reservasi Tour &amp; Travel</span>
<span class="font-bold text-tertiary">Rp 22.86M</span>
</div>
<div class="w-full bg-surface-variant h-1.5 rounded-full overflow-hidden">
<div class="bg-tertiary-container h-full rounded-full" style="width: 16%"></div>
</div>
<span class="font-body-sm text-[12px] text-outline">16% Rombongan Wisatawan</span>
</div>
</div>
</div>
<!-- Realtime Mutation & Transaction Log -->
<div class="rounded-xl bg-surface-container-lowest p-space-lg shadow-sm flex flex-col gap-space-md">
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-space-sm">
<div>
<h2 class="font-headline-sm text-headline-sm text-on-surface">Mutasi &amp; Transaksi Kasir Realtime</h2>
<p class="font-body-sm text-body-sm text-on-surface-variant">Terhubung langsung dengan QRIS Bank Nagari &amp; EDC Meja RM Selamat</p>
</div>
<div class="flex items-center gap-2">
<span class="relative flex h-2.5 w-2.5">
<span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-secondary opacity-75"></span>
<span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-secondary-fixed-dim"></span>
</span>
<span class="font-label-md text-label-md text-on-surface-variant">Streaming Aktif</span>
</div>
</div>
<!-- Filter Tabs -->
<div class="flex items-center gap-2 overflow-x-auto pb-1">
<button class="px-3.5 py-1.5 rounded-full bg-primary text-on-primary font-label-md text-label-md whitespace-nowrap shadow-sm" type="button">
            Semua Transaksi
          </button>
<button class="px-3.5 py-1.5 rounded-full bg-surface-container-low text-on-surface-variant hover:text-on-surface font-label-md text-label-md whitespace-nowrap" type="button">
            QRIS Bank Nagari (Non-Tunai)
          </button>
<button class="px-3.5 py-1.5 rounded-full bg-surface-container-low text-on-surface-variant hover:text-on-surface font-label-md text-label-md whitespace-nowrap" type="button">
            Tunai Kasir
          </button>
<button class="px-3.5 py-1.5 rounded-full bg-surface-container-low text-on-surface-variant hover:text-on-surface font-label-md text-label-md whitespace-nowrap" type="button">
            Paket Vakum BIM
          </button>
<button class="px-3.5 py-1.5 rounded-full bg-surface-container-low text-on-surface-variant hover:text-on-surface font-label-md text-label-md whitespace-nowrap" type="button">
            Penarikan Dana (Disbursement)
          </button>
</div>
<!-- Table Structure without Borders -->
<div class="overflow-x-auto">
<table class="w-full text-left font-body-sm text-body-sm">
<thead>
<tr class="bg-surface-container-low text-on-surface-variant font-label-caps text-label-caps uppercase tracking-wider">
<th class="py-3 px-4 rounded-l-lg">ID &amp; Waktu</th>
<th class="py-3 px-4">Pelanggan / Rincian</th>
<th class="py-3 px-4">Metode &amp; Kanal</th>
<th class="py-3 px-4 text-right">Total Kotor</th>
<th class="py-3 px-4 text-right">Potongan MDR</th>
<th class="py-3 px-4 text-right">Total Bersih</th>
<th class="py-3 px-4 rounded-r-lg text-center">Status</th>
</tr>
</thead>
<tbody class="divide-none">
<!-- Row 1 -->
<tr class="hover:bg-surface-container-low/50 transition-colors">
<td class="py-3.5 px-4 font-medium">
<div class="font-title-md text-label-lg text-on-surface">#TRX-RP-9941</div>
<div class="text-outline text-[12px]">10 Menit lalu • 14:12 WIB</div>
</td>
<td class="py-3.5 px-4">
<div class="font-title-md text-label-lg text-on-surface">Bpk. Hendra Gunawan</div>
<div class="text-on-surface-variant text-[12px]">Paket Vakum 4 Box Rendang Darek (BIM Express)</div>
</td>
<td class="py-3.5 px-4">
<span class="inline-flex items-center gap-1 text-primary font-label-md text-label-md">
<span class="material-symbols-outlined text-[16px]">qr_code_2</span> QRIS Nagari
                  </span>
</td>
<td class="py-3.5 px-4 text-right font-medium text-on-surface">Rp 720.000</td>
<td class="py-3.5 px-4 text-right text-secondary font-label-caps text-label-caps">Rp 0 (Subsidi Pemkot)</td>
<td class="py-3.5 px-4 text-right font-bold text-primary">Rp 720.000</td>
<td class="py-3.5 px-4 text-center">
<span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-surface-container-highest text-secondary font-label-caps text-label-caps">
<span class="w-1.5 h-1.5 rounded-full bg-secondary"></span> Settlement Masuk
                  </span>
</td>
</tr>
<!-- Row 2 -->
<tr class="bg-surface-container-low/30 hover:bg-surface-container-low/50 transition-colors">
<td class="py-3.5 px-4 font-medium">
<div class="font-title-md text-label-lg text-on-surface">#TRX-RP-9938</div>
<div class="text-outline text-[12px]">35 Menit lalu • 13:47 WIB</div>
</td>
<td class="py-3.5 px-4">
<div class="font-title-md text-label-lg text-on-surface">Keluarga dr. Farhan</div>
<div class="text-on-surface-variant text-[12px]">Hidang Meja Utama 8 Tamu (Gulai Tambusu, Dendeng Batokok)</div>
</td>
<td class="py-3.5 px-4">
<span class="inline-flex items-center gap-1 text-primary font-label-md text-label-md">
<span class="material-symbols-outlined text-[16px]">qr_code_2</span> QRIS Nagari
                  </span>
</td>
<td class="py-3.5 px-4 text-right font-medium text-on-surface">Rp 1.480.000</td>
<td class="py-3.5 px-4 text-right text-secondary font-label-caps text-label-caps">Rp 0 (Subsidi Pemkot)</td>
<td class="py-3.5 px-4 text-right font-bold text-primary">Rp 1.480.000</td>
<td class="py-3.5 px-4 text-center">
<span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-surface-container-highest text-secondary font-label-caps text-label-caps">
<span class="w-1.5 h-1.5 rounded-full bg-secondary"></span> Settlement Masuk
                  </span>
</td>
</tr>
<!-- Row 3 -->
<tr class="hover:bg-surface-container-low/50 transition-colors">
<td class="py-3.5 px-4 font-medium">
<div class="font-title-md text-label-lg text-on-surface">#TRX-RP-9935</div>
<div class="text-outline text-[12px]">1 Jam lalu • 13:20 WIB</div>
</td>
<td class="py-3.5 px-4">
<div class="font-title-md text-label-lg text-on-surface">Wisatawan Jakarta (Walk-In)</div>
<div class="text-on-surface-variant text-[12px]">2 Nasi Rames Ayam Pop, Es Teh Talua, Kerupuk Jangek</div>
</td>
<td class="py-3.5 px-4">
<span class="inline-flex items-center gap-1 text-on-surface-variant font-label-md text-label-md">
<span class="material-symbols-outlined text-[16px]">point_of_sale</span> Tunai Kasir
                  </span>
</td>
<td class="py-3.5 px-4 text-right font-medium text-on-surface">Rp 96.000</td>
<td class="py-3.5 px-4 text-right text-outline text-[12px]">-</td>
<td class="py-3.5 px-4 text-right font-bold text-on-surface">Rp 96.000</td>
<td class="py-3.5 px-4 text-center">
<span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-surface-container text-on-surface-variant font-label-caps text-label-caps">
<span class="w-1.5 h-1.5 rounded-full bg-outline"></span> Diterima Kasir
                  </span>
</td>
</tr>
<!-- Row 4: Disbursement -->
<tr class="bg-surface-container-low/30 hover:bg-surface-container-low/50 transition-colors">
<td class="py-3.5 px-4 font-medium">
<div class="font-title-md text-label-lg text-primary">#WD-RP-0412</div>
<div class="text-outline text-[12px]">Kemarin • 17:30 WIB</div>
</td>
<td class="py-3.5 px-4">
<div class="font-title-md text-label-lg text-on-surface">Penarikan Otomatis Harian</div>
<div class="text-on-surface-variant text-[12px]">Transfer Saldo ke Giro Bank Nagari 1002...38491-0</div>
</td>
<td class="py-3.5 px-4">
<span class="inline-flex items-center gap-1 text-tertiary font-label-md text-label-md">
<span class="material-symbols-outlined text-[16px]">output</span> Penarikan Saldo
                  </span>
</td>
<td class="py-3.5 px-4 text-right font-medium text-outline">-Rp 18.250.000</td>
<td class="py-3.5 px-4 text-right text-outline text-[12px]">Rp 0 (Gratis)</td>
<td class="py-3.5 px-4 text-right font-bold text-outline">-Rp 18.250.000</td>
<td class="py-3.5 px-4 text-center">
<span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-surface-container-highest text-primary font-label-caps text-label-caps">
<span class="material-symbols-outlined text-[14px]">done_all</span> Berhasil Ditransfer
                  </span>
</td>
</tr>
<!-- Row 5 -->
<tr class="hover:bg-surface-container-low/50 transition-colors">
<td class="py-3.5 px-4 font-medium">
<div class="font-title-md text-label-lg text-on-surface">#TRX-RP-9922</div>
<div class="text-outline text-[12px]">Kemarin • 16:15 WIB</div>
</td>
<td class="py-3.5 px-4">
<div class="font-title-md text-label-lg text-on-surface">Hotel Mercure Padang Concierge</div>
<div class="text-on-surface-variant text-[12px]">Pesanan Khusus 12 Pax Ayam Pop Balado Merah</div>
</td>
<td class="py-3.5 px-4">
<span class="inline-flex items-center gap-1 text-primary font-label-md text-label-md">
<span class="material-symbols-outlined text-[16px]">qr_code_2</span> QRIS Nagari
                  </span>
</td>
<td class="py-3.5 px-4 text-right font-medium text-on-surface">Rp 420.000</td>
<td class="py-3.5 px-4 text-right text-secondary font-label-caps text-label-caps">Rp 0 (Subsidi Pemkot)</td>
<td class="py-3.5 px-4 text-right font-bold text-primary">Rp 420.000</td>
<td class="py-3.5 px-4 text-center">
<span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-surface-container-highest text-secondary font-label-caps text-label-caps">
<span class="w-1.5 h-1.5 rounded-full bg-secondary"></span> Settlement Masuk
                  </span>
</td>
</tr>
</tbody>
</table>
</div>
<div class="flex items-center justify-between pt-2">
<span class="font-body-sm text-body-sm text-outline">Menampilkan 5 dari 148 catatan transaksi bulan ini</span>
<div class="flex items-center gap-2">
<button class="px-3 py-1.5 rounded bg-surface-container text-on-surface-variant font-label-md text-label-md hover:bg-surface-variant transition-colors" type="button">Sebelumnya</button>
<button class="px-3 py-1.5 rounded bg-primary-container text-on-primary font-label-md text-label-md shadow-sm" type="button">1</button>
<button class="px-3 py-1.5 rounded bg-surface-container text-on-surface-variant font-label-md text-label-md hover:bg-surface-variant transition-colors" type="button">2</button>
<button class="px-3 py-1.5 rounded bg-surface-container text-on-surface-variant font-label-md text-label-md hover:bg-surface-variant transition-colors" type="button">Berikutnya</button>
</div>
</div>
</div>
</div>
<!-- Right 4 Columns: Side Panels, Disbursement & Fiscal Widgets -->
<div class="lg:col-span-4 flex flex-col gap-space-lg">
<!-- Widget 1: Fast Disbursement Action -->
<div class="rounded-xl bg-surface-container-lowest p-space-lg shadow-sm flex flex-col gap-space-md">
<div class="flex items-center justify-between">
<div class="flex items-center gap-2">
<div class="w-8 h-8 rounded-lg bg-primary-fixed flex items-center justify-center text-primary">
<span class="material-symbols-outlined text-[18px]">send_money</span>
</div>
<h3 class="font-title-md text-title-md text-on-surface">Penarikan Saldo Cepat</h3>
</div>
<span class="font-label-caps text-label-caps text-secondary uppercase font-bold">BI-FAST Instan</span>
</div>
<div class="p-space-md rounded-xl bg-surface-container-low flex flex-col gap-1">
<span class="font-label-caps text-label-caps text-outline uppercase">Saldo Aktif RM Selamat</span>
<span class="font-headline-md text-headline-md text-primary font-bold">Rp 24.680.000</span>
<span class="font-body-sm text-[12px] text-on-surface-variant">Limit penarikan harian Bank Nagari: Rp 100.000.000</span>
</div>
<form class="flex flex-col gap-space-sm" onsubmit="event.preventDefault();">
<div class="flex flex-col gap-1">
<label class="font-label-md text-label-md text-on-surface">Nominal Tarik Tunai (IDR)</label>
<div class="relative">
<span class="absolute left-3 top-1/2 -translate-y-1/2 font-title-md text-label-md text-outline">Rp</span>
<input class="w-full pl-10 pr-16 py-2.5 rounded-lg bg-surface-container text-on-surface font-title-md text-title-md focus:bg-surface-container-lowest focus:outline-none transition-all" type="text" value="24.680.000"/>
<button class="absolute right-2.5 top-1/2 -translate-y-1/2 px-2 py-0.5 rounded bg-primary-fixed text-primary font-label-caps text-label-caps uppercase font-bold" type="button">Semua</button>
</div>
</div>
<div class="flex flex-col gap-1">
<label class="font-label-md text-label-md text-on-surface">Rekening Tujuan Terverifikasi</label>
<div class="p-3 rounded-lg bg-surface-container flex items-center justify-between">
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-secondary text-[20px]">account_balance</span>
<div class="flex flex-col">
<span class="font-label-md text-label-md text-on-surface font-semibold">Giro Bank Nagari Cabang Pasar Raya</span>
<span class="font-body-sm text-[12px] text-on-surface-variant">1002.0100.38491-0 a.n RM Selamat</span>
</div>
</div>
<span class="material-symbols-outlined text-primary text-[18px]">check_circle</span>
</div>
</div>
<div class="flex items-center justify-between text-body-sm text-[12px] text-outline pt-1">
<span>Biaya Transfer Antar-Akun:</span>
<span class="font-bold text-secondary">Rp 0 (Bebas Biaya Mitra)</span>
</div>
<button class="w-full mt-2 py-3 rounded-lg bg-primary-container text-on-primary font-label-lg text-label-lg hover:bg-primary transition-all shadow-md flex items-center justify-center gap-2" type="submit">
<span class="material-symbols-outlined text-[20px]">bolt</span>
            Tarik Dana Sekarang
          </button>
</form>
</div>
<!-- Widget 2: Zero-MDR Policy Summary -->
<div class="rounded-xl bg-surface-container-lowest p-space-md shadow-sm flex flex-col gap-space-sm">
<div class="flex items-center gap-2.5">
<div class="w-8 h-8 rounded-lg bg-secondary-fixed flex items-center justify-center text-secondary">
<span class="material-symbols-outlined text-[18px]">verified_user</span>
</div>
<div>
<h4 class="font-title-md text-label-lg text-on-surface">Program Subsidi 0% MDR</h4>
<span class="font-body-sm text-[12px] text-outline">Kolaborasi BI &amp; Disperindag Padang</span>
</div>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant">
          Sebagai Rumah Makan Pusaka Terdaftar, seluruh transaksi QRIS Bank Nagari bebas potongan biaya *Merchant Discount Rate*. Anda telah menghemat estimasi <strong>Rp 828.800</strong> bulan ini.
        </p>
</div>
<!-- Widget 3: Tax Restaurant PB1 Integration -->
<div class="rounded-xl bg-surface-container-lowest p-space-md shadow-sm flex flex-col gap-space-sm">
<div class="flex items-center justify-between">
<div class="flex items-center gap-2">
<div class="w-8 h-8 rounded-lg bg-surface-container-high flex items-center justify-center text-primary-container">
<span class="material-symbols-outlined text-[18px]">receipt_long</span>
</div>
<h4 class="font-title-md text-label-lg text-on-surface">Pajak Restoran PB1 (10%)</h4>
</div>
<span class="font-label-caps text-label-caps text-primary uppercase font-bold">E-PAD Terhubung</span>
</div>
<div class="flex items-baseline justify-between mt-1">
<span class="font-headline-sm text-headline-sm text-on-surface">Rp 14.285.000</span>
<span class="font-label-md text-label-md text-outline">Terkumpul Otomatis</span>
</div>
<div class="w-full bg-surface-variant h-2 rounded-full overflow-hidden">
<div class="bg-primary-container h-full rounded-full" style="width: 100%"></div>
</div>
<div class="flex items-center justify-between text-body-sm text-[12px] text-on-surface-variant pt-1">
<span class="flex items-center gap-1">
<span class="material-symbols-outlined text-[14px] text-secondary">cloud_done</span>
            Lapor Otomatis via Bapenda
          </span>
<a class="text-primary font-label-md text-label-md hover:underline" href="#">Detail Bukti Setor</a>
</div>
</div>
<!-- Widget 4: Bank Nagari Dedicated Officer Card -->
<div class="rounded-xl bg-surface-container-high p-space-md flex flex-col gap-space-sm">
<div class="flex items-center justify-between">
<span class="font-label-caps text-label-caps uppercase text-outline tracking-wider">Account Officer Nagari</span>
<span class="w-2 h-2 rounded-full bg-secondary"></span>
</div>
<div class="flex items-center gap-3">
<div class="w-11 h-11 rounded-full bg-primary-container text-on-primary flex items-center justify-center font-bold text-title-md shadow-sm">
            RP
          </div>
<div class="flex flex-col">
<span class="font-title-md text-label-lg text-on-surface">Rahmat Pratama, S.E.</span>
<span class="font-body-sm text-[12px] text-on-surface-variant">Seksi UMKM &amp; Merchant Pasar Raya</span>
</div>
</div>
<div class="flex items-center gap-2 pt-1">
<button class="flex-1 py-2 rounded-lg bg-surface-container-lowest text-on-surface text-center font-label-md text-label-md hover:bg-surface-variant transition-colors flex items-center justify-center gap-1" type="button">
<span class="material-symbols-outlined text-[16px]">call</span> Hubungi CS
          </button>
<button class="flex-1 py-2 rounded-lg bg-primary text-on-primary text-center font-label-md text-label-md hover:bg-primary-container transition-colors flex items-center justify-center gap-1" type="button">
<span class="material-symbols-outlined text-[16px]">support_agent</span> Kendala EDC
          </button>
</div>
</div>
</div>
</div>
<!-- Interactive Slide-In / Modal Backdrop for Withdrawal (Tarik Saldo) -->
<div class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-tertiary/60 backdrop-blur-sm" id="tarik-saldo-modal">
<div class="w-full max-w-lg bg-surface-container-lowest rounded-xl p-space-lg shadow-2xl flex flex-col gap-space-md animate-fade-in">
<div class="flex items-center justify-between pb-2">
<div class="flex items-center gap-2">
<div class="w-9 h-9 rounded-lg bg-primary-fixed flex items-center justify-center text-primary">
<span class="material-symbols-outlined text-[20px]">account_balance_wallet</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Konfirmasi Penarikan Saldo</h3>
</div>
<button class="p-1 rounded-lg text-outline hover:bg-surface-container transition-colors" onclick="document.getElementById('tarik-saldo-modal').classList.add('hidden')" type="button">
<span class="material-symbols-outlined text-[20px]">close</span>
</button>
</div>
<div class="p-space-md rounded-xl bg-surface-container-low flex flex-col gap-2">
<div class="flex justify-between items-center text-body-sm">
<span class="text-on-surface-variant">Jumlah Pencairan</span>
<span class="font-headline-sm text-headline-sm text-primary">Rp 24.680.000</span>
</div>
<div class="flex justify-between items-center text-body-sm">
<span class="text-on-surface-variant">Rekening Tujuan</span>
<span class="font-title-md text-label-lg text-on-surface">Giro Nagari 1002.0100.38491-0</span>
</div>
<div class="flex justify-between items-center text-body-sm">
<span class="text-on-surface-variant">Estimasi Masuk Rekening</span>
<span class="font-label-md text-label-md text-secondary font-semibold">Realtime H+0 (&lt; 60 Detik)</span>
</div>
</div>
<div class="p-3 rounded-lg bg-surface-container-high flex items-start gap-2 text-body-sm text-[13px] text-on-surface-variant">
<span class="material-symbols-outlined text-primary text-[18px] shrink-0 mt-0.5">info</span>
<span>Penarikan ini bebas potongan komisi. Notifikasi SMS banking &amp; notifikasi WhatsApp Bapenda akan dikirimkan ke nomor terdaftar RM Selamat.</span>
</div>
<div class="flex items-center justify-end gap-space-sm pt-2">
<button class="px-4 py-2.5 rounded-lg bg-surface-container text-on-surface font-label-lg text-label-lg hover:bg-surface-variant transition-colors" onclick="document.getElementById('tarik-saldo-modal').classList.add('hidden')" type="button">
          Batal
        </button>
<button class="px-6 py-2.5 rounded-lg bg-primary-container text-on-primary font-label-lg text-label-lg hover:bg-primary transition-all shadow-md flex items-center gap-2" onclick="alert('Penarikan dana Rp 24.680.000 berhasil diproses ke Bank Nagari!'); document.getElementById('tarik-saldo-modal').classList.add('hidden');" type="button">
<span class="material-symbols-outlined text-[18px]">verified</span>
          Otorisasi &amp; Cairkan
        </button>
</div>
</div>
</div>
</div></main></div></body></html>
    <div class="mt-6">
        {{ $transactions->links() }}
    </div>
@endsection
