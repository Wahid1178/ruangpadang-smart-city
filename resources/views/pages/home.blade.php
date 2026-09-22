@extends('layouts.app')

@section('title', 'Beranda')

@section('content')

{{-- PASTE SELURUH ISI MAIN CONTENT DARI code.html DI SINI --}}
<!-- HERO SECTION WITH INTEGRATED SCENIC BACKGROUND & CIVIC SEARCH ENGINE -->
<section class="relative w-full -mt-20 overflow-hidden bg-primary text-on-primary">
<!-- Atmospheric Visual Layer -->
<div class="absolute inset-0 w-full h-full bg-cover bg-center mix-blend-overlay opacity-30" data-alt="Golden hour twilight panorama over Padang coastline, showing the graceful curve of Pantai Padang beach, majestic reflections of the sun setting into the Indian Ocean, illuminated street lamps along the promenade, and silhouettes of green rolling Barisan coastal hills under deep crimson and amber gradient skies, cinematic travel photography style." style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuD_DmOrMdPF3GqvBF2SHzKGApfaoMCpH53Ekieih4VDLkFMMEqOrY4EJVRburOSAyVIfpxCKzIfXeGhyokS0StnvUPlXJzURjasP1Xq7RxxiI2vN7gV-nspMprI5WBka1Gt_eN5sMGmiLQJYiP4Uqo_Rfb7HlHZhG5aITRzs_LPaPlJYjLGwjXrffw9gxjaahF00Ve0gnZj0Ho3JOzkMZy-k00IUSVph8nYOY21NdFc_iuczPdX3fsmWg')"></div>
<div class="absolute inset-0 bg-gradient-to-t from-surface via-primary/80 to-primary/95"></div>
<!-- Heritage Geometry Motif Watermark (Gonjong Silhouette Trace) -->
<div class="absolute -right-16 -top-16 w-96 h-96 opacity-10 pointer-events-none">
<svg class="w-full h-full text-secondary fill-current" viewbox="0 0 200 200">
<path d="M10,190 L100,10 L190,190 L130,170 L100,140 L70,170 Z"></path>
</svg>
</div>
<!-- Content Container -->
<div class="relative max-w-[1280px] mx-auto px-6 lg:px-margin pt-36 pb-20 lg:pb-28">
<div class="flex flex-col lg:flex-row items-start lg:items-end justify-between gap-space-lg mb-12">
<div class="max-w-2xl flex flex-col gap-space-sm">
<div class="inline-flex items-center gap-space-xs px-3 py-1 rounded-full bg-secondary text-on-secondary font-label-caps text-label-caps tracking-widest uppercase w-max shadow-sm">
<span class="material-symbols-outlined text-[14px]">travel_explore</span>
            Portal Resmi Wisata &amp; Layanan Publik Kota Padang
          </div>
<h1 class="font-display-hero text-display-hero text-on-primary tracking-tight leading-tight">
            Jelajahi Padang, <br/><span class="text-secondary-fixed">Temukan Ceritanya.</span>
</h1>
<p class="font-body-lg text-body-lg text-primary-fixed leading-relaxed">
            Temukan destinasi bahari eksotis, kelezatan kuliner rempah Minangkabau otentik, kalender festival budaya akbar, hingga kemudahan layanan aspirasi warga dalam satu gerbang digital terpadu.
          </p>
</div>
<!-- Quick Direct Actions -->
<div class="flex flex-wrap items-center gap-space-sm">
<a class="inline-flex items-center gap-space-xs bg-secondary hover:bg-secondary-fixed text-on-secondary-fixed font-label-lg text-label-lg px-6 py-3.5 rounded-lg shadow-md transition-all transform hover:-translate-y-0.5" href="#destinasi">
<span class="material-symbols-outlined text-[20px]">explore</span>
<span>Jelajahi Sekarang</span>
</a>
<a class="inline-flex items-center gap-space-xs bg-surface-container-lowest/15 hover:bg-surface-container-lowest/25 text-on-primary backdrop-blur-md font-label-lg text-label-lg px-5 py-3.5 rounded-lg transition-colors" href="#event">
<span class="material-symbols-outlined text-[20px]">calendar_month</span>
<span>Kalender Event</span>
</a>
<a class="inline-flex items-center gap-space-xs bg-surface-container-lowest/10 hover:bg-surface-container-lowest/20 text-secondary-fixed font-label-lg text-label-lg px-5 py-3.5 rounded-lg transition-colors" href="#laporan-warga">
<span class="material-symbols-outlined text-[20px]">record_voice_over</span>
<span>Suara Warga</span>
</a>
</div>
</div>
<!-- Smart Search Bar Floating Interactive Module -->
<div class="w-full bg-surface-container-lowest rounded-xl p-6 lg:p-8 shadow-xl text-on-surface relative z-10">
<!-- Search Category Tabs -->
<div class="flex items-center gap-space-xs overflow-x-auto pb-4 mb-5 border-b border-surface-container scrollbar-none" id="hero-tabs">
<button class="tab-btn active px-4 py-2 rounded-full font-label-md text-label-md bg-primary-container text-on-primary transition-all flex items-center gap-1.5" data-tab="semua" type="button">
<span class="material-symbols-outlined text-[16px]">grid_view</span> Semua
          </button>
<button class="tab-btn px-4 py-2 rounded-full font-label-md text-label-md bg-surface-container-low text-on-surface-variant hover:bg-surface-container transition-all flex items-center gap-1.5" data-tab="destinasi" type="button">
<span class="material-symbols-outlined text-[16px]">landscape</span> Destinasi
          </button>
<button class="tab-btn px-4 py-2 rounded-full font-label-md text-label-md bg-surface-container-low text-on-surface-variant hover:bg-surface-container transition-all flex items-center gap-1.5" data-tab="kuliner" type="button">
<span class="material-symbols-outlined text-[16px]">restaurant</span> Kuliner Khas
          </button>
<button class="tab-btn px-4 py-2 rounded-full font-label-md text-label-md bg-surface-container-low text-on-surface-variant hover:bg-surface-container transition-all flex items-center gap-1.5" data-tab="event" type="button">
<span class="material-symbols-outlined text-[16px]">event_seat</span> Event Budaya
          </button>
<button class="tab-btn px-4 py-2 rounded-full font-label-md text-label-md bg-surface-container-low text-on-surface-variant hover:bg-surface-container transition-all flex items-center gap-1.5" data-tab="budaya" type="button">
<span class="material-symbols-outlined text-[16px]">museum</span> Cagar Budaya
          </button>
</div>
<!-- Input Fields Layout -->
<div class="grid grid-cols-1 lg:grid-cols-12 gap-space-md items-center">
<div class="lg:col-span-6 relative flex items-center bg-surface-container-low rounded-lg px-4 py-2.5">
<span class="material-symbols-outlined text-primary mr-3 text-[22px]">search</span>
<input class="w-full bg-transparent text-on-surface placeholder:text-on-surface-variant font-body-md text-body-md focus:outline-none" placeholder="Cari pantai, rendang legendaris, festival randai, atau museum..." type="text"/>
</div>
<div class="lg:col-span-3 relative flex items-center bg-surface-container-low rounded-lg px-4 py-2.5">
<span class="material-symbols-outlined text-secondary mr-2 text-[20px]">location_on</span>
<select class="w-full bg-transparent text-on-surface font-body-md text-body-md focus:outline-none cursor-pointer">
<option value="">Seluruh Wilayah Padang</option>
<option value="padang-barat">Padang Barat (Pantai &amp; Kota Lama)</option>
<option value="padang-selatan">Padang Selatan (Muaro &amp; Siti Nurbaya)</option>
<option value="kuranji">Kuranji &amp; Belimbing</option>
<option value="bungus">Bungus Teluk Kabung (Wisata Pulau)</option>
<option value="koto-tangah">Koto Tangah &amp; Pasir Jambak</option>
</select>
</div>
<div class="lg:col-span-3">
<button class="w-full h-full min-h-[48px] bg-primary hover:bg-primary-container text-on-primary font-label-lg text-label-lg rounded-lg shadow-sm flex items-center justify-center gap-2 transition-all" type="button">
<span class="material-symbols-outlined text-[20px]">search_check</span>
<span>Cari Informasi</span>
</button>
</div>
</div>
<!-- Trending Quick Keywords -->
<div class="mt-4 pt-3 flex flex-wrap items-center gap-2 text-on-surface-variant font-body-sm text-body-sm">
<span class="font-label-md text-label-md text-on-surface font-semibold flex items-center gap-1">
<span class="material-symbols-outlined text-[16px] text-secondary">trending_up</span> Tren Pencarian:
          </span>
<a class="px-2.5 py-1 rounded bg-surface hover:bg-surface-container text-primary font-label-caps text-label-caps transition-colors" href="#">#PantaiPadang</a>
<a class="px-2.5 py-1 rounded bg-surface hover:bg-surface-container text-primary font-label-caps text-label-caps transition-colors" href="#">#RendangOtentik</a>
<a class="px-2.5 py-1 rounded bg-surface hover:bg-surface-container text-primary font-label-caps text-label-caps transition-colors" href="#">#FestivalSitiNurbaya</a>
<a class="px-2.5 py-1 rounded bg-surface hover:bg-surface-container text-primary font-label-caps text-label-caps transition-colors" href="#">#MasjidRayaSumbar</a>
<a class="px-2.5 py-1 rounded bg-surface hover:bg-surface-container text-primary font-label-caps text-label-caps transition-colors" href="#">#PulauMandeh</a>
</div>
</div>
</div>
</section>
<!-- STATS & QUICK HIGHLIGHTS METRIC BAR -->
<section class="w-full bg-surface-container-lowest shadow-sm relative z-20">
<div class="max-w-[1280px] mx-auto px-6 lg:px-margin py-8">
<div class="grid grid-cols-2 md:grid-cols-4 gap-6 lg:gap-8">
<!-- Stat Item 1 -->
<div class="flex items-center gap-4 p-3 rounded-xl hover:bg-surface-container-low transition-colors">
<div class="w-12 h-12 rounded-lg bg-surface-container-high flex items-center justify-center text-primary flex-shrink-0">
<span class="material-symbols-outlined text-[26px]">map</span>
</div>
<div class="flex flex-col">
<span class="font-headline-lg text-headline-lg text-primary font-extrabold leading-none">45+</span>
<span class="font-label-lg text-label-lg text-on-surface font-bold mt-1">Destinasi Terkurasi</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Bahari, sejarah, &amp; perbukitan</span>
</div>
</div>
<!-- Stat Item 2 -->
<div class="flex items-center gap-4 p-3 rounded-xl hover:bg-surface-container-low transition-colors">
<div class="w-12 h-12 rounded-lg bg-surface-container-high flex items-center justify-center text-secondary flex-shrink-0">
<span class="material-symbols-outlined text-[26px]">dinner_dining</span>
</div>
<div class="flex flex-col">
<span class="font-headline-lg text-headline-lg text-secondary font-extrabold leading-none">120+</span>
<span class="font-label-lg text-label-lg text-on-surface font-bold mt-1">Kuliner Legendaris</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Lauk otentik &amp; jajanan khas</span>
</div>
</div>
<!-- Stat Item 3 -->
<div class="flex items-center gap-4 p-3 rounded-xl hover:bg-surface-container-low transition-colors">
<div class="w-12 h-12 rounded-lg bg-surface-container-high flex items-center justify-center text-tertiary flex-shrink-0">
<span class="material-symbols-outlined text-[26px]">celebration</span>
</div>
<div class="flex flex-col">
<span class="font-headline-lg text-headline-lg text-tertiary font-extrabold leading-none">30+</span>
<span class="font-label-lg text-label-lg text-on-surface font-bold mt-1">Festival Tahunan</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Pentas seni Minangkabau</span>
</div>
</div>
<!-- Stat Item 4 -->
<div class="flex items-center gap-4 p-3 rounded-xl hover:bg-surface-container-low transition-colors">
<div class="w-12 h-12 rounded-lg bg-surface-container-high flex items-center justify-center text-primary-container flex-shrink-0">
<span class="material-symbols-outlined text-[26px]">support_agent</span>
</div>
<div class="flex flex-col">
<span class="font-headline-lg text-headline-lg text-primary-container font-extrabold leading-none">24/7</span>
<span class="font-label-lg text-label-lg text-on-surface font-bold mt-1">Respons Warga</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Integrasi Padang Siaga 112</span>
</div>
</div>
</div>
</div>
</section>
<!-- KATEGORI UTAMA (4 PILAR RUANGPADANG) -->
<section class="w-full py-16 lg:py-24 bg-surface">
<div class="max-w-[1280px] mx-auto px-6 lg:px-margin">
<div class="flex flex-col md:flex-row md:items-end justify-between mb-12 gap-4">
<div>
<span class="font-label-caps text-label-caps text-secondary uppercase tracking-widest font-bold">Gerbang Penjelajahan</span>
<h2 class="font-headline-xl text-headline-xl text-on-surface font-extrabold tracking-tight mt-1">
            Empat Pilar Utama RuangPadang
          </h2>
</div>
<p class="font-body-md text-body-md text-on-surface-variant max-w-md">
          Dirancang untuk memandu perjalanan wisatawan sekaligus memfasilitasi kebutuhan sehari-hari warga ibu kota Ranah Minang.
        </p>
</div>
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
<!-- Pilar 1 -->
<div class="group bg-surface-container-lowest rounded-2xl p-6 shadow-sm hover:shadow-lg transition-all duration-300 transform hover:-translate-y-1 relative overflow-hidden flex flex-col justify-between">
<div class="w-2 h-12 bg-primary absolute top-0 left-0 rounded-br"></div>
<div>
<div class="w-14 h-14 rounded-xl bg-surface-container-low text-primary flex items-center justify-center mb-6 group-hover:bg-primary group-hover:text-on-primary transition-colors">
<span class="material-symbols-outlined text-[30px]">sailing</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface font-bold mb-2">Wisata Alam &amp; Bahari</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed mb-6">
              Temukan pesona pantai tropis berpasir putih, gugusan pulau eksotis Mandeh, hingga sejuknya lanskap perbukitan Padang.
            </p>
</div>
<a class="inline-flex items-center gap-1 font-label-md text-label-md text-primary font-bold group-hover:text-primary-container" href="#">
<span>Eksplor Destinasi</span>
<span class="material-symbols-outlined text-[16px] transition-transform group-hover:translate-x-1">arrow_forward</span>
</a>
</div>
<!-- Pilar 2 -->
<div class="group bg-surface-container-lowest rounded-2xl p-6 shadow-sm hover:shadow-lg transition-all duration-300 transform hover:-translate-y-1 relative overflow-hidden flex flex-col justify-between">
<div class="w-2 h-12 bg-secondary absolute top-0 left-0 rounded-br"></div>
<div>
<div class="w-14 h-14 rounded-xl bg-surface-container-low text-secondary flex items-center justify-center mb-6 group-hover:bg-secondary group-hover:text-on-secondary transition-colors">
<span class="material-symbols-outlined text-[30px]">restaurant_menu</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface font-bold mb-2">Kuliner Khas Minang</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed mb-6">
              Cita rasa racikan rempah legendaris, rendang juara dunia, hidangan kapau khas, hingga jajanan pasar malam tradisional.
            </p>
</div>
<a class="inline-flex items-center gap-1 font-label-md text-label-md text-secondary font-bold" href="#">
<span>Daftar Rumah Makan</span>
<span class="material-symbols-outlined text-[16px] transition-transform group-hover:translate-x-1">arrow_forward</span>
</a>
</div>
<!-- Pilar 3 -->
<div class="group bg-surface-container-lowest rounded-2xl p-6 shadow-sm hover:shadow-lg transition-all duration-300 transform hover:-translate-y-1 relative overflow-hidden flex flex-col justify-between">
<div class="w-2 h-12 bg-primary-container absolute top-0 left-0 rounded-br"></div>
<div>
<div class="w-14 h-14 rounded-xl bg-surface-container-low text-primary-container flex items-center justify-center mb-6 group-hover:bg-primary-container group-hover:text-on-primary transition-colors">
<span class="material-symbols-outlined text-[30px]">theater_comedy</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface font-bold mb-2">Event &amp; Festival</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed mb-6">
              Agenda akbar pertunjukan seni, pagelaran musik tradisi, perlombaan bahari internasional, dan kalender festival tahunan.
            </p>
</div>
<a class="inline-flex items-center gap-1 font-label-md text-label-md text-primary-container font-bold" href="#">
<span>Jadwal Agenda</span>
<span class="material-symbols-outlined text-[16px] transition-transform group-hover:translate-x-1">arrow_forward</span>
</a>
</div>
<!-- Pilar 4 -->
<div class="group bg-surface-container-lowest rounded-2xl p-6 shadow-sm hover:shadow-lg transition-all duration-300 transform hover:-translate-y-1 relative overflow-hidden flex flex-col justify-between">
<div class="w-2 h-12 bg-tertiary absolute top-0 left-0 rounded-br"></div>
<div>
<div class="w-14 h-14 rounded-xl bg-surface-container-low text-tertiary flex items-center justify-center mb-6 group-hover:bg-tertiary group-hover:text-on-tertiary transition-colors">
<span class="material-symbols-outlined text-[30px]">account_balance</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface font-bold mb-2">Budaya &amp; Warisan</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed mb-6">
              Telusuri filosofi adat basandi syarak, keagungan gonjong rumah gadang, seni randai, dan kawasan heritage Kota Tua Padang.
            </p>
</div>
<a class="inline-flex items-center gap-1 font-label-md text-label-md text-tertiary font-bold" href="#">
<span>Warisan Sejarah</span>
<span class="material-symbols-outlined text-[16px] transition-transform group-hover:translate-x-1">arrow_forward</span>
</a>
</div>
</div>
</div>
</section>
<!-- DESTINASI POPULER KOTA PADANG (BENTO & CARD GRID) -->
<section class="w-full py-16 lg:py-24 bg-surface-container-low" id="destinasi">
<div class="max-w-[1280px] mx-auto px-6 lg:px-margin">
<!-- Section Header -->
<div class="flex flex-col md:flex-row md:items-end justify-between mb-12 gap-4">
<div>
<div class="flex items-center gap-2 text-primary mb-1">
<span class="material-symbols-outlined text-[18px]">recommend</span>
<span class="font-label-caps text-label-caps tracking-widest uppercase font-bold">Rekomendasi Utama</span>
</div>
<h2 class="font-headline-xl text-headline-xl text-on-surface font-extrabold tracking-tight">
            Destinasi Wisata Unggulan
          </h2>
<p class="font-body-md text-body-md text-on-surface-variant mt-1">
            Pilihan destinasi paling diminati wisatawan lokal maupun mancanegara sepanjang tahun.
          </p>
</div>
<a class="inline-flex items-center gap-1 font-label-lg text-label-lg text-primary hover:text-primary-container font-bold" href="#">
<span>Lihat Semua Destinasi (45)</span>
<span class="material-symbols-outlined text-[20px]">arrow_right_alt</span>
</a>
</div>
<!-- Card Grid -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
<!-- Destinasi 1: Pantai Padang (Taplau) -->
<div class="bg-surface-container-lowest rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col justify-between group">
<div>
<div class="relative w-full h-52 overflow-hidden">
<img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" data-alt="Wide vibrant view of Pantai Padang Taplau waterfront promenade during sunset, golden sunlight reflecting on ocean waves, bustling tourists walking on the paved seawall, food stalls selling roast corn, vivid orange sky." src="https://lh3.googleusercontent.com/aida-public/AB6AXuDxP_qYJrOaK4bg8PB7cEdcWFJsxshJdLXbndqj-mFmF3LKj1FnKwW4THxfJk1rGgodpxBM2GLulgyf3J_mOoJMn-qMNF8bqKehdyC2Q-xP1kv2W_S1gbAf3JYlhpeq_5ElJs39jDEzMCSTSExEWdC1YZUZYKIeu-XXLbbOC3dKXqPGPIwt5lSzm3NygnU3JiUIz4zD6_rWsjH--jMXlagkByfguIRyUfgr24LU3AdIOjIMDNMJsnwUrw"/>
<div class="absolute top-3 right-3 bg-surface-container-lowest/90 backdrop-blur-md px-3 py-1 rounded-full text-primary font-label-caps text-label-caps font-bold shadow-sm">
                Buka 24 Jam
              </div>
<button aria-label="Simpan Destinasi" class="absolute bottom-3 right-3 w-9 h-9 rounded-full bg-surface-container-lowest/80 hover:bg-surface-container-lowest text-on-surface flex items-center justify-center shadow-md transition-colors" type="button">
<span class="material-symbols-outlined text-[20px]">bookmark_border</span>
</button>
</div>
<div class="p-5">
<div class="flex items-center justify-between gap-2 mb-2">
<span class="font-label-caps text-label-caps text-secondary font-bold uppercase">Wisata Bahari &amp; Sunset</span>
<div class="flex items-center gap-1 bg-surface-container-high px-2 py-0.5 rounded text-on-surface font-label-md text-label-md font-bold">
<span class="material-symbols-outlined text-[14px] text-secondary">star</span>
                  4.8 <span class="text-on-surface-variant font-normal">(1.2k)</span>
</div>
</div>
<h3 class="font-title-md text-title-md text-on-surface font-bold mb-2 group-hover:text-primary transition-colors">
                Pantai Padang (Taplau)
              </h3>
<p class="font-body-sm text-body-sm text-on-surface-variant line-clamp-2 mb-4 leading-relaxed">
                Pusat rekreasi pesisir legendaris dengan kuliner khas ikan bakar tepi laut, kelapa muda, dan lanskap matahari terbenam spektakuler.
              </p>
<div class="flex items-center gap-3 text-on-surface-variant font-body-sm text-body-sm mb-4">
<span class="flex items-center gap-1">
<span class="material-symbols-outlined text-[16px] text-primary">near_me</span> Pusat Kota
                </span>
<span>•</span>
<span class="font-bold text-on-surface">Gratis Masuk</span>
</div>
</div>
</div>
<div class="px-5 pb-5">
<a class="w-full py-2.5 rounded-lg bg-surface-container-low hover:bg-primary hover:text-on-primary text-primary font-label-md text-label-md font-bold flex items-center justify-center transition-colors" href="#">
              Lihat Detail Destinasi
            </a>
</div>
</div>
<!-- Destinasi 2: Masjid Raya Sumatera Barat -->
<div class="bg-surface-container-lowest rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col justify-between group">
<div>
<div class="relative w-full h-52 overflow-hidden">
<img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" data-alt="Grand architectural exterior of Masjid Raya Sumatera Barat in Padang, featuring the distinctive concave sweeping curved roof inspired by Minangkabau gonjong houses and traditional carved songket textile wall motifs, surrounded by green manicured plaza under clear blue daylight." src="https://lh3.googleusercontent.com/aida-public/AB6AXuCl_r5cXXDtI5tJmPl9iaqqWCwmsPnefTlohekSNvNYiEeODj9-bsg0qWYwKCObdEXTQ63IN9MLgnoenHSGd8obja66DvvE4RwYexJ-_Vu0t9S7nOAa1YuWKMw0eKbpWVLZ-Td2pZhapQ378dtZyv10oySr1oXdFG0R5BMjTyFCAFEDCvuQwgPommAZ7Kg2uZHmif_CxKLZns65fOCt1Al0TDnbS-i6fO00Z36Cb9pLeZCFAcKawgJEXg"/>
<div class="absolute top-3 right-3 bg-surface-container-lowest/90 backdrop-blur-md px-3 py-1 rounded-full text-on-surface font-label-caps text-label-caps font-bold shadow-sm">
                Religi &amp; Ikon Kota
              </div>
<button aria-label="Simpan Destinasi" class="absolute bottom-3 right-3 w-9 h-9 rounded-full bg-surface-container-lowest/80 hover:bg-surface-container-lowest text-on-surface flex items-center justify-center shadow-md transition-colors" type="button">
<span class="material-symbols-outlined text-[20px]">bookmark_border</span>
</button>
</div>
<div class="p-5">
<div class="flex items-center justify-between gap-2 mb-2">
<span class="font-label-caps text-label-caps text-primary font-bold uppercase">Mahakarya Arsitektur</span>
<div class="flex items-center gap-1 bg-surface-container-high px-2 py-0.5 rounded text-on-surface font-label-md text-label-md font-bold">
<span class="material-symbols-outlined text-[14px] text-secondary">star</span>
                  4.9 <span class="text-on-surface-variant font-normal">(2.8k)</span>
</div>
</div>
<h3 class="font-title-md text-title-md text-on-surface font-bold mb-2 group-hover:text-primary transition-colors">
                Masjid Raya Sumatera Barat
              </h3>
<p class="font-body-sm text-body-sm text-on-surface-variant line-clamp-2 mb-4 leading-relaxed">
                Ikon mahakarya arsitektur gonjong khas Minangkabau berpadu ornamen ukiran songket megah tahan gempa yang diakui dunia.
              </p>
<div class="flex items-center gap-3 text-on-surface-variant font-body-sm text-body-sm mb-4">
<span class="flex items-center gap-1">
<span class="material-symbols-outlined text-[16px] text-primary">near_me</span> Padang Utara
                </span>
<span>•</span>
<span class="font-bold text-on-surface">Gratis Masuk</span>
</div>
</div>
</div>
<div class="px-5 pb-5">
<a class="w-full py-2.5 rounded-lg bg-surface-container-low hover:bg-primary hover:text-on-primary text-primary font-label-md text-label-md font-bold flex items-center justify-center transition-colors" href="#">
              Lihat Detail Destinasi
            </a>
</div>
</div>
<!-- Destinasi 3: Jembatan Siti Nurbaya & Kota Tua -->
<div class="bg-surface-container-lowest rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col justify-between group">
<div>
<div class="relative w-full h-52 overflow-hidden">
<img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" data-alt="Night cityscape of Jembatan Siti Nurbaya in Padang, illuminated by decorative yellow street lamps reflecting across the tranquil waters of Batang Arau river, wooden fishing boats anchored below, historical colonial buildings visible in background." src="https://lh3.googleusercontent.com/aida-public/AB6AXuBpLxRW1FWf-TlnZvTPKovbNX6uCrWe9A4UUCd55TIXHnVYFVKTDhwuNQ5CzJtV6rIAhPWV9z7oECHRdGQeikJoo7VmwEODVmP2dgTZxk8Bg0yC4Vq-11SMMU0qj3TY54-U3tMi-n71AuCTnB4jd2goTkB5zlRgwzNRrwB9kb8MOv9Jn12UbOmrQGpypVuDU1xFVxkp2zGpWP8YSDi0x5_ZJDY9d0VGcC5AQwe2z4FB5Ysu-4n1I_zmHg"/>
<div class="absolute top-3 right-3 bg-surface-container-lowest/90 backdrop-blur-md px-3 py-1 rounded-full text-secondary font-label-caps text-label-caps font-bold shadow-sm">
                Sejarah &amp; Romansa
              </div>
<button aria-label="Simpan Destinasi" class="absolute bottom-3 right-3 w-9 h-9 rounded-full bg-surface-container-lowest/80 hover:bg-surface-container-lowest text-on-surface flex items-center justify-center shadow-md transition-colors" type="button">
<span class="material-symbols-outlined text-[20px]">bookmark_border</span>
</button>
</div>
<div class="p-5">
<div class="flex items-center justify-between gap-2 mb-2">
<span class="font-label-caps text-label-caps text-tertiary font-bold uppercase">Wisata Heritage Malam</span>
<div class="flex items-center gap-1 bg-surface-container-high px-2 py-0.5 rounded text-on-surface font-label-md text-label-md font-bold">
<span class="material-symbols-outlined text-[14px] text-secondary">star</span>
                  4.7 <span class="text-on-surface-variant font-normal">(980)</span>
</div>
</div>
<h3 class="font-title-md text-title-md text-on-surface font-bold mb-2 group-hover:text-primary transition-colors">
                Jembatan Siti Nurbaya
              </h3>
<p class="font-body-sm text-body-sm text-on-surface-variant line-clamp-2 mb-4 leading-relaxed">
                Jembatan artistik yang melintasi Sungai Batang Arau menuju makam legenda Siti Nurbaya di puncak Gunung Padang.
              </p>
<div class="flex items-center gap-3 text-on-surface-variant font-body-sm text-body-sm mb-4">
<span class="flex items-center gap-1">
<span class="material-symbols-outlined text-[16px] text-primary">near_me</span> Batang Arau
                </span>
<span>•</span>
<span class="font-bold text-on-surface">Gratis Masuk</span>
</div>
</div>
</div>
<div class="px-5 pb-5">
<a class="w-full py-2.5 rounded-lg bg-surface-container-low hover:bg-primary hover:text-on-primary text-primary font-label-md text-label-md font-bold flex items-center justify-center transition-colors" href="#">
              Lihat Detail Destinasi
            </a>
</div>
</div>
<!-- Destinasi 4: Pulau Pasumpahan & Sirandah -->
<div class="bg-surface-container-lowest rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col justify-between group">
<div>
<div class="relative w-full h-52 overflow-hidden">
<img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" data-alt="Pristine aerial tropical viewpoint of Pulau Pasumpahan island off the coast of Padang, crystal clear turquoise water, vibrant shallow coral reefs visible beneath, bright white sand beach lined with coconut palms, vivid sunny tropical atmosphere." src="https://lh3.googleusercontent.com/aida-public/AB6AXuCaT99--8uGDlT0ESrq9DjsTyUg8DvTZjrtXMsOUNDl20wA8GFtsNaZECm25tYMPyO4BEpAKUJGAG7kCTeEXqdsM1tXBYmpa617c76mgjpgEXklREugJN2YoVaGWbf8DA5hiWh0nDKxPjTEn593ogj_MAO7tI0xSYa7YLNpv7prdrftsP3kr1FxNPUBAr3h5CaslBB8ELzNMNc4PU49-tw8neFRErOyFSt1TO2oEVIBECx4DsiEvqW6QQ"/>
<div class="absolute top-3 right-3 bg-surface-container-lowest/90 backdrop-blur-md px-3 py-1 rounded-full text-on-surface font-label-caps text-label-caps font-bold shadow-sm">
                Pulau Eksotis
              </div>
<button aria-label="Simpan Destinasi" class="absolute bottom-3 right-3 w-9 h-9 rounded-full bg-surface-container-lowest/80 hover:bg-surface-container-lowest text-on-surface flex items-center justify-center shadow-md transition-colors" type="button">
<span class="material-symbols-outlined text-[20px]">bookmark_border</span>
</button>
</div>
<div class="p-5">
<div class="flex items-center justify-between gap-2 mb-2">
<span class="font-label-caps text-label-caps text-secondary font-bold uppercase">Bahari &amp; Snorkeling</span>
<div class="flex items-center gap-1 bg-surface-container-high px-2 py-0.5 rounded text-on-surface font-label-md text-label-md font-bold">
<span class="material-symbols-outlined text-[14px] text-secondary">star</span>
                  4.9 <span class="text-on-surface-variant font-normal">(850)</span>
</div>
</div>
<h3 class="font-title-md text-title-md text-on-surface font-bold mb-2 group-hover:text-primary transition-colors">
                Pulau Pasumpahan &amp; Sirandah
              </h3>
<p class="font-body-sm text-body-sm text-on-surface-variant line-clamp-2 mb-4 leading-relaxed">
                Surga bahari tersembunyi dengan terumbu karang alami, pasir putih halus, dan air laut jernih untuk snorkeling serta diving.
              </p>
<div class="flex items-center gap-3 text-on-surface-variant font-body-sm text-body-sm mb-4">
<span class="flex items-center gap-1">
<span class="material-symbols-outlined text-[16px] text-primary">near_me</span> Teluk Kabung
                </span>
<span>•</span>
<span class="font-bold text-on-surface">Boat: Rp 35.000</span>
</div>
</div>
</div>
<div class="px-5 pb-5">
<a class="w-full py-2.5 rounded-lg bg-surface-container-low hover:bg-primary hover:text-on-primary text-primary font-label-md text-label-md font-bold flex items-center justify-center transition-colors" href="#">
              Lihat Detail Destinasi
            </a>
</div>
</div>
</div>
</div>
</section>
<!-- KALENDER EVENT TERDEKAT & POPULER -->
<section class="w-full py-16 lg:py-24 bg-surface" id="event">
<div class="max-w-[1280px] mx-auto px-6 lg:px-margin">
<!-- Section Title & Official Booking Header -->
<div class="flex flex-col md:flex-row md:items-end justify-between mb-12 gap-4">
<div>
<div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-secondary-fixed text-on-secondary-fixed font-label-caps text-label-caps uppercase font-bold mb-2">
<span class="material-symbols-outlined text-[16px]">confirmation_number</span>
            Tiket Terverifikasi Resmi
          </div>
<h2 class="font-headline-xl text-headline-xl text-on-surface font-extrabold tracking-tight">
            Event &amp; Festival Budaya Mendatang
          </h2>
<p class="font-body-md text-body-md text-on-surface-variant mt-1">
            Rayakan kekayaan tradisi, harmoni seni kontemporer, dan parade bahari spektakuler di Kota Padang.
          </p>
</div>
<a class="inline-flex items-center gap-2 bg-primary hover:bg-primary-container text-on-primary font-label-lg text-label-lg px-6 py-3 rounded-lg shadow-sm transition-colors" href="#">
<span>Kalender Lengkap 2025</span>
<span class="material-symbols-outlined text-[18px]">calendar_today</span>
</a>
</div>
<!-- Events List Cards -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
<!-- Event 1 -->
<div class="bg-surface-container-lowest rounded-2xl overflow-hidden shadow-sm hover:shadow-lg transition-all border-l-4 border-primary flex flex-col justify-between">
<div class="p-6">
<div class="flex items-start justify-between gap-4 mb-4">
<div class="flex flex-col items-center justify-center bg-primary text-on-primary rounded-xl px-4 py-2 text-center min-w-[70px]">
<span class="font-headline-sm text-headline-sm font-extrabold leading-none">18-20</span>
<span class="font-label-caps text-label-caps uppercase tracking-wider mt-1">JULI 2025</span>
</div>
<span class="px-3 py-1 rounded-full bg-surface-container text-on-surface font-label-caps text-label-caps font-bold">
                Tiket Terbuka
              </span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface font-bold mb-2">
              Festival Siti Nurbaya 2025
            </h3>
<p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed mb-4">
              Pawai akbar busana tradisi Minangkabau, lomba marandang massal melibatkan 100 koki pusaka, pentas teater randai kolosal, dan bazar ekonomi kreatif.
            </p>
<div class="flex flex-col gap-2 pt-2 border-t border-surface-container text-on-surface-variant font-body-sm text-body-sm">
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-[18px] text-primary">location_on</span>
<span>Kawasan Muaro &amp; Pantai Cimpago, Padang</span>
</div>
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-[18px] text-secondary">schedule</span>
<span>08.00 - 22.00 WIB (3 Hari Penuh)</span>
</div>
</div>
</div>
<div class="px-6 pb-6 pt-2 flex items-center justify-between gap-4 bg-surface-container-lowest">
<div>
<span class="font-label-caps text-label-caps text-on-surface-variant uppercase">Biaya Masuk</span>
<p class="font-title-md text-title-md text-primary font-extrabold">Gratis / Area VIP</p>
</div>
<button class="px-5 py-2.5 rounded-lg bg-secondary hover:bg-secondary-fixed text-on-secondary-fixed font-label-md text-label-md font-bold transition-colors" type="button">
              Pesan Tiket
            </button>
</div>
</div>
<!-- Event 2 -->
<div class="bg-surface-container-lowest rounded-2xl overflow-hidden shadow-sm hover:shadow-lg transition-all border-l-4 border-secondary flex flex-col justify-between">
<div class="p-6">
<div class="flex items-start justify-between gap-4 mb-4">
<div class="flex flex-col items-center justify-center bg-secondary text-on-secondary-fixed rounded-xl px-4 py-2 text-center min-w-[70px]">
<span class="font-headline-sm text-headline-sm font-extrabold leading-none">28</span>
<span class="font-label-caps text-label-caps uppercase tracking-wider mt-1">AGU 2025</span>
</div>
<span class="px-3 py-1 rounded-full bg-surface-container text-on-surface font-label-caps text-label-caps font-bold">
                Internasional
              </span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface font-bold mb-2">
              Padang Int. Dragon Boat Festival
            </h3>
<p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed mb-4">
              Kejuaraan dayung perahu naga lintas benua di sepanjang aliran Sungai Batang Arau, dimeriahkan pertunjukan barongsai akulturasi dan pesta kuliner tepi dermaga.
            </p>
<div class="flex flex-col gap-2 pt-2 border-t border-surface-container text-on-surface-variant font-body-sm text-body-sm">
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-[18px] text-primary">location_on</span>
<span>Sungai Batang Arau, Jembatan Siti Nurbaya</span>
</div>
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-[18px] text-secondary">schedule</span>
<span>09.00 - 17.30 WIB</span>
</div>
</div>
</div>
<div class="px-6 pb-6 pt-2 flex items-center justify-between gap-4 bg-surface-container-lowest">
<div>
<span class="font-label-caps text-label-caps text-on-surface-variant uppercase">Biaya Masuk</span>
<p class="font-title-md text-title-md text-secondary font-extrabold">Gratis Umum</p>
</div>
<button class="px-5 py-2.5 rounded-lg bg-surface-container-high hover:bg-secondary hover:text-on-secondary font-label-md text-label-md font-bold transition-colors" type="button">
              Detail Acara
            </button>
</div>
</div>
<!-- Event 3 -->
<div class="bg-surface-container-lowest rounded-2xl overflow-hidden shadow-sm hover:shadow-lg transition-all border-l-4 border-tertiary flex flex-col justify-between">
<div class="p-6">
<div class="flex items-start justify-between gap-4 mb-4">
<div class="flex flex-col items-center justify-center bg-tertiary text-on-tertiary rounded-xl px-4 py-2 text-center min-w-[70px]">
<span class="font-headline-sm text-headline-sm font-extrabold leading-none">15-18</span>
<span class="font-label-caps text-label-caps uppercase tracking-wider mt-1">SEP 2025</span>
</div>
<span class="px-3 py-1 rounded-full bg-surface-container text-on-surface font-label-caps text-label-caps font-bold">
                Ekspo UMKM
              </span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface font-bold mb-2">
              Minang Culinary &amp; Craft Expo 2025
            </h3>
<p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed mb-4">
              Eksibisi akbar gastronomi rempah, pameran mahakarya tenun songket Silungkang &amp; Pandai Sikek, lokakarya kerajinan perak Koto Gadang, dan demo masak masterchef lokal.
            </p>
<div class="flex flex-col gap-2 pt-2 border-t border-surface-container text-on-surface-variant font-body-sm text-body-sm">
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-[18px] text-primary">location_on</span>
<span>Padang Convention Center, Jl. Khatib Sulaiman</span>
</div>
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-[18px] text-secondary">schedule</span>
<span>10.00 - 21.00 WIB</span>
</div>
</div>
</div>
<div class="px-6 pb-6 pt-2 flex items-center justify-between gap-4 bg-surface-container-lowest">
<div>
<span class="font-label-caps text-label-caps text-on-surface-variant uppercase">Registrasi E-Pass</span>
<p class="font-title-md text-title-md text-tertiary font-extrabold">Rp 15.000 / Org</p>
</div>
<button class="px-5 py-2.5 rounded-lg bg-primary hover:bg-primary-container text-on-primary font-label-md text-label-md font-bold transition-colors" type="button">
              Daftar Tiket
            </button>
</div>
</div>
</div>
</div>
</section>
<!-- JELAJAHI KULINER LEGENDARIS (GASTRONOMI MINANG) -->
<section class="w-full py-16 lg:py-24 bg-surface-container-low">
<div class="max-w-[1280px] mx-auto px-6 lg:px-margin">
<div class="flex flex-col md:flex-row md:items-end justify-between mb-12 gap-4">
<div>
<span class="font-label-caps text-label-caps text-secondary uppercase tracking-widest font-bold">Pusaka Gastronomi Nusantara</span>
<h2 class="font-headline-xl text-headline-xl text-on-surface font-extrabold tracking-tight mt-1">
            Eksplorasi Kuliner Otentik Minang
          </h2>
<p class="font-body-md text-body-md text-on-surface-variant mt-1">
            Kelezatan rasa berakar pada kearifan memasak rempah yang diwariskan turun-temurun.
          </p>
</div>
<div class="flex items-center gap-2 overflow-x-auto pb-2">
<span class="px-3.5 py-1.5 rounded-full bg-primary text-on-primary font-label-md text-label-md font-bold whitespace-nowrap">Semua Menu</span>
<span class="px-3.5 py-1.5 rounded-full bg-surface-container-lowest hover:bg-surface-container text-on-surface font-label-md text-label-md cursor-pointer whitespace-nowrap">Nasi Padang</span>
<span class="px-3.5 py-1.5 rounded-full bg-surface-container-lowest hover:bg-surface-container text-on-surface font-label-md text-label-md cursor-pointer whitespace-nowrap">Sate &amp; Soto</span>
<span class="px-3.5 py-1.5 rounded-full bg-surface-container-lowest hover:bg-surface-container text-on-surface font-label-md text-label-md cursor-pointer whitespace-nowrap">Es Durian &amp; Manisan</span>
</div>
</div>
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
<!-- Kuliner 1: Rumah Makan Simpang Raya / Selamat -->
<div class="bg-surface-container-lowest rounded-2xl overflow-hidden shadow-sm hover:shadow-lg transition-all group flex flex-col justify-between">
<div>
<div class="relative w-full h-48 overflow-hidden">
<img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" data-alt="Appetizing close up food photography of authentic authentic Minang nasi Padang spread, featuring dark rich tender beef rendang infused with coconut oil, pristine pale fried Ayam Pop with red sambal cabai, gulai tunjang, cassava leaves, served on ceramic plates." src="https://lh3.googleusercontent.com/aida-public/AB6AXuAFju_r6eErgjwxHtiODSUM1a7fFCQUsr2U2mwzR3rNOSM2m3w8a9gM1ftM4MNzLKiKtciiS6AwgRYeyb7B4EU2gtMRS5Q3pE3TMvZ6bryU1HWYqB9-BHnVOMx2UKpbIq5YyvIepWUWAGezy7aP73TSIdKWLwWNQHlH88TpaVdvk4Pwli4CM7uJQ7kl7PO6FCbPnnCj3gE3ZjMm73ZgJIwfggNJqASncNUv-pMfII8f8JwvmzVwJ1MzPg"/>
<div class="absolute top-3 left-3 bg-primary text-on-primary px-2.5 py-1 rounded-md font-label-caps text-label-caps font-bold">
                Legendaris Sejak 1969
              </div>
</div>
<div class="p-5">
<div class="flex items-center justify-between text-on-surface-variant font-label-md text-label-md mb-2">
<span class="text-secondary font-bold">Nasi Padang &amp; Ayam Pop</span>
<span class="flex items-center gap-1"><span class="material-symbols-outlined text-[14px] text-secondary">star</span> 4.9</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface font-bold mb-2">
                RM Selamat &amp; Simpang Raya
              </h3>
<p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed mb-4">
                Pelopor ayam pop gurih lembut dengan cocolan sambal tomat khas dan rendang daging bumbu karamelisasi pekat.
              </p>
<div class="flex items-center justify-between text-on-surface-variant font-body-sm text-body-sm pt-3 border-t border-surface-container">
<span class="flex items-center gap-1"><span class="material-symbols-outlined text-[16px]">pin_drop</span> Jl. Pasar Gadang</span>
<span class="font-bold text-on-surface">Rp 30k - 70k</span>
</div>
</div>
</div>
<div class="px-5 pb-5">
<button class="w-full py-2 rounded-lg bg-surface-container-low hover:bg-surface-container font-label-md text-label-md font-bold text-on-surface transition-colors flex items-center justify-center gap-1.5" type="button">
<span class="material-symbols-outlined text-[16px]">navigation</span> Navigasi Lokasi
            </button>
</div>
</div>
<!-- Kuliner 2: Es Durian Ganti Nan Jombang -->
<div class="bg-surface-container-lowest rounded-2xl overflow-hidden shadow-sm hover:shadow-lg transition-all group flex flex-col justify-between">
<div>
<div class="relative w-full h-48 overflow-hidden">
<img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" data-alt="Delicious close up shot of refreshing Es Durian Ganti Nan Jombang in a clear tall glass, layers of thick creamy durian pulp puree, sweet chocolate condensed milk drizzle, shaved ice, grass jelly grass, topped with sweet red beans, daylight food photography." src="https://lh3.googleusercontent.com/aida-public/AB6AXuB6i_LnLZG66dQZkG2diWn5lKBRRvATG8QZnX2IHRrLMCfoEX3BRYX3EBK1uL_yHXeM3mYsRneHU7rIwb9jU2JMKnVMPu-qH_dWSD08-zXx4fLxY8Brm5CoTObiTm7F4gQTxD8i8oemm0tQsZ8GBmroyivPUMTD8YWchHL5JsDQ2mqQSa7N_BJw6quDDjh7sWplnCpBzsKBH_h0HMWIU6_02VPM0PvWIR-R1Pa5aOXcIC9g2J4BnxPlsg"/>
<div class="absolute top-3 left-3 bg-secondary text-on-secondary-fixed px-2.5 py-1 rounded-md font-label-caps text-label-caps font-bold">
                Ikon Dessert Pondok
              </div>
</div>
<div class="p-5">
<div class="flex items-center justify-between text-on-surface-variant font-label-md text-label-md mb-2">
<span class="text-secondary font-bold">Es Durian Spesial</span>
<span class="flex items-center gap-1"><span class="material-symbols-outlined text-[14px] text-secondary">star</span> 4.8</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface font-bold mb-2">
                Es Durian Ganti Nan Jombang
              </h3>
<p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed mb-4">
                Pelepas dahaga legendaris di kawasan pecinan Pondok, memadukan daging durian asli nan legit dengan siraman cokelat kental.
              </p>
<div class="flex items-center justify-between text-on-surface-variant font-body-sm text-body-sm pt-3 border-t border-surface-container">
<span class="flex items-center gap-1"><span class="material-symbols-outlined text-[16px]">pin_drop</span> Jl. Hos Cokroaminoto</span>
<span class="font-bold text-on-surface">Rp 25k - 40k</span>
</div>
</div>
</div>
<div class="px-5 pb-5">
<button class="w-full py-2 rounded-lg bg-surface-container-low hover:bg-surface-container font-label-md text-label-md font-bold text-on-surface transition-colors flex items-center justify-center gap-1.5" type="button">
<span class="material-symbols-outlined text-[16px]">navigation</span> Navigasi Lokasi
            </button>
</div>
</div>
<!-- Kuliner 3: Sate Padang Mak Syukur & Danguang -->
<div class="bg-surface-container-lowest rounded-2xl overflow-hidden shadow-sm hover:shadow-lg transition-all group flex flex-col justify-between">
<div>
<div class="relative w-full h-48 overflow-hidden">
<img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" data-alt="Sizzling plate of authentic Sate Padang with tender grilled beef and ox tongue skewers, generously drenched in thick glossy golden-yellow turmeric curry sauce, sprinkled with crispy fried shallots, served with sliced ketupat on banana leaf, warm restaurant ambience." src="https://lh3.googleusercontent.com/aida-public/AB6AXuC5tWcPuuvc2_NY5F_dvDkKbjZZ0TY0heBMFZXCcXHaeRFloLQRgVx4fXQA4DEZ8reHRkYcZFxo4EbrmZiHWf8uF07TlSP6YH0eA2nlJK-f4kWdJJc298sNSZxgzZBLCqTg2gOABiP4GSt6WZnsoBvgXaqOi8Y5UZf-Ou_8UUxB-nhWIARss4Aw_eagUljnJSi7A1di9W65sWFkHWmagpW47rv67N-VVxMl6ZDcHLLJ5LVdxCpuXSjgQw"/>
<div class="absolute top-3 left-3 bg-primary text-on-primary px-2.5 py-1 rounded-md font-label-caps text-label-caps font-bold">
                Kuah Rempah Gurih
              </div>
</div>
<div class="p-5">
<div class="flex items-center justify-between text-on-surface-variant font-label-md text-label-md mb-2">
<span class="text-secondary font-bold">Sate Daging &amp; Lidah</span>
<span class="flex items-center gap-1"><span class="material-symbols-outlined text-[14px] text-secondary">star</span> 4.8</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface font-bold mb-2">
                Sate Padang Mak Syukur
              </h3>
<p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed mb-4">
                Tusukan daging sapi empuk dipanggang arang batok kelapa, diguyur kuah kental kuning pekat kaya aroma kunyit, jahe, dan ketumbar.
              </p>
<div class="flex items-center justify-between text-on-surface-variant font-body-sm text-body-sm pt-3 border-t border-surface-container">
<span class="flex items-center gap-1"><span class="material-symbols-outlined text-[16px]">pin_drop</span> Jl. Bagindo Aziz Chan</span>
<span class="font-bold text-on-surface">Rp 32k - 45k</span>
</div>
</div>
</div>
<div class="px-5 pb-5">
<button class="w-full py-2 rounded-lg bg-surface-container-low hover:bg-surface-container font-label-md text-label-md font-bold text-on-surface transition-colors flex items-center justify-center gap-1.5" type="button">
<span class="material-symbols-outlined text-[16px]">navigation</span> Navigasi Lokasi
            </button>
</div>
</div>
<!-- Kuliner 4: Katupek Pitalah & Teh Talua Ampera -->
<div class="bg-surface-container-lowest rounded-2xl overflow-hidden shadow-sm hover:shadow-lg transition-all group flex flex-col justify-between">
<div>
<div class="relative w-full h-48 overflow-hidden">
<img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" data-alt="Traditional morning Minangkabau breakfast scene: a bowl of Katupek Pitalah with bamboo shoots and jackfruit coconut curry, paired next to a glass of foamy 5-layer Teh Talua egg tea with lime slice on side, wooden morning warung setting." src="https://lh3.googleusercontent.com/aida-public/AB6AXuBt1AVwc-nunK2Y9_6X-v9-zAZpw_gW8owTnicbSfgTzVdV64aFsvmFZLolRmSfSe5lGi3A3Z6i3eSKqTjFvX-nvxAzdb9btaJyGfATfmvKQ2f6db_XHVz1tzAT35lNAmvVz_VxctWPP4IOxCnWy8l6QAKmxPT6SsnuEyGMXQeQUucyxWMjIos5rQsCUlSNbL9vsLqHPhDPby1qeg_VtujBGg3cZ5Cs1jUOwFqVhf8X_hddMGKapi3NrA"/>
<div class="absolute top-3 left-3 bg-tertiary text-on-tertiary px-2.5 py-1 rounded-md font-label-caps text-label-caps font-bold">
                Sarapan Khas Minang
              </div>
</div>
<div class="p-5">
<div class="flex items-center justify-between text-on-surface-variant font-label-md text-label-md mb-2">
<span class="text-secondary font-bold">Sarapan Pagi &amp; Energi</span>
<span class="flex items-center gap-1"><span class="material-symbols-outlined text-[14px] text-secondary">star</span> 4.7</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface font-bold mb-2">
                Katupek &amp; Teh Talua
              </h3>
<p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed mb-4">
                Sarapan otentik ketupat kuah nangka rebung pedas berpadu dengan minuman penambah stamina teh kocok telur berbusa harum.
              </p>
<div class="flex items-center justify-between text-on-surface-variant font-body-sm text-body-sm pt-3 border-t border-surface-container">
<span class="flex items-center gap-1"><span class="material-symbols-outlined text-[16px]">pin_drop</span> Jl. Veteran &amp; Sawahan</span>
<span class="font-bold text-on-surface">Rp 12k - 25k</span>
</div>
</div>
</div>
<div class="px-5 pb-5">
<button class="w-full py-2 rounded-lg bg-surface-container-low hover:bg-surface-container font-label-md text-label-md font-bold text-on-surface transition-colors flex items-center justify-center gap-1.5" type="button">
<span class="material-symbols-outlined text-[16px]">navigation</span> Navigasi Lokasi
            </button>
</div>
</div>
</div>
</div>
</section>
<!-- SUARA & ASPIRASI WARGA PADANG (CIVIC SMART CITY SECTION) -->
<section class="w-full py-16 lg:py-20 bg-surface" id="laporan-warga">
<div class="max-w-[1280px] mx-auto px-6 lg:px-margin">
<div class="relative bg-gradient-to-br from-primary via-primary-container to-primary text-on-primary rounded-3xl p-8 lg:p-12 overflow-hidden shadow-xl">
<!-- Background Pattern Watermark -->
<div class="absolute -right-10 -bottom-10 w-80 h-80 opacity-10 pointer-events-none">
<span class="material-symbols-outlined text-[320px]">campaign</span>
</div>
<div class="relative z-10 grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
<div class="lg:col-span-7 flex flex-col gap-4">
<div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-secondary text-on-secondary font-label-caps text-label-caps uppercase tracking-wider w-max shadow-sm">
<span class="material-symbols-outlined text-[14px]">verified</span>
              Kanal Pelayanan &amp; Aspirasi Warga Padang
            </div>
<h2 class="font-headline-xl text-headline-xl text-on-primary font-extrabold tracking-tight leading-tight">
              Suara Masyarakat Padang: Bersama Mewujudkan Kota yang Bersih &amp; Nyaman
            </h2>
<p class="font-body-md text-body-md text-primary-fixed leading-relaxed">
              Menemukan jalan berlubang, lampu penerangan padam, tumpukan sampah pantai, atau parkir liar di sekitar Anda? Laporkan secara transparan melalui portal terintegrasi RuangPadang dengan tindak lanjut tim reaksi cepat dinas terkait.
            </p>
<!-- Metrics Card -->
<div class="flex flex-wrap items-center gap-6 pt-2">
<div class="flex items-center gap-3">
<div class="w-10 h-10 rounded-full bg-surface-container-lowest/15 flex items-center justify-center text-secondary-fixed">
<span class="material-symbols-outlined">mark_chat_read</span>
</div>
<div>
<p class="font-headline-sm text-headline-sm text-on-primary font-extrabold leading-tight">1.420+</p>
<p class="font-body-sm text-body-sm text-primary-fixed">Laporan Masuk 2025</p>
</div>
</div>
<div class="w-px h-10 bg-primary-fixed/20 hidden sm:block"></div>
<div class="flex items-center gap-3">
<div class="w-10 h-10 rounded-full bg-surface-container-lowest/15 flex items-center justify-center text-secondary-fixed">
<span class="material-symbols-outlined">check_circle</span>
</div>
<div>
<p class="font-headline-sm text-headline-sm text-on-primary font-extrabold leading-tight">94%</p>
<p class="font-body-sm text-body-sm text-primary-fixed">Tuntas Ditindaklanjuti</p>
</div>
</div>
<div class="w-px h-10 bg-primary-fixed/20 hidden sm:block"></div>
<div class="flex items-center gap-3">
<div class="w-10 h-10 rounded-full bg-surface-container-lowest/15 flex items-center justify-center text-secondary-fixed">
<span class="material-symbols-outlined">timer</span>
</div>
<div>
<p class="font-headline-sm text-headline-sm text-on-primary font-extrabold leading-tight">&lt; 24 Jam</p>
<p class="font-body-sm text-body-sm text-primary-fixed">Rerata Respon Pertama</p>
</div>
</div>
</div>
</div>
<!-- Action Box / Report Shortcuts -->
<div class="lg:col-span-5 bg-surface-container-lowest text-on-surface rounded-2xl p-6 lg:p-8 shadow-xl flex flex-col gap-4">
<h3 class="font-title-md text-title-md font-bold text-on-surface">Pilih Jenis Layanan Laporan</h3>
<div class="flex flex-col gap-2.5">
<a class="p-3 rounded-xl bg-surface-container-low hover:bg-surface-container flex items-center justify-between transition-colors group" href="#">
<div class="flex items-center gap-3">
<div class="w-9 h-9 rounded-lg bg-primary/10 text-primary flex items-center justify-center">
<span class="material-symbols-outlined text-[20px]">add_road</span>
</div>
<div>
<span class="font-label-lg text-label-lg font-bold block text-on-surface">Infrastruktur &amp; Jalan Rusak</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Jalan, jembatan, &amp; trotoar kota</span>
</div>
</div>
<span class="material-symbols-outlined text-on-surface-variant group-hover:text-primary transition-colors">chevron_right</span>
</a>
<a class="p-3 rounded-xl bg-surface-container-low hover:bg-surface-container flex items-center justify-between transition-colors group" href="#">
<div class="flex items-center gap-3">
<div class="w-9 h-9 rounded-lg bg-secondary/15 text-secondary flex items-center justify-center">
<span class="material-symbols-outlined text-[20px]">lightbulb</span>
</div>
<div>
<span class="font-label-lg text-label-lg font-bold block text-on-surface">Penerangan Lampu Jalan (PJU)</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Lampu mati, tiang rapuh, &amp; kabel</span>
</div>
</div>
<span class="material-symbols-outlined text-on-surface-variant group-hover:text-primary transition-colors">chevron_right</span>
</a>
<a class="p-3 rounded-xl bg-surface-container-low hover:bg-surface-container flex items-center justify-between transition-colors group" href="#">
<div class="flex items-center gap-3">
<div class="w-9 h-9 rounded-lg bg-tertiary/10 text-tertiary flex items-center justify-center">
<span class="material-symbols-outlined text-[20px]">delete</span>
</div>
<div>
<span class="font-label-lg text-label-lg font-bold block text-on-surface">Kebersihan &amp; Ketertiban Umum</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Sampah liar, drainase, &amp; parkir</span>
</div>
</div>
<span class="material-symbols-outlined text-on-surface-variant group-hover:text-primary transition-colors">chevron_right</span>
</a>
</div>
<div class="pt-3 flex items-center gap-3">
<a class="flex-1 bg-primary hover:bg-primary-container text-on-primary py-3 rounded-lg font-label-lg text-label-lg font-bold text-center transition-colors" href="#">
                Buat Laporan Baru
              </a>
<a class="flex-1 bg-surface-container-high hover:bg-surface-container text-on-surface py-3 rounded-lg font-label-md text-label-md font-bold text-center transition-colors" href="#">
                Cek Tiket Laporan
              </a>
</div>
</div>
</div>
</div>
</div>
</section>
<!-- PANDUAN WISATAWAN & NEWSLETTER (E-BOOK DOWNLOAD) -->
<section class="w-full py-16 bg-surface-container-low">
<div class="max-w-[1280px] mx-auto px-6 lg:px-margin">
<div class="bg-surface-container-lowest rounded-3xl p-8 lg:p-12 shadow-sm flex flex-col lg:flex-row items-center justify-between gap-8">
<div class="max-w-xl">
<div class="flex items-center gap-2 text-secondary mb-2">
<span class="material-symbols-outlined text-[20px]">menu_book</span>
<span class="font-label-caps text-label-caps uppercase font-bold tracking-wider">Panduan Resmi Wisata Padang 2025</span>
</div>
<h2 class="font-headline-lg text-headline-lg text-on-surface font-extrabold tracking-tight">
            Unduh E-Book Gratis: 3 Hari Eksplorasi Padang Tanpa Bingung
          </h2>
<p class="font-body-md text-body-md text-on-surface-variant mt-3 leading-relaxed">
            Berisi peta rute transportasi umum Trans Padang, daftar 50 kuliner halal legendaris terverifikasi, kontak sewa perahu ke pulau, serta etika adat Minang praktis.
          </p>
</div>
<div class="w-full lg:w-auto flex-1 max-w-md">
<form class="flex flex-col gap-3" onsubmit="event.preventDefault(); alert('Terima kasih! Tautan unduh E-Book Panduan Padang 2025 telah dikirim ke email Anda.');">
<div class="flex flex-col sm:flex-row gap-2">
<input class="flex-1 px-4 py-3 rounded-lg bg-surface-container text-on-surface placeholder:text-on-surface-variant font-body-md text-body-md focus:outline-none focus:bg-surface-container-lowest" placeholder="Masukkan alamat email aktif..." required="" type="email"/>
<button class="bg-secondary hover:bg-secondary-fixed text-on-secondary-fixed font-label-lg text-label-lg font-bold px-6 py-3 rounded-lg transition-colors flex items-center justify-center gap-2 whitespace-nowrap shadow-sm" type="submit">
<span class="material-symbols-outlined text-[18px]">download</span>
<span>Unduh PDF</span>
</button>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant flex items-center gap-1.5">
<span class="material-symbols-outlined text-[16px] text-primary">security</span> Bebas spam. Data Anda dilindungi undang-undang privasi daerah.
            </p>
</form>
</div>
</div>
</div>
</section>
</div>
<!-- CLIENT-SIDE TAB INTERACTION -->
<script>
  document.addEventListener('DOMContentLoaded', () => {
    const tabs = document.querySelectorAll('#hero-tabs .tab-btn');
    tabs.forEach(tab => {
      tab.addEventListener('click', () => {
        tabs.forEach(t => {
          t.classList.remove('bg-primary-container', 'text-on-primary');
          t.classList.add('bg-surface-container-low', 'text-on-surface-variant');
        });
        tab.classList.remove('bg-surface-container-low', 'text-on-surface-variant');
        tab.classList.add('bg-primary-container', 'text-on-primary');
      });
    });
  });
</script></main>
{{-- Mulai dari <div class="flex flex-col w-full"> sampai sebelum <footer> --}}

@endsection
