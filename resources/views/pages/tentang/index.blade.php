@extends('layouts.app')

@section('title', 'Tentang Kami')

@section('content')

{{-- PASTE ISI UTAMA DARI code.html DI SINI --}}
<main class="w-full pt-20 bg-surface min-h-screen"><div class="flex flex-col w-full">
<!-- Top Heritage Glow & Background Motif -->
<div class="relative w-full overflow-hidden">
<!-- Subtle architectural polygon background inspired by Minang Roof Angle -->
<div class="absolute -top-40 right-0 w-[550px] h-[550px] rounded-full bg-primary/5 blur-3xl pointer-events-none"></div>
<div class="absolute top-80 -left-20 w-[420px] h-[420px] rounded-full bg-secondary-container/10 blur-2xl pointer-events-none"></div>
<!-- Section 1: Breadcrumb, Main Title & City Key Stats -->
<section class="max-w-[1280px] mx-auto px-6 lg:px-margin pt-6 lg:pt-10 pb-12">
<!-- Breadcrumb -->
<nav class="flex items-center gap-space-xs text-on-surface-variant font-label-md text-label-md mb-6">
<a class="hover:text-primary transition-colors flex items-center gap-1" data-path="beranda" href="#">
<span class="material-symbols-outlined text-[16px]">home</span>
          Beranda
        </a>
<span class="material-symbols-outlined text-[14px]">chevron_right</span>
<span class="text-on-surface-variant">Pemerintah Kota Padang</span>
<span class="material-symbols-outlined text-[14px]">chevron_right</span>
<span class="text-primary font-bold">Tentang RuangPadang &amp; Kontak Resmi</span>
</nav>
<!-- Badge & Main Heading -->
<div class="max-w-4xl">
<div class="inline-flex items-center gap-space-xs px-3.5 py-1.5 rounded-full bg-primary-fixed text-on-primary-fixed-variant font-label-caps text-label-caps mb-4 tracking-wide">
<span class="material-symbols-outlined text-[14px]">verified</span>
          PORTAL RESMI PEMERINTAH KOTA PADANG &amp; INISIATIF SMART CITY
        </div>
<h1 class="font-headline-xl text-headline-xl text-primary font-bold tracking-tight mb-4">
          Mewujudkan Padang Madani yang Sejahtera, Unggul, dan Berkelanjutan
        </h1>
<p class="font-body-lg text-body-lg text-on-surface-variant leading-relaxed mb-10">
          Mengenal inisiatif <strong class="text-on-surface font-semibold">RuangPadang</strong> sebagai ekosistem digital terpadu ibu kota Sumatera Barat. Platform konvergensi pelayanan publik modern, promosi kekayaan pusaka Minangkabau, kemitraan ekonomi kerakyatan UMKM, serta kanal keterbukaan informasi dan aspirasi warga secara real-time.
        </p>
</div>
<!-- Key City Statistics: 4 Card Grid with Accent Corner Lines -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-space-md">
<!-- Stat 1 -->
<div class="relative bg-surface-container-lowest p-6 rounded-xl shadow-sm hover:shadow-md transition-all">
<div class="absolute top-0 left-6 right-6 h-[3px] bg-primary rounded-full"></div>
<div class="w-10 h-10 rounded-lg bg-surface-container-low flex items-center justify-center text-primary mb-4">
<span class="material-symbols-outlined text-[24px]">groups</span>
</div>
<div class="font-headline-lg text-headline-lg text-on-surface font-extrabold tracking-tight mb-1">
            930.000+
          </div>
<div class="font-title-md text-title-md text-primary font-semibold mb-1">Penduduk Terlayani</div>
<p class="font-body-sm text-body-sm text-on-surface-variant">Tersebar di 11 Kecamatan &amp; 104 Kelurahan administratif Kota Padang.</p>
</div>
<!-- Stat 2 -->
<div class="relative bg-surface-container-lowest p-6 rounded-xl shadow-sm hover:shadow-md transition-all">
<div class="absolute top-0 left-6 right-6 h-[3px] bg-secondary rounded-full"></div>
<div class="w-10 h-10 rounded-lg bg-surface-container-low flex items-center justify-center text-secondary mb-4">
<span class="material-symbols-outlined text-[24px]">history_edu</span>
</div>
<div class="font-headline-lg text-headline-lg text-on-surface font-extrabold tracking-tight mb-1">
            355 Tahun
          </div>
<div class="font-title-md text-title-md text-secondary font-semibold mb-1">Sejarah Kota</div>
<p class="font-body-sm text-body-sm text-on-surface-variant">Berdiri sejak peristiwa perlawanan rakyat 7 Agustus 1669 di Muaro Padang.</p>
</div>
<!-- Stat 3 -->
<div class="relative bg-surface-container-lowest p-6 rounded-xl shadow-sm hover:shadow-md transition-all">
<div class="absolute top-0 left-6 right-6 h-[3px] bg-primary rounded-full"></div>
<div class="w-10 h-10 rounded-lg bg-surface-container-low flex items-center justify-center text-primary mb-4">
<span class="material-symbols-outlined text-[24px]">hub</span>
</div>
<div class="font-headline-lg text-headline-lg text-on-surface font-extrabold tracking-tight mb-1">
            100%
          </div>
<div class="font-title-md text-title-md text-primary font-semibold mb-1">Interkoneksi Sistem</div>
<p class="font-body-sm text-body-sm text-on-surface-variant">Sinkronisasi SP4N-LAPOR, Satu Data Padang, dan Portal RuangPadang.</p>
</div>
<!-- Stat 4 -->
<div class="relative bg-surface-container-lowest p-6 rounded-xl shadow-sm hover:shadow-md transition-all">
<div class="absolute top-0 left-6 right-6 h-[3px] bg-secondary rounded-full"></div>
<div class="w-10 h-10 rounded-lg bg-surface-container-low flex items-center justify-center text-secondary mb-4">
<span class="material-symbols-outlined text-[24px]">stars</span>
</div>
<div class="font-headline-lg text-headline-lg text-on-surface font-extrabold tracking-tight mb-1">
            Indeks 3.82
          </div>
<div class="font-title-md text-title-md text-secondary font-semibold mb-1">Predikat Sangat Baik</div>
<p class="font-body-sm text-body-sm text-on-surface-variant">Sistem Pemerintahan Berbasis Elektronik (SPBE) Kementerian PAN-RB.</p>
</div>
</div>
</section>
<!-- Section 2: Visi, Misi & Falsafah Minangkabau -->
<section class="w-full bg-surface-container-low py-16">
<div class="max-w-[1280px] mx-auto px-6 lg:px-margin">
<!-- Philosophical Anchor Card -->
<div class="relative bg-surface-container-lowest rounded-2xl p-8 lg:p-10 shadow-sm mb-12 overflow-hidden">
<div class="absolute -right-10 -bottom-10 opacity-5 pointer-events-none text-primary">
<span class="material-symbols-outlined text-[260px]">mosque</span>
</div>
<div class="max-w-3xl">
<div class="flex items-center gap-2 mb-3">
<span class="material-symbols-outlined text-secondary text-[20px]">auto_awesome</span>
<span class="font-label-caps text-label-caps text-secondary uppercase tracking-widest">Falsafah Luhur Minangkabau</span>
</div>
<h2 class="font-headline-lg text-headline-lg text-primary font-bold mb-3">
              "Adat Basandi Syarak, Syarak Basandi Kitabullah"
            </h2>
<p class="font-body-md text-body-md text-on-surface-variant leading-relaxed">
              Pembangunan Kota Padang berlandaskan keselarasan antara adat istiadat leluhur yang santun, nilai keagamaan yang universal, serta kemajuan teknologi perkotaan. RuangPadang menghadirkan ruang publik digital yang memanusiakan warga dan memuliakan kebudayaan.
            </p>
</div>
<!-- Vision Statement Pill -->
<div class="mt-8 p-6 bg-surface-container-low rounded-xl">
<div class="flex items-start gap-4">
<div class="p-3 bg-primary text-on-primary rounded-lg shrink-0">
<span class="material-symbols-outlined text-[24px]">flag</span>
</div>
<div>
<span class="font-label-caps text-label-caps text-primary tracking-wider uppercase font-bold">Visi Kota Padang 2024 – 2029</span>
<p class="font-headline-sm text-headline-sm text-on-surface font-bold mt-1">
                  "Mewujudkan Kota Padang Sebagai Kota Pendidikan, Perdagangan, dan Pariwisata yang Maju, Berdaya Saing, Religius, dan Berbudaya"
                </p>
</div>
</div>
</div>
</div>
<!-- 4 Strategic Pillars -->
<div class="mb-6">
<div class="flex items-center gap-2 mb-2">
<span class="material-symbols-outlined text-primary text-[18px]">account_tree</span>
<h3 class="font-title-md text-title-md text-on-surface font-bold">4 Pilar Misi Strategis</h3>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant">Arah pembangunan prioritas dalam melayani warga dan menggerakkan potensi Ranah Minang.</p>
</div>
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-space-md">
<!-- Misi 1 -->
<div class="bg-surface-container-lowest p-6 rounded-xl shadow-sm flex flex-col justify-between hover:translate-y-[-2px] transition-transform">
<div>
<div class="w-12 h-12 rounded-xl bg-primary-fixed flex items-center justify-center text-primary mb-5">
<span class="material-symbols-outlined text-[28px]">devices</span>
</div>
<div class="font-label-caps text-label-caps text-primary font-bold mb-1">PILAR 01</div>
<h4 class="font-title-md text-title-md text-on-surface font-bold mb-2">Smart Governance &amp; Transparansi</h4>
<p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed">
                Penyelenggaraan birokrasi digital yang akuntabel, bebas hambatan, transparan, dan tanggap terhadap setiap pengaduan warga.
              </p>
</div>
<div class="mt-6 pt-4 flex items-center gap-1 text-primary font-label-md text-label-md">
<span>Integrasi Digital</span>
<span class="material-symbols-outlined text-[16px]">arrow_forward</span>
</div>
</div>
<!-- Misi 2 -->
<div class="bg-surface-container-lowest p-6 rounded-xl shadow-sm flex flex-col justify-between hover:translate-y-[-2px] transition-transform">
<div>
<div class="w-12 h-12 rounded-xl bg-secondary-fixed flex items-center justify-center text-secondary mb-5">
<span class="material-symbols-outlined text-[28px]">kayaking</span>
</div>
<div class="font-label-caps text-label-caps text-secondary font-bold mb-1">PILAR 02</div>
<h4 class="font-title-md text-title-md text-on-surface font-bold mb-2">Pariwisata Bahari &amp; Budaya</h4>
<p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed">
                Optimalisasi pesisir Pantai Padang, gugusan pulau Mandeh terdekat, Kota Tua Padang, dan pelestarian cagar budaya pusaka.
              </p>
</div>
<div class="mt-6 pt-4 flex items-center gap-1 text-secondary font-label-md text-label-md">
<span>Pesona Ranah Minang</span>
<span class="material-symbols-outlined text-[16px]">arrow_forward</span>
</div>
</div>
<!-- Misi 3 -->
<div class="bg-surface-container-lowest p-6 rounded-xl shadow-sm flex flex-col justify-between hover:translate-y-[-2px] transition-transform">
<div>
<div class="w-12 h-12 rounded-xl bg-primary-fixed flex items-center justify-center text-primary mb-5">
<span class="material-symbols-outlined text-[28px]">storefront</span>
</div>
<div class="font-label-caps text-label-caps text-primary font-bold mb-1">PILAR 03</div>
<h4 class="font-title-md text-title-md text-on-surface font-bold mb-2">UMKM &amp; Gastronomi Halal</h4>
<p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed">
                Peningkatan daya saing sentra rendang, kuliner khas Minangkabau, dan pengrajin lokal melalui digitalisasi pasar dan sertifikasi.
              </p>
</div>
<div class="mt-6 pt-4 flex items-center gap-1 text-primary font-label-md text-label-md">
<span>Ekonomi Berkelanjutan</span>
<span class="material-symbols-outlined text-[16px]">arrow_forward</span>
</div>
</div>
<!-- Misi 4 -->
<div class="bg-surface-container-lowest p-6 rounded-xl shadow-sm flex flex-col justify-between hover:translate-y-[-2px] transition-transform">
<div>
<div class="w-12 h-12 rounded-xl bg-secondary-fixed flex items-center justify-center text-secondary mb-5">
<span class="material-symbols-outlined text-[28px]">shield</span>
</div>
<div class="font-label-caps text-label-caps text-secondary font-bold mb-1">PILAR 04</div>
<h4 class="font-title-md text-title-md text-on-surface font-bold mb-2">Kota Tangguh Bencana</h4>
<p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed">
                Penguatan infrastruktur mitigasi gempa &amp; tsunami, jalur evakuasi cerdas, ketahanan iklim pesisir, dan tata ruang humanis.
              </p>
</div>
<div class="mt-6 pt-4 flex items-center gap-1 text-secondary font-label-md text-label-md">
<span>Resiliensi Pesisir</span>
<span class="material-symbols-outlined text-[16px]">arrow_forward</span>
</div>
</div>
</div>
</div>
</section>
<!-- Section 3: Leadership / Pimpinan Daerah -->
<section class="max-w-[1280px] mx-auto px-6 lg:px-margin py-16">
<div class="text-center max-w-2xl mx-auto mb-12">
<div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-surface-container-high text-on-surface-variant font-label-caps text-label-caps mb-3">
<span class="material-symbols-outlined text-[14px]">account_balance</span>
          PIMPINAN PEMERINTAH KOTA PADANG
        </div>
<h2 class="font-headline-lg text-headline-lg text-on-surface font-bold">
          Melayani dengan Hati, Merawat Tradisi
        </h2>
<p class="font-body-md text-body-md text-on-surface-variant mt-2">
          Komitmen jajaran kepemimpinan Balai Kota Padang dalam mewujudkan tata kelola prima bagi warga lokal maupun masyarakat perantau.
        </p>
</div>
<div class="grid grid-cols-1 md:grid-cols-3 gap-space-lg">
<!-- Walikota Card -->
<div class="bg-surface-container-lowest rounded-2xl overflow-hidden shadow-sm hover:shadow-md transition-shadow flex flex-col">
<div class="h-80 w-full relative overflow-hidden bg-surface-container">
<img class="w-full h-full object-cover object-top" data-alt="Official formal studio portrait of the Mayor of Padang wearing Indonesian formal civilian government ceremonial uniform with gold embroidery and black Minangkabau velvet peci cap, confident welcoming expression, neutral warm studio lighting with deep maroon backdrop" src="https://lh3.googleusercontent.com/aida-public/AB6AXuC4Xw3jTvcNvGyRS8cYw41O9hrFfdVpL6rbIsQOwb7ZwT53zZ5ZniF4C4IA4O5VPPNga8SF8HEMv_DMnS9K6lmNUE3cRwkm5VQLr9JxW8k9ObbLGELq7tOOrRtIVaJMAJtwdH-7vIFw0WdRwAbB1QkMbuKhoiuPkhM82VVvLJIwlohhr26j72rygXZI6rTzpFAkh0AYEpu47kU4ZepxKJfc5yQeRiRJ-QYvOfO7iAfS7sO7bFq2uVHDTg"/>
<div class="absolute top-4 left-4 bg-primary text-on-primary font-label-caps text-label-caps px-3 py-1 rounded-full shadow">
              KEPALA DAERAH
            </div>
</div>
<div class="p-6 flex-1 flex flex-col justify-between">
<div>
<h3 class="font-headline-sm text-headline-sm text-on-surface font-bold">H. Hendri Septa, B.Bus. (Acc.), M.I.B.</h3>
<p class="font-label-lg text-label-lg text-primary font-semibold mt-0.5 mb-4">Walikota Padang</p>
<blockquote class="font-body-sm text-body-sm text-on-surface-variant italic relative pl-4 border-l-2 border-primary leading-relaxed">
                "Padang bukan sekadar pusat administrasi, melainkan rumah gadang besar bagi seluruh anak nagari. Melalui RuangPadang, kami pastikan pelayanan hadir hingga ke depan pintu rumah bapak ibu sekalian."
              </blockquote>
</div>
<div class="mt-6 pt-4 flex items-center justify-between text-on-surface-variant font-body-sm text-body-sm">
<span class="flex items-center gap-1"><span class="material-symbols-outlined text-[16px] text-secondary">verified_user</span> Terpilih</span>
<span class="text-on-surface-variant">Periode Pelayanan Aktif</span>
</div>
</div>
</div>
<!-- Wakil Walikota Card -->
<div class="bg-surface-container-lowest rounded-2xl overflow-hidden shadow-sm hover:shadow-md transition-shadow flex flex-col">
<div class="h-80 w-full relative overflow-hidden bg-surface-container">
<img class="w-full h-full object-cover object-top" data-alt="Formal executive portrait of the Vice Mayor of Padang wearing formal Indonesian civil suit with songket Minang patterned tie and dark peci cap, warm intelligent expression, clean modern official government setting with Indonesian flag in background" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDIkeij5O90iWSPzYRk-Bw-R_qY_3H7MhUU0BEKFGIQZSYiarNuHQVtl9aIaJCNGR3PNsIO8HchTB3TR817WLuImZqtUJ3zmUDFqm7deo-O07MmAlgm70fpQqhc3P-7t6ILNEumJJ1JS2irVp9ZJdXL-G4xcEh3BWj2jnapbIAPWUnNwyTEQaIShkcmI7a8e8xaTZi-hJq7eN0N0lTHRSlANwrVoaV73Vy2sX7_ByeblV0jgBDaTQKyjw"/>
<div class="absolute top-4 left-4 bg-secondary text-on-secondary font-label-caps text-label-caps px-3 py-1 rounded-full shadow">
              WAKIL KEPALA DAERAH
            </div>
</div>
<div class="p-6 flex-1 flex flex-col justify-between">
<div>
<h3 class="font-headline-sm text-headline-sm text-on-surface font-bold">Drs. H. Ekos Albar, S.E., M.M.</h3>
<p class="font-label-lg text-label-lg text-secondary font-semibold mt-0.5 mb-4">Wakil Walikota Padang</p>
<blockquote class="font-body-sm text-body-sm text-on-surface-variant italic relative pl-4 border-l-2 border-secondary leading-relaxed">
                "Penguatan ekonomi digital berbasis UMKM kuliner dan pariwisata bahari adalah kunci kemandirian. Kami mengajak generasi muda Minang terus berkarya mengangkat marwah kota."
              </blockquote>
</div>
<div class="mt-6 pt-4 flex items-center justify-between text-on-surface-variant font-body-sm text-body-sm">
<span class="flex items-center gap-1"><span class="material-symbols-outlined text-[16px] text-secondary">handshake</span> Sinergi</span>
<span class="text-on-surface-variant">Pemberdayaan Ekonomi</span>
</div>
</div>
</div>
<!-- Sekda Card -->
<div class="bg-surface-container-lowest rounded-2xl overflow-hidden shadow-sm hover:shadow-md transition-shadow flex flex-col">
<div class="h-80 w-full relative overflow-hidden bg-surface-container">
<img class="w-full h-full object-cover object-top" data-alt="Official corporate portrait of the Regional Secretary of Padang city in standard khaki Indonesian civil servant uniform KORPRI with lapel pins, poised administrative composure, bright professional office backdrop with bookshelf" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBMw3ognOlRGw9PwC5p0sWIrEKcBWHnUGWWHyZ0vRm5YYUuzj9BJUuBOUaP81QCuYnPCJAIUnwdM0x9s0dCMWX2J4QW5qoEzXa1082KG76KUHxOYIzbOWEkq4c4V50EPBpneC6RZ28e3GuR3UYpuCl6pPwWDkicsqa_gWUWMBGqkT1E2pHOWkJwHT69EEfxmYmHOTFPc2sD1llbgAy2QEqfvD0lhSZmAcOHAM1zvo9pKMqE5owBhsUfjA"/>
<div class="absolute top-4 left-4 bg-tertiary text-on-tertiary font-label-caps text-label-caps px-3 py-1 rounded-full shadow">
              ADMINISTRATOR TERTINGGI ASN
            </div>
</div>
<div class="p-6 flex-1 flex flex-col justify-between">
<div>
<h3 class="font-headline-sm text-headline-sm text-on-surface font-bold">Dr. Andree Algamar, S.STP., M.Si., M.Han.</h3>
<p class="font-label-lg text-label-lg text-tertiary font-semibold mt-0.5 mb-4">Sekretaris Daerah Kota Padang</p>
<blockquote class="font-body-sm text-body-sm text-on-surface-variant italic relative pl-4 border-l-2 border-tertiary leading-relaxed">
                "Disiplin birokrasi, interoperabilitas data antar OPD, dan kecepatan menanggapi aduan warga adalah standar kerja tanpa kompromi bagi seluruh aparatur sipil Pemkot Padang."
              </blockquote>
</div>
<div class="mt-6 pt-4 flex items-center justify-between text-on-surface-variant font-body-sm text-body-sm">
<span class="flex items-center gap-1"><span class="material-symbols-outlined text-[16px] text-primary">task_alt</span> Koordinasi</span>
<span class="text-on-surface-variant">Tata Kelola Pemerintahan</span>
</div>
</div>
</div>
</div>
</section>
<!-- Section 4: 2-Column Directory & Official Contact Form -->
<section class="w-full bg-surface-container-low py-16">
<div class="max-w-[1280px] mx-auto px-6 lg:px-margin">
<!-- Section Title -->
<div class="mb-10">
<div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-primary-fixed text-on-primary-fixed-variant font-label-caps text-label-caps mb-2">
<span class="material-symbols-outlined text-[14px]">contact_support</span>
            HUBUNGI PEMERINTAH KOTA
          </div>
<h2 class="font-headline-lg text-headline-lg text-on-surface font-bold">Kanal Komunikasi &amp; Permohonan Resmi</h2>
<p class="font-body-md text-body-md text-on-surface-variant">Sampaikan surat resmi, kerja sama kemitraan, pertanyaan masyarakat, ataupun audiensi publik langsung ke sekretariat Pemkot Padang.</p>
</div>
<div class="grid grid-cols-1 lg:grid-cols-12 gap-space-lg">
<!-- LEFT COLUMN: Contact & Audiensi Form (7 cols) -->
<div class="lg:col-span-7 bg-surface-container-lowest p-8 lg:p-10 rounded-2xl shadow-sm">
<div class="flex items-center justify-between pb-6 mb-6 bg-surface-container-lowest">
<div>
<h3 class="font-title-md text-title-md text-on-surface font-bold">Formulir Pesan &amp; Audiensi Terpadu</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">Setiap permohonan diverifikasi langsung oleh Bagian Protokol &amp; Komunikasi Pimpinan.</p>
</div>
<div class="hidden sm:flex items-center gap-1 px-3 py-1 rounded bg-surface-container text-primary font-label-caps text-label-caps">
<span class="material-symbols-outlined text-[14px]">timer</span> SLA 2x24 JAM
              </div>
</div>
<form class="flex flex-col gap-5" id="contactPemkotForm" onsubmit="event.preventDefault(); showFormSuccess();">
<!-- Jenis Pesan -->
<div class="flex flex-col gap-1.5">
<label class="font-label-lg text-label-lg text-on-surface font-medium" for="messageType">Jenis Pesan / Layanan <span class="text-error">*</span></label>
<div class="relative">
<select class="w-full h-11 px-4 pr-10 rounded-lg bg-surface-container-lowest text-on-surface font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary/20 appearance-none" id="messageType" required="">
<option value="">-- Pilih Klasifikasi Pesan --</option>
<option value="pertanyaan">Pertanyaan Umum &amp; Informasi Kota</option>
<option value="kemitraan">Penawaran Kerja Sama &amp; Kemitraan Strategis</option>
<option value="audiensi">Permohonan Audiensi dengan Pimpinan Daerah</option>
<option value="pariwisata">Informasi Pariwisata, Event, &amp; Promosi Daerah</option>
<option value="pengaduan">Pengaduan Khusus / Klarifikasi Pelayanan</option>
</select>
<span class="material-symbols-outlined absolute right-3 top-2.5 text-on-surface-variant pointer-events-none">expand_more</span>
</div>
</div>
<!-- Row: Nama & Instansi -->
<div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
<div class="flex flex-col gap-1.5">
<label class="font-label-lg text-label-lg text-on-surface font-medium" for="fullName">Nama Lengkap Pemohon <span class="text-error">*</span></label>
<input class="w-full h-11 px-4 rounded-lg bg-surface-container-lowest text-on-surface font-body-md text-body-md placeholder:text-outline focus:outline-none focus:ring-2 focus:ring-primary/20" id="fullName" placeholder="Contoh: Rahmat Hidayat, S.T." required="" type="text"/>
</div>
<div class="flex flex-col gap-1.5">
<label class="font-label-lg text-label-lg text-on-surface font-medium" for="agency">Asal Instansi / Komunitas / Warga <span class="text-error">*</span></label>
<input class="w-full h-11 px-4 rounded-lg bg-surface-container-lowest text-on-surface font-body-md text-body-md placeholder:text-outline focus:outline-none focus:ring-2 focus:ring-primary/20" id="agency" placeholder="Contoh: Ikatan Alumni / PT Unggul / Warga Kuranji" required="" type="text"/>
</div>
</div>
<!-- Row: Email & WhatsApp -->
<div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
<div class="flex flex-col gap-1.5">
<label class="font-label-lg text-label-lg text-on-surface font-medium" for="email">Alamat Email Resmi <span class="text-error">*</span></label>
<input class="w-full h-11 px-4 rounded-lg bg-surface-container-lowest text-on-surface font-body-md text-body-md placeholder:text-outline focus:outline-none focus:ring-2 focus:ring-primary/20" id="email" placeholder="nama@domain.com" required="" type="email"/>
</div>
<div class="flex flex-col gap-1.5">
<label class="font-label-lg text-label-lg text-on-surface font-medium" for="phone">Nomor WhatsApp Aktif <span class="text-error">*</span></label>
<input class="w-full h-11 px-4 rounded-lg bg-surface-container-lowest text-on-surface font-body-md text-body-md placeholder:text-outline focus:outline-none focus:ring-2 focus:ring-primary/20" id="phone" placeholder="0812-XXXX-XXXX" required="" type="tel"/>
</div>
</div>
<!-- Subjek Pesan -->
<div class="flex flex-col gap-1.5">
<label class="font-label-lg text-label-lg text-on-surface font-medium" for="subject">Subjek / Perihal Surat <span class="text-error">*</span></label>
<input class="w-full h-11 px-4 rounded-lg bg-surface-container-lowest text-on-surface font-body-md text-body-md placeholder:text-outline focus:outline-none focus:ring-2 focus:ring-primary/20" id="subject" placeholder="Ringkasan maksud permohonan atau pertanyaan Anda" required="" type="text"/>
</div>
<!-- Pesan Lengkap -->
<div class="flex flex-col gap-1.5">
<label class="font-label-lg text-label-lg text-on-surface font-medium" for="messageContent">Isi Lengkap Pesan &amp; Lampiran Detail <span class="text-error">*</span></label>
<textarea class="w-full p-4 rounded-lg bg-surface-container-lowest text-on-surface font-body-md text-body-md placeholder:text-outline focus:outline-none focus:ring-2 focus:ring-primary/20" id="messageContent" placeholder="Jelaskan secara rinci latar belakang, tanggal yang diajukan (apabila audiensi), dan kontak narahubung utama..." required="" rows="4"></textarea>
</div>
<!-- Consent & SLA info -->
<div class="flex items-start gap-3 pt-2">
<input class="mt-1 w-4 h-4 rounded text-primary focus:ring-primary" id="consent" required="" type="checkbox"/>
<label class="font-body-sm text-body-sm text-on-surface-variant" for="consent">
                  Saya menyatakan bahwa data yang saya kirimkan adalah valid dan bersedia menerima tanggapan resmi dari Pemerintah Kota Padang dalam kurun waktu maksimal <strong>2x24 jam kerja</strong> via email atau WhatsApp resmi.
                </label>
</div>
<!-- Submit button -->
<div class="pt-3">
<button class="w-full sm:w-auto inline-flex items-center justify-center gap-2 bg-primary-container text-on-primary hover:bg-primary px-8 py-3.5 rounded-lg font-label-lg text-label-lg transition-all shadow-sm" type="submit">
<span class="material-symbols-outlined text-[20px]">send</span>
                  Kirimkan Pesan ke Pemkot Padang
                </button>
</div>
<div class="hidden p-4 rounded-lg bg-surface-container text-primary font-body-sm text-body-sm items-center gap-2" id="formSuccessToast">
<span class="material-symbols-outlined text-primary">check_circle</span>
                Pesan Anda berhasil diteruskan ke Bagian Tata Usaha Pimpinan Pemkot Padang. ID Registrasi Tiket: #PDG-2025-0891.
              </div>
</form>
</div>
<!-- RIGHT COLUMN: Emergency Callout & Central Office (5 cols) -->
<div class="lg:col-span-5 flex flex-col gap-6">
<!-- Urgent Hotline Banner (Padang Siaga 112) -->
<div class="relative overflow-hidden bg-primary text-on-primary p-7 rounded-2xl shadow-md">
<div class="absolute -right-8 -bottom-8 opacity-15 pointer-events-none">
<span class="material-symbols-outlined text-[160px]">emergency</span>
</div>
<div class="flex items-center gap-2 mb-2">
<span class="inline-block w-2.5 h-2.5 rounded-full bg-secondary-container animate-pulse"></span>
<span class="font-label-caps text-label-caps text-secondary-fixed tracking-widest uppercase">Layanan Darurat Terpadu 24 Jam</span>
</div>
<h3 class="font-headline-lg text-headline-lg font-extrabold mb-1 tracking-tight">PADANG SIAGA 112</h3>
<p class="font-body-sm text-body-sm text-on-primary/90 mb-5 leading-relaxed">
                Bebas pulsa dari semua operator. Penanganan darurat ambulans, kecelakaan lalu lintas, kebakaran, bencana banjir/longsor pesisir, dan gangguan ketertiban umum.
              </p>
<div class="flex items-center gap-3">
<a class="inline-flex items-center gap-2 bg-secondary-container text-on-secondary-container hover:bg-secondary-fixed px-5 py-2.5 rounded-lg font-label-lg text-label-lg font-bold transition-colors" href="tel:112">
<span class="material-symbols-outlined text-[20px]">call</span>
                  Panggil 112 Sekarang
                </a>
<span class="font-label-md text-label-md text-on-primary/80">Gratis • Bebas Pulsa</span>
</div>
</div>
<!-- Central City Hall Office Card -->
<div class="bg-surface-container-lowest p-7 rounded-2xl shadow-sm flex flex-col gap-5">
<div class="flex items-center gap-3">
<div class="w-12 h-12 rounded-xl bg-surface-container flex items-center justify-center text-primary shrink-0">
<span class="material-symbols-outlined text-[28px]">apartment</span>
</div>
<div>
<h3 class="font-title-md text-title-md text-on-surface font-bold">Balai Kota Padang (Aie Pacah)</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">Kompleks Pusat Pemerintahan Kota Padang</p>
</div>
</div>
<!-- Address & Office Specs -->
<div class="flex flex-col gap-3.5 font-body-sm text-body-sm text-on-surface-variant pt-2">
<div class="flex items-start gap-3">
<span class="material-symbols-outlined text-primary text-[20px] shrink-0 mt-0.5">location_on</span>
<span>Jl. Bagindo Aziz Chan No. 1, Aie Pacah, Kec. Koto Tangah, Kota Padang, Sumatera Barat 25176</span>
</div>
<div class="flex items-start gap-3">
<span class="material-symbols-outlined text-primary text-[20px] shrink-0 mt-0.5">schedule</span>
<div>
<p class="font-bold text-on-surface">Jam Pelayanan Kantor:</p>
<p>Senin – Kamis : 07.30 – 16.00 WIB</p>
<p>Jumat : 07.30 – 16.30 WIB (Istirahat Shalat Jumat: 11.45 - 13.30)</p>
</div>
</div>
<div class="flex items-center gap-3">
<span class="material-symbols-outlined text-primary text-[20px] shrink-0">call</span>
<span>(0751) 4640800 / Faks: (0751) 4640801</span>
</div>
<div class="flex items-center gap-3">
<span class="material-symbols-outlined text-primary text-[20px] shrink-0">mail</span>
<a class="text-primary hover:underline" href="mailto:info@padang.go.id">info@padang.go.id / sekda@padang.go.id</a>
</div>
</div>
<!-- Interactive Visual Location Card -->
<div class="pt-2">
<div class="w-full h-44 rounded-xl bg-cover bg-center relative overflow-hidden flex flex-col justify-end p-4 shadow-inner" data-location="Balai Kota Padang Aie Pacah" style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuCCb_cgw9SKDhXrvrw2oBCHZ2_bqTNSHdzBmordrTgv0qiylsWf9a4wOK-UJkqatx4S0tuPwYAaGchRlZzydDkUL9BQRzN71YHyb_H2GkDNbHcVcfqHRsWCgzqCj54whLMkwePmandxIaWqwYW9w8Mkn5JhV_PHVZC_6SbAuTlCNA1NSsCu45__7SSawR7o9d0a3XrvLS7TzR2TPk3L6Z-j7lqPZhEEWW8l_cbcSGLiOn3xNqg2NrYaIg')">
<div class="absolute inset-0 bg-gradient-to-t from-inverse-surface/85 via-inverse-surface/30 to-transparent"></div>
<div class="relative z-10 text-inverse-on-surface">
<span class="font-label-caps text-label-caps bg-primary px-2.5 py-0.5 rounded text-on-primary">Titik Koordinat Resmi</span>
<p class="font-title-md text-title-md font-bold text-on-primary mt-1">Kompleks Perkantoran Aie Pacah</p>
</div>
</div>
<div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3 mt-3">
<div class="flex items-center gap-1.5 text-on-surface-variant font-body-sm text-body-sm">
<span class="material-symbols-outlined text-[18px] text-secondary">directions_bus</span>
<span>Trans Padang Koridor 4 (Pasa Raya - Kampus Unand / Aie Pacah)</span>
</div>
<a class="inline-flex items-center justify-center gap-1.5 px-3.5 py-2 rounded-lg bg-surface-container font-label-md text-label-md text-on-surface hover:bg-surface-container-high transition-colors" href="https://maps.google.com/?q=Balai+Kota+Padang+Aie+Pacah" rel="noopener noreferrer" target="_blank">
<span>Google Maps</span>
<span class="material-symbols-outlined text-[16px]">open_in_new</span>
</a>
</div>
</div>
</div>
</div>
</div>
</div>
</section>
<!-- Section 5: Direktori Dinas & Organisasi Perangkat Daerah (OPD) -->
<section class="max-w-[1280px] mx-auto px-6 lg:px-margin py-16">
<div class="flex flex-col md:flex-row md:items-end justify-between mb-8 gap-4">
<div>
<div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-surface-container-high text-on-surface-variant font-label-caps text-label-caps mb-2">
<span class="material-symbols-outlined text-[14px]">corporate_fare</span>
            DIREKTORI PERANGKAT DAERAH KOTA
          </div>
<h2 class="font-headline-lg text-headline-lg text-on-surface font-bold">Lembaga &amp; Dinas Teknis Utama</h2>
<p class="font-body-md text-body-md text-on-surface-variant">Hubungi secara langsung kantor instansi terkait kebutuhan perizinan, pariwisata, fasilitas umum, dan kebencanaan.</p>
</div>
<!-- OPD Filter Chips -->
<div class="flex flex-wrap items-center gap-2" id="opdFilterContainer">
<button class="opd-filter-btn px-4 py-1.5 rounded-full font-label-md text-label-md bg-primary text-on-primary transition-all" onclick="filterOPD('all')" type="button">Semua OPD</button>
<button class="opd-filter-btn px-4 py-1.5 rounded-full font-label-md text-label-md bg-surface-container-lowest text-on-surface-variant hover:bg-surface-container transition-all" onclick="filterOPD('pelayanan')" type="button">Perizinan</button>
<button class="opd-filter-btn px-4 py-1.5 rounded-full font-label-md text-label-md bg-surface-container-lowest text-on-surface-variant hover:bg-surface-container transition-all" onclick="filterOPD('wisata')" type="button">Pariwisata &amp; Budaya</button>
<button class="opd-filter-btn px-4 py-1.5 rounded-full font-label-md text-label-md bg-surface-container-lowest text-on-surface-variant hover:bg-surface-container transition-all" onclick="filterOPD('infrastruktur')" type="button">Infrastruktur</button>
<button class="opd-filter-btn px-4 py-1.5 rounded-full font-label-md text-label-md bg-surface-container-lowest text-on-surface-variant hover:bg-surface-container transition-all" onclick="filterOPD('bencana')" type="button">Mitigasi &amp; UMKM</button>
</div>
</div>
<!-- OPD Cards Grid -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-space-md" id="opdGrid">
<!-- Diskominfo -->
<div class="opd-card bg-surface-container-lowest p-6 rounded-xl shadow-sm hover:shadow-md transition-all flex flex-col justify-between" data-category="pelayanan">
<div>
<div class="flex items-start justify-between gap-3 mb-4">
<div class="w-11 h-11 rounded-lg bg-surface-container flex items-center justify-center text-primary">
<span class="material-symbols-outlined text-[24px]">terminal</span>
</div>
<span class="px-2.5 py-1 rounded-full bg-surface-container font-label-caps text-label-caps text-primary font-semibold">Pengelola RuangPadang</span>
</div>
<h3 class="font-title-md text-title-md text-on-surface font-bold mb-1">Dinas Komunikasi dan Informatika (Diskominfo)</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant mb-4">Penyelenggara infrastruktur Smart City, Satu Data Padang, pengaduan terintegrasi, dan keamanan siber daerah.</p>
<div class="space-y-1.5 font-body-sm text-body-sm text-on-surface-variant">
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
<div class="mt-6 pt-4 flex items-center justify-between font-label-md text-label-md">
<span class="flex items-center gap-1 text-primary"><span class="w-2 h-2 rounded-full bg-primary"></span> Layanan Online Aktif</span>
<a class="text-primary hover:underline flex items-center gap-1" href="https://diskominfo.padang.go.id" target="_blank">Website OPD <span class="material-symbols-outlined text-[14px]">arrow_forward</span></a>
</div>
</div>
<!-- Dinas Pariwisata -->
<div class="opd-card bg-surface-container-lowest p-6 rounded-xl shadow-sm hover:shadow-md transition-all flex flex-col justify-between" data-category="wisata">
<div>
<div class="flex items-start justify-between gap-3 mb-4">
<div class="w-11 h-11 rounded-lg bg-surface-container flex items-center justify-center text-secondary">
<span class="material-symbols-outlined text-[24px]">theater_comedy</span>
</div>
<span class="px-2.5 py-1 rounded-full bg-surface-container font-label-caps text-label-caps text-secondary font-semibold">Pariwisata &amp; Seni</span>
</div>
<h3 class="font-title-md text-title-md text-on-surface font-bold mb-1">Dinas Pariwisata Kota Padang</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant mb-4">Pengembangan destinasi wisata bahari, pembinaan sanggar seni Minang, kalender event festival, dan duta wisata Uda Uni.</p>
<div class="space-y-1.5 font-body-sm text-body-sm text-on-surface-variant">
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-[16px] text-secondary">pin_drop</span>
<span>Jl. Samudera No. 1, Pantai Padang, Padang Barat</span>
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
<div class="mt-6 pt-4 flex items-center justify-between font-label-md text-label-md">
<span class="flex items-center gap-1 text-primary"><span class="w-2 h-2 rounded-full bg-primary"></span> Pusat Tourist Info Aktif</span>
<a class="text-primary hover:underline flex items-center gap-1" href="https://pariwisata.padang.go.id" target="_blank">Website OPD <span class="material-symbols-outlined text-[14px]">arrow_forward</span></a>
</div>
</div>
<!-- DPMPTSP -->
<div class="opd-card bg-surface-container-lowest p-6 rounded-xl shadow-sm hover:shadow-md transition-all flex flex-col justify-between" data-category="pelayanan">
<div>
<div class="flex items-start justify-between gap-3 mb-4">
<div class="w-11 h-11 rounded-lg bg-surface-container flex items-center justify-center text-primary">
<span class="material-symbols-outlined text-[24px]">assignment_turned_in</span>
</div>
<span class="px-2.5 py-1 rounded-full bg-surface-container font-label-caps text-label-caps text-primary font-semibold">Mall Pelayanan Publik</span>
</div>
<h3 class="font-title-md text-title-md text-on-surface font-bold mb-1">Dinas PMPTSP (Perizinan Satu Pintu)</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant mb-4">Penyelenggaraan izin usaha, persetujuan bangunan gedung (PBG), pendaftaran NIB, dan fasilitasi investasi penanaman modal.</p>
<div class="space-y-1.5 font-body-sm text-body-sm text-on-surface-variant">
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-[16px] text-primary">pin_drop</span>
<span>Mall Pelayanan Publik (MPP) Pasar Raya Blok III Lt. 4</span>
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
<div class="mt-6 pt-4 flex items-center justify-between font-label-md text-label-md">
<span class="flex items-center gap-1 text-primary"><span class="w-2 h-2 rounded-full bg-primary"></span> Loket MPP Buka</span>
<a class="text-primary hover:underline flex items-center gap-1" href="https://dpmptsp.padang.go.id" target="_blank">Website OPD <span class="material-symbols-outlined text-[14px]">arrow_forward</span></a>
</div>
</div>
<!-- Dinas PUPR -->
<div class="opd-card bg-surface-container-lowest p-6 rounded-xl shadow-sm hover:shadow-md transition-all flex flex-col justify-between" data-category="infrastruktur">
<div>
<div class="flex items-start justify-between gap-3 mb-4">
<div class="w-11 h-11 rounded-lg bg-surface-container flex items-center justify-center text-on-surface">
<span class="material-symbols-outlined text-[24px]">construction</span>
</div>
<span class="px-2.5 py-1 rounded-full bg-surface-container font-label-caps text-label-caps text-on-surface font-semibold">Tata Ruang &amp; Jalan</span>
</div>
<h3 class="font-title-md text-title-md text-on-surface font-bold mb-1">Dinas Pekerjaan Umum &amp; Penataan Ruang</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant mb-4">Pembangunan jalan kota, drainase pencegah genangan banjir, jembatan penghubung antar kawasan, dan rencana tata ruang kota.</p>
<div class="space-y-1.5 font-body-sm text-body-sm text-on-surface-variant">
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-[16px] text-primary">pin_drop</span>
<span>Jl. Khatib Sulaiman No. 52, Ulak Karang, Padang Utara</span>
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
<div class="mt-6 pt-4 flex items-center justify-between font-label-md text-label-md">
<span class="flex items-center gap-1 text-primary"><span class="w-2 h-2 rounded-full bg-primary"></span> Tim Reaksi Cepat Siaga</span>
<a class="text-primary hover:underline flex items-center gap-1" href="https://pupr.padang.go.id" target="_blank">Website OPD <span class="material-symbols-outlined text-[14px]">arrow_forward</span></a>
</div>
</div>
<!-- Dinas Koperasi & UMKM -->
<div class="opd-card bg-surface-container-lowest p-6 rounded-xl shadow-sm hover:shadow-md transition-all flex flex-col justify-between" data-category="bencana">
<div>
<div class="flex items-start justify-between gap-3 mb-4">
<div class="w-11 h-11 rounded-lg bg-surface-container flex items-center justify-center text-secondary">
<span class="material-symbols-outlined text-[24px]">store</span>
</div>
<span class="px-2.5 py-1 rounded-full bg-surface-container font-label-caps text-label-caps text-secondary font-semibold">Pemberdayaan Usaha</span>
</div>
<h3 class="font-title-md text-title-md text-on-surface font-bold mb-1">Dinas Koperasi &amp; Usaha Kecil Menengah</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant mb-4">Fasilitasi modal usaha bergulir, kurasi produk ekspor rendang &amp; sulaman bordir, dan digitalisasi pedagang tradisional.</p>
<div class="space-y-1.5 font-body-sm text-body-sm text-on-surface-variant">
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-[16px] text-secondary">pin_drop</span>
<span>Jl. Jenderal Sudirman No. 28, Padang Barat</span>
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
<div class="mt-6 pt-4 flex items-center justify-between font-label-md text-label-md">
<span class="flex items-center gap-1 text-primary"><span class="w-2 h-2 rounded-full bg-primary"></span> Inkubasi Bisnis Aktif</span>
<a class="text-primary hover:underline flex items-center gap-1" href="https://umkm.padang.go.id" target="_blank">Website OPD <span class="material-symbols-outlined text-[14px]">arrow_forward</span></a>
</div>
</div>
<!-- BPBD Kota Padang -->
<div class="opd-card bg-surface-container-lowest p-6 rounded-xl shadow-sm hover:shadow-md transition-all flex flex-col justify-between" data-category="bencana">
<div>
<div class="flex items-start justify-between gap-3 mb-4">
<div class="w-11 h-11 rounded-lg bg-surface-container flex items-center justify-center text-primary">
<span class="material-symbols-outlined text-[24px]">crisis_alert</span>
</div>
<span class="px-2.5 py-1 rounded-full bg-surface-container font-label-caps text-label-caps text-primary font-semibold">Kesiapsiagaan 24 Jam</span>
</div>
<h3 class="font-title-md text-title-md text-on-surface font-bold mb-1">Badan Penanggulangan Bencana Daerah (BPBD)</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant mb-4">Pusat pengendalian operasi kebencanaan (Pusdalops PB), simulasi tsunami pesisir, dan pengelolaan shelter evakuasi vertikal (TES).</p>
<div class="space-y-1.5 font-body-sm text-body-sm text-on-surface-variant">
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-[16px] text-primary">pin_drop</span>
<span>Jl. Bypass KM 11, Sungai Sapih, Kuranji, Padang</span>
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
<div class="mt-6 pt-4 flex items-center justify-between font-label-md text-label-md">
<span class="flex items-center gap-1 text-primary"><span class="w-2 h-2 rounded-full bg-primary"></span> Posko Pantau Siaga</span>
<a class="text-primary hover:underline flex items-center gap-1" href="https://bpbd.padang.go.id" target="_blank">Website OPD <span class="material-symbols-outlined text-[14px]">arrow_forward</span></a>
</div>
</div>
</div>
</section>
<!-- Section 6: Saluran Media Sosial & Keterbukaan Informasi Publik -->
<section class="w-full bg-surface-container-low py-14">
<div class="max-w-[1280px] mx-auto px-6 lg:px-margin">
<div class="bg-surface-container-lowest p-8 lg:p-12 rounded-2xl shadow-sm">
<div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
<!-- Left Info -->
<div class="lg:col-span-7">
<div class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-surface-container font-label-caps text-label-caps text-on-surface-variant mb-3">
<span class="material-symbols-outlined text-[14px]">campaign</span>
                KETERBUKAAN INFORMASI PUBLIK (UU NO. 14 / 2008)
              </div>
<h2 class="font-headline-md text-headline-md text-on-surface font-bold mb-3">
                Terhubung Melalui Saluran Resmi Komunikasi Publik
              </h2>
<p class="font-body-md text-body-md text-on-surface-variant leading-relaxed mb-6">
                Pemerintah Kota Padang berkomitmen terhadap asas tata kelola terbuka. Masyarakat dapat mengunduh dokumen anggaran, permohonan informasi PPID, statistik resmi Open Data, serta mengikuti perkembangan program kota lewat jejaring media sosial resmi.
              </p>
<!-- Quick Links Chips -->
<div class="flex flex-wrap items-center gap-3">
<a class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-surface-container text-on-surface hover:bg-surface-container-high transition-colors font-label-md text-label-md" href="#">
<span class="material-symbols-outlined text-[18px] text-primary">folder_open</span>
                  Portal PPID Kota Padang
                </a>
<a class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-surface-container text-on-surface hover:bg-surface-container-high transition-colors font-label-md text-label-md" href="#">
<span class="material-symbols-outlined text-[18px] text-secondary">database</span>
                  Open Data Padang
                </a>
<a class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-surface-container text-on-surface hover:bg-surface-container-high transition-colors font-label-md text-label-md" href="#">
<span class="material-symbols-outlined text-[18px] text-primary">podcasts</span>
                  Radio Suara Padang FM 90.2
                </a>
</div>
</div>
<!-- Right Social Badges Grid -->
<div class="lg:col-span-5 grid grid-cols-2 gap-4">
<!-- Instagram -->
<a class="p-4 rounded-xl bg-surface-container-low hover:bg-surface-container transition-all flex flex-col items-start" href="https://instagram.com" rel="noopener noreferrer" target="_blank">
<div class="w-10 h-10 rounded-lg bg-surface-container flex items-center justify-center text-primary mb-2">
<span class="material-symbols-outlined text-[22px]">photo_camera</span>
</div>
<span class="font-label-caps text-label-caps text-on-surface-variant uppercase">Instagram Resmi</span>
<span class="font-title-md text-title-md text-on-surface font-bold">@humas.kotapadang</span>
<span class="font-body-sm text-body-sm text-primary mt-1">210K+ Pengikut</span>
</a>
<!-- YouTube -->
<a class="p-4 rounded-xl bg-surface-container-low hover:bg-surface-container transition-all flex flex-col items-start" href="https://youtube.com" rel="noopener noreferrer" target="_blank">
<div class="w-10 h-10 rounded-lg bg-surface-container flex items-center justify-center text-error mb-2">
<span class="material-symbols-outlined text-[22px]">smart_display</span>
</div>
<span class="font-label-caps text-label-caps text-on-surface-variant uppercase">YouTube Channel</span>
<span class="font-title-md text-title-md text-on-surface font-bold">Diskominfo Padang</span>
<span class="font-body-sm text-body-sm text-on-surface-variant mt-1">Siaran Rapat &amp; Agenda</span>
</a>
<!-- WhatsApp Center -->
<a class="p-4 rounded-xl bg-surface-container-low hover:bg-surface-container transition-all flex flex-col items-start" href="https://wa.me" rel="noopener noreferrer" target="_blank">
<div class="w-10 h-10 rounded-lg bg-surface-container flex items-center justify-center text-primary mb-2">
<span class="material-symbols-outlined text-[22px]">chat</span>
</div>
<span class="font-label-caps text-label-caps text-on-surface-variant uppercase">WhatsApp Pemkot</span>
<span class="font-title-md text-title-md text-on-surface font-bold">0811-660-0112</span>
<span class="font-body-sm text-body-sm text-primary mt-1">Layanan Chat Bot 24/7</span>
</a>
<!-- Berita Padang -->
<a class="p-4 rounded-xl bg-surface-container-low hover:bg-surface-container transition-all flex flex-col items-start" href="#">
<div class="w-10 h-10 rounded-lg bg-surface-container flex items-center justify-center text-secondary mb-2">
<span class="material-symbols-outlined text-[22px]">newspaper</span>
</div>
<span class="font-label-caps text-label-caps text-on-surface-variant uppercase">Warta Berita Kota</span>
<span class="font-title-md text-title-md text-on-surface font-bold">padang.go.id/berita</span>
<span class="font-body-sm text-body-sm text-on-surface-variant mt-1">Update Harian Kota</span>
</a>
</div>
</div>
</div>
</div>
</section>
</div>
<!-- Interactive JavaScript -->
<script>
    function filterOPD(category) {
      const cards = document.querySelectorAll('.opd-card');
      const buttons = document.querySelectorAll('.opd-filter-btn');

      // Update button visual state
      buttons.forEach(btn => {
        btn.classList.remove('bg-primary', 'text-on-primary');
        btn.classList.add('bg-surface-container-lowest', 'text-on-surface-variant');
      });

      // Highlight clicked button
      if (event && event.currentTarget) {
        event.currentTarget.classList.remove('bg-surface-container-lowest', 'text-on-surface-variant');
        event.currentTarget.classList.add('bg-primary', 'text-on-primary');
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
</div></main>
@endsection

