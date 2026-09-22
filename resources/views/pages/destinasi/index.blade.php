@extends('layouts.app')

@section('title', 'Katalog Destinasi Wisata')

@section('content')

{{-- PASTE ISI UTAMA DARI code.html DI SINI --}}
<main class="w-full pt-20 bg-surface min-h-screen"><div class="flex flex-col w-full">
<!-- Top Decorative Heritage Pattern Ribbon -->
<div class="w-full h-1.5 bg-gradient-to-r from-primary via-secondary to-primary-container"></div>
<!-- Main Discovery Canvas Container -->
<div class="max-w-[1280px] w-full mx-auto px-4 sm:px-6 lg:px-margin py-space-lg lg:py-space-xl flex flex-col gap-space-lg">
<!-- 1. BREADCRUMB & INTRO SECTION -->
<div class="flex flex-col gap-space-md">
<!-- Breadcrumb -->
<nav aria-label="Breadcrumb" class="flex items-center gap-space-xs font-label-md text-label-md text-on-surface-variant">
<a class="hover:text-primary transition-colors flex items-center gap-1" data-path="beranda" href="#">
<span class="material-symbols-outlined text-[16px]">home</span>
<span>Beranda</span>
</a>
<span class="text-outline-variant font-normal">/</span>
<span class="text-primary font-bold">Destinasi Wisata</span>
</nav>
<!-- Section Title & Search Banner -->
<div class="flex flex-col lg:flex-row lg:items-end justify-between gap-space-md pt-space-xs">
<div class="max-w-3xl flex flex-col gap-space-xs">
<div class="inline-flex items-center gap-2 self-start px-3 py-1 rounded-full bg-surface-container-high text-primary font-label-caps text-label-caps tracking-wider uppercase">
<span class="w-2 h-2 rounded-full bg-secondary"></span>
            Eksplorasi Ranah Minang
          </div>
<h1 class="font-headline-xl text-headline-xl text-on-surface font-extrabold tracking-tight">
            Destinasi Wisata <span class="text-primary">Kota Padang</span>
</h1>
<p class="font-body-lg text-body-lg text-on-surface-variant leading-relaxed">
            Temukan keindahan bahari Samudra Hindia, pesona arsitektur mahakarya Minangkabau, hingga sejuknya panorama perbukitan hijau kota yang kaya akan legenda dan keramahan.
          </p>
</div>
<!-- Quick Search Bar -->
<div class="w-full lg:w-96 flex flex-col gap-1.5">
<label class="font-label-md text-label-md text-on-surface font-semibold flex items-center gap-1.5" for="search-destination">
<span class="material-symbols-outlined text-[18px] text-primary">travel_explore</span>
            Cari Objek Wisata
          </label>
<div class="relative flex items-center">
<input class="w-full h-11 pl-11 pr-4 rounded-xl bg-surface-container-lowest text-on-surface placeholder:text-outline text-body-md shadow-sm focus:outline-none focus:ring-2 focus:ring-primary/20 transition-all" id="search-destination" placeholder="Ketik nama pantai, pulau, museum..." type="text"/>
<span class="material-symbols-outlined absolute left-3.5 text-on-surface-variant text-[20px] pointer-events-none">search</span>
</div>
</div>
</div>
</div>
<!-- 2. FILTER & SORTING MODULE -->
<div class="flex flex-col gap-space-md p-space-md lg:p-space-lg bg-surface-container-lowest rounded-2xl shadow-sm">
<!-- Category Tabs (Horizontal Scrollable) -->
<div class="flex items-center gap-2 overflow-x-auto pb-1 scrollbar-none">
<button class="whitespace-nowrap px-4 py-2 rounded-full bg-primary text-on-primary font-label-md text-label-md font-bold shadow-sm transition-all flex items-center gap-2" type="button">
<span>Semua Destinasi</span>
<span class="px-1.5 py-0.5 rounded-full bg-secondary text-on-secondary font-label-caps text-[10px]">45</span>
</button>
<button class="whitespace-nowrap px-4 py-2 rounded-full bg-surface-container text-on-surface-variant hover:bg-surface-container-high font-label-md text-label-md transition-all" type="button">
          Pantai &amp; Bahari
        </button>
<button class="whitespace-nowrap px-4 py-2 rounded-full bg-surface-container text-on-surface-variant hover:bg-surface-container-high font-label-md text-label-md transition-all" type="button">
          Wisata Sejarah &amp; Budaya
        </button>
<button class="whitespace-nowrap px-4 py-2 rounded-full bg-surface-container text-on-surface-variant hover:bg-surface-container-high font-label-md text-label-md transition-all" type="button">
          Wisata Religi
        </button>
<button class="whitespace-nowrap px-4 py-2 rounded-full bg-surface-container text-on-surface-variant hover:bg-surface-container-high font-label-md text-label-md transition-all" type="button">
          Alam &amp; Perbukitan
        </button>
<button class="whitespace-nowrap px-4 py-2 rounded-full bg-surface-container text-on-surface-variant hover:bg-surface-container-high font-label-md text-label-md transition-all" type="button">
          Landmark &amp; Ikonik
        </button>
<button class="whitespace-nowrap px-4 py-2 rounded-full bg-surface-container text-on-surface-variant hover:bg-surface-container-high font-label-md text-label-md transition-all" type="button">
          Wisata Ramah Keluarga
        </button>
</div>
<!-- Advanced Selectors Row -->
<div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-5 gap-3 pt-2">
<!-- Wilayah / Kecamatan -->
<div class="flex flex-col gap-1">
<label class="font-label-caps text-label-caps uppercase text-on-surface-variant">Kecamatan / Area</label>
<div class="relative">
<select class="w-full h-10 px-3 pr-8 rounded-lg bg-surface-container-low text-on-surface font-body-sm text-body-sm focus:outline-none focus:bg-surface-container appearance-none transition-colors cursor-pointer">
<option value="">Semua Kecamatan</option>
<option value="padang-barat">Padang Barat</option>
<option value="bungus">Bungus Teluk Kabung</option>
<option value="padang-selatan">Padang Selatan</option>
<option value="lubuk-kilangan">Lubuk Kilangan</option>
<option value="koto-tangah">Koto Tangah</option>
<option value="padang-utara">Padang Utara</option>
</select>
<span class="material-symbols-outlined text-[18px] text-on-surface-variant absolute right-2.5 top-2.5 pointer-events-none">expand_more</span>
</div>
</div>
<!-- Tiket Masuk -->
<div class="flex flex-col gap-1">
<label class="font-label-caps text-label-caps uppercase text-on-surface-variant">Biaya Retribusi</label>
<div class="relative">
<select class="w-full h-10 px-3 pr-8 rounded-lg bg-surface-container-low text-on-surface font-body-sm text-body-sm focus:outline-none focus:bg-surface-container appearance-none transition-colors cursor-pointer">
<option value="">Semua Harga</option>
<option value="gratis">Gratis Masuk</option>
<option value="under-20">Di bawah Rp 20.000</option>
<option value="20-50">Rp 20.000 - Rp 50.000</option>
</select>
<span class="material-symbols-outlined text-[18px] text-on-surface-variant absolute right-2.5 top-2.5 pointer-events-none">expand_more</span>
</div>
</div>
<!-- Rating -->
<div class="flex flex-col gap-1">
<label class="font-label-caps text-label-caps uppercase text-on-surface-variant">Rating Minimal</label>
<div class="relative">
<select class="w-full h-10 px-3 pr-8 rounded-lg bg-surface-container-low text-on-surface font-body-sm text-body-sm focus:outline-none focus:bg-surface-container appearance-none transition-colors cursor-pointer">
<option value="">Semua Rating</option>
<option value="4.5">★ 4.5 ke atas</option>
<option value="4.0">★ 4.0 ke atas</option>
</select>
<span class="material-symbols-outlined text-[18px] text-on-surface-variant absolute right-2.5 top-2.5 pointer-events-none">expand_more</span>
</div>
</div>
<!-- Jam Buka -->
<div class="flex flex-col gap-1">
<label class="font-label-caps text-label-caps uppercase text-on-surface-variant">Status Buka</label>
<div class="relative">
<select class="w-full h-10 px-3 pr-8 rounded-lg bg-surface-container-low text-on-surface font-body-sm text-body-sm focus:outline-none focus:bg-surface-container appearance-none transition-colors cursor-pointer">
<option value="">Semua Jam</option>
<option value="open-now">Buka Sekarang</option>
<option value="24-hours">Buka 24 Jam</option>
</select>
<span class="material-symbols-outlined text-[18px] text-on-surface-variant absolute right-2.5 top-2.5 pointer-events-none">expand_more</span>
</div>
</div>
<!-- Sort By -->
<div class="col-span-2 md:col-span-4 lg:col-span-1 flex flex-col gap-1">
<label class="font-label-caps text-label-caps uppercase text-on-surface-variant">Urutkan</label>
<div class="relative">
<select class="w-full h-10 px-3 pr-8 rounded-lg bg-surface-container-low text-on-surface font-body-sm text-body-sm focus:outline-none focus:bg-surface-container appearance-none transition-colors cursor-pointer">
<option value="populer">Terpopuler</option>
<option value="rating">Rating Tertinggi</option>
<option value="terdekat">Paling Dekat</option>
<option value="terbaru">Destinasi Baru</option>
</select>
<span class="material-symbols-outlined text-[18px] text-on-surface-variant absolute right-2.5 top-2.5 pointer-events-none">swap_vert</span>
</div>
</div>
</div>
<!-- Result Count & Quick Reset -->
<div class="flex items-center justify-between pt-2 border-none">
<div class="flex items-center gap-2 text-on-surface-variant font-body-sm text-body-sm">
<span class="w-2 h-2 rounded-full bg-primary inline-block"></span>
<span>Menampilkan <strong class="text-on-surface font-bold">24</strong> dari 45 destinasi di Kota Padang</span>
</div>
<button class="font-label-sm text-label-md text-primary hover:text-primary-container font-semibold inline-flex items-center gap-1 transition-colors" type="button">
<span class="material-symbols-outlined text-[16px]">restart_alt</span>
          Reset Filter
        </button>
</div>
</div>
<!-- 3. DESTINASI GRID (3 COLUMNS) -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-space-lg">
<!-- CARD 1: Pantai Air Manis -->
<article class="flex flex-col bg-surface-container-lowest rounded-2xl shadow-sm hover:shadow-md transition-all duration-300 overflow-hidden group">
<div class="relative w-full aspect-[16/10] overflow-hidden bg-surface-container">
<img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" data-alt="A scenic panoramic view of Pantai Air Manis beach in Padang West Sumatra with gentle waves hitting golden sand, the iconic stone relief of Malin Kundang in the foreground, tropical palm trees, and misty view of Pulau Pisang in soft morning sunlight" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBcsLkE5r_D7_2F27F5yV0TO_lXpWquvjC5LLEBvtX0L6Z7nimtAs96Fais6nJoJfiNOWZnya3NWDfDlTCl2iRF6g7YSbDHc4kFBTdBsT-RnS4QIKIROfucinpTlkocbRdTEhQ9TjYWCXn0wkZiJZ8i0hEg01UfF2v4EvICc9m8l5xfhkrWUb9Tbz13kgNnBly3n9B704cIRjn7N4_a3QcHhJCOUPDy2NKfmSoy4_7MIRv-N0ANzq8SiA"/>
<div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-black/10"></div>
<!-- Category & Status Badges -->
<div class="absolute top-3 left-3 flex items-center gap-1.5 flex-wrap">
<span class="px-2.5 py-1 rounded-full bg-primary-container/90 backdrop-blur-md text-on-primary font-label-caps text-label-caps tracking-wider uppercase">
              Wisata Budaya &amp; Bahari
            </span>
</div>
<button aria-label="Simpan ke Favorit" class="absolute top-3 right-3 w-9 h-9 rounded-full bg-surface-container-lowest/80 backdrop-blur-md hover:bg-surface-container-lowest flex items-center justify-center text-on-surface transition-transform active:scale-90" onclick="this.querySelector('.material-symbols-outlined').classList.toggle('text-primary'); this.querySelector('.material-symbols-outlined').style.fontVariationSettings = this.querySelector('.material-symbols-outlined').style.fontVariationSettings.includes('1') ? '\'FILL\' 0' : '\'FILL\' 1';" type="button">
<span class="material-symbols-outlined text-[20px]" style="font-variation-settings: 'FILL' 0;">favorite</span>
</button>
<div class="absolute bottom-3 left-3 right-3 flex items-center justify-between text-white text-xs">
<span class="inline-flex items-center gap-1 font-label-md text-label-md text-white bg-black/40 px-2 py-1 rounded-md backdrop-blur-sm">
<span class="material-symbols-outlined text-[16px] text-secondary-fixed">location_on</span>
              Padang Selatan
            </span>
<span class="inline-flex items-center gap-1 font-label-md text-label-md text-white bg-black/40 px-2 py-1 rounded-md backdrop-blur-sm font-bold">
<span class="material-symbols-outlined text-[16px] text-secondary-fixed" style="font-variation-settings: 'FILL' 1;">star</span>
              4.7 <span class="text-white/80 font-normal">(1.840)</span>
</span>
</div>
</div>
<div class="p-space-md flex flex-col flex-grow justify-between gap-space-md">
<div class="flex flex-col gap-2">
<h2 class="font-title-md text-title-md text-on-surface font-bold group-hover:text-primary transition-colors">
              Pantai Air Manis &amp; Batu Malin Kundang
            </h2>
<p class="font-body-sm text-body-sm text-on-surface-variant line-clamp-2">
              Legenda terkenal batu Malin Kundang di tepi pantai berpasir landai, dengan latar pemandangan Pulau Pisang Gadang dan aktivitas ATV seru.
            </p>
<!-- Facilities Tags -->
<div class="flex items-center gap-1.5 flex-wrap pt-1">
<span class="px-2 py-0.5 rounded-md bg-surface-container font-label-caps text-label-caps text-on-surface-variant">Parkir Luas</span>
<span class="px-2 py-0.5 rounded-md bg-surface-container font-label-caps text-label-caps text-on-surface-variant">Musholla</span>
<span class="px-2 py-0.5 rounded-md bg-surface-container font-label-caps text-label-caps text-on-surface-variant">Rental ATV</span>
<span class="px-2 py-0.5 rounded-md bg-surface-container font-label-caps text-label-caps text-on-surface-variant">+2 Lainnya</span>
</div>
</div>
<div class="flex flex-col gap-3 pt-2">
<div class="flex items-center justify-between text-body-sm text-on-surface-variant bg-surface-container-low px-3 py-2 rounded-xl">
<div class="flex items-center gap-1.5">
<span class="material-symbols-outlined text-[16px] text-primary">schedule</span>
<span class="font-label-md text-label-md">06:00 - 18:30 WIB</span>
</div>
<div class="font-label-md text-label-md text-on-surface font-bold">
                Rp 10.000 <span class="font-normal text-on-surface-variant text-[11px]">/org</span>
</div>
</div>
<a class="w-full py-2.5 rounded-xl bg-primary hover:bg-primary-container text-on-primary font-label-lg text-label-lg font-bold flex items-center justify-center gap-2 transition-colors" href="{{ route('destinasi.show', 'pantai-air-manis') }}">
<span>Lihat Detail &amp; Rute</span>
<span class="material-symbols-outlined text-[18px]">arrow_forward</span>
</a>
</div>
</div>
</article>
<!-- CARD 2: Jembatan Siti Nurbaya -->
<article class="flex flex-col bg-surface-container-lowest rounded-2xl shadow-sm hover:shadow-md transition-all duration-300 overflow-hidden group">
<div class="relative w-full aspect-[16/10] overflow-hidden bg-surface-container">
<img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" data-alt="Night scenic view of Siti Nurbaya Bridge in Padang illuminated with warm architectural lights over the Batang Arau river with colorful wooden boats and sunset sky in twilight" src="https://lh3.googleusercontent.com/aida-public/AB6AXuC089AZ0qjJlblCw06EycPpkwR4KXLZsih9_aT42TBDJx_PlyAFeKrHf76aIowIi54AB0KVbRkyn28nxS32O9fANb6Y_Jqqao9zxrdUR3UQ5P_AEGdbu3hlOjta1iNi_TbV1t4OpMqGE_MjlZuFSHxUZkLrkjq07FhytOVV-SQWo7O-Sk6ixxJxlwCre7kgXDrdd67fUj_GADgW0LU1ND-E0xGx5IKw8vhriRdypWUIng3FNnBHDZUm8w"/>
<div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-black/10"></div>
<div class="absolute top-3 left-3 flex items-center gap-1.5 flex-wrap">
<span class="px-2.5 py-1 rounded-full bg-secondary text-on-secondary font-label-caps text-label-caps tracking-wider uppercase font-bold">
              Landmark &amp; Romantisme
            </span>
</div>
<button aria-label="Simpan ke Favorit" class="absolute top-3 right-3 w-9 h-9 rounded-full bg-surface-container-lowest/80 backdrop-blur-md hover:bg-surface-container-lowest flex items-center justify-center text-on-surface transition-transform active:scale-90" onclick="this.querySelector('.material-symbols-outlined').classList.toggle('text-primary'); this.querySelector('.material-symbols-outlined').style.fontVariationSettings = this.querySelector('.material-symbols-outlined').style.fontVariationSettings.includes('1') ? '\'FILL\' 0' : '\'FILL\' 1';" type="button">
<span class="material-symbols-outlined text-[20px]" style="font-variation-settings: 'FILL' 0;">favorite</span>
</button>
<div class="absolute bottom-3 left-3 right-3 flex items-center justify-between text-white text-xs">
<span class="inline-flex items-center gap-1 font-label-md text-label-md text-white bg-black/40 px-2 py-1 rounded-md backdrop-blur-sm">
<span class="material-symbols-outlined text-[16px] text-secondary-fixed">location_on</span>
              Padang Barat
            </span>
<span class="inline-flex items-center gap-1 font-label-md text-label-md text-white bg-black/40 px-2 py-1 rounded-md backdrop-blur-sm font-bold">
<span class="material-symbols-outlined text-[16px] text-secondary-fixed" style="font-variation-settings: 'FILL' 1;">star</span>
              4.8 <span class="text-white/80 font-normal">(2.450)</span>
</span>
</div>
</div>
<div class="p-space-md flex flex-col flex-grow justify-between gap-space-md">
<div class="flex flex-col gap-2">
<h2 class="font-title-md text-title-md text-on-surface font-bold group-hover:text-primary transition-colors">
              Jembatan Siti Nurbaya &amp; Kawasan Batang Arau
            </h2>
<p class="font-body-sm text-body-sm text-on-surface-variant line-clamp-2">
              Jembatan megah dengan tata lampu estetis di malam hari, deretan penjaja jagung bakar khas &amp; pisang bakar saus durian tepi sungai.
            </p>
<div class="flex items-center gap-1.5 flex-wrap pt-1">
<span class="px-2 py-0.5 rounded-md bg-surface-container font-label-caps text-label-caps text-on-surface-variant">Spot Foto Malam</span>
<span class="px-2 py-0.5 rounded-md bg-surface-container font-label-caps text-label-caps text-on-surface-variant">Kuliner Malam</span>
<span class="px-2 py-0.5 rounded-md bg-surface-container font-label-caps text-label-caps text-on-surface-variant">Jalur Pejalan Kaki</span>
</div>
</div>
<div class="flex flex-col gap-3 pt-2">
<div class="flex items-center justify-between text-body-sm text-on-surface-variant bg-surface-container-low px-3 py-2 rounded-xl">
<div class="flex items-center gap-1.5">
<span class="material-symbols-outlined text-[16px] text-primary">schedule</span>
<span class="font-label-md text-label-md text-on-surface font-semibold">Buka 24 Jam</span>
</div>
<div class="font-label-md text-label-md text-secondary font-bold">
                Gratis Masuk
              </div>
</div>
<a class="w-full py-2.5 rounded-xl bg-primary hover:bg-primary-container text-on-primary font-label-lg text-label-lg font-bold flex items-center justify-center gap-2 transition-colors" href="{{ route('destinasi.show', 'pantai-air-manis') }}">
<span>Lihat Detail &amp; Rute</span>
<span class="material-symbols-outlined text-[18px]">arrow_forward</span>
</a>
</div>
</div>
</article>
<!-- CARD 3: Masjid Raya Sumatera Barat -->
<article class="flex flex-col bg-surface-container-lowest rounded-2xl shadow-sm hover:shadow-md transition-all duration-300 overflow-hidden group">
<div class="relative w-full aspect-[16/10] overflow-hidden bg-surface-container">
<img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" data-alt="Grand architecture of the Grand Mosque of West Sumatra in Padang featuring sweeping Gonjong inspired roof shaped like a fabric canopy under clear blue sky with green lawns and landscaped gardens" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDDHG8MuhZldoxhH0niM0rIrR4CkBFgK2yGrXleXJ6_G3yfQxZ_eqpz3kEfsI-yz81HK84jjROem5GOBvZaWdOo9yQCOTBhnSNUkdHI3csjSlCHd89PKYRfF0mjOcGFdcMLEWSgItpe-bTBuLhRC8tFE8K9n4s3ZS6A701VO00GZ-e5_PEFBSjnjqp3gqbCEMy3oPbz0QgHiXoLQdZD2TKXft9CHPTkYrE5iZrme6i7EE_7H5iwYEP_kg"/>
<div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-black/10"></div>
<div class="absolute top-3 left-3 flex items-center gap-1.5 flex-wrap">
<span class="px-2.5 py-1 rounded-full bg-primary text-on-primary font-label-caps text-label-caps tracking-wider uppercase font-bold">
              Wisata Religi &amp; Arsitektur
            </span>
</div>
<button aria-label="Simpan ke Favorit" class="absolute top-3 right-3 w-9 h-9 rounded-full bg-surface-container-lowest/80 backdrop-blur-md hover:bg-surface-container-lowest flex items-center justify-center text-on-surface transition-transform active:scale-90" onclick="this.querySelector('.material-symbols-outlined').classList.toggle('text-primary'); this.querySelector('.material-symbols-outlined').style.fontVariationSettings = this.querySelector('.material-symbols-outlined').style.fontVariationSettings.includes('1') ? '\'FILL\' 0' : '\'FILL\' 1';" type="button">
<span class="material-symbols-outlined text-[20px]" style="font-variation-settings: 'FILL' 0;">favorite</span>
</button>
<div class="absolute bottom-3 left-3 right-3 flex items-center justify-between text-white text-xs">
<span class="inline-flex items-center gap-1 font-label-md text-label-md text-white bg-black/40 px-2 py-1 rounded-md backdrop-blur-sm">
<span class="material-symbols-outlined text-[16px] text-secondary-fixed">location_on</span>
              Padang Utara
            </span>
<span class="inline-flex items-center gap-1 font-label-md text-label-md text-white bg-black/40 px-2 py-1 rounded-md backdrop-blur-sm font-bold">
<span class="material-symbols-outlined text-[16px] text-secondary-fixed" style="font-variation-settings: 'FILL' 1;">star</span>
              4.9 <span class="text-white/80 font-normal">(4.120)</span>
</span>
</div>
</div>
<div class="p-space-md flex flex-col flex-grow justify-between gap-space-md">
<div class="flex flex-col gap-2">
<h2 class="font-title-md text-title-md text-on-surface font-bold group-hover:text-primary transition-colors">
              Masjid Raya Sumatera Barat
            </h2>
<p class="font-body-sm text-body-sm text-on-surface-variant line-clamp-2">
              Landmark mahakarya arsitektur tahan gempa berbentuk gonjong bentangan kain segitiga saat perletakan Hajar Aswad oleh Nabi Muhammad SAW.
            </p>
<div class="flex items-center gap-1.5 flex-wrap pt-1">
<span class="px-2 py-0.5 rounded-md bg-surface-container font-label-caps text-label-caps text-on-surface-variant">Taman Hijau</span>
<span class="px-2 py-0.5 rounded-md bg-surface-container font-label-caps text-label-caps text-on-surface-variant">Menara Pandang</span>
<span class="px-2 py-0.5 rounded-md bg-surface-container font-label-caps text-label-caps text-on-surface-variant">Parkir Bus Luas</span>
</div>
</div>
<div class="flex flex-col gap-3 pt-2">
<div class="flex items-center justify-between text-body-sm text-on-surface-variant bg-surface-container-low px-3 py-2 rounded-xl">
<div class="flex items-center gap-1.5">
<span class="material-symbols-outlined text-[16px] text-primary">schedule</span>
<span class="font-label-md text-label-md">04:00 - 22:00 WIB</span>
</div>
<div class="font-label-md text-label-md text-secondary font-bold">
                Gratis Masuk
              </div>
</div>
<a class="w-full py-2.5 rounded-xl bg-primary hover:bg-primary-container text-on-primary font-label-lg text-label-lg font-bold flex items-center justify-center gap-2 transition-colors" href="#">
<span>Lihat Detail &amp; Rute</span>
<span class="material-symbols-outlined text-[18px]">arrow_forward</span>
</a>
</div>
</div>
</article>
<!-- CARD 4: Pulau Pasumpahan & Sikuai -->
<article class="flex flex-col bg-surface-container-lowest rounded-2xl shadow-sm hover:shadow-md transition-all duration-300 overflow-hidden group">
<div class="relative w-full aspect-[16/10] overflow-hidden bg-surface-container">
<img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" data-alt="Exotic tropical aerial shot of Pasumpahan Island with crystalline turquoise seawater, white sand beach, wooden pier, coral reefs and lush coconut trees under sunny equatorial sky" src="https://lh3.googleusercontent.com/aida-public/AB6AXuD3xuxXotlAQlw6aoKWPHwI4fc_vy1Utx7ceSX-ZvT2hKULPyG-NOtIBMRQlWCzCadxPGsAuDF-mBi2zLELUxWThzZveUad8JgRo8Eg6KquUmfTFok_DYORTiI6BTh3yrhin-fQx82MTtZH47ODOmMYo9Bj2s5Cbkt4Pw49BSVlXqRx8kjtapKWXpilbw9AWvaR29qSK8PGWeaiDYMBv4d28fpqk6RyspI3bnUPYfHhbSUr1ofSBufCfA"/>
<div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-black/10"></div>
<div class="absolute top-3 left-3 flex items-center gap-1.5 flex-wrap">
<span class="px-2.5 py-1 rounded-full bg-tertiary text-on-tertiary font-label-caps text-label-caps tracking-wider uppercase font-bold">
              Wisata Bahari &amp; Snorkeling
            </span>
</div>
<button aria-label="Simpan ke Favorit" class="absolute top-3 right-3 w-9 h-9 rounded-full bg-surface-container-lowest/80 backdrop-blur-md hover:bg-surface-container-lowest flex items-center justify-center text-on-surface transition-transform active:scale-90" onclick="this.querySelector('.material-symbols-outlined').classList.toggle('text-primary'); this.querySelector('.material-symbols-outlined').style.fontVariationSettings = this.querySelector('.material-symbols-outlined').style.fontVariationSettings.includes('1') ? '\'FILL\' 0' : '\'FILL\' 1';" type="button">
<span class="material-symbols-outlined text-[20px]" style="font-variation-settings: 'FILL' 0;">favorite</span>
</button>
<div class="absolute bottom-3 left-3 right-3 flex items-center justify-between text-white text-xs">
<span class="inline-flex items-center gap-1 font-label-md text-label-md text-white bg-black/40 px-2 py-1 rounded-md backdrop-blur-sm">
<span class="material-symbols-outlined text-[16px] text-secondary-fixed">location_on</span>
              Bungus Teluk Kabung
            </span>
<span class="inline-flex items-center gap-1 font-label-md text-label-md text-white bg-black/40 px-2 py-1 rounded-md backdrop-blur-sm font-bold">
<span class="material-symbols-outlined text-[16px] text-secondary-fixed" style="font-variation-settings: 'FILL' 1;">star</span>
              4.9 <span class="text-white/80 font-normal">(1.150)</span>
</span>
</div>
</div>
<div class="p-space-md flex flex-col flex-grow justify-between gap-space-md">
<div class="flex flex-col gap-2">
<h2 class="font-title-md text-title-md text-on-surface font-bold group-hover:text-primary transition-colors">
              Pulau Pasumpahan &amp; Pulau Sikuai
            </h2>
<p class="font-body-sm text-body-sm text-on-surface-variant line-clamp-2">
              Pulau eksotis bergradasi air laut toska, terumbu karang indah untuk diving &amp; snorkeling, serta spot camping pantai tropis yang damai.
            </p>
<div class="flex items-center gap-1.5 flex-wrap pt-1">
<span class="px-2 py-0.5 rounded-md bg-surface-container font-label-caps text-label-caps text-on-surface-variant">Sewa Snorkel</span>
<span class="px-2 py-0.5 rounded-md bg-surface-container font-label-caps text-label-caps text-on-surface-variant">Camping Ground</span>
<span class="px-2 py-0.5 rounded-md bg-surface-container font-label-caps text-label-caps text-on-surface-variant">Dermaga Boat</span>
</div>
</div>
<div class="flex flex-col gap-3 pt-2">
<div class="flex items-center justify-between text-body-sm text-on-surface-variant bg-surface-container-low px-3 py-2 rounded-xl">
<div class="flex items-center gap-1.5">
<span class="material-symbols-outlined text-[16px] text-primary">schedule</span>
<span class="font-label-md text-label-md">07:00 - 17:00 WIB</span>
</div>
<div class="font-label-md text-label-md text-on-surface font-bold">
                Rp 45.000 <span class="font-normal text-on-surface-variant text-[11px]">/boat</span>
</div>
</div>
<a class="w-full py-2.5 rounded-xl bg-primary hover:bg-primary-container text-on-primary font-label-lg text-label-lg font-bold flex items-center justify-center gap-2 transition-colors" href="#">
<span>Lihat Detail &amp; Rute</span>
<span class="material-symbols-outlined text-[18px]">arrow_forward</span>
</a>
</div>
</div>
</article>
<!-- CARD 5: Museum Adityawarman -->
<article class="flex flex-col bg-surface-container-lowest rounded-2xl shadow-sm hover:shadow-md transition-all duration-300 overflow-hidden group">
<div class="relative w-full aspect-[16/10] overflow-hidden bg-surface-container">
<img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" data-alt="Authentic traditional Rumah Gadang architecture of Adityawarman Museum in Padang surrounded by shady heritage trees, lush green park and decorative Minangkabau carvings" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBBGpeKLWw-KS_n1xOOn7Wp1mA01URFh0wyYXYmOrKz_pS44zmDFsHrm1K8_xkkBoG5iK07-LL3UaFXvQ9X2YYgyYtcuQzou1L_BCJ0no03QAn3-9pdJnkiYGOHeaDE0WVjAPjtxKY-rJoj9dx7L7ldmID_TPCNpCkgg9qgD0Ah4tQdLFayhm4jeJiatY06DKp2Bd6VuV_vQNx-hUnF_IbVpYBBNUZnla7aWukQdrwHonaLhgCr9vWcpQ"/>
<div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-black/10"></div>
<div class="absolute top-3 left-3 flex items-center gap-1.5 flex-wrap">
<span class="px-2.5 py-1 rounded-full bg-primary-container/90 backdrop-blur-md text-on-primary font-label-caps text-label-caps tracking-wider uppercase font-bold">
              Wisata Sejarah &amp; Warisan
            </span>
</div>
<button aria-label="Simpan ke Favorit" class="absolute top-3 right-3 w-9 h-9 rounded-full bg-surface-container-lowest/80 backdrop-blur-md hover:bg-surface-container-lowest flex items-center justify-center text-on-surface transition-transform active:scale-90" onclick="this.querySelector('.material-symbols-outlined').classList.toggle('text-primary'); this.querySelector('.material-symbols-outlined').style.fontVariationSettings = this.querySelector('.material-symbols-outlined').style.fontVariationSettings.includes('1') ? '\'FILL\' 0' : '\'FILL\' 1';" type="button">
<span class="material-symbols-outlined text-[20px]" style="font-variation-settings: 'FILL' 0;">favorite</span>
</button>
<div class="absolute bottom-3 left-3 right-3 flex items-center justify-between text-white text-xs">
<span class="inline-flex items-center gap-1 font-label-md text-label-md text-white bg-black/40 px-2 py-1 rounded-md backdrop-blur-sm">
<span class="material-symbols-outlined text-[16px] text-secondary-fixed">location_on</span>
              Padang Barat
            </span>
<span class="inline-flex items-center gap-1 font-label-md text-label-md text-white bg-black/40 px-2 py-1 rounded-md backdrop-blur-sm font-bold">
<span class="material-symbols-outlined text-[16px] text-secondary-fixed" style="font-variation-settings: 'FILL' 1;">star</span>
              4.6 <span class="text-white/80 font-normal">(950)</span>
</span>
</div>
</div>
<div class="p-space-md flex flex-col flex-grow justify-between gap-space-md">
<div class="flex flex-col gap-2">
<h2 class="font-title-md text-title-md text-on-surface font-bold group-hover:text-primary transition-colors">
              Museum Adityawarman (Taman Melati)
            </h2>
<p class="font-body-sm text-body-sm text-on-surface-variant line-clamp-2">
              Museum berbentuk Rumah Gadang Gajah Maharam termegah yang menyimpan ribuan benda cagar budaya, koleksi etnografi, dan busana adat Minangkabau.
            </p>
<div class="flex items-center gap-1.5 flex-wrap pt-1">
<span class="px-2 py-0.5 rounded-md bg-surface-container font-label-caps text-label-caps text-on-surface-variant">Pemandu Edukasi</span>
<span class="px-2 py-0.5 rounded-md bg-surface-container font-label-caps text-label-caps text-on-surface-variant">Toko Suvenir</span>
<span class="px-2 py-0.5 rounded-md bg-surface-container font-label-caps text-label-caps text-on-surface-variant">Area Ramah Anak</span>
</div>
</div>
<div class="flex flex-col gap-3 pt-2">
<div class="flex items-center justify-between text-body-sm text-on-surface-variant bg-surface-container-low px-3 py-2 rounded-xl">
<div class="flex items-center gap-1.5">
<span class="material-symbols-outlined text-[16px] text-primary">schedule</span>
<span class="font-label-md text-label-md">Sel-Min 08:00 - 16:00</span>
</div>
<div class="font-label-md text-label-md text-on-surface font-bold">
                Rp 5.000 <span class="font-normal text-on-surface-variant text-[11px]">/org</span>
</div>
</div>
<a class="w-full py-2.5 rounded-xl bg-primary hover:bg-primary-container text-on-primary font-label-lg text-label-lg font-bold flex items-center justify-center gap-2 transition-colors" href="#">
<span>Lihat Detail &amp; Rute</span>
<span class="material-symbols-outlined text-[18px]">arrow_forward</span>
</a>
</div>
</div>
</article>
<!-- CARD 6: Pantai Padang (Taplau) -->
<article class="flex flex-col bg-surface-container-lowest rounded-2xl shadow-sm hover:shadow-md transition-all duration-300 overflow-hidden group">
<div class="relative w-full aspect-[16/10] overflow-hidden bg-surface-container">
<img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" data-alt="Vibrant golden hour sunset along Taplau Pantai Padang shoreline promenade with the iconic IORA sign monument, families cycling, and waves crashing against sea walls" src="https://lh3.googleusercontent.com/aida-public/AB6AXuCwxcqXiYXq2AEnGR-sSywfIUz8B5XHgPaq9gGNvNrgXH6Opd6PRQt4PTDPvVDDJgVuBjEoQ2Bh4QpYzCoBhnpuLBm3MaOjESxSk87SVX7mKuEBMGHq8ZQu5q7iCpujttQxPcam1YNJhs758h8vviQq6gmNOo7EdNP6I4hrYPxDgO7rOti9X-HgNX-MyMchc38fn19Ho1pclvYtjBqTfr8V0CQCRQ0Gx49qya4Mao9fFx6R_gY9wxK7dg"/>
<div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-black/10"></div>
<div class="absolute top-3 left-3 flex items-center gap-1.5 flex-wrap">
<span class="px-2.5 py-1 rounded-full bg-secondary-container text-on-secondary-container font-label-caps text-label-caps tracking-wider uppercase font-bold">
              Wisata Pantai &amp; Kuliner
            </span>
</div>
<button aria-label="Simpan ke Favorit" class="absolute top-3 right-3 w-9 h-9 rounded-full bg-surface-container-lowest/80 backdrop-blur-md hover:bg-surface-container-lowest flex items-center justify-center text-on-surface transition-transform active:scale-90" onclick="this.querySelector('.material-symbols-outlined').classList.toggle('text-primary'); this.querySelector('.material-symbols-outlined').style.fontVariationSettings = this.querySelector('.material-symbols-outlined').style.fontVariationSettings.includes('1') ? '\'FILL\' 0' : '\'FILL\' 1';" type="button">
<span class="material-symbols-outlined text-[20px]" style="font-variation-settings: 'FILL' 0;">favorite</span>
</button>
<div class="absolute bottom-3 left-3 right-3 flex items-center justify-between text-white text-xs">
<span class="inline-flex items-center gap-1 font-label-md text-label-md text-white bg-black/40 px-2 py-1 rounded-md backdrop-blur-sm">
<span class="material-symbols-outlined text-[16px] text-secondary-fixed">location_on</span>
              Purus - Olo Ladang
            </span>
<span class="inline-flex items-center gap-1 font-label-md text-label-md text-white bg-black/40 px-2 py-1 rounded-md backdrop-blur-sm font-bold">
<span class="material-symbols-outlined text-[16px] text-secondary-fixed" style="font-variation-settings: 'FILL' 1;">star</span>
              4.8 <span class="text-white/80 font-normal">(3.670)</span>
</span>
</div>
</div>
<div class="p-space-md flex flex-col flex-grow justify-between gap-space-md">
<div class="flex flex-col gap-2">
<h2 class="font-title-md text-title-md text-on-surface font-bold group-hover:text-primary transition-colors">
              Pantai Padang (Taplau) &amp; Tugu IORA
            </h2>
<p class="font-body-sm text-body-sm text-on-surface-variant line-clamp-2">
              Garis pantai utama perkotaan dengan pedestrian lebar bersih, landmark monumen IORA dan Merpati Perdamaian, serta panorama sunset spektakuler.
            </p>
<div class="flex items-center gap-1.5 flex-wrap pt-1">
<span class="px-2 py-0.5 rounded-md bg-surface-container font-label-caps text-label-caps text-on-surface-variant">Jalur Jogging</span>
<span class="px-2 py-0.5 rounded-md bg-surface-container font-label-caps text-label-caps text-on-surface-variant">Sentra Langkitang</span>
<span class="px-2 py-0.5 rounded-md bg-surface-container font-label-caps text-label-caps text-on-surface-variant">Sewa Sepeda Listrik</span>
</div>
</div>
<div class="flex flex-col gap-3 pt-2">
<div class="flex items-center justify-between text-body-sm text-on-surface-variant bg-surface-container-low px-3 py-2 rounded-xl">
<div class="flex items-center gap-1.5">
<span class="material-symbols-outlined text-[16px] text-primary">schedule</span>
<span class="font-label-md text-label-md text-on-surface font-semibold">Buka 24 Jam</span>
</div>
<div class="font-label-md text-label-md text-secondary font-bold">
                Gratis Masuk
              </div>
</div>
<a class="w-full py-2.5 rounded-xl bg-primary hover:bg-primary-container text-on-primary font-label-lg text-label-lg font-bold flex items-center justify-center gap-2 transition-colors" href="#">
<span>Lihat Detail &amp; Rute</span>
<span class="material-symbols-outlined text-[18px]">arrow_forward</span>
</a>
</div>
</div>
</article>
</div>
<!-- 4. INTERACTIVE MAP PREVIEW CARD -->
<div class="w-full bg-surface-container-lowest rounded-2xl shadow-sm p-space-md lg:p-space-lg flex flex-col lg:flex-row items-center gap-space-lg">
<div class="w-full lg:w-7/12 flex flex-col gap-space-md">
<div class="flex items-center gap-2">
<span class="w-8 h-8 rounded-lg bg-primary/10 text-primary flex items-center justify-center">
<span class="material-symbols-outlined text-[20px]">map</span>
</span>
<h3 class="font-headline-sm text-headline-sm text-on-surface font-bold">
            Peta Sebaran Destinasi &amp; Panduan Rute
          </h3>
</div>
<p class="font-body-md text-body-md text-on-surface-variant">
          Eksplorasi titik wisata Padang secara terstruktur. Temukan akses tercepat langsung dari <strong>Bandara Internasional Minangkabau (BIM)</strong> menggunakan kereta bandara Minangkabau Ekspres atau armada <strong>Trans Padang Koridor 1 &amp; 2</strong> yang beroperasi melayani seluruh pesisir kota.
        </p>
<!-- Connectivity Badges Grid -->
<div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-1">
<div class="flex items-center gap-3 p-3 rounded-xl bg-surface-container-low">
<span class="material-symbols-outlined text-primary text-[24px]">flight</span>
<div class="flex flex-col">
<span class="font-label-caps text-label-caps uppercase text-on-surface-variant">Akses Dari Bandara (BIM)</span>
<span class="font-title-md text-title-md font-bold text-on-surface">35-45 Menit Perjalanan</span>
</div>
</div>
<div class="flex items-center gap-3 p-3 rounded-xl bg-surface-container-low">
<span class="material-symbols-outlined text-secondary text-[24px]">directions_bus</span>
<div class="flex flex-col">
<span class="font-label-caps text-label-caps uppercase text-on-surface-variant">Trans Padang Terkoneksi</span>
<span class="font-title-md text-title-md font-bold text-on-surface">Koridor 1, 2, &amp; 3 Aktif</span>
</div>
</div>
</div>
<!-- Tips Callout -->
<div class="p-3.5 rounded-xl bg-secondary-fixed/40 flex items-start gap-3">
<span class="material-symbols-outlined text-secondary text-[22px] mt-0.5">lightbulb</span>
<p class="font-body-sm text-body-sm text-on-secondary-fixed-variant leading-relaxed">
<strong>Tips Berkeliling:</strong> Gunakan pembayaran non-tunai (QRIS / Brizzi) saat menaiki Trans Padang dengan tarif hanya Rp 3.500 untuk keliling pantai Taplau hingga kawasan pusat cagar budaya kota tua Batang Arau.
          </p>
</div>
</div>
<!-- Map Container Box -->
<div class="w-full lg:w-5/12 h-72 rounded-xl overflow-hidden shadow-inner relative group">
<div class="w-full h-full bg-cover bg-center rounded-xl" data-location="Padang, West Sumatra, Indonesia" style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuD7A2zF_7X2dOA-fSHsciUq11tpaboyAzDuYdObXN4t_pB7enCcgmNAkV-6M0TDKeZ7eLbNQKXz9P9w81ydK62Ys5Ri_IABYWl3jRhc7kML1GRcr7fbUY5DTXja4agVs_Ik0uIxLAjVBrZA1k1PA0ozj44XJyIpHKyotbVWQ4ghk3rFnwjNLQCPJ4OyZV9hnKnkHneBHLuTvtt6nI11xPCbyHrlY6ZKO7WXcPbYWFpSN8qE_qipmXuPdQ')"></div>
<div class="absolute inset-0 bg-primary/10 group-hover:bg-transparent transition-colors pointer-events-none"></div>
<a class="absolute bottom-4 left-4 right-4 bg-surface-container-lowest/95 backdrop-blur-md hover:bg-surface-container-lowest text-on-surface font-label-lg text-label-lg font-bold py-2.5 px-4 rounded-xl shadow-md flex items-center justify-center gap-2 transition-all" href="#">
<span class="material-symbols-outlined text-[20px] text-primary">navigation</span>
<span>Buka Navigasi Peta Lengkap</span>
</a>
</div>
</div>
<!-- 5. PAGINATION & PARTNERSHIP BANNER -->
<div class="flex flex-col gap-space-lg pt-space-xs">
<!-- Pagination -->
<nav aria-label="Pagination" class="flex items-center justify-center gap-2">
<button class="w-10 h-10 rounded-xl bg-surface-container text-outline flex items-center justify-center cursor-not-allowed" disabled="" type="button">
<span class="material-symbols-outlined text-[18px]">chevron_left</span>
</button>
<button class="w-10 h-10 rounded-xl bg-primary text-on-primary font-label-md text-label-md font-bold shadow-sm" type="button">
          1
        </button>
<button class="w-10 h-10 rounded-xl bg-surface-container-lowest text-on-surface hover:bg-surface-container font-label-md text-label-md font-medium transition-colors" type="button">
          2
        </button>
<button class="w-10 h-10 rounded-xl bg-surface-container-lowest text-on-surface hover:bg-surface-container font-label-md text-label-md font-medium transition-colors" type="button">
          3
        </button>
<span class="px-2 text-outline-variant font-medium">...</span>
<button class="w-10 h-10 rounded-xl bg-surface-container-lowest text-on-surface hover:bg-surface-container font-label-md text-label-md font-medium transition-colors" type="button">
          8
        </button>
<button class="w-10 h-10 rounded-xl bg-surface-container-lowest text-on-surface hover:bg-surface-container flex items-center justify-center transition-colors" type="button">
<span class="material-symbols-outlined text-[18px]">chevron_right</span>
</button>
</nav>
<!-- Partnership CTA Banner -->
<div class="w-full bg-gradient-to-r from-primary via-primary-container to-tertiary text-on-primary p-space-lg rounded-2xl shadow-sm flex flex-col md:flex-row items-center justify-between gap-space-md">
<div class="flex items-center gap-space-md">
<div class="w-12 h-12 rounded-xl bg-white/10 backdrop-blur-md flex items-center justify-center text-secondary-fixed flex-shrink-0">
<span class="material-symbols-outlined text-[28px]">storefront</span>
</div>
<div class="flex flex-col gap-1">
<h4 class="font-headline-sm text-headline-sm font-bold text-on-primary">
              Ingin Mendaftarkan Tempat Wisata atau Penginapan Anda?
            </h4>
<p class="font-body-md text-body-md text-white/80">
              Bergabunglah bersama jejaring ekosistem digital RuangPadang untuk memperluas jangkauan wisatawan nusantara dan mancanegara secara gratis.
            </p>
</div>
</div>
<a class="whitespace-nowrap px-6 py-3 rounded-xl bg-secondary hover:bg-secondary-fixed-dim text-on-secondary font-label-lg text-label-lg font-bold shadow-md transition-all flex items-center gap-2 flex-shrink-0" data-path="tentang-kami" href="#">
<span>Gabung Jadi Mitra</span>
<span class="material-symbols-outlined text-[18px]">arrow_forward</span>
</a>
</div>
</div>
</div>
</div></main>

@endsection
