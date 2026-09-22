@extends('layouts.app')

@section('title', 'Detail Restoran')

@section('content')

{{-- PASTE ISI UTAMA DARI code.html DI SINI --}}
<body class="bg-surface font-body-md text-body-md text-on-surface antialiased"><header class="fixed top-0 left-0 right-0 w-full z-50 bg-surface-container-lowest/90 backdrop-blur-md shadow-[0_1px_8px_rgba(0,0,0,0.04)]"><div class="h-20 max-w-[1280px] mx-auto px-6 lg:px-margin flex items-center justify-between gap-space-md"><div class="flex items-center gap-space-lg"><a class="flex items-center gap-space-sm focus:outline-none" data-path="beranda" href="#"><img alt="Logo RuangPadang" class="h-8 w-auto object-contain" src="https://lh3.googleusercontent.com/aida/AEtjO1UalgpmU81USAAlE-HwkGjhdmBKkHxKkeIYJ6TzYcQVCvcmRFloUteRddHR0jwowUfuaOiP0LMdlFhgGnT87SAswzDF6RFS5SVrCkj7od3LGDAnu0etusGMzwvoLrHa-UWBpJcnC0xvEHDMWhAHoV_xtq5pJ684aA0cIQ1spacZ06WeIRtE_FZ5SP1bcarK84mP9jD6F3Y2UUXLTpSVZMMugsSvvgTK0bQVpXBPX7N--XkorlmzB-ItT1Kk"/><div class="flex flex-col"><span class="font-headline-sm text-headline-sm text-primary tracking-tight font-bold leading-tight">RuangPadang</span><span class="font-label-caps text-label-caps text-on-surface-variant tracking-wider uppercase">Kota Padang</span></div></a><nav class="hidden xl:flex items-center gap-space-lg" data-active-classes="text-primary font-bold border-b-2 border-primary"><a class="font-label-lg text-label-lg text-on-surface-variant hover:text-on-surface py-2 transition-colors" data-path="beranda" href="#">Beranda</a><a class="font-label-lg text-label-lg text-on-surface-variant hover:text-on-surface py-2 transition-colors" data-path="destinasi-wisata" href="#">Destinasi Wisata</a><a class="font-label-lg text-label-lg text-primary font-bold border-b-2 border-primary py-2 transition-colors" data-path="kuliner-khas" href="#">Kuliner Khas</a><a class="font-label-lg text-label-lg text-on-surface-variant hover:text-on-surface py-2 transition-colors" data-path="event-&amp;-budaya" href="#">Event &amp; Budaya</a><a class="font-label-lg text-label-lg text-on-surface-variant hover:text-on-surface py-2 transition-colors" data-path="laporan-warga" href="#">Laporan Warga</a><a class="font-label-lg text-label-lg text-on-surface-variant hover:text-on-surface py-2 transition-colors" data-path="tentang-kami" href="#">Tentang Kami</a></nav></div><div class="flex items-center gap-space-sm"><button aria-label="Pencarian" class="p-2 text-on-surface-variant hover:text-on-surface rounded-lg hover:bg-surface-container transition-colors" type="button"><span class="material-symbols-outlined">search</span></button><div class="hidden sm:flex items-center px-space-xs py-1 rounded bg-surface-container font-label-caps text-label-caps text-on-surface-variant">ID</div><a class="hidden md:inline-flex items-center gap-space-xs bg-secondary text-on-secondary hover:bg-on-secondary-container px-4 py-2 rounded-lg font-label-lg text-label-lg transition-all shadow-sm" data-path="laporan-warga" href="#"><span class="material-symbols-outlined text-[18px]">campaign</span><span>Buat Laporan</span></a><a class="inline-flex items-center bg-primary-container text-on-primary hover:bg-primary px-4 py-2 rounded-lg font-label-lg text-label-lg transition-colors shadow-sm" data-path="masuk" href="#">Masuk / Daftar</a><div class="w-8 h-8 rounded-full bg-primary flex items-center justify-center"><span class="material-symbols-outlined text-on-primary text-[18px]">person</span></div></div></div></header><main class="w-full pt-20 bg-surface min-h-screen"><div class="flex flex-col w-full">
<!-- TOP CONTEXT & HERO BANNER BAR -->
<div class="w-full bg-surface-container-low border-b-0 py-4">
<div class="max-w-[1280px] mx-auto px-6 lg:px-margin">
<!-- Breadcrumb -->
<nav aria-label="Breadcrumb" class="flex items-center gap-space-xs text-on-surface-variant font-label-md text-label-md mb-3">
<a class="hover:text-primary transition-colors flex items-center gap-1" href="#">
<span class="material-symbols-outlined text-[16px]">home</span>
<span>Beranda</span>
</a>
<span class="material-symbols-outlined text-[14px]">chevron_right</span>
<a class="hover:text-primary transition-colors" href="#">Kuliner Khas</a>
<span class="material-symbols-outlined text-[14px]">chevron_right</span>
<span class="text-on-surface font-bold">RM Selamat (Pasar Gadang)</span>
</nav>
<!-- Badge Strip -->
<div class="flex flex-wrap items-center gap-2 mb-3">
<span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-primary text-on-primary font-label-caps text-label-caps tracking-wider uppercase shadow-sm">
<span class="material-symbols-outlined text-[14px]">history_edu</span>
          Rumah Makan Tertua Sejak 1949 (76 Tahun)
        </span>
<span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-surface-container-lowest text-[#15803D] font-label-caps text-label-caps uppercase shadow-sm">
<span class="material-symbols-outlined text-[14px]" style="font-variation-settings: 'FILL' 1;">verified</span>
          Halal Terverifikasi LPPOM MUI
        </span>
<span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-secondary-container text-on-secondary-container font-label-caps text-label-caps uppercase shadow-sm">
<span class="material-symbols-outlined text-[14px]" style="font-variation-settings: 'FILL' 1;">stars</span>
          Peringkat #1 Legenda Minang
        </span>
</div>
<!-- Main Title & Action Cluster -->
<div class="flex flex-col lg:flex-row lg:items-end justify-between gap-4 pb-2">
<div class="max-w-3xl">
<h1 class="font-headline-xl text-headline-xl text-primary font-extrabold tracking-tight leading-tight">
            RM Selamat: Legenda Kuliner Minang &amp; Pelopor Ayam Pop Asli
          </h1>
<p class="font-body-md text-body-md text-on-surface-variant mt-2">
            Pusaka gastronomi tertua Ranah Minang di kawasan cagar budaya Batang Arau. Mengolah rempah orisinil 18 bumbu warisan turun-temurun sejak era pasca kemerdekaan RI.
          </p>
</div>
<div class="flex items-center gap-2 shrink-0">
<button class="inline-flex items-center gap-2 px-4 py-2.5 rounded-lg bg-surface-container-lowest hover:bg-surface-container text-on-surface font-label-lg text-label-lg shadow-sm transition-all group" id="btn-save" type="button">
<span class="material-symbols-outlined text-primary group-hover:scale-110 transition-transform" id="save-icon">favorite</span>
<span id="save-count">2.842 Disimpan</span>
</button>
<button class="inline-flex items-center gap-2 px-4 py-2.5 rounded-lg bg-surface-container-lowest hover:bg-surface-container text-on-surface font-label-lg text-label-lg shadow-sm transition-all" type="button">
<span class="material-symbols-outlined text-[18px]">share</span>
<span>Bagikan</span>
</button>
<a class="inline-flex items-center gap-2 px-5 py-2.5 rounded-lg bg-primary-container hover:bg-primary text-on-primary font-label-lg text-label-lg shadow-md transition-all" href="#reservasi">
<span class="material-symbols-outlined text-[18px]">calendar_month</span>
<span>Reservasi Meja</span>
</a>
</div>
</div>
<!-- Metadata Key Bar -->
<div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-3 mt-4 pt-4 bg-surface-container-lowest p-4 rounded-xl shadow-sm">
<div class="flex items-center gap-3">
<div class="w-10 h-10 rounded-lg bg-secondary-container/40 flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-secondary" style="font-variation-settings: 'FILL' 1;">star</span>
</div>
<div>
<div class="flex items-center gap-1 font-label-lg text-label-lg font-bold text-on-surface">
<span>4.9</span>
<span class="text-on-surface-variant font-normal text-xs">(3.420+ Ulasan)</span>
</div>
<span class="font-body-sm text-body-sm text-on-surface-variant">Sangat Direkomendasikan</span>
</div>
</div>
<div class="flex items-center gap-3">
<div class="w-10 h-10 rounded-lg bg-primary/10 flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-primary">location_on</span>
</div>
<div class="min-w-0">
<p class="font-label-lg text-label-lg font-bold text-on-surface truncate">Batang Arau / Kota Tua</p>
<p class="font-body-sm text-body-sm text-on-surface-variant truncate">Jl. Pasar Gadang No. 42</p>
</div>
</div>
<div class="flex items-center gap-3">
<div class="w-10 h-10 rounded-lg bg-emerald-100 flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-emerald-800">schedule</span>
</div>
<div>
<div class="flex items-center gap-1 font-label-lg text-label-lg font-bold text-emerald-800">
<span>Buka Hari Ini</span>
</div>
<span class="font-body-sm text-body-sm text-on-surface-variant">08:00 - 21:00 WIB</span>
</div>
</div>
<div class="flex items-center gap-3">
<div class="w-10 h-10 rounded-lg bg-amber-100 flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-amber-900">payments</span>
</div>
<div>
<p class="font-label-lg text-label-lg font-bold text-on-surface">Rp 35rb - 85rb</p>
<span class="font-body-sm text-body-sm text-on-surface-variant">Estimasi per Orang</span>
</div>
</div>
<div class="col-span-2 md:col-span-1 flex items-center gap-3">
<div class="w-10 h-10 rounded-lg bg-surface-container flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-on-surface-variant">verified_user</span>
</div>
<div class="min-w-0">
<p class="font-label-lg text-label-lg font-bold text-on-surface truncate">AC • Musholla • Bus</p>
<span class="font-body-sm text-body-sm text-on-surface-variant truncate">QRIS, EDC &amp; Parkir Luas</span>
</div>
</div>
</div>
</div>
</div>
<!-- PHOTO GALLERY BENTO GRID -->
<section class="max-w-[1280px] mx-auto px-6 lg:px-margin mt-6 w-full">
<div class="grid grid-cols-1 md:grid-cols-4 md:grid-rows-2 gap-3 h-[420px] md:h-[480px] rounded-2xl overflow-hidden shadow-sm">
<!-- Main Large Photo (Span 2 cols, 2 rows) -->
<div class="md:col-span-2 md:row-span-2 relative group overflow-hidden bg-surface-container">
<img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" data-alt="Traditional Minangkabau hidang banquet feast with dozens of layered porcelain dishes stacked tall across a polished teakwood table. Rich rendang with dark oily glaze, ivory white ayam pop, vibrant green sambal lado, simmering yellow coconut curry tunjang, aromatic steam rising under warm amber restaurant pendant lighting with subtle Minang maroon architectural accents." src="https://lh3.googleusercontent.com/aida-public/AB6AXuA84dHcPYp8bSorx4GANZduC3hy300LYi54N83h7dvuAueBPTMrG066GuiBS6LvgkRqSUz6NAPaGwm04ygAzFNb64K8aDuvLS6wB0QkgdCLQnpv_PYP5YONB0KO0XgYtsGkkvVjBnmTVEx4yWUoOSWgn-0vjLetvSco7zM818jFzkMM5Mge1L395uKjejV2iCNPwi3j5H6E70pqBAcN-xcQngsLX6S6A5hVLZXL_sb4MqqKRqUmu_sIDQ"/>
<div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/20 to-transparent"></div>
<div class="absolute top-4 left-4">
<span class="px-3 py-1.5 rounded-full bg-primary text-on-primary font-label-caps text-label-caps uppercase shadow-md">
            Tradisi Hidang Minangkabau
          </span>
</div>
<div class="absolute bottom-4 left-4 right-4 text-white">
<h3 class="font-headline-sm text-headline-sm font-bold leading-tight">Penyajian Sistem Hidang Meja Penuh</h3>
<p class="font-body-sm text-body-sm text-white/80">Sensasi bersantap adat Minang asli dengan lebih dari 20 piring hidangan tersusun rapi.</p>
</div>
</div>
<!-- Photo 2: Ayam Pop -->
<div class="relative group overflow-hidden bg-surface-container">
<img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" data-alt="Iconic Ayam Pop of Padang, skinless pale ivory organic young village chicken gently braised in coconut water and pure coconut oil, tender and juicy, served with bright red ground tomato and red chili dipping sauce in a small authentic ceramic bowl, close-up culinary photography." src="https://lh3.googleusercontent.com/aida-public/AB6AXuDC0VkrW_g8cRaI315nytHeh-7bpWAux9NHcnhhsq2wn_FRpC5ZkscvPWLNbocwwvXGEuq44S18Eli2Nsk71RFk9V6p8nMqkqVRCjDMgg5Qips9sL0zbNqw3Xv2AHKWwFbPbUPV1MLEvGhfoKOM_15fThQF6HAnL4ckkPfaqBv_AC494qKcZJjSILBF7j83qPWxPcaGj384JG-G0185gkoc9gkmy_P-gOP0C4R9Zqih5Foavjy27l1SqA"/>
<div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent"></div>
<span class="absolute bottom-2 left-3 text-white font-label-md text-label-md font-bold drop-shadow">Ayam Pop Legendaris 1949</span>
</div>
<!-- Photo 3: Rendang Darek -->
<div class="relative group overflow-hidden bg-surface-container">
<img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" data-alt="Authentic Minang Rendang Darek, tender slow-cooked caramelized beef cubes with intensely dark aromatic toasted coconut spice paste dedak, glistening in natural coconut oil, garnished with fresh kaffir lime leaf, rustic wooden surface." src="https://lh3.googleusercontent.com/aida-public/AB6AXuBRfmVSjKHVnkVqhT3_otdn8WRYphh9zgUc16ZoEdpKWOuYU0nP_7xnALMkSN-A8461RxGl92wjuB-z9VRm4IBuzOhxK6fSDNxCY7o8Tg6w6WsqAq_CfMpbpOEtO3dU_SPJNxzHSpYQaAFjApdJA0HFWnRs2lDIhIifWSLWzjeUsqjaDFkAsA5X2T9zh-ULmfd6BD3F3OpKsZZYh8F_OzJO85Repj5V6qHCh7C9BYQjpjyyu3AyXtfcKA"/>
<div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent"></div>
<span class="absolute bottom-2 left-3 text-white font-label-md text-label-md font-bold drop-shadow">Rendang Darek Kuali Besi</span>
</div>
<!-- Photo 4: Suasana Restoran Kolonial -->
<div class="relative group overflow-hidden bg-surface-container">
<img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" data-alt="Warm and bright heritage interior of historic restaurant in Kota Tua Padang, high Dutch colonial ceilings, vintage framed black and white archival photographs of West Sumatra, clean wooden dining booths and smiling friendly servers in traditional songket aprons." src="https://lh3.googleusercontent.com/aida-public/AB6AXuD58s7lx-p2QydiGqX-hSJCULHPA3JcIeCRPJ2xSNNhaKnZGRV3K9AIxLU7WnSLhnk-sEWg1SudTGhJSyEwO373X9qiuOo_IEGa7N5Mcr5AdRZFCGe7-7EbDerG1_OUp8q2dych4cZ46FqY_fRv2XNBwmyVGlYXqecfsFMGLVb8yflStxbjYNQr_ss2sDHWYBBitxIXYc8l2pNKyahtmbuuVjNBFcSy7I-eHB4gZ63axODG02bpsqILAw"/>
<div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent"></div>
<span class="absolute bottom-2 left-3 text-white font-label-md text-label-md font-bold drop-shadow">Ruang Makan Ber-AC Kolonial</span>
</div>
<!-- Photo 5: Gulai Tunjang & Button Overlay -->
<div class="relative group overflow-hidden bg-surface-container">
<img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" data-alt="Traditional Minang yellow coconut curry Gulai Tunjang beef tendon and fresh bamboo shoots simmering with turmeric leaves, galangal, lemongrass, glowing rich golden orange sauce inside a traditional clay bowl." src="https://lh3.googleusercontent.com/aida-public/AB6AXuCuQCFkNKCXCsFpxyk_hC3HPCF_2A9eJCE07Sd_TtLyOGZmK0lBNc_X5Ce_SpPiAlHmsdPmRTTzQGT13zSlehpcqauBhqaQqwqFHL28PeCYsc6C262_AR1dRBdhR9AmLdb5nwfhzYjLgb3N4BIpMPC3XjXpBg0NhrZixuLtfFiswXRzoC0IoYa_7Y3Gpw0gxtALszjuPdDF5DHBhyrO_tPYqvmKC63n8WTA9wxOLTC2zzvnThXk0m-LsA"/>
<div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/20 to-transparent"></div>
<button class="absolute inset-0 w-full h-full flex flex-col items-center justify-center bg-black/40 hover:bg-black/50 text-white transition-colors p-4 text-center" type="button">
<span class="material-symbols-outlined text-[32px] mb-1">photo_library</span>
<span class="font-label-lg text-label-lg font-bold">Lihat Semua 36 Foto</span>
<span class="font-body-sm text-body-sm opacity-90 text-xs">Galeri Suasana &amp; Dapur</span>
</button>
</div>
</div>
</section>
<!-- MAIN DUAL COLUMN CONTENT SECTION -->
<main class="max-w-[1280px] mx-auto px-6 lg:px-margin mt-8 w-full">
<div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
<!-- LEFT COLUMN: Content, Story & Full Menu (~68%) -->
<div class="lg:col-span-8 flex flex-col gap-8">
<!-- Sticky Quick Navigation Tab Bar -->
<div class="sticky top-20 z-30 bg-surface/95 backdrop-blur-md py-2.5 border-b-0">
<div class="flex items-center gap-2 overflow-x-auto pb-1 no-scrollbar">
<a class="tab-link px-4 py-2 rounded-full font-label-md text-label-md transition-all whitespace-nowrap bg-primary text-on-primary shadow-sm font-bold" href="#tentang">Tentang &amp; Sejarah</a>
<a class="tab-link px-4 py-2 rounded-full font-label-md text-label-md transition-all whitespace-nowrap bg-surface-container text-on-surface-variant hover:text-on-surface" href="#daftar-menu">Daftar Menu Pusaka</a>
<a class="tab-link px-4 py-2 rounded-full font-label-md text-label-md transition-all whitespace-nowrap bg-surface-container text-on-surface-variant hover:text-on-surface" href="#sistem-hidang">Sistem Penyajian</a>
<a class="tab-link px-4 py-2 rounded-full font-label-md text-label-md transition-all whitespace-nowrap bg-surface-container text-on-surface-variant hover:text-on-surface" href="#lokasi-fasilitas">Fasilitas &amp; Rute</a>
<a class="tab-link px-4 py-2 rounded-full font-label-md text-label-md transition-all whitespace-nowrap bg-surface-container text-on-surface-variant hover:text-on-surface" href="#ulasan">Ulasan Pengunjung</a>
</div>
</div>
<!-- SECTION: CERITA & SEJARAH -->
<section class="bg-surface-container-lowest p-6 md:p-8 rounded-2xl shadow-sm" id="tentang">
<div class="flex items-center gap-2 text-secondary font-label-caps text-label-caps uppercase tracking-wider mb-2">
<span class="material-symbols-outlined text-[16px]">menu_book</span>
<span>Warisan Gastronomi Minangkabau Sejak 1949</span>
</div>
<h2 class="font-headline-md text-headline-md text-primary font-bold mb-4">
            Merawat Autentisitas Rasa di Tepi Muaro Batang Arau
          </h2>
<div class="font-body-md text-body-md text-on-surface-variant space-y-4 leading-relaxed">
<p>
              Berdiri pada tahun 1949 di tengah hiruk-pikuk pusat perniagaan rempah Kota Tua Padang (Pasar Gadang), <strong class="text-on-surface">RM Selamat</strong> merupakan saksi bisu denyut niaga saudagar Minang dan perantau. Selama lebih dari tujuh dekade, restoran keluarga ini tetap setia mempertahankan teknik olah tradisional warisan generasi pertama.
            </p>
<p>
              Sebagai salah satu pelopor <span class="text-primary font-bold">Ayam Pop orisinil</span> di Kota Padang, RM Selamat menggunakan ayam kampung muda pilihan yang dimarinasi air kelapa segar dan rempah putih sebelum digoreng kilat dalam minyak kelapa murni bersuhu tinggi. Disajikan hangat berdampingan dengan sambal tomat segar ulek halus dan daun ubi rebus lembut.
            </p>
</div>
<!-- Historic Highlight Factoids -->
<div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mt-6 pt-6 bg-surface-container-low p-4 rounded-xl">
<div class="flex items-center gap-3">
<div class="w-10 h-10 rounded-full bg-primary/10 text-primary flex items-center justify-center shrink-0">
<span class="material-symbols-outlined">outdoor_grill</span>
</div>
<div>
<p class="font-label-lg text-label-lg font-bold text-on-surface">Kuali Besi Asli</p>
<p class="font-body-sm text-body-sm text-on-surface-variant">Kayu bakar kulit manis</p>
</div>
</div>
<div class="flex items-center gap-3">
<div class="w-10 h-10 rounded-full bg-secondary-container/40 text-secondary flex items-center justify-center shrink-0">
<span class="material-symbols-outlined">eco</span>
</div>
<div>
<p class="font-label-lg text-label-lg font-bold text-on-surface">100% Minyak Kelapa</p>
<p class="font-body-sm text-body-sm text-on-surface-variant">Tanpa minyak sawit bekas</p>
</div>
</div>
<div class="flex items-center gap-3">
<div class="w-10 h-10 rounded-full bg-surface-container text-on-surface flex items-center justify-center shrink-0">
<span class="material-symbols-outlined">family_restroom</span>
</div>
<div>
<p class="font-label-lg text-label-lg font-bold text-on-surface">Generasi ke-3</p>
<p class="font-body-sm text-body-sm text-on-surface-variant">Resep asli keluarga terjaga</p>
</div>
</div>
</div>
</section>
<!-- SECTION: DAFTAR MENU LENGKAP -->
<section class="bg-surface-container-lowest p-6 md:p-8 rounded-2xl shadow-sm" id="daftar-menu">
<div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
<div>
<span class="text-secondary font-label-caps text-label-caps uppercase tracking-wider">Katalog Sajian Otentik</span>
<h2 class="font-headline-md text-headline-md text-primary font-bold">Daftar Menu Pusaka RM Selamat</h2>
<p class="font-body-sm text-body-sm text-on-surface-variant">Semua harga tercantum transparan, bersih tanpa biaya tersembunyi.</p>
</div>
<!-- Menu Search Box -->
<div class="relative w-full md:w-72">
<input class="w-full h-11 pl-10 pr-4 rounded-lg bg-surface-container-low text-on-surface placeholder:text-on-surface-variant font-body-sm text-body-sm focus:outline-none focus:ring-2 focus:ring-primary/20 transition-all" id="menu-search-input" placeholder="Cari lauk, sambal, minuman..." type="text"/>
<span class="material-symbols-outlined absolute left-3 top-2.5 text-on-surface-variant text-[20px]">search</span>
</div>
</div>
<!-- Category Filter Pills -->
<div class="flex flex-wrap items-center gap-2 mb-6">
<button class="category-btn active px-4 py-1.5 rounded-full font-label-md text-label-md bg-primary text-on-primary font-bold shadow-sm transition-all" data-category="all" type="button">
              Semua Menu (48)
            </button>
<button class="category-btn px-4 py-1.5 rounded-full font-label-md text-label-md bg-surface-container text-on-surface-variant hover:text-on-surface transition-all" data-category="andalan" type="button">
              Menu Andalan Pusaka
            </button>
<button class="category-btn px-4 py-1.5 rounded-full font-label-md text-label-md bg-surface-container text-on-surface-variant hover:text-on-surface transition-all" data-category="seafood" type="button">
              Ikan &amp; Hasil Laut
            </button>
<button class="category-btn px-4 py-1.5 rounded-full font-label-md text-label-md bg-surface-container text-on-surface-variant hover:text-on-surface transition-all" data-category="sayur" type="button">
              Sayur &amp; Pelengkap
            </button>
<button class="category-btn px-4 py-1.5 rounded-full font-label-md text-label-md bg-surface-container text-on-surface-variant hover:text-on-surface transition-all" data-category="minuman" type="button">
              Minuman Khas Minang
            </button>
</div>
<!-- MENU GROUP 1: SIGNATURE -->
<div class="menu-section mb-8" data-category-group="andalan">
<div class="flex items-center gap-2 mb-4 pb-2 bg-surface-container-low px-4 py-2 rounded-lg">
<span class="material-symbols-outlined text-primary text-[20px]">crown</span>
<h3 class="font-title-md text-title-md font-bold text-primary">Menu Andalan Pusaka (Signature Dishes)</h3>
</div>
<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
<!-- Item 1: Ayam Pop -->
<div class="menu-card p-4 rounded-xl bg-surface-container-low hover:bg-surface-container transition-all flex flex-col justify-between" data-keywords="ayam pop ayam kampung muda gurih">
<div>
<div class="flex items-start justify-between gap-2">
<h4 class="font-title-md text-title-md text-on-surface font-bold">Ayam Pop Spesial RM Selamat</h4>
<span class="px-2 py-0.5 rounded-full bg-secondary-container text-on-secondary-container font-label-caps text-label-caps shrink-0">Wajib Coba</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-1">
                    Ayam kampung muda gurih lembut dimasak air kelapa murni, disajikan dengan sambal tomat pedas manis segar khas RM Selamat.
                  </p>
</div>
<div class="flex items-center justify-between mt-3 pt-2">
<span class="font-label-lg text-label-lg font-bold text-primary">Rp 24.000 <span class="font-normal text-xs text-on-surface-variant">/ potong</span></span>
<span class="inline-flex items-center gap-1 font-label-md text-label-md text-secondary">
<span class="material-symbols-outlined text-[16px]" style="font-variation-settings: 'FILL' 1;">star</span> 4.9 (1.2k)
                  </span>
</div>
</div>
<!-- Item 2: Rendang Darek -->
<div class="menu-card p-4 rounded-xl bg-surface-container-low hover:bg-surface-container transition-all flex flex-col justify-between" data-keywords="rendang daging sapi darek hitam rempah">
<div>
<div class="flex items-start justify-between gap-2">
<h4 class="font-title-md text-title-md text-on-surface font-bold">Rendang Daging Sapi Darek</h4>
<span class="px-2 py-0.5 rounded-full bg-primary/10 text-primary font-label-caps text-label-caps shrink-0">Resep 1949</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-1">
                    Daging has dalam empuk, diungkep 18 rempah Minang selama 7 jam di kuali besi kayu bakar hingga dedak hitam legit pekat.
                  </p>
</div>
<div class="flex items-center justify-between mt-3 pt-2">
<span class="font-label-lg text-label-lg font-bold text-primary">Rp 26.000 <span class="font-normal text-xs text-on-surface-variant">/ potong</span></span>
<span class="inline-flex items-center gap-1 font-label-md text-label-md text-secondary">
<span class="material-symbols-outlined text-[16px]" style="font-variation-settings: 'FILL' 1;">star</span> 5.0 (2.1k)
                  </span>
</div>
</div>
<!-- Item 3: Gulai Cancang -->
<div class="menu-card p-4 rounded-xl bg-surface-container-low hover:bg-surface-container transition-all flex flex-col justify-between" data-keywords="gulai cancang sapi pedas santan">
<div>
<div class="flex items-start justify-between gap-2">
<h4 class="font-title-md text-title-md text-on-surface font-bold">Gulai Cancang Sapi Pedas</h4>
<span class="px-2 py-0.5 rounded-full bg-surface-container text-on-surface-variant font-label-caps text-label-caps shrink-0">Favorit Lokal</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-1">
                    Cincangan daging dan urat sapi kenyal empuk dalam balutan kuah santan kemerahan beraroma pala, cengkeh, dan cabai merah nendang.
                  </p>
</div>
<div class="flex items-center justify-between mt-3 pt-2">
<span class="font-label-lg text-label-lg font-bold text-primary">Rp 25.000 <span class="font-normal text-xs text-on-surface-variant">/ porsi</span></span>
<span class="inline-flex items-center gap-1 font-label-md text-label-md text-secondary">
<span class="material-symbols-outlined text-[16px]" style="font-variation-settings: 'FILL' 1;">star</span> 4.8 (890)
                  </span>
</div>
</div>
<!-- Item 4: Gulai Tunjang Rebung -->
<div class="menu-card p-4 rounded-xl bg-surface-container-low hover:bg-surface-container transition-all flex flex-col justify-between" data-keywords="gulai tunjang rebung kikil sapi">
<div>
<div class="flex items-start justify-between gap-2">
<h4 class="font-title-md text-title-md text-on-surface font-bold">Gulai Tunjang Kikil Rebung</h4>
<span class="px-2 py-0.5 rounded-full bg-surface-container text-on-surface-variant font-label-caps text-label-caps shrink-0">Kenyal Gurih</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-1">
                    Kikil kaki sapi super lembut berpadu rebung manis renyah dengan kuah kuning kunyit kental beraroma daun ruku-ruku.
                  </p>
</div>
<div class="flex items-center justify-between mt-3 pt-2">
<span class="font-label-lg text-label-lg font-bold text-primary">Rp 28.000 <span class="font-normal text-xs text-on-surface-variant">/ porsi</span></span>
<span class="inline-flex items-center gap-1 font-label-md text-label-md text-secondary">
<span class="material-symbols-outlined text-[16px]" style="font-variation-settings: 'FILL' 1;">star</span> 4.8 (750)
                  </span>
</div>
</div>
</div>
</div>
<!-- MENU GROUP 2: SEAFOOD & HASIL LAUT -->
<div class="menu-section mb-8" data-category-group="seafood">
<div class="flex items-center gap-2 mb-4 pb-2 bg-surface-container-low px-4 py-2 rounded-lg">
<span class="material-symbols-outlined text-primary text-[20px]">set_meal</span>
<h3 class="font-title-md text-title-md font-bold text-primary">Olahan Ikan &amp; Hasil Laut Pesisir</h3>
</div>
<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
<!-- Item 1: Ikan Bilis -->
<div class="menu-card p-4 rounded-xl bg-surface-container-low hover:bg-surface-container transition-all flex flex-col justify-between" data-keywords="balado ikan bilis singkarak jengkol">
<div>
<h4 class="font-title-md text-title-md text-on-surface font-bold">Balado Ikan Bilis Singkarak &amp; Jengkol</h4>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-1">
                    Ikan bilis gurih garing asli Danau Singkarak berpadu kepingan jengkol goreng renyah dan sambalado merah segar.
                  </p>
</div>
<div class="flex items-center justify-between mt-3 pt-2">
<span class="font-label-lg text-label-lg font-bold text-primary">Rp 22.000 <span class="font-normal text-xs text-on-surface-variant">/ porsi</span></span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Segar Harian</span>
</div>
</div>
<!-- Item 2: Dendeng Batokok Lado Ijo -->
<div class="menu-card p-4 rounded-xl bg-surface-container-low hover:bg-surface-container transition-all flex flex-col justify-between" data-keywords="dendeng batokok lado ijo cabe hijau">
<div>
<h4 class="font-title-md text-title-md text-on-surface font-bold">Dendeng Batokok Lado Ijo</h4>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-1">
                    Daging sapi pipih dipukul empuk, dipanggang arang batok kelapa, disiram minyak kelapa keladi dan ulekan cabai hijau ranah Minang.
                  </p>
</div>
<div class="flex items-center justify-between mt-3 pt-2">
<span class="font-label-lg text-label-lg font-bold text-primary">Rp 26.000 <span class="font-normal text-xs text-on-surface-variant">/ potong</span></span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Aroma Arang</span>
</div>
</div>
<!-- Item 3: Gulai Kepala Kakap -->
<div class="menu-card p-4 rounded-xl bg-surface-container-low hover:bg-surface-container transition-all flex flex-col justify-between md:col-span-2" data-keywords="gulai kepala kakap karang batang arau">
<div>
<div class="flex items-start justify-between">
<h4 class="font-title-md text-title-md text-on-surface font-bold">Gulai Kepala Kakap Karang Batang Arau</h4>
<span class="px-2 py-0.5 rounded-full bg-secondary-container text-on-secondary-container font-label-caps text-label-caps">Porsi Jumbo (2-3 Orang)</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-1">
                    Kepala ikan kakap merah segar tangkapan nelayan Muaro Padang dengan kuah gulai asam kandis yang gurih, pekat, dan tanpa amis.
                  </p>
</div>
<div class="flex items-center justify-between mt-3 pt-2">
<span class="font-label-lg text-label-lg font-bold text-primary">Rp 65.000 <span class="font-normal text-xs text-on-surface-variant">/ porsi utuh</span></span>
<span class="font-body-sm text-body-sm text-emerald-700 font-bold">Tangkapan Segar Hari Ini</span>
</div>
</div>
</div>
</div>
<!-- MENU GROUP 3: SAYUR & SAMBAL -->
<div class="menu-section mb-8" data-category-group="sayur">
<div class="flex items-center gap-2 mb-4 pb-2 bg-surface-container-low px-4 py-2 rounded-lg">
<span class="material-symbols-outlined text-primary text-[20px]">nutrition</span>
<h3 class="font-title-md text-title-md font-bold text-primary">Sayur, Sambal &amp; Pelengkap Tradisional</h3>
</div>
<div class="grid grid-cols-1 md:grid-cols-3 gap-4">
<!-- Daun Ubi & Sambalado Petai -->
<div class="menu-card p-4 rounded-xl bg-surface-container-low hover:bg-surface-container transition-all flex flex-col justify-between" data-keywords="sayur daun ubi tumbuk sambalado hijau petai">
<div>
<h4 class="font-title-md text-title-md text-on-surface font-bold">Daun Ubi Tumbuk &amp; Sambalado Hijau</h4>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-1">
                    Pucuk ubi rebus santan encer dan sambal ijo petai mata beras.
                  </p>
</div>
<span class="font-label-lg text-label-lg font-bold text-primary mt-3">Rp 12.000 <span class="font-normal text-xs text-on-surface-variant">/ porsi</span></span>
</div>
<!-- Telur Dadar Tebal Minang -->
<div class="menu-card p-4 rounded-xl bg-surface-container-low hover:bg-surface-container transition-all flex flex-col justify-between" data-keywords="telur dadar tebal bebek kelapa daun bawang">
<div>
<h4 class="font-title-md text-title-md text-on-surface font-bold">Telur Dadar Tebal Khas Minang</h4>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-1">
                    Campuran telur bebek, kelapa parut sangrai, dan daun bawang tebal berlapis.
                  </p>
</div>
<span class="font-label-lg text-label-lg font-bold text-primary mt-3">Rp 15.000 <span class="font-normal text-xs text-on-surface-variant">/ potong</span></span>
</div>
<!-- Kerupuk Jangek Siram -->
<div class="menu-card p-4 rounded-xl bg-surface-container-low hover:bg-surface-container transition-all flex flex-col justify-between" data-keywords="kerupuk jangek kulit sapi siram kuah gulai">
<div>
<h4 class="font-title-md text-title-md text-on-surface font-bold">Kerupuk Jangek Siram Gulai</h4>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-1">
                    Kerupuk kulit sapi renyah disiram kuah gulai hangat kental gurih.
                  </p>
</div>
<span class="font-label-lg text-label-lg font-bold text-primary mt-3">Rp 8.000 <span class="font-normal text-xs text-on-surface-variant">/ bungkus</span></span>
</div>
</div>
</div>
<!-- MENU GROUP 4: MINUMAN KHAS -->
<div class="menu-section" data-category-group="minuman">
<div class="flex items-center gap-2 mb-4 pb-2 bg-surface-container-low px-4 py-2 rounded-lg">
<span class="material-symbols-outlined text-primary text-[20px]">local_cafe</span>
<h3 class="font-title-md text-title-md font-bold text-primary">Minuman Tradisional Ranah Minang</h3>
</div>
<div class="grid grid-cols-1 md:grid-cols-3 gap-4">
<!-- Teh Talua 5 Tingkat -->
<div class="menu-card p-4 rounded-xl bg-surface-container-low hover:bg-surface-container transition-all flex flex-col justify-between" data-keywords="teh talua kocok 5 tingkat telur bebek nipis">
<div>
<div class="flex items-center justify-between">
<h4 class="font-title-md text-title-md text-on-surface font-bold">Teh Talua 5 Tingkat</h4>
<span class="px-2 py-0.5 rounded-full bg-secondary-container text-on-secondary-container font-label-caps text-label-caps">Ikon Minang</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-1">
                    Kocokan kuning telur bebek berbusa tebal, seduhan teh hitam pekat kayu aro, susu kental, dan perasan jeruk nipis segar anti-amis.
                  </p>
</div>
<span class="font-label-lg text-label-lg font-bold text-primary mt-3">Rp 16.000 <span class="font-normal text-xs text-on-surface-variant">/ gelas</span></span>
</div>
<!-- Es Sirup Pokak & Timun -->
<div class="menu-card p-4 rounded-xl bg-surface-container-low hover:bg-surface-container transition-all flex flex-col justify-between" data-keywords="es sirup pokak timun serut manis segar">
<div>
<h4 class="font-title-md text-title-md text-on-surface font-bold">Es Sirup Pokak &amp; Timun Serut</h4>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-1">
                    Minuman rempah sirup pokak manis wangi dipadu serutan timun segar dan perasan jeruk nipis penyejuk dahaga sehabis makan santan.
                  </p>
</div>
<span class="font-label-lg text-label-lg font-bold text-primary mt-3">Rp 14.000 <span class="font-normal text-xs text-on-surface-variant">/ gelas</span></span>
</div>
<!-- Jus Pinang Muda -->
<div class="menu-card p-4 rounded-xl bg-surface-container-low hover:bg-surface-container transition-all flex flex-col justify-between" data-keywords="jus pinang muda madu stamina">
<div>
<h4 class="font-title-md text-title-md text-on-surface font-bold">Jus Pinang Muda Madu Asli</h4>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-1">
                    Minuman khasiat herbal buah pinang muda segar di-blender bersama madu hutan Sumatera untuk menambah vitalitas.
                  </p>
</div>
<span class="font-label-lg text-label-lg font-bold text-primary mt-3">Rp 18.000 <span class="font-normal text-xs text-on-surface-variant">/ gelas</span></span>
</div>
</div>
</div>
</section>
<!-- SECTION: PANDUAN SISTEM PENYAJIAN -->
<section class="bg-surface-container-lowest p-6 md:p-8 rounded-2xl shadow-sm" id="sistem-hidang">
<div class="flex items-center gap-2 text-secondary font-label-caps text-label-caps uppercase tracking-wider mb-2">
<span class="material-symbols-outlined text-[16px]">info</span>
<span>Etiket &amp; Cara Memesan</span>
</div>
<h2 class="font-headline-md text-headline-md text-primary font-bold mb-2">
            Pilihan Cara Menikmati: Sistem Hidang vs. Sistem Rames
          </h2>
<p class="font-body-md text-body-md text-on-surface-variant mb-6">
            Bagi wisatawan dan pendatang baru di Kota Padang, RM Selamat menyediakan dua model penyajian sesuai dengan kebutuhan waktu dan rombongan Anda:
          </p>
<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
<!-- Option 1: Sistem Hidang -->
<div class="p-6 rounded-2xl bg-surface-container-low flex flex-col justify-between relative overflow-hidden">
<div class="w-2 h-full bg-primary absolute left-0 top-0 bottom-0"></div>
<div>
<div class="flex items-center gap-2 mb-3">
<span class="w-8 h-8 rounded-full bg-primary text-on-primary flex items-center justify-center font-bold text-sm">1</span>
<h3 class="font-title-md text-title-md font-bold text-on-surface">Sistem Hidang Meja Penuh</h3>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant mb-4 leading-relaxed">
                  Pramusaji akan membawa belasan piring lauk sekaligus di lengan mereka dan menatanya bertumpuk di hadapan Anda.
                </p>
<ul class="space-y-2 font-body-sm text-body-sm text-on-surface-variant">
<li class="flex items-start gap-2">
<span class="material-symbols-outlined text-primary text-[18px] shrink-0">check_circle</span>
<span><strong>Bayar yang disentuh:</strong> Anda hanya dikenakan biaya untuk piring lauk yang kuahnya atau isinya diambil.</span>
</li>
<li class="flex items-start gap-2">
<span class="material-symbols-outlined text-primary text-[18px] shrink-0">check_circle</span>
<span><strong>Piring utuh tetap aman:</strong> Piring yang tidak dicicipi ditarik kembali secara higienis tanpa biaya.</span>
</li>
<li class="flex items-start gap-2">
<span class="material-symbols-outlined text-primary text-[18px] shrink-0">check_circle</span>
<span>Sangat direkomendasikan untuk santap bersama keluarga, kolega dinas, atau tamu kehormatan.</span>
</li>
</ul>
</div>
<div class="mt-4 pt-3 bg-surface-container px-3 py-2 rounded-lg text-xs font-label-md text-on-surface">
                💡 <span class="font-bold">Tips:</span> Gunakan sendok terpisah saat mengambil kuah agar piring tetap higienis.
              </div>
</div>
<!-- Option 2: Sistem Rames -->
<div class="p-6 rounded-2xl bg-surface-container-low flex flex-col justify-between relative overflow-hidden">
<div class="w-2 h-full bg-secondary absolute left-0 top-0 bottom-0"></div>
<div>
<div class="flex items-center gap-2 mb-3">
<span class="w-8 h-8 rounded-full bg-secondary text-on-secondary flex items-center justify-center font-bold text-sm">2</span>
<h3 class="font-title-md text-title-md font-bold text-on-surface">Sistem Rames / Piring Satuan</h3>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant mb-4 leading-relaxed">
                  Pesan langsung 1 atau 2 jenis lauk pilihan yang langsung disajikan rapi di atas satu piring nasi hangat beserta sayur dan sambal pelengkap.
                </p>
<ul class="space-y-2 font-body-sm text-body-sm text-on-surface-variant">
<li class="flex items-start gap-2">
<span class="material-symbols-outlined text-secondary text-[18px] shrink-0">check_circle</span>
<span><strong>Praktis &amp; Terukur:</strong> Pilihan ideal untuk santap solo, pengemudi, atau Anda yang sedang terburu-buru.</span>
</li>
<li class="flex items-start gap-2">
<span class="material-symbols-outlined text-secondary text-[18px] shrink-0">check_circle</span>
<span><strong>Kontrol Budget:</strong> Pengeluaran makan sudah pasti di awal tanpa kebingungan hitungan lauk sisa.</span>
</li>
<li class="flex items-start gap-2">
<span class="material-symbols-outlined text-secondary text-[18px] shrink-0">check_circle</span>
<span>Waktu saji super cepat (kurang dari 5 menit setelah order).</span>
</li>
</ul>
</div>
<div class="mt-4 pt-3 bg-surface-container px-3 py-2 rounded-lg text-xs font-label-md text-on-surface">
                ⏱️ <span class="font-bold">Kecepatan:</span> Langsung pesan di etalase kaca depan saat masuk.
              </div>
</div>
</div>
</section>
<!-- SECTION: LOKASI & AKSES KOTA TUA -->
<section class="bg-surface-container-lowest p-6 md:p-8 rounded-2xl shadow-sm" id="lokasi-fasilitas">
<div class="flex items-center gap-2 text-secondary font-label-caps text-label-caps uppercase tracking-wider mb-2">
<span class="material-symbols-outlined text-[16px]">map</span>
<span>Akses &amp; Navigasi</span>
</div>
<h2 class="font-headline-md text-headline-md text-primary font-bold mb-4">
            Peta Lokasi &amp; Panduan Akses Cagar Budaya
          </h2>
<!-- Interactive Map Container -->
<div class="relative w-full h-80 rounded-2xl overflow-hidden shadow-inner mb-6">
<div class="w-full h-full bg-cover bg-center" data-location="Jl. Pasar Gadang No. 42, Batang Arau, Padang, Sumatera Barat" style=""></div>
<!-- Floating Map Pin Label -->
<div class="absolute bottom-4 left-4 right-4 bg-surface-container-lowest/95 backdrop-blur-md p-4 rounded-xl shadow-md flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3">
<div class="flex items-center gap-3">
<div class="w-10 h-10 rounded-full bg-primary text-on-primary flex items-center justify-center shrink-0">
<span class="material-symbols-outlined">restaurant</span>
</div>
<div>
<p class="font-label-lg text-label-lg font-bold text-on-surface">RM Selamat Pasar Gadang</p>
<p class="font-body-sm text-body-sm text-on-surface-variant">Jl. Pasar Gadang No. 42, Batang Arau, Kota Padang</p>
</div>
</div>
<a class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-primary text-on-primary font-label-md text-label-md font-bold hover:bg-primary-container transition-all shrink-0" href="https://maps.google.com" rel="noopener" target="_blank">
<span class="material-symbols-outlined text-[18px]">directions</span>
                Buka di Google Maps
              </a>
</div>
</div>
<!-- Directions & Transport Info -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-4">
<div class="p-4 rounded-xl bg-surface-container-low">
<div class="flex items-center gap-2 font-label-lg text-label-lg font-bold text-on-surface mb-2">
<span class="material-symbols-outlined text-primary">directions_walk</span>
                Dari Jembatan Siti Nurbaya
              </div>
<p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed">
                Hanya 3 menit jalan kaki (250 meter) ke arah Timur menyusuri tepian sungai Batang Arau dan deretan ruko klasik kolonial.
              </p>
</div>
<div class="p-4 rounded-xl bg-surface-container-low">
<div class="flex items-center gap-2 font-label-lg text-label-lg font-bold text-on-surface mb-2">
<span class="material-symbols-outlined text-primary">directions_bus</span>
                Akses Trans Padang
              </div>
<p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed">
                Turun di Halte Pasar Gadang (Koridor 3 &amp; Koridor 4). Cukup berjalan kaki 50 meter menuju muka gerbang restoran.
              </p>
</div>
<div class="p-4 rounded-xl bg-surface-container-low">
<div class="flex items-center gap-2 font-label-lg text-label-lg font-bold text-on-surface mb-2">
<span class="material-symbols-outlined text-primary">local_parking</span>
                Parkir Bus &amp; Mobil Pribadi
              </div>
<p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed">
                Tersedia kantong parkir khusus rombongan bus pariwisata berkapasitas 4 unit dan area roda empat dibantu juru parkir resmi.
              </p>
</div>
</div>
</section>
<!-- SECTION: ULASAN PENGUNJUNG -->
<section class="bg-surface-container-lowest p-6 md:p-8 rounded-2xl shadow-sm" id="ulasan">
<div class="flex items-center gap-2 text-secondary font-label-caps text-label-caps uppercase tracking-wider mb-2">
<span class="material-symbols-outlined text-[16px]">rate_review</span>
<span>Testimoni Terverifikasi</span>
</div>
<h2 class="font-headline-md text-headline-md text-primary font-bold mb-6">
            Apa Kata Para Pecinta Kuliner Minang?
          </h2>
<!-- Rating Breakdown Dashboard -->
<div class="grid grid-cols-1 md:grid-cols-12 gap-6 items-center p-6 bg-surface-container-low rounded-2xl mb-8">
<div class="md:col-span-4 flex flex-col items-center justify-center text-center">
<span class="font-display-hero text-display-hero font-extrabold text-primary leading-none">4.9</span>
<div class="flex items-center gap-1 text-secondary mt-2">
<span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">star</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-2">Berdasarkan 3.420 ulasan Google &amp; Portal Wisata</p>
</div>
<div class="md:col-span-8 flex flex-col gap-2.5">
<div class="flex items-center gap-3 font-body-sm text-body-sm">
<span class="w-32 font-bold text-on-surface truncate">Cita Rasa &amp; Rempah</span>
<div class="flex-1 h-3 bg-surface-container-highest rounded-full overflow-hidden">
<div class="h-full bg-primary rounded-full w-[98%]"></div>
</div>
<span class="w-10 text-right font-bold text-on-surface">5.0</span>
</div>
<div class="flex items-center gap-3 font-body-sm text-body-sm">
<span class="w-32 font-bold text-on-surface truncate">Kebersihan &amp; Sanitasi</span>
<div class="flex-1 h-3 bg-surface-container-highest rounded-full overflow-hidden">
<div class="h-full bg-primary rounded-full w-[96%]"></div>
</div>
<span class="w-10 text-right font-bold text-on-surface">4.9</span>
</div>
<div class="flex items-center gap-3 font-body-sm text-body-sm">
<span class="w-32 font-bold text-on-surface truncate">Kecepatan Layanan</span>
<div class="flex-1 h-3 bg-surface-container-highest rounded-full overflow-hidden">
<div class="h-full bg-primary rounded-full w-[94%]"></div>
</div>
<span class="w-10 text-right font-bold text-on-surface">4.8</span>
</div>
<div class="flex items-center gap-3 font-body-sm text-body-sm">
<span class="w-32 font-bold text-on-surface truncate">Suasana &amp; Kenyamanan</span>
<div class="flex-1 h-3 bg-surface-container-highest rounded-full overflow-hidden">
<div class="h-full bg-primary rounded-full w-[92%]"></div>
</div>
<span class="w-10 text-right font-bold text-on-surface">4.7</span>
</div>
</div>
</div>
<!-- Review Cards -->
<div class="space-y-4">
<!-- Review 1 -->
<div class="p-5 rounded-xl bg-surface-container-low flex flex-col gap-3">
<div class="flex items-center justify-between">
<div class="flex items-center gap-3">
<div class="w-10 h-10 rounded-full bg-primary-container text-on-primary font-bold flex items-center justify-center">
                    AN
                  </div>
<div>
<p class="font-label-lg text-label-lg font-bold text-on-surface">Andi Nugroho</p>
<span class="px-2 py-0.5 rounded-full bg-surface-container text-on-surface-variant font-label-caps text-label-caps">Wisatawan Jakarta</span>
</div>
</div>
<span class="font-body-sm text-body-sm text-on-surface-variant">3 hari lalu</span>
</div>
<div class="flex text-secondary text-[18px]">
<span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">star</span>
</div>
<p class="font-body-md text-body-md text-on-surface-variant leading-relaxed">
                "Ayam Pop terenak seumur hidup saya! Kulitnya lembut kenyal, dagingnya basah gurih dan aroma minyak kelapanya harum sekali. Sambal tomatnya segar banget dan tidak terlalu menyengat. Ruangan ber-AC sangat dingin dan nyaman untuk rombongan kantor kami."
              </p>
</div>
<!-- Review 2 -->
<div class="p-5 rounded-xl bg-surface-container-low flex flex-col gap-3">
<div class="flex items-center justify-between">
<div class="flex items-center gap-3">
<div class="w-10 h-10 rounded-full bg-secondary-container text-on-secondary-container font-bold flex items-center justify-center">
                    RS
                  </div>
<div>
<p class="font-label-lg text-label-lg font-bold text-on-surface">Rahmi Syahputri</p>
<span class="px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-800 font-label-caps text-label-caps">Warga Asli Padang</span>
</div>
</div>
<span class="font-body-sm text-body-sm text-on-surface-variant">1 minggu lalu</span>
</div>
<div class="flex text-secondary text-[18px]">
<span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">star</span>
</div>
<p class="font-body-md text-body-md text-on-surface-variant leading-relaxed">
                "Dari zaman kakek saya sampai sekarang rasa Rendang Darek di RM Selamat tidak pernah berubah! Dedak rendangnya hitam pekat gurih sedikit manis kelapa, bukan rendang basah kalengan. Setiap ada sanak famili pulang basamo, wajib makan di sini."
              </p>
</div>
<!-- Review 3 -->
<div class="p-5 rounded-xl bg-surface-container-low flex flex-col gap-3">
<div class="flex items-center justify-between">
<div class="flex items-center gap-3">
<div class="w-10 h-10 rounded-full bg-tertiary text-on-tertiary font-bold flex items-center justify-center">
                    FL
                  </div>
<div>
<p class="font-label-lg text-label-lg font-bold text-on-surface">Farhan 'FoodStory'</p>
<span class="px-2 py-0.5 rounded-full bg-surface-container text-on-surface-variant font-label-caps text-label-caps">Food Blogger Terverifikasi</span>
</div>
</div>
<span class="font-body-sm text-body-sm text-on-surface-variant">2 minggu lalu</span>
</div>
<div class="flex text-secondary text-[18px]">
<span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">star_half</span>
</div>
<p class="font-body-md text-body-md text-on-surface-variant leading-relaxed">
                "Pengalaman penyajian hidang meja penuh yang sangat presisi dan higienis. Teh Talua 5 tingkatnya juga juara, busanya kaku dan gurih. Layanan kasir cepat dengan QRIS Bank Nagari &amp; BCA. Jangan lupa pesan Gulai Cancang sebelum jam makan siang habis!"
              </p>
</div>
</div>
</section>
</div>
<!-- RIGHT COLUMN: Sticky Booking & Operational Widgets (~32%) -->
<div class="lg:col-span-4 flex flex-col gap-6 lg:sticky lg:top-24">
<!-- WIDGET 1: RESERVASI MEJA & ROMBONGAN -->
<div class="bg-surface-container-lowest p-6 rounded-2xl shadow-md border-t-4 border-primary" id="reservasi">
<div class="flex items-center gap-2 mb-2">
<span class="w-3 h-3 rounded-full bg-emerald-500 animate-pulse"></span>
<span class="font-label-caps text-label-caps uppercase text-emerald-800 font-bold">Reservasi Cepat &amp; Prioritas</span>
</div>
<h3 class="font-headline-sm text-headline-sm font-bold text-primary mb-1">Pesan Meja / Rombongan</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant mb-5">
            Dapatkan kepastian meja tanpa antre, terutama saat jam makan siang dan akhir pekan.
          </p>
<form class="flex flex-col gap-3.5" id="reservation-form" onsubmit="handleReservation(event)">
<div>
<label class="block font-label-md text-label-md font-bold text-on-surface mb-1" for="res-date">Tanggal Kunjungan</label>
<input class="w-full h-11 px-3 rounded-lg bg-surface-container-low text-on-surface font-body-sm text-body-sm focus:outline-none focus:ring-2 focus:ring-primary/30" id="res-date" required="" type="date"/>
</div>
<div class="grid grid-cols-2 gap-2">
<div>
<label class="block font-label-md text-label-md font-bold text-on-surface mb-1" for="res-time">Jam Kedatangan</label>
<select class="w-full h-11 px-3 rounded-lg bg-surface-container-low text-on-surface font-body-sm text-body-sm focus:outline-none focus:ring-2 focus:ring-primary/30" id="res-time">
<option value="11:30">11:30 WIB (Makan Siang)</option>
<option value="12:30">12:30 WIB (Makan Siang)</option>
<option value="13:30">13:30 WIB (Makan Siang)</option>
<option value="18:30">18:30 WIB (Makan Malam)</option>
<option value="19:30">19:30 WIB (Makan Malam)</option>
</select>
</div>
<div>
<label class="block font-label-md text-label-md font-bold text-on-surface mb-1" for="res-pax">Jumlah Orang</label>
<select class="w-full h-11 px-3 rounded-lg bg-surface-container-low text-on-surface font-body-sm text-body-sm focus:outline-none focus:ring-2 focus:ring-primary/30" id="res-pax">
<option value="1-2">1 - 2 Orang</option>
<option selected="" value="3-5">3 - 5 Orang</option>
<option value="6-10">6 - 10 Orang</option>
<option value="11-25">11 - 25 Orang (Bus)</option>
</select>
</div>
</div>
<div>
<label class="block font-label-md text-label-md font-bold text-on-surface mb-1" for="res-room">Pilihan Ruangan</label>
<select class="w-full h-11 px-3 rounded-lg bg-surface-container-low text-on-surface font-body-sm text-body-sm focus:outline-none focus:ring-2 focus:ring-primary/30" id="res-room">
<option value="ac">Ruang Ber-AC Utama</option>
<option value="vip">Ruang VIP Private / Rapat Rombongan</option>
<option value="open">Balkon Terbuka Nuansa Kota Tua</option>
</select>
</div>
<div>
<label class="block font-label-md text-label-md font-bold text-on-surface mb-1" for="res-serving">Tipe Penyajian</label>
<select class="w-full h-11 px-3 rounded-lg bg-surface-container-low text-on-surface font-body-sm text-body-sm focus:outline-none focus:ring-2 focus:ring-primary/30" id="res-serving">
<option value="hidang">Sistem Hidang Meja Penuh (Rekomendasi)</option>
<option value="rames">Paket Piring Rames Terpisah</option>
</select>
</div>
<button class="w-full mt-2 py-3 rounded-lg bg-primary hover:bg-primary-container text-on-primary font-label-lg text-label-lg font-bold flex items-center justify-center gap-2 shadow-md transition-all" type="submit">
<span class="material-symbols-outlined text-[20px]">chat</span>
<span>Kirim Reservasi WhatsApp Resmi</span>
</button>
<a class="w-full py-2.5 rounded-lg bg-surface-container hover:bg-surface-container-high text-on-surface font-label-md text-label-md font-bold flex items-center justify-center gap-2 transition-colors" href="tel:075123891">
<span class="material-symbols-outlined text-[18px]">call</span>
<span>Hubungi Kasir (0751) 23891</span>
</a>
</form>
<div class="hidden mt-3 p-3 rounded-lg bg-emerald-100 text-emerald-800 font-body-sm text-body-sm flex items-center gap-2" id="reservation-alert">
<span class="material-symbols-outlined text-[18px]">check_circle</span>
<span>Mengarahkan ke WhatsApp Layanan Pelanggan RM Selamat...</span>
</div>
</div>
<!-- WIDGET 2: ESTIMASI BIAYA SANTAP -->
<div class="bg-surface-container-lowest p-6 rounded-2xl shadow-sm">
<h3 class="font-title-md text-title-md font-bold text-on-surface mb-1 flex items-center gap-2">
<span class="material-symbols-outlined text-secondary">calculate</span>
            Panduan Estimasi Budget
          </h3>
<p class="font-body-sm text-body-sm text-on-surface-variant mb-4">
            Perkiraan kisaran harga untuk memudahkan anggaran perjalanan Anda:
          </p>
<div class="space-y-3">
<div class="p-3.5 rounded-xl bg-surface-container-low">
<div class="flex items-center justify-between font-label-md text-label-md">
<span class="font-bold text-on-surface">Paket Keluarga (4 - 6 Orang)</span>
<span class="text-primary font-bold">Rp 250rb - 380rb</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant text-xs mt-1">
                Termasuk 4 Ayam Pop, 2 Rendang Darek, 1 Cancang, 2 Gulai, 6 Nasi, Sambal, Sayur &amp; 6 Minuman Tradisional.
              </p>
</div>
<div class="p-3.5 rounded-xl bg-surface-container-low">
<div class="flex items-center justify-between font-label-md text-label-md">
<span class="font-bold text-on-surface">Santap Siang Personal</span>
<span class="text-primary font-bold">Rp 45rb - 65rb</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant text-xs mt-1">
                1 Piring Nasi Rames lauk Ayam Pop / Rendang, Sayur Ubi, Sambalado Petai &amp; Teh Talua kocok.
              </p>
</div>
</div>
</div>
<!-- WIDGET 3: OLEH-OLEH & LAYANAN PENGIRIMAN -->
<div class="bg-surface-container-lowest p-6 rounded-2xl shadow-sm">
<div class="flex items-center gap-2 mb-3">
<span class="material-symbols-outlined text-primary">inventory_2</span>
<h3 class="font-title-md text-title-md font-bold text-on-surface">Oleh-Oleh &amp; Layanan Antar</h3>
</div>
<div class="space-y-3 font-body-sm text-body-sm text-on-surface-variant">
<div class="flex items-start gap-2.5">
<span class="material-symbols-outlined text-emerald-700 text-[18px] shrink-0 mt-0.5">task_alt</span>
<span><strong>Kemasan Vakum Kedap Udara:</strong> Rendang Darek &amp; Ayam Pop matang siap bawa ke pesawat, tahan 14 hari suhu ruang.</span>
</div>
<div class="flex items-start gap-2.5">
<span class="material-symbols-outlined text-emerald-700 text-[18px] shrink-0 mt-0.5">task_alt</span>
<span><strong>Delivery ke Hotel:</strong> Layanan antar gratis langsung ke lobi hotel wilayah Kota Padang dengan minimal pesan Rp 150.000.</span>
</div>
<div class="flex items-start gap-2.5">
<span class="material-symbols-outlined text-emerald-700 text-[18px] shrink-0 mt-0.5">task_alt</span>
<span><strong>Metode Bayar:</strong> QRIS Nasional, Debit BCA, Mandiri, Bank Nagari, BNI, serta Kartu Kredit Visa/Mastercard.</span>
</div>
</div>
</div>
</div>
</div>
</main>
<!-- BOTTOM SECTION: REKOMENDASI KULINER TERDEKAT -->
<section class="max-w-[1280px] mx-auto px-6 lg:px-margin mt-16 mb-8 w-full">
<div class="flex flex-col sm:flex-row sm:items-end justify-between gap-2 mb-6">
<div>
<span class="text-secondary font-label-caps text-label-caps uppercase tracking-wider">Jelajah Kuliner Sekitar</span>
<h2 class="font-headline-md text-headline-md text-primary font-bold">Tempat Makan Legendaris Dekat Batang Arau</h2>
</div>
<a class="inline-flex items-center gap-1 font-label-md text-label-md text-primary font-bold hover:underline" href="#">
<span>Lihat Semua Wisata Kuliner</span>
<span class="material-symbols-outlined text-[16px]">arrow_forward</span>
</a>
</div>
<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
<!-- Card 1: Es Durian Ganti Nan Jombang -->
<div class="bg-surface-container-lowest rounded-2xl overflow-hidden shadow-sm hover:shadow-md transition-all flex flex-col group">
<div class="h-44 relative overflow-hidden bg-surface-container">
<img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" data-alt="Traditional Padang dessert bowl of Es Durian Ganti Nan Jombang with rich creamy yellow durian puree, shaved ice, grass jelly, sweet condensed chocolate drizzle and condensed milk." src="https://lh3.googleusercontent.com/aida-public/AB6AXuBXcIfDB7BsE-I2il0OlORaIBmsSaiLKqyf7sHRZMDhxONdgTKaWY-aYiPPdLi__hzTIy9fWtfasLXuJ0uqHAMaInLNZ8ki57FlbXNiP_Tf_toNYZgQ7ZbaWJ-sgGafthW7qexgbQDxrhCboAhmOqu03uSNek-4yJugF_sX4O4IwyyOWDLvlDuJ9gcaNnGc-W_G5DzD80q-zjZNwWd06ZyFcv6W3MB4bqIRqfA_fsmjGY-gtmNT4cDmIA"/>
<span class="absolute top-3 left-3 px-2.5 py-1 rounded-full bg-black/60 text-white font-label-caps text-label-caps backdrop-blur-sm">800 m dari sini</span>
</div>
<div class="p-5 flex flex-col justify-between flex-1">
<div>
<div class="flex items-center justify-between text-xs text-on-surface-variant mb-1">
<span>Jl. Cokroaminoto, Pondok</span>
<span class="flex items-center text-secondary font-bold"><span class="material-symbols-outlined text-[14px]" style="font-variation-settings: 'FILL' 1;">star</span> 4.8</span>
</div>
<h3 class="font-title-md text-title-md font-bold text-on-surface group-hover:text-primary transition-colors">Es Durian Ganti Nan Jombang</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-2 line-clamp-2">
              Pencuci mulut durian legendaris sejak 1960-an. Sangat pas dinikmati sehabis santap gulai pedas.
            </p>
</div>
<div class="flex items-center justify-between mt-4 pt-3 border-t-0 font-label-md text-label-md">
<span class="text-primary font-bold">Rp 20.000 - Rp 35.000</span>
<span class="text-on-surface-variant">Buka s.d 22:00</span>
</div>
</div>
</div>
<!-- Card 2: Sate Simpang Kinol -->
<div class="bg-surface-container-lowest rounded-2xl overflow-hidden shadow-sm hover:shadow-md transition-all flex flex-col group">
<div class="h-44 relative overflow-hidden bg-surface-container">
<img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" data-alt="Street food scene of authentic Sate Padang beef tongue and beef skewers sizzling over fragrant charcoal grill topped with rich golden-brown spicy curry gravy and fried shallots, Simpang Kinol night market." src="https://lh3.googleusercontent.com/aida-public/AB6AXuCyOuikZUos4D_Euhe3LdkvbgZ6Vh26vYPpGG_XpHQRgSgjhriZpxSv50yswYTY9tN9LH7Vx7vACK3M_rhKiy30YL63xMbcJEWob_WiCt_2lLlw44vmhykbfWT_DC7dU126700pl_QTRBgDzexLVRq4uZ6vAN0NZmfT1dZ3jUraaBZQJI_6iEfVv3hDM33y14MfE1cWlp2lwX5-WhqJvQ9eoUgUI-EMvZsbJd21XnAJ-gl-0n6G3LUMlw"/>
<span class="absolute top-3 left-3 px-2.5 py-1 rounded-full bg-black/60 text-white font-label-caps text-label-caps backdrop-blur-sm">1.2 km dari sini</span>
</div>
<div class="p-5 flex flex-col justify-between flex-1">
<div>
<div class="flex items-center justify-between text-xs text-on-surface-variant mb-1">
<span>Kawasan Pecinan Pondok</span>
<span class="flex items-center text-secondary font-bold"><span class="material-symbols-outlined text-[14px]" style="font-variation-settings: 'FILL' 1;">star</span> 4.9</span>
</div>
<h3 class="font-title-md text-title-md font-bold text-on-surface group-hover:text-primary transition-colors">Sate Padang Simpang Kinol</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-2 line-clamp-2">
              Sate daging dan lidah sapi berkuah rempah kental gurih pedas dengan taburan keripik balado dan bawang goreng.
            </p>
</div>
<div class="flex items-center justify-between mt-4 pt-3 border-t-0 font-label-md text-label-md">
<span class="text-primary font-bold">Rp 28.000 / porsi</span>
<span class="text-on-surface-variant">Buka 16:30 - 23:00</span>
</div>
</div>
</div>
<!-- Card 3: Soto Simpang Garuda -->
<div class="bg-surface-container-lowest rounded-2xl overflow-hidden shadow-sm hover:shadow-md transition-all flex flex-col group">
<div class="h-44 relative overflow-hidden bg-surface-container">
<img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" data-alt="Steaming clear aromatic beef broth Soto Padang served with crispy shredded beef dendeng, glass noodles, potato perkedel patty, and red kerupuk merah crackers, culinary aesthetic shot." src="https://lh3.googleusercontent.com/aida-public/AB6AXuBR7_SicjETHt1Ut7qG0Gt4wVwMnlPMlzcpoGK4OVZypq4xKCTpdKmDZKdusn9ozQpDdeiqiCy-r2dVpURyH3PhfmFM-_AxcN3k49gpgVrPXYao5qUAs8JUlhBSRGF2GdqCJf81LlsX8UU2m3dk6R-ZCthmIPV6msU8gqLBpN3U16-r0UauLVXN2RueAlPpmxnVT_c2OEZjAqgIPe8s21kfvP_rCGErTcHRJ3HFpNhl00XNBnDOtF5Czw"/>
<span class="absolute top-3 left-3 px-2.5 py-1 rounded-full bg-black/60 text-white font-label-caps text-label-caps backdrop-blur-sm">2.1 km dari sini</span>
</div>
<div class="p-5 flex flex-col justify-between flex-1">
<div>
<div class="flex items-center justify-between text-xs text-on-surface-variant mb-1">
<span>Jl. Thamrin, Ranah</span>
<span class="flex items-center text-secondary font-bold"><span class="material-symbols-outlined text-[14px]" style="font-variation-settings: 'FILL' 1;">star</span> 4.7</span>
</div>
<h3 class="font-title-md text-title-md font-bold text-on-surface group-hover:text-primary transition-colors">Soto Simpang Garuda</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-2 line-clamp-2">
              Soto Padang berkuah kaldu bening gurih dengan dendeng daging garing dan perkedel kentang lembut hangat.
            </p>
</div>
<div class="flex items-center justify-between mt-4 pt-3 border-t-0 font-label-md text-label-md">
<span class="text-primary font-bold">Rp 30.000 / mangkuk</span>
<span class="text-on-surface-variant">Buka 07:00 - 21:00</span>
</div>
</div>
</div>
</div>
</section>
<!-- INLINE INTERACTION LOGIC (Filtering, Search, Favorites & Booking Mock) -->
<script>
    // Tab navigation active states
    document.querySelectorAll('.tab-link').forEach(link => {
      link.addEventListener('click', function(e) {
        document.querySelectorAll('.tab-link').forEach(l => {
          l.classList.remove('bg-primary', 'text-on-primary', 'font-bold');
          l.classList.add('bg-surface-container', 'text-on-surface-variant');
        });
        this.classList.add('bg-primary', 'text-on-primary', 'font-bold');
        this.classList.remove('bg-surface-container', 'text-on-surface-variant');
      });
    });

    // Menu category pill filtering
    const categoryBtns = document.querySelectorAll('.category-btn');
    const menuSections = document.querySelectorAll('.menu-section');

    categoryBtns.forEach(btn => {
      btn.addEventListener('click', () => {
        categoryBtns.forEach(b => {
          b.classList.remove('bg-primary', 'text-on-primary', 'font-bold');
          b.classList.add('bg-surface-container', 'text-on-surface-variant');
        });
        btn.classList.add('bg-primary', 'text-on-primary', 'font-bold');
        btn.classList.remove('bg-surface-container', 'text-on-surface-variant');

        const filter = btn.getAttribute('data-category');
        menuSections.forEach(section => {
          const group = section.getAttribute('data-category-group');
          if (filter === 'all' || group === filter) {
            section.style.display = 'block';
          } else {
            section.style.display = 'none';
          }
        });
      });
    });

    // Realtime menu search
    const searchInput = document.getElementById('menu-search-input');
    const menuCards = document.querySelectorAll('.menu-card');

    if (searchInput) {
      searchInput.addEventListener('input', (e) => {
        const query = e.target.value.toLowerCase().trim();
        menuCards.forEach(card => {
          const keywords = card.getAttribute('data-keywords') || '';
          const text = card.textContent.toLowerCase();
          if (text.includes(query) || keywords.includes(query)) {
            card.style.display = 'flex';
          } else {
            card.style.display = 'none';
          }
        });
      });
    }

    // Favorite Button micro-interaction
    const saveBtn = document.getElementById('btn-save');
    let isSaved = false;
    if (saveBtn) {
      saveBtn.addEventListener('click', () => {
        isSaved = !isSaved;
        const icon = document.getElementById('save-icon');
        const count = document.getElementById('save-count');
        if (isSaved) {
          icon.style.fontVariationSettings = "'FILL' 1";
          count.textContent = '2.843 Disimpan';
          saveBtn.classList.add('bg-primary/10');
        } else {
          icon.style.fontVariationSettings = "'FILL' 0";
          count.textContent = '2.842 Disimpan';
          saveBtn.classList.remove('bg-primary/10');
        }
      });
    }

    // Reservation handler mock
    function handleReservation(event) {
      event.preventDefault();
      const alertBox = document.getElementById('reservation-alert');
      const date = document.getElementById('res-date').value || 'Hari Ini';
      const time = document.getElementById('res-time').value;
      const pax = document.getElementById('res-pax').value;
      const room = document.getElementById('res-room').value;

      if (alertBox) {
        alertBox.classList.remove('hidden');
        setTimeout(() => {
          const waUrl = `https://wa.me/6281234567890?text=Halo%20RM%20Selamat,%20saya%20ingin%20reservasi%20meja%20untuk%20${encodeURIComponent(pax)}%20pada%20tanggal%20${encodeURIComponent(date)}%20pukul%20${encodeURIComponent(time)}%20(${encodeURIComponent(room)}).`;
          window.open(waUrl, '_blank');
        }, 800);
      }
    }
  </script>
</div></main>
@endsection
