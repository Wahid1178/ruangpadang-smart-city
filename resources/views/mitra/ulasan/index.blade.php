@extends('layouts.dashboard')

@section('title', 'Ulasan Pengunjung & Manajemen Reputasi')

@section('content')
    <div class="mb-6">
        <h1 class="font-jakarta font-bold text-[24px]">Ulasan Pengunjung & Manajemen Reputasi</h1>
        <p class="text-[#64748B] text-sm mt-1">Rating rata-rata: {{ $summary['average'] }} ({{ $summary['total'] }} ulasan)</p>
    </div>

    <!DOCTYPE html>

<html lang="id"><head><meta charset="utf-8"/><meta content="width=device-width, initial-scale=1.0" name="viewport"/><meta content="web_dashboard" name="shell-type"/><link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet"/><link href="https://fonts.googleapis.com" rel="preconnect"/><link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/><link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&amp;family=Plus+Jakarta+Sans:wght@600;700;800&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/><style>@layer base{html,body{margin:0;padding:0;}body{overscroll-behavior:none;}main>:first-child{margin-top:0!important;}main>:last-child{margin-bottom:0!important;}}::-webkit-scrollbar{display:none;}</style><script src="https://cdn.tailwindcss.com"></script><script id="tailwind-config">tailwind.config={darkMode:"class",theme:{extend:{colors:{"error-container":"#ffdad6","surface-container-highest":"#e2e3e0","on-primary-fixed-variant":"#881c24","secondary":"#795900","tertiary-fixed":"#e1e2e6","primary-container":"#8b1e26","surface-bright":"#f9f9f6","on-tertiary-container":"#b6b8bc","surface-tint":"#a93539","inverse-primary":"#ffb3b1","primary":"#6b0212","on-background":"#1a1c1b","on-primary-container":"#ff9d9b","surface-variant":"#e2e3e0","on-secondary-container":"#715300","primary-fixed-dim":"#ffb3b1","surface-container-high":"#e8e8e5","on-secondary-fixed":"#261a00","surface-dim":"#dadad7","surface-container-low":"#f4f4f1","inverse-surface":"#2f312f","on-error-container":"#93000a","on-primary":"#ffffff","on-error":"#ffffff","on-surface-variant":"#574140","on-tertiary-fixed":"#191c1f","primary-fixed":"#ffdad8","on-primary-fixed":"#410007","secondary-fixed-dim":"#f6be39","tertiary-fixed-dim":"#c5c6ca","surface-container":"#eeeeeb","on-secondary-fixed-variant":"#5c4300","surface":"#f9f9f6","on-tertiary":"#ffffff","on-secondary":"#ffffff","on-tertiary-fixed-variant":"#44474a","secondary-container":"#ffc641","tertiary-container":"#46494c","outline-variant":"#debfbe","inverse-on-surface":"#f1f1ee","tertiary":"#303336","outline":"#8b7170","secondary-fixed":"#ffdfa0","error":"#ba1a1a","on-surface":"#1a1c1b","background":"#f9f9f6","surface-container-lowest":"#ffffff"},borderRadius:{"DEFAULT":"0.25rem","lg":"0.5rem","xl":"0.75rem","full":"9999px"},spacing:{"space-md":"1rem","margin":"2rem","space-xs":"0.25rem","space-sm":"0.5rem","gutter":"1.5rem","space-lg":"1.5rem","margin-mobile":"1rem","gutter-mobile":"1rem","space-xl":"2.5rem"},fontFamily:{"body-sm":["Inter"],"label-caps":["Plus Jakarta Sans"],"headline-lg":["Plus Jakarta Sans"],"label-md":["Plus Jakarta Sans"],"label-lg":["Plus Jakarta Sans"],"headline-xl":["Plus Jakarta Sans"],"headline-xl-mobile":["Plus Jakarta Sans"],"body-lg":["Inter"],"title-md":["Plus Jakarta Sans"],"body-md":["Inter"],"display-hero":["Plus Jakarta Sans"],"headline-sm":["Plus Jakarta Sans"],"headline-md":["Plus Jakarta Sans"],"headline-lg-mobile":["Plus Jakarta Sans"],"display-hero-mobile":["Plus Jakarta Sans"]},fontSize:{"body-sm":["13px",{"lineHeight":"20px","fontWeight":"400"}],"label-caps":["11px",{"lineHeight":"16px","fontWeight":"700"}],"headline-lg":["32px",{"lineHeight":"40px","fontWeight":"700"}],"label-md":["12px",{"lineHeight":"16px","fontWeight":"600"}],"label-lg":["14px",{"lineHeight":"20px","fontWeight":"600"}],"headline-xl":["40px",{"lineHeight":"48px","fontWeight":"700"}],"headline-xl-mobile":["30px",{"lineHeight":"38px","fontWeight":"700"}],"body-lg":["18px",{"lineHeight":"28px","fontWeight":"400"}],"title-md":["16px",{"lineHeight":"24px","fontWeight":"600"}],"body-md":["15px",{"lineHeight":"24px","fontWeight":"400"}],"display-hero":["56px",{"lineHeight":"64px","fontWeight":"800"}],"headline-sm":["20px",{"lineHeight":"28px","fontWeight":"600"}],"headline-md":["24px",{"lineHeight":"32px","fontWeight":"600"}],"headline-lg-mobile":["24px",{"lineHeight":"32px","fontWeight":"700"}],"display-hero-mobile":["36px",{"lineHeight":"44px","fontWeight":"800"}]}}}}</script></head><body class="bg-background font-body-md text-on-surface antialiased"><aside class="fixed left-0 top-0 h-full w-72 bg-tertiary text-on-tertiary z-50 flex flex-col justify-between shadow-[0_1px_8px_rgba(0,0,0,0.06)]"><div class="flex flex-col"><div class="h-16 px-space-lg flex items-center gap-space-sm bg-tertiary-container/30"><div class="w-9 h-9 rounded-lg bg-primary-container flex items-center justify-center text-on-primary font-headline-sm font-bold shadow-sm">RP</div><div class="flex flex-col"><span class="font-headline-sm text-title-md tracking-tight text-on-tertiary">RuangPadang</span><span class="font-label-caps text-label-caps text-secondary-fixed-dim uppercase tracking-wider">Portal Mitra Usaha</span></div></div><div class="px-space-md py-space-sm"><div class="px-space-sm py-space-xs mb-space-xs"><span class="font-label-caps text-label-caps text-tertiary-fixed-dim uppercase tracking-wider">Navigasi Kelola</span></div><nav class="flex flex-col gap-1" data-active-classes="bg-primary-container text-on-primary font-title-md shadow-sm rounded-lg"><a class="flex items-center justify-between px-space-md py-2.5 rounded-lg text-tertiary-fixed font-body-md hover:bg-tertiary-container hover:text-on-tertiary transition-all" data-path="ringkasan-overview" href="#"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-[20px]">space_dashboard</span><span>Ringkasan / Overview</span></div></a><a class="flex items-center justify-between px-space-md py-2.5 rounded-lg text-tertiary-fixed font-body-md hover:bg-tertiary-container hover:text-on-tertiary transition-all" data-path="reservasi-dan-meja" href="#"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-[20px]">table_restaurant</span><span>Reservasi &amp; Meja</span></div><span class="px-2 py-0.5 rounded-full bg-secondary-container text-on-secondary-fixed font-label-caps text-label-caps">4</span></a><a class="flex items-center justify-between px-space-md py-2.5 rounded-lg text-tertiary-fixed font-body-md hover:bg-tertiary-container hover:text-on-tertiary transition-all" data-path="manajemen-menu-katalog" href="#"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-[20px]">restaurant_menu</span><span>Manajemen Menu</span></div></a><a class="flex items-center justify-between px-space-md py-2.5 rounded-lg text-tertiary-fixed font-body-md hover:bg-tertiary-container hover:text-on-tertiary transition-all" data-path="penjualan-e-tiket-event" href="#"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-[20px]">confirmation_number</span><span>Tiket &amp; Event</span></div></a><a class="flex items-center justify-between px-space-md py-2.5 rounded-lg text-tertiary-fixed font-body-md hover:bg-tertiary-container hover:text-on-tertiary transition-all" data-path="ulasan-pengunjung" href="#"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-[20px]">reviews</span><span>Ulasan Pengunjung</span></div></a><a class="flex items-center justify-between px-space-md py-2.5 rounded-lg text-tertiary-fixed font-body-md hover:bg-tertiary-container hover:text-on-tertiary transition-all" data-path="laporan-penjualan-rekap" href="#"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-[20px]">payments</span><span>Laporan Penjualan</span></div></a><a class="flex items-center justify-between px-space-md py-2.5 rounded-lg text-tertiary-fixed font-body-md hover:bg-tertiary-container hover:text-on-tertiary transition-all" data-path="pengaturan-gerai" href="#"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-[20px]">storefront</span><span>Pengaturan Gerai</span></div></a></nav></div></div><div class="p-space-md bg-tertiary-container/40 m-space-md rounded-xl flex flex-col gap-space-xs"><div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-secondary-fixed-dim text-[20px]">verified</span><span class="font-label-lg text-label-md text-on-tertiary">Mitra Kuliner Sah</span></div><p class="font-body-sm text-body-sm text-tertiary-fixed-dim">Terintegrasi dengan Dinas Pariwisata Kota Padang</p></div></aside><div class="pl-72 flex flex-col min-h-screen"><header class="fixed top-0 left-72 right-0 h-16 bg-surface/90 backdrop-blur-xl z-40 shadow-[0_1px_8px_rgba(0,0,0,0.04)] px-space-lg flex items-center justify-between gap-space-md"><div class="flex items-center gap-space-md flex-1 max-w-xl"><div class="relative w-full max-w-md"><span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline text-[20px]">search</span><input class="w-full pl-10 pr-4 py-2 rounded-lg bg-surface-container-low text-on-surface font-body-sm placeholder:text-outline focus:outline-none focus:bg-surface-container-lowest transition-all" placeholder="Cari pesanan, nomor meja, tamu reservasi..." type="search"/></div></div><div class="flex items-center gap-space-md"><div class="hidden md:flex items-center gap-space-xs px-3 py-1.5 rounded-full bg-surface-container-low"><span class="w-2.5 h-2.5 rounded-full bg-secondary-fixed-dim"></span><span class="font-label-md text-label-md text-on-surface">Buka</span><span class="font-body-sm text-body-sm text-outline">•</span><span class="font-body-sm text-body-sm text-on-surface-variant">Menerima Reservasi</span></div><button class="relative p-2 rounded-lg text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface transition-colors" type="button"><span class="material-symbols-outlined text-[22px]">notifications</span><span class="absolute top-1.5 right-1.5 w-2 h-2 rounded-full bg-primary"></span></button><div class="flex items-center gap-space-sm pl-space-sm"><div class="text-right hidden sm:flex flex-col"><span class="font-title-md text-label-lg text-on-surface leading-snug">RM Selamat (Sejak 1949)</span><span class="font-body-sm text-label-md text-on-surface-variant">H. Firdaus Rajo Alam</span></div><div class="w-8 h-8 rounded-full bg-primary flex items-center justify-center shadow-sm"><span class="material-symbols-outlined text-on-primary text-[18px]">person</span></div></div></div></header><main class="relative pt-16 bg-surface flex-1 w-full px-space-lg py-space-lg"><div class="flex flex-col w-full pb-space-xl">
<!-- Top Breadcrumb & Actions Bar -->
<div class="flex flex-col lg:flex-row lg:items-center justify-between gap-space-md mb-space-lg">
<div class="flex flex-col">
<div class="flex items-center gap-space-xs text-on-surface-variant font-label-md text-label-md mb-1">
<span class="hover:text-primary cursor-pointer transition-colors">Dasbor Mitra</span>
<span class="material-symbols-outlined text-[16px] text-outline">chevron_right</span>
<span class="text-primary font-bold">Ulasan Pengunjung</span>
</div>
<h1 class="font-headline-lg text-headline-lg text-on-surface tracking-tight">Ulasan Pengunjung &amp; Manajemen Reputasi</h1>
<p class="font-body-md text-body-md text-on-surface-variant mt-0.5">
        Pantau respon wisatawan, kelola rating kepuasan hidangan pusaka, dan balas aspirasi pelanggan secara resmi.
      </p>
</div>
<!-- Quick Actions -->
<div class="flex items-center flex-wrap gap-space-sm">
<button class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-surface-container-low text-on-surface hover:bg-surface-container font-label-lg text-label-md transition-all shadow-sm" type="button">
<span class="material-symbols-outlined text-secondary text-[18px]">quickreply</span>
<span>Template Balasan Sopan</span>
</button>
<button class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-primary-container text-on-primary hover:bg-primary transition-all font-label-lg text-label-md shadow-sm" type="button">
<span class="material-symbols-outlined text-[18px]">picture_as_pdf</span>
<span>Ekspor Rekap (PDF)</span>
</button>
</div>
</div>
<!-- Highlights & Metric Overview Grid -->
<div class="grid grid-cols-1 lg:grid-cols-12 gap-space-lg mb-space-lg">
<!-- Overall Rating Card (7 Cols) -->
<div class="lg:col-span-7 bg-surface-container-lowest p-space-lg rounded-xl shadow-sm flex flex-col justify-between">
<div class="flex items-start justify-between border-b pb-space-sm mb-space-md border-surface-container-high">
<div>
<div class="flex items-center gap-2">
<span class="font-label-caps text-label-caps uppercase tracking-wider text-secondary">Skor Agregat Mitra</span>
<span class="px-2 py-0.5 rounded-full bg-secondary-fixed/50 text-on-secondary-fixed font-label-caps text-[10px]">Terverifikasi Dispar</span>
</div>
<h2 class="font-title-md text-title-md text-on-surface">Kepuasan Pelanggan RuangPadang</h2>
</div>
<span class="font-label-md text-label-sm text-on-surface-variant">Update 10 Menit Lalu</span>
</div>
<div class="grid grid-cols-1 sm:grid-cols-12 gap-space-md items-center">
<!-- Big Number -->
<div class="sm:col-span-5 flex flex-col items-center justify-center p-space-md bg-surface-container-low rounded-xl text-center">
<div class="text-[52px] font-extrabold leading-none tracking-tight text-primary font-headline-xl">4.95</div>
<div class="flex items-center gap-0.5 text-secondary-container text-secondary mt-2">
<span class="material-symbols-outlined text-[22px]" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="material-symbols-outlined text-[22px]" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="material-symbols-outlined text-[22px]" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="material-symbols-outlined text-[22px]" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="material-symbols-outlined text-[22px]" style="font-variation-settings: 'FILL' 1;">star_half</span>
</div>
<p class="font-label-md text-label-sm text-on-surface-variant mt-2 font-medium">Berdasarkan 2.840 Ulasan</p>
<div class="inline-flex items-center gap-1 mt-2 text-xs font-semibold text-secondary">
<span class="material-symbols-outlined text-[15px]">verified_user</span>
<span>99.2% Ulasan Autentik</span>
</div>
</div>
<!-- Rating Breakdown Bar Chart -->
<div class="sm:col-span-7 flex flex-col gap-2">
<!-- Bintang 5 -->
<div class="flex items-center gap-space-sm">
<div class="flex items-center gap-1 w-16 text-right justify-end font-label-md text-label-sm text-on-surface">
<span>5</span>
<span class="material-symbols-outlined text-[14px] text-secondary" style="font-variation-settings: 'FILL' 1;">star</span>
</div>
<div class="flex-1 h-3 rounded-full bg-surface-container-high overflow-hidden">
<div class="h-full bg-primary-container rounded-full" style="width: 88%;"></div>
</div>
<span class="font-label-caps text-label-caps text-on-surface w-12 text-right">88% (2.499)</span>
</div>
<!-- Bintang 4 -->
<div class="flex items-center gap-space-sm">
<div class="flex items-center gap-1 w-16 text-right justify-end font-label-md text-label-sm text-on-surface">
<span>4</span>
<span class="material-symbols-outlined text-[14px] text-secondary" style="font-variation-settings: 'FILL' 1;">star</span>
</div>
<div class="flex-1 h-3 rounded-full bg-surface-container-high overflow-hidden">
<div class="h-full bg-primary-container/80 rounded-full" style="width: 10%;"></div>
</div>
<span class="font-label-caps text-label-caps text-on-surface w-12 text-right">10% (284)</span>
</div>
<!-- Bintang 3 -->
<div class="flex items-center gap-space-sm">
<div class="flex items-center gap-1 w-16 text-right justify-end font-label-md text-label-sm text-on-surface">
<span>3</span>
<span class="material-symbols-outlined text-[14px] text-secondary" style="font-variation-settings: 'FILL' 1;">star</span>
</div>
<div class="flex-1 h-3 rounded-full bg-surface-container-high overflow-hidden">
<div class="h-full bg-secondary-fixed-dim rounded-full" style="width: 1.5%;"></div>
</div>
<span class="font-label-caps text-label-caps text-on-surface w-12 text-right">1.5% (42)</span>
</div>
<!-- Bintang 2 -->
<div class="flex items-center gap-space-sm">
<div class="flex items-center gap-1 w-16 text-right justify-end font-label-md text-label-sm text-on-surface">
<span>2</span>
<span class="material-symbols-outlined text-[14px] text-secondary" style="font-variation-settings: 'FILL' 1;">star</span>
</div>
<div class="flex-1 h-3 rounded-full bg-surface-container-high overflow-hidden">
<div class="h-full bg-outline-variant rounded-full" style="width: 0.5%;"></div>
</div>
<span class="font-label-caps text-label-caps text-on-surface w-12 text-right">0.3% (9)</span>
</div>
<!-- Bintang 1 -->
<div class="flex items-center gap-space-sm">
<div class="flex items-center gap-1 w-16 text-right justify-end font-label-md text-label-sm text-on-surface">
<span>1</span>
<span class="material-symbols-outlined text-[14px] text-secondary" style="font-variation-settings: 'FILL' 1;">star</span>
</div>
<div class="flex-1 h-3 rounded-full bg-surface-container-high overflow-hidden">
<div class="h-full bg-error rounded-full" style="width: 0.2%;"></div>
</div>
<span class="font-label-caps text-label-caps text-on-surface w-12 text-right">0.2% (6)</span>
</div>
</div>
</div>
</div>
<!-- 4 Specific Aspect Meters (5 Cols) -->
<div class="lg:col-span-5 bg-surface-container-lowest p-space-lg rounded-xl shadow-sm flex flex-col justify-between">
<div>
<div class="flex items-center justify-between mb-space-sm">
<div class="flex items-center gap-2">
<div class="w-2.5 h-2.5 rounded-full bg-secondary"></div>
<h3 class="font-title-md text-title-md text-on-surface">4 Tolok Ukur Kualitas</h3>
</div>
<span class="px-2.5 py-1 rounded-full bg-secondary-fixed text-on-secondary-fixed font-label-caps text-label-caps flex items-center gap-1">
<span class="material-symbols-outlined text-[14px]">award_star</span>
            Pusaka Terpilih Disparbud
          </span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant mb-space-md">
          Evaluasi berkesinambungan kepuasan gastronomi pusaka Minang di Kota Padang.
        </p>
<div class="space-y-3.5">
<!-- Param 1 -->
<div>
<div class="flex justify-between font-label-md text-label-md mb-1 text-on-surface">
<span class="flex items-center gap-1.5"><span class="material-symbols-outlined text-[16px] text-primary">local_dining</span> Cita Rasa &amp; Keaslian Resep</span>
<span class="font-bold text-primary">5.0 / 5.0</span>
</div>
<div class="w-full bg-surface-container-high h-2 rounded-full overflow-hidden">
<div class="bg-primary h-full rounded-full" style="width: 100%;"></div>
</div>
</div>
<!-- Param 2 -->
<div>
<div class="flex justify-between font-label-md text-label-md mb-1 text-on-surface">
<span class="flex items-center gap-1.5"><span class="material-symbols-outlined text-[16px] text-secondary">sanitizer</span> Kebersihan Ruang &amp; Dapur</span>
<span class="font-bold text-on-surface">4.9 / 5.0</span>
</div>
<div class="w-full bg-surface-container-high h-2 rounded-full overflow-hidden">
<div class="bg-primary-container h-full rounded-full" style="width: 98%;"></div>
</div>
</div>
<!-- Param 3 -->
<div>
<div class="flex justify-between font-label-md text-label-md mb-1 text-on-surface">
<span class="flex items-center gap-1.5"><span class="material-symbols-outlined text-[16px] text-tertiary">sentiment_satisfied</span> Keramahan &amp; Baso-Basi</span>
<span class="font-bold text-on-surface">4.8 / 5.0</span>
</div>
<div class="w-full bg-surface-container-high h-2 rounded-full overflow-hidden">
<div class="bg-primary-container h-full rounded-full" style="width: 96%;"></div>
</div>
</div>
<!-- Param 4 -->
<div>
<div class="flex justify-between font-label-md text-label-md mb-1 text-on-surface">
<span class="flex items-center gap-1.5"><span class="material-symbols-outlined text-[16px] text-secondary">sell</span> Kesesuaian Porsi &amp; Harga</span>
<span class="font-bold text-on-surface">4.9 / 5.0</span>
</div>
<div class="w-full bg-surface-container-high h-2 rounded-full overflow-hidden">
<div class="bg-primary-container h-full rounded-full" style="width: 98%;"></div>
</div>
</div>
</div>
</div>
<div class="pt-3 mt-4 border-t border-surface-container-high flex items-center justify-between text-on-surface-variant font-body-sm text-body-sm">
<span>Kepatuhan Standar Higienis:</span>
<span class="text-primary font-bold">Grade A (Sangat Layak)</span>
</div>
</div>
</div>
<!-- Key Sentiment & Menu Keywords Cloud -->
<div class="bg-surface-container-lowest p-space-md rounded-xl shadow-sm mb-space-lg flex flex-col md:flex-row md:items-center justify-between gap-space-md">
<div class="flex items-center gap-space-sm">
<div class="w-10 h-10 rounded-lg bg-secondary-fixed/40 flex items-center justify-center text-secondary">
<span class="material-symbols-outlined text-[22px]">trending_up</span>
</div>
<div>
<h4 class="font-title-md text-title-md text-on-surface">Sorotan Kata Kunci Positif Terbanyak</h4>
<p class="font-body-sm text-body-sm text-on-surface-variant">Frasa yang paling sering dicatat pengunjung dalam 30 hari terakhir</p>
</div>
</div>
<div class="flex flex-wrap items-center gap-2">
<span class="inline-flex items-center gap-1 px-3 py-1.5 rounded-full bg-surface-container-low text-on-surface font-label-md text-label-sm hover:bg-surface-container transition-colors">
<span class="material-symbols-outlined text-secondary text-[15px]">thumb_up</span>
        Ayam Pop Gurih <strong class="text-primary">+94%</strong>
</span>
<span class="inline-flex items-center gap-1 px-3 py-1.5 rounded-full bg-surface-container-low text-on-surface font-label-md text-label-sm hover:bg-surface-container transition-colors">
<span class="material-symbols-outlined text-secondary text-[15px]">thumb_up</span>
        Sambal Tomat Hangat <strong class="text-primary">+88%</strong>
</span>
<span class="inline-flex items-center gap-1 px-3 py-1.5 rounded-full bg-surface-container-low text-on-surface font-label-md text-label-sm hover:bg-surface-container transition-colors">
<span class="material-symbols-outlined text-secondary text-[15px]">thumb_up</span>
        Sistem Hidang Bersih <strong class="text-primary">+91%</strong>
</span>
<span class="inline-flex items-center gap-1 px-3 py-1.5 rounded-full bg-surface-container-low text-on-surface font-label-md text-label-sm hover:bg-surface-container transition-colors">
<span class="material-symbols-outlined text-secondary text-[15px]">thumb_up</span>
        Pelayanan Cepat <strong class="text-primary">+86%</strong>
</span>
</div>
</div>
<!-- Filter & Search Toolbar -->
<div class="flex flex-col gap-space-sm mb-space-md">
<div class="flex flex-col lg:flex-row items-stretch lg:items-center justify-between gap-space-sm">
<!-- Search Box -->
<div class="relative flex-1 max-w-2xl">
<span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline text-[20px]">search</span>
<input class="w-full pl-10 pr-4 py-2.5 rounded-lg bg-surface-container-lowest text-on-surface font-body-sm shadow-sm placeholder:text-outline focus:outline-none focus:ring-2 focus:ring-primary/20" placeholder="Cari kata kunci dalam ulasan (misal: ayam pop, rendang, sambal, meja VIP, parkir)..." type="text"/>
</div>
<!-- Quick Filter Pills -->
<div class="flex items-center gap-2 overflow-x-auto pb-1">
<button class="px-4 py-2 rounded-full bg-primary-container text-on-primary font-label-md text-label-sm shadow-sm flex items-center gap-1.5 shrink-0">
<span>Semua Ulasan</span>
<span class="px-1.5 py-0.2 rounded-full bg-secondary-container text-on-secondary-fixed text-[11px] font-bold">2.840</span>
</button>
<button class="px-4 py-2 rounded-full bg-surface-container-lowest hover:bg-surface-container-low text-on-surface-variant font-label-md text-label-sm shadow-sm shrink-0 flex items-center gap-1.5">
<span>Belum Dibalas</span>
<span class="px-1.5 py-0.2 rounded-full bg-error-container text-on-error-container text-[11px] font-bold">12</span>
</button>
<button class="px-4 py-2 rounded-full bg-surface-container-lowest hover:bg-surface-container-low text-on-surface-variant font-label-md text-label-sm shadow-sm shrink-0 flex items-center gap-1.5">
<span class="material-symbols-outlined text-[16px]">photo_camera</span>
<span>Dengan Foto</span>
<span class="text-outline text-[12px]">(864)</span>
</button>
<button class="px-4 py-2 rounded-full bg-surface-container-lowest hover:bg-surface-container-low text-on-surface-variant font-label-md text-label-sm shadow-sm shrink-0 flex items-center gap-1.5">
<span class="material-symbols-outlined text-[16px]">flight</span>
<span>Wisatawan Luar Kota</span>
<span class="text-outline text-[12px]">(1.420)</span>
</button>
</div>
</div>
<!-- Active Tag & Rating Tier Filters -->
<div class="flex items-center justify-between flex-wrap gap-2 pt-1 text-on-surface-variant font-body-sm text-body-sm">
<div class="flex items-center gap-2">
<span class="font-label-md text-label-sm text-on-surface font-semibold">Filter Tingkat Rating:</span>
<button class="px-2.5 py-1 rounded-md bg-surface-container-low font-label-md text-xs text-primary font-bold">Semua Bintang</button>
<button class="px-2.5 py-1 rounded-md bg-surface-container-lowest font-label-md text-xs hover:bg-surface-container-low transition-colors">Bintang 5 Saja</button>
<button class="px-2.5 py-1 rounded-md bg-surface-container-lowest font-label-md text-xs hover:bg-surface-container-low transition-colors">Bintang 4 Saja</button>
<button class="px-2.5 py-1 rounded-md bg-surface-container-lowest font-label-md text-xs text-error hover:bg-error-container/40 transition-colors">Perlu Tindak Lanjut (&lt;3★)</button>
</div>
<div class="flex items-center gap-1 text-outline">
<span>Menampilkan <strong>3</strong> dari <strong>2.840</strong> ulasan autentik</span>
</div>
</div>
</div>
<!-- Review List Feed -->
<div class="flex flex-col gap-space-md">
<!-- REVIEW CARD 1: Local Verified Citizen with Photos + Official RM Selamat Reply -->
<div class="bg-surface-container-lowest p-space-lg rounded-xl shadow-sm hover:shadow-md transition-shadow">
<div class="flex flex-col md:flex-row md:items-start justify-between gap-space-sm mb-space-sm">
<!-- Reviewer Info -->
<div class="flex items-start gap-space-sm">
<div class="w-12 h-12 rounded-full bg-primary-container text-on-primary flex items-center justify-center font-bold text-headline-sm shadow-sm shrink-0">
            RK
          </div>
<div>
<div class="flex items-center flex-wrap gap-2">
<h4 class="font-title-md text-title-md text-on-surface">Rahmad Kurniawan</h4>
<span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-secondary-fixed/40 text-on-secondary-fixed font-label-caps text-label-caps font-semibold">
<span class="material-symbols-outlined text-[13px]">verified</span>
                Warga Terverifikasi PSI
              </span>
<span class="px-2 py-0.5 rounded-full bg-surface-container-high text-on-surface-variant font-label-caps text-label-caps">
                Penjelajah Level 4
              </span>
</div>
<div class="flex items-center gap-2 mt-1 text-outline font-body-sm text-body-sm">
<span>Makan di Tempat (Dine-in)</span>
<span>•</span>
<span>Meja 12 (Ruang Utama)</span>
<span>•</span>
<span>Kemarin, 13:42 WIB</span>
</div>
</div>
</div>
<!-- Rating Pill & Sentiment Badge -->
<div class="flex items-center gap-2 self-start">
<div class="flex items-center gap-0.5 px-3 py-1 rounded-full bg-surface-container-low text-secondary">
<span class="material-symbols-outlined text-[18px]" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="font-label-lg text-label-md font-bold text-on-surface">5.0</span>
</div>
<span class="px-2.5 py-1 rounded-full bg-surface-container-low text-secondary font-label-caps text-label-caps">
            Sangat Direkomendasikan
          </span>
</div>
</div>
<!-- Review Body Text -->
<div class="my-space-sm">
<p class="font-body-md text-body-md text-on-surface leading-relaxed">
          RM Selamat selalu menjadi titik wajib setiap kali singgah di Padang. Ayam Pop resep 1949 teksturnya luar biasa empuk, gurih meresap dengan aroma minyak kelapa khas yang tidak pernah berubah sejak zaman kakek saya. Sambal tomat hangat dan kuah gulai kentalnya menyatu sempurna di lidah. Pelayanan uni dan uda sigap luar biasa walau resto sedang penuh sesak di jam makan siang.
        </p>
</div>
<!-- Tagged Ordered Menu -->
<div class="flex items-center flex-wrap gap-1.5 my-space-sm text-xs">
<span class="text-outline font-label-md text-label-sm">Menu dinikmati:</span>
<span class="px-2.5 py-0.5 rounded-md bg-surface-container-low text-on-surface font-label-md">Ayam Pop Spesial (2 porsi)</span>
<span class="px-2.5 py-0.5 rounded-md bg-surface-container-low text-on-surface font-label-md">Gulai Tunjang</span>
<span class="px-2.5 py-0.5 rounded-md bg-surface-container-low text-on-surface font-label-md">Sambalado Mudo</span>
<span class="px-2.5 py-0.5 rounded-md bg-surface-container-low text-on-surface font-label-md">Es Tebak Padang</span>
</div>
<!-- Review Photo Gallery (3 Photos) -->
<div class="grid grid-cols-3 sm:grid-cols-4 md:grid-cols-6 gap-space-sm my-space-md">
<div class="aspect-square rounded-lg overflow-hidden relative shadow-sm cursor-pointer group">
<img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" data-alt="Close up photograph of authentic Minangkabau Ayam Pop served on traditional ceramic plate with rich red tomato relish sambal beside steamed warm rice inside historic Padang restaurant with warm amber ambient lighting" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDrJjJy6qbpwgZpP8V9MxL_rSxf9XxHNBIYFoBhCXh0aNckgDUmdYe8MP2y8pxh5OI3mPWAH4rE6oEhPbpLa9z1YEXuYccAxXNy3siS8zG_G5lfTVnfUXzQVNq-_OOzXFgiKZ0ZXPXnEA79_5h-aS8GPscyjW3h5ZMfRwgxLo5IKMeEMU6v4LPg41P5FwJYt1tl5DS6V_85JvVPnSDdEoSaXEWItN4Crf8XdxVLQrFg"/>
<div class="absolute inset-0 bg-primary/20 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center text-white">
<span class="material-symbols-outlined text-[20px]">zoom_in</span>
</div>
</div>
<div class="aspect-square rounded-lg overflow-hidden relative shadow-sm cursor-pointer group">
<img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" data-alt="Traditional Minang food banquet hidang meja style with dozens of stacked bowls featuring rendang daging, gulai tambusu, daun ubi rebus, and sambal on crisp white tablecloth inside heritage wooden restaurant" src="https://lh3.googleusercontent.com/aida-public/AB6AXuCKg9kDIz0U399agnar93RrD_RNO_xA22ziC4kI3BV0_2b3Pqe1WdkrmgFQd-Ngbx7tjPskK-rJSrGm2WUFAiEtaslQQyxoe4B5WlyteMJjGJs2HZl85Pz6gtZMg0jseTxh7jENy-UturhuD55dhoE8NVW7Q6T7fge8v8xloWbA-5-NCtZ2Frd-F7dmj01ijF5JoNjbK764wSBnxsa8T1NyDEevzRWyaqBxFuWw26pp"/>
<div class="absolute inset-0 bg-primary/20 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center text-white">
<span class="material-symbols-outlined text-[20px]">zoom_in</span>
</div>
</div>
<div class="aspect-square rounded-lg overflow-hidden relative shadow-sm cursor-pointer group">
<img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" data-alt="Freshly served authentic Es Tebak dessert in a glass bowl with shaved ice, bright red syrup, shredded coconut, fermented cassava tapai, and grass jelly on a vintage restaurant table" src="https://lh3.googleusercontent.com/aida-public/AB6AXuC0l7fJXQPVTen-cUgUWc0B3yE4ufreN57_9IACD2Suc1Y0MpCNmghOhD4ZYThAPJ53hs39RZmqt3-T9Jya8Fn4zSULTZTvLP22sWk242sDpTCw6X_d3EWMOYbtL_gtk06oH4w-Z6lhu_CozTTgiTlJx2l5AqrOgX0c5MUT6nnTw0s5EFq7vmhqidLlDLAveMRVNxdunY1E7DJZriVRjXAhKOVckJc5S-QEXGjspfLS"/>
<div class="absolute inset-0 bg-primary/20 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center text-white">
<span class="material-symbols-outlined text-[20px]">zoom_in</span>
</div>
</div>
</div>
<!-- OFFICIAL RESTAURANT RESPONSE BOX -->
<div class="mt-space-md p-space-md rounded-xl bg-surface-container-low border-l-4 border-primary">
<div class="flex items-center justify-between mb-1.5">
<div class="flex items-center gap-2">
<div class="w-6 h-6 rounded bg-primary text-on-primary flex items-center justify-center font-bold text-[11px]">
              RP
            </div>
<span class="font-title-md text-label-md text-on-surface font-bold">Tanggapan Resmi Pengelola • RM Selamat (Sejak 1949)</span>
<span class="material-symbols-outlined text-[15px] text-primary">verified</span>
</div>
<span class="text-xs text-outline">Kemarin, 15:10 WIB</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed pl-8">
          "Terima kasih banyak Uda Rahmad atas kunjungan setia dan apresiasi hangatnya untuk racikan Ayam Pop pusaka kami. Salam takzim untuk sekeluarga, pintu gerai kami di Jl. Pasar Gadang selalu terbuka menyambut kedatangan Uda berikutnya!"
        </p>
<div class="flex items-center justify-end gap-3 mt-2 font-label-md text-xs">
<button class="text-primary hover:underline flex items-center gap-1">
<span class="material-symbols-outlined text-[14px]">edit</span> Edit Tanggapan
          </button>
</div>
</div>
</div>
<!-- REVIEW CARD 2: Tourist from Bandung with Rendang Delivery to Hotel (Unanswered) -->
<div class="bg-surface-container-lowest p-space-lg rounded-xl shadow-sm hover:shadow-md transition-shadow">
<div class="flex flex-col md:flex-row md:items-start justify-between gap-space-sm mb-space-sm">
<!-- Reviewer Info -->
<div class="flex items-start gap-space-sm">
<div class="w-12 h-12 rounded-full bg-secondary text-on-secondary flex items-center justify-center font-bold text-headline-sm shadow-sm shrink-0">
            SS
          </div>
<div>
<div class="flex items-center flex-wrap gap-2">
<h4 class="font-title-md text-title-md text-on-surface">Siti Sarah</h4>
<span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-secondary-fixed/40 text-on-secondary-fixed font-label-caps text-label-caps font-semibold">
<span class="material-symbols-outlined text-[13px]">flight_takeoff</span>
                Wisatawan Asal Bandung
              </span>
<span class="px-2 py-0.5 rounded-full bg-surface-container-high text-on-surface-variant font-label-caps text-label-caps">
                Tamu Hotel Santika Padang
              </span>
</div>
<div class="flex items-center gap-2 mt-1 text-outline font-body-sm text-body-sm">
<span>Pesanan Bawa Pulang / Pengantaran</span>
<span>•</span>
<span>ID Order #RP-77402</span>
<span>•</span>
<span>2 Hari Lalu, 09:15 WIB</span>
</div>
</div>
</div>
<!-- Rating Pill -->
<div class="flex items-center gap-2 self-start">
<div class="flex items-center gap-0.5 px-3 py-1 rounded-full bg-surface-container-low text-secondary">
<span class="material-symbols-outlined text-[18px]" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="font-label-lg text-label-md font-bold text-on-surface">5.0</span>
</div>
<span class="px-2.5 py-1 rounded-full bg-surface-container-low text-secondary font-label-caps text-label-caps">
            Sangat Higienis
          </span>
</div>
</div>
<!-- Review Body Text -->
<div class="my-space-sm">
<p class="font-body-md text-body-md text-on-surface leading-relaxed">
          Pesan paket rendang daging vakum 4 kotak (1 kg masing-masing) untuk oleh-oleh ke Bandung, langsung diantar tepat waktu oleh staf resto ke lobi Hotel Santika Premier Padang. Kemasannya sangat rapi, higienis, kedap udara bersertifikasi, dan bumbu rendang hitam pekatnya sangat otentik tanpa bahan pengawet. Sangat praktis buat pelancong yang gak sempat mampir saat jadwal seminar padat!
        </p>
</div>
<!-- Tags -->
<div class="flex items-center flex-wrap gap-1.5 my-space-sm text-xs">
<span class="text-outline font-label-md text-label-sm">Produk Dibeli:</span>
<span class="px-2.5 py-0.5 rounded-md bg-surface-container-low text-on-surface font-label-md">Rendang Daging Sapi Vakum 1kg (x4)</span>
<span class="px-2.5 py-0.5 rounded-md bg-surface-container-low text-on-surface font-label-md">Layanan Antar Hotel Cepat</span>
</div>
<!-- Action Footer (Unreplied State) -->
<div class="mt-space-md pt-space-sm border-t border-surface-container-high flex flex-col sm:flex-row sm:items-center justify-between gap-space-sm">
<div class="flex items-center gap-2 text-error text-xs font-semibold">
<span class="w-2 h-2 rounded-full bg-error animate-pulse"></span>
<span>Menunggu Tanggapan Manajemen Mitra</span>
</div>
<div class="flex items-center gap-2">
<button class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-primary-container text-on-primary hover:bg-primary font-label-lg text-label-sm transition-all shadow-sm" onclick="document.getElementById('reply-box-2').classList.toggle('hidden')" type="button">
<span class="material-symbols-outlined text-[17px]">reply</span>
<span>Balas Ulasan Ini</span>
</button>
</div>
</div>
<!-- Interactive Collapsible Reply Input Box -->
<div class="hidden mt-space-md p-space-md bg-surface-container-low rounded-xl" id="reply-box-2">
<div class="flex items-center justify-between mb-2">
<span class="font-label-md text-label-sm text-on-surface font-bold">Tulis Balasan Resmi Mitra:</span>
<div class="flex items-center gap-2">
<span class="text-xs text-outline">Gunakan template:</span>
<button class="text-xs text-primary font-semibold hover:underline">Ucapan Wisatawan Luar Kota</button>
</div>
</div>
<textarea class="w-full p-3 rounded-lg bg-surface-container-lowest text-on-surface font-body-sm shadow-sm focus:outline-none focus:ring-2 focus:ring-primary/20" placeholder="Tulis ucapan terima kasih dan keramahan Minang (Baso Basi) untuk Ibu Siti Sarah..." rows="3"></textarea>
<div class="flex items-center justify-end gap-2 mt-2">
<button class="px-3 py-1.5 text-xs text-on-surface-variant font-label-md hover:bg-surface-container rounded-lg" onclick="document.getElementById('reply-box-2').classList.add('hidden')" type="button">
            Batal
          </button>
<button class="px-4 py-1.5 bg-primary-container text-on-primary text-xs font-label-md rounded-lg shadow-sm hover:bg-primary" type="button">
            Kirim Balasan Resmi
          </button>
</div>
</div>
</div>
<!-- REVIEW CARD 3: Tourist from Jakarta with Constructive Feedback (VIP Room crowded) -->
<div class="bg-surface-container-lowest p-space-lg rounded-xl shadow-sm hover:shadow-md transition-shadow">
<div class="flex flex-col md:flex-row md:items-start justify-between gap-space-sm mb-space-sm">
<!-- Reviewer Info -->
<div class="flex items-start gap-space-sm">
<div class="w-12 h-12 rounded-full bg-tertiary text-on-tertiary flex items-center justify-center font-bold text-headline-sm shadow-sm shrink-0">
            DS
          </div>
<div>
<div class="flex items-center flex-wrap gap-2">
<h4 class="font-title-md text-title-md text-on-surface">Dedi Suhendra</h4>
<span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-surface-container-high text-on-surface-variant font-label-caps text-label-caps font-semibold">
<span class="material-symbols-outlined text-[13px]">location_city</span>
                Wisatawan Jakarta
              </span>
<span class="px-2 py-0.5 rounded-full bg-secondary-fixed/40 text-on-secondary-fixed font-label-caps text-label-caps">
                Reservasi via RuangPadang
              </span>
</div>
<div class="flex items-center gap-2 mt-1 text-outline font-body-sm text-body-sm">
<span>Makan di Tempat (Rombongan 8 Orang)</span>
<span>•</span>
<span>Meja VIP R. Gadang</span>
<span>•</span>
<span>3 Hari Lalu, 12:45 WIB</span>
</div>
</div>
</div>
<!-- Rating Pill -->
<div class="flex items-center gap-2 self-start">
<div class="flex items-center gap-0.5 px-3 py-1 rounded-full bg-surface-container-low text-secondary">
<span class="material-symbols-outlined text-[18px]" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="font-label-lg text-label-md font-bold text-on-surface">4.0</span>
</div>
<span class="px-2.5 py-1 rounded-full bg-secondary-fixed/50 text-on-secondary-fixed font-label-caps text-label-caps">
            Saran Konstruktif
          </span>
</div>
</div>
<!-- Review Body Text -->
<div class="my-space-sm">
<p class="font-body-md text-body-md text-on-surface leading-relaxed">
          Rasa ayam pop dan gulai tambusu telur bebeknya juara tiada lawan, bumbu rendangnya merasuk sampai serat terdalam. Namun di jam makan siang area lorong menuju meja VIP sangat padat antrean pengunjung tanpa reservasi. Untung saya dan rombongan kantor sudah amankan meja lewat fitur e-reservasi RuangPadang, jadi langsung dipersilakan masuk tanpa antre berdiri. Masukan untuk pengelola: mohon dibuatkan jalur khusus terpisah bagi tamu reservasi agar tidak bertumpuk di pintu gerai utama.
        </p>
</div>
<!-- Tags -->
<div class="flex items-center flex-wrap gap-1.5 my-space-sm text-xs">
<span class="text-outline font-label-md text-label-sm">Sorotan Kunjungan:</span>
<span class="px-2.5 py-0.5 rounded-md bg-surface-container-low text-on-surface font-label-md">Gulai Tambusu Telur</span>
<span class="px-2.5 py-0.5 rounded-md bg-surface-container-low text-on-surface font-label-md">Ayam Pop Spesial</span>
<span class="px-2.5 py-0.5 rounded-md bg-surface-container-low text-on-surface font-label-md">Sistem Antrean &amp; Flow Tamu</span>
</div>
<!-- Action Footer -->
<div class="mt-space-md pt-space-sm border-t border-surface-container-high flex flex-col sm:flex-row sm:items-center justify-between gap-space-sm">
<div class="flex items-center gap-2 text-secondary text-xs font-semibold">
<span class="material-symbols-outlined text-[16px]">priority_high</span>
<span>Komentar Berharga untuk Optimasi Alur Pengunjung</span>
</div>
<div class="flex items-center gap-2">
<button class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-primary-container text-on-primary hover:bg-primary font-label-lg text-label-sm transition-all shadow-sm" onclick="document.getElementById('reply-box-3').classList.toggle('hidden')" type="button">
<span class="material-symbols-outlined text-[17px]">edit_note</span>
<span>Tulis Tanggapan Resmi</span>
</button>
</div>
</div>
<!-- Interactive Collapsible Reply Input Box -->
<div class="hidden mt-space-md p-space-md bg-surface-container-low rounded-xl" id="reply-box-3">
<div class="flex items-center justify-between mb-2">
<span class="font-label-md text-label-sm text-on-surface font-bold">Draft Tanggapan untuk Pak Dedi Suhendra:</span>
<div class="flex items-center gap-2">
<span class="text-xs text-outline">Gunakan template:</span>
<button class="text-xs text-primary font-semibold hover:underline">Apresiasi Masukan Fasilitas</button>
</div>
</div>
<textarea class="w-full p-3 rounded-lg bg-surface-container-lowest text-on-surface font-body-sm shadow-sm focus:outline-none focus:ring-2 focus:ring-primary/20" placeholder="Tulis permohonan maaf dan solusi perbaikan alur meja VIP..." rows="3">Yth. Bapak Dedi Suhendra, terima kasih atas ulasan membangun dan kehadiran rombongan di RM Selamat. Masukan Bapak terkait flow antrean meja VIP telah kami tindak lanjuti bersama tim operasional lapangan dengan memasang signage barrier khusus bagi tamu reservasi RuangPadang per besok pagi. Kami tunggu kedatangan Bapak kembali di Padang!</textarea>
<div class="flex items-center justify-end gap-2 mt-2">
<button class="px-3 py-1.5 text-xs text-on-surface-variant font-label-md hover:bg-surface-container rounded-lg" onclick="document.getElementById('reply-box-3').classList.add('hidden')" type="button">
            Tutup
          </button>
<button class="px-4 py-1.5 bg-primary-container text-on-primary text-xs font-label-md rounded-lg shadow-sm hover:bg-primary" type="button">
            Kirim Jawaban Resmi
          </button>
</div>
</div>
</div>
</div>
<!-- Pagination and Footer Meta -->
<div class="flex flex-col sm:flex-row items-center justify-between gap-space-sm mt-space-lg pt-space-md border-t border-surface-container-high">
<div class="text-on-surface-variant font-body-sm text-body-sm">
      Menampilkan halaman <strong>1</strong> dari <strong>948</strong> (2.840 total ulasan)
    </div>
<div class="flex items-center gap-1">
<button class="p-2 rounded-lg bg-surface-container-low text-outline cursor-not-allowed">
<span class="material-symbols-outlined text-[18px]">chevron_left</span>
</button>
<button class="w-9 h-9 rounded-lg bg-primary-container text-on-primary font-label-md text-label-sm font-bold shadow-sm">1</button>
<button class="w-9 h-9 rounded-lg bg-surface-container-lowest hover:bg-surface-container text-on-surface font-label-md text-label-sm">2</button>
<button class="w-9 h-9 rounded-lg bg-surface-container-lowest hover:bg-surface-container text-on-surface font-label-md text-label-sm">3</button>
<span class="px-2 text-outline">...</span>
<button class="w-9 h-9 rounded-lg bg-surface-container-lowest hover:bg-surface-container text-on-surface font-label-md text-label-sm">948</button>
<button class="p-2 rounded-lg bg-surface-container-lowest hover:bg-surface-container text-on-surface shadow-sm">
<span class="material-symbols-outlined text-[18px]">chevron_right</span>
</button>
</div>
</div>
</div></main></div></body></html>
    <div class="mt-6">
        {{ $reviews->links() }}
    </div>
@endsection
