@extends('layouts.app')

@section('title', 'Kontak')

@section('content')

{{-- PASTE ISI UTAMA DARI code.html DI SINI --}}
<!DOCTYPE html>

<html lang="id"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<meta content="web_standard" name="shell-type"/>
<title>Tentang Kami &amp; Kontak Resmi - RuangPadang</title>
<link href="https://fonts.googleapis.com" rel="preconnect"/>
<link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&amp;family=Plus+Jakarta+Sans:wght@500;600;700;800&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<style>
    @layer base {
      html, body { margin: 0; padding: 0; }
      body { overscroll-behavior: none; }
      main > :first-child { margin-top: 0 !important; }
      main > :last-child { margin-bottom: 0 !important; }
    }
    ::-webkit-scrollbar { display: none; }
  </style>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<script id="tailwind-config">
    tailwind.config = {
      darkMode: "class",
      theme: {
        extend: {
          colors: {
            "surface-bright": "#f9f9f6",
            "primary-container": "#8b1e26",
            "on-primary-fixed": "#410007",
            "tertiary-fixed": "#e1e2e6",
            "inverse-surface": "#2f312f",
            "inverse-on-surface": "#f1f1ee",
            "surface-container-lowest": "#ffffff",
            "surface-container-highest": "#e2e3e0",
            "tertiary-container": "#46494c",
            "on-background": "#1a1c1b",
            "surface-tint": "#a93539",
            "tertiary-fixed-dim": "#c5c6ca",
            "outline-variant": "#debfbe",
            "primary-fixed-dim": "#ffb3b1",
            "primary": "#6b0212",
            "surface-container-high": "#e8e8e5",
            "on-surface-variant": "#574140",
            "on-secondary-container": "#715300",
            "on-secondary-fixed-variant": "#5c4300",
            "secondary-fixed": "#ffdfa0",
            "on-error-container": "#93000a",
            "on-tertiary": "#ffffff",
            "on-secondary-fixed": "#261a00",
            "surface-container": "#eeeeeb",
            "on-error": "#ffffff",
            "error-container": "#ffdad6",
            "on-tertiary-fixed": "#191c1f",
            "surface-container-low": "#f4f4f1",
            "secondary-fixed-dim": "#f6be39",
            "surface": "#f9f9f6",
            "on-primary": "#ffffff",
            "surface-dim": "#dadad7",
            "on-primary-fixed-variant": "#881c24",
            "on-secondary": "#ffffff",
            "primary-fixed": "#ffdad8",
            "inverse-primary": "#ffb3b1",
            "secondary-container": "#ffc641",
            "surface-variant": "#e2e3e0",
            "error": "#ba1a1a",
            "on-surface": "#1a1c1b",
            "background": "#f9f9f6",
            "outline": "#8b7170",
            "on-tertiary-container": "#b6b8bc",
            "on-primary-container": "#ff9d9b",
            "tertiary": "#303336",
            "on-tertiary-fixed-variant": "#44474a",
            "secondary": "#795900"
          },
          borderRadius: {
            DEFAULT: "0.25rem",
            lg: "0.5rem",
            xl: "0.75rem",
            "2xl": "1rem",
            "3xl": "1.5rem",
            full: "9999px"
          },
          fontFamily: {
            "headline-md": ["Plus Jakarta Sans", "sans-serif"],
            "label-md": ["Plus Jakarta Sans", "sans-serif"],
            "label-caps": ["Plus Jakarta Sans", "sans-serif"],
            "headline-xl-mobile": ["Plus Jakarta Sans", "sans-serif"],
            "display-hero": ["Plus Jakarta Sans", "sans-serif"],
            "headline-xl": ["Plus Jakarta Sans", "sans-serif"],
            "body-sm": ["Inter", "sans-serif"],
            "headline-lg-mobile": ["Plus Jakarta Sans", "sans-serif"],
            "headline-sm": ["Plus Jakarta Sans", "sans-serif"],
            "body-lg": ["Inter", "sans-serif"],
            "label-lg": ["Plus Jakarta Sans", "sans-serif"],
            "headline-lg": ["Plus Jakarta Sans", "sans-serif"],
            "title-md": ["Plus Jakarta Sans", "sans-serif"],
            "display-hero-mobile": ["Plus Jakarta Sans", "sans-serif"],
            "body-md": ["Inter", "sans-serif"]
          }
        }
      }
    };
  </script>
</head>
<body class="bg-surface font-body-md text-on-surface antialiased">
<!-- Top Navigation Bar -->
<header class="fixed top-0 left-0 right-0 w-full z-50 bg-surface-container-lowest/90 backdrop-blur-md shadow-[0_1px_8px_rgba(0,0,0,0.04)] border-b border-surface-container">
<div class="h-20 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex items-center justify-between gap-4">
<div class="flex items-center gap-8">
<a class="flex items-center gap-2.5 focus:outline-none" data-path="beranda" href="#">
<img alt="Logo RuangPadang" class="h-8 w-auto object-contain" src="https://lh3.googleusercontent.com/aida/AEtjO1UalgpmU81USAAlE-HwkGjhdmBKkHxKkeIYJ6TzYcQVCvcmRFloUteRddHR0jwowUfuaOiP0LMdlFhgGnT87SAswzDF6RFS5SVrCkj7od3LGDAnu0etusGMzwvoLrHa-UWBpJcnC0xvEHDMWhAHoV_xtq5pJ684aA0cIQ1spacZ06WeIRtE_FZ5SP1bcarK84mP9jD6F3Y2UUXLTpSVZMMugsSvvgTK0bQVpXBPX7N--XkorlmzB-ItT1Kk"/>
<div class="flex flex-col">
<span class="font-headline-sm text-headline-sm text-primary tracking-tight font-bold leading-tight">RuangPadang</span>
<span class="font-label-caps text-label-caps text-on-surface-variant tracking-wider uppercase">Kota Padang</span>
</div>
</a>
<nav class="hidden xl:flex items-center gap-6" data-active-classes="text-primary font-bold border-b-2 border-primary">
<a class="font-label-lg text-label-lg text-on-surface-variant hover:text-primary py-2 transition-colors" data-path="beranda" href="#">Beranda</a>
<a class="font-label-lg text-label-lg text-on-surface-variant hover:text-primary py-2 transition-colors" data-path="destinasi-wisata" href="#">Destinasi Wisata</a>
<a class="font-label-lg text-label-lg text-on-surface-variant hover:text-primary py-2 transition-colors" data-path="kuliner-khas" href="#">Kuliner Khas</a>
<a class="font-label-lg text-label-lg text-on-surface-variant hover:text-primary py-2 transition-colors" data-path="event-&amp;-budaya" href="#">Event &amp; Budaya</a>
<a class="font-label-lg text-label-lg text-on-surface-variant hover:text-primary py-2 transition-colors" data-path="laporan-warga" href="#">Laporan Warga</a>
<a class="font-label-lg text-label-lg text-primary font-bold border-b-2 border-primary py-2 transition-colors" data-path="tentang-kami" href="#">Tentang Kami</a>
</nav>
</div>
<div class="flex items-center gap-3">
<button aria-label="Pencarian" class="p-2 text-on-surface-variant hover:text-on-surface rounded-lg hover:bg-surface-container transition-colors" type="button">
<span class="material-symbols-outlined text-[22px]">search</span>
</button>
<div class="hidden sm:flex items-center px-2 py-1 rounded bg-surface-container font-label-caps text-label-caps text-on-surface-variant font-bold">ID</div>
<a class="hidden md:inline-flex items-center gap-1.5 bg-secondary text-on-secondary hover:bg-on-secondary-container px-4 py-2 rounded-lg font-label-lg text-label-lg transition-all shadow-sm" data-path="laporan-warga" href="#">
<span class="material-symbols-outlined text-[18px]">campaign</span>
<span>Buat Laporan</span>
</a>
<a class="inline-flex items-center bg-primary-container text-on-primary hover:bg-primary px-4 py-2 rounded-lg font-label-lg text-label-lg transition-colors shadow-sm" data-path="masuk" href="#">
          Masuk / Daftar
        </a>
<div class="w-8 h-8 rounded-full bg-primary flex items-center justify-center text-on-primary shadow-sm">
<span class="material-symbols-outlined text-[18px]">person</span>
</div>
</div>
</div>
</header>
<main class="w-full pt-20 bg-surface min-h-screen">
<!-- SECTION 1: HERO SECTION SELARAS BERANDA -->
<div class="relative w-full bg-gradient-to-br from-[#8b1e26] via-[#6e131b] to-[#45090e] text-on-primary overflow-hidden pt-10 pb-28 sm:pb-32">
<!-- Minangkabau Decorative Accent Geometry -->
<div class="absolute inset-0 opacity-10 pointer-events-none" style="background-image: radial-gradient(circle at 80% 20%, #ffc641 0%, transparent 45%), radial-gradient(circle at 10% 80%, #ffffff 0%, transparent 40%);"></div>
<div class="absolute -right-24 -top-24 w-96 h-96 rounded-full bg-secondary/20 blur-3xl pointer-events-none"></div>
<div class="absolute -left-20 bottom-0 w-80 h-80 rounded-full bg-black/30 blur-2xl pointer-events-none"></div>
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
<!-- Breadcrumb -->
<nav class="flex items-center gap-1.5 text-white/80 font-label-md text-xs sm:text-sm mb-8">
<a class="hover:text-white transition-colors flex items-center gap-1" data-path="beranda" href="#">
<span class="material-symbols-outlined text-[16px]">home</span>
            Beranda
          </a>
<span class="material-symbols-outlined text-[14px] text-white/50">chevron_right</span>
<span class="text-white/80">Pemerintah Kota Padang</span>
<span class="material-symbols-outlined text-[14px] text-white/50">chevron_right</span>
<span class="text-white font-semibold">Tentang RuangPadang &amp; Kontak Resmi</span>
</nav>
<!-- Badge & Main Hero Text -->
<div class="max-w-3xl">
<div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/15 border border-white/30 text-white font-label-caps text-xs tracking-wider uppercase mb-5 backdrop-blur-sm">
<span class="material-symbols-outlined text-[15px] text-secondary-fixed">verified</span>
            PORTAL RESMI PEMERINTAH KOTA PADANG &amp; INISIATIF SMART CITY
          </div>
<h1 class="font-headline-xl text-3xl sm:text-4xl lg:text-5xl font-extrabold text-white tracking-tight leading-tight sm:leading-snug mb-5">
            Mewujudkan Padang Madani yang Sejahtera, Unggul, dan Berkelanjutan
          </h1>
<p class="font-body-lg text-base sm:text-lg text-white/90 leading-relaxed max-w-3xl font-normal">
            Mengenal inisiatif <strong class="text-white font-semibold">RuangPadang</strong> sebagai ekosistem digital terpadu ibu kota Sumatera Barat. Platform konvergensi pelayanan publik modern, promosi kekayaan pusaka Minangkabau, kemitraan ekonomi kerakyatan UMKM, serta kanal keterbukaan informasi dan aspirasi warga secara real-time.
          </p>
</div>
</div>
</div>
<!-- FLOATING STAT METRICS CARD CONTAINER -->
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-16 sm:-mt-20 relative z-20 mb-16">
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
<!-- Stat 1 -->
<div class="bg-surface-container-lowest rounded-2xl p-6 shadow-lg shadow-black/[0.04] border border-surface-container-high/60 hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
<div class="w-12 h-12 rounded-xl bg-primary/10 flex items-center justify-center text-primary mb-4">
<span class="material-symbols-outlined text-[26px]">groups</span>
</div>
<div class="font-headline-lg text-3xl font-extrabold text-on-surface tracking-tight mb-1">
            930.000+
          </div>
<div class="font-title-md text-sm font-bold text-primary mb-1">Penduduk Terlayani</div>
<p class="font-body-sm text-xs text-on-surface-variant leading-relaxed">Tersebar di 11 Kecamatan &amp; 104 Kelurahan administratif Kota Padang.</p>
</div>
<!-- Stat 2 -->
<div class="bg-surface-container-lowest rounded-2xl p-6 shadow-lg shadow-black/[0.04] border border-surface-container-high/60 hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
<div class="w-12 h-12 rounded-xl bg-secondary/15 flex items-center justify-center text-secondary mb-4">
<span class="material-symbols-outlined text-[26px]">history_edu</span>
</div>
<div class="font-headline-lg text-3xl font-extrabold text-on-surface tracking-tight mb-1">
            355 Tahun
          </div>
<div class="font-title-md text-sm font-bold text-secondary mb-1">Sejarah Kota</div>
<p class="font-body-sm text-xs text-on-surface-variant leading-relaxed">Berdiri sejak peristiwa perlawanan rakyat 7 Agustus 1669 di Muaro Padang.</p>
</div>
<!-- Stat 3 -->
<div class="bg-surface-container-lowest rounded-2xl p-6 shadow-lg shadow-black/[0.04] border border-surface-container-high/60 hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
<div class="w-12 h-12 rounded-xl bg-primary/10 flex items-center justify-center text-primary mb-4">
<span class="material-symbols-outlined text-[26px]">hub</span>
</div>
<div class="font-headline-lg text-3xl font-extrabold text-on-surface tracking-tight mb-1">
            100%
          </div>
<div class="font-title-md text-sm font-bold text-primary mb-1">Interkoneksi Sistem</div>
<p class="font-body-sm text-xs text-on-surface-variant leading-relaxed">Sinkronisasi SP4N-LAPOR, Satu Data Padang, dan Portal RuangPadang.</p>
</div>
<!-- Stat 4 -->
<div class="bg-surface-container-lowest rounded-2xl p-6 shadow-lg shadow-black/[0.04] border border-surface-container-high/60 hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
<div class="w-12 h-12 rounded-xl bg-secondary/15 flex items-center justify-center text-secondary mb-4">
<span class="material-symbols-outlined text-[26px]">stars</span>
</div>
<div class="font-headline-lg text-3xl font-extrabold text-on-surface tracking-tight mb-1">
            Indeks 3.82
          </div>
<div class="font-title-md text-sm font-bold text-secondary mb-1">Predikat Sangat Baik</div>
<p class="font-body-sm text-xs text-on-surface-variant leading-relaxed">Sistem Pemerintahan Berbasis Elektronik (SPBE) Kementerian PAN-RB.</p>
</div>
</div>
</div>
<!-- SECTION 2: FALSAFAH & VISI KOTA (ADAT BASANDI SYARAK) -->
<section class="w-full bg-surface-container-low py-16">
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
<!-- Falsafah Quote Card -->
<div class="relative bg-surface-container-lowest rounded-2xl p-8 sm:p-10 lg:p-12 shadow-sm border border-surface-container border-l-4 border-l-[#8b1e26] mb-14 overflow-hidden">
<div class="absolute -right-12 -bottom-12 opacity-5 pointer-events-none text-primary">
<span class="material-symbols-outlined text-[260px]">mosque</span>
</div>
<div class="max-w-3xl relative z-10">
<div class="flex items-center gap-2 mb-3">
<span class="material-symbols-outlined text-secondary text-[20px]">auto_awesome</span>
<span class="font-label-caps text-xs text-secondary font-bold uppercase tracking-widest">Falsafah Luhur Minangkabau</span>
</div>
<h2 class="font-headline-lg text-2xl sm:text-3xl lg:text-4xl text-[#8b1e26] font-bold mb-4 tracking-tight leading-snug">
              "Adat Basandi Syarak, Syarak Basandi Kitabullah"
            </h2>
<p class="font-body-md text-sm sm:text-base text-on-surface-variant leading-relaxed">
              Pembangunan Kota Padang berlandaskan keselarasan antara adat istiadat leluhur yang santun, nilai keagamaan yang universal, serta kemajuan teknologi perkotaan. RuangPadang menghadirkan ruang publik digital yang memanusiakan warga dan memuliakan kebudayaan.
            </p>
</div>
<!-- Vision Statement Pill -->
<div class="mt-8 p-6 bg-surface-container-low rounded-xl border border-surface-container relative z-10">
<div class="flex items-start gap-4">
<div class="w-12 h-12 rounded-xl bg-primary text-on-primary flex items-center justify-center shrink-0 shadow-sm">
<span class="material-symbols-outlined text-[24px]">flag</span>
</div>
<div>
<span class="font-label-caps text-xs text-primary tracking-wider uppercase font-bold">Visi Kota Padang 2024 – 2029</span>
<p class="font-headline-sm text-base sm:text-lg text-on-surface font-bold mt-1 leading-snug">
                  "Mewujudkan Kota Padang Sebagai Kota Pendidikan, Perdagangan, dan Pariwisata yang Maju, Berdaya Saing, Religius, dan Berbudaya"
                </p>
</div>
</div>
</div>
</div>
<!-- 4 PILAR MISI STRATEGIS -->
<div class="mb-8">
<div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-surface-container font-label-caps text-xs text-primary font-bold tracking-wider uppercase mb-2">
<span class="material-symbols-outlined text-[16px]">account_tree</span>
            Misi Pembangunan
          </div>
<h3 class="font-headline-lg text-2xl sm:text-3xl text-on-surface font-bold">4 Pilar Misi Strategis</h3>
<p class="font-body-md text-sm text-on-surface-variant mt-1">Arah pembangunan prioritas dalam melayani warga dan menggerakkan potensi Ranah Minang.</p>
</div>
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
<!-- Pilar 1 -->
<div class="bg-surface-container-lowest p-6 rounded-2xl shadow-sm border border-surface-container flex flex-col justify-between hover:-translate-y-1 transition-all duration-200">
<div>
<div class="w-12 h-12 rounded-xl bg-primary/10 flex items-center justify-center text-primary mb-4">
<span class="material-symbols-outlined text-[26px]">devices</span>
</div>
<div class="font-label-caps text-xs text-primary font-bold uppercase tracking-wider mb-1.5">PILAR 01</div>
<h4 class="font-title-md text-base font-bold text-on-surface mb-2">Smart Governance &amp; Transparansi</h4>
<p class="font-body-sm text-xs text-on-surface-variant leading-relaxed">
                Penyelenggaraan birokrasi digital yang akuntabel, bebas hambatan, transparan, dan tanggap terhadap setiap pengaduan warga.
              </p>
</div>
<div class="mt-6 pt-4 border-t border-surface-container flex items-center justify-between text-primary font-label-md text-xs font-semibold">
<span>Integrasi Digital</span>
<span class="material-symbols-outlined text-[16px]">arrow_forward</span>
</div>
</div>
<!-- Pilar 2 -->
<div class="bg-surface-container-lowest p-6 rounded-2xl shadow-sm border border-surface-container flex flex-col justify-between hover:-translate-y-1 transition-all duration-200">
<div>
<div class="w-12 h-12 rounded-xl bg-secondary/15 flex items-center justify-center text-secondary mb-4">
<span class="material-symbols-outlined text-[26px]">kayaking</span>
</div>
<div class="font-label-caps text-xs text-secondary font-bold uppercase tracking-wider mb-1.5">PILAR 02</div>
<h4 class="font-title-md text-base font-bold text-on-surface mb-2">Pariwisata Bahari &amp; Budaya</h4>
<p class="font-body-sm text-xs text-on-surface-variant leading-relaxed">
                Optimalisasi pesisir Pantai Padang, gugusan pulau Mandeh terdekat, Kota Tua Padang, dan pelestarian cagar budaya pusaka.
              </p>
</div>
<div class="mt-6 pt-4 border-t border-surface-container flex items-center justify-between text-secondary font-label-md text-xs font-semibold">
<span>Pesona Ranah Minang</span>
<span class="material-symbols-outlined text-[16px]">arrow_forward</span>
</div>
</div>
<!-- Pilar 3 -->
<div class="bg-surface-container-lowest p-6 rounded-2xl shadow-sm border border-surface-container flex flex-col justify-between hover:-translate-y-1 transition-all duration-200">
<div>
<div class="w-12 h-12 rounded-xl bg-primary/10 flex items-center justify-center text-primary mb-4">
<span class="material-symbols-outlined text-[26px]">storefront</span>
</div>
<div class="font-label-caps text-xs text-primary font-bold uppercase tracking-wider mb-1.5">PILAR 03</div>
<h4 class="font-title-md text-base font-bold text-on-surface mb-2">UMKM &amp; Gastronomi Halal</h4>
<p class="font-body-sm text-xs text-on-surface-variant leading-relaxed">
                Peningkatan daya saing sentra rendang, kuliner khas Minangkabau, dan pengrajin lokal melalui digitalisasi pasar dan sertifikasi.
              </p>
</div>
<div class="mt-6 pt-4 border-t border-surface-container flex items-center justify-between text-primary font-label-md text-xs font-semibold">
<span>Ekonomi Berkelanjutan</span>
<span class="material-symbols-outlined text-[16px]">arrow_forward</span>
</div>
</div>
<!-- Pilar 4 -->
<div class="bg-surface-container-lowest p-6 rounded-2xl shadow-sm border border-surface-container flex flex-col justify-between hover:-translate-y-1 transition-all duration-200">
<div>
<div class="w-12 h-12 rounded-xl bg-secondary/15 flex items-center justify-center text-secondary mb-4">
<span class="material-symbols-outlined text-[26px]">shield</span>
</div>
<div class="font-label-caps text-xs text-secondary font-bold uppercase tracking-wider mb-1.5">PILAR 04</div>
<h4 class="font-title-md text-base font-bold text-on-surface mb-2">Kota Tangguh Bencana</h4>
<p class="font-body-sm text-xs text-on-surface-variant leading-relaxed">
                Penguatan infrastruktur mitigasi gempa &amp; tsunami, jalur evakuasi cerdas, ketahanan iklim pesisir, dan tata ruang humanis.
              </p>
</div>
<div class="mt-6 pt-4 border-t border-surface-container flex items-center justify-between text-secondary font-label-md text-xs font-semibold">
<span>Resiliensi Pesisir</span>
<span class="material-symbols-outlined text-[16px]">arrow_forward</span>
</div>
</div>
</div>
</div>
</section>
<!-- SECTION 3: KEPEMIMPINAN DAERAH (EXECUTIVE LEADERSHIP) -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
<div class="text-center max-w-2xl mx-auto mb-12">
<div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-surface-container-high text-on-surface-variant font-label-caps text-xs font-bold tracking-wider uppercase mb-3">
<span class="material-symbols-outlined text-[15px]">account_balance</span>
          PIMPINAN PEMERINTAH KOTA PADANG
        </div>
<h2 class="font-headline-lg text-3xl sm:text-4xl text-on-surface font-bold tracking-tight">
          Melayani dengan Hati, Merawat Tradisi
        </h2>
<p class="font-body-md text-sm sm:text-base text-on-surface-variant mt-2 leading-relaxed">
          Komitmen jajaran kepemimpinan Balai Kota Padang dalam mewujudkan tata kelola prima bagi warga lokal maupun masyarakat perantau.
        </p>
</div>
<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
<!-- Walikota Card -->
<div class="bg-surface-container-lowest rounded-2xl overflow-hidden shadow-sm border border-surface-container hover:shadow-md transition-all flex flex-col">
<div class="aspect-[4/5] w-full relative overflow-hidden bg-surface-container">
<img class="w-full h-full object-cover object-top" data-alt="Official formal studio portrait of the Mayor of Padang wearing Indonesian formal civilian government ceremonial uniform with gold embroidery and black Minangkabau velvet peci cap, confident welcoming expression, neutral warm studio lighting with deep maroon backdrop" src="https://lh3.googleusercontent.com/aida-public/AB6AXuC4Xw3jTvcNvGyRS8cYw41O9hrFfdVpL6rbIsQOwb7ZwT53zZ5ZniF4C4IA4O5VPPNga8SF8HEMv_DMnS9K6lmNUE3cRwkm5VQLr9JxW8k9ObbLGELq7tOOrRtIVaJMAJtwdH-7vIFw0WdRwAbB1QkMbuKhoiuPkhM82VVvLJIwlohhr26j72rygXZI6rTzpFAkh0AYEpu47kU4ZepxKJfc5yQeRiRJ-QYvOfO7iAfS7sO7bFq2uVHDTg"/>
<div class="absolute top-4 left-4 bg-[#8b1e26] text-on-primary font-label-caps text-xs px-3 py-1 rounded-full shadow font-bold tracking-wider">
              KEPALA DAERAH
            </div>
</div>
<div class="p-6 flex-1 flex flex-col justify-between">
<div>
<h3 class="font-headline-sm text-lg font-bold text-on-surface">H. Hendri Septa, B.Bus. (Acc.), M.I.B.</h3>
<p class="font-label-lg text-xs font-semibold text-primary mt-0.5 mb-4">Walikota Padang</p>
<blockquote class="font-body-sm text-xs text-on-surface-variant italic relative pl-3.5 border-l-2 border-primary leading-relaxed">
                "Padang bukan sekadar pusat administrasi, melainkan rumah gadang besar bagi seluruh anak nagari. Melalui RuangPadang, kami pastikan pelayanan hadir hingga ke depan pintu rumah bapak ibu sekalian."
              </blockquote>
</div>
<div class="mt-6 pt-4 border-t border-surface-container flex items-center justify-between text-on-surface-variant font-body-sm text-xs">
<span class="flex items-center gap-1 font-medium"><span class="material-symbols-outlined text-[16px] text-secondary">verified_user</span> Terpilih</span>
<span class="text-on-surface-variant">Periode Pelayanan Aktif</span>
</div>
</div>
</div>
<!-- Wakil Walikota Card -->
<div class="bg-surface-container-lowest rounded-2xl overflow-hidden shadow-sm border border-surface-container hover:shadow-md transition-all flex flex-col">
<div class="aspect-[4/5] w-full relative overflow-hidden bg-surface-container">
<img class="w-full h-full object-cover object-top" data-alt="Formal executive portrait of the Vice Mayor of Padang wearing formal Indonesian civil suit with songket Minang patterned tie and dark peci cap, warm intelligent expression, clean modern official government setting with Indonesian flag in background" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDIkeij5O90iWSPzYRk-Bw-R_qY_3H7MhUU0BEKFGIQZSYiarNuHQVtl9aIaJCNGR3PNsIO8HchTB3TR817WLuImZqtUJ3zmUDFqm7deo-O07MmAlgm70fpQqhc3P-7t6ILNEumJJ1JS2irVp9ZJdXL-G4xcEh3BWj2jnapbIAPWUnNwyTEQaIShkcmI7a8e8xaTZi-hJq7eN0N0lTHRSlANwrVoaV73Vy2sX7_ByeblV0jgBDaTQKyjw"/>
<div class="absolute top-4 left-4 bg-secondary text-on-secondary font-label-caps text-xs px-3 py-1 rounded-full shadow font-bold tracking-wider">
              WAKIL KEPALA DAERAH
            </div>
</div>
<div class="p-6 flex-1 flex flex-col justify-between">
<div>
<h3 class="font-headline-sm text-lg font-bold text-on-surface">Drs. H. Ekos Albar, S.E., M.M.</h3>
<p class="font-label-lg text-xs font-semibold text-secondary mt-0.5 mb-4">Wakil Walikota Padang</p>
<blockquote class="font-body-sm text-xs text-on-surface-variant italic relative pl-3.5 border-l-2 border-secondary leading-relaxed">
                "Penguatan ekonomi digital berbasis UMKM kuliner dan pariwisata bahari adalah kunci kemandirian. Kami mengajak generasi muda Minang terus berkarya mengangkat marwah kota."
              </blockquote>
</div>
<div class="mt-6 pt-4 border-t border-surface-container flex items-center justify-between text-on-surface-variant font-body-sm text-xs">
<span class="flex items-center gap-1 font-medium"><span class="material-symbols-outlined text-[16px] text-secondary">handshake</span> Sinergi</span>
<span class="text-on-surface-variant">Pemberdayaan Ekonomi</span>
</div>
</div>
</div>
<!-- Sekda Card -->
<div class="bg-surface-container-lowest rounded-2xl overflow-hidden shadow-sm border border-surface-container hover:shadow-md transition-all flex flex-col">
<div class="aspect-[4/5] w-full relative overflow-hidden bg-surface-container">
<img class="w-full h-full object-cover object-top" data-alt="Official corporate portrait of the Regional Secretary of Padang city in standard khaki Indonesian civil servant uniform KORPRI with lapel pins, poised administrative composure, bright professional office backdrop with bookshelf" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBMw3ognOlRGw9PwC5p0sWIrEKcBWHnUGWWHyZ0vRm5YYUuzj9BJUuBOUaP81QCuYnPCJAIUnwdM0x9s0dCMWX2J4QW5qoEzXa1082KG76KUHxOYIzbOWEkq4c4V50EPBpneC6RZ28e3GuR3UYpuCl6pPwWDkicsqa_gWUWMBGqkT1E2pHOWkJwHT69EEfxmYmHOTFPc2sD1llbgAy2QEqfvD0lhSZmAcOHAM1zvo9pKMqE5owBhsUfjA"/>
<div class="absolute top-4 left-4 bg-tertiary text-on-tertiary font-label-caps text-xs px-3 py-1 rounded-full shadow font-bold tracking-wider">
              ADMINISTRATOR TERTINGGI ASN
            </div>
</div>
<div class="p-6 flex-1 flex flex-col justify-between">
<div>
<h3 class="font-headline-sm text-lg font-bold text-on-surface">Dr. Andree Algamar, S.STP., M.Si., M.Han.</h3>
<p class="font-label-lg text-xs font-semibold text-tertiary mt-0.5 mb-4">Sekretaris Daerah Kota Padang</p>
<blockquote class="font-body-sm text-xs text-on-surface-variant italic relative pl-3.5 border-l-2 border-tertiary leading-relaxed">
                "Disiplin birokrasi, interoperabilitas data antar OPD, dan kecepatan menanggapi aduan warga adalah standar kerja tanpa kompromi bagi seluruh aparatur sipil Pemkot Padang."
              </blockquote>
</div>
<div class="mt-6 pt-4 border-t border-surface-container flex items-center justify-between text-on-surface-variant font-body-sm text-xs">
<span class="flex items-center gap-1 font-medium"><span class="material-symbols-outlined text-[16px] text-primary">task_alt</span> Koordinasi</span>
<span class="text-on-surface-variant">Tata Kelola Pemerintahan</span>
</div>
</div>
</div>
</div>
</section>
<!-- SECTION 4: KANAL KOMUNIKASI & KONTAK BALAI KOTA (2 KOLOM SEIMBANG) -->
<section class="w-full bg-surface-container-low py-16">
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
<div class="mb-10">
<div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-primary/10 text-primary font-label-caps text-xs font-bold tracking-wider uppercase mb-2">
<span class="material-symbols-outlined text-[15px]">contact_support</span>
            HUBUNGI PEMERINTAH KOTA
          </div>
<h2 class="font-headline-lg text-2xl sm:text-3xl lg:text-4xl text-on-surface font-bold tracking-tight">Kanal Komunikasi &amp; Permohonan Resmi</h2>
<p class="font-body-md text-sm sm:text-base text-on-surface-variant mt-1">Sampaikan surat resmi, kerja sama kemitraan, pertanyaan masyarakat, ataupun audiensi publik langsung ke sekretariat Pemkot Padang.</p>
</div>
<div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
<!-- KOLOM KIRI: FORMULIR AUDIENSI & PESAN TERPADU (7 Kolom) -->
<div class="lg:col-span-7 bg-surface-container-lowest p-6 sm:p-8 rounded-2xl shadow-sm border border-surface-container">
<div class="flex items-center justify-between pb-5 mb-6 border-b border-surface-container">
<div>
<h3 class="font-title-md text-lg font-bold text-on-surface">Formulir Pesan &amp; Audiensi Terpadu</h3>
<p class="font-body-sm text-xs text-on-surface-variant mt-0.5">Diverifikasi langsung oleh Bagian Protokol &amp; Komunikasi Pimpinan.</p>
</div>
<div class="hidden sm:flex items-center gap-1 px-3 py-1 rounded bg-surface-container text-primary font-label-caps text-xs font-bold">
<span class="material-symbols-outlined text-[14px]">timer</span> SLA 2x24 JAM
              </div>
</div>
<form class="flex flex-col gap-4" id="contactPemkotForm" onsubmit="event.preventDefault(); showFormSuccess();">
<!-- Jenis Pesan -->
<div class="flex flex-col gap-1.5">
<label class="font-label-lg text-xs font-semibold text-on-surface" for="messageType">
                  Jenis Pesan / Layanan <span class="text-error font-bold">*</span>
</label>
<div class="relative">
<select class="w-full h-11 px-4 pr-10 rounded-xl bg-surface-container-low border border-surface-container text-on-surface font-body-sm text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary appearance-none transition-all" id="messageType" required="">
<option value="">-- Pilih Klasifikasi Pesan --</option>
<option value="pertanyaan">Pertanyaan Umum &amp; Informasi Kota</option>
<option value="kemitraan">Penawaran Kerja Sama &amp; Kemitraan Strategis</option>
<option value="audiensi">Permohonan Audiensi dengan Pimpinan Daerah</option>
<option value="pariwisata">Informasi Pariwisata, Event, &amp; Promosi Daerah</option>
<option value="pengaduan">Pengaduan Khusus / Klarifikasi Pelayanan</option>
</select>
<span class="material-symbols-outlined absolute right-3.5 top-3 text-on-surface-variant pointer-events-none text-[20px]">expand_more</span>
</div>
</div>
<!-- Row: Nama & Instansi -->
<div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
<div class="flex flex-col gap-1.5">
<label class="font-label-lg text-xs font-semibold text-on-surface" for="fullName">
                    Nama Lengkap Pemohon <span class="text-error font-bold">*</span>
</label>
<input class="w-full h-11 px-4 rounded-xl bg-surface-container-low border border-surface-container text-on-surface font-body-sm text-sm placeholder:text-outline focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all" id="fullName" placeholder="Contoh: Rahmat Hidayat, S.T." required="" type="text"/>
</div>
<div class="flex flex-col gap-1.5">
<label class="font-label-lg text-xs font-semibold text-on-surface" for="agency">
                    Asal Instansi / Komunitas <span class="text-error font-bold">*</span>
</label>
<input class="w-full h-11 px-4 rounded-xl bg-surface-container-low border border-surface-container text-on-surface font-body-sm text-sm placeholder:text-outline focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all" id="agency" placeholder="Contoh: Ikatan Alumni / Warga Kuranji" required="" type="text"/>
</div>
</div>
<!-- Row: Email & WhatsApp -->
<div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
<div class="flex flex-col gap-1.5">
<label class="font-label-lg text-xs font-semibold text-on-surface" for="email">
                    Alamat Email Resmi <span class="text-error font-bold">*</span>
</label>
<input class="w-full h-11 px-4 rounded-xl bg-surface-container-low border border-surface-container text-on-surface font-body-sm text-sm placeholder:text-outline focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all" id="email" placeholder="nama@domain.com" required="" type="email"/>
</div>
<div class="flex flex-col gap-1.5">
<label class="font-label-lg text-xs font-semibold text-on-surface" for="phone">
                    Nomor WhatsApp Aktif <span class="text-error font-bold">*</span>
</label>
<input class="w-full h-11 px-4 rounded-xl bg-surface-container-low border border-surface-container text-on-surface font-body-sm text-sm placeholder:text-outline focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all" id="phone" placeholder="0812-XXXX-XXXX" required="" type="tel"/>
</div>
</div>
<!-- Subjek Pesan -->
<div class="flex flex-col gap-1.5">
<label class="font-label-lg text-xs font-semibold text-on-surface" for="subject">
                  Subjek / Perihal Surat <span class="text-error font-bold">*</span>
</label>
<input class="w-full h-11 px-4 rounded-xl bg-surface-container-low border border-surface-container text-on-surface font-body-sm text-sm placeholder:text-outline focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all" id="subject" placeholder="Ringkasan maksud permohonan atau pertanyaan Anda" required="" type="text"/>
</div>
<!-- Pesan Lengkap -->
<div class="flex flex-col gap-1.5">
<label class="font-label-lg text-xs font-semibold text-on-surface" for="messageContent">
                  Isi Lengkap Pesan &amp; Rincian <span class="text-error font-bold">*</span>
</label>
<textarea class="w-full p-4 rounded-xl bg-surface-container-low border border-surface-container text-on-surface font-body-sm text-sm placeholder:text-outline focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all" id="messageContent" placeholder="Jelaskan secara rinci latar belakang, tanggal yang diajukan (apabila audiensi), serta kontak narahubung utama..." required="" rows="4"></textarea>
</div>
<!-- Consent checkbox -->
<div class="flex items-start gap-2.5 pt-1">
<input class="mt-1 w-4 h-4 rounded text-primary focus:ring-primary border-surface-container-highest" id="consent" required="" type="checkbox"/>
<label class="font-body-sm text-xs text-on-surface-variant leading-normal" for="consent">
                  Saya menyatakan data ini valid dan bersedia menerima tanggapan resmi dari Pemerintah Kota Padang dalam maksimal <strong>2x24 jam kerja</strong> via email atau nomor WhatsApp.
                </label>
</div>
<!-- Submit button -->
<div class="pt-2">
<button class="w-full sm:w-auto inline-flex items-center justify-center gap-2 bg-[#8b1e26] hover:bg-[#6b0212] text-on-primary px-7 py-3 rounded-xl font-label-lg text-sm font-semibold transition-all shadow-sm" type="submit">
<span class="material-symbols-outlined text-[18px]">send</span>
<span>Kirimkan Pesan ke Pemkot Padang</span>
</button>
</div>
<div class="hidden p-4 rounded-xl bg-primary/10 text-[#8b1e26] border border-primary/20 font-body-sm text-xs items-center gap-2" id="formSuccessToast">
<span class="material-symbols-outlined text-[20px]">check_circle</span>
<span>Pesan Anda berhasil diteruskan ke Bagian Tata Usaha Pimpinan Pemkot Padang. ID Registrasi Tiket: #PDG-2025-0891.</span>
</div>
</form>
</div>
<!-- KOLOM KANAN: EMERGENCY HOTLINE & KANTOR BALAI KOTA (5 Kolom) -->
<div class="lg:col-span-5 flex flex-col gap-6">
<!-- Padang Siaga 112 Banner (Marun Pekat Senada Beranda) -->
<div class="relative overflow-hidden bg-gradient-to-br from-[#8b1e26] to-[#5c0f16] text-on-primary p-7 rounded-2xl shadow-md border border-[#8b1e26]">
<div class="absolute -right-6 -bottom-6 opacity-15 pointer-events-none">
<span class="material-symbols-outlined text-[140px]">emergency</span>
</div>
<div class="flex items-center gap-2 mb-2 relative z-10">
<span class="inline-block w-2.5 h-2.5 rounded-full bg-secondary-container animate-pulse"></span>
<span class="font-label-caps text-xs text-secondary-fixed tracking-widest uppercase font-bold">Layanan Darurat Terpadu 24 Jam</span>
</div>
<h3 class="font-headline-lg text-2xl sm:text-3xl font-extrabold mb-2 tracking-tight text-white relative z-10">
                PADANG SIAGA 112
              </h3>
<p class="font-body-sm text-xs text-white/90 mb-5 leading-relaxed relative z-10">
                Bebas pulsa dari semua operator. Penanganan darurat ambulans, kebakaran, kecelakaan lalu lintas, evakuasi bencana, dan gangguan ketertiban.
              </p>
<div class="flex items-center gap-3 relative z-10">
<a class="inline-flex items-center gap-2 bg-secondary-container text-on-secondary-container hover:bg-secondary-fixed px-5 py-2.5 rounded-xl font-label-lg text-xs font-bold transition-colors shadow-sm" href="tel:112">
<span class="material-symbols-outlined text-[18px]">call</span>
<span>Panggil 112 Sekarang</span>
</a>
<span class="font-label-md text-xs text-white/80">Gratis • Bebas Pulsa</span>
</div>
</div>
<!-- Balai Kota Aie Pacah Card -->
<div class="bg-surface-container-lowest p-6 sm:p-7 rounded-2xl shadow-sm border border-surface-container flex flex-col gap-5">
<div class="flex items-center gap-3 pb-3 border-b border-surface-container">
<div class="w-11 h-11 rounded-xl bg-primary/10 flex items-center justify-center text-primary shrink-0">
<span class="material-symbols-outlined text-[24px]">apartment</span>
</div>
<div>
<h3 class="font-title-md text-base font-bold text-on-surface">Balai Kota Padang (Aie Pacah)</h3>
<p class="font-body-sm text-xs text-on-surface-variant">Kompleks Pusat Pemerintahan Kota Padang</p>
</div>
</div>
<!-- Address & Hours -->
<div class="flex flex-col gap-3 font-body-sm text-xs text-on-surface-variant">
<div class="flex items-start gap-2.5">
<span class="material-symbols-outlined text-primary text-[18px] shrink-0 mt-0.5">location_on</span>
<span>Jl. Bagindo Aziz Chan No. 1, Aie Pacah, Kec. Koto Tangah, Kota Padang, Sumatera Barat 25176</span>
</div>
<div class="flex items-start gap-2.5">
<span class="material-symbols-outlined text-primary text-[18px] shrink-0 mt-0.5">schedule</span>
<div>
<span class="font-semibold text-on-surface block">Jam Pelayanan Kantor:</span>
<span>Senin – Kamis : 07.30 – 16.00 WIB</span><br/>
<span>Jumat : 07.30 – 16.30 WIB (Istirahat: 11.45 - 13.30)</span>
</div>
</div>
<div class="flex items-center gap-2.5">
<span class="material-symbols-outlined text-primary text-[18px] shrink-0">call</span>
<span>(0751) 4640800 / Faks: (0751) 4640801</span>
</div>
<div class="flex items-center gap-2.5">
<span class="material-symbols-outlined text-primary text-[18px] shrink-0">mail</span>
<a class="text-primary hover:underline font-medium" href="mailto:info@padang.go.id">info@padang.go.id / sekda@padang.go.id</a>
</div>
</div>
<!-- Map Card Embedding Preview -->
<div class="pt-1">
<div class="w-full h-44 rounded-xl bg-cover bg-center relative overflow-hidden flex flex-col justify-end p-4 shadow-inner" style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuCCb_cgw9SKDhXrvrw2oBCHZ2_bqTNSHdzBmordrTgv0qiylsWf9a4wOK-UJkqatx4S0tuPwYAaGchRlZzydDkUL9BQRzN71YHyb_H2GkDNbHcVcfqHRsWCgzqCj54whLMkwePmandxIaWqwYW9w8Mkn5JhV_PHVZC_6SbAuTlCNA1NSsCu45__7SSawR7o9d0a3XrvLS7TzR2TPk3L6Z-j7lqPZhEEWW8l_cbcSGLiOn3xNqg2NrYaIg')">
<div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/30 to-transparent"></div>
<div class="relative z-10 text-white">
<span class="font-label-caps text-[10px] bg-primary px-2 py-0.5 rounded text-white font-bold tracking-wider uppercase">Titik Koordinat Resmi</span>
<p class="font-title-md text-sm font-bold text-white mt-1">Kompleks Perkantoran Aie Pacah</p>
</div>
</div>
<div class="flex items-center justify-between gap-3 mt-3 pt-2">
<div class="flex items-center gap-1 text-on-surface-variant font-body-sm text-xs">
<span class="material-symbols-outlined text-[16px] text-secondary">directions_bus</span>
<span>Trans Padang Koridor 4</span>
</div>
<a class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-surface-container font-label-md text-xs font-semibold text-on-surface hover:bg-surface-container-high transition-colors" href="https://maps.google.com/?q=Balai+Kota+Padang+Aie+Pacah" rel="noopener noreferrer" target="_blank">
<span>Buka Google Maps</span>
<span class="material-symbols-outlined text-[14px]">open_in_new</span>
</a>
</div>
</div>
</div>
</div>
</div>
</div>
</section>
<!-- SECTION 5: DIREKTORI OPD (3 KOLOM SEIMBANG) -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
<div class="flex flex-col lg:flex-row lg:items-end justify-between mb-8 gap-4">
<div>
<div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-surface-container-high text-on-surface-variant font-label-caps text-xs font-bold tracking-wider uppercase mb-2">
<span class="material-symbols-outlined text-[15px]">corporate_fare</span>
            DIREKTORI PERANGKAT DAERAH KOTA
          </div>
<h2 class="font-headline-lg text-2xl sm:text-3xl text-on-surface font-bold tracking-tight">Lembaga &amp; Dinas Teknis Utama</h2>
<p class="font-body-md text-sm text-on-surface-variant mt-1">Hubungi secara langsung kantor instansi terkait kebutuhan perizinan, pariwisata, fasilitas umum, dan kebencanaan.</p>
</div>
<!-- OPD Filter Chips -->
<div class="flex flex-wrap items-center gap-2" id="opdFilterContainer">
<button class="opd-filter-btn px-4 py-1.5 rounded-full font-label-md text-xs font-bold bg-primary text-on-primary shadow-sm transition-all" onclick="filterOPD('all')" type="button">Semua OPD</button>
<button class="opd-filter-btn px-4 py-1.5 rounded-full font-label-md text-xs font-medium bg-surface-container text-on-surface-variant hover:bg-surface-container-high transition-all" onclick="filterOPD('pelayanan')" type="button">Perizinan</button>
<button class="opd-filter-btn px-4 py-1.5 rounded-full font-label-md text-xs font-medium bg-surface-container text-on-surface-variant hover:bg-surface-container-high transition-all" onclick="filterOPD('wisata')" type="button">Pariwisata &amp; Budaya</button>
<button class="opd-filter-btn px-4 py-1.5 rounded-full font-label-md text-xs font-medium bg-surface-container text-on-surface-variant hover:bg-surface-container-high transition-all" onclick="filterOPD('infrastruktur')" type="button">Infrastruktur</button>
<button class="opd-filter-btn px-4 py-1.5 rounded-full font-label-md text-xs font-medium bg-surface-container text-on-surface-variant hover:bg-surface-container-high transition-all" onclick="filterOPD('bencana')" type="button">Mitigasi &amp; UMKM</button>
</div>
</div>
<!-- Grid 3 Kolom Simetris -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6" id="opdGrid">
<!-- Card 1: Diskominfo -->
<div class="opd-card bg-surface-container-lowest p-6 rounded-2xl shadow-sm border border-surface-container flex flex-col justify-between hover:shadow-md transition-all" data-category="pelayanan">
<div>
<div class="flex items-start justify-between gap-3 mb-4">
<div class="w-11 h-11 rounded-xl bg-primary/10 flex items-center justify-center text-primary">
<span class="material-symbols-outlined text-[24px]">terminal</span>
</div>
<span class="px-2.5 py-1 rounded-full bg-primary/10 font-label-caps text-xs text-primary font-bold">Pengelola RuangPadang</span>
</div>
<h3 class="font-title-md text-base font-bold text-on-surface mb-1.5">Dinas Komunikasi dan Informatika</h3>
<p class="font-body-sm text-xs text-on-surface-variant mb-4 leading-relaxed">Penyelenggara infrastruktur Smart City, Satu Data Padang, pengaduan terintegrasi, dan keamanan siber daerah.</p>
<div class="space-y-2 font-body-sm text-xs text-on-surface-variant">
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-[16px] text-primary">pin_drop</span>
<span>Gedung Pemkot Aie Pacah Lt. 3, Padang</span>
</div>
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-[16px] text-primary">call</span>
<span>(0751) 4640822</span>
</div>
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-[16px] text-primary">mail</span>
<span>diskominfo@padang.go.id</span>
</div>
</div>
</div>
<div class="mt-6 pt-4 border-t border-surface-container flex items-center justify-between font-label-md text-xs">
<span class="flex items-center gap-1.5 text-primary font-medium"><span class="w-2 h-2 rounded-full bg-primary"></span> Layanan Online</span>
<a class="text-primary hover:underline font-bold flex items-center gap-1" href="https://diskominfo.padang.go.id" target="_blank">Website OPD <span class="material-symbols-outlined text-[14px]">arrow_forward</span></a>
</div>
</div>
<!-- Card 2: Dispar -->
<div class="opd-card bg-surface-container-lowest p-6 rounded-2xl shadow-sm border border-surface-container flex flex-col justify-between hover:shadow-md transition-all" data-category="wisata">
<div>
<div class="flex items-start justify-between gap-3 mb-4">
<div class="w-11 h-11 rounded-xl bg-secondary/15 flex items-center justify-center text-secondary">
<span class="material-symbols-outlined text-[24px]">theater_comedy</span>
</div>
<span class="px-2.5 py-1 rounded-full bg-secondary/15 font-label-caps text-xs text-secondary font-bold">Pariwisata &amp; Seni</span>
</div>
<h3 class="font-title-md text-base font-bold text-on-surface mb-1.5">Dinas Pariwisata Kota Padang</h3>
<p class="font-body-sm text-xs text-on-surface-variant mb-4 leading-relaxed">Pengembangan destinasi wisata bahari, pembinaan sanggar seni Minang, kalender event festival, dan duta wisata.</p>
<div class="space-y-2 font-body-sm text-xs text-on-surface-variant">
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-[16px] text-secondary">pin_drop</span>
<span>Jl. Samudera No. 1, Pantai Padang</span>
</div>
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-[16px] text-secondary">call</span>
<span>(0751) 28504</span>
</div>
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-[16px] text-secondary">mail</span>
<span>pariwisata@padang.go.id</span>
</div>
</div>
</div>
<div class="mt-6 pt-4 border-t border-surface-container flex items-center justify-between font-label-md text-xs">
<span class="flex items-center gap-1.5 text-secondary font-medium"><span class="w-2 h-2 rounded-full bg-secondary"></span> Tourist Center</span>
<a class="text-secondary hover:underline font-bold flex items-center gap-1" href="https://pariwisata.padang.go.id" target="_blank">Website OPD <span class="material-symbols-outlined text-[14px]">arrow_forward</span></a>
</div>
</div>
<!-- Card 3: DPMPTSP -->
<div class="opd-card bg-surface-container-lowest p-6 rounded-2xl shadow-sm border border-surface-container flex flex-col justify-between hover:shadow-md transition-all" data-category="pelayanan">
<div>
<div class="flex items-start justify-between gap-3 mb-4">
<div class="w-11 h-11 rounded-xl bg-primary/10 flex items-center justify-center text-primary">
<span class="material-symbols-outlined text-[24px]">assignment_turned_in</span>
</div>
<span class="px-2.5 py-1 rounded-full bg-primary/10 font-label-caps text-xs text-primary font-bold">Mall Pelayanan Publik</span>
</div>
<h3 class="font-title-md text-base font-bold text-on-surface mb-1.5">Dinas PMPTSP (Perizinan Terpadu)</h3>
<p class="font-body-sm text-xs text-on-surface-variant mb-4 leading-relaxed">Penyelenggaraan izin usaha, izin bangunan (PBG), pendaftaran NIB, dan fasilitasi investasi penanaman modal.</p>
<div class="space-y-2 font-body-sm text-xs text-on-surface-variant">
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-[16px] text-primary">pin_drop</span>
<span>MPP Pasar Raya Blok III Lt. 4, Padang</span>
</div>
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-[16px] text-primary">call</span>
<span>(0751) 8951234</span>
</div>
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-[16px] text-primary">mail</span>
<span>dpmptsp@padang.go.id</span>
</div>
</div>
</div>
<div class="mt-6 pt-4 border-t border-surface-container flex items-center justify-between font-label-md text-xs">
<span class="flex items-center gap-1.5 text-primary font-medium"><span class="w-2 h-2 rounded-full bg-primary"></span> Loket MPP Buka</span>
<a class="text-primary hover:underline font-bold flex items-center gap-1" href="https://dpmptsp.padang.go.id" target="_blank">Website OPD <span class="material-symbols-outlined text-[14px]">arrow_forward</span></a>
</div>
</div>
<!-- Card 4: Dinas PUPR -->
<div class="opd-card bg-surface-container-lowest p-6 rounded-2xl shadow-sm border border-surface-container flex flex-col justify-between hover:shadow-md transition-all" data-category="infrastruktur">
<div>
<div class="flex items-start justify-between gap-3 mb-4">
<div class="w-11 h-11 rounded-xl bg-surface-container flex items-center justify-center text-on-surface">
<span class="material-symbols-outlined text-[24px]">construction</span>
</div>
<span class="px-2.5 py-1 rounded-full bg-surface-container font-label-caps text-xs text-on-surface font-bold">Tata Ruang &amp; Jalan</span>
</div>
<h3 class="font-title-md text-base font-bold text-on-surface mb-1.5">Dinas PUPR Kota Padang</h3>
<p class="font-body-sm text-xs text-on-surface-variant mb-4 leading-relaxed">Pembangunan dan pemeliharaan jalan kota, jaringan drainase terpadu, jembatan, dan tata ruang wilayah.</p>
<div class="space-y-2 font-body-sm text-xs text-on-surface-variant">
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-[16px] text-primary">pin_drop</span>
<span>Jl. Khatib Sulaiman No. 52, Ulak Karang</span>
</div>
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-[16px] text-primary">call</span>
<span>(0751) 7051210</span>
</div>
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-[16px] text-primary">mail</span>
<span>pupr@padang.go.id</span>
</div>
</div>
</div>
<div class="mt-6 pt-4 border-t border-surface-container flex items-center justify-between font-label-md text-xs">
<span class="flex items-center gap-1.5 text-primary font-medium"><span class="w-2 h-2 rounded-full bg-primary"></span> Tim Reaksi Cepat</span>
<a class="text-primary hover:underline font-bold flex items-center gap-1" href="https://pupr.padang.go.id" target="_blank">Website OPD <span class="material-symbols-outlined text-[14px]">arrow_forward</span></a>
</div>
</div>
<!-- Card 5: Dinas UMKM -->
<div class="opd-card bg-surface-container-lowest p-6 rounded-2xl shadow-sm border border-surface-container flex flex-col justify-between hover:shadow-md transition-all" data-category="bencana">
<div>
<div class="flex items-start justify-between gap-3 mb-4">
<div class="w-11 h-11 rounded-xl bg-secondary/15 flex items-center justify-center text-secondary">
<span class="material-symbols-outlined text-[24px]">store</span>
</div>
<span class="px-2.5 py-1 rounded-full bg-secondary/15 font-label-caps text-xs text-secondary font-bold">Pemberdayaan Usaha</span>
</div>
<h3 class="font-title-md text-base font-bold text-on-surface mb-1.5">Dinas Koperasi &amp; UMKM</h3>
<p class="font-body-sm text-xs text-on-surface-variant mb-4 leading-relaxed">Fasilitasi modal usaha bergulir, kurasi produk ekspor kuliner rendang, pendampingan NIB, dan inkubator UMKM.</p>
<div class="space-y-2 font-body-sm text-xs text-on-surface-variant">
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-[16px] text-secondary">pin_drop</span>
<span>Jl. Jenderal Sudirman No. 28, Padang</span>
</div>
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-[16px] text-secondary">call</span>
<span>(0751) 32189</span>
</div>
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-[16px] text-secondary">mail</span>
<span>umkm@padang.go.id</span>
</div>
</div>
</div>
<div class="mt-6 pt-4 border-t border-surface-container flex items-center justify-between font-label-md text-xs">
<span class="flex items-center gap-1.5 text-secondary font-medium"><span class="w-2 h-2 rounded-full bg-secondary"></span> Inkubasi Aktif</span>
<a class="text-secondary hover:underline font-bold flex items-center gap-1" href="https://umkm.padang.go.id" target="_blank">Website OPD <span class="material-symbols-outlined text-[14px]">arrow_forward</span></a>
</div>
</div>
<!-- Card 6: BPBD -->
<div class="opd-card bg-surface-container-lowest p-6 rounded-2xl shadow-sm border border-surface-container flex flex-col justify-between hover:shadow-md transition-all" data-category="bencana">
<div>
<div class="flex items-start justify-between gap-3 mb-4">
<div class="w-11 h-11 rounded-xl bg-primary/10 flex items-center justify-center text-primary">
<span class="material-symbols-outlined text-[24px]">crisis_alert</span>
</div>
<span class="px-2.5 py-1 rounded-full bg-primary/10 font-label-caps text-xs text-primary font-bold">Kesiapsiagaan 24 Jam</span>
</div>
<h3 class="font-title-md text-base font-bold text-on-surface mb-1.5">BPBD Kota Padang</h3>
<p class="font-body-sm text-xs text-on-surface-variant mb-4 leading-relaxed">Pusat pengendalian operasi kebencanaan (Pusdalops PB), pemeliharaan shelter evakuasi, dan tanggap darurat pesisir.</p>
<div class="space-y-2 font-body-sm text-xs text-on-surface-variant">
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-[16px] text-primary">pin_drop</span>
<span>Jl. Bypass KM 11, Sungai Sapih, Kuranji</span>
</div>
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-[16px] text-primary">call</span>
<span>(0751) 778775 (Pusdalops)</span>
</div>
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-[16px] text-primary">mail</span>
<span>bpbd@padang.go.id</span>
</div>
</div>
</div>
<div class="mt-6 pt-4 border-t border-surface-container flex items-center justify-between font-label-md text-xs">
<span class="flex items-center gap-1.5 text-primary font-medium"><span class="w-2 h-2 rounded-full bg-primary"></span> Posko 24 Jam</span>
<a class="text-primary hover:underline font-bold flex items-center gap-1" href="https://bpbd.padang.go.id" target="_blank">Website OPD <span class="material-symbols-outlined text-[14px]">arrow_forward</span></a>
</div>
</div>
</div>
</section>
<!-- SECTION 6: KETERBUKAAN INFORMASI PUBLIK (BENTO GRID BERSIH) -->
<section class="w-full bg-surface-container-low py-16">
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
<div class="bg-surface-container-lowest p-8 sm:p-10 lg:p-12 rounded-3xl shadow-sm border border-surface-container">
<div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
<!-- Left Info -->
<div class="lg:col-span-7">
<div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-surface-container font-label-caps text-xs text-on-surface-variant font-bold tracking-wider uppercase mb-3">
<span class="material-symbols-outlined text-[15px]">campaign</span>
                KETERBUKAAN INFORMASI PUBLIK (UU NO. 14 / 2008)
              </div>
<h2 class="font-headline-md text-2xl sm:text-3xl text-on-surface font-bold tracking-tight mb-3">
                Terhubung Melalui Saluran Resmi Komunikasi Publik
              </h2>
<p class="font-body-md text-sm sm:text-base text-on-surface-variant leading-relaxed mb-6">
                Pemerintah Kota Padang berkomitmen terhadap asas tata kelola terbuka. Masyarakat dapat mengunduh dokumen anggaran, permohonan informasi PPID, statistik resmi Open Data, serta mengikuti perkembangan program kota lewat jejaring media sosial resmi.
              </p>
<!-- Quick Links Chips -->
<div class="flex flex-wrap items-center gap-3">
<a class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-surface-container hover:bg-surface-container-high transition-colors font-label-md text-xs font-semibold text-on-surface" href="#">
<span class="material-symbols-outlined text-[18px] text-primary">folder_open</span>
<span>Portal PPID Kota Padang</span>
</a>
<a class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-surface-container hover:bg-surface-container-high transition-colors font-label-md text-xs font-semibold text-on-surface" href="#">
<span class="material-symbols-outlined text-[18px] text-secondary">database</span>
<span>Open Data Padang</span>
</a>
<a class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-surface-container hover:bg-surface-container-high transition-colors font-label-md text-xs font-semibold text-on-surface" href="#">
<span class="material-symbols-outlined text-[18px] text-primary">podcasts</span>
<span>Radio Suara Padang FM 90.2</span>
</a>
</div>
</div>
<!-- Right Bento Grid Social Badges -->
<div class="lg:col-span-5 grid grid-cols-2 gap-4">
<!-- Instagram -->
<a class="p-5 rounded-2xl bg-surface-container-low hover:bg-surface-container border border-surface-container transition-all flex flex-col items-start group" href="https://instagram.com" rel="noopener noreferrer" target="_blank">
<div class="w-10 h-10 rounded-xl bg-surface-container group-hover:bg-primary/10 flex items-center justify-center text-primary mb-3 transition-colors">
<span class="material-symbols-outlined text-[22px]">photo_camera</span>
</div>
<span class="font-label-caps text-[11px] text-on-surface-variant uppercase font-bold tracking-wider">Instagram Resmi</span>
<span class="font-title-md text-sm font-bold text-on-surface mt-0.5">@humas.kotapadang</span>
<span class="font-body-sm text-xs text-primary font-medium mt-1">210K+ Pengikut</span>
</a>
<!-- YouTube -->
<a class="p-5 rounded-2xl bg-surface-container-low hover:bg-surface-container border border-surface-container transition-all flex flex-col items-start group" href="https://youtube.com" rel="noopener noreferrer" target="_blank">
<div class="w-10 h-10 rounded-xl bg-surface-container group-hover:bg-error/10 flex items-center justify-center text-error mb-3 transition-colors">
<span class="material-symbols-outlined text-[22px]">smart_display</span>
</div>
<span class="font-label-caps text-[11px] text-on-surface-variant uppercase font-bold tracking-wider">YouTube Channel</span>
<span class="font-title-md text-sm font-bold text-on-surface mt-0.5">Diskominfo Padang</span>
<span class="font-body-sm text-xs text-on-surface-variant mt-1">Siaran Rapat &amp; Agenda</span>
</a>
<!-- WhatsApp Center -->
<a class="p-5 rounded-2xl bg-surface-container-low hover:bg-surface-container border border-surface-container transition-all flex flex-col items-start group" href="https://wa.me" rel="noopener noreferrer" target="_blank">
<div class="w-10 h-10 rounded-xl bg-surface-container group-hover:bg-primary/10 flex items-center justify-center text-primary mb-3 transition-colors">
<span class="material-symbols-outlined text-[22px]">chat</span>
</div>
<span class="font-label-caps text-[11px] text-on-surface-variant uppercase font-bold tracking-wider">WhatsApp Pemkot</span>
<span class="font-title-md text-sm font-bold text-on-surface mt-0.5">0811-660-0112</span>
<span class="font-body-sm text-xs text-primary font-medium mt-1">Layanan Chat Bot 24/7</span>
</a>
<!-- Berita Padang -->
<a class="p-5 rounded-2xl bg-surface-container-low hover:bg-surface-container border border-surface-container transition-all flex flex-col items-start group" href="#">
<div class="w-10 h-10 rounded-xl bg-surface-container group-hover:bg-secondary/15 flex items-center justify-center text-secondary mb-3 transition-colors">
<span class="material-symbols-outlined text-[22px]">newspaper</span>
</div>
<span class="font-label-caps text-[11px] text-on-surface-variant uppercase font-bold tracking-wider">Warta Berita Kota</span>
<span class="font-title-md text-sm font-bold text-on-surface mt-0.5">padang.go.id/berita</span>
<span class="font-body-sm text-xs text-on-surface-variant mt-1">Update Harian Terkini</span>
</a>
</div>
</div>
</div>
</div>
</section>
</main>
<!-- Interactive Filter Script -->
<script>
    function filterOPD(category) {
      const cards = document.querySelectorAll('.opd-card');
      const buttons = document.querySelectorAll('.opd-filter-btn');

      // Update button visual state
      buttons.forEach(btn => {
        btn.classList.remove('bg-primary', 'text-on-primary', 'shadow-sm');
        btn.classList.add('bg-surface-container', 'text-on-surface-variant');
      });

      // Highlight clicked button
      if (event && event.currentTarget) {
        event.currentTarget.classList.remove('bg-surface-container', 'text-on-surface-variant');
        event.currentTarget.classList.add('bg-primary', 'text-on-primary', 'shadow-sm');
      }

      // Filter cards
      cards.forEach(card => {
        if (category === 'all' || card.getAttribute('data-category') === category) {
          card.classList.remove('hidden');
          card.classList.add('flex');
        } else {
          card.classList.remove('flex');
          card.classList.add('hidden');
        }
      });
    }

    function showFormSuccess() {
      const toast = document.getElementById('formSuccessToast');
      if (toast) {
        toast.classList.remove('hidden');
        toast.classList.add('flex');
        document.getElementById('contactPemkotForm').reset();
        setTimeout(() => {
          toast.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }, 100);
      }
    }
  </script>
<!-- Global Footer -->
<footer class="w-full bg-surface-container-low border-t border-surface-container">
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-10 mb-12">
<div class="lg:col-span-2 flex flex-col gap-4">
<div class="flex items-center gap-2.5">
<img alt="Logo RuangPadang" class="h-8 w-auto object-contain" src="https://lh3.googleusercontent.com/aida/AEtjO1UalgpmU81USAAlE-HwkGjhdmBKkHxKkeIYJ6TzYcQVCvcmRFloUteRddHR0jwowUfuaOiP0LMdlFhgGnT87SAswzDF6RFS5SVrCkj7od3LGDAnu0etusGMzwvoLrHa-UWBpJcnC0xvEHDMWhAHoV_xtq5pJ684aA0cIQ1spacZ06WeIRtE_FZ5SP1bcarK84mP9jD6F3Y2UUXLTpSVZMMugsSvvgTK0bQVpXBPX7N--XkorlmzB-ItT1Kk"/>
<div class="flex flex-col">
<span class="font-headline-sm text-lg text-primary tracking-tight font-bold">RuangPadang</span>
<span class="font-label-caps text-xs text-secondary font-bold">Jelajahi Padang, Temukan Ceritanya</span>
</div>
</div>
<p class="font-body-md text-sm text-on-surface-variant max-w-sm leading-relaxed">
            Pusat portal digital modern Kota Padang untuk penjelajahan pariwisata, kekayaan kuliner Minangkabau, agenda budaya, serta kanal aspirasi layanan warga yang terintegrasi.
          </p>
<div class="flex items-center gap-2 text-on-surface-variant text-xs font-body-sm">
<span class="material-symbols-outlined text-[18px] text-primary">pin_drop</span>
<span>Jl. Bagindo Aziz Chan No. 1, Aie Pacah, Kota Padang</span>
</div>
</div>
<div class="flex flex-col gap-3">
<h4 class="font-title-md text-sm text-on-surface font-bold">Eksplorasi</h4>
<div class="flex flex-col gap-2">
<a class="font-body-sm text-xs text-on-surface-variant hover:text-primary transition-colors" data-path="destinasi-wisata" href="#">Destinasi Wisata</a>
<a class="font-body-sm text-xs text-on-surface-variant hover:text-primary transition-colors" data-path="kuliner-khas" href="#">Kuliner Minang</a>
<a class="font-body-sm text-xs text-on-surface-variant hover:text-primary transition-colors" data-path="event-&amp;-budaya" href="#">Agenda &amp; Festival</a>
<a class="font-body-sm text-xs text-on-surface-variant hover:text-primary transition-colors" data-path="event-&amp;-budaya" href="#">Budaya &amp; Warisan</a>
</div>
</div>
<div class="flex flex-col gap-3">
<h4 class="font-title-md text-sm text-on-surface font-bold">Layanan Publik</h4>
<div class="flex flex-col gap-2">
<a class="font-body-sm text-xs text-on-surface-variant hover:text-primary transition-colors" data-path="laporan-warga" href="#">Laporan Aspirasi Warga</a>
<a class="font-body-sm text-xs text-on-surface-variant hover:text-primary transition-colors" data-path="event-&amp;-budaya" href="#">Cek Tiket Event</a>
<a class="font-body-sm text-xs text-on-surface-variant hover:text-primary transition-colors" data-path="tentang-kami" href="#">Panduan Wisatawan</a>
<a class="font-body-sm text-xs text-on-surface-variant hover:text-primary transition-colors" data-path="tentang-kami" href="#">Titik WiFi Gratis</a>
</div>
</div>
<div class="flex flex-col gap-3">
<h4 class="font-title-md text-sm text-on-surface font-bold">Kontak &amp; Darurat</h4>
<div class="flex flex-col gap-2 font-body-sm text-xs text-on-surface-variant">
<div class="flex items-center gap-1.5 font-bold text-on-surface">
<span class="material-symbols-outlined text-[16px] text-error">emergency</span>
<span>Padang Siaga 112</span>
</div>
<p>Dinas Pariwisata Kota Padang</p>
<p>info@ruangpadang.go.id</p>
<div class="flex items-center gap-3 pt-2 text-on-surface-variant">
<span class="material-symbols-outlined text-[18px] hover:text-primary cursor-pointer transition-colors">public</span>
<span class="material-symbols-outlined text-[18px] hover:text-primary cursor-pointer transition-colors">share</span>
<span class="material-symbols-outlined text-[18px] hover:text-primary cursor-pointer transition-colors">chat</span>
</div>
</div>
</div>
</div>
<div class="pt-8 border-t border-surface-container flex flex-col md:flex-row items-center justify-between gap-4 font-body-sm text-xs text-on-surface-variant">
<p>© 2025 Pemerintah Kota Padang &amp; Komunitas Kreatif RuangPadang. Hak Cipta Dilindungi.</p>
<div class="flex items-center gap-6">
<a class="hover:text-primary transition-colors" data-path="kebijakan-privasi" href="#">Kebijakan Privasi</a>
<a class="hover:text-primary transition-colors" data-path="syarat-ketentuan" href="#">Syarat &amp; Ketentuan</a>
</div>
</div>
</div>
</footer>
</body></html>
@endsection
