@extends('layouts.app')

@section('title', 'Kontak')

@section('content')

{{-- PASTE ISI UTAMA DARI code.html DI SINI --}}<body class="bg-surface font-body-md text-on-surface antialiased min-h-screen flex flex-col selection:bg-primary-fixed selection:text-on-primary-fixed"><header class="fixed top-0 left-0 right-0 w-full z-50 bg-surface-container-lowest/90 backdrop-blur-xl shadow-[0_1px_8px_rgba(0,0,0,0.04)]"><div class="h-20 max-w-[1280px] mx-auto px-gutter flex items-center justify-between gap-space-md"><div class="flex items-center gap-space-md flex-shrink-0"><a class="flex items-center gap-space-sm group" data-path="beranda" href="#"><img alt="Modern minimalist geometric logo for RuangPadang with stylized Minangkabau Gonjong curved roofs and clean typography. Brand logo. - Primary color: #8b1e26
- Font: plusJakartaSans
- Mode: light
- Roundness: rounded-md
" class="h-8 w-auto object-contain" src="https://lh3.googleusercontent.com/aida/AEtjO1UalgpmU81USAAlE-HwkGjhdmBKkHxKkeIYJ6TzYcQVCvcmRFloUteRddHR0jwowUfuaOiP0LMdlFhgGnT87SAswzDF6RFS5SVrCkj7od3LGDAnu0etusGMzwvoLrHa-UWBpJcnC0xvEHDMWhAHoV_xtq5pJ684aA0cIQ1spacZ06WeIRtE_FZ5SP1bcarK84mP9jD6F3Y2UUXLTpSVZMMugsSvvgTK0bQVpXBPX7N--XkorlmzB-ItT1Kk"/><div class="flex flex-col"><span class="font-headline-sm text-headline-sm text-primary leading-tight tracking-tight">RuangPadang</span><span class="font-label-caps text-label-caps text-on-surface-variant tracking-wider uppercase">Kota Padang</span></div></a></div><nav class="hidden xl:flex items-center gap-space-lg" data-active-classes="text-primary font-bold"><a class="font-label-lg text-label-lg text-on-surface-variant hover:text-on-surface transition-colors py-1" data-path="beranda" href="#">Beranda</a><a class="font-label-lg text-label-lg text-on-surface-variant hover:text-on-surface transition-colors py-1" data-path="destinasi-wisata" href="#">Destinasi Wisata</a><a class="font-label-lg text-label-lg text-on-surface-variant hover:text-on-surface transition-colors py-1" data-path="kuliner-khas" href="#">Kuliner Khas</a><a aria-current="page" class="transition-colors py-1 text-primary font-bold" data-path="event-&amp;-budaya" href="#">Event &amp; Budaya</a><a class="font-label-lg text-label-lg text-on-surface-variant hover:text-on-surface transition-colors py-1" data-path="laporan-warga" href="#">Laporan Warga</a><a class="font-label-lg text-label-lg text-on-surface-variant hover:text-on-surface transition-colors py-1" data-path="tentang-kami" href="#">Tentang Kami</a></nav><div class="flex items-center gap-space-sm flex-shrink-0"><button aria-label="Cari Informasi" class="p-space-xs rounded-lg text-on-surface-variant hover:bg-surface-container hover:text-on-surface transition-colors flex items-center justify-center" type="button"><span class="material-symbols-outlined text-[22px]">search</span></button><div class="flex items-center gap-space-xs px-2 py-1 rounded-lg bg-surface-container text-on-surface font-label-md text-label-md"><span class="material-symbols-outlined text-[16px] text-on-surface-variant">language</span><span>ID</span></div><a class="hidden sm:inline-flex items-center gap-space-xs px-3.5 py-2 rounded-lg bg-secondary-container text-on-secondary-container hover:bg-secondary-fixed-dim font-label-md text-label-md transition-all" data-path="laporan-warga" href="#"><span class="material-symbols-outlined text-[18px]">campaign</span><span>Buat Laporan</span></a><a class="hidden md:inline-flex items-center px-4 py-2 rounded-lg bg-primary-container text-on-primary hover:bg-primary font-label-md text-label-md transition-all shadow-[0_2px_8px_rgba(107,2,18,0.15)]" data-path="masuk" href="#"><span>Masuk / Daftar</span></a><div class="w-8 h-8 rounded-full bg-primary flex items-center justify-center flex-shrink-0"><span class="material-symbols-outlined text-on-primary text-[18px]">person</span></div></div></div></header><main class="w-full pt-20 bg-surface flex-1"><div class="flex flex-col w-full">
<!-- Subtle Background Pattern Accent -->
<div class="relative w-full overflow-hidden">
<!-- Ambient Cultural Atmosphere Orbs -->
<div class="absolute -top-32 -left-20 w-96 h-96 rounded-full bg-primary/5 blur-3xl pointer-events-none"></div>
<div class="absolute top-96 -right-24 w-80 h-80 rounded-full bg-secondary-container/20 blur-3xl pointer-events-none"></div>
<div class="max-w-[1280px] mx-auto px-gutter py-space-md">
<!-- Breadcrumb Navigation -->
<nav aria-label="Breadcrumb" class="flex items-center gap-space-xs text-on-surface-variant font-label-md text-label-md mb-space-lg">
<a class="hover:text-primary transition-colors flex items-center gap-1" href="#">
<span class="material-symbols-outlined text-[16px]">home</span>
<span>Beranda</span>
</a>
<span class="material-symbols-outlined text-[14px]">chevron_right</span>
<a class="hover:text-primary transition-colors" href="#">Event &amp; Budaya</a>
<span class="material-symbols-outlined text-[14px]">chevron_right</span>
<span class="text-primary font-bold">Kalender Event Kota Padang 2025</span>
</nav>
<!-- Hero Header & Kharisma Event Nusantara Highlight -->
<section class="relative rounded-2xl bg-surface-container-lowest p-space-lg md:p-space-xl shadow-sm mb-space-xl overflow-hidden">
<!-- Minang Roof Motif Watermark Angle -->
<div class="absolute top-0 right-0 w-96 h-96 opacity-[0.03] pointer-events-none text-primary">
<svg class="w-full h-full" fill="currentColor" viewbox="0 0 100 100">
<polygon points="50,0 90,80 10,80"></polygon>
<polygon points="30,10 70,10 50,60"></polygon>
</svg>
</div>
<div class="flex flex-col lg:flex-row lg:items-end justify-between gap-space-lg relative z-10">
<div class="max-w-3xl">
<div class="flex flex-wrap items-center gap-space-xs mb-space-sm">
<span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-primary-fixed text-on-primary-fixed font-label-caps text-label-caps tracking-wider uppercase">
<span class="material-symbols-outlined text-[14px]">verified</span>
                Kalender Pariwisata &amp; Kebudayaan Resmi Kota Padang 2025
              </span>
<span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-secondary-fixed text-on-secondary-fixed font-label-caps text-label-caps tracking-wider uppercase">
<span class="material-symbols-outlined text-[14px] text-secondary">stars</span>
                Kementerian Pariwisata RI (KEN)
              </span>
</div>
<h1 class="font-display-hero text-display-hero-mobile md:text-display-hero text-primary tracking-tight leading-tight">
              Rayakan Semarak Ranah Minang: Agenda Festival &amp; Seni Budaya Sepanjang Tahun
            </h1>
<p class="font-body-lg text-body-lg text-on-surface-variant mt-space-sm leading-relaxed">
              Temukan denyut pesona pesisir barat Sumatra melalui kurasi 30+ festival akbar tahunan. Dari kemegahan parade tari piring kolosal, kompetisi dayung perahu naga berskala internasional, hingga tradisi sastra lisan selawat dulang dan aroma legendaris marandang pusaka.
            </p>
</div>
<!-- Quick Stat Badge / Download Quick Link -->
<div class="flex flex-col sm:flex-row lg:flex-col items-start lg:items-end gap-space-sm flex-shrink-0">
<div class="bg-surface-container-low px-space-md py-space-sm rounded-xl flex items-center gap-space-sm">
<div class="w-10 h-10 rounded-lg bg-primary-container text-on-primary flex items-center justify-center">
<span class="material-symbols-outlined text-[20px]">calendar_month</span>
</div>
<div>
<p class="font-headline-sm text-headline-sm text-on-surface leading-none">38 Agenda</p>
<p class="font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider">Terkurasi 2025</p>
</div>
</div>
<a class="inline-flex items-center gap-space-xs font-label-md text-label-md text-primary hover:text-primary-container transition-colors py-1" href="#download-panduan">
<span class="material-symbols-outlined text-[18px]">file_download</span>
<span>Unduh Kalender PDF Resmi</span>
</a>
</div>
</div>
<!-- 3 Spotlight Cards for Top Ken & Signature Festivals -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-space-md mt-space-xl">
<!-- Spotlight 1 -->
<div class="group relative rounded-xl bg-surface-container-low p-space-md overflow-hidden transition-all duration-300 hover:shadow-md hover:-translate-y-0.5">
<div class="absolute top-0 left-0 w-1.5 h-full bg-primary"></div>
<div class="flex items-center justify-between gap-space-xs mb-space-xs">
<span class="px-2 py-0.5 rounded-full bg-secondary-container text-on-secondary-container font-label-caps text-label-caps">KEN 2025</span>
<span class="font-label-caps text-label-caps text-primary uppercase">Tiket Terbuka</span>
</div>
<h2 class="font-title-md text-title-md text-on-surface group-hover:text-primary transition-colors">Festival Siti Nurbaya 2025</h2>
<p class="font-body-sm text-body-sm text-on-surface-variant flex items-center gap-1 mt-1">
<span class="material-symbols-outlined text-[16px]">location_on</span>
<span>Jembatan Siti Nurbaya &amp; Taplau</span>
</p>
<div class="flex items-center justify-between mt-space-md pt-space-xs text-on-surface font-label-md text-label-md">
<span class="flex items-center gap-1 text-on-surface-variant">
<span class="material-symbols-outlined text-[16px]">calendar_today</span>
                18 - 22 Juli 2025
              </span>
<span class="text-primary font-bold">Detail →</span>
</div>
</div>
<!-- Spotlight 2 -->
<div class="group relative rounded-xl bg-surface-container-low p-space-md overflow-hidden transition-all duration-300 hover:shadow-md hover:-translate-y-0.5">
<div class="absolute top-0 left-0 w-1.5 h-full bg-secondary-fixed-dim"></div>
<div class="flex items-center justify-between gap-space-xs mb-space-xs">
<span class="px-2 py-0.5 rounded-full bg-surface-container-highest text-on-surface-variant font-label-caps text-label-caps">Internasional</span>
<span class="font-label-caps text-label-caps text-on-secondary-container bg-secondary-fixed/50 px-2 py-0.5 rounded-full">Akses Gratis</span>
</div>
<h2 class="font-title-md text-title-md text-on-surface group-hover:text-primary transition-colors">Padang Int. Dragon Boat Ke-19</h2>
<p class="font-body-sm text-body-sm text-on-surface-variant flex items-center gap-1 mt-1">
<span class="material-symbols-outlined text-[16px]">location_on</span>
<span>Banda Bakali &amp; Muaro Padang</span>
</p>
<div class="flex items-center justify-between mt-space-md pt-space-xs text-on-surface font-label-md text-label-md">
<span class="flex items-center gap-1 text-on-surface-variant">
<span class="material-symbols-outlined text-[16px]">calendar_today</span>
                1 - 4 Agustus 2025
              </span>
<span class="text-primary font-bold">Detail →</span>
</div>
</div>
<!-- Spotlight 3 -->
<div class="group relative rounded-xl bg-surface-container-low p-space-md overflow-hidden transition-all duration-300 hover:shadow-md hover:-translate-y-0.5">
<div class="absolute top-0 left-0 w-1.5 h-full bg-primary-container"></div>
<div class="flex items-center justify-between gap-space-xs mb-space-xs">
<span class="px-2 py-0.5 rounded-full bg-surface-container-highest text-on-surface-variant font-label-caps text-label-caps">Cagar Budaya</span>
<span class="font-label-caps text-label-caps text-on-secondary-container bg-secondary-fixed/50 px-2 py-0.5 rounded-full">Akses Gratis</span>
</div>
<h2 class="font-title-md text-title-md text-on-surface group-hover:text-primary transition-colors">Serenade Teluk Bayur &amp; Keroncong</h2>
<p class="font-body-sm text-body-sm text-on-surface-variant flex items-center gap-1 mt-1">
<span class="material-symbols-outlined text-[16px]">location_on</span>
<span>Dermaga Cagar Batang Arau</span>
</p>
<div class="flex items-center justify-between mt-space-md pt-space-xs text-on-surface font-label-md text-label-md">
<span class="flex items-center gap-1 text-on-surface-variant">
<span class="material-symbols-outlined text-[16px]">calendar_today</span>
                12 - 14 September 2025
              </span>
<span class="text-primary font-bold">Detail →</span>
</div>
</div>
</div>
</section>
<!-- Calendar Strip Overview & Quick Month Navigator -->
<section class="bg-surface-container-lowest rounded-2xl p-space-md mb-space-lg shadow-sm">
<div class="flex flex-col md:flex-row md:items-center justify-between gap-space-sm mb-space-md pb-space-sm">
<div>
<div class="flex items-center gap-space-xs">
<span class="w-2.5 h-2.5 rounded-full bg-primary"></span>
<span class="font-label-caps text-label-caps uppercase tracking-wider text-on-surface-variant">Jadwal Kalender Terdekat</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Juli &amp; Agustus 2025: Musim Festival Puncak</h3>
</div>
<div class="flex items-center gap-2">
<span class="font-label-md text-label-md text-on-surface-variant">Keterangan:</span>
<span class="inline-flex items-center gap-1 font-label-caps text-label-caps text-primary"><span class="w-2 h-2 rounded-full bg-primary"></span> Event KEN</span>
<span class="inline-flex items-center gap-1 font-label-caps text-label-caps text-secondary"><span class="w-2 h-2 rounded-full bg-secondary-container"></span> HUT Padang</span>
</div>
</div>
<!-- Mini Calendar Timeline Strip -->
<div class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-7 gap-space-xs">
<!-- Item 1 -->
<div class="p-space-sm rounded-xl bg-surface-container-low flex flex-col justify-between h-28">
<div class="flex items-center justify-between">
<span class="font-label-caps text-label-caps text-on-surface-variant">JUM</span>
<span class="font-title-md text-title-md text-on-surface">18 JUL</span>
</div>
<div class="p-1 rounded bg-primary-fixed text-on-primary-fixed font-label-caps text-label-caps leading-tight">
              Pembukaan Siti Nurbaya
            </div>
<span class="font-label-md text-[11px] text-primary font-bold">19:30 WIB</span>
</div>
<!-- Item 2 -->
<div class="p-space-sm rounded-xl bg-surface-container-low flex flex-col justify-between h-28">
<div class="flex items-center justify-between">
<span class="font-label-caps text-label-caps text-on-surface-variant">SAB</span>
<span class="font-title-md text-title-md text-on-surface">19 JUL</span>
</div>
<div class="p-1 rounded bg-surface-container-highest text-on-surface font-label-caps text-label-caps leading-tight">
              Karnaval Perahu Muaro
            </div>
<span class="font-label-md text-[11px] text-on-surface-variant">08:30 WIB</span>
</div>
<!-- Item 3 -->
<div class="p-space-sm rounded-xl bg-surface-container-low flex flex-col justify-between h-28">
<div class="flex items-center justify-between">
<span class="font-label-caps text-label-caps text-on-surface-variant">JUM</span>
<span class="font-title-md text-title-md text-on-surface">25 JUL</span>
</div>
<div class="p-1 rounded bg-secondary-fixed text-on-secondary-fixed font-label-caps text-label-caps leading-tight">
              Padang Rendang Fiesta
            </div>
<span class="font-label-md text-[11px] text-secondary font-bold">10:00 WIB</span>
</div>
<!-- Item 4 -->
<div class="p-space-sm rounded-xl bg-surface-container-low flex flex-col justify-between h-28">
<div class="flex items-center justify-between">
<span class="font-label-caps text-label-caps text-on-surface-variant">JUM</span>
<span class="font-title-md text-title-md text-on-surface">01 AGU</span>
</div>
<div class="p-1 rounded bg-surface-container-highest text-on-surface font-label-caps text-label-caps leading-tight">
              Dragon Boat Heat 1
            </div>
<span class="font-label-md text-[11px] text-on-surface-variant">08:00 WIB</span>
</div>
<!-- Item 5 -->
<div class="p-space-sm rounded-xl bg-primary-fixed/30 flex flex-col justify-between h-28">
<div class="flex items-center justify-between">
<span class="font-label-caps text-label-caps text-primary">KAM</span>
<span class="font-title-md text-title-md text-primary font-bold">07 AGU</span>
</div>
<div class="p-1 rounded bg-primary text-on-primary font-label-caps text-label-caps leading-tight">
              HUT Ke-356 Padang
            </div>
<span class="font-label-md text-[11px] text-primary font-bold">Pawai 1000 Piring</span>
</div>
<!-- Item 6 -->
<div class="p-space-sm rounded-xl bg-surface-container-low flex flex-col justify-between h-28">
<div class="flex items-center justify-between">
<span class="font-label-caps text-label-caps text-on-surface-variant">MIN</span>
<span class="font-title-md text-title-md text-on-surface">17 AGU</span>
</div>
<div class="p-1 rounded bg-surface-container-highest text-on-surface font-label-caps text-label-caps leading-tight">
              Pesta Rakyat Merdeka
            </div>
<span class="font-label-md text-[11px] text-on-surface-variant">Taplau Padang</span>
</div>
<!-- Item 7 -->
<div class="p-space-sm rounded-xl bg-surface-container-low flex flex-col justify-between h-28">
<div class="flex items-center justify-between">
<span class="font-label-caps text-label-caps text-on-surface-variant">KAM</span>
<span class="font-title-md text-title-md text-on-surface">28 AGU</span>
</div>
<div class="p-1 rounded bg-surface-container-highest text-on-surface font-label-caps text-label-caps leading-tight">
              Selawat Dulang Akbar
            </div>
<span class="font-label-md text-[11px] text-on-surface-variant">19:30 WIB</span>
</div>
</div>
</section>
<!-- Interactive Filter Controls & Search -->
<section class="bg-surface-container-lowest rounded-2xl p-space-md md:p-space-lg mb-space-lg shadow-sm">
<div class="flex flex-col gap-space-md">
<!-- Search Bar and View Mode Toggle -->
<div class="flex flex-col md:flex-row items-center justify-between gap-space-md">
<div class="relative w-full md:max-w-md">
<span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant text-[20px]">search</span>
<input class="w-full pl-10 pr-4 py-2.5 rounded-lg bg-surface-container-low text-on-surface placeholder:text-on-surface-variant font-body-md text-body-md focus:outline-none focus:bg-surface-container-lowest transition-all shadow-inner" placeholder="Cari festival, nama sanggar, seniman, atau venue..." type="text"/>
</div>
<!-- View Toggle -->
<div class="flex items-center gap-space-xs self-end md:self-center">
<span class="font-label-md text-label-md text-on-surface-variant mr-1">Tampilan:</span>
<div class="inline-flex rounded-lg bg-surface-container-low p-1">
<button class="inline-flex items-center gap-1 px-3 py-1.5 rounded-md bg-surface-container-lowest text-primary font-label-md text-label-md shadow-sm" type="button">
<span class="material-symbols-outlined text-[18px]">grid_view</span>
<span>Grid Kartu</span>
</button>
<button class="inline-flex items-center gap-1 px-3 py-1.5 rounded-md text-on-surface-variant hover:text-on-surface font-label-md text-label-md transition-colors" type="button">
<span class="material-symbols-outlined text-[18px]">view_timeline</span>
<span>Timeline</span>
</button>
</div>
</div>
</div>
<!-- Horizontal Month Filter Strip -->
<div>
<p class="font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider mb-space-xs">Pilih Bulan Penyelenggaraan 2025:</p>
<div class="flex items-center gap-1.5 overflow-x-auto pb-1 no-scrollbar">
<button class="px-3.5 py-1.5 rounded-full bg-surface-container-low hover:bg-surface-container text-on-surface-variant font-label-md text-label-md whitespace-nowrap transition-colors">
                Semua Bulan (38)
              </button>
<button class="px-3 py-1.5 rounded-full bg-surface-container-low hover:bg-surface-container text-on-surface-variant font-label-md text-label-md whitespace-nowrap">Jan</button>
<button class="px-3 py-1.5 rounded-full bg-surface-container-low hover:bg-surface-container text-on-surface-variant font-label-md text-label-md whitespace-nowrap">Feb</button>
<button class="px-3 py-1.5 rounded-full bg-surface-container-low hover:bg-surface-container text-on-surface-variant font-label-md text-label-md whitespace-nowrap">Mar</button>
<button class="px-3 py-1.5 rounded-full bg-surface-container-low hover:bg-surface-container text-on-surface-variant font-label-md text-label-md whitespace-nowrap">Apr</button>
<button class="px-3 py-1.5 rounded-full bg-surface-container-low hover:bg-surface-container text-on-surface-variant font-label-md text-label-md whitespace-nowrap">Mei</button>
<button class="px-3 py-1.5 rounded-full bg-surface-container-low hover:bg-surface-container text-on-surface-variant font-label-md text-label-md whitespace-nowrap">Jun</button>
<!-- Active Month -->
<button class="px-3.5 py-1.5 rounded-full bg-primary text-on-primary font-label-md text-label-md whitespace-nowrap shadow-sm flex items-center gap-1">
<span>Jul 2025</span>
<span class="w-1.5 h-1.5 rounded-full bg-secondary-container"></span>
</button>
<button class="px-3 py-1.5 rounded-full bg-surface-container-low hover:bg-surface-container text-on-surface-variant font-label-md text-label-md whitespace-nowrap">Agu</button>
<button class="px-3 py-1.5 rounded-full bg-surface-container-low hover:bg-surface-container text-on-surface-variant font-label-md text-label-md whitespace-nowrap">Sep</button>
<button class="px-3 py-1.5 rounded-full bg-surface-container-low hover:bg-surface-container text-on-surface-variant font-label-md text-label-md whitespace-nowrap">Okt</button>
<button class="px-3 py-1.5 rounded-full bg-surface-container-low hover:bg-surface-container text-on-surface-variant font-label-md text-label-md whitespace-nowrap">Nov</button>
<button class="px-3 py-1.5 rounded-full bg-surface-container-low hover:bg-surface-container text-on-surface-variant font-label-md text-label-md whitespace-nowrap">Des</button>
</div>
</div>
<!-- Secondary Filter Matrix: Dropdown-Style Selectors -->
<div class="grid grid-cols-1 sm:grid-cols-3 gap-space-sm pt-space-xs">
<!-- Category Filter -->
<div class="relative">
<label class="block font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider mb-1">Kategori Agenda</label>
<div class="relative">
<select class="w-full appearance-none bg-surface-container-low px-3.5 py-2.5 rounded-lg font-body-md text-body-md text-on-surface focus:outline-none cursor-pointer">
<option>Semua Kategori</option>
<option>Budaya &amp; Adat Minangkabau</option>
<option>Musik &amp; Seni Pertunjukan</option>
<option>Olahraga &amp; Wisata Bahari</option>
<option>Gastronomi &amp; Pasar Pusaka</option>
</select>
<span class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none text-on-surface-variant text-[20px]">expand_more</span>
</div>
</div>
<!-- Ticket Access Filter -->
<div class="relative">
<label class="block font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider mb-1">Biaya &amp; Akses Masuk</label>
<div class="relative">
<select class="w-full appearance-none bg-surface-container-low px-3.5 py-2.5 rounded-lg font-body-md text-body-md text-on-surface focus:outline-none cursor-pointer">
<option>Semua Jenis Tiket</option>
<option>Gratis (Akses Terbuka Warga)</option>
<option>Berbayar / Tiket QRIS Instan</option>
<option>Registrasi Komunitas / Peserta</option>
</select>
<span class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none text-on-surface-variant text-[20px]">expand_more</span>
</div>
</div>
<!-- Venue Filter -->
<div class="relative">
<label class="block font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider mb-1">Zona Lokasi / Venue</label>
<div class="relative">
<select class="w-full appearance-none bg-surface-container-low px-3.5 py-2.5 rounded-lg font-body-md text-body-md text-on-surface focus:outline-none cursor-pointer">
<option>Seluruh Kawasan Kota Padang</option>
<option>Kawasan Batang Arau &amp; Kota Tua</option>
<option>Pantai Padang (Taplau &amp; Muaro Lasak)</option>
<option>Jembatan Siti Nurbaya</option>
<option>GOR Haji Agus Salim</option>
<option>Taman Budaya Sumatera Barat</option>
</select>
<span class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none text-on-surface-variant text-[20px]">expand_more</span>
</div>
</div>
</div>
</div>
</section>
<!-- Section Title & Meta Header -->
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-space-xs mb-space-md">
<div>
<h2 class="font-headline-lg text-headline-lg text-on-surface">Agenda Unggulan &amp; Festival Terdekat</h2>
<p class="font-body-md text-body-md text-on-surface-variant">Menampilkan 6 festival pilihan dari kurasi Dinas Pariwisata &amp; Kebudayaan Kota Padang</p>
</div>
<div class="flex items-center gap-space-xs">
<span class="font-label-md text-label-md text-on-surface-variant">Urutkan:</span>
<button class="inline-flex items-center gap-1 font-label-md text-label-md text-primary font-bold">
<span>Tanggal Terdekat</span>
<span class="material-symbols-outlined text-[16px]">arrow_drop_down</span>
</button>
</div>
</div>
<!-- Curated Event Cards Grid (6 Main Items) -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-space-lg mb-space-xl">
<!-- CARD 1: Festival Siti Nurbaya -->
<article class="flex flex-col bg-surface-container-lowest rounded-2xl overflow-hidden shadow-sm hover:shadow-md transition-all duration-300 group">
<div class="relative aspect-[16/10] overflow-hidden">
<img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" data-alt="A grand Minangkabau festival performance at the illuminated Siti Nurbaya bridge during twilight in Padang, traditional dancers wearing gold headpieces and rich crimson maroon fabrics, vibrant crowd by the river, dramatic cinematic lighting, authentic Indonesian cultural festival vibe." src="https://lh3.googleusercontent.com/aida-public/AB6AXuAEmO6E3BrqTxDX4OmT9tgYABvaqUlgnFlY8Emk97jaJll6X9dAK4qDQECBbSNcyBluG7wq0o-lpqwc9i2p_9aKbcIalQ3F-twZUAN6Tb9RneW4NvmzwaOzPCMDa2jyav3627Cn9U_1wEtuoNQOJKJyrXGegqjo0pnUMlmEiA7sA9nEBVPs-SmewtiFT1pif_C1tuVLSdjpby6mpnOvkosOj4LR8oZX2oQke_4armtK8MVyRNQWXzsLCg"/>
<div class="absolute top-3 left-3 flex flex-wrap gap-1.5">
<span class="px-2.5 py-1 rounded-full bg-primary text-on-primary font-label-caps text-label-caps">KEN 2025</span>
<span class="px-2.5 py-1 rounded-full bg-surface-container-lowest/90 backdrop-blur-sm text-on-surface font-label-caps text-label-caps">Teater Rakyat</span>
</div>
<div class="absolute bottom-3 right-3 bg-surface-container-lowest/95 backdrop-blur-sm px-2.5 py-1 rounded-lg text-on-surface font-label-md text-label-md flex items-center gap-1">
<span class="material-symbols-outlined text-secondary text-[16px]">payments</span>
<span>Rp 25.000 / VIP</span>
</div>
</div>
<div class="p-space-md flex-1 flex flex-col justify-between">
<div>
<div class="flex items-center gap-space-xs text-primary font-label-caps text-label-caps tracking-wider uppercase mb-1">
<span class="material-symbols-outlined text-[14px]">event</span>
<span>18 - 22 Juli 2025 • 09:00 - 22:30 WIB</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface group-hover:text-primary transition-colors">
                Festival Siti Nurbaya 2025 (Edisi Akbar KEN)
              </h3>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-2 line-clamp-2">
                Pementasan kolosal sandiwara musikal Siti Nurbaya, lomba perahu naga hias Muaro, festival kuliner lauk balado, dan pameran ekonomi kreatif Sumatra Barat.
              </p>
</div>
<div class="mt-space-md pt-space-sm bg-surface-container-low -mx-space-md -mb-space-md p-space-md rounded-b-2xl">
<div class="flex items-center gap-1 text-on-surface-variant font-body-sm text-body-sm mb-space-sm">
<span class="material-symbols-outlined text-[16px] text-primary">location_on</span>
<span class="truncate">Jembatan Siti Nurbaya &amp; Muaro Padang</span>
</div>
<div class="flex items-center justify-between gap-space-xs">
<span class="font-label-caps text-[10px] text-on-surface-variant uppercase tracking-wider">Dispar Kota Padang</span>
<button class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-primary text-on-primary font-label-md text-label-md hover:bg-primary-container transition-colors shadow-sm" type="button">
<span class="material-symbols-outlined text-[16px]">qr_code</span>
<span>Pesan Tiket QR</span>
</button>
</div>
</div>
</div>
</article>
<!-- CARD 2: Padang International Dragon Boat -->
<article class="flex flex-col bg-surface-container-lowest rounded-2xl overflow-hidden shadow-sm hover:shadow-md transition-all duration-300 group">
<div class="relative aspect-[16/10] overflow-hidden">
<img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" data-alt="International dragon boat race teams furiously rowing on the canal waters in Padang Indonesia, sunny blue sky, splashes of water, red and gold ornamental dragon heads on boats, excited spectators cheering along the canal banks, dynamic sports documentary photography." src="https://lh3.googleusercontent.com/aida-public/AB6AXuAxDb8VRbnlTEZdpLA70BlFfhwwC-cv_c7cN2_5dqahOE_Cxi4KuQynH-hlbmIjjC8SKU79S6YL-mZ8iR-e-M2vKqSwzE08yWsOGQEVfcdMG1tFXMMtrm8-5wU1EpF1PoeoSUxu3V1Q_-C5bM0mMTqN_CeZg9h0_rZcpsTX3VSVwbaSpu785i_QhdbKBv-Hn8BZ1w5aQv93oC3bVRFUFTtL_KjCxXabqQ9SkUwYsPV8jOxVLDB5VEAlrw"/>
<div class="absolute top-3 left-3 flex flex-wrap gap-1.5">
<span class="px-2.5 py-1 rounded-full bg-secondary-fixed text-on-secondary-fixed font-label-caps text-label-caps">Bahari Dunia</span>
<span class="px-2.5 py-1 rounded-full bg-surface-container-lowest/90 backdrop-blur-sm text-on-surface font-label-caps text-label-caps">Kejuaraan Dayung</span>
</div>
<div class="absolute bottom-3 right-3 bg-secondary-container text-on-secondary-container px-2.5 py-1 rounded-lg font-label-md text-label-md flex items-center gap-1">
<span class="material-symbols-outlined text-[16px]">public</span>
<span>Akses Gratis</span>
</div>
</div>
<div class="p-space-md flex-1 flex flex-col justify-between">
<div>
<div class="flex items-center gap-space-xs text-primary font-label-caps text-label-caps tracking-wider uppercase mb-1">
<span class="material-symbols-outlined text-[14px]">event</span>
<span>1 - 4 Agustus 2025 • 08:00 WIB</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface group-hover:text-primary transition-colors">
                Padang International Dragon Boat 2025
              </h3>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-2 line-clamp-2">
                Ajang tahunan ke-19 mempertemukan puluhan tim dayung dari negara ASEAN, Eropa, dan kontingen se-Nusantara memperebutkan Piala Bergilir Walikota Padang.
              </p>
</div>
<div class="mt-space-md pt-space-sm bg-surface-container-low -mx-space-md -mb-space-md p-space-md rounded-b-2xl">
<div class="flex items-center gap-1 text-on-surface-variant font-body-sm text-body-sm mb-space-sm">
<span class="material-symbols-outlined text-[16px] text-primary">location_on</span>
<span class="truncate">Kanal Banjir Banda Bakali &amp; Cimpago</span>
</div>
<div class="flex items-center justify-between gap-space-xs">
<span class="font-label-caps text-[10px] text-on-surface-variant uppercase tracking-wider">PODSI &amp; Dispora Padang</span>
<button class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-surface-container-highest text-on-surface font-label-md text-label-md hover:bg-surface-container transition-colors" type="button">
<span class="material-symbols-outlined text-[16px]">info</span>
<span>Jadwal Race</span>
</button>
</div>
</div>
</div>
</article>
<!-- CARD 3: Pawai Alek Nagari & 1000 Penari Piring -->
<article class="flex flex-col bg-surface-container-lowest rounded-2xl overflow-hidden shadow-sm hover:shadow-md transition-all duration-300 group">
<div class="relative aspect-[16/10] overflow-hidden">
<img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" data-alt="Massive synchronized traditional Minangkabau plate dance performance with a thousand dancers in scarlet red and gold costumes holding ceramic saucers along a broad avenue in Padang, festive parade, cultural celebration, sunlight reflecting on brass accessories, epic aerial wide angle." src="https://lh3.googleusercontent.com/aida-public/AB6AXuCp6CMymt5oMoxRgDSpOS8G16TYGvTeLQND-jIg5hJGAgp0I4tN3wDHxEMKXtpJw63Jt8kSe0iqrZrPS_2wzd9Fj7KozK6Lu3Cp4SxmcbwLOdiw8zvme1zfWD3IuNQGreGDHUTKXjjfWiw2TTqCRivxiwvDAd-MP3UtTTPnZ1PQVc0G3QAJ37fOOQ84kduytvw34M1w0itkJHHX1R75x7-DXPW7vJpdQpKlU4ScZY1DhFltzDFrNJbxRQ"/>
<div class="absolute top-3 left-3 flex flex-wrap gap-1.5">
<span class="px-2.5 py-1 rounded-full bg-primary-container text-on-primary font-label-caps text-label-caps">Rekor Budaya</span>
<span class="px-2.5 py-1 rounded-full bg-secondary-fixed text-on-secondary-fixed font-label-caps text-label-caps">HUT Kota Padang</span>
</div>
<div class="absolute bottom-3 right-3 bg-surface-container-lowest/95 backdrop-blur-sm px-2.5 py-1 rounded-lg text-on-surface font-label-md text-label-md flex items-center gap-1">
<span class="material-symbols-outlined text-secondary text-[16px]">celebration</span>
<span>Terbuka Bebas</span>
</div>
</div>
<div class="p-space-md flex-1 flex flex-col justify-between">
<div>
<div class="flex items-center gap-space-xs text-primary font-label-caps text-label-caps tracking-wider uppercase mb-1">
<span class="material-symbols-outlined text-[14px]">event</span>
<span>7 Agustus 2025 • 14:00 - 18:00 WIB</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface group-hover:text-primary transition-colors">
                Pawai Alek Nagari &amp; Parade 1000 Tari Piring
              </h3>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-2 line-clamp-2">
                Perayaan akbar Hari Jadi Kota Padang ke-356. Kolaborasi sanggar nagari dengan gemerlap arak-arakan bundo kanduang menjunjung jinjangan dulang pusaka.
              </p>
</div>
<div class="mt-space-md pt-space-sm bg-surface-container-low -mx-space-md -mb-space-md p-space-md rounded-b-2xl">
<div class="flex items-center gap-1 text-on-surface-variant font-body-sm text-body-sm mb-space-sm">
<span class="material-symbols-outlined text-[16px] text-primary">location_on</span>
<span class="truncate">Jl. Sudirman hingga RTH Lapangan Imam Bonjol</span>
</div>
<div class="flex items-center justify-between gap-space-xs">
<span class="font-label-caps text-[10px] text-on-surface-variant uppercase tracking-wider">Pemko Padang &amp; LKAAM</span>
<button class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-surface-container-highest text-on-surface font-label-md text-label-md hover:bg-surface-container transition-colors" type="button">
<span class="material-symbols-outlined text-[16px]">map</span>
<span>Rute Pawai</span>
</button>
</div>
</div>
</div>
</article>
<!-- CARD 4: Padang Kuliner & Rendang Fiesta -->
<article class="flex flex-col bg-surface-container-lowest rounded-2xl overflow-hidden shadow-sm hover:shadow-md transition-all duration-300 group">
<div class="relative aspect-[16/10] overflow-hidden">
<img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" data-alt="Open-air culinary festival by Padang beach at sunset with large traditional iron cauldrons stirring dark caramelized rendang over woodfire, smoke rising gently, rows of bamboo food stalls serving spicy Minang delicacies, golden twilight sky, food photography editorial style." src="https://lh3.googleusercontent.com/aida-public/AB6AXuAVWLIOHQ7UhIfaT0QGy_d-9_eN2_sExKBgmclljLnYDI1iJkUlllkNZ4DCFjI_mDOEdlopW4enawaK44sMm_vjFRoMe5Qy6tPE6xzEr5AR4bT5rPqj5Xepw2dMvJ4lWw2GXw6SeViF0VAOU2fJ8SpT8hFB50uwG8oCtAcwjtxRNyHHZdgEKmanXCkeSSIhnitxcMlgoB-MpK59dw3ZNT1uualHspoeRFjMSdSNFtTfpFCV7nyR893F1Q"/>
<div class="absolute top-3 left-3 flex flex-wrap gap-1.5">
<span class="px-2.5 py-1 rounded-full bg-surface-container-lowest/90 backdrop-blur-sm text-on-surface font-label-caps text-label-caps">Gastronomi Pusaka</span>
<span class="px-2.5 py-1 rounded-full bg-secondary-container text-on-secondary-container font-label-caps text-label-caps">Demo Marandang</span>
</div>
<div class="absolute bottom-3 right-3 bg-surface-container-lowest/95 backdrop-blur-sm px-2.5 py-1 rounded-lg text-on-surface font-label-md text-label-md flex items-center gap-1">
<span class="material-symbols-outlined text-secondary text-[16px]">local_activity</span>
<span>Tiket Masuk Gratis</span>
</div>
</div>
<div class="p-space-md flex-1 flex flex-col justify-between">
<div>
<div class="flex items-center gap-space-xs text-primary font-label-caps text-label-caps tracking-wider uppercase mb-1">
<span class="material-symbols-outlined text-[14px]">event</span>
<span>25 - 27 Juli 2025 • 10:00 - 21:00 WIB</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface group-hover:text-primary transition-colors">
                Padang Kuliner &amp; Rendang Fiesta 2025
              </h3>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-2 line-clamp-2">
                Eksplorasi rasa autentik rendang dari 11 kecamatan se-Kota Padang, lomba marandang kuali gadang, festival soto padang, dan pasar jajan pusaka khas pesisir.
              </p>
</div>
<div class="mt-space-md pt-space-sm bg-surface-container-low -mx-space-md -mb-space-md p-space-md rounded-b-2xl">
<div class="flex items-center gap-1 text-on-surface-variant font-body-sm text-body-sm mb-space-sm">
<span class="material-symbols-outlined text-[16px] text-primary">location_on</span>
<span class="truncate">Plaza Parkir Pantai Purus (Muaro Lasak)</span>
</div>
<div class="flex items-center justify-between gap-space-xs">
<span class="font-label-caps text-[10px] text-on-surface-variant uppercase tracking-wider">Dinas Koperasi &amp; UMKM</span>
<button class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-secondary-container text-on-secondary-container font-label-md text-label-md hover:bg-secondary-fixed-dim transition-colors" type="button">
<span class="material-symbols-outlined text-[16px]">shopping_bag</span>
<span>Voucher Digital</span>
</button>
</div>
</div>
</div>
</article>
<!-- CARD 5: Serenade Teluk Bayur & Batavia-Minang Jazz -->
<article class="flex flex-col bg-surface-container-lowest rounded-2xl overflow-hidden shadow-sm hover:shadow-md transition-all duration-300 group">
<div class="relative aspect-[16/10] overflow-hidden">
<img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" data-alt="Intimate night jazz and keroncong concert stage setup on old Dutch colonial river docks in Batang Arau Padang, warm fairy lights, historic old town facades in background, musicians playing double bass, acoustic guitar, and talempong percussion, cozy atmosphere." src="https://lh3.googleusercontent.com/aida-public/AB6AXuAx7xd5GuRFsGkipcqgSEFt2lffBH6z8fUqubR53x56V4w19iDKe2XYgb41EQubHLQWAJ0MdqwG0YXW5gsrrQPnD0A0j8f06hSMbQd6UHEj-empeT8DUWwcM5QKssbwvcEZDFurXLsklI8z8FDpsxapvBShzcU59hmTR7lU4R9Wt-Sk4CZgjwqAuNHG0aGcRj_djfGIrMyZd393vqRgAJODC3gm4LWffHvgB726YcA_ETH1cB40BM8wrw"/>
<div class="absolute top-3 left-3 flex flex-wrap gap-1.5">
<span class="px-2.5 py-1 rounded-full bg-primary-fixed text-on-primary-fixed font-label-caps text-label-caps">Musik Lintas Era</span>
<span class="px-2.5 py-1 rounded-full bg-surface-container-lowest/90 backdrop-blur-sm text-on-surface font-label-caps text-label-caps">Cagar Budaya</span>
</div>
<div class="absolute bottom-3 right-3 bg-surface-container-lowest/95 backdrop-blur-sm px-2.5 py-1 rounded-lg text-on-surface font-label-md text-label-md flex items-center gap-1">
<span class="material-symbols-outlined text-secondary text-[16px]">confirmation_number</span>
<span>Presale Rp 50.000</span>
</div>
</div>
<div class="p-space-md flex-1 flex flex-col justify-between">
<div>
<div class="flex items-center gap-space-xs text-primary font-label-caps text-label-caps tracking-wider uppercase mb-1">
<span class="material-symbols-outlined text-[14px]">event</span>
<span>12 - 14 September 2025 • 16:00 - 23:00 WIB</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface group-hover:text-primary transition-colors">
                Serenade Teluk Bayur &amp; Batavia-Minang Jazz
              </h3>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-2 line-clamp-2">
                Harmoni musikal bernuansa retro nostalgia di tepi sungai Batang Arau, menghadirkan musisi jazz nasional, orkes keroncong Minang, dan pameran foto arsip pelabuhan kuno.
              </p>
</div>
<div class="mt-space-md pt-space-sm bg-surface-container-low -mx-space-md -mb-space-md p-space-md rounded-b-2xl">
<div class="flex items-center gap-1 text-on-surface-variant font-body-sm text-body-sm mb-space-sm">
<span class="material-symbols-outlined text-[16px] text-primary">location_on</span>
<span class="truncate">Dermaga Cagar Budaya Batang Arau</span>
</div>
<div class="flex items-center justify-between gap-space-xs">
<span class="font-label-caps text-[10px] text-on-surface-variant uppercase tracking-wider">Komunitas Pusaka Padang</span>
<button class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-primary text-on-primary font-label-md text-label-md hover:bg-primary-container transition-colors shadow-sm" type="button">
<span class="material-symbols-outlined text-[16px]">airplane_ticket</span>
<span>Beli Tiket</span>
</button>
</div>
</div>
</div>
</article>
<!-- CARD 6: Festival Selawat Dulang & Randai Klasik -->
<article class="flex flex-col bg-surface-container-lowest rounded-2xl overflow-hidden shadow-sm hover:shadow-md transition-all duration-300 group">
<div class="relative aspect-[16/10] overflow-hidden">
<img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" data-alt="Traditional Minangkabau Randai theater circle performance at night under open amphitheater lighting at Taman Budaya Padang, actors in black galembong baggy trousers clapping their legs in rhythm, center stage dramatic dialogue, cultural heritage documentary style." src="https://lh3.googleusercontent.com/aida-public/AB6AXuDZcNwp93xLAILIQFmWE-tqxHGpqEvPn5iPsgupY8PNF2-vJ4ZwdAwoEyiPnKO1ZZLKzY_0DqHNFNEgY2l-NyN0VmYFfGByMYqbMDGio-k7tXsEQx4JJB4Rc-zPQNC5M01Tf8lkgrB28NY94DpXnKUJOcQ9k2BtSeU9QFQwmKbuRDP2kM5QOD24Q5KOYXvwGYcO1hM6DZ-Hq0htoqOnY0jw202u83Yl_S_D69z5TM0uKiU_HDbnpI9Uwg"/>
<div class="absolute top-3 left-3 flex flex-wrap gap-1.5">
<span class="px-2.5 py-1 rounded-full bg-surface-container-highest text-on-surface font-label-caps text-label-caps">Tradisi Lisan</span>
<span class="px-2.5 py-1 rounded-full bg-secondary-fixed text-on-secondary-fixed font-label-caps text-label-caps">Teater Randai</span>
</div>
<div class="absolute bottom-3 right-3 bg-secondary-container text-on-secondary-container px-2.5 py-1 rounded-lg font-label-md text-label-md flex items-center gap-1">
<span class="material-symbols-outlined text-[16px]">celebration</span>
<span>Akses Gratis</span>
</div>
</div>
<div class="p-space-md flex-1 flex flex-col justify-between">
<div>
<div class="flex items-center gap-space-xs text-primary font-label-caps text-label-caps tracking-wider uppercase mb-1">
<span class="material-symbols-outlined text-[14px]">event</span>
<span>28 - 30 Agustus 2025 • 19:30 WIB</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface group-hover:text-primary transition-colors">
                Festival Selawat Dulang &amp; Randai Klasik
              </h3>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-2 line-clamp-2">
                Apresiasi sastra lisan berbalas syair keagamaan dengan iringan ketukan talam kuningan, dipadu dengan gelar lingkar Randai karya sanggar-sanggar maestro Sumbar.
              </p>
</div>
<div class="mt-space-md pt-space-sm bg-surface-container-low -mx-space-md -mb-space-md p-space-md rounded-b-2xl">
<div class="flex items-center gap-1 text-on-surface-variant font-body-sm text-body-sm mb-space-sm">
<span class="material-symbols-outlined text-[16px] text-primary">location_on</span>
<span class="truncate">Panggung Utama Taman Budaya Sumatera Barat</span>
</div>
<div class="flex items-center justify-between gap-space-xs">
<span class="font-label-caps text-[10px] text-on-surface-variant uppercase tracking-wider">UPTD Taman Budaya Sumbar</span>
<button class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-surface-container-highest text-on-surface font-label-md text-label-md hover:bg-surface-container transition-colors" type="button">
<span class="material-symbols-outlined text-[16px]">schedule</span>
<span>Rundown Acara</span>
</button>
</div>
</div>
</div>
</article>
</div>
<!-- Pagination / Load More Dynamic Indicator -->
<div class="flex flex-col items-center justify-center gap-space-sm mb-space-xl">
<p class="font-body-sm text-body-sm text-on-surface-variant">Menampilkan 6 dari 38 agenda terverifikasi untuk tahun 2025</p>
<button class="inline-flex items-center gap-space-xs px-6 py-3 rounded-xl bg-surface-container-lowest hover:bg-surface-container text-primary font-label-lg text-label-lg shadow-sm transition-all hover:shadow" type="button">
<span class="material-symbols-outlined text-[20px]">refresh</span>
<span>Muat Lebih Banyak Agenda Festival</span>
</button>
</div>
<!-- Visitor Support, Submission, and PDF Guide Center -->
<section class="grid grid-cols-1 lg:grid-cols-12 gap-space-lg mb-space-xl" id="download-panduan">
<!-- Left: Download E-Calendar of Events PDF 2025 (7 Cols) -->
<div class="lg:col-span-7 bg-primary text-on-primary rounded-2xl p-space-lg md:p-space-xl relative overflow-hidden flex flex-col justify-between shadow-md">
<!-- Gonjong Shape Graphic Watermark -->
<div class="absolute -bottom-10 -right-10 w-72 h-72 opacity-10 pointer-events-none">
<svg fill="currentColor" viewbox="0 0 100 100">
<path d="M0,100 L50,10 L100,100 Z"></path>
</svg>
</div>
<div class="relative z-10 max-w-xl">
<span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-secondary-container text-on-secondary-container font-label-caps text-label-caps uppercase tracking-wider mb-space-sm">
              Edisi Resmi Dinas Pariwisata
            </span>
<h3 class="font-headline-lg text-headline-lg text-on-primary">
              Buku Panduan &amp; Jadwal Lengkap: E-Calendar of Events Padang 2025
            </h3>
<p class="font-body-md text-body-md text-on-primary-container mt-space-xs leading-relaxed">
              Panduan terintegrasi berformat PDF interaktif memuat denah kantong parkir resmi, rute koridor armada Trans Padang menuju setiap venue, peta kuliner sekitar, hingga nomor darurat siaga pariwisata.
            </p>
<!-- Feature Bullet Chips -->
<div class="grid grid-cols-1 sm:grid-cols-2 gap-space-xs my-space-md font-body-sm text-body-sm text-surface-container-lowest">
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-secondary-container text-[18px]">directions_bus</span>
<span>Peta Koridor Trans Padang</span>
</div>
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-secondary-container text-[18px]">local_parking</span>
<span>Zona Parkir &amp; Tarif Resmi</span>
</div>
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-secondary-container text-[18px]">restaurant</span>
<span>Rekomendasi Kuliner Terdekat</span>
</div>
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-secondary-container text-[18px]">verified_user</span>
<span>Hotline Siaga Wisata 112</span>
</div>
</div>
</div>
<div class="relative z-10 flex flex-wrap items-center gap-space-sm pt-space-md border-t border-primary-container">
<button class="inline-flex items-center gap-space-xs px-5 py-2.5 rounded-xl bg-secondary-container text-on-secondary-container hover:bg-secondary-fixed-dim font-label-lg text-label-lg transition-all shadow-sm" type="button">
<span class="material-symbols-outlined text-[20px]">download</span>
<span>Unduh Buku Panduan PDF (14.2 MB)</span>
</button>
<button class="inline-flex items-center gap-space-xs px-4 py-2.5 rounded-xl bg-primary-container text-on-primary hover:bg-primary font-label-md text-label-md transition-colors" type="button">
<span class="material-symbols-outlined text-[18px]">share</span>
<span>Bagikan Tautan</span>
</button>
</div>
</div>
<!-- Right: Community Event Submission & Sapta Pesona Guide (5 Cols) -->
<div class="lg:col-span-5 flex flex-col gap-space-md">
<!-- Box 1: Ajukan Event Komunitas -->
<div class="bg-surface-container-lowest rounded-2xl p-space-lg shadow-sm">
<div class="w-10 h-10 rounded-xl bg-primary-fixed text-on-primary-fixed flex items-center justify-center mb-space-sm">
<span class="material-symbols-outlined text-[22px]">festival</span>
</div>
<h4 class="font-headline-sm text-headline-sm text-on-surface">Punya Agenda Komunitas atau Sanggar?</h4>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-1 leading-relaxed">
              Daftarkan festival, pameran seni, atau perlombaan tradisi komunitas Anda ke dalam kurasi resmi Dinas Pariwisata Kota Padang untuk mendapatkan publikasi portal RuangPadang dan fasilitas perizinan terpadu.
            </p>
<div class="mt-space-md">
<a class="inline-flex items-center gap-space-xs px-4 py-2 rounded-lg bg-surface-container-high hover:bg-surface-container-highest text-primary font-label-md text-label-md transition-colors" href="#">
<span>Ajukan Event Komunitas</span>
<span class="material-symbols-outlined text-[16px]">arrow_forward</span>
</a>
</div>
</div>
<!-- Box 2: Etika & Sapta Pesona Berwisata -->
<div class="bg-surface-container-low rounded-2xl p-space-md">
<div class="flex items-center gap-space-xs mb-space-xs">
<span class="material-symbols-outlined text-secondary text-[20px]">chevron_left</span>
<h5 class="font-title-md text-title-md text-on-surface">Panduan Kenyamanan &amp; Etika Berwisata</h5>
</div>
<ul class="space-y-1.5 font-body-sm text-body-sm text-on-surface-variant">
<li class="flex items-start gap-2">
<span class="material-symbols-outlined text-primary text-[16px] mt-0.5">check_circle</span>
<span>Mengenakan pakaian sopan dan menghormati tata krama ranah Minangkabau.</span>
</li>
<li class="flex items-start gap-2">
<span class="material-symbols-outlined text-primary text-[16px] mt-0.5">check_circle</span>
<span>Menjaga kebersihan dengan membuang sampah pada tempat pilah di sekitar venue.</span>
</li>
<li class="flex items-start gap-2">
<span class="material-symbols-outlined text-primary text-[16px] mt-0.5">check_circle</span>
<span>Menggunakan transaksi non-tunai (QRIS) pada gerai festival untuk kemudahan transaksi.</span>
</li>
</ul>
</div>
</div>
</section>
<!-- Padang Tourism Information Map & Location Anchor -->
<section class="bg-surface-container-lowest rounded-2xl p-space-lg shadow-sm mb-space-xl">
<div class="flex flex-col md:flex-row md:items-center justify-between gap-space-md mb-space-md">
<div>
<span class="font-label-caps text-label-caps uppercase tracking-wider text-on-surface-variant">Peta Sebaran Lokasi Acara</span>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Jelajahi Venue Festival Kota Padang</h3>
</div>
<div class="flex flex-wrap items-center gap-2">
<span class="px-3 py-1 rounded-full bg-surface-container text-on-surface font-label-md text-label-md">Muaro &amp; Taplau (14 Event)</span>
<span class="px-3 py-1 rounded-full bg-surface-container text-on-surface font-label-md text-label-md">Kota Tua &amp; Batang Arau (8 Event)</span>
<span class="px-3 py-1 rounded-full bg-surface-container text-on-surface font-label-md text-label-md">Taman Budaya (9 Event)</span>
</div>
</div>
<!-- Static Map Component Container -->
<div class="w-full h-72 rounded-xl bg-surface-container overflow-hidden shadow-inner relative flex items-center justify-center" data-location="Kawasan Muaro Pantai Padang, Padang, Sumatera Barat" style="">
<!-- Fallback Visual Content if Map Overlay renders -->
<div class="absolute inset-0 bg-surface-container-high/40 backdrop-blur-[1px] flex flex-col items-center justify-center p-space-md text-center">
<div class="w-12 h-12 rounded-full bg-primary text-on-primary flex items-center justify-center shadow-lg mb-2">
<span class="material-symbols-outlined text-[24px]">map</span>
</div>
<p class="font-title-md text-title-md text-on-surface">Peta Interaktif Titik Festival &amp; Sentra Wisata</p>
<p class="font-body-sm text-body-sm text-on-surface-variant max-w-md mt-1">
              Kawasan Pantai Padang (Taplau), Jembatan Siti Nurbaya, dan Cagar Budaya Batang Arau dapat diakses dalam radius 10 menit menggunakan Trans Padang Koridor 1.
            </p>
<button class="mt-space-sm inline-flex items-center gap-1 px-4 py-1.5 rounded-lg bg-primary text-on-primary font-label-md text-label-md shadow-sm" type="button">
<span class="material-symbols-outlined text-[16px]">navigation</span>
<span>Buka Peta Navigasi Lengkap</span>
</button>
</div>
</div>
</section>
</div>
</div>
</div></main>
@endsection
