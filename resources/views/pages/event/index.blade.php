@extends('layouts.app')

@section('title', 'Event Budaya')

@section('content')

{{-- PASTE ISI UTAMA DARI code.html DI SINI --}}

<!-- Subtle Heritage Ambient Layer -->
<div class="relative w-full overflow-hidden">
<div class="absolute -top-24 right-0 w-96 h-96 bg-secondary/5 rounded-full blur-3xl pointer-events-none"></div>
<div class="absolute top-96 left-0 w-80 h-80 bg-primary/5 rounded-full blur-3xl pointer-events-none"></div>
<div class="max-w-[1280px] mx-auto px-6 lg:px-margin pt-6 pb-16">
<!-- 1. Breadcrumb & Status Tag Section -->
<div class="flex flex-col md:flex-row md:items-center justify-between gap-space-sm mb-space-lg">
<nav aria-label="Breadcrumb" class="flex items-center gap-space-xs text-on-surface-variant font-label-md text-label-md">
<a class="hover:text-primary transition-colors flex items-center gap-1" data-path="beranda" href="#">
<span class="material-symbols-outlined text-[16px]">home</span>
            Beranda
          </a>
<span class="material-symbols-outlined text-[14px] text-outline-variant">chevron_right</span>
<a class="hover:text-primary transition-colors" data-path="event-budaya" href="#">Event &amp; Budaya</a>
<span class="material-symbols-outlined text-[14px] text-outline-variant">chevron_right</span>
<span class="text-primary font-bold truncate max-w-[280px] sm:max-w-md">Festival Siti Nurbaya 2025 &amp; Booking Tiket</span>
</nav>
<div class="flex flex-wrap items-center gap-2">
<span class="inline-flex items-center gap-1 px-3 py-1 rounded-full font-label-caps text-label-caps bg-secondary-fixed/50 text-on-secondary-fixed-variant">
<span class="material-symbols-outlined text-[14px] text-secondary">stars</span>
            Official Annual Festival
          </span>
<span class="inline-flex items-center gap-1 px-3 py-1 rounded-full font-label-caps text-label-caps bg-surface-container-high text-on-surface-variant">
<span class="material-symbols-outlined text-[14px] text-primary">bolt</span>
            Bebas Antre Online
          </span>
<span class="inline-flex items-center gap-1 px-3 py-1 rounded-full font-label-caps text-label-caps bg-surface-container-highest text-on-surface font-semibold">
<span class="material-symbols-outlined text-[14px] text-secondary">verified</span>
            Dinas Pariwisata Kota Padang
          </span>
</div>
</div>
<!-- 2. Event Showcase Hero & Key Info Banner -->
<div class="rounded-xl overflow-hidden shadow-sm bg-surface-container-lowest mb-space-xl">
<!-- Hero Visual Container -->
<div class="relative w-full h-[320px] sm:h-[420px] lg:h-[480px]">
<img class="w-full h-full object-cover" data-alt="Grand panoramic aerial scene of Siti Nurbaya cultural festival in Padang West Sumatra with illuminated Siti Nurbaya bridge in background at twilight dusk, Batang Arau river packed with vibrant decorated Minangkabau dragon boats, traditional Minang dancers in gold and crimson bundo kanduang attire, warm lanterns and celebratory festive atmosphere with rich maroon and golden amber lights." src="https://lh3.googleusercontent.com/aida-public/AB6AXuA_N1msa4x6uomFL2VChxe9Ivic2TUdgKWRL9MSs8ZzFTRYErUpkOyYtMz1VOX4RHaENJCOXv67sjduIKOCzqfys794jnOidOnlBn0pdAfyEkojbQisCIGD5nzoMyRkjp4ktQF5ubC4c1Qd3JqTwDG7-qYYf2h7HHLq8Gu9Vrmd2B0AH3USuyXmo5ya4mazVuIqToycCMStTO0kOWGGXl7xsHaL70yH3JSxMQtE8CTUPgH0vEcmvNg-0Q"/>
<div class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/40 to-transparent"></div>
<!-- Badges & Overlays on Image -->
<div class="absolute top-6 left-6 flex flex-wrap gap-2">
<span class="bg-primary text-on-primary font-label-md text-label-md px-3 py-1 rounded shadow">
              Kharisma Event Nusantara (KEN)
            </span>
<span class="bg-secondary text-on-secondary font-label-md text-label-md px-3 py-1 rounded shadow">
              Warisan Budaya Takbenda
            </span>
</div>
<!-- Hero Bottom Title Content -->
<div class="absolute bottom-6 left-6 right-6 max-w-4xl">
<div class="flex items-center gap-2 text-secondary-fixed text-label-md font-label-md tracking-wider uppercase mb-1">
<span class="w-2 h-2 rounded-full bg-secondary-fixed animate-pulse"></span>
              Edisi Spesial Satu Abad Sastra Minang
            </div>
<h1 class="font-headline-xl text-headline-xl text-on-primary font-bold tracking-tight mb-space-xs drop-shadow-md">
              Festival Seni &amp; Budaya Siti Nurbaya 2025: Pesona Warisan Legenda Ranah Minang
            </h1>
<p class="font-body-md text-body-md text-surface-container-highest max-w-2xl drop-shadow line-clamp-2">
              Perayaan megah khazanah tradisi Minangkabau selama tiga hari di jantung Kota Tua Padang. Nikmati pawai bundo kanduang, dendang randai akbar, marandang massal, serta parade perahu hias di muara Batang Arau.
            </p>
</div>
</div>
<!-- Key Details Bar -->
<div class="p-6 bg-surface-container-low grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
<div class="flex items-start gap-3">
<div class="w-10 h-10 rounded-lg bg-primary-fixed flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-primary text-[22px]">calendar_month</span>
</div>
<div>
<p class="font-label-caps text-label-caps uppercase text-on-surface-variant">Tanggal Pelaksanaan</p>
<p class="font-title-md text-title-md text-on-surface font-bold">18 - 20 Juli 2025</p>
<p class="font-body-sm text-body-sm text-on-surface-variant">3 Hari Penuh Festival</p>
</div>
</div>
<div class="flex items-start gap-3">
<div class="w-10 h-10 rounded-lg bg-secondary-fixed/70 flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-secondary text-[22px]">schedule</span>
</div>
<div>
<p class="font-label-caps text-label-caps uppercase text-on-surface-variant">Waktu &amp; Jam Buka</p>
<p class="font-title-md text-title-md text-on-surface font-bold">08:00 - 22:00 WIB</p>
<p class="font-body-sm text-body-sm text-on-surface-variant">Zona Kuliner hingga 23:00</p>
</div>
</div>
<div class="flex items-start gap-3">
<div class="w-10 h-10 rounded-lg bg-surface-container-highest flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-primary text-[22px]">pin_drop</span>
</div>
<div>
<p class="font-label-caps text-label-caps uppercase text-on-surface-variant">Lokasi Venue Utama</p>
<p class="font-title-md text-title-md text-on-surface font-bold">Kawasan Pantai Padang</p>
<p class="font-body-sm text-body-sm text-on-surface-variant">&amp; Jembatan Siti Nurbaya</p>
</div>
</div>
<div class="flex items-start gap-3">
<div class="w-10 h-10 rounded-lg bg-surface-container flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-on-surface-variant text-[22px]">account_balance</span>
</div>
<div>
<p class="font-label-caps text-label-caps uppercase text-on-surface-variant">Penyelenggara Resmi</p>
<p class="font-title-md text-title-md text-on-surface font-bold">Dispar Kota Padang</p>
<p class="font-body-sm text-body-sm text-on-surface-variant">Kolaborasi Komunitas Seni</p>
</div>
</div>
</div>
<!-- Quick Anchor Navigation Links -->
<div class="flex items-center gap-2 p-3 bg-surface-container-lowest overflow-x-auto">
<a class="px-4 py-2 rounded-lg font-label-md text-label-md text-on-surface-variant hover:text-primary hover:bg-surface-container-high transition-all shrink-0 flex items-center gap-1.5" href="#jadwal">
<span class="material-symbols-outlined text-[18px]">event_note</span>
            Detail &amp; Jadwal Acara
          </a>
<a class="px-4 py-2 rounded-lg font-label-md text-label-md text-on-surface-variant hover:text-primary hover:bg-surface-container-high transition-all shrink-0 flex items-center gap-1.5" href="#booking-card">
<span class="material-symbols-outlined text-[18px]">local_activity</span>
            Pilih Kategori Tiket
          </a>
<a class="px-4 py-2 rounded-lg font-label-md text-label-md text-on-surface-variant hover:text-primary hover:bg-surface-container-high transition-all shrink-0 flex items-center gap-1.5" href="#digital-ticket-preview">
<span class="material-symbols-outlined text-[18px]">qr_code_2</span>
            E-Ticket &amp; QR Preview
          </a>
<a class="px-4 py-2 rounded-lg font-label-md text-label-md text-on-surface-variant hover:text-primary hover:bg-surface-container-high transition-all shrink-0 flex items-center gap-1.5" href="#denah-venue">
<span class="material-symbols-outlined text-[18px]">map</span>
            Denah Lokasi Venue
          </a>
</div>
</div>
<!-- 3. Two-Column Dynamic Booking Flow Layout -->
<div class="grid grid-cols-1 lg:grid-cols-12 gap-space-lg items-start">
<!-- LEFT COLUMN: Event Information, Highlights, Schedule, & Rules (7 cols) -->
<div class="lg:col-span-7 flex flex-col gap-space-lg">
<!-- Visual Highlights Bento Section -->
<div class="bg-surface-container-lowest p-6 rounded-xl shadow-sm">
<h2 class="font-headline-sm text-headline-sm text-on-surface font-bold mb-4 flex items-center gap-2">
<span class="material-symbols-outlined text-primary">photo_library</span>
              Sorotan Utama &amp; Atraksi Budaya
            </h2>
<div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
<div class="relative rounded-lg overflow-hidden group">
<img class="w-full h-44 object-cover group-hover:scale-105 transition-transform duration-300" data-alt="Batang Arau river cultural dragon boat parade decorated with traditional Minangkabau textiles, banners, and rowers in red and black costume beneath Siti Nurbaya bridge during daylight festival in Padang." src="https://lh3.googleusercontent.com/aida-public/AB6AXuBVZh3Yqx4uQ87ofderaUoFau4us0X582wXKfJy_QT1gY2Q2nZje_jhP49UC1SBcuDi2N8LQFYsMSR7vUff7dQlVV16NM6gzFkW5ezllPQrFd_4JvKKYdFOZP594lWI4wWPErI8yK_FAUNyfC3J4xU3ql4mP13RFk0F6OwlH9Fkvz190I7Og2m6NhbAfcopmkZjhMXx7UwGFiD46D80i0SGTL1Y8cLSx8sHOg3Q0XXj1VPxTdq8mu0XkQ"/>
<div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent"></div>
<div class="absolute bottom-3 left-3 right-3">
<p class="font-title-md text-title-md text-on-primary font-bold">Parade Perahu Hias Minang</p>
<p class="font-body-sm text-body-sm text-surface-container-highest">Aliran Bersejarah Batang Arau</p>
</div>
</div>
<div class="relative rounded-lg overflow-hidden group">
<img class="w-full h-44 object-cover group-hover:scale-105 transition-transform duration-300" data-alt="Traditional Minang dancers performing dynamic Randai circle martial arts dance with saluak hats and black galembong pants in an outdoor night amphitheater under theatrical warm spotlights." src="https://lh3.googleusercontent.com/aida-public/AB6AXuDkBogR7poFqSkmXRE4-iSFynR1tPhigAu4fctTOYXPNxN4ve8f9YsPmAYc3kYHMh0EKQLsa4667tGGTL6Tsh9S-jASZ73xtD7b1pRSg603h09Jy7DbFcIP5JH3L_M2jtLBRGipqzUWZtEyiuvUCKXH9omuIm6eni5BOcCzLB7dabc6QPhahl53KiuVVhSU42HtxeH3twiatzzzP-A4UvBow1D1fYDqmQK58L09aGH3CFmEbRKRFljPaA"/>
<div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent"></div>
<div class="absolute bottom-3 left-3 right-3">
<p class="font-title-md text-title-md text-on-primary font-bold">Pentas Grand Randai Akbar</p>
<p class="font-body-sm text-body-sm text-surface-container-highest">Panggung Tepi Muaro Padang</p>
</div>
</div>
<div class="relative rounded-lg overflow-hidden group">
<img class="w-full h-44 object-cover group-hover:scale-105 transition-transform duration-300" data-alt="Authentic Minangkabau culinary cooking festival with 100 large cast iron woks simmering aromatic beef rendang over traditional firewood flames, surrounded by Minang chefs in aprons and head wraps." src="https://lh3.googleusercontent.com/aida-public/AB6AXuAXV_vZGutu_YrhDpwu4hsX3E2yA3B1-5QkFY1I7XGX76L1XVuOAOtdvz0vhj47myis6virK2fmoiQ_tQL3xspKdIm_B_HTgWxm4TfT2_nzVTNK_C77LLhpc_MdOAI139qsXehcDCkzDvyqaqU6JuVgD_SpcTaEdizl_BgAomIGaOsSXWYw-rokmLIDqof1OZlxF-oofOPbjMeU8j8ahB83y-PCJk71NCCI3v6U9oJ_SChgunXW27JC_g"/>
<div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent"></div>
<div class="absolute bottom-3 left-3 right-3">
<p class="font-title-md text-title-md text-on-primary font-bold">Festival Marandang 100 Tungku</p>
<p class="font-body-sm text-body-sm text-surface-container-highest">Aroma Rendang Asli Dapur Pusaka</p>
</div>
</div>
<div class="relative rounded-lg overflow-hidden group">
<img class="w-full h-44 object-cover group-hover:scale-105 transition-transform duration-300" data-alt="Night festival at Padang Siti Nurbaya bridge illuminated with colorful modern drone light art displays forming traditional gonjong house shapes in the dark sky over the ocean bay." src="https://lh3.googleusercontent.com/aida-public/AB6AXuBVad7wQUozZ_cKOGVWHzw7sHHGmSfRD_XAH3YSqQHqGzsQhO26rBwuLAKugEbeuF1tH86dT_VDKy3MxK8PFrAcJNPI1qpBIto7sdgFv3R7MWIyktupK4OIzZIicqo9MQRp3U6cP9h6I7a5jYywR2M5mehe3-cY0nX0BThn1d4od4RNGyuAX5cOXYoeK18Num5EXJOIpGZ6EhiSS2ugdgrIdEh3LMkBNK8KBTL1ZDbagPxoFHc4ISWPuQ"/>
<div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent"></div>
<div class="absolute bottom-3 left-3 right-3">
<p class="font-title-md text-title-md text-on-primary font-bold">Drone Light Show &amp; Kembang Api</p>
<p class="font-body-sm text-body-sm text-surface-container-highest">Langit Malam Teluk Padang</p>
</div>
</div>
</div>
</div>
<!-- Event Schedule Timeline -->
<div class="bg-surface-container-lowest p-6 rounded-xl shadow-sm" id="jadwal">
<div class="flex items-center justify-between mb-6">
<div>
<h2 class="font-headline-sm text-headline-sm text-on-surface font-bold">Jadwal &amp; Susunan Acara (Rundown)</h2>
<p class="font-body-sm text-body-sm text-on-surface-variant">Panduan waktu agar tidak melewatkan momentum atraksi budaya terbaik.</p>
</div>
<span class="px-3 py-1 rounded bg-surface-container font-label-caps text-label-caps text-on-surface-variant">3 Hari Penuh</span>
</div>
<div class="space-y-6">
<!-- Hari 1 -->
<div class="p-4 rounded-xl bg-surface-container-low">
<div class="flex items-center gap-3 mb-3">
<span class="px-3 py-1 bg-primary text-on-primary font-label-md text-label-md rounded font-bold">HARI 1</span>
<p class="font-title-md text-title-md text-on-surface font-bold">Jumat, 18 Juli 2025: Semarak Pembukaan Tradisi</p>
</div>
<div class="space-y-3 pl-2">
<div class="flex gap-3 text-body-sm">
<span class="font-semibold text-primary shrink-0 w-24">08:00 - 11:30</span>
<div>
<p class="font-semibold text-on-surface">Pawai Akbar Baju Kuruang Basiba (1.000 Peserta Bundo Kanduang)</p>
<p class="text-on-surface-variant">Rute: Kantor Walikota Lama Bagindo Aziz Chan melintasi Jembatan Siti Nurbaya.</p>
</div>
</div>
<div class="flex gap-3 text-body-sm">
<span class="font-semibold text-primary shrink-0 w-24">14:00 - 17:30</span>
<div>
<p class="font-semibold text-on-surface">Upacara Pembukaan Resmi &amp; Tabuh Gandang Tambua Massal</p>
<p class="text-on-surface-variant">Dihadiri Menteri Pariwisata RI &amp; Gubernur Sumatera Barat di Plaza Muaro.</p>
</div>
</div>
<div class="flex gap-3 text-body-sm">
<span class="font-semibold text-primary shrink-0 w-24">19:30 - 22:00</span>
<div>
<p class="font-semibold text-on-surface">Parade Musik Akustik Rabab &amp; Saluang Senja Pesisir</p>
<p class="text-on-surface-variant">Panggung Akustik Pelataran Muaro Lasak.</p>
</div>
</div>
</div>
</div>
<!-- Hari 2 -->
<div class="p-4 rounded-xl bg-surface-container-low">
<div class="flex items-center gap-3 mb-3">
<span class="px-3 py-1 bg-secondary text-on-secondary font-label-md text-label-md rounded font-bold">HARI 2</span>
<p class="font-title-md text-title-md text-on-surface font-bold">Sabtu, 19 Juli 2025: Adrenalin Sungai &amp; Kuliner Pusaka</p>
</div>
<div class="space-y-3 pl-2">
<div class="flex gap-3 text-body-sm">
<span class="font-semibold text-secondary shrink-0 w-24">08:30 - 15:00</span>
<div>
<p class="font-semibold text-on-surface">Penyisihan Kompetisi Perahu Naga Tradisional Batang Arau</p>
<p class="text-on-surface-variant">Pertandingan antar kontingen se-Sumatera Barat dan delegasi mancanegara.</p>
</div>
</div>
<div class="flex gap-3 text-body-sm">
<span class="font-semibold text-secondary shrink-0 w-24">10:00 - 16:30</span>
<div>
<p class="font-semibold text-on-surface">Festival Marandang 100 Tungku &amp; Cicip Rendang Gratis</p>
<p class="text-on-surface-variant">Zona Kuliner Ranah Minang, Kawasan Cagar Budaya Kota Tua.</p>
</div>
</div>
<div class="flex gap-3 text-body-sm">
<span class="font-semibold text-secondary shrink-0 w-24">19:30 - 22:00</span>
<div>
<p class="font-semibold text-on-surface">Malam Tari Teatrikal Kisah Kasih Siti Nurbaya &amp; Samsulbahri</p>
<p class="text-on-surface-variant">Panggung Terapung Batang Arau dengan tata cahaya spektakuler.</p>
</div>
</div>
</div>
</div>
<!-- Hari 3 -->
<div class="p-4 rounded-xl bg-surface-container-low">
<div class="flex items-center gap-3 mb-3">
<span class="px-3 py-1 bg-tertiary-container text-on-tertiary font-label-md text-label-md rounded font-bold">HARI 3</span>
<p class="font-title-md text-title-md text-on-surface font-bold">Minggu, 20 Juli 2025: Malam Puncak &amp; Selebrasi Kolosal</p>
</div>
<div class="space-y-3 pl-2">
<div class="flex gap-3 text-body-sm">
<span class="font-semibold text-on-surface shrink-0 w-24">09:00 - 12:00</span>
<div>
<p class="font-semibold text-on-surface">Final Perahu Naga &amp; Penyerahan Piala Bergilir Walikota Padang</p>
<p class="text-on-surface-variant">Dermaga Utama Muaro Padang.</p>
</div>
</div>
<div class="flex gap-3 text-body-sm">
<span class="font-semibold text-on-surface shrink-0 w-24">18:30 - 21:00</span>
<div>
<p class="font-semibold text-on-surface">Grand Randai Kontemporer &amp; Konser Kolaborasi Etnik Minang</p>
<p class="text-on-surface-variant">Menampilkan musisi etnik legendaris dan komposer muda Sumatera Barat.</p>
</div>
</div>
<div class="flex gap-3 text-body-sm">
<span class="font-semibold text-on-surface shrink-0 w-24">21:00 - 22:00</span>
<div>
<p class="font-semibold text-on-surface">Penutupan Akbar: Drone Formasi Gonjong &amp; Kembang Api Teluk Bayur</p>
<p class="text-on-surface-variant">Dapat disaksikan dari seluruh bibir Pantai Padang dan Jembatan Siti Nurbaya.</p>
</div>
</div>
</div>
</div>
</div>
</div>
<!-- Fasilitas Pengunjung & Venue Details -->
<div class="bg-surface-container-lowest p-6 rounded-xl shadow-sm" id="denah-venue">
<h2 class="font-headline-sm text-headline-sm text-on-surface font-bold mb-2">Fasilitas Resmi Pengunjung</h2>
<p class="font-body-sm text-body-sm text-on-surface-variant mb-6">Kenyamanan dan aksesibilitas ramah keluarga yang disediakan Pemerintah Kota Padang.</p>
<div class="grid grid-cols-2 sm:grid-cols-3 gap-3 mb-6">
<div class="p-3 rounded-lg bg-surface-container flex items-center gap-3">
<span class="material-symbols-outlined text-primary text-[24px]">local_parking</span>
<div>
<p class="font-label-md text-label-md text-on-surface font-bold">Parkir Terpusat</p>
<p class="font-body-sm text-body-sm text-on-surface-variant">Muaro &amp; Pantai</p>
</div>
</div>
<div class="p-3 rounded-lg bg-surface-container flex items-center gap-3">
<span class="material-symbols-outlined text-primary text-[24px]">mosque</span>
<div>
<p class="font-label-md text-label-md text-on-surface font-bold">Musholla Ber-AC</p>
<p class="font-body-sm text-body-sm text-on-surface-variant">3 Titik Musholla</p>
</div>
</div>
<div class="p-3 rounded-lg bg-surface-container flex items-center gap-3">
<span class="material-symbols-outlined text-primary text-[24px]">directions_bus</span>
<div>
<p class="font-label-md text-label-md text-on-surface font-bold">Shuttle Bus Gratis</p>
<p class="font-body-sm text-body-sm text-on-surface-variant">Trans Padang (Setiap 15m)</p>
</div>
</div>
<div class="p-3 rounded-lg bg-surface-container flex items-center gap-3">
<span class="material-symbols-outlined text-primary text-[24px]">accessible</span>
<div>
<p class="font-label-md text-label-md text-on-surface font-bold">Akses Difabel</p>
<p class="font-body-sm text-body-sm text-on-surface-variant">Ramp Jalur Khusus</p>
</div>
</div>
<div class="p-3 rounded-lg bg-surface-container flex items-center gap-3">
<span class="material-symbols-outlined text-primary text-[24px]">medical_services</span>
<div>
<p class="font-label-md text-label-md text-on-surface font-bold">Pos Medis 112</p>
<p class="font-body-sm text-body-sm text-on-surface-variant">Ambulans Standby</p>
</div>
</div>
<div class="p-3 rounded-lg bg-surface-container flex items-center gap-3">
<span class="material-symbols-outlined text-primary text-[24px]">restaurant</span>
<div>
<p class="font-label-md text-label-md text-on-surface font-bold">Food Court Halal</p>
<p class="font-body-sm text-body-sm text-on-surface-variant">60+ UMKM Kuliner</p>
</div>
</div>
</div>
<!-- Location Map Container with data-location -->
<div class="rounded-xl overflow-hidden shadow-inner">
<div class="w-full h-56 bg-cover bg-center relative" data-location="Jembatan Siti Nurbaya, Batang Arau, Kota Padang, Sumatera Barat" style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuBV5ulG-YJ8JciX5FtfKmgjfRjvKTCd2RZs-mhsA-95XZh2XRfUueRTHZPK2IRxfnIwnkEGWmNt1s71VmWjNe2uHN6742dtIi-k9h4hATMtm3HEBU8sJnlkC2VojLbjCxL8evAwncfYlpkeLMhN8ivG7ArjChz9xZ60B8oyy906NDHE33X_Oi0PYNmQBHCXUwosBCUGRcbAJvrKr_CdW_DoiFdWHuMywtFXhs3CgTC9_xAGC99ZXZwz7A');">
<div class="absolute inset-0 bg-black/30 flex items-end p-4">
<div class="bg-surface-container-lowest/95 backdrop-blur-md p-3 rounded-lg flex items-center justify-between w-full shadow-md">
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-primary text-[22px]">pin_drop</span>
<div>
<p class="font-label-md text-label-md text-on-surface font-bold">Sentra Venue Festival Siti Nurbaya</p>
<p class="font-body-sm text-body-sm text-on-surface-variant">Jembatan Siti Nurbaya &amp; Muaro Batang Arau, Padang Selatan</p>
</div>
</div>
<a class="px-3 py-1.5 bg-primary text-on-primary rounded font-label-md text-label-md hover:bg-primary-container transition-colors shrink-0" href="https://maps.google.com" rel="noopener" target="_blank">
                      Buka Peta
                    </a>
</div>
</div>
</div>
</div>
</div>
<!-- Syarat & Ketentuan Masuk Resmi -->
<div class="bg-surface-container-low p-6 rounded-xl">
<h3 class="font-title-md text-title-md text-on-surface font-bold mb-3 flex items-center gap-2">
<span class="material-symbols-outlined text-secondary">verified_user</span>
              Ketentuan Tiket &amp; Akses Masuk Pengunjung
            </h3>
<ul class="space-y-2 font-body-sm text-body-sm text-on-surface-variant">
<li class="flex items-start gap-2">
<span class="material-symbols-outlined text-primary text-[18px] shrink-0 mt-0.5">check_circle</span>
<span>E-tiket resmi memiliki QR Code unik yang diverifikasi oleh petugas di Gate 1 hingga Gate 4. Pengunjung akan menerima gelang RFID resmi saat pemindaian pertama.</span>
</li>
<li class="flex items-start gap-2">
<span class="material-symbols-outlined text-primary text-[18px] shrink-0 mt-0.5">check_circle</span>
<span>Anak-anak berusia di bawah 5 tahun dapat memasuki area umum festival tanpa tiket (didampingi orang tua bertiket).</span>
</li>
<li class="flex items-start gap-2">
<span class="material-symbols-outlined text-error text-[18px] shrink-0 mt-0.5">cancel</span>
<span>Dilarang keras membawa senjata tajam, kembang api pribadi, botol kaca, serta obat-obatan terlarang ke dalam area pertunjukan.</span>
</li>
<li class="flex items-start gap-2">
<span class="material-symbols-outlined text-primary text-[18px] shrink-0 mt-0.5">check_circle</span>
<span>Area ramah lingkungan: Bawa botol minum (tumbler) sendiri, pos air minum gratis tersedia di 4 titik venue.</span>
</li>
</ul>
</div>
</div>
<!-- RIGHT COLUMN: Interactive Ticket Booking Card & Fast Checkout (5 cols) -->
<div class="lg:col-span-5 flex flex-col gap-space-md sticky top-24">
<div class="bg-surface-container-lowest p-6 rounded-xl shadow-lg relative overflow-hidden" id="booking-card">
<!-- Gonjong Decorative Accent Tab -->
<div class="absolute top-0 right-0 w-28 h-2.5 bg-gradient-to-l from-secondary via-primary to-transparent"></div>
<div class="flex items-center justify-between pb-4 mb-4">
<div>
<span class="font-label-caps text-label-caps uppercase text-secondary font-bold tracking-wider">Tiket Elektronik Resmi</span>
<h2 class="font-headline-sm text-headline-sm text-on-surface font-bold">Pesan Tiket Festival</h2>
</div>
<div class="text-right">
<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-label-caps font-label-caps bg-surface-container-high text-primary font-bold">
                  Sistem Real-Time
                </span>
</div>
</div>
<form class="space-y-6" id="ticketBookingForm" onsubmit="handleBookingSubmit(event)">
<!-- STEP 1: Pilih Kategori Tiket -->
<div>
<div class="flex items-center justify-between mb-3">
<label class="font-label-lg text-label-lg text-on-surface font-bold flex items-center gap-1.5">
<span class="w-5 h-5 rounded-full bg-primary text-on-primary inline-flex items-center justify-center text-[12px]">1</span>
                    Pilih Kategori Tiket
                  </label>
<span class="font-body-sm text-body-sm text-on-surface-variant" id="selectedTierLabel">VIP Pass Dipilih</span>
</div>
<!-- Ticket Tiers Radio Group -->
<div class="space-y-3">
<!-- Tier 1: Early Bird Pass -->
<label class="relative flex flex-col p-3.5 rounded-lg bg-surface-container-low cursor-pointer transition-all hover:bg-surface-container" onclick="updateTicketTier('early_bird', 25000, 'Early Bird Pass (Akses 3 Hari)')">
<div class="flex items-start justify-between">
<div class="flex items-center gap-3">
<input class="w-4 h-4 text-primary accent-primary cursor-pointer" name="ticket_tier" type="radio" value="early_bird"/>
<div>
<div class="flex items-center gap-2">
<span class="font-title-md text-title-md text-on-surface font-bold">Early Bird Pass</span>
<span class="px-2 py-0.5 rounded text-[10px] font-label-caps bg-secondary-fixed text-on-secondary-fixed font-bold">85% TERJUAL</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant">Akses festival 3 hari penuh + booklet suvenir digital</p>
</div>
</div>
<span class="font-title-md text-title-md text-primary font-bold whitespace-nowrap">Rp 25.000</span>
</div>
</label>
<!-- Tier 2: Regular Daily Pass -->
<label class="relative flex flex-col p-3.5 rounded-lg bg-surface-container-low cursor-pointer transition-all hover:bg-surface-container" onclick="updateTicketTier('daily', 15000, 'Regular Daily Pass (Akses 1 Hari)')">
<div class="flex items-start justify-between">
<div class="flex items-center gap-3">
<input class="w-4 h-4 text-primary accent-primary cursor-pointer" name="ticket_tier" type="radio" value="daily"/>
<div>
<span class="font-title-md text-title-md text-on-surface font-bold">Regular Daily Pass</span>
<p class="font-body-sm text-body-sm text-on-surface-variant">Akses 1 hari festival umum &amp; zona bazaar kuliner</p>
</div>
</div>
<span class="font-title-md text-title-md text-primary font-bold whitespace-nowrap">Rp 15.000</span>
</div>
</label>
<!-- Tier 3: VIP Grand Cultural Pass (Default Selected) -->
<label class="relative flex flex-col p-3.5 rounded-lg bg-surface-container cursor-pointer transition-all" onclick="updateTicketTier('vip', 75000, 'VIP Grand Cultural Pass')">
<div class="flex items-start justify-between">
<div class="flex items-center gap-3">
<input checked="" class="w-4 h-4 text-primary accent-primary cursor-pointer" name="ticket_tier" type="radio" value="vip"/>
<div>
<div class="flex items-center gap-2">
<span class="font-title-md text-title-md text-primary font-bold">VIP Grand Cultural Pass</span>
<span class="px-2 py-0.5 rounded text-[10px] font-label-caps bg-primary text-on-primary font-bold">BEST EXPERIENCE</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant">Akses tribun panggung VIP tepi sungai + Totebag Tenun Silungkang + Refreshment rendang &amp; kelapa muda</p>
</div>
</div>
<span class="font-title-md text-title-md text-primary font-bold whitespace-nowrap">Rp 75.000</span>
</div>
</label>
</div>
<!-- Quantity and Zone Selector -->
<div class="mt-4 pt-3 flex items-center justify-between">
<div>
<p class="font-label-md text-label-md text-on-surface font-bold">Jumlah Tiket</p>
<p class="font-body-sm text-body-sm text-on-surface-variant">Maksimal 5 tiket per transaksi</p>
</div>
<div class="flex items-center gap-3 bg-surface-container px-3 py-1.5 rounded-lg">
<button class="w-7 h-7 rounded-md bg-surface-container-lowest text-on-surface flex items-center justify-center font-bold hover:bg-surface-dim transition-colors" onclick="adjustTicketQty(-1)" type="button">-</button>
<span class="font-title-md text-title-md font-bold text-on-surface w-6 text-center" id="ticketQtyDisplay">1</span>
<button class="w-7 h-7 rounded-md bg-surface-container-lowest text-on-surface flex items-center justify-center font-bold hover:bg-surface-dim transition-colors" onclick="adjustTicketQty(1)" type="button">+</button>
</div>
</div>
<!-- Zone / Gate Selector -->
<div class="mt-3">
<label class="block font-label-md text-label-md text-on-surface-variant mb-1">Zona Masuk / Preferensi Gate</label>
<select class="w-full bg-surface-container-low text-on-surface rounded-lg px-3 py-2 text-body-sm focus:bg-surface-container-lowest focus:outline-none" id="preferredGate">
<option value="Gate 2 - Jembatan Siti Nurbaya Sisi Selatan (Jalur Cepat VIP)">Gate 2 - Jembatan Siti Nurbaya Sisi Selatan (Jalur Cepat VIP)</option>
<option value="Gate 1 - Muaro Lasak &amp; Batang Arau Timur">Gate 1 - Muaro Lasak &amp; Batang Arau Timur</option>
<option value="Gate 3 - Kawasan Kota Tua Padang (Klenteng See Hin Kiong)">Gate 3 - Kawasan Kota Tua Padang (Klenteng See Hin Kiong)</option>
<option value="Gate 4 - Pantai Cimpago Promenade">Gate 4 - Pantai Cimpago Promenade</option>
</select>
</div>
</div>
<!-- STEP 2: Data Pemesan (Fast Checkout Form) -->
<div>
<label class="font-label-lg text-label-lg text-on-surface font-bold flex items-center gap-1.5 mb-3">
<span class="w-5 h-5 rounded-full bg-primary text-on-primary inline-flex items-center justify-center text-[12px]">2</span>
                  Data Pemesan Tiket (E-KTP)
                </label>
<div class="space-y-3">
<div>
<label class="block font-label-md text-label-md text-on-surface-variant mb-1">Nama Lengkap (Sesuai KTP / Paspor)</label>
<input class="w-full bg-surface-container-low text-on-surface rounded-lg px-3 py-2.5 text-body-sm focus:bg-surface-container-lowest focus:outline-none" id="buyerName" placeholder="Masukkan nama lengkap" required="" type="text" value="Muhammad Fadhil Pratama"/>
</div>
<div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
<div>
<label class="block font-label-md text-label-md text-on-surface-variant mb-1">Alamat Email (Pengiriman E-Tiket)</label>
<input class="w-full bg-surface-container-low text-on-surface rounded-lg px-3 py-2.5 text-body-sm focus:bg-surface-container-lowest focus:outline-none" id="buyerEmail" placeholder="email@domain.com" required="" type="email" value="fadhil.pratama@gmail.com"/>
</div>
<div>
<label class="block font-label-md text-label-md text-on-surface-variant mb-1">Nomor WhatsApp Aktif</label>
<input class="w-full bg-surface-container-low text-on-surface rounded-lg px-3 py-2.5 text-body-sm focus:bg-surface-container-lowest focus:outline-none" id="buyerPhone" placeholder="08xxxxxxxxxx" required="" type="tel" value="081267889920"/>
</div>
</div>
<div>
<label class="block font-label-md text-label-md text-on-surface-variant mb-1">Nomor Induk Kependudukan (NIK KTP - Opsional Verifikasi Cepat)</label>
<input class="w-full bg-surface-container-low text-on-surface rounded-lg px-3 py-2.5 text-body-sm focus:bg-surface-container-lowest focus:outline-none" id="buyerNIK" placeholder="16 digit NIK" type="text" value="1371020904980002"/>
</div>
</div>
</div>
<!-- STEP 3: Ringkasan Biaya & Pembayaran QRIS -->
<div>
<label class="font-label-lg text-label-lg text-on-surface font-bold flex items-center gap-1.5 mb-3">
<span class="w-5 h-5 rounded-full bg-primary text-on-primary inline-flex items-center justify-center text-[12px]">3</span>
                  Ringkasan Biaya &amp; Pembayaran QRIS
                </label>
<!-- Calculation Box -->
<div class="p-4 rounded-xl bg-surface-container space-y-2 text-body-sm">
<div class="flex justify-between text-on-surface-variant">
<span id="summaryTierTitle">VIP Grand Cultural Pass (x1)</span>
<span class="font-semibold text-on-surface" id="summaryTierSubtotal">Rp 75.000</span>
</div>
<div class="flex justify-between text-on-surface-variant">
<span>Biaya Platform Terpadu Pemkot</span>
<span class="font-semibold text-on-surface">Rp 1.000</span>
</div>
<div class="flex justify-between text-on-surface-variant">
<span class="flex items-center gap-1">
                      Pajak Hiburan Daerah (PBJT)
                      <span class="text-[10px] font-label-caps bg-surface-container-highest px-1.5 py-0.5 rounded text-secondary">0% SUBSIDI KOTA</span>
</span>
<span class="font-semibold text-on-surface">Rp 0</span>
</div>
<div class="pt-2 mt-2 flex justify-between items-center text-body-md">
<span class="font-bold text-on-surface">Total Pembayaran</span>
<span class="font-headline-sm text-headline-sm font-extrabold text-primary" id="grandTotalDisplay">Rp 76.000</span>
</div>
</div>
<!-- Payment Methods Info Bar -->
<div class="mt-3 p-3 bg-surface-container-low rounded-lg flex items-center justify-between">
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-secondary text-[22px]">qr_code_scanner</span>
<span class="font-label-md text-label-md text-on-surface font-bold">QRIS Standar Nasional</span>
</div>
<div class="flex items-center gap-1.5 text-on-surface-variant font-label-caps text-label-caps">
<span>Bank Nagari</span> • <span>BCA</span> • <span>GoPay</span> • <span>Dana</span>
</div>
</div>
</div>
<!-- CTA Submit Button -->
<button class="w-full bg-primary-container hover:bg-primary text-on-primary py-3.5 px-4 rounded-xl font-headline-sm text-title-md font-bold shadow-md transition-all flex items-center justify-center gap-2 hover:-translate-y-0.5" type="submit">
<span class="material-symbols-outlined text-[22px] text-secondary-fixed">confirmation_number</span>
<span>Konfirmasi &amp; Terbitkan E-Tiket QRIS</span>
</button>
<div class="flex items-center justify-center gap-2 text-center text-on-surface-variant font-body-sm text-body-sm">
<span class="material-symbols-outlined text-[16px] text-secondary">lock</span>
<span>Enkripsi Sertifikat SSL 256-bit Dinas Kominfo Kota Padang</span>
</div>
</form>
</div>
</div>
</div>
<!-- 4. Digital E-Ticket Result Showcase (Instant QR Verification Section) -->
<div class="mt-space-xl pt-space-lg" id="digital-ticket-preview">
<div class="text-center max-w-2xl mx-auto mb-8">
<span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full font-label-caps text-label-caps bg-secondary/15 text-secondary font-bold uppercase mb-2">
<span class="material-symbols-outlined text-[14px]">verified</span>
            Sistem E-Ticketing Pintar
          </span>
<h2 class="font-headline-lg text-headline-lg text-on-surface font-extrabold tracking-tight">
            Pratinjau Tiket Digital Anda (Instant QR Verification)
          </h2>
<p class="font-body-md text-body-md text-on-surface-variant mt-1">
            Simpan tiket ini pada gawai Anda. Pindai kode QR digital di pintu masuk untuk mencetak gelang akses tanpa perlu mengantre tiket fisik.
          </p>
</div>
<!-- Realistic Masterpiece Digital Ticket Card -->
<div class="max-w-3xl mx-auto bg-surface-container-lowest rounded-2xl shadow-xl overflow-hidden relative">
<!-- Top Ticket Header / Minang Themed Branding -->
<div class="bg-primary text-on-primary p-6 relative overflow-hidden flex flex-col sm:flex-row sm:items-center justify-between gap-4">
<!-- Gonjong Graphic Watermark -->
<div class="absolute -right-6 -bottom-8 opacity-10 pointer-events-none">
<svg fill="currentColor" height="160" viewbox="0 0 100 60" width="240">
<path d="M0 60 L20 20 L50 45 L80 10 L100 60 Z"></path>
</svg>
</div>
<div class="relative z-10 flex items-center gap-3">
<div class="w-12 h-12 rounded-xl bg-on-primary/10 backdrop-blur-md flex items-center justify-center">
<span class="material-symbols-outlined text-secondary-fixed text-[30px]">local_activity</span>
</div>
<div>
<p class="font-label-caps text-label-caps text-secondary-fixed tracking-wider uppercase">Pemerintah Kota Padang • E-Ticket Resmi</p>
<h3 class="font-headline-sm text-headline-sm font-bold tracking-tight text-on-primary">Festival Siti Nurbaya 2025</h3>
</div>
</div>
<div class="relative z-10 text-left sm:text-right">
<span class="font-label-caps text-label-caps text-on-primary-container">KODE BOOKING</span>
<p class="font-headline-sm text-headline-sm font-mono font-bold tracking-wider text-secondary-fixed">RP-SNF-2025-984217</p>
</div>
</div>
<!-- Ticket Body Details & QR Split -->
<div class="p-6 lg:p-8 grid grid-cols-1 md:grid-cols-12 gap-6 items-center">
<!-- Left Info Block (7 cols) -->
<div class="md:col-span-7 space-y-4">
<div class="flex items-center gap-2">
<span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[12px] font-label-caps font-bold bg-surface-container-high text-on-surface">
<span class="w-2 h-2 rounded-full bg-secondary animate-pulse"></span>
                  LUNAS (TERVERIFIKASI SISTEM)
                </span>
<span class="text-body-sm text-on-surface-variant font-medium">Ref: NAGARI-VA-48911</span>
</div>
<div>
<p class="font-label-caps text-label-caps text-on-surface-variant uppercase">Nama Pemegang Tiket</p>
<h4 class="font-headline-sm text-headline-sm text-on-surface font-bold" id="ticketNameDisplay">Muhammad Fadhil Pratama</h4>
<p class="font-body-sm text-body-sm text-on-surface-variant">NIK: 1371020904980002 • 1 Orang (Dewasa)</p>
</div>
<div class="grid grid-cols-2 gap-3 pt-1">
<div>
<p class="font-label-caps text-label-caps text-on-surface-variant uppercase">Kategori Tiket</p>
<p class="font-title-md text-title-md text-primary font-bold" id="ticketTypeDisplay">VIP Grand Cultural Pass</p>
</div>
<div>
<p class="font-label-caps text-label-caps text-on-surface-variant uppercase">Waktu &amp; Tanggal</p>
<p class="font-title-md text-title-md text-on-surface font-bold">18 - 20 Juli 2025</p>
<p class="font-body-sm text-body-sm text-on-surface-variant">Gate Open: 08:00 WIB</p>
</div>
</div>
<div class="p-3 bg-surface-container rounded-lg">
<p class="font-label-caps text-label-caps text-on-surface-variant uppercase">Akses Masuk &amp; Penukaran Gelang</p>
<p class="font-title-md text-title-md text-on-surface font-bold flex items-center gap-1.5 text-primary" id="ticketGateDisplay">
<span class="material-symbols-outlined text-[18px]">door_front</span>
                  Gate 2 - Jembatan Siti Nurbaya Sisi Selatan (Jalur Cepat)
                </p>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-0.5">Termasuk tempat duduk Tribun VIP Sektor A &amp; Bingkisan Souvenir</p>
</div>
</div>
<!-- Right QR Code Authentic Visual Block (5 cols) -->
<div class="md:col-span-5 flex flex-col items-center justify-center p-5 bg-surface-container-low rounded-xl text-center">
<!-- Realistic High-Contrast SVG QR Graphic -->
<div class="relative p-3 bg-surface-container-lowest rounded-xl shadow-md w-48 h-48 flex items-center justify-center">
<svg class="w-full h-full text-on-surface" fill="currentColor" viewbox="0 0 120 120">
<!-- QR Finder Pattern Top-Left -->
<rect fill="#1a1c1b" height="30" rx="3" width="30" x="10" y="10"></rect>
<rect fill="#ffffff" height="18" width="18" x="16" y="16"></rect>
<rect fill="#6b0212" height="8" width="8" x="21" y="21"></rect>
<!-- QR Finder Pattern Top-Right -->
<rect fill="#1a1c1b" height="30" rx="3" width="30" x="80" y="10"></rect>
<rect fill="#ffffff" height="18" width="18" x="86" y="16"></rect>
<rect fill="#6b0212" height="8" width="8" x="91" y="21"></rect>
<!-- QR Finder Pattern Bottom-Left -->
<rect fill="#1a1c1b" height="30" rx="3" width="30" x="10" y="80"></rect>
<rect fill="#ffffff" height="18" width="18" x="16" y="86"></rect>
<rect fill="#6b0212" height="8" width="8" x="21" y="91"></rect>
<!-- QR Data Bits Matrix Simulation -->
<rect fill="#1a1c1b" height="6" width="6" x="45" y="12"></rect>
<rect fill="#1a1c1b" height="6" width="6" x="56" y="12"></rect>
<rect fill="#1a1c1b" height="6" width="6" x="67" y="12"></rect>
<rect fill="#1a1c1b" height="6" width="6" x="45" y="23"></rect>
<rect fill="#1a1c1b" height="6" width="6" x="56" y="34"></rect>
<rect fill="#1a1c1b" height="6" width="6" x="67" y="23"></rect>
<rect fill="#795900" height="8" width="8" x="45" y="45"></rect>
<rect fill="#6b0212" height="8" width="8" x="58" y="45"></rect>
<rect fill="#1a1c1b" height="8" width="8" x="70" y="45"></rect>
<rect fill="#1a1c1b" height="6" width="6" x="15" y="48"></rect>
<rect fill="#1a1c1b" height="6" width="6" x="26" y="58"></rect>
<rect fill="#1a1c1b" height="6" width="6" x="84" y="48"></rect>
<rect fill="#1a1c1b" height="6" width="6" x="95" y="58"></rect>
<rect fill="#1a1c1b" height="6" width="6" x="45" y="60"></rect>
<rect fill="#1a1c1b" height="6" width="6" x="60" y="60"></rect>
<rect fill="#1a1c1b" height="6" width="6" x="72" y="60"></rect>
<rect fill="#1a1c1b" height="6" width="6" x="48" y="80"></rect>
<rect fill="#1a1c1b" height="6" width="6" x="60" y="80"></rect>
<rect fill="#1a1c1b" height="6" width="6" x="48" y="95"></rect>
<rect fill="#1a1c1b" height="6" width="6" x="64" y="95"></rect>
<rect fill="#1a1c1b" height="6" width="6" x="80" y="80"></rect>
<rect fill="#1a1c1b" height="6" width="6" x="94" y="80"></rect>
<rect fill="#1a1c1b" height="6" width="6" x="80" y="95"></rect>
<rect fill="#1a1c1b" height="6" width="6" x="94" y="95"></rect>
<rect fill="#1a1c1b" height="6" width="6" x="105" y="88"></rect>
<!-- Center Minangkabau Brand Mini-Icon -->
<circle cx="60" cy="60" fill="#ffffff" r="11"></circle>
<circle cx="60" cy="60" fill="#6b0212" r="8"></circle>
</svg>
<!-- Scanning Line Laser Animation -->
<div class="absolute inset-x-2 h-0.5 bg-secondary-container shadow-[0_0_8px_rgba(255,198,65,0.8)] top-4 animate-pulse"></div>
</div>
<span class="font-label-caps text-label-caps text-on-surface font-bold tracking-widest mt-2 uppercase">SCAN DI GATE PEMERIKSAAN</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Tunjukkan kode ini kepada petugas</span>
</div>
</div>
<!-- Ticket Bottom Actions Footer -->
<div class="bg-surface-container p-4 px-6 flex flex-wrap items-center justify-between gap-3">
<div class="flex items-center gap-2 text-body-sm text-on-surface-variant">
<span class="material-symbols-outlined text-[18px] text-primary">download_done</span>
<span>Tiket otomatis tersimpan di Akun RuangPadang Anda</span>
</div>
<div class="flex flex-wrap items-center gap-2">
<button class="inline-flex items-center gap-1.5 px-3 py-2 bg-primary text-on-primary rounded-lg font-label-md text-label-md hover:bg-primary-container transition-colors shadow-sm" onclick="alert('Mengunduh PDF E-Tiket Resmi Festival Siti Nurbaya 2025...')" type="button">
<span class="material-symbols-outlined text-[16px]">picture_as_pdf</span>
                Unduh PDF Tiket
              </button>
<button class="inline-flex items-center gap-1.5 px-3 py-2 bg-surface-container-highest text-on-surface rounded-lg font-label-md text-label-md hover:bg-surface-dim transition-colors" onclick="alert('Tiket telah dikirimkan ke nomor WhatsApp Anda.')" type="button">
<span class="material-symbols-outlined text-[16px]">send</span>
                Kirim ke WhatsApp
              </button>
<button class="inline-flex items-center gap-1.5 px-3 py-2 bg-surface-container-highest text-on-surface rounded-lg font-label-md text-label-md hover:bg-surface-dim transition-colors" onclick="alert('Menambahkan tiket ke Google / Apple Wallet')" type="button">
<span class="material-symbols-outlined text-[16px]">account_balance_wallet</span>
                Wallet
              </button>
</div>
</div>
</div>
</div>
<!-- 5. Related / Upcoming Events Section -->
<div class="mt-space-xl pt-space-md">
<div class="flex flex-col sm:flex-row sm:items-end justify-between mb-6 gap-2">
<div>
<span class="font-label-caps text-label-caps uppercase text-secondary font-bold tracking-wider">Agenda Wisata Sumatera Barat</span>
<h2 class="font-headline-lg text-headline-lg text-on-surface font-bold">Event Budaya &amp; Wisata Menarik Lainnya</h2>
</div>
<a class="inline-flex items-center gap-1 text-primary font-label-lg text-label-lg hover:underline" data-path="event-budaya" href="#">
            Lihat Semua Kalender Event 2025
            <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
</a>
</div>
<!-- 3 Cards Grid -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-space-md">
<!-- Card 1 -->
<div class="bg-surface-container-lowest rounded-xl overflow-hidden shadow-sm hover:shadow-md transition-all flex flex-col group">
<div class="relative h-44 overflow-hidden">
<img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" data-alt="International Dragon Boat race festival along flood canal Padang with colorful longboats, energetic athletes rowing, and spectator crowds cheering on green riverbanks." src="https://lh3.googleusercontent.com/aida-public/AB6AXuAc6YEj5tcbY3voC1iEr290OLZCsH0CWBFFtsdjqZET_5-lfb3niZEIfukrnbpsUqGNohzmXkBa74-s1_5vKN0zPXDarTNH1_Dl-nvLRN0r4d1g9F2pYuUE_eFWhVyKALoLfn4POulR6ckbCg1Cm0EJllzi2Em4H_UVNcqnYMjRqMqnnwH-QjFWZ48SkGJGjl2P9RixpV_tmWLV3cBznhIa-KkplVYdmlO0FG0mqI-15Gz0rjFmUhfGmg"/>
<div class="absolute top-3 left-3 bg-primary text-on-primary font-label-caps text-label-caps px-2.5 py-1 rounded shadow">
                Agustus 2025
              </div>
</div>
<div class="p-5 flex flex-col flex-1 justify-between">
<div>
<span class="font-body-sm text-body-sm text-secondary font-semibold">Kompetisi Olahraga Tradisi</span>
<h3 class="font-title-md text-title-md text-on-surface font-bold mt-1 group-hover:text-primary transition-colors">
                  Padang International Dragon Boat Festival 2025
                </h3>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-2 line-clamp-2">
                  Pertandingan akbar perahu naga melibatkan kontingen dari 12 negara se-Asia Pasifik di Banjir Kanal GOR H. Agus Salim.
                </p>
</div>
<div class="pt-4 mt-4 flex items-center justify-between">
<span class="font-body-sm text-body-sm text-on-surface-variant flex items-center gap-1">
<span class="material-symbols-outlined text-[16px] text-primary">pin_drop</span>
                  GOR H. Agus Salim
                </span>
<a class="font-label-md text-label-md text-primary hover:underline font-bold" href="#">Detail Event →</a>
</div>
</div>
</div>
<!-- Card 2 -->
<div class="bg-surface-container-lowest rounded-xl overflow-hidden shadow-sm hover:shadow-md transition-all flex flex-col group">
<div class="relative h-44 overflow-hidden">
<img class="w-full h-44 object-cover group-hover:scale-105 transition-transform duration-300" data-alt="Vibrant outdoor artisanal coffee and Minangkabau gastronomic food festival at Muaro Lasak beach in Padang, with barista manual brew stations, coastal sunset, and visitors savoring delicacies." src="https://lh3.googleusercontent.com/aida-public/AB6AXuAnuyjj515tasoChlX61rkvtbwE-pg5b2zL9mqWsolq-eoYn5p-4XylbLhnDrxxWH0n73iCbUDDK1Lu4RhnViGI5GJ-9umP_BZsfGN3JtvmsQp2p96kBlVL8uoF-brBQ4AHLV3fvi8FWYudvb_FQ65zm_wJTHHlf8x1vp3CXsoTUpRfcI61hRDbv9JQpZcKNJoSuC54Dt61U7-r6g2gzz26dx8UcN6pTM9idgrZx1DpRUAfJ10xiuAHpA"/>
<div class="absolute top-3 left-3 bg-secondary text-on-secondary font-label-caps text-label-caps px-2.5 py-1 rounded shadow">
                September 2025
              </div>
</div>
<div class="p-5 flex flex-col flex-1 justify-between">
<div>
<span class="font-body-sm text-body-sm text-secondary font-semibold">Gastronomi &amp; Kopi Nusantara</span>
<h3 class="font-title-md text-title-md text-on-surface font-bold mt-1 group-hover:text-primary transition-colors">
                  Minang Culinary &amp; Coastal Coffee Festival
                </h3>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-2 line-clamp-2">
                  Eksplorasi cita rasa kopi Solok Radjo, Kopi Kawa Daun, serta ragam kuliner pesisir legendaris dari 50 tenant terkurasi.
                </p>
</div>
<div class="pt-4 mt-4 flex items-center justify-between">
<span class="font-body-sm text-body-sm text-on-surface-variant flex items-center gap-1">
<span class="material-symbols-outlined text-[16px] text-primary">pin_drop</span>
                  Muaro Lasak Padang
                </span>
<a class="font-label-md text-label-md text-primary hover:underline font-bold" href="#">Detail Event →</a>
</div>
</div>
</div>
<!-- Card 3 -->
<div class="bg-surface-container-lowest rounded-xl overflow-hidden shadow-sm hover:shadow-md transition-all flex flex-col group">
<div class="relative h-44 overflow-hidden">
<img class="w-full h-44 object-cover group-hover:scale-105 transition-transform duration-300" data-alt="Evening outdoor acoustic music concert at Danau Cimpago Padang beach lake with glowing fairy lights, acoustic guitarists, warm community seating on wooden decks under starry sky." src="https://lh3.googleusercontent.com/aida-public/AB6AXuDpuuDKAZBif3kY0DN1TyNiT40N-xeWwyC3rL9YD2UuvF8Vp3PKnQJiZUbDtAuHfQ1YRrXiSo3zYf0KFboj_1b8o-K3x8CUuqVp5xboTT9wzwmGbKPUsuPfOa_24LFan_CYF17-_NQUzPTuhHEqKElqkjniiESNDpr8kYIZUxUjSAWfwQIwJGYEpSgWHL3veU8044K1ZLuKMyjMm-SPYW6ERckAfVc2v4XzQoXUOP1xI9THxz0lXyL6dQ"/>
<div class="absolute top-3 left-3 bg-tertiary-container text-on-tertiary font-label-caps text-label-caps px-2.5 py-1 rounded shadow">
                Oktober 2025
              </div>
</div>
<div class="p-5 flex flex-col flex-1 justify-between">
<div>
<span class="font-body-sm text-body-sm text-secondary font-semibold">Seni Musik &amp; Komunitas</span>
<h3 class="font-title-md text-title-md text-on-surface font-bold mt-1 group-hover:text-primary transition-colors">
                  Serenade Danau Cimpago &amp; Akustik Pesisir
                </h3>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-2 line-clamp-2">
                  Konser intim senja dengan iringan musik pop Minang akustik, instalasi seni instalasi bambu, dan pasar malam kreatif anak muda.
                </p>
</div>
<div class="pt-4 mt-4 flex items-center justify-between">
<span class="font-body-sm text-body-sm text-on-surface-variant flex items-center gap-1">
<span class="material-symbols-outlined text-[16px] text-primary">pin_drop</span>
                  Danau Cimpago Purus
                </span>
<a class="font-label-md text-label-md text-primary hover:underline font-bold" href="#">Detail Event →</a>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
<!-- Interactive JavaScript Logic -->
<script>
    let currentTicketPrice = 75000;
    let currentTicketName = 'VIP Grand Cultural Pass';
    let ticketQty = 1;
    const adminFee = 1000;

    function formatRupiah(number) {
      return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(number);
    }

    function updateTicketTier(tierKey, price, tierName) {
      currentTicketPrice = price;
      currentTicketName = tierName;
      document.getElementById('selectedTierLabel').textContent = tierName.split('(')[0] + 'Dipilih';
      recalculateTotals();
    }

    function adjustTicketQty(change) {
      const newQty = ticketQty + change;
      if (newQty >= 1 && newQty <= 5) {
        ticketQty = newQty;
        document.getElementById('ticketQtyDisplay').textContent = ticketQty;
        recalculateTotals();
      }
    }

    function recalculateTotals() {
      const subtotal = currentTicketPrice * ticketQty;
      const total = subtotal + adminFee;

      document.getElementById('summaryTierTitle').textContent = currentTicketName + ' (x' + ticketQty + ')';
      document.getElementById('summaryTierSubtotal').textContent = formatRupiah(subtotal);
      document.getElementById('grandTotalDisplay').textContent = formatRupiah(total);
    }

    function handleBookingSubmit(event) {
      event.preventDefault();

      const buyerName = document.getElementById('buyerName').value.trim() || 'Pengunjung Festival';
      const gateChoice = document.getElementById('preferredGate').value;

      // Update Digital Ticket Preview dynamically
      document.getElementById('ticketNameDisplay').textContent = buyerName;
      document.getElementById('ticketTypeDisplay').textContent = currentTicketName + ' (' + ticketQty + ' Tiket)';
      document.getElementById('ticketGateDisplay').innerHTML = '<span class="material-symbols-outlined text-[18px]">door_front</span> ' + gateChoice;

      // Smooth scroll to digital ticket
      const ticketElement = document.getElementById('digital-ticket-preview');
      if (ticketElement) {
        ticketElement.scrollIntoView({ behavior: 'smooth' });
      }
    }
  </script>
</div>
@endsection
