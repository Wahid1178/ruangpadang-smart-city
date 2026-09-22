@extends('layouts.app')

@section('title', 'Kuliner Khas Minang')

@section('content')

{{-- PASTE ISI UTAMA DARI code.html DI SINI --}}
<!-- Top Breadcrumb & Hero Masthead -->
<section class="w-full bg-surface-container-low/60 pb-space-xl">
<div class="max-w-[1280px] mx-auto px-6 lg:px-margin pt-6">
<!-- Breadcrumb Bar -->
<nav aria-label="Breadcrumb" class="flex items-center gap-space-xs text-on-surface-variant font-label-md text-label-md mb-6">
<a class="hover:text-primary transition-colors flex items-center gap-1" data-path="beranda" href="#">
<span class="material-symbols-outlined text-[16px]">home</span>
<span>Beranda</span>
</a>
<span class="text-outline">/</span>
<span class="text-primary font-bold">Kuliner Khas Minangkabau</span>
</nav>
<!-- Editorial Intro Header -->
<div class="grid grid-cols-1 lg:grid-cols-12 gap-space-lg items-end">
<div class="lg:col-span-8 flex flex-col gap-space-sm">
<div class="inline-flex items-center gap-space-xs px-3 py-1.5 rounded-full bg-secondary-fixed text-on-secondary-fixed text-label-caps font-label-caps w-fit tracking-wider uppercase shadow-sm">
<span class="material-symbols-outlined text-[16px] text-secondary">workspace_premium</span>
<span>Pusaka Gastronomi Nusantara &amp; Warisan Budaya Dunia UNESCO</span>
</div>
<h1 class="font-display-hero text-headline-xl lg:text-display-hero text-primary tracking-tight font-extrabold leading-tight">
            Jelajahi Cita Rasa Otentik &amp; Rumah Makan Legendaris Ranah Minang
          </h1>
<p class="font-body-lg text-body-lg text-on-surface-variant max-w-3xl leading-relaxed mt-1">
            Dari rendang kayu bakar yang kaya rempah, gulai kepala kakap pesisir, teh talua berenergi, hingga kelembutan es durian legendaris di Kota Tua. Temukan direktori tempat makan terverifikasi dengan cita rasa asli warisan leluhur Minangkabau.
          </p>
</div>
<!-- Quick Civic Stats Pill Box -->
<div class="lg:col-span-4 flex flex-col gap-3">
<div class="bg-surface-container-lowest p-5 rounded-xl shadow-md flex flex-col gap-3">
<div class="flex items-center justify-between pb-2">
<span class="font-label-caps text-label-caps uppercase text-secondary font-bold tracking-wider">Verifikasi Gastronomi Resmi</span>
<span class="inline-flex items-center gap-1 text-[11px] font-bold text-on-surface-variant bg-surface-container px-2 py-0.5 rounded-full">
<span class="w-2 h-2 rounded-full bg-primary animate-ping"></span> Live Data
              </span>
</div>
<div class="grid grid-cols-2 gap-3">
<div class="p-3 bg-surface-container-low rounded-lg">
<div class="font-headline-sm text-headline-sm text-primary font-bold">120+</div>
<div class="font-body-sm text-body-sm text-on-surface-variant leading-tight">Kuliner Terdaftar</div>
</div>
<div class="p-3 bg-surface-container-low rounded-lg">
<div class="font-headline-sm text-headline-sm text-secondary font-bold">35+</div>
<div class="font-body-sm text-body-sm text-on-surface-variant leading-tight">Legenda &gt;30 Thn</div>
</div>
<div class="p-3 bg-surface-container-low rounded-lg">
<div class="font-headline-sm text-headline-sm text-primary font-bold">100%</div>
<div class="font-body-sm text-body-sm text-on-surface-variant leading-tight">Halal Terverifikasi</div>
</div>
<div class="p-3 bg-surface-container-low rounded-lg">
<div class="font-headline-sm text-headline-sm text-secondary font-bold">15 Titik</div>
<div class="font-body-sm text-body-sm text-on-surface-variant leading-tight">Sentra Kuliner Malam</div>
</div>
</div>
</div>
</div>
</div>
</div>
</section>
<!-- Advanced Interactive Filter & Search Bar Section -->
<section class="w-full -mt-7 relative z-20">
<div class="max-w-[1280px] mx-auto px-6 lg:px-margin">
<div class="bg-surface-container-lowest rounded-xl shadow-xl p-5 md:p-6 flex flex-col gap-space-md">
<!-- Search Input Bar -->
<div class="flex flex-col md:flex-row items-center gap-3">
<div class="relative flex-1 w-full">
<span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-on-surface-variant text-[22px]">search</span>
<input class="w-full h-12 pl-12 pr-4 rounded-lg bg-surface-container-low text-on-surface font-body-md text-body-md placeholder:text-outline focus:outline-none focus:bg-surface-container-lowest transition-all" placeholder="Cari rendang, gulai tunjang, sate padang, katupek pitalah, es durian, ayam pop..." type="text"/>
</div>
<button class="w-full md:w-auto h-12 px-7 bg-primary-container text-on-primary hover:bg-primary rounded-lg font-label-lg text-label-lg transition-all shadow-md flex items-center justify-center gap-2" type="button">
<span class="material-symbols-outlined text-[20px]">manage_search</span>
<span>Cari Kuliner</span>
</button>
</div>
<!-- Filter Category Horizontal Pills -->
<div class="flex items-center gap-2 overflow-x-auto pb-1 scrollbar-none">
<button class="whitespace-nowrap px-4 py-2 rounded-full bg-primary text-on-primary font-label-md text-label-md flex items-center gap-1.5 shadow-sm" type="button">
<span>Semua Ragam</span>
<span class="bg-secondary text-on-secondary px-2 py-0.5 rounded-full text-[11px] font-bold">120</span>
</button>
<button class="whitespace-nowrap px-4 py-2 rounded-full bg-surface-container-low hover:bg-surface-container text-on-surface font-label-md text-label-md transition-colors flex items-center gap-1.5" type="button">
<span>Rumah Makan Padang</span>
<span class="text-on-surface-variant text-[11px] font-semibold">42</span>
</button>
<button class="whitespace-nowrap px-4 py-2 rounded-full bg-surface-container-low hover:bg-surface-container text-on-surface font-label-md text-label-md transition-colors flex items-center gap-1.5" type="button">
<span>Sate &amp; Soto Padang</span>
<span class="text-on-surface-variant text-[11px] font-semibold">24</span>
</button>
<button class="whitespace-nowrap px-4 py-2 rounded-full bg-surface-container-low hover:bg-surface-container text-on-surface font-label-md text-label-md transition-colors flex items-center gap-1.5" type="button">
<span>Sarapan &amp; Kudapan Tradisional</span>
<span class="text-on-surface-variant text-[11px] font-semibold">28</span>
</button>
<button class="whitespace-nowrap px-4 py-2 rounded-full bg-surface-container-low hover:bg-surface-container text-on-surface font-label-md text-label-md transition-colors flex items-center gap-1.5" type="button">
<span>Seafood Pesisir</span>
<span class="text-on-surface-variant text-[11px] font-semibold">18</span>
</button>
<button class="whitespace-nowrap px-4 py-2 rounded-full bg-surface-container-low hover:bg-surface-container text-on-surface font-label-md text-label-md transition-colors flex items-center gap-1.5" type="button">
<span>Minuman &amp; Es Durian</span>
<span class="text-on-surface-variant text-[11px] font-semibold">16</span>
</button>
</div>
<!-- Advanced Select Dropdowns -->
<div class="grid grid-cols-2 md:grid-cols-5 gap-3 pt-2">
<!-- Filter 1: Kawasan -->
<div class="flex flex-col gap-1 col-span-2 sm:col-span-1">
<label class="font-label-caps text-label-caps text-on-surface-variant uppercase">Kawasan / Sentra</label>
<select class="h-10 px-3 rounded-lg bg-surface text-on-surface font-body-sm text-body-sm focus:outline-none">
<option value="all">Semua Kawasan</option>
<option value="pondok">Pasar Gadang &amp; Pondok</option>
<option value="taplau">Pantai Padang (Taplau)</option>
<option value="padang-barat">Padang Barat</option>
<option value="padang-timur">Padang Timur</option>
<option value="kuranji">Kuranji &amp; Sekitarnya</option>
</select>
</div>
<!-- Filter 2: Kisaran Harga -->
<div class="flex flex-col gap-1">
<label class="font-label-caps text-label-caps text-on-surface-variant uppercase">Rentang Harga</label>
<select class="h-10 px-3 rounded-lg bg-surface text-on-surface font-body-sm text-body-sm focus:outline-none">
<option value="all">Semua Harga</option>
<option value="budget">Hemat (&lt; Rp 30rb)</option>
<option value="mid">Menengah (Rp 30 - 70rb)</option>
<option value="lux">Eksklusif (&gt; Rp 70rb)</option>
</select>
</div>
<!-- Filter 3: Ciri Khas -->
<div class="flex flex-col gap-1">
<label class="font-label-caps text-label-caps text-on-surface-variant uppercase">Ciri Khas Minang</label>
<select class="h-10 px-3 rounded-lg bg-surface text-on-surface font-body-sm text-body-sm focus:outline-none">
<option value="all">Semua Ciri Khas</option>
<option value="legend">Legendaris &gt;40 Tahun</option>
<option value="lado-ijo">Sambal Lado Ijo Ikonik</option>
<option value="hidang">Tradisi Hidang Meja</option>
<option value="kayu">Masak Kayu Bakar</option>
</select>
</div>
<!-- Filter 4: Status Jam -->
<div class="flex flex-col gap-1">
<label class="font-label-caps text-label-caps text-on-surface-variant uppercase">Status Jam Buka</label>
<select class="h-10 px-3 rounded-lg bg-surface text-on-surface font-body-sm text-body-sm focus:outline-none">
<option value="open">Buka Sekarang</option>
<option value="all">Semua Jam</option>
<option value="24h">Buka 24 Jam</option>
<option value="subuh">Sarapan Pagi / Subuh</option>
</select>
</div>
<!-- Filter 5: Urutkan -->
<div class="flex flex-col gap-1">
<label class="font-label-caps text-label-caps text-on-surface-variant uppercase">Urutkan Berdasarkan</label>
<select class="h-10 px-3 rounded-lg bg-surface text-on-surface font-body-sm text-body-sm focus:outline-none font-semibold text-primary">
<option value="pop">Rekomendasi Warga</option>
<option value="rating">Rating Tertinggi</option>
<option value="oldest">Paling Melegenda</option>
</select>
</div>
</div>
</div>
</div>
</section>
<!-- 6 Pilar Gastronomi Ikonik Ranah Minang Showcase -->
<section class="w-full py-space-xl">
<div class="max-w-[1280px] mx-auto px-6 lg:px-margin">
<div class="flex flex-col md:flex-row md:items-end justify-between mb-8 gap-4">
<div>
<span class="text-secondary font-label-caps text-label-caps tracking-widest uppercase font-bold">Ikon Warisan Rasa</span>
<h2 class="font-headline-lg text-headline-lg text-on-surface font-bold">6 Pilar Kuliner Utama Kota Padang</h2>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant max-w-md">
          Kenali spektrum rasa otentik Minangkabau sebelum memulai penjelajahan rasa di kedai-kedai pusaka Kota Padang.
        </p>
</div>
<!-- Horizontal Cards Carousel Grid -->
<div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
<!-- Pilar 1 -->
<div class="group bg-surface-container-lowest rounded-xl p-3.5 shadow-sm hover:shadow-md transition-all flex flex-col gap-2">
<div class="relative w-full h-28 rounded-lg overflow-hidden">
<img alt="Nasi Padang Hidang Meja" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" data-alt="A grand Minangkabau feast table with multi-tiered stacked porcelain plates filled with rich beef rendang, curry jackfruit, and sambal in vibrant natural lighting, authentic Padang restaurant interior style with deep maroon and warm gold accents." src="https://lh3.googleusercontent.com/aida-public/AB6AXuCZ5DAnHiMvH7QgBE5yJSrHYPz_rbO2Zrjmo8aKn9Wbnh0NRaeG0RczbQPBvGRvNtlANqAWPjTi7rq9YXUnjy-gmO-CSsrrw9cpA2DSStiIxGU9_nMbhl26hfe15_11jrrGvC-9pPaGVU256qjpewaCaVmqfVlAhfPIKpnsQrcK0wdnf23PEq6PnQDjLjiBmY-XS_QKZqT6yUOHeeoIP7BkePo4ID-OxO4ogeZUlxiTL6B3GKTXl847tQ"/>
<span class="absolute bottom-1.5 left-1.5 bg-primary/90 text-on-primary text-[10px] font-bold px-2 py-0.5 rounded">Ikonik #1</span>
</div>
<h3 class="font-title-md text-[14px] text-on-surface font-bold group-hover:text-primary transition-colors leading-tight">Nasi Padang Hidang</h3>
<p class="font-body-sm text-[12px] text-on-surface-variant line-clamp-2">Seni susunan piring bertingkat dengan puluhan gulai rempah pekat.</p>
</div>
<!-- Pilar 2 -->
<div class="group bg-surface-container-lowest rounded-xl p-3.5 shadow-sm hover:shadow-md transition-all flex flex-col gap-2">
<div class="relative w-full h-28 rounded-lg overflow-hidden">
<img alt="Sate Padang Rempah" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" data-alt="Close up of traditional Padang beef tongue satay skewers bathed in thick aromatic golden yellow turmeric spice sauce garnished with crispy fried shallots, food photography, vibrant contrast." src="https://lh3.googleusercontent.com/aida-public/AB6AXuAyQR6o0T_fKIsCk25FtgYuh6CNtX-vNx-fCLE1xZaOfAjTcyKrlZg1QZlSXl33SpbbR21WA_tZY51F6YUcxoP6X0Is5ZN2Kbj_7HjbhuceDb4XfNwRmCkuh31FYAmG4rD67NlUUebNvjcbY8LYnueW2OiJfr0z2pLnIyh7jEdiZh6Rlm0bmI7CciOkE6i1baSxg8tvYjEM8q0NN9fcgwYCE4SMh-jfWeGZ17JUvuuDQVVcG-N1osejMg"/>
<span class="absolute bottom-1.5 left-1.5 bg-primary/90 text-on-primary text-[10px] font-bold px-2 py-0.5 rounded">Ikonik #2</span>
</div>
<h3 class="font-title-md text-[14px] text-on-surface font-bold group-hover:text-primary transition-colors leading-tight">Sate Kuah Rempah</h3>
<p class="font-body-sm text-[12px] text-on-surface-variant line-clamp-2">Daging lidah sapi berpadu kuah kental beras bercita rasa pedas gurih.</p>
</div>
<!-- Pilar 3 -->
<div class="group bg-surface-container-lowest rounded-xl p-3.5 shadow-sm hover:shadow-md transition-all flex flex-col gap-2">
<div class="relative w-full h-28 rounded-lg overflow-hidden">
<img alt="Sarapan Katupek Tradisional" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" data-alt="Traditional Minangkabau breakfast rice cake katupek pitalah with spicy jackfruit and fern curry topped with pink kerupuk crackers in morning soft sunlight on wooden table." src="https://lh3.googleusercontent.com/aida-public/AB6AXuB2zsS5a88l5OSYEXCtB9R2SS52n2hmhWK4F2VWsKQ4rWe0SRbeurWzzhMxOQHkxSnXHBTjsAG8N-9gEGbl1ukSa1mzWVjRxUvSZd2OvQITNvA1TPq7GFV937PbwpLKwZ-tqJOWKfAopZC4H1x-q5ZfNpGS_vqcfoR_E_TsbShrvVrqsgKMrFJVoLC-CcMQyhU6Pjc8Ko3mUGmGZDVGEyHe14jpo-Pl0ajLvHjNVJHA9LR1ErVOM_KlPQ"/>
<span class="absolute bottom-1.5 left-1.5 bg-primary/90 text-on-primary text-[10px] font-bold px-2 py-0.5 rounded">Ikonik #3</span>
</div>
<h3 class="font-title-md text-[14px] text-on-surface font-bold group-hover:text-primary transition-colors leading-tight">Sarapan Tradisional</h3>
<p class="font-body-sm text-[12px] text-on-surface-variant line-clamp-2">Katupek Pitalah dan gulai cubadak paku disiram kerupuk merah.</p>
</div>
<!-- Pilar 4 -->
<div class="group bg-surface-container-lowest rounded-xl p-3.5 shadow-sm hover:shadow-md transition-all flex flex-col gap-2">
<div class="relative w-full h-28 rounded-lg overflow-hidden">
<img alt="Teh Talua Berbusa" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" data-alt="Artisanal Teh Talua in a clear glass showing distinct layered gradients with thick velvety foam on top, a fresh lime wedge beside it, warm cinematic illumination." src="https://lh3.googleusercontent.com/aida-public/AB6AXuC70CpXDG7NjzlF7LoM_wavDImG9BiaSrdRrVH2Z7N8VlrMUDwd50o9jt5sLi_BCQfX67zeeE85bHzG5GN1Pu-BSzXQubItafyytbnrDGgicczqHcj86vrzdJc8r7cjg6KTr1VDEHIzhDZAjGDu3XZPWmGEvhXG3Hf6r4_pzdbuJfC9bHaFks6s4ergo4xE6RB7gOd0Gok3y4aaivaRClSs0yBbIwnje1O_tklm-iiES0ZBTQQif5SLig"/>
<span class="absolute bottom-1.5 left-1.5 bg-primary/90 text-on-primary text-[10px] font-bold px-2 py-0.5 rounded">Ikonik #4</span>
</div>
<h3 class="font-title-md text-[14px] text-on-surface font-bold group-hover:text-primary transition-colors leading-tight">Teh Talua 5 Tingkat</h3>
<p class="font-body-sm text-[12px] text-on-surface-variant line-clamp-2">Kocokan telur bebek, teh hitam pekat dan kesegaran perasan jeruk nipis.</p>
</div>
<!-- Pilar 5 -->
<div class="group bg-surface-container-lowest rounded-xl p-3.5 shadow-sm hover:shadow-md transition-all flex flex-col gap-2">
<div class="relative w-full h-28 rounded-lg overflow-hidden">
<img alt="Es Durian Padang" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" data-alt="Generous bowl of legendary Padang durian shaved ice dessert with creamy fresh durian pulp, chocolate drizzle, grass jelly and sweet rice noodles in a lively cafe setting." src="https://lh3.googleusercontent.com/aida-public/AB6AXuCXhB5eDEBCq2TeQ72czGuRmCb7W7yelJG3FucfE9WzTT3fuUpmet6ek2Pm2ge9pp7zjW7tomOzDYukMOh5-rWMcKF_xmFOxmzyEC0vrroySIfvj6uct1knRWdL26uEqQwkKjHkf0KaIag50Jafe-M_qME5Uf7aPHjWpU29B5qm8moR04PePaDH7tcMoFilHcsnsm1O8ePCYT0zqVriNJPlckGMpFVB0fkVh3Wt_12ZJM7F3d9K4CpFJw"/>
<span class="absolute bottom-1.5 left-1.5 bg-primary/90 text-on-primary text-[10px] font-bold px-2 py-0.5 rounded">Ikonik #5</span>
</div>
<h3 class="font-title-md text-[14px] text-on-surface font-bold group-hover:text-primary transition-colors leading-tight">Es Durian Asli</h3>
<p class="font-body-sm text-[12px] text-on-surface-variant line-clamp-2">Durian murni melimpah, tebak beras, jelly, dan sirup cokelat pekat.</p>
</div>
<!-- Pilar 6 -->
<div class="group bg-surface-container-lowest rounded-xl p-3.5 shadow-sm hover:shadow-md transition-all flex flex-col gap-2">
<div class="relative w-full h-28 rounded-lg overflow-hidden">
<img alt="Balado Ikan &amp; Belut" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" data-alt="Crisp fried eel dendeng and coastal fish coated with crushed red balado chili and steam rice, high resolution culinary photography with vivid red spices." src="https://lh3.googleusercontent.com/aida-public/AB6AXuBd_4eyCvJ82VI997XgQ-QT2OOxu9mLabOIthWmU3mZeoA80N_kb24Rw_F6RkLq2XtFzpo3XRJed0-zIB6l9Kg6mPUKH3XXFTG4Fir2nBpa2xQA6sbIkVs0A2PxlBLOEXaNlCWiz5mrZt0m2xRiWnLSsTrr76nFvl0zW_Xn992FVLzyVblkjIyA3lx4LX-GtigkXcRT5KilW6nlYPnpnN2e1PulQXKKi0ufHEmLI5drpxLwaHC8RLNs_w"/>
<span class="absolute bottom-1.5 left-1.5 bg-primary/90 text-on-primary text-[10px] font-bold px-2 py-0.5 rounded">Ikonik #6</span>
</div>
<h3 class="font-title-md text-[14px] text-on-surface font-bold group-hover:text-primary transition-colors leading-tight">Balado Laut Pesisir</h3>
<p class="font-body-sm text-[12px] text-on-surface-variant line-clamp-2">Goreng belut garing dan ikan bilih lado mudo khas pesisir Ranah.</p>
</div>
</div>
</div>
</section>
<!-- Katalog Tempat Makan Legendaris Terverifikasi (6 Detail Cards) -->
<section class="w-full py-6">
<div class="max-w-[1280px] mx-auto px-6 lg:px-margin">
<div class="flex flex-col md:flex-row md:items-center justify-between pb-6 gap-3">
<div>
<span class="font-label-caps text-label-caps text-primary font-bold uppercase tracking-wider">Direktori Resmi RuangPadang</span>
<h2 class="font-headline-lg text-headline-lg text-on-surface font-bold">Rekomendasi Rumah Makan Legendaris Kota Padang</h2>
</div>
<div class="flex items-center gap-2">
<span class="font-body-sm text-body-sm text-on-surface-variant">Menampilkan <strong class="text-on-surface">6 dari 120</strong> Tempat Makan Terpilih</span>
</div>
</div>
<!-- Grid Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
<!-- CARD 1: RM Selamat -->
<div class="bg-surface-container-lowest rounded-xl overflow-hidden shadow-md hover:shadow-xl transition-all duration-300 flex flex-col group">
<!-- Image & Floating Badges -->
<div class="relative w-full h-56 overflow-hidden">
<img alt="RM Selamat Padang" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" data-alt="A historic Minang Padang restaurant banquet table featuring classic ayam pop cooked in coconut water and caramelised black beef rendang with traditional ceramic plates, warm ambiance." src="https://lh3.googleusercontent.com/aida-public/AB6AXuBtHpGn_--ZojQ9riGBAZcExhvld-FqTgOqoQ3WEaHqCYvtsJK511CBgPm0UaRmUy3myLnPUa4aG-REkI1rvE9a2i_1deIPeKB9ZRavKjYLzHCEYAfpbyJpnBnJOVwNJaHAbGeOUHxtHt3so1SaXGcZ-3PobSHy8XTUKNRodne8Ze1JK9DG5s2yxU2tBr2-etjLsVIknUpXEbB8xr1tyG4lA_MV8YMEimnP2WxPPEwzS5ENMTaj2DHdUw"/>
<div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent"></div>
<div class="absolute top-3 left-3 flex flex-wrap gap-1.5">
<span class="px-2.5 py-1 rounded-full bg-secondary-fixed text-on-secondary-fixed font-label-caps text-label-caps font-bold shadow-sm">
                Sejak 1949 • 76 Tahun
              </span>
<span class="px-2.5 py-1 rounded-full bg-surface-container-lowest/90 backdrop-blur-md text-primary font-label-caps text-label-caps font-bold shadow-sm">
                RM Tertua
              </span>
</div>
<button aria-label="Simpan ke Favorit" class="absolute top-3 right-3 w-8 h-8 rounded-full bg-surface-container-lowest/90 backdrop-blur-md flex items-center justify-center text-on-surface hover:text-primary transition-colors" type="button">
<span class="material-symbols-outlined text-[18px]">favorite</span>
</button>
<div class="absolute bottom-3 left-3 right-3 flex items-center justify-between text-on-primary">
<span class="inline-flex items-center gap-1 font-label-caps text-label-caps bg-emerald-700/90 px-2 py-0.5 rounded text-white font-semibold">
<span class="w-1.5 h-1.5 rounded-full bg-white animate-pulse"></span> Buka Sekarang (08:00 - 21:00)
              </span>
<span class="font-label-md text-label-md font-bold bg-black/40 backdrop-blur-sm px-2 py-0.5 rounded">Rp 35rb - 85rb</span>
</div>
</div>
<!-- Card Content Body -->
<div class="p-5 flex flex-col flex-1 gap-space-sm">
<div class="flex items-start justify-between gap-2">
<div>
<span class="text-[12px] font-bold text-secondary tracking-wide uppercase">Rumah Makan Padang Pusaka</span>
<h3 class="font-title-md text-[18px] text-on-surface font-bold group-hover:text-primary transition-colors">RM Selamat</h3>
</div>
<div class="flex items-center gap-1 bg-surface-container-low px-2 py-1 rounded-lg">
<span class="material-symbols-outlined text-[16px] text-secondary" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="font-label-md text-label-md font-bold text-on-surface">4.9</span>
<span class="text-[11px] text-on-surface-variant">(3.4k)</span>
</div>
</div>
<!-- Address line -->
<div class="flex items-center gap-1.5 text-on-surface-variant font-body-sm text-[13px]">
<span class="material-symbols-outlined text-[16px] text-primary shrink-0">location_on</span>
<span class="truncate">Jl. Pasar Gadang No. 42, Batang Arau (Kota Tua)</span>
</div>
<!-- Specialties -->
<div class="flex flex-col gap-1 pt-1">
<span class="font-label-caps text-[10px] uppercase text-outline tracking-wider">Menu Andalan:</span>
<div class="flex flex-wrap gap-1">
<span class="px-2 py-0.5 rounded bg-surface-container text-on-surface text-[12px]">Ayam Pop Minyak Kelapa</span>
<span class="px-2 py-0.5 rounded bg-surface-container text-on-surface text-[12px]">Rendang Hitam Darek</span>
<span class="px-2 py-0.5 rounded bg-surface-container text-on-surface text-[12px]">Gulai Cancang</span>
</div>
</div>
<!-- Facility Badges -->
<div class="flex items-center gap-3 pt-2 text-on-surface-variant text-[12px]">
<span class="flex items-center gap-1"><span class="material-symbols-outlined text-[14px] text-primary">ac_unit</span> Ber-AC</span>
<span class="flex items-center gap-1"><span class="material-symbols-outlined text-[14px] text-primary">mosque</span> Musholla</span>
<span class="flex items-center gap-1"><span class="material-symbols-outlined text-[14px] text-primary">verified</span> Halal MUI</span>
</div>
<!-- Action Buttons -->
<div class="mt-auto pt-4 grid grid-cols-2 gap-2">
<button class="h-10 px-3 rounded-lg bg-surface-container hover:bg-surface-container-high text-primary font-label-md text-label-md transition-colors flex items-center justify-center gap-1" type="button">
<span class="material-symbols-outlined text-[16px]">menu_book</span>
<span>Lihat Menu</span>
</button>
<button class="h-10 px-3 rounded-lg bg-primary-container text-on-primary hover:bg-primary font-label-md text-label-md transition-colors flex items-center justify-center gap-1" type="button">
<span class="material-symbols-outlined text-[16px]">directions</span>
<span>Peta Rute</span>
</button>
</div>
</div>
</div>
<!-- CARD 2: Sate Padang Mak Syukur / Simpang Kinol -->
<div class="bg-surface-container-lowest rounded-xl overflow-hidden shadow-md hover:shadow-xl transition-all duration-300 flex flex-col group">
<div class="relative w-full h-56 overflow-hidden">
<img alt="Sate Padang Simpang Kinol" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" data-alt="Appetizing Sate Padang beef tongue skewers soaked under thick golden curry sauce with fried onions, steam rising against an evening street food scene in Padang." src="https://lh3.googleusercontent.com/aida-public/AB6AXuBQkOIinwA-PDMhG5JliME2jmePWMnGAukyQEw9MPC5jUhVI2SZ5xh6Npdgq3iDDpY_YuX-EoTBznWl-v7hNsRqP3rVwlD3ja5TUmWm6mWYuZ9bBS6Zus6uZLmM5FiPv1dJtiOdKb-OxCXBPjTF39oOfLQM4b-qu80KZy9lhBlljWxT1Shj8NyseOL_tg8uFgt03wdA2L9suwXpkOu-pUP9AorvkKBcUlxOVF3hOJlHVTU19BdcEtQhPQ"/>
<div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent"></div>
<div class="absolute top-3 left-3 flex flex-wrap gap-1.5">
<span class="px-2.5 py-1 rounded-full bg-secondary-fixed text-on-secondary-fixed font-label-caps text-label-caps font-bold shadow-sm">
                Kuliner Malam Terfavorit
              </span>
</div>
<button aria-label="Simpan ke Favorit" class="absolute top-3 right-3 w-8 h-8 rounded-full bg-surface-container-lowest/90 backdrop-blur-md flex items-center justify-center text-on-surface hover:text-primary transition-colors" type="button">
<span class="material-symbols-outlined text-[18px]">favorite</span>
</button>
<div class="absolute bottom-3 left-3 right-3 flex items-center justify-between text-on-primary">
<span class="inline-flex items-center gap-1 font-label-caps text-label-caps bg-secondary px-2 py-0.5 rounded text-white font-semibold">
<span class="w-1.5 h-1.5 rounded-full bg-white animate-pulse"></span> Buka Sore (16:30 - 23:30)
              </span>
<span class="font-label-md text-label-md font-bold bg-black/40 backdrop-blur-sm px-2 py-0.5 rounded">Rp 28rb - 45rb</span>
</div>
</div>
<div class="p-5 flex flex-col flex-1 gap-space-sm">
<div class="flex items-start justify-between gap-2">
<div>
<span class="text-[12px] font-bold text-secondary tracking-wide uppercase">Sate Padang &amp; Lidah Sapi</span>
<h3 class="font-title-md text-[18px] text-on-surface font-bold group-hover:text-primary transition-colors">Sate Padang Simpang Kinol</h3>
</div>
<div class="flex items-center gap-1 bg-surface-container-low px-2 py-1 rounded-lg">
<span class="material-symbols-outlined text-[16px] text-secondary" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="font-label-md text-label-md font-bold text-on-surface">4.8</span>
<span class="text-[11px] text-on-surface-variant">(2.8k)</span>
</div>
</div>
<div class="flex items-center gap-1.5 text-on-surface-variant font-body-sm text-[13px]">
<span class="material-symbols-outlined text-[16px] text-primary shrink-0">location_on</span>
<span class="truncate">Jl. Pondok / Simpang Kinol, Padang Selatan</span>
</div>
<div class="flex flex-col gap-1 pt-1">
<span class="font-label-caps text-[10px] uppercase text-outline tracking-wider">Menu Andalan:</span>
<div class="flex flex-wrap gap-1">
<span class="px-2 py-0.5 rounded bg-surface-container text-on-surface text-[12px]">Sate Lidah Kuah Kuning Rempah</span>
<span class="px-2 py-0.5 rounded bg-surface-container text-on-surface text-[12px]">Kerupuk Jangek Siram</span>
</div>
</div>
<div class="flex items-center gap-3 pt-2 text-on-surface-variant text-[12px]">
<span class="flex items-center gap-1"><span class="material-symbols-outlined text-[14px] text-primary">groups</span> Ramah Rombongan</span>
<span class="flex items-center gap-1"><span class="material-symbols-outlined text-[14px] text-primary">qr_code_scanner</span> QRIS</span>
</div>
<div class="mt-auto pt-4 grid grid-cols-2 gap-2">
<button class="h-10 px-3 rounded-lg bg-surface-container hover:bg-surface-container-high text-primary font-label-md text-label-md transition-colors flex items-center justify-center gap-1" type="button">
<span class="material-symbols-outlined text-[16px]">menu_book</span>
<span>Lihat Menu</span>
</button>
<button class="h-10 px-3 rounded-lg bg-primary-container text-on-primary hover:bg-primary font-label-md text-label-md transition-colors flex items-center justify-center gap-1" type="button">
<span class="material-symbols-outlined text-[16px]">directions</span>
<span>Peta Rute</span>
</button>
</div>
</div>
</div>
<!-- CARD 3: Es Durian Ganti Nan Jombang -->
<div class="bg-surface-container-lowest rounded-xl overflow-hidden shadow-md hover:shadow-xl transition-all duration-300 flex flex-col group">
<div class="relative w-full h-56 overflow-hidden">
<img alt="Es Durian Ganti Nan Jombang" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" data-alt="Mouthwatering bowl of authentic Padang durian shaved ice dessert layered with fresh rich durian pulp, chocolate sauce, black grass jelly, and crushed ice in a retro modern dessert shop." src="https://lh3.googleusercontent.com/aida-public/AB6AXuDLj4MG6CAheUx6dN-ShhCfNTpCjpQf_tPLggFn48mZXWScigKXLHFxszuHaItr6hmOQTi1IaE6fkl-pCL_dVWVvgCXmc9PKBhQO9QbH49xfhnvf-Dwc_0q2-MHLlUFFkgisqmiih3M74tmtdqerZ9MN7PM8EG0Y_cvmOpnnYv2Z1NY3JFE10LOeQk2UJ-jRja3WNzmgehiCbezcBA3skhHUKx1wFQedOCgaoyrGw1JVKjOxxyRZjrp1g"/>
<div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent"></div>
<div class="absolute top-3 left-3 flex flex-wrap gap-1.5">
<span class="px-2.5 py-1 rounded-full bg-secondary-fixed text-on-secondary-fixed font-label-caps text-label-caps font-bold shadow-sm">
                Sejak 1965 • 60 Tahun
              </span>
<span class="px-2.5 py-1 rounded-full bg-surface-container-lowest/90 backdrop-blur-md text-primary font-label-caps text-label-caps font-bold shadow-sm">
                Dessert Legenda
              </span>
</div>
<button aria-label="Simpan ke Favorit" class="absolute top-3 right-3 w-8 h-8 rounded-full bg-surface-container-lowest/90 backdrop-blur-md flex items-center justify-center text-on-surface hover:text-primary transition-colors" type="button">
<span class="material-symbols-outlined text-[18px]">favorite</span>
</button>
<div class="absolute bottom-3 left-3 right-3 flex items-center justify-between text-on-primary">
<span class="inline-flex items-center gap-1 font-label-caps text-label-caps bg-emerald-700/90 px-2 py-0.5 rounded text-white font-semibold">
<span class="w-1.5 h-1.5 rounded-full bg-white animate-pulse"></span> Buka (09:30 - 22:30)
              </span>
<span class="font-label-md text-label-md font-bold bg-black/40 backdrop-blur-sm px-2 py-0.5 rounded">Rp 25rb - 45rb</span>
</div>
</div>
<div class="p-5 flex flex-col flex-1 gap-space-sm">
<div class="flex items-start justify-between gap-2">
<div>
<span class="text-[12px] font-bold text-secondary tracking-wide uppercase">Pusat Kudapan Manis</span>
<h3 class="font-title-md text-[18px] text-on-surface font-bold group-hover:text-primary transition-colors">Es Durian Ganti Nan Jombang</h3>
</div>
<div class="flex items-center gap-1 bg-surface-container-low px-2 py-1 rounded-lg">
<span class="material-symbols-outlined text-[16px] text-secondary" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="font-label-md text-label-md font-bold text-on-surface">4.8</span>
<span class="text-[11px] text-on-surface-variant">(4.1k)</span>
</div>
</div>
<div class="flex items-center gap-1.5 text-on-surface-variant font-body-sm text-[13px]">
<span class="material-symbols-outlined text-[16px] text-primary shrink-0">location_on</span>
<span class="truncate">Jl. Hos Cokroaminoto No. 31, Kawasan Pondok</span>
</div>
<div class="flex flex-col gap-1 pt-1">
<span class="font-label-caps text-[10px] uppercase text-outline tracking-wider">Menu Andalan:</span>
<div class="flex flex-wrap gap-1">
<span class="px-2 py-0.5 rounded bg-surface-container text-on-surface text-[12px]">Es Durian Spesial Tebak</span>
<span class="px-2 py-0.5 rounded bg-surface-container text-on-surface text-[12px]">Float Durian Asli</span>
<span class="px-2 py-0.5 rounded bg-surface-container text-on-surface text-[12px]">Jus Durian Murni</span>
</div>
</div>
<div class="flex items-center gap-3 pt-2 text-on-surface-variant text-[12px]">
<span class="flex items-center gap-1"><span class="material-symbols-outlined text-[14px] text-primary">wifi</span> Free WiFi</span>
<span class="flex items-center gap-1"><span class="material-symbols-outlined text-[14px] text-primary">takeout_dining</span> Kemasan Takeaway Aman</span>
</div>
<div class="mt-auto pt-4 grid grid-cols-2 gap-2">
<button class="h-10 px-3 rounded-lg bg-surface-container hover:bg-surface-container-high text-primary font-label-md text-label-md transition-colors flex items-center justify-center gap-1" type="button">
<span class="material-symbols-outlined text-[16px]">menu_book</span>
<span>Lihat Menu</span>
</button>
<button class="h-10 px-3 rounded-lg bg-primary-container text-on-primary hover:bg-primary font-label-md text-label-md transition-colors flex items-center justify-center gap-1" type="button">
<span class="material-symbols-outlined text-[16px]">directions</span>
<span>Peta Rute</span>
</button>
</div>
</div>
</div>
<!-- CARD 4: RM Silungkang & Dendeng Batokok -->
<div class="bg-surface-container-lowest rounded-xl overflow-hidden shadow-md hover:shadow-xl transition-all duration-300 flex flex-col group">
<div class="relative w-full h-56 overflow-hidden">
<img alt="RM Silungkang Padang" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" data-alt="Crispy thin Minangkabau dendeng batokok beef flattened and topped with crushed green chili sambal lado mudo on a white porcelain dish, gourmet lighting." src="https://lh3.googleusercontent.com/aida-public/AB6AXuC3texa_HEl6qyTtfvtmcSZ9VjkDUuTAt5HqjfjUwhkGIrBDfVu33T1HKM2GYcx51Fq5u-hMGoqqXUXLzvcXWyseePN8og5_MY2SadmhzFY32iJM4N7CBEiK93hH_XnCrOWy8DpcsGlgVF8zp16WuQdaKInlErelVxVxSHc31C9Cz383kGRKlutAJjplAk_HNqQbz9UXpQA2Zc-xnYFk3gxKIQTv7tHjXhOG9Kn0xX-X9eFfm0eoZC17w"/>
<div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent"></div>
<div class="absolute top-3 left-3 flex flex-wrap gap-1.5">
<span class="px-2.5 py-1 rounded-full bg-secondary-fixed text-on-secondary-fixed font-label-caps text-label-caps font-bold shadow-sm">
                Spesialis Dendeng Batokok
              </span>
</div>
<button aria-label="Simpan ke Favorit" class="absolute top-3 right-3 w-8 h-8 rounded-full bg-surface-container-lowest/90 backdrop-blur-md flex items-center justify-center text-on-surface hover:text-primary transition-colors" type="button">
<span class="material-symbols-outlined text-[18px]">favorite</span>
</button>
<div class="absolute bottom-3 left-3 right-3 flex items-center justify-between text-on-primary">
<span class="inline-flex items-center gap-1 font-label-caps text-label-caps bg-emerald-700/90 px-2 py-0.5 rounded text-white font-semibold">
<span class="w-1.5 h-1.5 rounded-full bg-white animate-pulse"></span> Buka (09:00 - 21:30)
              </span>
<span class="font-label-md text-label-md font-bold bg-black/40 backdrop-blur-sm px-2 py-0.5 rounded">Rp 30rb - 75rb</span>
</div>
</div>
<div class="p-5 flex flex-col flex-1 gap-space-sm">
<div class="flex items-start justify-between gap-2">
<div>
<span class="text-[12px] font-bold text-secondary tracking-wide uppercase">Tradisi Olahan Daging &amp; Gulai</span>
<h3 class="font-title-md text-[18px] text-on-surface font-bold group-hover:text-primary transition-colors">RM Silungkang &amp; Dendeng</h3>
</div>
<div class="flex items-center gap-1 bg-surface-container-low px-2 py-1 rounded-lg">
<span class="material-symbols-outlined text-[16px] text-secondary" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="font-label-md text-label-md font-bold text-on-surface">4.7</span>
<span class="text-[11px] text-on-surface-variant">(1.9k)</span>
</div>
</div>
<div class="flex items-center gap-1.5 text-on-surface-variant font-body-sm text-[13px]">
<span class="material-symbols-outlined text-[16px] text-primary shrink-0">location_on</span>
<span class="truncate">Jl. Khatib Sulaiman No. 81, Padang Utara</span>
</div>
<div class="flex flex-col gap-1 pt-1">
<span class="font-label-caps text-[10px] uppercase text-outline tracking-wider">Menu Andalan:</span>
<div class="flex flex-wrap gap-1">
<span class="px-2 py-0.5 rounded bg-surface-container text-on-surface text-[12px]">Dendeng Batokok Sambalado Hijau</span>
<span class="px-2 py-0.5 rounded bg-surface-container text-on-surface text-[12px]">Gulai Tunjang Rebung</span>
<span class="px-2 py-0.5 rounded bg-surface-container text-on-surface text-[12px]">Ikan Bilih Danau Singkarak</span>
</div>
</div>
<div class="flex items-center gap-3 pt-2 text-on-surface-variant text-[12px]">
<span class="flex items-center gap-1"><span class="material-symbols-outlined text-[14px] text-primary">directions_bus</span> Parkir Bus Luas</span>
<span class="flex items-center gap-1"><span class="material-symbols-outlined text-[14px] text-primary">meeting_room</span> Ruang VIP</span>
</div>
<div class="mt-auto pt-4 grid grid-cols-2 gap-2">
<button class="h-10 px-3 rounded-lg bg-surface-container hover:bg-surface-container-high text-primary font-label-md text-label-md transition-colors flex items-center justify-center gap-1" type="button">
<span class="material-symbols-outlined text-[16px]">menu_book</span>
<span>Lihat Menu</span>
</button>
<button class="h-10 px-3 rounded-lg bg-primary-container text-on-primary hover:bg-primary font-label-md text-label-md transition-colors flex items-center justify-center gap-1" type="button">
<span class="material-symbols-outlined text-[16px]">directions</span>
<span>Peta Rute</span>
</button>
</div>
</div>
</div>
<!-- CARD 5: Katupek Pitalah & Teh Talua Simpang Haru -->
<div class="bg-surface-container-lowest rounded-xl overflow-hidden shadow-md hover:shadow-xl transition-all duration-300 flex flex-col group">
<div class="relative w-full h-56 overflow-hidden">
<img alt="Katupek Pitalah Simpang Haru" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" data-alt="Traditional Minangkabau morning stall with bowls of katupek pitalah in rich bamboo shoot curry sauce and steaming frothy glasses of teh talua egg tea, warm morning light." src="https://lh3.googleusercontent.com/aida-public/AB6AXuAVXvCDZqGbYlwL-pBEepnvMMobGsdl-oiixHUJto1roMe9fmbuTcwfPLhh6AIwDQ6mPR0GJvNs5AejqzgrsjorjonaccNEsg9sb_Wpie-5TrYtsvMPmWYDer0JUcxGHVzfYTJzft0RklZ6_JZhNznhLNCdAFp5RAmntCUKzmp8TLfvsi9B1dvvLXBvZfmUXYK-5fBiIaaZyDYZiw7TQXX9zFIN9kTXTOurXqhVi6LJ5M0o3mrMUd7tNA"/>
<div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent"></div>
<div class="absolute top-3 left-3 flex flex-wrap gap-1.5">
<span class="px-2.5 py-1 rounded-full bg-secondary-fixed text-on-secondary-fixed font-label-caps text-label-caps font-bold shadow-sm">
                Pusat Sarapan Subuh
              </span>
</div>
<button aria-label="Simpan ke Favorit" class="absolute top-3 right-3 w-8 h-8 rounded-full bg-surface-container-lowest/90 backdrop-blur-md flex items-center justify-center text-on-surface hover:text-primary transition-colors" type="button">
<span class="material-symbols-outlined text-[18px]">favorite</span>
</button>
<div class="absolute bottom-3 left-3 right-3 flex items-center justify-between text-on-primary">
<span class="inline-flex items-center gap-1 font-label-caps text-label-caps bg-emerald-700/90 px-2 py-0.5 rounded text-white font-semibold">
<span class="w-1.5 h-1.5 rounded-full bg-white animate-pulse"></span> Buka Pagi (06:00 - 12:00)
              </span>
<span class="font-label-md text-label-md font-bold bg-black/40 backdrop-blur-sm px-2 py-0.5 rounded">Rp 14rb - 25rb</span>
</div>
</div>
<div class="p-5 flex flex-col flex-1 gap-space-sm">
<div class="flex items-start justify-between gap-2">
<div>
<span class="text-[12px] font-bold text-secondary tracking-wide uppercase">Sarapan Khas &amp; Jamu Tradisional</span>
<h3 class="font-title-md text-[18px] text-on-surface font-bold group-hover:text-primary transition-colors">Katupek Pitalah Simpang Haru</h3>
</div>
<div class="flex items-center gap-1 bg-surface-container-low px-2 py-1 rounded-lg">
<span class="material-symbols-outlined text-[16px] text-secondary" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="font-label-md text-label-md font-bold text-on-surface">4.7</span>
<span class="text-[11px] text-on-surface-variant">(1.6k)</span>
</div>
</div>
<div class="flex items-center gap-1.5 text-on-surface-variant font-body-sm text-[13px]">
<span class="material-symbols-outlined text-[16px] text-primary shrink-0">location_on</span>
<span class="truncate">Kawasan Simpang Haru &amp; Stasiun Sawahan</span>
</div>
<div class="flex flex-col gap-1 pt-1">
<span class="font-label-caps text-[10px] uppercase text-outline tracking-wider">Menu Andalan:</span>
<div class="flex flex-wrap gap-1">
<span class="px-2 py-0.5 rounded bg-surface-container text-on-surface text-[12px]">Katupek Gulai Rebung Pitalah</span>
<span class="px-2 py-0.5 rounded bg-surface-container text-on-surface text-[12px]">Teh Talua Itik Foam Tebal</span>
<span class="px-2 py-0.5 rounded bg-surface-container text-on-surface text-[12px]">Sala Lauak Pariaman</span>
</div>
</div>
<div class="flex items-center gap-3 pt-2 text-on-surface-variant text-[12px]">
<span class="flex items-center gap-1"><span class="material-symbols-outlined text-[14px] text-primary">storefront</span> Nuansa Kedai Otentik</span>
<span class="flex items-center gap-1"><span class="material-symbols-outlined text-[14px] text-primary">attach_money</span> Harga Rakyat</span>
</div>
<div class="mt-auto pt-4 grid grid-cols-2 gap-2">
<button class="h-10 px-3 rounded-lg bg-surface-container hover:bg-surface-container-high text-primary font-label-md text-label-md transition-colors flex items-center justify-center gap-1" type="button">
<span class="material-symbols-outlined text-[16px]">menu_book</span>
<span>Lihat Menu</span>
</button>
<button class="h-10 px-3 rounded-lg bg-primary-container text-on-primary hover:bg-primary font-label-md text-label-md transition-colors flex items-center justify-center gap-1" type="button">
<span class="material-symbols-outlined text-[16px]">directions</span>
<span>Peta Rute</span>
</button>
</div>
</div>
</div>
<!-- CARD 6: Sentra Seafood Pantai Purus -->
<div class="bg-surface-container-lowest rounded-xl overflow-hidden shadow-md hover:shadow-xl transition-all duration-300 flex flex-col group">
<div class="relative w-full h-56 overflow-hidden">
<img alt="Gulai Kepala Ikan Pantai Purus" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" data-alt="Rich golden red snapper fish head curry bubbling in an authentic claypot alongside grilled coastal reef fish at an open ocean beach restaurant in Padang during a picturesque sunset." src="https://lh3.googleusercontent.com/aida-public/AB6AXuCuyg7Nq9OjIdtj8iJdEkujxVOx_xNv4kyrP5w26N7fYtiMhVCafrSRZAfsfHAZd5q9ca0KJSvL1StejuQMrvWyeewUNgEcw9aICsULj-BTUSH9yri-85ZpeXu3EKgyc_Zpx7xjPlCAUgZYBsN7fSlmMKG90rrt7cJ8xusWKfjbzzJkSj_FDzk7UZBDT4YPsWxIFlWYeZNTj-r1jxcJnBYc1g1Ks9fL0G0Gxl5F4HCbtb7QUTzYN76R3Q"/>
<div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent"></div>
<div class="absolute top-3 left-3 flex flex-wrap gap-1.5">
<span class="px-2.5 py-1 rounded-full bg-secondary-fixed text-on-secondary-fixed font-label-caps text-label-caps font-bold shadow-sm">
                Seafood Tepi Samudera
              </span>
</div>
<button aria-label="Simpan ke Favorit" class="absolute top-3 right-3 w-8 h-8 rounded-full bg-surface-container-lowest/90 backdrop-blur-md flex items-center justify-center text-on-surface hover:text-primary transition-colors" type="button">
<span class="material-symbols-outlined text-[18px]">favorite</span>
</button>
<div class="absolute bottom-3 left-3 right-3 flex items-center justify-between text-on-primary">
<span class="inline-flex items-center gap-1 font-label-caps text-label-caps bg-emerald-700/90 px-2 py-0.5 rounded text-white font-semibold">
<span class="w-1.5 h-1.5 rounded-full bg-white animate-pulse"></span> Buka (11:00 - 23:00)
              </span>
<span class="font-label-md text-label-md font-bold bg-black/40 backdrop-blur-sm px-2 py-0.5 rounded">Rp 45rb - 110rb</span>
</div>
</div>
<div class="p-5 flex flex-col flex-1 gap-space-sm">
<div class="flex items-start justify-between gap-2">
<div>
<span class="text-[12px] font-bold text-secondary tracking-wide uppercase">Hasil Tangkap Nelayan Padang</span>
<h3 class="font-title-md text-[18px] text-on-surface font-bold group-hover:text-primary transition-colors">Sentra Seafood Pantai Purus</h3>
</div>
<div class="flex items-center gap-1 bg-surface-container-low px-2 py-1 rounded-lg">
<span class="material-symbols-outlined text-[16px] text-secondary" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="font-label-md text-label-md font-bold text-on-surface">4.8</span>
<span class="text-[11px] text-on-surface-variant">(2.1k)</span>
</div>
</div>
<div class="flex items-center gap-1.5 text-on-surface-variant font-body-sm text-[13px]">
<span class="material-symbols-outlined text-[16px] text-primary shrink-0">location_on</span>
<span class="truncate">Pantai Purus &amp; Kawasan Danau Cimpago, Taplau</span>
</div>
<div class="flex flex-col gap-1 pt-1">
<span class="font-label-caps text-[10px] uppercase text-outline tracking-wider">Menu Andalan:</span>
<div class="flex flex-wrap gap-1">
<span class="px-2 py-0.5 rounded bg-surface-container text-on-surface text-[12px]">Gulai Kepala Kakap Belanga Tanah</span>
<span class="px-2 py-0.5 rounded bg-surface-container text-on-surface text-[12px]">Kerapu Bakar Batok Kelapa</span>
<span class="px-2 py-0.5 rounded bg-surface-container text-on-surface text-[12px]">Pensi Rebus Bumbu</span>
</div>
</div>
<div class="flex items-center gap-3 pt-2 text-on-surface-variant text-[12px]">
<span class="flex items-center gap-1"><span class="material-symbols-outlined text-[14px] text-primary">wb_twilight</span> Sunset Samudera</span>
<span class="flex items-center gap-1"><span class="material-symbols-outlined text-[14px] text-primary">deck</span> Gazebo Santai</span>
</div>
<div class="mt-auto pt-4 grid grid-cols-2 gap-2">
<button class="h-10 px-3 rounded-lg bg-surface-container hover:bg-surface-container-high text-primary font-label-md text-label-md transition-colors flex items-center justify-center gap-1" type="button">
<span class="material-symbols-outlined text-[16px]">menu_book</span>
<span>Lihat Menu</span>
</button>
<button class="h-10 px-3 rounded-lg bg-primary-container text-on-primary hover:bg-primary font-label-md text-label-md transition-colors flex items-center justify-center gap-1" type="button">
<span class="material-symbols-outlined text-[16px]">directions</span>
<span>Peta Rute</span>
</button>
</div>
</div>
</div>
</div>
<!-- Pagination Nav -->
<div class="flex items-center justify-center gap-2 pt-10">
<button aria-label="Halaman Sebelumnya" class="w-10 h-10 rounded-lg bg-surface-container hover:bg-surface-container-high text-on-surface flex items-center justify-center transition-colors" type="button">
<span class="material-symbols-outlined text-[18px]">chevron_left</span>
</button>
<button class="w-10 h-10 rounded-lg bg-primary text-on-primary font-label-md text-label-md font-bold shadow-sm" type="button">1</button>
<button class="w-10 h-10 rounded-lg bg-surface-container hover:bg-surface-container-high text-on-surface font-label-md text-label-md transition-colors" type="button">2</button>
<button class="w-10 h-10 rounded-lg bg-surface-container hover:bg-surface-container-high text-on-surface font-label-md text-label-md transition-colors" type="button">3</button>
<span class="px-2 text-outline">...</span>
<button class="w-10 h-10 rounded-lg bg-surface-container hover:bg-surface-container-high text-on-surface font-label-md text-label-md transition-colors" type="button">6</button>
<button aria-label="Halaman Berikutnya" class="w-10 h-10 rounded-lg bg-surface-container hover:bg-surface-container-high text-on-surface flex items-center justify-center transition-colors" type="button">
<span class="material-symbols-outlined text-[18px]">chevron_right</span>
</button>
</div>
</div>
</section>
<!-- Etalase Sentra Kuliner & Peta Jelajah Rasa (Split View) -->
<section class="w-full py-space-xl bg-surface-container-low/50">
<div class="max-w-[1280px] mx-auto px-6 lg:px-margin">
<div class="flex flex-col mb-8">
<span class="text-secondary font-label-caps text-label-caps tracking-widest uppercase font-bold">Panduan Wilayah &amp; Rute Wisatawan</span>
<h2 class="font-headline-lg text-headline-lg text-on-surface font-bold">4 Kawasan Sentra Kuliner Terpopuler Kota Padang</h2>
</div>
<div class="grid grid-cols-1 lg:grid-cols-12 gap-space-lg">
<!-- Left: 4 Area Cards -->
<div class="lg:col-span-6 flex flex-col gap-4">
<!-- Area 1 -->
<div class="p-5 rounded-xl bg-surface-container-lowest shadow-sm hover:shadow-md transition-all flex items-start gap-4">
<div class="w-12 h-12 rounded-lg bg-primary-fixed text-primary flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-[24px]">nightlife</span>
</div>
<div class="flex flex-col gap-1">
<div class="flex items-center justify-between">
<h3 class="font-title-md text-title-md text-on-surface font-bold">1. Kawasan Pecinan &amp; Kota Tua Pondok</h3>
<span class="px-2 py-0.5 rounded bg-surface-container text-on-surface-variant text-label-caps text-label-caps font-semibold">18 Kedai</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant">
                Surganya kuliner malam Kota Padang. Temukan es durian legendaris puluhan tahun, kedai sate padang bumbu rempah kuning pekat, dan kopi sidikalang/klasik peranakan.
              </p>
<div class="flex items-center gap-2 pt-1 text-[12px] font-semibold text-primary">
<span class="material-symbols-outlined text-[16px]">pin_drop</span>
<span>Jl. Niaga, Simpang Kinol, &amp; Jl. Hos Cokroaminoto</span>
</div>
</div>
</div>
<!-- Area 2 -->
<div class="p-5 rounded-xl bg-surface-container-lowest shadow-sm hover:shadow-md transition-all flex items-start gap-4">
<div class="w-12 h-12 rounded-lg bg-secondary-fixed text-secondary flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-[24px]">water</span>
</div>
<div class="flex flex-col gap-1">
<div class="flex items-center justify-between">
<h3 class="font-title-md text-title-md text-on-surface font-bold">2. Jalur Pantai Padang (Taplau) - Muaro Lasak</h3>
<span class="px-2 py-0.5 rounded bg-surface-container text-on-surface-variant text-label-caps text-label-caps font-semibold">24 Spot</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant">
                Pusat kuliner tepi pantai. Nikmati langkitang dan pensi rebus bumbu kunyit, jagung bakar mentega pedas, kelapa muda segar, serta aneka seafood tangkapan nelayan.
              </p>
<div class="flex items-center gap-2 pt-1 text-[12px] font-semibold text-secondary">
<span class="material-symbols-outlined text-[16px]">pin_drop</span>
<span>Sepanjang Jl. Samudera &amp; Danau Cimpago</span>
</div>
</div>
</div>
<!-- Area 3 -->
<div class="p-5 rounded-xl bg-surface-container-lowest shadow-sm hover:shadow-md transition-all flex items-start gap-4">
<div class="w-12 h-12 rounded-lg bg-surface-container text-tertiary flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-[24px]">restaurant</span>
</div>
<div class="flex flex-col gap-1">
<div class="flex items-center justify-between">
<h3 class="font-title-md text-title-md text-on-surface font-bold">3. Koridor Khatib Sulaiman &amp; Lolong</h3>
<span class="px-2 py-0.5 rounded bg-surface-container text-on-surface-variant text-label-caps text-label-caps font-semibold">32 Restoran</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant">
                Deretan rumah makan Padang megah dengan arsitektur gonjong, pusat oleh-oleh keripik sanjai balado, dan restoran keluarga modern berkapasitas besar.
              </p>
<div class="flex items-center gap-2 pt-1 text-[12px] font-semibold text-tertiary">
<span class="material-symbols-outlined text-[16px]">pin_drop</span>
<span>Jl. Khatib Sulaiman, Lolong Belanti</span>
</div>
</div>
</div>
<!-- Area 4 -->
<div class="p-5 rounded-xl bg-surface-container-lowest shadow-sm hover:shadow-md transition-all flex items-start gap-4">
<div class="w-12 h-12 rounded-lg bg-primary-fixed text-primary flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-[24px]">wb_sunny</span>
</div>
<div class="flex flex-col gap-1">
<div class="flex items-center justify-between">
<h3 class="font-title-md text-title-md text-on-surface font-bold">4. Kawasan Pasar Raya &amp; Pasar Baru</h3>
<span class="px-2 py-0.5 rounded bg-surface-container text-on-surface-variant text-label-caps text-label-caps font-semibold">22 Kedai</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant">
                Episentrum sarapan pagi khas Minang sejak fajar: katupek pitalah, lamang tapai ketan hitam fermentasi, bubur kampiun manis, dan kue mangkuak bersantan.
              </p>
<div class="flex items-center gap-2 pt-1 text-[12px] font-semibold text-primary">
<span class="material-symbols-outlined text-[16px]">pin_drop</span>
<span>Kompleks Pasar Raya Padang &amp; Kampung Jao</span>
</div>
</div>
</div>
</div>
<!-- Right: Stylized Map Card with Trans Padang info -->
<div class="lg:col-span-6 flex flex-col gap-4">
<div class="bg-surface-container-lowest rounded-xl shadow-md p-6 flex flex-col flex-1">
<div class="flex items-center justify-between pb-4">
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-primary text-[22px]">explore</span>
<span class="font-title-md text-title-md font-bold text-on-surface">Peta Sebaran Sentra Kuliner Padang</span>
</div>
<span class="font-label-caps text-label-caps uppercase bg-emerald-100 text-emerald-800 px-2 py-0.5 rounded font-bold">GPS Terintegrasi</span>
</div>
<!-- Map View Box (using data-location for backend API) -->
<div class="w-full h-80 rounded-xl relative overflow-hidden bg-surface-container shadow-inner flex items-center justify-center" data-location="Kota Padang, Sumatera Barat, Indonesia" style="">
<div class="absolute inset-0 bg-cover bg-center" data-alt="A clean modern top-down graphic vector map of Padang city coastline showing Batang Arau river, Taplau beach, and city centre landmarks with pinpoints in maroon and gold." style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuCHYM5VhXyfoec6cl7sTrJE_qcAx4JQ4Vub1oG0tgORAiQdXXZM9vFxpMAlBuMrYGjOiEHLTgnNu6dvzp5YsHmpqTDlPvF2uWcLCDDa3q_rCy30hESRGI0Mg7cCEuuE59wbyobHUUeJ_vnVpSDllj8_o0MrTaSNOqWWOL4rA6Fq_vBdLPFbZf4aaSDCnOQu37fMnCLdv9nfUCqj2wfhU32eG0j-rQ2bN0Tx93jJPh0JMZMnS3s1zCkJxA')"></div>
<div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-black/20"></div>
<!-- Floating Map Overlay Card -->
<div class="absolute bottom-4 left-4 right-4 bg-surface-container-lowest/95 backdrop-blur-md p-4 rounded-lg shadow-lg flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3">
<div class="flex items-center gap-3">
<div class="w-10 h-10 rounded-full bg-primary flex items-center justify-center text-on-primary shrink-0">
<span class="material-symbols-outlined text-[20px]">directions_bus</span>
</div>
<div>
<h4 class="font-label-lg text-label-lg font-bold text-on-surface">Akses Mudah via Trans Padang</h4>
<p class="font-body-sm text-[12px] text-on-surface-variant">Koridor 1 (Pasar Raya - Batas Kota) melewati 80% titik legendaris.</p>
</div>
</div>
<a class="px-4 py-2 bg-primary text-on-primary hover:bg-primary-container rounded-lg font-label-md text-label-md transition-colors whitespace-nowrap inline-flex items-center gap-1.5 shadow-sm" href="#">
<span class="material-symbols-outlined text-[16px]">map</span>
<span>Buka Google Maps</span>
</a>
</div>
</div>
<!-- Transport & Tip summary -->
<div class="grid grid-cols-2 gap-3 pt-4 mt-auto">
<div class="p-3 rounded-lg bg-surface-container-low flex flex-col gap-1">
<span class="text-[11px] font-bold text-secondary uppercase">Waktu Terbaik Kuliner Malam</span>
<span class="text-[13px] font-semibold text-on-surface">Pukul 19:30 - 22:30 WIB</span>
<span class="text-[11px] text-on-surface-variant">Saat sate dan es durian sedang dalam sajian paling segar.</span>
</div>
<div class="p-3 rounded-lg bg-surface-container-low flex flex-col gap-1">
<span class="text-[11px] font-bold text-primary uppercase">Waktu Sarapan Tradisional</span>
<span class="text-[13px] font-semibold text-on-surface">Pukul 06:30 - 09:30 WIB</span>
<span class="text-[11px] text-on-surface-variant">Gulai rebung masih panas beruap dengan kerupuk renyah.</span>
</div>
</div>
</div>
</div>
</div>
</div>
</section>
<!-- Panduan Tata Cara & Budaya Santap Ranah Minang (Cultural Guide Banner) -->
<section class="w-full py-space-xl">
<div class="max-w-[1280px] mx-auto px-6 lg:px-margin">
<div class="bg-primary text-on-primary rounded-2xl p-8 lg:p-12 shadow-xl relative overflow-hidden">
<!-- Subtle Pattern Accent -->
<div class="absolute -right-16 -top-16 w-80 h-80 rounded-full bg-surface-tint/20 blur-2xl pointer-events-none"></div>
<div class="relative z-10 flex flex-col gap-space-lg">
<div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
<div>
<span class="font-label-caps text-label-caps text-secondary-fixed uppercase tracking-widest font-bold">Kearifan Lokal Minangkabau</span>
<h2 class="font-headline-lg text-headline-lg text-on-primary font-bold mt-1">Panduan &amp; Tata Cara 'Manjapuik Rasa'</h2>
</div>
<div class="flex items-center gap-2 bg-primary-container px-4 py-2 rounded-xl text-on-primary font-body-sm text-body-sm">
<span class="material-symbols-outlined text-[20px] text-secondary-fixed">menu_book</span>
<span>Adat Basandi Syarak, Syarak Basandi Kitabullah</span>
</div>
</div>
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 pt-2">
<!-- Etika 1 -->
<div class="p-5 rounded-xl bg-surface-container-lowest/10 backdrop-blur-md flex flex-col gap-2">
<div class="w-10 h-10 rounded-lg bg-secondary text-on-secondary flex items-center justify-center font-bold">01</div>
<h3 class="font-title-md text-title-md font-bold text-on-primary">Sistem "Hidang" vs "Rames"</h3>
<p class="font-body-sm text-[13px] text-primary-fixed-dim leading-relaxed">
                Di Rumah Makan Padang asli, Anda bisa memilih: <em>Hidang</em> (semua piring disajikan ke meja, hanya bayar yang dimakan) atau <em>Rames</em> (pesan lauk spesifik di atas satu piring nasi).
              </p>
</div>
<!-- Etika 2 -->
<div class="p-5 rounded-xl bg-surface-container-lowest/10 backdrop-blur-md flex flex-col gap-2">
<div class="w-10 h-10 rounded-lg bg-secondary text-on-secondary flex items-center justify-center font-bold">02</div>
<h3 class="font-title-md text-title-md font-bold text-on-primary">Tradisi "Makan Bajamba"</h3>
<p class="font-body-sm text-[13px] text-primary-fixed-dim leading-relaxed">
                Tradisi santap bersama duduk bersila melingkar mengelilingi satu dulang besar (jamba). Mengajarkan filosofi kesetaraan, adab mendahulukan yang tua, dan tidak menyisakan rezeki.
              </p>
</div>
<!-- Etika 3 -->
<div class="p-5 rounded-xl bg-surface-container-lowest/10 backdrop-blur-md flex flex-col gap-2">
<div class="w-10 h-10 rounded-lg bg-secondary text-on-secondary flex items-center justify-center font-bold">03</div>
<h3 class="font-title-md text-title-md font-bold text-on-primary">Rahasia Teh Talua Anti-Amis</h3>
<p class="font-body-sm text-[13px] text-primary-fixed-dim leading-relaxed">
                Kocokan kuning telur itik dikocok hingga menjadi buih padat, lalu diseduh dengan teh hitam pekat mendidih langsung. Wajib diperas asam kesturi segar sebelum diteguk hangat.
              </p>
</div>
<!-- Etika 4 -->
<div class="p-5 rounded-xl bg-surface-container-lowest/10 backdrop-blur-md flex flex-col gap-2">
<div class="w-10 h-10 rounded-lg bg-secondary text-on-secondary flex items-center justify-center font-bold">04</div>
<h3 class="font-title-md text-title-md font-bold text-on-primary">Mengenal Rendang Darek &amp; Pasisia</h3>
<p class="font-body-sm text-[13px] text-primary-fixed-dim leading-relaxed">
                Rendang Darek (pedalaman) cenderung berwarna gelap pekat karamel dengan minyak kelapa kering, sedangkan versi Pasisia (pesisir) kerap memasukkan rempah pala dan cengkeh lebih kentara.
              </p>
</div>
</div>
</div>
</div>
</div>
</section>
<!-- Banner Promosi & Pendaftaran Usaha Kuliner Warga (Civic CTA) -->
<section class="w-full pb-space-xl">
<div class="max-w-[1280px] mx-auto px-6 lg:px-margin">
<div class="bg-surface-container-low rounded-2xl p-8 md:p-10 flex flex-col md:flex-row items-center justify-between gap-6 shadow-sm">
<div class="flex items-center gap-5">
<div class="w-16 h-16 rounded-2xl bg-secondary-container text-on-secondary-container flex items-center justify-center shrink-0 shadow-sm">
<span class="material-symbols-outlined text-[36px]">store</span>
</div>
<div class="flex flex-col gap-1">
<h3 class="font-headline-sm text-headline-sm text-on-surface font-bold">Pemilik Usaha Kuliner di Kota Padang?</h3>
<p class="font-body-md text-body-md text-on-surface-variant max-w-xl">
              Daftarkan warung, kedai, atau restoran Anda ke direktori resmi <strong>RuangPadang Kuliner</strong>. Dapatkan kurasi sertifikasi rasa dan fasilitasi promosi wisata gratis dari Pemerintah Kota.
            </p>
</div>
</div>
<div class="flex flex-col sm:flex-row items-center gap-3 shrink-0 w-full md:w-auto">
<a class="w-full sm:w-auto px-6 py-3 bg-secondary text-on-secondary hover:bg-on-secondary-container rounded-lg font-label-lg text-label-lg transition-all text-center shadow-sm flex items-center justify-center gap-2" href="#">
<span class="material-symbols-outlined text-[18px]">add_business</span>
<span>Daftarkan Usaha Kuliner</span>
</a>
<a class="w-full sm:w-auto px-5 py-3 bg-surface-container-lowest text-primary hover:bg-surface-container rounded-lg font-label-lg text-label-lg transition-all text-center" href="#">
            Panduan Kurasi
          </a>
</div>
</div>
</div>
</section>
</div>
@endsection
