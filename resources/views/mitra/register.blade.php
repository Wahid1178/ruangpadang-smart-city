@extends('layouts.app')

@section('title', 'Portal Mitra')

@section('content')

{{-- PASTE ISI UTAMA DARI code.html DI SINI --}}<body class="bg-surface font-body-md text-body-md text-on-surface antialiased"><header class="fixed top-0 left-0 right-0 w-full z-50 bg-surface-container-lowest/90 backdrop-blur-md shadow-[0_1px_8px_rgba(0,0,0,0.04)]"><div class="h-20 max-w-[1280px] mx-auto px-6 lg:px-margin flex items-center justify-between gap-space-md"><div class="flex items-center gap-space-lg"><a class="flex items-center gap-space-sm focus:outline-none" data-path="beranda" href="#"><img alt="Logo RuangPadang" class="h-8 w-auto object-contain" src="https://lh3.googleusercontent.com/aida/AEtjO1UalgpmU81USAAlE-HwkGjhdmBKkHxKkeIYJ6TzYcQVCvcmRFloUteRddHR0jwowUfuaOiP0LMdlFhgGnT87SAswzDF6RFS5SVrCkj7od3LGDAnu0etusGMzwvoLrHa-UWBpJcnC0xvEHDMWhAHoV_xtq5pJ684aA0cIQ1spacZ06WeIRtE_FZ5SP1bcarK84mP9jD6F3Y2UUXLTpSVZMMugsSvvgTK0bQVpXBPX7N--XkorlmzB-ItT1Kk"/><div class="flex flex-col"><span class="font-headline-sm text-headline-sm text-primary tracking-tight font-bold leading-tight">RuangPadang</span><span class="font-label-caps text-label-caps text-on-surface-variant tracking-wider uppercase">Kota Padang</span></div></a><nav class="hidden xl:flex items-center gap-space-lg" data-active-classes="text-primary font-bold border-b-2 border-primary"><a class="font-label-lg text-label-lg text-on-surface-variant hover:text-on-surface py-2 transition-colors" data-path="beranda" href="#">Beranda</a><a class="font-label-lg text-label-lg text-on-surface-variant hover:text-on-surface py-2 transition-colors" data-path="destinasi-wisata" href="#">Destinasi Wisata</a><a class="font-label-lg text-label-lg text-on-surface-variant hover:text-on-surface py-2 transition-colors" data-path="kuliner-khas" href="#">Kuliner Khas</a><a class="font-label-lg text-label-lg text-on-surface-variant hover:text-on-surface py-2 transition-colors" data-path="event-&amp;-budaya" href="#">Event &amp; Budaya</a><a class="font-label-lg text-label-lg text-on-surface-variant hover:text-on-surface py-2 transition-colors" data-path="laporan-warga" href="#">Laporan Warga</a><a class="font-label-lg text-label-lg text-on-surface-variant hover:text-on-surface py-2 transition-colors" data-path="mitra-vendor" href="#">Mitra / Vendor</a><a class="font-label-lg text-label-lg text-on-surface-variant hover:text-on-surface py-2 transition-colors" data-path="tentang-kami" href="#">Tentang Kami</a></nav></div><div class="flex items-center gap-space-sm"><button aria-label="Pencarian" class="p-2 text-on-surface-variant hover:text-on-surface rounded-lg hover:bg-surface-container transition-colors" type="button"><span class="material-symbols-outlined">search</span></button><div class="hidden sm:flex items-center px-space-xs py-1 rounded bg-surface-container font-label-caps text-label-caps text-on-surface-variant">ID</div><a class="hidden md:inline-flex items-center gap-space-xs bg-secondary text-on-secondary hover:bg-on-secondary-container px-4 py-2 rounded-lg font-label-lg text-label-lg transition-all shadow-sm" data-path="laporan-warga" href="#"><span class="material-symbols-outlined text-[18px]">campaign</span><span>Buat Laporan</span></a><a class="inline-flex items-center bg-primary-container text-on-primary hover:bg-primary px-4 py-2 rounded-lg font-label-lg text-label-lg transition-colors shadow-sm" data-path="masuk" href="#">Masuk / Daftar</a><div class="w-8 h-8 rounded-full bg-primary flex items-center justify-center"><span class="material-symbols-outlined text-on-primary text-[18px]">person</span></div></div></div></header><main class="w-full pt-20 bg-surface min-h-screen"><div class="flex flex-col w-full">
<!-- BREADCRUMB -->
<section class="w-full bg-surface-container-low py-space-sm">
<div class="max-w-[1280px] mx-auto px-6 lg:px-margin">
<nav class="flex items-center gap-space-xs text-on-surface-variant font-body-sm text-body-sm overflow-x-auto whitespace-nowrap">
<a class="hover:text-primary transition-colors flex items-center gap-1" data-path="beranda" href="#">
<span class="material-symbols-outlined text-[16px]">home</span> Beranda
        </a>
<span class="material-symbols-outlined text-[14px]">chevron_right</span>
<span class="text-on-surface-variant">Kemitraan</span>
<span class="material-symbols-outlined text-[14px]">chevron_right</span>
<span class="font-bold text-primary">Portal Mitra &amp; Vendor RuangPadang</span>
</nav>
</div>
</section>
<!-- HERO SECTION WITH CULTURAL GONJONG ATMOSPHERE -->
<section class="relative w-full bg-surface-container-lowest overflow-hidden py-space-xl">
<!-- Subtle architectural backdrop cue -->
<div class="absolute right-0 top-0 w-96 h-96 bg-gradient-to-bl from-primary/10 via-secondary/5 to-transparent rounded-bl-full pointer-events-none -z-0"></div>
<div class="absolute -left-20 -bottom-20 w-80 h-80 bg-gradient-to-tr from-secondary/15 via-transparent to-transparent rounded-tr-full pointer-events-none -z-0"></div>
<div class="max-w-[1280px] mx-auto px-6 lg:px-margin relative z-10">
<div class="grid grid-cols-1 lg:grid-cols-12 gap-space-lg items-center">
<!-- Left Hero Copy -->
<div class="lg:col-span-7 flex flex-col gap-space-md">
<div class="inline-flex items-center gap-space-xs px-3.5 py-1.5 rounded-full bg-primary/10 w-fit">
<span class="material-symbols-outlined text-primary text-[18px]">verified</span>
<span class="font-label-caps text-label-caps text-primary tracking-wide uppercase">
              Program Kemitraan Resmi Pemkot Padang &amp; Dinas Koperasi UMKM
            </span>
</div>
<h1 class="font-headline-xl text-headline-xl text-on-surface tracking-tight leading-tight">
            Perluas Jangkauan Usaha Anda, Terhubung Langsung dengan <span class="text-primary underline decoration-secondary decoration-4 underline-offset-4">Wisatawan &amp; Warga</span> Kota Padang
          </h1>
<p class="font-body-lg text-body-lg text-on-surface-variant max-w-2xl">
            Bergabunglah bersama <strong class="text-on-surface">1.200+ pelaku usaha lokal</strong> Kota Padang. Dapatkan etalase digital terverifikasi, sistem reservasi &amp; e-ticketing instan, fasilitas promosi agenda kota, dan dukungan sertifikasi Halal &amp; BPOM terpadu.
          </p>
<div class="flex flex-wrap items-center gap-space-md pt-space-xs">
<a class="inline-flex items-center gap-space-xs bg-primary hover:bg-primary-container text-on-primary px-6 py-3.5 rounded-lg font-label-lg text-label-lg transition-all shadow-md" href="#formulir-registrasi">
<span class="material-symbols-outlined text-[20px]">how_to_reg</span>
<span>Daftar Jadi Mitra Sekarang</span>
</a>
<a class="inline-flex items-center gap-space-xs bg-surface-container hover:bg-surface-container-high text-on-surface px-6 py-3.5 rounded-lg font-label-lg text-label-lg transition-all" href="#">
<span class="material-symbols-outlined text-[20px]">dashboard</span>
<span>Masuk ke Dashboard Mitra</span>
</a>
</div>
<!-- Trust Badges Subline -->
<div class="flex items-center gap-space-md pt-space-sm text-on-surface-variant font-body-sm text-body-sm">
<div class="flex items-center gap-1.5">
<span class="material-symbols-outlined text-secondary text-[18px]">workspace_premium</span>
<span>Kurasi Terstandar</span>
</div>
<div class="flex items-center gap-1.5">
<span class="material-symbols-outlined text-secondary text-[18px]">shield_person</span>
<span>Proteksi Usaha Asli Minang</span>
</div>
<div class="flex items-center gap-1.5">
<span class="material-symbols-outlined text-secondary text-[18px]">support_agent</span>
<span>Pendampingan MPP 7 Hari Kerja</span>
</div>
</div>
</div>
<!-- Right Hero Visual Collage & Highlights Card -->
<div class="lg:col-span-5 relative">
<div class="relative bg-surface-container-low p-space-md rounded-xl shadow-lg">
<div class="relative overflow-hidden rounded-lg aspect-[4/3] mb-space-md">
<img class="w-full h-full object-cover" data-alt="A warm, vibrant photo of a traditional Minangkabau restaurant in Padang, showing authentic wooden architecture, intricately carved motifs, polite culinary staff wearing traditional Songket accents welcoming happy multi-generational tourists, cinematic warm lighting, modern digital POS tablet in foreground" src="https://lh3.googleusercontent.com/aida-public/AB6AXuAn--IvPRMPpJJ7QkjtLDg3QmMpSw2Tr_6P2EE5HZxzHEXwPwLLibag_vEfGQPU5usqeFQHf7g8CMjLIAV0ZxpLuzIG8C8a7TzEpJ4Xzj3DO8Fssr-m0XQMRdLNRxikTqE8rjJ1CmCZ2T3fIIdpYmWkaqB09_RyIUA64FTMt5FEqKt_s6W2VrcsLNzRcb6yYLecqAC2yqayzG_xs8PQi120OrG099RT5GOHROHia-IBuxkBJ0o8ftFg8A"/>
<div class="absolute top-3 left-3 bg-surface-container-lowest/90 backdrop-blur-md px-3 py-1 rounded-full flex items-center gap-1.5 shadow-sm">
<span class="w-2.5 h-2.5 rounded-full bg-emerald-500 animate-pulse"></span>
<span class="font-label-caps text-label-caps text-on-surface">Pendaftaran Terbuka Batch 2025</span>
</div>
</div>
<!-- Mini Float Dashboard Stat -->
<div class="bg-surface-container-lowest p-space-md rounded-lg shadow-sm flex items-center justify-between">
<div class="flex items-center gap-space-sm">
<div class="w-10 h-10 rounded-lg bg-secondary/15 flex items-center justify-center text-secondary">
<span class="material-symbols-outlined text-[22px]">trending_up</span>
</div>
<div>
<p class="font-label-caps text-label-caps text-on-surface-variant">Rerata Kenaikan Reservasi</p>
<p class="font-title-md text-title-md text-on-surface font-bold">+42.8% Kuartal Ini</p>
</div>
</div>
<div class="px-2.5 py-1 rounded bg-surface-container text-primary font-label-caps text-label-caps">
                Bina Usaha Mandiri
              </div>
</div>
</div>
</div>
</div>
<!-- 4 STAT HIGHLIGHTS BANNER -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-space-md mt-space-xl">
<!-- Stat 1 -->
<div class="bg-surface-container-low p-space-md rounded-xl flex flex-col gap-1 transition-all hover:bg-surface-container">
<div class="flex items-center justify-between">
<span class="font-display-hero text-headline-xl text-primary font-bold">1.250+</span>
<span class="material-symbols-outlined text-primary text-[28px]">storefront</span>
</div>
<span class="font-title-md text-title-md text-on-surface font-bold">Mitra Terdaftar</span>
<p class="font-body-sm text-body-sm text-on-surface-variant">Rumah Makan, Pengrajin Souvenir, Pemandu Wisata &amp; EO Event terverifikasi.</p>
</div>
<!-- Stat 2 -->
<div class="bg-surface-container-low p-space-md rounded-xl flex flex-col gap-1 transition-all hover:bg-surface-container">
<div class="flex items-center justify-between">
<span class="font-display-hero text-headline-xl text-secondary font-bold">450k+</span>
<span class="material-symbols-outlined text-secondary text-[28px]">travel_explore</span>
</div>
<span class="font-title-md text-title-md text-on-surface font-bold">Pengunjung Bulanan</span>
<p class="font-body-sm text-body-sm text-on-surface-variant">Kunjungan wisatawan nusantara, mancanegara &amp; warga metropolitan Padang.</p>
</div>
<!-- Stat 3 -->
<div class="bg-surface-container-low p-space-md rounded-xl flex flex-col gap-1 transition-all hover:bg-surface-container">
<div class="flex items-center justify-between">
<span class="font-display-hero text-headline-xl text-primary font-bold">0%</span>
<span class="material-symbols-outlined text-primary text-[28px]">sell</span>
</div>
<span class="font-title-md text-title-md text-on-surface font-bold">Komisi Transaksi</span>
<p class="font-body-sm text-body-sm text-on-surface-variant">Didukung penuh oleh Subsidi Anggaran Pemerintah Kota Padang tanpa potongan.</p>
</div>
<!-- Stat 4 -->
<div class="bg-surface-container-low p-space-md rounded-xl flex flex-col gap-1 transition-all hover:bg-surface-container">
<div class="flex items-center justify-between">
<span class="font-display-hero text-headline-xl text-secondary font-bold">24 Jam</span>
<span class="material-symbols-outlined text-secondary text-[28px]">speed</span>
</div>
<span class="font-title-md text-title-md text-on-surface font-bold">Verifikasi Cepat</span>
<p class="font-body-sm text-body-sm text-on-surface-variant">Onboarding tanggap didampingi langsung oleh Dinas Pariwisata &amp; Diskop UMKM.</p>
</div>
</div>
</div>
</section>
<!-- KATEGORI MITRA YANG DAPAT BERGABUNG -->
<section class="w-full bg-surface py-space-xl">
<div class="max-w-[1280px] mx-auto px-6 lg:px-margin">
<div class="flex flex-col md:flex-row md:items-end justify-between gap-space-md mb-space-lg">
<div>
<span class="font-label-caps text-label-caps text-secondary uppercase tracking-widest font-bold">Sektor Peluang Usaha</span>
<h2 class="font-headline-lg text-headline-lg text-on-surface font-bold mt-1">
            Kategori Usaha Terintegrasi di RuangPadang
          </h2>
</div>
<p class="font-body-md text-body-md text-on-surface-variant max-w-md">
          Pintu masuk ekosistem terbuka lebar untuk sektor primer dan penunjang pariwisata Ranah Minang yang siap go-digital.
        </p>
</div>
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-space-md">
<!-- Kategori 1: Kuliner -->
<div class="bg-surface-container-lowest rounded-xl p-space-md shadow-sm flex flex-col justify-between hover:shadow-md transition-all">
<div class="flex flex-col gap-space-sm">
<div class="relative h-44 rounded-lg overflow-hidden">
<img class="w-full h-full object-cover" data-alt="Exquisite spread of authentic Padang cuisine dishes including Rendang Minang, Ayam Pop, Gulai Tunjang served on hand-painted ceramic plates inside a bustling traditional wooden Padang restaurant, warm golden lighting" src="https://lh3.googleusercontent.com/aida-public/AB6AXuAAtbnOekkj9HyGoGINu8cETRkFySFCnqbnNWd4Re2aZMk8TEf83taqt8LwP-hdewcSlDOAR_IKn1VOxoanf1f52TztdRcijPng7PXbyngkKq_5eiucnM8I9k_IjU8UkqqKkHEb54RRmUvu_nvRgVWQ9Qf7B96mmILZEIsyjygGhq-lKamlugmeKcp6_KCR-8DRSObb_8_EBnmqG4l-OzV_zSUvP6Eb2lXbm0C_LdYT0RFu467pJ4wv0w"/>
<span class="absolute top-2 right-2 bg-primary text-on-primary font-label-caps text-label-caps px-2 py-0.5 rounded">Kuliner Pusaka</span>
</div>
<h3 class="font-title-md text-title-md text-on-surface font-bold pt-1">Kuliner &amp; Rumah Makan Pusaka</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">
              Rumah makan Minang legendaris, resto modern, kafe, sentra oleh-oleh (rendang, kripik sanjai), dan kedai kopi.
            </p>
</div>
<div class="mt-space-md pt-space-sm bg-surface-container-low p-2.5 rounded-lg flex items-center gap-2">
<span class="material-symbols-outlined text-primary text-[18px]">table_restaurant</span>
<span class="font-body-sm text-body-sm text-on-surface font-medium">Reservasi Meja &amp; Pesan Antar</span>
</div>
</div>
<!-- Kategori 2: Wisata Bahari & Atraksi -->
<div class="bg-surface-container-lowest rounded-xl p-space-md shadow-sm flex flex-col justify-between hover:shadow-md transition-all">
<div class="flex flex-col gap-space-sm">
<div class="relative h-44 rounded-lg overflow-hidden">
<img class="w-full h-full object-cover" data-alt="Scenic aerial photo of turquoise ocean waters around Pulau Pasumpahan and Mandeh bay in Padang West Sumatra with green hilly islands, white sand beaches, and traditional tour boats floating calmly" src="https://lh3.googleusercontent.com/aida-public/AB6AXuC_sm2VyoZrp-tZICq0VPH4HyGZvNI7lJ0kTh38G_Q6VjGLEwLCiJ5XqJTbjh3_NmQEZi10ugu9kARGLumvZ2BDcRQx7ueIkOB6riMJEZf5qPSf1qzd6yFLRp5VtqpKiwq2D8EWPF7MqyoOcbuJalDpLfCUHgfjgN9u5jtMY7j6chnoV2EnuF4qH9qs14hX9AfQfVuC0dcyIv0wZwyEaIbJ0bWYQ_-fVlLi3XWUwL9nyQsv7Td9R811RQ"/>
<span class="absolute top-2 right-2 bg-secondary text-on-secondary font-label-caps text-label-caps px-2 py-0.5 rounded">Bahari &amp; Wisata</span>
</div>
<h3 class="font-title-md text-title-md text-on-surface font-bold pt-1">Destinasi, Atraksi &amp; Wisata Bahari</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">
              Operator pulau (Mandeh, Pasumpahan, Sikuai), surfing guide Mentawai-Padang, museum, cagar budaya, rental boat Muaro.
            </p>
</div>
<div class="mt-space-md pt-space-sm bg-surface-container-low p-2.5 rounded-lg flex items-center gap-2">
<span class="material-symbols-outlined text-secondary text-[18px]">sailing</span>
<span class="font-body-sm text-body-sm text-on-surface font-medium">E-Ticketing &amp; Jadwal Penyeberangan</span>
</div>
</div>
<!-- Kategori 3: Event Organizer & Seni Budaya -->
<div class="bg-surface-container-lowest rounded-xl p-space-md shadow-sm flex flex-col justify-between hover:shadow-md transition-all">
<div class="flex flex-col gap-space-sm">
<div class="relative h-44 rounded-lg overflow-hidden">
<img class="w-full h-full object-cover" data-alt="Traditional Minangkabau cultural dance performance Tari Piring on a vibrant illuminated stage in Padang night festival, energetic dancers in red and gold silk costumes, audience clapping in background" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBNv8hjahH5s4YR_B0OrMYFCzeiCcpgTxdsN_lRrjxYhHDoziPEzFOmmZ5AGZgnfgLAM1lsZGgun4Ax8li1gZVYB-Xb5JyjqomrDPXn8fSGUaMlOgV1byl2sxJ2qdCQzKXMusDFdTSOLE-58FoHT0je4l9WDpYQbup9vmlTFSU-6pQ7e3oETFgZvToJACJPQtdpe7kOLegoU3cOOiqeebK1NB5lSYD0znW7ynOj0o80mvbSThQsfnlMUQ"/>
<span class="absolute top-2 right-2 bg-primary-container text-on-primary font-label-caps text-label-caps px-2 py-0.5 rounded">Event &amp; Seni</span>
</div>
<h3 class="font-title-md text-title-md text-on-surface font-bold pt-1">Event Organizer &amp; Seni Budaya</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">
              Penyelenggara festival tahunan, sanggar tari Minang, rental audio-lighting, penyedia panggung adat, dan expo budaya.
            </p>
</div>
<div class="mt-space-md pt-space-sm bg-surface-container-low p-2.5 rounded-lg flex items-center gap-2">
<span class="material-symbols-outlined text-primary text-[18px]">qr_code_scanner</span>
<span class="font-body-sm text-body-sm text-on-surface font-medium">Distribusi Tiket QR Code Resmi</span>
</div>
</div>
<!-- Kategori 4: Kriya & Tenun -->
<div class="bg-surface-container-lowest rounded-xl p-space-md shadow-sm flex flex-col justify-between hover:shadow-md transition-all">
<div class="flex flex-col gap-space-sm">
<div class="relative h-44 rounded-lg overflow-hidden">
<img class="w-full h-full object-cover" data-alt="Detailed close up of handcrafted Minangkabau Tenun Songket fabric with intricate gold metallic threads, traditional geometric motifs woven by skilled Padang artisans, warm elegant tones" src="https://lh3.googleusercontent.com/aida-public/AB6AXuCSF__Nd5L6-cepCN22f-eyRFExmluK8NUBzLQSfYmd5_PfjLcUIDBHdzj1adAQim6WwwjciIyObqHjhhY8zfqJi42kTb-iNH1V_ApPJQngPsjIZ4WW12uLE6AO8sjVXnX7UQ89BtBGgMwkZyrWcvmFTn7NlFZnGHeFBILrAgB0dpV9ctqDM8JlnxiJhrMo85hCObTjAq7mbAAMvrD8NOKjYwcuPArxIoGcatyxwddh8_acg_WF7xHLgw"/>
<span class="absolute top-2 right-2 bg-secondary text-on-secondary font-label-caps text-label-caps px-2 py-0.5 rounded">Kriya Minang</span>
</div>
<h3 class="font-title-md text-title-md text-on-surface font-bold pt-1">Kriya, Souvenir &amp; Fashion Tenun</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">
              Pengrajin tenun Silungkang, bordir kerancang Bukittinggi-Padang, batik tanah liek, ukiran kayu, dan cinderamata khas.
            </p>
</div>
<div class="mt-space-md pt-space-sm bg-surface-container-low p-2.5 rounded-lg flex items-center gap-2">
<span class="material-symbols-outlined text-secondary text-[18px]">store</span>
<span class="font-body-sm text-body-sm text-on-surface font-medium">Kurasi Pameran Nasional &amp; MPP</span>
</div>
</div>
</div>
</div>
</section>
<!-- 4 KEUNTUNGAN EKSKLUSIF MITRA -->
<section class="w-full bg-surface-container-low py-space-xl">
<div class="max-w-[1280px] mx-auto px-6 lg:px-margin">
<div class="text-center max-w-2xl mx-auto mb-space-xl">
<span class="font-label-caps text-label-caps text-primary uppercase tracking-widest font-bold">Fasilitas Prioritas</span>
<h2 class="font-headline-lg text-headline-lg text-on-surface font-bold mt-1">
          4 Keuntungan Eksklusif Bermitra dengan RuangPadang
        </h2>
<p class="font-body-md text-body-md text-on-surface-variant mt-2">
          Kami menyediakan infrastruktur digital tanpa pungutan biaya demi mendorong kemandirian pelaku ekonomi kreatif Kota Padang.
        </p>
</div>
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-space-lg">
<!-- Benefit 1 -->
<div class="bg-surface-container-lowest p-space-lg rounded-xl shadow-sm flex flex-col gap-space-sm">
<div class="w-12 h-12 rounded-xl bg-primary/10 flex items-center justify-center text-primary">
<span class="material-symbols-outlined text-[28px]">verified_user</span>
</div>
<h3 class="font-title-md text-title-md text-on-surface font-bold">Badge Terverifikasi Resmi Pemkot</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed">
            Meningkatkan kredibilitas &amp; proteksi dari penipuan. Calon wisatawan nusantara maupun mancanegara merasa aman bertransaksi dengan garansi standar pelayanan resmi.
          </p>
</div>
<!-- Benefit 2 -->
<div class="bg-surface-container-lowest p-space-lg rounded-xl shadow-sm flex flex-col gap-space-sm">
<div class="w-12 h-12 rounded-xl bg-secondary/15 flex items-center justify-center text-secondary">
<span class="material-symbols-outlined text-[28px]">directions_bus</span>
</div>
<h3 class="font-title-md text-title-md text-on-surface font-bold">Peta Digital &amp; Rute Trans Padang</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed">
            Lokasi usaha Anda otomatis terpeta pada rute halte koridor Trans Padang, Google Maps terintegrasi, dan panduan halte terdekat untuk memudahkan mobilitas pelanggan.
          </p>
</div>
<!-- Benefit 3 -->
<div class="bg-surface-container-lowest p-space-lg rounded-xl shadow-sm flex flex-col gap-space-sm">
<div class="w-12 h-12 rounded-xl bg-primary/10 flex items-center justify-center text-primary">
<span class="material-symbols-outlined text-[28px]">tune</span>
</div>
<h3 class="font-title-md text-title-md text-on-surface font-bold">Dasbor Pengelolaan Mandiri Real-Time</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed">
            Akses panel kontrol modern untuk memperbarui daftar harga menu, kuota tiket harian, mengonfirmasi reservasi meja, dan mengunduh rekap transaksi tanpa ribet.
          </p>
</div>
<!-- Benefit 4 -->
<div class="bg-surface-container-lowest p-space-lg rounded-xl shadow-sm flex flex-col gap-space-sm">
<div class="w-12 h-12 rounded-xl bg-secondary/15 flex items-center justify-center text-secondary">
<span class="material-symbols-outlined text-[28px]">account_balance</span>
</div>
<h3 class="font-title-md text-title-md text-on-surface font-bold">Akses Permodalan &amp; Pelatihan Dinas</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed">
            Jalur ekspres konsultasi KUR Bank Nagari, lokakarya pemasaran digital, serta bantuan fasilitasi kepengurusan sertifikasi Halal LPOM MUI dan izin edar BPOM gratis.
          </p>
</div>
</div>
</div>
</section>
<!-- ALUR BERGABUNG 4 LANGKAH MUDAH -->
<section class="w-full bg-surface py-space-xl">
<div class="max-w-[1280px] mx-auto px-6 lg:px-margin">
<div class="text-center max-w-2xl mx-auto mb-space-xl">
<span class="font-label-caps text-label-caps text-secondary uppercase tracking-widest font-bold">Panduan Pendaftaran</span>
<h2 class="font-headline-lg text-headline-lg text-on-surface font-bold mt-1">
          4 Langkah Singkat Memulai Kemitraan
        </h2>
<p class="font-body-md text-body-md text-on-surface-variant mt-2">
          Proses kurasi terstruktur, transparan, dan tidak membebani pelaku usaha mikro maupun menengah.
        </p>
</div>
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-space-lg relative">
<!-- Step 1 -->
<div class="flex flex-col bg-surface-container-lowest p-space-md rounded-xl shadow-sm relative">
<div class="flex items-center justify-between mb-space-sm">
<span class="w-10 h-10 rounded-full bg-primary text-on-primary font-headline-sm text-headline-sm flex items-center justify-center font-bold">1</span>
<span class="material-symbols-outlined text-on-surface-variant text-[24px]">app_registration</span>
</div>
<h4 class="font-title-md text-title-md text-on-surface font-bold mb-1">Buat Akun &amp; Kategori</h4>
<p class="font-body-sm text-body-sm text-on-surface-variant">
            Isi formulir legalitas dasar usaha, tentukan klaster sektor, serta identitas kontak penanggung jawab resmi.
          </p>
</div>
<!-- Step 2 -->
<div class="flex flex-col bg-surface-container-lowest p-space-md rounded-xl shadow-sm relative">
<div class="flex items-center justify-between mb-space-sm">
<span class="w-10 h-10 rounded-full bg-secondary text-on-secondary font-headline-sm text-headline-sm flex items-center justify-center font-bold">2</span>
<span class="material-symbols-outlined text-on-surface-variant text-[24px]">fact_check</span>
</div>
<h4 class="font-title-md text-title-md text-on-surface font-bold mb-1">Kurasi &amp; Verifikasi</h4>
<p class="font-body-sm text-body-sm text-on-surface-variant">
            Tim terpadu Dispar &amp; Diskop Kota Padang meninjau kesesuaian dokumen &amp; kelayakan layanan dalam 1x24 jam.
          </p>
</div>
<!-- Step 3 -->
<div class="flex flex-col bg-surface-container-lowest p-space-md rounded-xl shadow-sm relative">
<div class="flex items-center justify-between mb-space-sm">
<span class="w-10 h-10 rounded-full bg-primary text-on-primary font-headline-sm text-headline-sm flex items-center justify-center font-bold">3</span>
<span class="material-symbols-outlined text-on-surface-variant text-[24px]">add_photo_alternate</span>
</div>
<h4 class="font-title-md text-title-md text-on-surface font-bold mb-1">Setup Profil &amp; Etalase</h4>
<p class="font-body-sm text-body-sm text-on-surface-variant">
            Unggah foto estetis gerai, deskripsi menu andalan, tarif paket tur bahari, atau tiket agenda pementasan seni.
          </p>
</div>
<!-- Step 4 -->
<div class="flex flex-col bg-surface-container-lowest p-space-md rounded-xl shadow-sm relative">
<div class="flex items-center justify-between mb-space-sm">
<span class="w-10 h-10 rounded-full bg-secondary text-on-secondary font-headline-sm text-headline-sm flex items-center justify-center font-bold">4</span>
<span class="material-symbols-outlined text-on-surface-variant text-[24px]">rocket_launch</span>
</div>
<h4 class="font-title-md text-title-md text-on-surface font-bold mb-1">Go-Live &amp; Raih Pembeli</h4>
<p class="font-body-sm text-body-sm text-on-surface-variant">
            Tampil di portal publik RuangPadang dan segera terima konfirmasi reservasi dan order secara aman.
          </p>
</div>
</div>
</div>
</section>
<!-- MAIN REGISTRATION SECTION: SPLIT LAYOUT (65% FORM + 35% SIDEBAR) -->
<section class="w-full bg-surface-container-low py-space-xl" id="formulir-registrasi">
<div class="max-w-[1280px] mx-auto px-6 lg:px-margin">
<div class="grid grid-cols-1 lg:grid-cols-12 gap-space-lg items-start">
<!-- LEFT: INTERACTIVE REGISTRATION FORM (~65% WIDTH) -->
<div class="lg:col-span-8 bg-surface-container-lowest rounded-xl p-space-md sm:p-space-lg shadow-sm">
<!-- Form Header -->
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-space-sm pb-space-md bg-surface-container-low -mx-space-md -mt-space-md sm:-mx-space-lg sm:-mt-space-lg p-space-md sm:p-space-lg rounded-t-xl mb-space-lg">
<div>
<span class="font-label-caps text-label-caps text-primary uppercase font-bold tracking-wider">Aplikasi Resmi</span>
<h3 class="font-headline-md text-headline-md text-on-surface font-bold">
                Formulir Registrasi Mitra Usaha Baru
              </h3>
</div>
<div class="inline-flex items-center gap-1.5 px-3 py-1 bg-emerald-50 text-emerald-700 rounded-full font-label-md text-label-md">
<span class="w-2 h-2 rounded-full bg-emerald-500"></span>
              Pendaftaran Gratis &amp; Bebas Pajak Registrasi
            </div>
</div>
<!-- Step Progress Visualizer -->
<div class="mb-space-lg">
<div class="grid grid-cols-3 gap-2 text-center font-label-md text-label-md">
<div class="flex flex-col items-center gap-1">
<span class="w-8 h-8 rounded-full bg-primary text-on-primary flex items-center justify-center font-bold">1</span>
<span class="text-primary font-bold">Informasi Bisnis</span>
</div>
<div class="flex flex-col items-center gap-1">
<span class="w-8 h-8 rounded-full bg-surface-container-high text-on-surface-variant flex items-center justify-center font-bold">2</span>
<span class="text-on-surface-variant">Legalitas &amp; Lokasi</span>
</div>
<div class="flex flex-col items-center gap-1">
<span class="w-8 h-8 rounded-full bg-surface-container-high text-on-surface-variant flex items-center justify-center font-bold">3</span>
<span class="text-on-surface-variant">Dokumen Pendukung</span>
</div>
</div>
<div class="w-full bg-surface-container h-1.5 rounded-full mt-3 overflow-hidden">
<div class="bg-primary h-full w-1/3 rounded-full transition-all duration-300"></div>
</div>
</div>
<!-- The Registration Form -->
<form class="flex flex-col gap-space-lg" onsubmit="event.preventDefault(); alert('Terima kasih! Formulir Anda telah berhasil kami kirimkan ke Dinas Pariwisata &amp; Koperasi UMKM Kota Padang. Tim verifikator akan menghubungi via WhatsApp resmi dalam waktu 1x24 jam.');">
<!-- SECTION 1: KATEGORI USAHA -->
<div class="flex flex-col gap-space-xs">
<label class="font-label-lg text-label-lg text-on-surface">Pilih Sektor / Kategori Usaha <span class="text-error">*</span></label>
<div class="grid grid-cols-2 sm:grid-cols-3 gap-space-xs">
<label class="flex items-center gap-2 p-3 bg-surface-container-low rounded-lg cursor-pointer hover:bg-surface-container transition-colors">
<input checked="" class="accent-primary w-4 h-4" name="kategori_usaha" type="radio" value="kuliner"/>
<span class="font-body-sm text-body-sm text-on-surface font-medium">Kuliner &amp; Kafe</span>
</label>
<label class="flex items-center gap-2 p-3 bg-surface-container-low rounded-lg cursor-pointer hover:bg-surface-container transition-colors">
<input class="accent-primary w-4 h-4" name="kategori_usaha" type="radio" value="wisata"/>
<span class="font-body-sm text-body-sm text-on-surface font-medium">Wisata &amp; Rekreasi Bahari</span>
</label>
<label class="flex items-center gap-2 p-3 bg-surface-container-low rounded-lg cursor-pointer hover:bg-surface-container transition-colors">
<input class="accent-primary w-4 h-4" name="kategori_usaha" type="radio" value="eo"/>
<span class="font-body-sm text-body-sm text-on-surface font-medium">Event Organizer &amp; Seni</span>
</label>
<label class="flex items-center gap-2 p-3 bg-surface-container-low rounded-lg cursor-pointer hover:bg-surface-container transition-colors">
<input class="accent-primary w-4 h-4" name="kategori_usaha" type="radio" value="kriya"/>
<span class="font-body-sm text-body-sm text-on-surface font-medium">Kriya &amp; Fashion Minang</span>
</label>
<label class="flex items-center gap-2 p-3 bg-surface-container-low rounded-lg cursor-pointer hover:bg-surface-container transition-colors">
<input class="accent-primary w-4 h-4" name="kategori_usaha" type="radio" value="homestay"/>
<span class="font-body-sm text-body-sm text-on-surface font-medium">Homestay &amp; Penginapan</span>
</label>
<label class="flex items-center gap-2 p-3 bg-surface-container-low rounded-lg cursor-pointer hover:bg-surface-container transition-colors">
<input class="accent-primary w-4 h-4" name="kategori_usaha" type="radio" value="transportasi"/>
<span class="font-body-sm text-body-sm text-on-surface font-medium">Sewa Rental &amp; Pemandu</span>
</label>
</div>
</div>
<!-- SECTION 2: IDENTITAS USAHA & PEMILIK -->
<div class="grid grid-cols-1 sm:grid-cols-2 gap-space-md">
<div class="flex flex-col gap-1.5">
<label class="font-label-lg text-label-lg text-on-surface">Nama Usaha / Brand Dagang <span class="text-error">*</span></label>
<input class="h-11 px-3.5 bg-surface rounded-lg text-on-surface font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary/20 shadow-inner" placeholder="Contoh: RM Dendeng Batokok Sutan Rajo" required="" type="text"/>
<span class="font-body-sm text-body-sm text-on-surface-variant">Sesuai plang gerai atau nama yang dikenal wisatawan.</span>
</div>
<div class="flex flex-col gap-1.5">
<label class="font-label-lg text-label-lg text-on-surface">Nama Pemilik / Penanggung Jawab <span class="text-error">*</span></label>
<input class="h-11 px-3.5 bg-surface rounded-lg text-on-surface font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary/20 shadow-inner" placeholder="Nama lengkap sesuai KTP" required="" type="text"/>
<span class="font-body-sm text-body-sm text-on-surface-variant">Untuk verifikasi akun administrasi Pemkot.</span>
</div>
</div>
<div class="grid grid-cols-1 sm:grid-cols-2 gap-space-md">
<div class="flex flex-col gap-1.5">
<label class="font-label-lg text-label-lg text-on-surface">Nomor Induk Kependudukan (NIK) <span class="text-error">*</span></label>
<input class="h-11 px-3.5 bg-surface rounded-lg text-on-surface font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary/20 shadow-inner" placeholder="16 digit NIK pemilik" required="" type="number"/>
</div>
<div class="flex flex-col gap-1.5">
<label class="font-label-lg text-label-lg text-on-surface">Nomor Induk Berusaha (NIB / IUMK)</label>
<input class="h-11 px-3.5 bg-surface rounded-lg text-on-surface font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary/20 shadow-inner" placeholder="Opsional jika sudah memiliki NIB" type="text"/>
</div>
</div>
<!-- KONTAK -->
<div class="grid grid-cols-1 sm:grid-cols-2 gap-space-md">
<div class="flex flex-col gap-1.5">
<label class="font-label-lg text-label-lg text-on-surface">Nomor WhatsApp Aktif <span class="text-error">*</span></label>
<div class="relative">
<span class="absolute left-3 top-2.5 text-on-surface-variant font-label-md text-label-md">+62</span>
<input class="w-full h-11 pl-12 pr-3.5 bg-surface rounded-lg text-on-surface font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary/20 shadow-inner" placeholder="812-3456-7890" required="" type="tel"/>
</div>
<span class="font-body-sm text-body-sm text-on-surface-variant">Untuk notifikasi pesanan masuk &amp; kode verifikasi.</span>
</div>
<div class="flex flex-col gap-1.5">
<label class="font-label-lg text-label-lg text-on-surface">Email Usaha Resmi <span class="text-error">*</span></label>
<input class="h-11 px-3.5 bg-surface rounded-lg text-on-surface font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary/20 shadow-inner" placeholder="usaha@domain.com" required="" type="email"/>
</div>
</div>
<!-- LOKASI & ALAMAT KOTA PADANG -->
<div class="grid grid-cols-1 sm:grid-cols-2 gap-space-md">
<div class="flex flex-col gap-1.5">
<label class="font-label-lg text-label-lg text-on-surface">Kecamatan Operasional <span class="text-error">*</span></label>
<select class="h-11 px-3.5 bg-surface rounded-lg text-on-surface font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary/20 shadow-inner">
<option value="">Pilih Kecamatan di Padang</option>
<option value="padang-barat">Padang Barat</option>
<option value="padang-timur">Padang Timur</option>
<option value="padang-selatan">Padang Selatan</option>
<option value="padang-utara">Padang Utara</option>
<option value="koto-tangah">Koto Tangah</option>
<option value="kuranji">Kuranji</option>
<option value="lubuk-begalung">Lubuk Begalung</option>
<option value="lubuk-kilangan">Lubuk Kilangan</option>
<option value="nanggalo">Nanggalo</option>
<option value="pauh">Pauh</option>
<option value="bungus-teluk-kabung">Bungus Teluk Kabung</option>
</select>
</div>
<div class="flex flex-col gap-1.5">
<label class="font-label-lg text-label-lg text-on-surface">Kelurahan <span class="text-error">*</span></label>
<input class="h-11 px-3.5 bg-surface rounded-lg text-on-surface font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary/20 shadow-inner" placeholder="Nama Kelurahan tempat gerai beroperasi" required="" type="text"/>
</div>
</div>
<div class="flex flex-col gap-1.5">
<label class="font-label-lg text-label-lg text-on-surface">Alamat Lengkap Gerai / Kantor Usaha <span class="text-error">*</span></label>
<textarea class="p-3.5 bg-surface rounded-lg text-on-surface font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary/20 shadow-inner resize-none" placeholder="Jl. Samudera No. 45, RT 02 / RW 04, Dekat Pantai Padang..." required="" rows="2"></textarea>
</div>
<!-- TAUTAN DIGITAL -->
<div class="grid grid-cols-1 sm:grid-cols-2 gap-space-md">
<div class="flex flex-col gap-1.5">
<label class="font-label-lg text-label-lg text-on-surface">Link Google Maps Gerai</label>
<div class="relative">
<span class="material-symbols-outlined absolute left-3 top-2.5 text-on-surface-variant text-[18px]">location_on</span>
<input class="w-full h-11 pl-10 pr-3.5 bg-surface rounded-lg text-on-surface font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary/20 shadow-inner" placeholder="https://maps.app.goo.gl/..." type="url"/>
</div>
</div>
<div class="flex flex-col gap-1.5">
<label class="font-label-lg text-label-lg text-on-surface">Akun Media Sosial Usaha</label>
<div class="relative">
<span class="material-symbols-outlined absolute left-3 top-2.5 text-on-surface-variant text-[18px]">alternate_email</span>
<input class="w-full h-11 pl-10 pr-3.5 bg-surface rounded-lg text-on-surface font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary/20 shadow-inner" placeholder="@instagram_bisnis / TikTok" type="text"/>
</div>
</div>
</div>
<!-- UPLOAD DOKUMEN / FOTO GERAI (DRAG & DROP VISUAL) -->
<div class="flex flex-col gap-1.5">
<label class="font-label-lg text-label-lg text-on-surface">Unggah Foto Gerai / Logo Usaha / Dokumen Legalitas</label>
<div class="p-space-lg bg-surface-container-low rounded-xl text-center flex flex-col items-center justify-center cursor-pointer hover:bg-surface-container transition-all">
<div class="w-12 h-12 rounded-full bg-primary/10 flex items-center justify-center text-primary mb-2">
<span class="material-symbols-outlined text-[24px]">cloud_upload</span>
</div>
<p class="font-title-md text-title-md text-on-surface font-bold">Pilih berkas gambar atau tarik ke area ini</p>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-1">Mendukung format JPG, PNG, atau PDF (Maksimal 10MB)</p>
<div class="mt-space-sm px-4 py-1.5 bg-surface-container-lowest rounded-md text-primary font-label-md text-label-md shadow-sm">
                  Jelajahi File Komputer
                </div>
</div>
</div>
<!-- PERNYATAAN & INTEGRITAS PELAYANAN -->
<div class="bg-surface-container-low p-space-md rounded-lg flex flex-col gap-2">
<label class="flex items-start gap-3 cursor-pointer">
<input class="accent-primary w-5 h-5 mt-0.5" required="" type="checkbox"/>
<span class="font-body-sm text-body-sm text-on-surface leading-snug">
                  Saya menyatakan bahwa seluruh data yang diisikan adalah benar dan bersedia mematuhi <strong>Kode Etik Keramahan &amp; Standar Layanan Bersih Wisatawan Kota Padang (Sapta Pesona Minang)</strong> serta menolak praktik penetapan harga tidak wajar (*pakuak*).
                </span>
</label>
<label class="flex items-start gap-3 cursor-pointer">
<input class="accent-primary w-5 h-5 mt-0.5" required="" type="checkbox"/>
<span class="font-body-sm text-body-sm text-on-surface leading-snug">
                  Saya menyetujui verifikasi lapangan berkala oleh Tim Pengawas Dinas Koperasi UMKM dan Dinas Pariwisata Kota Padang.
                </span>
</label>
</div>
<!-- SUBMIT ACTION -->
<div class="flex flex-col sm:flex-row items-center justify-between gap-space-md pt-space-xs">
<div class="flex items-center gap-2 text-on-surface-variant font-body-sm text-body-sm">
<span class="material-symbols-outlined text-emerald-600 text-[20px]">lock</span>
<span>Data dienkripsi aman di Cloud Pemkot Padang</span>
</div>
<button class="w-full sm:w-auto inline-flex items-center justify-center gap-space-xs bg-primary hover:bg-primary-container text-on-primary px-8 py-3.5 rounded-lg font-label-lg text-label-lg transition-all shadow-md" type="submit">
<span>Kirim Berkas Pendaftaran Kemitraan</span>
<span class="material-symbols-outlined text-[18px]">send</span>
</button>
</div>
</form>
</div>
<!-- RIGHT: SIDEBAR SUPPORT, TESTIMONIALS & FAQ (~35% WIDTH) -->
<div class="lg:col-span-4 flex flex-col gap-space-lg">
<!-- Card 1: Pusat Bantuan & Konsultasi Onboarding MPP -->
<div class="bg-surface-container-lowest p-space-md rounded-xl shadow-sm flex flex-col gap-space-sm">
<div class="flex items-center gap-space-xs text-primary">
<span class="material-symbols-outlined text-[24px]">support_agent</span>
<h4 class="font-title-md text-title-md text-on-surface font-bold">Pusat Konsultasi Onboarding</h4>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant">
              Butuh bantuan mengisi perizinan atau ingin konsultasi tatap muka gratis? Kunjungi loket resmi pendampingan kami:
            </p>
<div class="bg-surface-container-low p-space-sm rounded-lg flex flex-col gap-2">
<div class="flex items-start gap-2">
<span class="material-symbols-outlined text-secondary text-[18px] mt-0.5">location_city</span>
<div>
<p class="font-label-md text-label-md text-on-surface font-bold">Klinik Kemitraan UMKM</p>
<p class="font-body-sm text-body-sm text-on-surface-variant">Mall Pelayanan Publik (MPP) Pasar Raya Blok III Lantai 4, Kota Padang</p>
</div>
</div>
<div class="flex items-center gap-2 pt-1">
<span class="material-symbols-outlined text-secondary text-[18px]">schedule</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Senin – Jumat: 08.30 – 15.30 WIB</span>
</div>
</div>
<a class="inline-flex items-center justify-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white p-2.5 rounded-lg font-label-md text-label-md transition-colors shadow-sm mt-1" href="https://wa.me/628116601122" rel="noopener noreferrer" target="_blank">
<span class="material-symbols-outlined text-[18px]">chat</span>
<span>Hubungi Helpdesk WhatsApp Dinas</span>
</a>
</div>
<!-- Card 2: Testimoni Mitra Sukses -->
<div class="bg-surface-container-lowest p-space-md rounded-xl shadow-sm flex flex-col gap-space-md">
<div class="flex items-center justify-between">
<h4 class="font-title-md text-title-md text-on-surface font-bold">Cerita Sukses Mitra</h4>
<span class="font-label-caps text-label-caps text-secondary font-bold">Testimoni Asli</span>
</div>
<!-- Testimoni 1 -->
<div class="bg-surface-container-low p-space-sm rounded-lg flex flex-col gap-2">
<div class="flex items-center gap-1 text-secondary">
<span class="material-symbols-outlined text-[16px]">star</span>
<span class="material-symbols-outlined text-[16px]">star</span>
<span class="material-symbols-outlined text-[16px]">star</span>
<span class="material-symbols-outlined text-[16px]">star</span>
<span class="material-symbols-outlined text-[16px]">star</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface italic">
                "Sejak terdaftar di RuangPadang, kunjungan wisatawan luar provinsi naik 45% dan reservasi rombongan bus sangat mudah dikelola tanpa miss-komunikasi."
              </p>
<div class="flex items-center gap-space-xs pt-1">
<div class="w-8 h-8 rounded-full bg-primary/20 flex items-center justify-center font-bold text-primary text-xs">SK</div>
<div>
<p class="font-label-md text-label-md text-on-surface font-bold">H. Firdaus Rajo Alam</p>
<p class="font-label-caps text-label-caps text-on-surface-variant">Pemilik RM Silungkang Khatib Sulaiman</p>
</div>
</div>
</div>
<!-- Testimoni 2 -->
<div class="bg-surface-container-low p-space-sm rounded-lg flex flex-col gap-2">
<div class="flex items-center gap-1 text-secondary">
<span class="material-symbols-outlined text-[16px]">star</span>
<span class="material-symbols-outlined text-[16px]">star</span>
<span class="material-symbols-outlined text-[16px]">star</span>
<span class="material-symbols-outlined text-[16px]">star</span>
<span class="material-symbols-outlined text-[16px]">star</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface italic">
                "Tiket digital QR code mempermudah validasi penyeberangan di Dermaga Muaro. Praktis, transparan, dan bebas calo tiket liar."
              </p>
<div class="flex items-center gap-space-xs pt-1">
<div class="w-8 h-8 rounded-full bg-secondary/20 flex items-center justify-center font-bold text-secondary text-xs">BM</div>
<div>
<p class="font-label-md text-label-md text-on-surface font-bold">Kapten Hendra</p>
<p class="font-label-caps text-label-caps text-on-surface-variant">Koperasi Pengelola Boat Wisata Muaro Padang</p>
</div>
</div>
</div>
</div>
<!-- Card 3: Checklist Dokumen & FAQ Ringkas -->
<div class="bg-surface-container-lowest p-space-md rounded-xl shadow-sm flex flex-col gap-space-sm">
<h4 class="font-title-md text-title-md text-on-surface font-bold">Dokumen Persyaratan</h4>
<div class="flex flex-col gap-2 font-body-sm text-body-sm text-on-surface-variant">
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-emerald-600 text-[18px]">check_circle</span>
<span>Foto KTP Pemilik / Penanggung Jawab</span>
</div>
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-emerald-600 text-[18px]">check_circle</span>
<span>NIB atau Surat Keterangan Usaha (SKU) Kelurahan</span>
</div>
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-emerald-600 text-[18px]">check_circle</span>
<span>Foto tempat usaha tampak depan &amp; produk</span>
</div>
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-emerald-600 text-[18px]">check_circle</span>
<span>NPWP Usaha / Perorangan (Bila ada)</span>
</div>
</div>
<!-- Mini FAQ Accordion Items -->
<div class="mt-space-sm pt-space-sm flex flex-col gap-2">
<div class="bg-surface-container-low p-2.5 rounded-lg">
<p class="font-label-md text-label-md text-on-surface font-bold">Apakah ada potongan per transaksi?</p>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-0.5">Tidak ada. RuangPadang 100% didanai APBD Pemkot Padang untuk memajukan perekonomian daerah.</p>
</div>
<div class="bg-surface-container-low p-2.5 rounded-lg">
<p class="font-label-md text-label-md text-on-surface font-bold">Berapa lama proses persetujuan akun?</p>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-0.5">Maksimal 1 x 24 jam hari kerja setelah kelengkapan berkas tervalidasi oleh dinas terkait.</p>
</div>
</div>
</div>
</div>
</div>
</div>
</section>
<!-- SHOWCASE MITRA UNGGULAN MINGGU INI -->
<section class="w-full bg-surface py-space-xl">
<div class="max-w-[1280px] mx-auto px-6 lg:px-margin">
<div class="flex flex-col md:flex-row md:items-end justify-between gap-space-sm mb-space-lg">
<div>
<span class="font-label-caps text-label-caps text-secondary uppercase font-bold tracking-widest">Kolaborasi Berkelanjutan</span>
<h2 class="font-headline-lg text-headline-lg text-on-surface font-bold mt-1">
            Mitra Unggulan Terverifikasi Minggu Ini
          </h2>
</div>
<a class="inline-flex items-center gap-1 font-label-lg text-label-lg text-primary hover:text-primary-container" href="#">
<span>Lihat 1.250+ Direktori Mitra</span>
<span class="material-symbols-outlined text-[18px]">arrow_forward</span>
</a>
</div>
<!-- Partner Logo/Card Showcase Grid -->
<div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-space-md">
<!-- Partner 1 -->
<div class="bg-surface-container-lowest p-space-md rounded-xl shadow-sm flex flex-col items-center text-center gap-2 hover:shadow-md transition-all">
<div class="w-16 h-16 rounded-full bg-primary/10 flex items-center justify-center text-primary font-bold text-lg">
            RMS
          </div>
<p class="font-label-md text-label-md text-on-surface font-bold">RM Selamat</p>
<span class="px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 font-label-caps text-label-caps">Kuliner Pusaka</span>
</div>
<!-- Partner 2 -->
<div class="bg-surface-container-lowest p-space-md rounded-xl shadow-sm flex flex-col items-center text-center gap-2 hover:shadow-md transition-all">
<div class="w-16 h-16 rounded-full bg-secondary/15 flex items-center justify-center text-secondary font-bold text-lg">
            EDG
          </div>
<p class="font-label-md text-label-md text-on-surface font-bold">Es Durian Ganti Nan Jombang</p>
<span class="px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 font-label-caps text-label-caps">Legenda Kuliner</span>
</div>
<!-- Partner 3 -->
<div class="bg-surface-container-lowest p-space-md rounded-xl shadow-sm flex flex-col items-center text-center gap-2 hover:shadow-md transition-all">
<div class="w-16 h-16 rounded-full bg-primary/10 flex items-center justify-center text-primary font-bold text-lg">
            SC
          </div>
<p class="font-label-md text-label-md text-on-surface font-bold">Silungkang Craft</p>
<span class="px-2 py-0.5 rounded-full bg-amber-50 text-amber-700 font-label-caps text-label-caps">Kriya &amp; Tenun</span>
</div>
<!-- Partner 4 -->
<div class="bg-surface-container-lowest p-space-md rounded-xl shadow-sm flex flex-col items-center text-center gap-2 hover:shadow-md transition-all">
<div class="w-16 h-16 rounded-full bg-secondary/15 flex items-center justify-center text-secondary font-bold text-lg">
            PTA
          </div>
<p class="font-label-md text-label-md text-on-surface font-bold">Padang Trail Adventure</p>
<span class="px-2 py-0.5 rounded-full bg-blue-50 text-blue-700 font-label-caps text-label-caps">Wisata Alam</span>
</div>
<!-- Partner 5 -->
<div class="bg-surface-container-lowest p-space-md rounded-xl shadow-sm flex flex-col items-center text-center gap-2 hover:shadow-md transition-all">
<div class="w-16 h-16 rounded-full bg-primary/10 flex items-center justify-center text-primary font-bold text-lg">
            SNJ
          </div>
<p class="font-label-md text-label-md text-on-surface font-bold">Sanggar Nan Jombang</p>
<span class="px-2 py-0.5 rounded-full bg-purple-50 text-purple-700 font-label-caps text-label-caps">Seni Budaya</span>
</div>
<!-- Partner 6 -->
<div class="bg-surface-container-lowest p-space-md rounded-xl shadow-sm flex flex-col items-center text-center gap-2 hover:shadow-md transition-all">
<div class="w-16 h-16 rounded-full bg-secondary/15 flex items-center justify-center text-secondary font-bold text-lg">
            CKH
          </div>
<p class="font-label-md text-label-md text-on-surface font-bold">Kripik Christine Hakim</p>
<span class="px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 font-label-caps text-label-caps">Oleh-Oleh Khas</span>
</div>
</div>
</div>
</section>
<!-- BOTTOM CALL-TO-ACTION FOR EXISTING PARTNERS -->
<section class="w-full bg-primary py-space-xl text-on-primary relative overflow-hidden">
<!-- Decorative background elements -->
<div class="absolute -right-16 -top-16 w-64 h-64 bg-primary-container rounded-full opacity-50 pointer-events-none"></div>
<div class="absolute left-10 -bottom-10 w-48 h-48 bg-secondary/20 rounded-full blur-2xl pointer-events-none"></div>
<div class="max-w-[1280px] mx-auto px-6 lg:px-margin relative z-10 flex flex-col md:flex-row items-center justify-between gap-space-lg">
<div class="flex flex-col gap-space-xs max-w-xl text-center md:text-left">
<span class="font-label-caps text-label-caps text-secondary-fixed uppercase font-bold tracking-wider">Akses Portal Pengelola</span>
<h2 class="font-headline-lg text-headline-lg font-bold text-on-primary">
          Sudah Memiliki Akun Kemitraan?
        </h2>
<p class="font-body-md text-body-md text-primary-fixed leading-relaxed">
          Masuk langsung ke Dasbor Mitra RuangPadang untuk memperbarui ketersediaan meja resto, kuota tiket agenda wisata, memeriksa ulasan wisatawan, dan mencairkan rekap dana harian.
        </p>
</div>
<div class="flex flex-col sm:flex-row items-center gap-space-sm w-full md:w-auto">
<a class="w-full sm:w-auto inline-flex items-center justify-center gap-space-xs bg-secondary text-on-secondary hover:bg-secondary-fixed hover:text-on-secondary-fixed px-6 py-3.5 rounded-lg font-label-lg text-label-lg transition-all shadow-md" href="#">
<span class="material-symbols-outlined text-[20px]">login</span>
<span>Masuk Dashboard Mitra</span>
</a>
<a class="w-full sm:w-auto inline-flex items-center justify-center gap-space-xs bg-primary-container hover:bg-primary text-on-primary px-6 py-3.5 rounded-lg font-label-lg text-label-lg transition-all" href="#formulir-registrasi">
<span class="material-symbols-outlined text-[20px]">person_add</span>
<span>Daftar Usaha Baru</span>
</a>
</div>
</div>
</section>
</div></main>
@endsection
