@extends('layouts.app')

@section('title', 'Laporan Warga')

@section('content')

{{-- PASTE ISI UTAMA DARI code.html DI SINI --}}
<!-- TOP HERO & STATS SECTION -->
<section class="relative w-full bg-gradient-to-b from-surface-container-low via-surface to-surface pb-space-xl overflow-hidden">
<!-- Subtle Cultural Geometric Ambient Vectors (Gonjong subtle accent) -->
<div class="absolute right-0 top-0 w-96 h-96 bg-primary/5 rounded-full blur-3xl pointer-events-none -mr-20 -mt-20"></div>
<div class="absolute left-1/3 top-10 w-72 h-72 bg-secondary-container/10 rounded-full blur-2xl pointer-events-none"></div>
<div class="max-w-[1280px] mx-auto px-6 lg:px-margin pt-space-lg relative z-10">
<!-- Breadcrumbs -->
<nav aria-label="Breadcrumb" class="flex items-center gap-space-xs font-body-sm text-body-sm text-on-surface-variant mb-space-md">
<a class="hover:text-primary transition-colors flex items-center gap-1" href="#">
<span class="material-symbols-outlined text-[16px]">home</span> Beranda
        </a>
<span class="text-outline-variant">/</span>
<a class="hover:text-primary transition-colors" href="#">Layanan Publik</a>
<span class="text-outline-variant">/</span>
<span class="text-primary font-medium font-label-md">Laporan Aspirasi &amp; Pengaduan Warga</span>
</nav>
<!-- Badge & Hero Title Header -->
<div class="flex flex-col lg:flex-row lg:items-end justify-between gap-space-lg mb-space-lg">
<div class="max-w-3xl">
<div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-primary/10 text-primary mb-3">
<span class="relative flex h-2 w-2">
<span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-primary opacity-75"></span>
<span class="relative inline-flex rounded-full h-2 w-2 bg-primary"></span>
</span>
<span class="font-label-caps text-label-caps tracking-wider uppercase">Smart City &amp; Pelayanan Publik Terpadu Kota Padang</span>
</div>
<h1 class="font-headline-xl text-headline-xl text-on-background tracking-tight font-extrabold mb-space-sm leading-tight">
            Suara Warga Padang: <span class="text-primary">Kawal Kota Bersih, Nyaman, &amp; Tertib</span>
</h1>
<p class="font-body-lg text-body-lg text-on-surface-variant leading-relaxed">
            Wadah resmi pelaporan infrastruktur, kebersihan lingkungan, penerangan jalan umum (PJU), ketertiban fasilitas publik, dan layanan darurat. Terintegrasi langsung dengan Dinas PUPR, DLH, Satpol PP, dan Padang Siaga 112 secara transparan dan akuntabel.
          </p>
</div>
<!-- Gonjong Inspired Badge Card -->
<div class="hidden xl:flex flex-col items-start p-4 rounded-xl bg-surface-container-lowest shadow-sm">
<div class="flex items-center gap-2 text-secondary mb-1">
<span class="material-symbols-outlined text-[20px]">verified</span>
<span class="font-label-md text-label-md font-bold uppercase tracking-wider">Layanan Resmi Pemko Padang</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant max-w-[220px]">
            Sistem pengaduan masyarakat berbasis digital standar ISO 27001 Terintegrasi SP4N-LAPOR!
          </p>
</div>
</div>
<!-- Live Counters Ribbon (Bento Micro Cards) -->
<div class="grid grid-cols-2 lg:grid-cols-4 gap-space-md">
<div class="bg-surface-container-lowest rounded-xl p-space-md shadow-sm flex items-center gap-space-md">
<div class="w-12 h-12 rounded-lg bg-primary/10 flex items-center justify-center text-primary flex-shrink-0">
<span class="material-symbols-outlined text-[26px]">task_alt</span>
</div>
<div class="flex flex-col">
<div class="flex items-baseline gap-1">
<span class="font-headline-md text-headline-md font-bold text-on-surface">1.428</span>
<span class="font-label-caps text-label-caps text-secondary font-bold">(94.2%)</span>
</div>
<span class="font-body-sm text-body-sm text-on-surface-variant">Total Laporan Dituntaskan</span>
</div>
</div>
<div class="bg-surface-container-lowest rounded-xl p-space-md shadow-sm flex items-center gap-space-md">
<div class="w-12 h-12 rounded-lg bg-secondary/15 flex items-center justify-center text-secondary flex-shrink-0">
<span class="material-symbols-outlined text-[26px]">timelapse</span>
</div>
<div class="flex flex-col">
<span class="font-headline-md text-headline-md font-bold text-on-surface">&lt; 24 Jam</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Rerata Respons Awal Dinas</span>
</div>
</div>
<div class="bg-surface-container-lowest rounded-xl p-space-md shadow-sm flex items-center gap-space-md">
<div class="w-12 h-12 rounded-lg bg-surface-container-high flex items-center justify-center text-on-surface flex-shrink-0">
<span class="material-symbols-outlined text-[26px]">location_city</span>
</div>
<div class="flex flex-col">
<span class="font-headline-md text-headline-md font-bold text-on-surface">11 Kecamatan</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Terpantau Real-Time</span>
</div>
</div>
<div class="bg-surface-container-lowest rounded-xl p-space-md shadow-sm flex items-center gap-space-md">
<div class="w-12 h-12 rounded-lg bg-primary-container text-on-primary flex items-center justify-center flex-shrink-0">
<span class="material-symbols-outlined text-[26px]">security</span>
</div>
<div class="flex flex-col">
<span class="font-headline-md text-headline-md font-bold text-on-surface">100% Bersih</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Bebas Pungli &amp; Terbuka</span>
</div>
</div>
</div>
</div>
</section>
<!-- QUICK TRACKING WIDGET -->
<section class="relative max-w-[1280px] mx-auto px-6 lg:px-margin -mt-4 mb-space-xl z-20 w-full">
<div class="bg-surface-container-lowest rounded-xl p-space-lg shadow-md">
<div class="flex flex-col lg:flex-row items-stretch lg:items-center justify-between gap-space-md">
<div class="flex items-center gap-space-md">
<div class="w-12 h-12 rounded-full bg-secondary/15 flex items-center justify-center text-secondary flex-shrink-0">
<span class="material-symbols-outlined text-[24px]">manage_search</span>
</div>
<div>
<h2 class="font-title-md text-title-md font-bold text-on-surface">Lacak Progres Tiket Aduan Anda</h2>
<p class="font-body-sm text-body-sm text-on-surface-variant">Pantau status peninjauan dinas secara langsung dengan kode unik tiket atau WhatsApp.</p>
</div>
</div>
<form class="flex-1 max-w-2xl flex flex-col sm:flex-row items-center gap-space-sm" onsubmit="event.preventDefault();">
<div class="relative w-full">
<span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline text-[20px]">confirmation_number</span>
<input class="w-full h-11 pl-10 pr-4 bg-surface-container-low text-on-surface font-body-md text-body-md rounded-lg focus:bg-surface-container-lowest focus:outline-none focus:ring-2 focus:ring-primary/20 placeholder:text-outline" placeholder="Masukkan Nomor Tiket Aduan (contoh: RP-ADU-2025-0849)" type="text"/>
</div>
<button class="w-full sm:w-auto h-11 px-6 bg-primary hover:bg-primary-container text-on-primary font-label-lg text-label-lg rounded-lg transition-colors flex items-center justify-center gap-2 flex-shrink-0" type="submit">
<span class="material-symbols-outlined text-[18px]">search</span>
<span>Lacak Status</span>
</button>
</form>
</div>
<div class="mt-3 pt-3 flex flex-wrap items-center justify-between gap-2 text-on-surface-variant font-body-sm text-body-sm">
<span class="inline-flex items-center gap-1">
<span class="material-symbols-outlined text-[15px] text-secondary">lock</span>
          Kerahasiaan data pelapor dilindungi Undang-Undang Keterbukaan Informasi Publik.
        </span>
<a class="text-primary hover:underline font-label-md text-label-md flex items-center gap-1" href="#arsip-publik">
          Lihat Riwayat Laporan Terbuka Terkini <span class="material-symbols-outlined text-[14px]">arrow_forward</span>
</a>
</div>
</div>
</section>
<!-- TWO-COLUMN WORKSPACE: FORM & EMERGENCY SIDEBAR -->
<section class="max-w-[1280px] mx-auto px-6 lg:px-margin w-full mb-space-xl">
<div class="grid grid-cols-1 lg:grid-cols-12 gap-space-lg items-start">
<!-- LEFT COLUMN: FORMULIR BUAT LAPORAN (62% approx -> 7-8 cols on lg) -->
<div class="lg:col-span-8 bg-surface-container-lowest rounded-xl p-space-lg sm:p-8 shadow-sm">
<!-- Header Formulir -->
<div class="flex flex-col sm:flex-row sm:items-center justify-between pb-space-md mb-space-lg gap-space-sm">
<div>
<h2 class="font-headline-md text-headline-md font-bold text-on-surface flex items-center gap-2">
<span class="material-symbols-outlined text-primary text-[28px]">edit_note</span>
              Formulir Pengaduan Aspirasi Baru
            </h2>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-1">Laporan Anda akan otomatis diteruskan kepada OPD / instansi berwenang Kota Padang.</p>
</div>
<span class="font-label-caps text-label-caps uppercase bg-surface-container px-3 py-1.5 rounded text-on-surface-variant tracking-wider">
            Langkah 1 dari 4
          </span>
</div>
<!-- Step Indicator Flow -->
<div class="grid grid-cols-4 gap-2 mb-space-lg">
<div class="flex flex-col gap-1.5">
<div class="h-1.5 w-full bg-primary rounded-full"></div>
<span class="font-label-caps text-label-caps text-primary font-bold">1. Kategori</span>
</div>
<div class="flex flex-col gap-1.5">
<div class="h-1.5 w-full bg-primary rounded-full"></div>
<span class="font-label-caps text-label-caps text-primary font-bold">2. Lokasi Peta</span>
</div>
<div class="flex flex-col gap-1.5">
<div class="h-1.5 w-full bg-primary rounded-full"></div>
<span class="font-label-caps text-label-caps text-primary font-bold">3. Bukti Foto</span>
</div>
<div class="flex flex-col gap-1.5">
<div class="h-1.5 w-full bg-surface-container-high rounded-full"></div>
<span class="font-label-caps text-label-caps text-on-surface-variant">4. Kirim</span>
</div>
</div>
<!-- Form Elements -->
<form class="flex flex-col gap-space-lg" onsubmit="event.preventDefault();">
<!-- 1. Category Selector Grid -->
<div class="flex flex-col gap-space-sm">
<label class="font-label-lg text-label-lg text-on-surface flex items-center justify-between">
<span>Pilih Kategori Permasalahan <span class="text-primary">*</span></span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Pilih yang paling relevan</span>
</label>
<div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-3">
<!-- Category 1 (Selected Active) -->
<div class="relative p-3.5 rounded-lg bg-surface-container-low cursor-pointer transition-all hover:bg-surface-container group">
<div class="flex items-start justify-between mb-2">
<div class="w-9 h-9 rounded-md bg-primary text-on-primary flex items-center justify-center">
<span class="material-symbols-outlined text-[20px]">construction</span>
</div>
<span class="material-symbols-outlined text-primary text-[20px]">check_circle</span>
</div>
<div class="font-title-md text-title-md font-bold text-on-surface group-hover:text-primary transition-colors">Jalan &amp; Trotoar Rusak</div>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-0.5">Dinas PUPR Padang</p>
<div class="absolute inset-0 rounded-lg pointer-events-none bg-primary/5"></div>
</div>
<!-- Category 2 -->
<div class="p-3.5 rounded-lg bg-surface-container-low cursor-pointer transition-all hover:bg-surface-container group">
<div class="flex items-start justify-between mb-2">
<div class="w-9 h-9 rounded-md bg-surface-container-high text-on-surface flex items-center justify-center group-hover:text-primary">
<span class="material-symbols-outlined text-[20px]">lightbulb</span>
</div>
</div>
<div class="font-title-md text-title-md font-bold text-on-surface group-hover:text-primary transition-colors">Lampu PJU Padam</div>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-0.5">Dinas Perhubungan</p>
</div>
<!-- Category 3 -->
<div class="p-3.5 rounded-lg bg-surface-container-low cursor-pointer transition-all hover:bg-surface-container group">
<div class="flex items-start justify-between mb-2">
<div class="w-9 h-9 rounded-md bg-surface-container-high text-on-surface flex items-center justify-center group-hover:text-primary">
<span class="material-symbols-outlined text-[20px]">delete_sweep</span>
</div>
</div>
<div class="font-title-md text-title-md font-bold text-on-surface group-hover:text-primary transition-colors">Sampah &amp; Drainase</div>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-0.5">Dinas Lingkungan Hidup</p>
</div>
<!-- Category 4 -->
<div class="p-3.5 rounded-lg bg-surface-container-low cursor-pointer transition-all hover:bg-surface-container group">
<div class="flex items-start justify-between mb-2">
<div class="w-9 h-9 rounded-md bg-surface-container-high text-on-surface flex items-center justify-center group-hover:text-primary">
<span class="material-symbols-outlined text-[20px]">storefront</span>
</div>
</div>
<div class="font-title-md text-title-md font-bold text-on-surface group-hover:text-primary transition-colors">Ketertiban Fasum &amp; PKL</div>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-0.5">Satpol PP Padang</p>
</div>
<!-- Category 5 -->
<div class="p-3.5 rounded-lg bg-surface-container-low cursor-pointer transition-all hover:bg-surface-container group">
<div class="flex items-start justify-between mb-2">
<div class="w-9 h-9 rounded-md bg-surface-container-high text-on-surface flex items-center justify-center group-hover:text-primary">
<span class="material-symbols-outlined text-[20px]">water_drop</span>
</div>
</div>
<div class="font-title-md text-title-md font-bold text-on-surface group-hover:text-primary transition-colors">Pipa &amp; Air Bersih</div>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-0.5">Perumda Air Minum</p>
</div>
<!-- Category 6 -->
<div class="p-3.5 rounded-lg bg-surface-container-low cursor-pointer transition-all hover:bg-surface-container group">
<div class="flex items-start justify-between mb-2">
<div class="w-9 h-9 rounded-md bg-surface-container-high text-on-surface flex items-center justify-center group-hover:text-primary">
<span class="material-symbols-outlined text-[20px]">attractions</span>
</div>
</div>
<div class="font-title-md text-title-md font-bold text-on-surface group-hover:text-primary transition-colors">Fasilitas Objek Wisata</div>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-0.5">Dinas Pariwisata</p>
</div>
</div>
</div>
<!-- 2. Judul & Deskripsi Laporan -->
<div class="flex flex-col gap-space-md">
<div class="flex flex-col gap-1.5">
<label class="font-label-lg text-label-lg text-on-surface">Judul Laporan Singkat <span class="text-primary">*</span></label>
<input class="h-11 px-3.5 bg-surface-container-low text-on-surface font-body-md text-body-md rounded-lg focus:bg-surface-container-lowest focus:outline-none focus:ring-2 focus:ring-primary/20" type="text" value="Jalan Berlubang Cukup Dalam di Dekat Jembatan Siti Nurbaya, Membahayakan Pengendara Motor"/>
<span class="font-body-sm text-body-sm text-on-surface-variant">Tuliskan ringkasan inti permasalahan dan lokasi agar cepat diidentifikasi tim dinas.</span>
</div>
<div class="flex flex-col gap-1.5">
<div class="flex items-center justify-between">
<label class="font-label-lg text-label-lg text-on-surface">Uraian / Deskripsi Lengkap Masalah <span class="text-primary">*</span></label>
<span class="font-label-caps text-label-caps text-on-surface-variant">215 / 1000 Karakter</span>
</div>
<textarea class="p-3.5 bg-surface-container-low text-on-surface font-body-md text-body-md rounded-lg focus:bg-surface-container-lowest focus:outline-none focus:ring-2 focus:ring-primary/20 resize-none" rows="4">Terdapat 2 lubang aspal dengan diameter sekitar 60-70 cm dan kedalaman ±10 cm tepat 50 meter sebelum tanjakan Jembatan Siti Nurbaya dari arah Batang Arau. Saat hujan tergenang air dan tidak terlihat oleh pengendara sepeda motor, tadi malam sudah ada yang hampir terjatuh. Mohon penanganan penambalan cepat dari dinas terkait.</textarea>
</div>
</div>
<!-- 3. Titik Lokasi & Map Pinning -->
<div class="flex flex-col gap-space-sm">
<label class="font-label-lg text-label-lg text-on-surface flex items-center justify-between">
<span>Lokasi &amp; Koordinat Kejadian <span class="text-primary">*</span></span>
<button class="text-primary hover:text-primary-container font-label-md text-label-md inline-flex items-center gap-1 transition-colors" type="button">
<span class="material-symbols-outlined text-[16px]">my_location</span>
<span>Gunakan Lokasi GPS Saya</span>
</button>
</label>
<div class="grid grid-cols-1 sm:grid-cols-2 gap-space-md">
<div class="flex flex-col gap-1">
<span class="font-body-sm text-body-sm text-on-surface-variant">Kecamatan</span>
<select class="h-11 px-3 bg-surface-container-low text-on-surface font-body-md text-body-md rounded-lg focus:outline-none focus:ring-2 focus:ring-primary/20">
<option selected="">Padang Selatan</option>
<option>Padang Barat</option>
<option>Padang Timur</option>
<option>Padang Utara</option>
<option>Koto Tangah</option>
<option>Kuranji</option>
<option>Lubuk Begalung</option>
<option>Lubuk Kilangan</option>
<option>Nanggalo</option>
<option>Pauh</option>
<option>Bungus Teluk Kabung</option>
</select>
</div>
<div class="flex flex-col gap-1">
<span class="font-body-sm text-body-sm text-on-surface-variant">Kelurahan</span>
<select class="h-11 px-3 bg-surface-container-low text-on-surface font-body-md text-body-md rounded-lg focus:outline-none focus:ring-2 focus:ring-primary/20">
<option selected="">Batang Arau</option>
<option>Belakang Pondok</option>
<option>Ranah Parak Rumbio</option>
<option>Seberang Padang</option>
<option>Mato Aie</option>
</select>
</div>
</div>
<div class="flex flex-col gap-1">
<span class="font-body-sm text-body-sm text-on-surface-variant">Patokan Lokasi / Alamat Rinci</span>
<input class="h-11 px-3.5 bg-surface-container-low text-on-surface font-body-md text-body-md rounded-lg focus:bg-surface-container-lowest focus:outline-none focus:ring-2 focus:ring-primary/20" type="text" value="Jl. Batang Arau, sekitar 50m sebelum tanjakan Jembatan Siti Nurbaya, samping ruko kelontong."/>
</div>
<!-- Visual Map Module -->
<div class="relative w-full h-56 rounded-xl overflow-hidden shadow-inner mt-2">
<div class="w-full h-full bg-cover bg-center" data-location="Jembatan Siti Nurbaya, Padang, West Sumatra" style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuDIvFoYgeoEqAKtrjpR_pUaBQvhFFqR-en6rrGFNXJxVJQTF4pFBVo-fstABmzBEXh4d46lHiXHygtJeJlWCx0teQBL6TmdiKqeToUQvwue1chg3ZojMEcRXFXeY_0w1S2ASk9Z14fJP1IPr2Lc8jdqNdn8hHj4IY6h-hIVLuUMXmMIMu9t0Wm_HBUaL-Vle67vmPwFkER15mSx_S08yJpea0t8ZeDK9ODKzvdpe7yURhfsSrb8besPvA')"></div>
<!-- Floating Coordinates Badge -->
<div class="absolute bottom-3 left-3 bg-inverse-surface/90 text-inverse-on-surface backdrop-blur-md px-3 py-1.5 rounded-md font-label-caps text-label-caps flex items-center gap-2">
<span class="material-symbols-outlined text-[16px] text-secondary-container">pin_drop</span>
<span>Lat: -0.9572° S, Long: 100.3541° E</span>
</div>
<!-- Map Pin Center Overlay Marker -->
<div class="absolute inset-0 flex items-center justify-center pointer-events-none">
<div class="flex flex-col items-center animate-bounce">
<span class="material-symbols-outlined text-primary text-[38px] drop-shadow-md" style="font-variation-settings: 'FILL' 1;">location_on</span>
<div class="w-3 h-1 bg-on-surface/40 rounded-full blur-[1px]"></div>
</div>
</div>
<!-- Helper Map Pill -->
<div class="absolute top-3 right-3 bg-surface-container-lowest/90 backdrop-blur-md px-2.5 py-1 rounded text-on-surface font-body-sm text-body-sm flex items-center gap-1 shadow-sm">
<span class="material-symbols-outlined text-[16px]">touch_app</span>
<span>Geser peta untuk presisi pin</span>
</div>
</div>
</div>
<!-- 4. Area Unggah Bukti Visual -->
<div class="flex flex-col gap-space-sm">
<label class="font-label-lg text-label-lg text-on-surface flex items-center justify-between">
<span>Lampiran Bukti Visual (Foto / Video) <span class="text-primary">*</span></span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Maksimal 5 foto / 10 MB</span>
</label>
<!-- Previews Grid -->
<div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
<!-- Photo 1 Preview -->
<div class="relative rounded-lg overflow-hidden h-32 group shadow-sm">
<img class="w-full h-full object-cover" data-alt="Close up photograph of a deep asphalt road pothole in Padang with visible gravel, cracked edges, and rainwater puddle, taken in natural daylight." src="https://lh3.googleusercontent.com/aida-public/AB6AXuDuZV6srkXhaYTroi-LSutWWWb65B9OKTYiY2KmtquGh7m9pHrQ5SkEXDjpOk5-mvJhqGv5nAbH6sQQqQdQz-CiLhcf61-z2toskZ2NZo_hrYUbvHnZ160gU54ck8wJUDGiIxV23MSCI4Ty48A75an3iEWbNh5Y_ybL2LtFWqgRyEYgKH5a2wfBiKgLCQiSbQ6er3YV6-0mEGOFTowjdaQxuo1X-mm9lxWF4yHtcqXY9UmMmqjH-m79aQ"/>
<div class="absolute bottom-1 left-1 bg-inverse-surface/80 text-inverse-on-surface font-label-caps text-label-caps px-1.5 py-0.5 rounded backdrop-blur-sm">
                  14 Feb • 08:34 WIB
                </div>
<button class="absolute top-1.5 right-1.5 w-6 h-6 rounded-full bg-error text-on-error flex items-center justify-center opacity-90 hover:opacity-100 transition-opacity" type="button">
<span class="material-symbols-outlined text-[14px]">close</span>
</button>
</div>
<!-- Photo 2 Preview -->
<div class="relative rounded-lg overflow-hidden h-32 group shadow-sm">
<img class="w-full h-full object-cover" data-alt="Wide perspective shot of a street near Siti Nurbaya Bridge in Padang showing passing motorbikes and the hazardous roadway with street curb and surrounding buildings." src="https://lh3.googleusercontent.com/aida-public/AB6AXuB8GylfMaaZ-1kHVxuI_CQheLjYjD9nbssCKSgXel6ahGA5HjR1UJmkJCgjuq0EovBL6WsLcLWDzEoGO8TDJ6s56sZ_1KxQy3OQCf6pGZgXjLo8JGQSJ_uxKTnrOwFSuSEqbr3c1piKbQU6TYryt4SJ5KfQSLJgad2iXM_JKLmDpas853i5_nUY2QsL7tvdQCr6TW9Jh0L_yiPrh9rzjAUnFV6Z4qHKhPGCLdtWg9DxghWAh8lhJnxUXQ"/>
<div class="absolute bottom-1 left-1 bg-inverse-surface/80 text-inverse-on-surface font-label-caps text-label-caps px-1.5 py-0.5 rounded backdrop-blur-sm">
                  14 Feb • 08:35 WIB
                </div>
<button class="absolute top-1.5 right-1.5 w-6 h-6 rounded-full bg-error text-on-error flex items-center justify-center opacity-90 hover:opacity-100 transition-opacity" type="button">
<span class="material-symbols-outlined text-[14px]">close</span>
</button>
</div>
<!-- Upload Button Box -->
<div class="h-32 rounded-lg bg-surface-container-low hover:bg-surface-container cursor-pointer transition-colors flex flex-col items-center justify-center p-3 text-center group">
<span class="material-symbols-outlined text-outline group-hover:text-primary text-[28px] mb-1">add_photo_alternate</span>
<span class="font-label-md text-label-md text-on-surface font-semibold">Tambah Foto</span>
<span class="font-body-sm text-body-sm text-on-surface-variant text-[11px] leading-tight mt-0.5">JPG, PNG hingga 10MB</span>
</div>
</div>
</div>
<!-- 5. Opsi Privasi & Anonimitas -->
<div class="bg-surface-container-low rounded-xl p-4 flex flex-col gap-4">
<div class="flex items-center justify-between">
<div class="flex items-center gap-3">
<div class="w-9 h-9 rounded-lg bg-surface-container-highest flex items-center justify-center text-on-surface">
<span class="material-symbols-outlined text-[20px]">visibility_off</span>
</div>
<div>
<div class="font-label-lg text-label-lg font-bold text-on-surface">Lapor Secara Anonim</div>
<p class="font-body-sm text-body-sm text-on-surface-variant">Nama dan identitas disembunyikan dari papan publik, hanya diketahui tim verifikator dinas.</p>
</div>
</div>
<label class="relative inline-flex items-center cursor-pointer">
<input checked="" class="sr-only peer" type="checkbox" value=""/>
<div class="w-11 h-6 bg-surface-container-highest peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-surface-container-lowest after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-surface-container-lowest after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-primary"></div>
</label>
</div>
<!-- Kontak Pelapor untuk WhatsApp Notif -->
<div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-2">
<div class="flex flex-col gap-1">
<label class="font-label-md text-label-md text-on-surface">Nama Lengkap Pelapor</label>
<input class="h-10 px-3 bg-surface-container-lowest text-on-surface font-body-md text-body-md rounded-lg focus:outline-none focus:ring-1 focus:ring-primary" type="text" value="Rahmat Hidayat Lubis"/>
</div>
<div class="flex flex-col gap-1">
<label class="font-label-md text-label-md text-on-surface">Nomor WhatsApp Aktif (Notif Progres)</label>
<div class="relative">
<span class="absolute left-3 top-1/2 -translate-y-1/2 font-label-md text-label-md text-on-surface-variant">+62</span>
<input class="h-10 pl-11 pr-3 w-full bg-surface-container-lowest text-on-surface font-body-md text-body-md rounded-lg focus:outline-none focus:ring-1 focus:ring-primary" type="tel" value="812-3456-7890"/>
</div>
</div>
</div>
</div>
<!-- Submit Button & Disclaimer -->
<div class="flex flex-col sm:flex-row items-center justify-between gap-4 pt-space-sm">
<div class="flex items-center gap-2 text-on-surface-variant font-body-sm text-body-sm">
<span class="material-symbols-outlined text-secondary text-[18px]">verified_user</span>
<span>Enkripsi SSL 256-Bit • Dilindungi Hak Sipil</span>
</div>
<button class="w-full sm:w-auto px-8 h-12 bg-primary hover:bg-primary-container text-on-primary font-label-lg text-label-lg rounded-lg shadow-md transition-all flex items-center justify-center gap-2" type="submit">
<span class="material-symbols-outlined text-[20px]">send</span>
<span>Kirimkan Laporan Aspirasi Sekarang</span>
</button>
</div>
</form>
</div>
<!-- RIGHT COLUMN: SIDEBAR DARURAT & SLA TIMELINE (~38% -> 4-5 cols on lg) -->
<div class="lg:col-span-4 flex flex-col gap-space-lg">
<!-- 1. FAST EMERGENCY CARD: PADANG SIAGA 112 -->
<div class="bg-primary text-on-primary rounded-xl p-space-lg shadow-lg relative overflow-hidden">
<div class="absolute -right-8 -bottom-8 w-36 h-36 bg-white/10 rounded-full pointer-events-none"></div>
<div class="flex items-center justify-between mb-3">
<div class="inline-flex items-center gap-1.5 bg-white/15 px-2.5 py-1 rounded-full font-label-caps text-label-caps uppercase tracking-wider">
<span class="material-symbols-outlined text-[14px] text-secondary-fixed">emergency</span>
<span>Layanan Bebas Pulsa 24/7</span>
</div>
<span class="material-symbols-outlined text-secondary-fixed text-[24px]">call</span>
</div>
<h2 class="font-headline-md text-headline-md font-extrabold tracking-tight mb-1">Padang Siaga 112</h2>
<p class="font-body-sm text-body-sm text-primary-fixed mb-space-md">
            Untuk situasi darurat keselamatan jiwa, bencana alam, kebakaran, atau kecelakaan segera hubungi call center terpusat.
          </p>
<!-- Fast Action Buttons -->
<div class="flex flex-col gap-2">
<a class="w-full py-2.5 px-4 bg-secondary text-on-secondary rounded-lg font-label-lg text-label-lg font-bold flex items-center justify-center gap-2 hover:bg-secondary-container transition-colors shadow-sm" href="tel:112">
<span class="material-symbols-outlined text-[18px]">phone_in_talk</span>
<span>Panggil Hotline 112 Sekarang</span>
</a>
<div class="grid grid-cols-2 gap-2 mt-1">
<button class="py-2 px-3 bg-white/10 hover:bg-white/20 text-on-primary rounded-lg font-label-md text-label-md flex items-center justify-center gap-1.5 transition-colors" type="button">
<span class="material-symbols-outlined text-[16px] text-error-container">local_fire_department</span>
<span>Damkar</span>
</button>
<button class="py-2 px-3 bg-white/10 hover:bg-white/20 text-on-primary rounded-lg font-label-md text-label-md flex items-center justify-center gap-1.5 transition-colors" type="button">
<span class="material-symbols-outlined text-[16px] text-primary-fixed">ambulance</span>
<span>Ambulans</span>
</button>
</div>
</div>
</div>
<!-- 2. ALUR PENANGANAN & SLA STANDAR PELAYANAN -->
<div class="bg-surface-container-lowest rounded-xl p-space-md shadow-sm">
<div class="flex items-center gap-2 mb-space-md pb-2">
<span class="material-symbols-outlined text-primary text-[22px]">flowsheet</span>
<h2 class="font-title-md text-title-md font-bold text-on-surface">Standar Waktu Penyelesaian (SLA)</h2>
</div>
<div class="flex flex-col gap-4 relative">
<!-- Connecting Line Background -->
<div class="absolute left-4 top-2 bottom-6 w-0.5 bg-surface-container-highest"></div>
<!-- Step 1 -->
<div class="flex items-start gap-3 relative">
<div class="w-8 h-8 rounded-full bg-primary text-on-primary flex items-center justify-center font-label-caps text-label-caps font-bold z-10 flex-shrink-0">
                1
              </div>
<div class="flex flex-col">
<div class="flex items-center gap-2">
<span class="font-label-md text-label-md font-bold text-on-surface">Verifikasi &amp; Disposisi</span>
<span class="font-label-caps text-label-caps bg-secondary/15 text-secondary px-2 py-0.5 rounded">&lt; 2 Jam</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-0.5">Admin Diskominfo memeriksa kelengkapan data &amp; merutekan ke dinas teknis terkait.</p>
</div>
</div>
<!-- Step 2 -->
<div class="flex items-start gap-3 relative">
<div class="w-8 h-8 rounded-full bg-surface-container-highest text-on-surface flex items-center justify-center font-label-caps text-label-caps font-bold z-10 flex-shrink-0">
                2
              </div>
<div class="flex flex-col">
<div class="flex items-center gap-2">
<span class="font-label-md text-label-md font-bold text-on-surface">Tinjauan Lapangan</span>
<span class="font-label-caps text-label-caps bg-surface-container text-on-surface-variant px-2 py-0.5 rounded">Maks 24 Jam</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-0.5">Regu teknis kecamatan/dinas meluncur ke lokasi untuk validasi tingkat urgensi.</p>
</div>
</div>
<!-- Step 3 -->
<div class="flex items-start gap-3 relative">
<div class="w-8 h-8 rounded-full bg-surface-container-highest text-on-surface flex items-center justify-center font-label-caps text-label-caps font-bold z-10 flex-shrink-0">
                3
              </div>
<div class="flex flex-col">
<div class="flex items-center gap-2">
<span class="font-label-md text-label-md font-bold text-on-surface">Tindakan Eksekusi</span>
<span class="font-label-caps text-label-caps bg-surface-container text-on-surface-variant px-2 py-0.5 rounded">1 - 3 Hari Kerja</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-0.5">Pengerjaan fisik (pengaspalan, perbaikan PJU, pengangkutan sampah) berjalan.</p>
</div>
</div>
<!-- Step 4 -->
<div class="flex items-start gap-3 relative">
<div class="w-8 h-8 rounded-full bg-surface-container-highest text-on-surface flex items-center justify-center font-label-caps text-label-caps font-bold z-10 flex-shrink-0">
                4
              </div>
<div class="flex flex-col">
<div class="flex items-center gap-2">
<span class="font-label-md text-label-md font-bold text-on-surface">Penutupan &amp; Umpan Balik</span>
<span class="font-label-caps text-label-caps bg-surface-container text-on-surface-variant px-2 py-0.5 rounded">Selesai</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-0.5">Unggah foto hasil pengerjaan dinas &amp; pelapor memberikan nilai kepuasan bintang 1-5.</p>
</div>
</div>
</div>
</div>
<!-- 3. TOP KECAMATAN TERCEPAT BULAN INI (LEADERBOARD) -->
<div class="bg-surface-container-lowest rounded-xl p-space-md shadow-sm">
<div class="flex items-center justify-between mb-3 pb-2">
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-secondary text-[22px]">military_tech</span>
<h2 class="font-title-md text-title-md font-bold text-on-surface">Kecamatan Terresponsif</h2>
</div>
<span class="font-label-caps text-label-caps text-on-surface-variant">Bulan Ini</span>
</div>
<div class="flex flex-col gap-2.5">
<!-- Item 1 -->
<div class="flex items-center justify-between p-2 rounded-lg bg-surface-container-low">
<div class="flex items-center gap-2.5">
<span class="w-6 h-6 rounded-full bg-secondary text-on-secondary font-label-caps text-label-caps flex items-center justify-center font-bold">1</span>
<span class="font-label-md text-label-md font-semibold text-on-surface">Padang Barat</span>
</div>
<div class="flex items-center gap-2">
<span class="font-body-sm text-body-sm text-on-surface-variant">98.4% Tuntas</span>
<span class="font-label-caps text-label-caps text-primary font-bold">14 Jam</span>
</div>
</div>
<!-- Item 2 -->
<div class="flex items-center justify-between p-2 rounded-lg bg-surface-container-low">
<div class="flex items-center gap-2.5">
<span class="w-6 h-6 rounded-full bg-surface-container-high text-on-surface font-label-caps text-label-caps flex items-center justify-center font-bold">2</span>
<span class="font-label-md text-label-md font-semibold text-on-surface">Padang Selatan</span>
</div>
<div class="flex items-center gap-2">
<span class="font-body-sm text-body-sm text-on-surface-variant">96.1% Tuntas</span>
<span class="font-label-caps text-label-caps text-primary font-bold">16 Jam</span>
</div>
</div>
<!-- Item 3 -->
<div class="flex items-center justify-between p-2 rounded-lg bg-surface-container-low">
<div class="flex items-center gap-2.5">
<span class="w-6 h-6 rounded-full bg-surface-container-high text-on-surface font-label-caps text-label-caps flex items-center justify-center font-bold">3</span>
<span class="font-label-md text-label-md font-semibold text-on-surface">Koto Tangah</span>
</div>
<div class="flex items-center gap-2">
<span class="font-body-sm text-body-sm text-on-surface-variant">93.8% Tuntas</span>
<span class="font-label-caps text-label-caps text-primary font-bold">19 Jam</span>
</div>
</div>
<!-- Item 4 -->
<div class="flex items-center justify-between p-2 rounded-lg bg-surface-container-low">
<div class="flex items-center gap-2.5">
<span class="w-6 h-6 rounded-full bg-surface-container-high text-on-surface font-label-caps text-label-caps flex items-center justify-center font-bold">4</span>
<span class="font-label-md text-label-md font-semibold text-on-surface">Nanggalo</span>
</div>
<div class="flex items-center gap-2">
<span class="font-body-sm text-body-sm text-on-surface-variant">91.5% Tuntas</span>
<span class="font-label-caps text-label-caps text-primary font-bold">22 Jam</span>
</div>
</div>
</div>
<div class="mt-4 pt-3 flex items-center justify-between">
<a class="font-label-md text-label-md text-primary hover:underline flex items-center gap-1" href="#">
<span>Unduh Regulasi Perda Pelayanan Publik</span>
<span class="material-symbols-outlined text-[15px]">download</span>
</a>
</div>
</div>
</div>
</div>
</section>
<!-- LIVE STATUS BOARD / FEED TRANSPARANSI LAPORAN PUBLIK -->
<section class="w-full bg-surface-container-low py-space-xl" id="arsip-publik">
<div class="max-w-[1280px] mx-auto px-6 lg:px-margin">
<!-- Title & Live Tabs -->
<div class="flex flex-col md:flex-row md:items-end justify-between mb-space-lg gap-space-md">
<div>
<div class="inline-flex items-center gap-1.5 text-secondary font-label-caps text-label-caps uppercase tracking-wider mb-1">
<span class="material-symbols-outlined text-[16px]">public</span>
<span>Keterbukaan Informasi Publik Kota Padang</span>
</div>
<h2 class="font-headline-lg text-headline-lg font-bold text-on-surface">
            Pantauan Laporan Terkini Warga
          </h2>
<p class="font-body-md text-body-md text-on-surface-variant mt-1">
            Setiap laporan masyarakat diverifikasi, diproses, dan dipertanggungjawabkan secara terbuka kepada publik.
          </p>
</div>
<!-- Filter Tabs -->
<div class="flex flex-wrap items-center gap-1.5 p-1 bg-surface-container-highest rounded-lg">
<button class="px-3.5 py-1.5 rounded-md bg-surface-container-lowest text-primary font-label-md text-label-md font-bold shadow-sm" type="button">
            Semua (1.428)
          </button>
<button class="px-3 py-1.5 rounded-md text-on-surface-variant hover:text-on-surface font-label-md text-label-md transition-colors" type="button">
            Diproses (42)
          </button>
<button class="px-3 py-1.5 rounded-md text-on-surface-variant hover:text-on-surface font-label-md text-label-md transition-colors" type="button">
            Selesai Ditindak (1.345)
          </button>
<button class="px-3 py-1.5 rounded-md text-on-surface-variant hover:text-on-surface font-label-md text-label-md transition-colors" type="button">
            Verifikasi Awal (41)
          </button>
</div>
</div>
<!-- Feed Grid Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-space-md">
<!-- Feed Card 1: Selesai dengan Before-After -->
<div class="bg-surface-container-lowest rounded-xl p-space-md shadow-sm flex flex-col justify-between">
<div>
<div class="flex items-center justify-between gap-2 mb-3">
<div class="flex items-center gap-2">
<span class="font-label-caps text-label-caps px-2.5 py-1 rounded-full bg-surface-container-high text-on-surface font-semibold">RP-ADU-2025-0831</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">• 2 jam lalu</span>
</div>
<span class="font-label-caps text-label-caps px-2.5 py-1 rounded-full bg-secondary/15 text-secondary font-bold inline-flex items-center gap-1">
<span class="material-symbols-outlined text-[13px]">check_circle</span> Selesai Ditindak
              </span>
</div>
<h3 class="font-title-md text-title-md font-bold text-on-surface mb-2">
              Penanganan Tumpukan Sampah Liar di Kawasan Pantai Muaro Lasak
            </h3>
<p class="font-body-sm text-body-sm text-on-surface-variant mb-4">
              Laporan warga mengenai penumpukan sisa batok kelapa dan plastik di tepi pedestrian pantai ditindaklanjuti oleh regu kuning DLH Padang Barat.
            </p>
<!-- Before/After Thumbnail Dual Box -->
<div class="grid grid-cols-2 gap-2 mb-4">
<div class="relative h-28 rounded-lg overflow-hidden">
<img class="w-full h-full object-cover" data-alt="Before cleanup photo: piles of discarded coconut shells and plastic litter on the coastal walkway of Muaro Lasak beach Padang." src="https://lh3.googleusercontent.com/aida-public/AB6AXuB7Q-R5X8yc7QLFozsicU-pxVXq34BXNf1V9OmQ8RV8keuEa5cu5ZUibzMZW9ddzpg2zJ4fYoW9S6ZGbKwLSuGaM-t460LTcDBB8tY9Rz0cTzIoVPGXkp-RUy7XKtZSJ5NECOClORTK0y94KS8tbVK4kCOSbQPYSCRZySC-DPvY7MrWIouabioS3A7SLUjY72B1Bcu3CH_Hu7DTSmoR42jdPmehHyp2cdCJHEnvOdxA4uXdYG2aXuFLNw"/>
<span class="absolute bottom-1.5 left-1.5 bg-inverse-surface/80 text-inverse-on-surface font-label-caps text-label-caps px-1.5 py-0.5 rounded">Sebelum (Warga)</span>
</div>
<div class="relative h-28 rounded-lg overflow-hidden">
<img class="w-full h-full object-cover" data-alt="After cleanup photo: pristine clean coastal pedestrian walkway at Muaro Lasak beach with clear blue sky and ocean view after municipal cleaning team finished." src="https://lh3.googleusercontent.com/aida-public/AB6AXuDhnMvve7yumaN51tp_RfIIupGILrWLK4Zbkz5u3cag1xJKx1RJVVIuP29m5s2GCtPRlx-AuUGLSRhzmpk3rEkIo-8T8Zp-aSXSrT6fK3w9PJXLt-Lf2uv-rLFvErjBCzfyWP_BrrbMm0hnHXzLPd3bzhDCdmk0bubhXQ9bIWD2flY5R0UYyS6qFc9BWUFFEB5FMNaEch028ZKYdVReNRGL-NG3ZlYo3oX0kD5LnMaeXOXR2Eh4m2nAIQ"/>
<span class="absolute bottom-1.5 left-1.5 bg-primary text-on-primary font-label-caps text-label-caps px-1.5 py-0.5 rounded">Sesudah (DLH Kota Padang)</span>
</div>
</div>
<!-- Official OPD Response Box -->
<div class="bg-surface-container-low rounded-lg p-3 text-body-sm font-body-sm mb-3">
<div class="flex items-center gap-1.5 font-label-md text-label-md text-primary font-bold mb-1">
<span class="material-symbols-outlined text-[16px]">verified</span>
<span>Tanggapan Resmi Dinas Lingkungan Hidup (DLH):</span>
</div>
<p class="text-on-surface-variant">
                "Tim kebersihan Regu 3 Padang Barat telah membersihkan total 2 unit gerobak sampah liar pada pukul 10.30 WIB dan memasang plang larangan buang sampah baru."
              </p>
</div>
</div>
<!-- Footer Card -->
<div class="flex items-center justify-between pt-2 text-on-surface-variant font-body-sm text-body-sm">
<span class="flex items-center gap-1">
<span class="material-symbols-outlined text-[16px] text-primary">location_on</span>
              Padang Barat
            </span>
<div class="flex items-center gap-1 text-secondary">
<span class="material-symbols-outlined text-[16px]" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="material-symbols-outlined text-[16px]" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="material-symbols-outlined text-[16px]" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="material-symbols-outlined text-[16px]" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="material-symbols-outlined text-[16px]" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="font-label-caps text-label-caps text-on-surface font-bold ml-1">5.0 (Puas)</span>
</div>
</div>
</div>
<!-- Feed Card 2: Sedang Dikerjakan -->
<div class="bg-surface-container-lowest rounded-xl p-space-md shadow-sm flex flex-col justify-between">
<div>
<div class="flex items-center justify-between gap-2 mb-3">
<div class="flex items-center gap-2">
<span class="font-label-caps text-label-caps px-2.5 py-1 rounded-full bg-surface-container-high text-on-surface font-semibold">RP-ADU-2025-0842</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">• 45 menit lalu</span>
</div>
<span class="font-label-caps text-label-caps px-2.5 py-1 rounded-full bg-secondary-container/30 text-on-secondary-container font-bold inline-flex items-center gap-1">
<span class="material-symbols-outlined text-[13px] animate-spin">sync</span> Sedang Dikerjakan
              </span>
</div>
<h3 class="font-title-md text-title-md font-bold text-on-surface mb-2">
              Perbaikan Lampu PJU Padam di Sepanjang Jalur Utama Jl. Khatib Sulaiman
            </h3>
<p class="font-body-sm text-body-sm text-on-surface-variant mb-4">
              Ada 4 titik lampu penerangan jalan umum mati berurutan yang membuat area gelap pada malam hari dan memicu kerawanan lalu lintas.
            </p>
<div class="relative h-44 rounded-lg overflow-hidden mb-4">
<img class="w-full h-full object-cover" data-alt="Padang city street at night showing modern streetlights and traffic along Khatib Sulaiman boulevard with commercial storefronts in background." src="https://lh3.googleusercontent.com/aida-public/AB6AXuDLhS2b7xnJM2iwHdO9AM4VdzTXuOAPgwa78zcDx4KYu9_WThqwmY4grz-171q9u_ek6SJmp-KxhK_96qAC_d3nGDMthjarlzmoxWkkU58r7DLKIrmlGesAHrETwMjW55xuqGnktE7FvS0dtrSaHxhc5qbPJ0sfXOLM0Zt5S8tZTn_A4bd1xbgCXexpMkhNT1Sx5Y84VzxnwhcDAxck6SelkSz5MMgTEtDapF9nj8U7EbGkrCIEu9qsvw"/>
<div class="absolute top-2 left-2 bg-inverse-surface/85 text-inverse-on-surface font-label-caps text-label-caps px-2 py-1 rounded backdrop-blur-sm flex items-center gap-1">
<span class="material-symbols-outlined text-[14px] text-secondary">engineering</span>
<span>Regu Teknisi Dishub Lapangan Aktif</span>
</div>
</div>
<div class="bg-surface-container-low rounded-lg p-3 text-body-sm font-body-sm mb-3">
<div class="flex items-center gap-1.5 font-label-md text-label-md text-primary font-bold mb-1">
<span class="material-symbols-outlined text-[16px]">info</span>
<span>Progres Penanganan Dishub:</span>
</div>
<p class="text-on-surface-variant">
                "Kendaraan tangga skylift Dishub Regu B telah tiba di lokasi. Sedang dilakukan penggantian ballast dan modul sensor optik. Estimasi rampung pukul 17.00 WIB."
              </p>
</div>
</div>
<div class="flex items-center justify-between pt-2 text-on-surface-variant font-body-sm text-body-sm">
<span class="flex items-center gap-1">
<span class="material-symbols-outlined text-[16px] text-primary">location_on</span>
              Padang Utara
            </span>
<span class="font-label-caps text-label-caps text-on-surface font-semibold">Estimasi: 4 Jam</span>
</div>
</div>
<!-- Feed Card 3: Selesai Pengaspalan PUPR -->
<div class="bg-surface-container-lowest rounded-xl p-space-md shadow-sm flex flex-col justify-between">
<div>
<div class="flex items-center justify-between gap-2 mb-3">
<div class="flex items-center gap-2">
<span class="font-label-caps text-label-caps px-2.5 py-1 rounded-full bg-surface-container-high text-on-surface font-semibold">RP-ADU-2025-0819</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">• 1 hari lalu</span>
</div>
<span class="font-label-caps text-label-caps px-2.5 py-1 rounded-full bg-secondary/15 text-secondary font-bold inline-flex items-center gap-1">
<span class="material-symbols-outlined text-[13px]">check_circle</span> Selesai Ditindak
              </span>
</div>
<h3 class="font-title-md text-title-md font-bold text-on-surface mb-2">
              Penambalan Aspal Lubang di Jalur Bypass KM 11 Dekat SPBU
            </h3>
<p class="font-body-sm text-body-sm text-on-surface-variant mb-4">
              Laporan keretakan aspal dan lubang bekas galian pipa telah diratakan kembali menggunakan aspal hotmix oleh unit reaksi cepat Dinas PUPR.
            </p>
<div class="relative h-44 rounded-lg overflow-hidden mb-4">
<img class="w-full h-full object-cover" data-alt="Freshly paved smooth black asphalt road patch on a multi-lane highway in Padang with yellow road striping visible in sunny weather." src="https://lh3.googleusercontent.com/aida-public/AB6AXuA0mkUj6FUyo7DtZQ8FQi58aNU1VdYqyUmFnbi2GkxqhC7SnNaL9akeWM_LUs41w1iZnIP83DWBEFmv7Z5F2Nnk6U4dgHWEwx_CiJWAIIX4xcErsVIT6rpL5aQy6utxcmU3ghnvIAhcYeNSQOC8iEV9nhKbJH4e0xZDrQc-JsRbVZsuxzam27cj8IGKS4TkzlC5hgYkl68En03qihUNy7-gSMTeLI798j9bWgG9nheEvTPqCMEVGZeMdA"/>
<div class="absolute bottom-2 left-2 bg-inverse-surface/85 text-inverse-on-surface font-label-caps text-label-caps px-2 py-1 rounded backdrop-blur-sm">
                Selesai dalam 18 Jam Kerja
              </div>
</div>
<div class="bg-surface-container-low rounded-lg p-3 text-body-sm font-body-sm mb-3">
<div class="flex items-center gap-1.5 font-label-md text-label-md text-primary font-bold mb-1">
<span class="material-symbols-outlined text-[16px]">verified</span>
<span>Tanggapan Dinas PUPR:</span>
</div>
<p class="text-on-surface-variant">
                "Pengerjaan patching hotmix seluas 12 meter persegi selesai dilaksanakan. Arus lalu lintas Bypass KM 11 kembali lancar normal."
              </p>
</div>
</div>
<div class="flex items-center justify-between pt-2 text-on-surface-variant font-body-sm text-body-sm">
<span class="flex items-center gap-1">
<span class="material-symbols-outlined text-[16px] text-primary">location_on</span>
              Kuranji
            </span>
<span class="font-label-caps text-label-caps text-secondary font-bold">Waktu Respons: 18 Jam</span>
</div>
</div>
<!-- Feed Card 4: Verifikasi Awal -->
<div class="bg-surface-container-lowest rounded-xl p-space-md shadow-sm flex flex-col justify-between">
<div>
<div class="flex items-center justify-between gap-2 mb-3">
<div class="flex items-center gap-2">
<span class="font-label-caps text-label-caps px-2.5 py-1 rounded-full bg-surface-container-high text-on-surface font-semibold">RP-ADU-2025-0849</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">• 15 menit lalu</span>
</div>
<span class="font-label-caps text-label-caps px-2.5 py-1 rounded-full bg-surface-container-highest text-on-surface font-bold inline-flex items-center gap-1">
<span class="material-symbols-outlined text-[13px]">pending</span> Verifikasi Awal
              </span>
</div>
<h3 class="font-title-md text-title-md font-bold text-on-surface mb-2">
              Permintaan Normalisasi Drainase Tersumbat Simpang Haru
            </h3>
<p class="font-body-sm text-body-sm text-on-surface-variant mb-4">
              Endapan sedimentasi lumpur tebal di parit depan pasar tradisional Simpang Haru sering mengakibatkan luapan air ke bahu jalan saat hujan lebat sore hari.
            </p>
<div class="relative h-44 rounded-lg overflow-hidden mb-4">
<img class="w-full h-full object-cover" data-alt="Urban concrete drainage canal along a bustling street in Padang showing muddy sediment and stormwater flow next to commercial shophouses." src="https://lh3.googleusercontent.com/aida-public/AB6AXuBgvXusvucyHC8u1CryMgRSPKg4rf1Lg-Paaffvsw8oEvKx8nZnHY6NuD6-4f3EGdWYV7Yt3NdRbS68yp0W3PJTbyphx2wLbKYNlsdlg3ndAXthQgYtkuTtSaLn8dWbmMGwArCf8Y_bAcqlVOQDL5i44G463wD5UgaxHNZtt-w6T2DJzYHSTPWfLwAQyHwi23nsEfnTte40GxYl9wRNak9TkvvdH2lqcOjlxeavn5x4_w6Wr5iONeotIA"/>
<div class="absolute top-2 left-2 bg-primary text-on-primary font-label-caps text-label-caps px-2 py-1 rounded">
                Menunggu Penugasan Dinas Terkait
              </div>
</div>
<div class="bg-surface-container-low rounded-lg p-3 text-body-sm font-body-sm mb-3">
<div class="flex items-center gap-1.5 font-label-md text-label-md text-on-surface font-bold mb-1">
<span class="material-symbols-outlined text-[16px]">hourglass_top</span>
<span>Status Tim Verifikasi:</span>
</div>
<p class="text-on-surface-variant">
                "Tiket telah diverifikasi Diskominfo dan diteruskan ke Seksi Drainase Dinas PUPR serta pihak Kecamatan Padang Timur untuk jadwal pengerukan."
              </p>
</div>
</div>
<div class="flex items-center justify-between pt-2 text-on-surface-variant font-body-sm text-body-sm">
<span class="flex items-center gap-1">
<span class="material-symbols-outlined text-[16px] text-primary">location_on</span>
              Padang Timur
            </span>
<span class="font-label-caps text-label-caps text-on-surface-variant">Prioritas: Sedang</span>
</div>
</div>
</div>
<!-- Action Footer for Live Board -->
<div class="mt-space-lg flex justify-center">
<a class="px-6 py-3 rounded-lg bg-surface-container-lowest hover:bg-surface text-primary font-label-lg text-label-lg font-bold shadow-sm inline-flex items-center gap-2 transition-all" href="#">
<span>Lihat Seluruh Arsip Laporan Terbuka (Open Data Padang)</span>
<span class="material-symbols-outlined text-[18px]">open_in_new</span>
</a>
</div>
</div>
</section>
<!-- FAQ & PANDUAN PENGADUAN WARGA -->
<section class="max-w-[1280px] mx-auto px-6 lg:px-margin py-space-xl w-full">
<div class="text-center max-w-2xl mx-auto mb-space-lg">
<span class="font-label-caps text-label-caps uppercase text-secondary font-bold tracking-wider">Bantuan &amp; Panduan</span>
<h2 class="font-headline-lg text-headline-lg font-bold text-on-surface mt-1">Pertanyaan yang Sering Diajukan</h2>
<p class="font-body-md text-body-md text-on-surface-variant mt-2">
        Ketahui hak Anda sebagai warga, jaminan perlindungan data pelapor, dan alur penanganan aduan di Kota Padang.
      </p>
</div>
<div class="grid grid-cols-1 md:grid-cols-3 gap-space-md">
<!-- FAQ 1 -->
<div class="bg-surface-container-lowest rounded-xl p-space-md shadow-sm">
<div class="w-10 h-10 rounded-lg bg-primary/10 text-primary flex items-center justify-center mb-3">
<span class="material-symbols-outlined text-[22px]">lock_clock</span>
</div>
<h3 class="font-title-md text-title-md font-bold text-on-surface mb-2">
          Apakah data pribadi saya aman saat melapor?
        </h3>
<p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed">
          Ya. Dengan mengaktifkan fitur <strong>Lapor Anonim</strong>, nama dan nomor telepon Anda sepenuhnya disembunyikan dari pantauan umum dan hanya digunakan petugas dinas untuk mengirimkan notifikasi update tindak lanjut عبر WhatsApp.
        </p>
</div>
<!-- FAQ 2 -->
<div class="bg-surface-container-lowest rounded-xl p-space-md shadow-sm">
<div class="w-10 h-10 rounded-lg bg-secondary/15 text-secondary flex items-center justify-center mb-3">
<span class="material-symbols-outlined text-[22px]">timer</span>
</div>
<h3 class="font-title-md text-title-md font-bold text-on-surface mb-2">
          Berapa lama laporan saya akan ditindaklanjuti?
        </h3>
<p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed">
          Sesuai SOP Smart City Padang, verifikasi awal dilakukan dalam waktu kurang dari 2 jam. Peninjauan lokasi oleh OPD teknis maksimal 1x24 jam, dan tindakan fisik perbaikan diselesaikan antara 1 hingga 3 hari kerja tergantung tingkat kesulitan.
        </p>
</div>
<!-- FAQ 3 -->
<div class="bg-surface-container-lowest rounded-xl p-space-md shadow-sm">
<div class="w-10 h-10 rounded-lg bg-surface-container-highest text-on-surface flex items-center justify-center mb-3">
<span class="material-symbols-outlined text-[22px]">contact_support</span>
</div>
<h3 class="font-title-md text-title-md font-bold text-on-surface mb-2">
          Bagaimana jika laporan tidak direspons tepat waktu?
        </h3>
<p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed">
          Tiket yang melampaui SLA otomatis berstatus <em>Eskalasi Merah</em> dan diteruskan langsung ke meja Sekretariat Daerah (Sekda) &amp; Inspektorat Kota Padang untuk evaluasi kinerja kepala dinas bersangkutan.
        </p>
</div>
</div>
</section>
</div>
@endsection
