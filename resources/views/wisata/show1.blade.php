@extends('layouts.app')

@section('title', 'Detail Destinasi')

@section('content')

{{-- PASTE ISI UTAMA DARI code.html DI SINI --}}
<main class="w-full pt-20 bg-surface min-h-screen"><div class="flex flex-col w-full">
<!-- Subtle cultural gradient backdrop highlight -->
<div class="relative w-full overflow-hidden">
<div class="absolute -top-32 right-1/4 w-96 h-96 bg-primary/5 rounded-full blur-3xl pointer-events-none"></div>
<div class="absolute top-64 -left-20 w-80 h-80 bg-secondary/10 rounded-full blur-3xl pointer-events-none"></div>
<div class="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-margin py-6 flex flex-col gap-6">
<!-- Breadcrumb & Top Bar Utility -->
<nav aria-label="Breadcrumb" class="flex flex-wrap items-center justify-between gap-4 py-2 text-on-surface-variant">
<ol class="flex items-center gap-2 font-body-sm text-body-sm">
<li>
<a class="hover:text-primary transition-colors flex items-center gap-1 font-medium" data-path="beranda" href="#">
<span class="material-symbols-outlined text-[16px]">home</span>
              Beranda
            </a>
</li>
<li class="flex items-center text-outline">
<span class="material-symbols-outlined text-[14px]">chevron_right</span>
</li>
<li>
<a class="hover:text-primary transition-colors font-medium" data-path="destinasi-wisata" href="#">
              Destinasi Wisata
            </a>
</li>
<li class="flex items-center text-outline">
<span class="material-symbols-outlined text-[14px]">chevron_right</span>
</li>
<li class="text-on-surface font-semibold truncate max-w-[200px] sm:max-w-xs md:max-w-none">
            Pantai Air Manis &amp; Batu Malin Kundang
          </li>
</ol>
<!-- Social Action Buttons -->
<div class="flex items-center gap-2">
<button aria-label="Bagikan Tautan" class="flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-surface-container hover:bg-surface-container-high text-on-surface font-label-md text-label-md transition-all shadow-sm active:scale-95" type="button">
<span class="material-symbols-outlined text-[18px]">share</span>
<span>Bagikan</span>
</button>
<button aria-label="Simpan Favorit" class="flex items-center gap-1.5 px-3.5 py-1.5 rounded-lg bg-surface-container hover:bg-primary-fixed text-primary font-label-md text-label-md transition-all shadow-sm active:scale-95" id="favoriteBtn" type="button">
<span class="material-symbols-outlined text-[18px]" style="font-variation-settings: 'FILL' 1;">favorite</span>
<span class="text-on-surface font-semibold" id="favCount">1,842 tersimpan</span>
</button>
</div>
</nav>
<!-- Destination Title & Headline Header -->
<section class="flex flex-col gap-3">
<div class="flex flex-wrap items-center gap-2">
<span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-secondary-fixed text-on-secondary-fixed font-label-caps text-label-caps uppercase tracking-wider">
<span class="material-symbols-outlined text-[14px]">verified</span>
            Wisata Bahari &amp; Budaya Populer
          </span>
<span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-800 font-label-caps text-label-caps">
<span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
            Buka Hari Ini
          </span>
<span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-surface-container-high text-on-surface font-label-caps text-label-caps">
<span class="material-symbols-outlined text-[14px] text-secondary">star</span>
<strong class="text-on-surface">4.8</strong> (2,150+ ulasan terverifikasi)
          </span>
</div>
<h1 class="font-headline-xl text-headline-xl text-on-surface tracking-tight leading-tight md:text-[44px] md:leading-[52px]">
          Pantai Air Manis &amp; Legenda Batu Malin Kundang
        </h1>
<!-- Quick Info Strip -->
<div class="flex flex-wrap items-center gap-y-2 gap-x-6 pt-1 text-on-surface-variant font-body-sm text-body-sm">
<div class="flex items-center gap-1.5">
<span class="material-symbols-outlined text-[18px] text-primary">location_on</span>
<span>Jl. Pantai Air Manis, Teluk Kabung Utara, Padang Selatan</span>
</div>
<div class="flex items-center gap-1.5">
<span class="material-symbols-outlined text-[18px] text-secondary">payments</span>
<span>Retribusi: <strong class="text-on-surface font-semibold">Rp 10.000</strong> / orang</span>
</div>
<div class="flex items-center gap-1.5">
<span class="material-symbols-outlined text-[18px] text-primary">schedule</span>
<span>06:00 – 18:30 WIB</span>
</div>
<div class="flex items-center gap-1.5">
<span class="material-symbols-outlined text-[18px] text-on-surface">near_me</span>
<span>~15 Menit dari Pusat Kota Padang</span>
</div>
</div>
</section>
<!-- Luxury Bento Gallery Grid -->
<section class="relative w-full rounded-2xl overflow-hidden shadow-md bg-surface-container">
<div class="grid grid-cols-1 md:grid-cols-4 md:grid-rows-2 gap-2 h-[340px] sm:h-[440px] md:h-[500px]">
<!-- Big Hero Image (Takes 2 cols & 2 rows on desktop) -->
<div class="relative md:col-span-2 md:row-span-2 overflow-hidden group">
<img alt="Panorama Garis Pantai Air Manis &amp; Samudra Hindia" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500 ease-out" data-alt="Wide panoramic vista of Pantai Air Manis Padang during warm golden hour sunset with gentle waves washing over broad golden sandy shores and the lush green silhouette of Pulau Pisang Ketek in the background, authentic West Sumatra coastal atmosphere" src="https://lh3.googleusercontent.com/aida-public/AB6AXuCToGva8CBqY4SQGdJxH3mnfu2Ixx90zzpR6rEqySAZL8xKCGv5GWarnnQEzE5TZUZ-_yG9uhQKVrgYiJS_lVdpejA8rxfL71wgYtgblXsuZeAruNjEb8O2SqlODvHv9Vqf1gAxN6K_75cMaB5DjHLI9O3FwhO6GWRXZFjYVjzXhfmB19j5K5sXgvzk0Yup1358H_am_Pc20PqkbiThPBEud4kpCzkwHZO7_KxQCUbLqKjX-78JFH4pOw"/>
<div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent opacity-80 pointer-events-none"></div>
<div class="absolute bottom-4 left-4 right-4 text-on-primary pointer-events-none">
<span class="px-2.5 py-1 rounded bg-black/40 backdrop-blur-md text-[11px] font-label-caps uppercase tracking-wider">Pantai Utama &amp; Pulau Pisang</span>
<p class="font-title-md text-title-md text-white font-semibold mt-1">Garis Pantai Landai Berpasir Eksotis</p>
</div>
</div>
<!-- Secondary Image 1: Relief Malin Kundang -->
<div class="relative overflow-hidden group hidden sm:block">
<img alt="Situs Prasasti Malin Kundang Terkutuk" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500 ease-out" data-alt="Detailed close-up capture of the famous stone sculpture of Malin Kundang prostrated on the sandy shore surrounded by fossilized ship wreckage ropes and barrels under clear morning sun light" src="https://lh3.googleusercontent.com/aida-public/AB6AXuCrgVjra7xY6L98PIFMZmfM0LgIewltze5s9tdJhv4P9_7feRTUyiYAP_iQl_rEJ5vepKzmksJeLvnd27T1yfioObZo6aw2X4USDmKoWOypXlhHFxGXeQSmo7qtIzjBM5CG0U3WIpeOztRHuc1QN0r7_S8EIALzKUVTyoRfr_plJicC7qGNUyJYVm-Nmc5KU6k03wu-ky_LtFcs4ReO-qQESvnvJqBqSD6c1MA-bSee1k0ZtNeZQ0gQvg"/>
<div class="absolute inset-0 bg-gradient-to-t from-black/50 via-transparent to-transparent pointer-events-none"></div>
<span class="absolute bottom-2.5 left-3 text-white font-label-md text-label-md font-medium">Situs Batu Malin Kundang</span>
</div>
<!-- Secondary Image 2: Sunset -->
<div class="relative overflow-hidden group hidden sm:block">
<img alt="Momen Lembayung Senja di Samudra Hindia" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500 ease-out" data-alt="Vibrant tropical sunset at Pantai Air Manis Padang casting fiery crimson and golden reflections on tidal pools with silhouettes of coconut palm trees against the Indian Ocean horizon" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDdzUhobYi2LqUtdUppSYm8uwjLavR4YPtmaRuDayB61i1WfRMMMgb-JSG08BdCLlFKqoKaT9rAR8j5hIP8cccKJ1XEPJdRbG5yORMvYzS-RU1nqMx_72UBMy9qk-F3ALmlngmPzYMLAOjq0SUEpiRdFKv0q8pT8oaDBG2eQSvgboAgZGLN3E6lqLYT3eg21VZir856fhgw6H8DU5nK8MtQUeZQRXPx63uvyqcUQlzNMNQcDKnE4UtSNw"/>
<div class="absolute inset-0 bg-gradient-to-t from-black/50 via-transparent to-transparent pointer-events-none"></div>
<span class="absolute bottom-2.5 left-3 text-white font-label-md text-label-md font-medium">Sunset Spektakuler</span>
</div>
<!-- Secondary Image 3: ATV Adventure -->
<div class="relative overflow-hidden group hidden md:block">
<img alt="Aktivitas ATV di Hamparan Pasir" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500 ease-out" data-alt="Action perspective of travelers riding four-wheel quad ATV bikes across wide wet sand on Pantai Air Manis beach with sea spray and distant hill cliffs under bright sunny sky" src="https://lh3.googleusercontent.com/aida-public/AB6AXuAKh-gt2z5jtel9w5if_rP_A3eyqD4YT7fI1co-7678ixbbcRVsljGV3epzWn4UlQ2yAxX9ZyPPZ5spxEa_2-kdu7p3wmlygiRr9aUpXEtzwe774lH9231fYm2ibJm9YGHlWqFiIe_XoPCsxvG9rE9wH6Gqw3RMTIoSiG4IHmN_61vZUUzgoiZQ7iFYTUvjBdsEzQk3dHNyuEyPRQNqs8-L-_mVhbM47MQv7Oefictm9fnTzZ3FTD57bA"/>
<div class="absolute inset-0 bg-gradient-to-t from-black/50 via-transparent to-transparent pointer-events-none"></div>
<span class="absolute bottom-2.5 left-3 text-white font-label-md text-label-md font-medium">Wahana Petualangan ATV</span>
</div>
<!-- Secondary Image 4: Kuliner Lokal -->
<div class="relative overflow-hidden group hidden md:block">
<img alt="Warung Kelapa Muda dan Kuliner Minang" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500 ease-out" data-alt="Traditional beachside Minangkabau food stall serving freshly cracked green coconuts with colorful authentic Padang Es Tebak dessert bowl on rustic bamboo table facing ocean waves" src="https://lh3.googleusercontent.com/aida-public/AB6AXuCshO_Z7RVOG6w5m0dvX9PhSlBG9BZoQm0JyiPMyilk1KSn8UAqQUATe4306cqF0HxrAV8T-0SAWFhcXeRbS9F8Cr_vWuhWCjCiraVRG6E-mBnZBsV1ES1SfEZVZWQNcb10uMHwa5GwwVrYbg2YmXUTVVBVvYVlxVwmeesymix-TIihG7GG8XsgiTpTJSspYZSz1U4edKY4AHodzJP-B1SA8Z7KnoR8k7GwiGzJPBYQEc-8zOWSPvp8dA"/>
<div class="absolute inset-0 bg-gradient-to-t from-black/50 via-transparent to-transparent pointer-events-none"></div>
<span class="absolute bottom-2.5 left-3 text-white font-label-md text-label-md font-medium">Kelapa Muda &amp; Es Tebak</span>
</div>
</div>
<!-- View All Photos Action Button -->
<button class="absolute bottom-4 right-4 z-10 flex items-center gap-2 px-4 py-2 bg-surface-container-lowest/90 backdrop-blur-md text-on-surface hover:bg-surface-container-lowest font-label-md text-label-md font-semibold rounded-lg shadow-md transition-all active:scale-95" type="button">
<span class="material-symbols-outlined text-[18px]">photo_library</span>
<span>Lihat Semua Foto (28 Foto)</span>
</button>
</section>
<!-- 2-Column Main Layout (8 Cols Content + 4 Cols Sticky Action Card) -->
<div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start mt-2">
<!-- LEFT COLUMN (8 Columns) -->
<div class="lg:col-span-8 flex flex-col gap-10">
<!-- Interactive Tab Nav Strip -->
<div class="sticky top-20 z-20 bg-surface/95 backdrop-blur-md pt-2 pb-1 border-b border-surface-container-high">
<div class="flex items-center gap-2 overflow-x-auto no-scrollbar" id="contentTabGroup">
<button class="tab-trigger active px-4 py-2 rounded-full bg-primary text-on-primary font-label-md text-label-md whitespace-nowrap transition-all shadow-sm" id="tab-btn-tentang" onclick="switchTab('tentang')">
                Tentang &amp; Deskripsi
              </button>
<button class="tab-trigger px-4 py-2 rounded-full bg-surface-container text-on-surface-variant hover:text-on-surface font-label-md text-label-md whitespace-nowrap transition-all" id="tab-btn-legenda" onclick="switchTab('legenda')">
                Sejarah &amp; Legenda
              </button>
<button class="tab-trigger px-4 py-2 rounded-full bg-surface-container text-on-surface-variant hover:text-on-surface font-label-md text-label-md whitespace-nowrap transition-all" id="tab-btn-atraksi" onclick="switchTab('atraksi')">
                Atraksi &amp; Aktivitas
              </button>
<button class="tab-trigger px-4 py-2 rounded-full bg-surface-container text-on-surface-variant hover:text-on-surface font-label-md text-label-md whitespace-nowrap transition-all" id="tab-btn-rute" onclick="switchTab('rute')">
                Peta &amp; Aksesibilitas
              </button>
<button class="tab-trigger px-4 py-2 rounded-full bg-surface-container text-on-surface-variant hover:text-on-surface font-label-md text-label-md whitespace-nowrap transition-all" id="tab-btn-ulasan" onclick="switchTab('ulasan')">
                Ulasan Wisatawan
              </button>
</div>
</div>
<!-- Section: Cerita Rakyat & Deskripsi Komprehensif -->
<article class="flex flex-col gap-5 scroll-mt-32" id="section-tentang">
<div class="flex items-center gap-2 text-primary font-label-caps text-label-caps tracking-widest uppercase">
<span class="w-8 h-[2px] bg-primary"></span>
<span>Warisan Pesisir Minangkabau</span>
</div>
<h2 class="font-headline-lg text-headline-lg text-on-surface">
              Pesona Ombak Tenang, Hamparan Pasir Lebar, dan Simbol Bakti Anak
            </h2>
<div class="font-body-md text-body-md text-on-surface-variant leading-relaxed flex flex-col gap-4">
<p>
<strong>Pantai Air Manis</strong> (atau kerap disebut <em>Aia Manih</em> dalam dialek Minang) adalah salah satu magnet wisata terpopuler di Kota Padang. Membentang di sebelah selatan kaki Gunung Padang, pantai ini memiliki kontur landai dengan hamparan pasir berwarna cokelat eksotis yang sangat padat saat tersapu pasang surut air laut, menjadikannya arena ideal untuk berjalan santai, bermain pasir, hingga menjelajah dengan kendaraan ATV.
              </p>
<p>
                Daya pikat paling magis dari pantai ini berpusat pada sebuah formasi batu karang menyerupai manusia yang sedang bersujud menghadap tanah, dikelilingi serpihan batu mirip geladak kapal karam, pecahan tali tambang, serta tong perbekalan. Inilah monumen alami <strong>Batu Malin Kundang</strong>—simbol cerita rakyat legendaris Minangkabau tentang kutukan ibu (*Mande Rubayah*) terhadap anak kandungnya yang mengingkari asal-usul dan bersikap durhaka setelah meraih kejayaan di rantau.
              </p>
</div>
<!-- Insight Highlight Box -->
<div class="rounded-xl bg-surface-container-low p-5 flex flex-col sm:flex-row gap-4 items-start shadow-sm">
<div class="p-3 rounded-lg bg-primary-fixed text-primary flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-[28px]">explore</span>
</div>
<div class="flex flex-col gap-1">
<h3 class="font-title-md text-title-md text-on-surface font-bold">Daya Tarik Pulau Pisang Ketek</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed">
                  Tepat di seberang Pantai Air Manis bertengger <strong>Pulau Pisang Ketek</strong>. Fenomena unik terjadi setiap siang menjelang sore hari ketika pasang air laut mulai surut: wisatawan dapat menyeberang langsung ke pulau tak berpenghuni tersebut hanya dengan berjalan kaki di atas gosong pasir dangkal tanpa bantuan perahu.
                </p>
</div>
</div>
</article>
<!-- Section: Sorotan Aktivitas & Pengalaman -->
<section class="flex flex-col gap-6 scroll-mt-32" id="section-atraksi">
<div>
<span class="text-secondary font-label-caps text-label-caps uppercase tracking-wider font-bold">Rekomendasi Petualangan</span>
<h2 class="font-headline-md text-headline-md text-on-surface mt-1">4 Pengalaman Terbaik yang Wajib Dicoba</h2>
</div>
<div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
<!-- Card 1 -->
<div class="bg-surface-container-lowest p-5 rounded-xl shadow-sm hover:shadow-md transition-shadow flex flex-col justify-between gap-4">
<div class="flex items-start gap-3">
<div class="w-10 h-10 rounded-lg bg-primary/10 text-primary flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-[24px]">sports_motorsports</span>
</div>
<div>
<h3 class="font-title-md text-title-md text-on-surface font-bold">Jelajah ATV Pantai</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-1">
                      Kemudikan kendaraan segala medan menelusuri pesisir pantai sejauh 2 kilometer dengan tarif mulai Rp 50.000 / 30 menit.
                    </p>
</div>
</div>
<div class="flex items-center justify-between pt-2 border-t border-surface-container-high font-label-caps text-label-caps text-on-surface-variant">
<span>Sensasi Adrenalin</span>
<span class="text-primary font-bold">Tersedia Setiap Hari</span>
</div>
</div>
<!-- Card 2 -->
<div class="bg-surface-container-lowest p-5 rounded-xl shadow-sm hover:shadow-md transition-shadow flex flex-col justify-between gap-4">
<div class="flex items-start gap-3">
<div class="w-10 h-10 rounded-lg bg-secondary/10 text-secondary flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-[24px]">hiking</span>
</div>
<div>
<h3 class="font-title-md text-title-md text-on-surface font-bold">Jalan Kaki ke Pulau Pisang</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-1">
                      Menyeberangi selat dangkal di atas pasir putih ketika air laut surut (sekitar pukul 14:00 - 16:30 WIB).
                    </p>
</div>
</div>
<div class="flex items-center justify-between pt-2 border-t border-surface-container-high font-label-caps text-label-caps text-on-surface-variant">
<span>Eksplorasi Alam</span>
<span class="text-secondary font-bold">Fenomena Surut Pasang</span>
</div>
</div>
<!-- Card 3 -->
<div class="bg-surface-container-lowest p-5 rounded-xl shadow-sm hover:shadow-md transition-shadow flex flex-col justify-between gap-4">
<div class="flex items-start gap-3">
<div class="w-10 h-10 rounded-lg bg-orange-100 text-orange-800 flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-[24px]">wb_twilight</span>
</div>
<div>
<h3 class="font-title-md text-title-md text-on-surface font-bold">Matahari Terbenam Samudra</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-1">
                      Menikmati panorama siluet pulau sambil menyeruput kelapa muda segar di bibir pantai Samudra Hindia lepas.
                    </p>
</div>
</div>
<div class="flex items-center justify-between pt-2 border-t border-surface-container-high font-label-caps text-label-caps text-on-surface-variant">
<span>Golden Hour Padang</span>
<span class="text-primary font-bold">Pukul 17:45 - 18:25</span>
</div>
</div>
<!-- Card 4 -->
<div class="bg-surface-container-lowest p-5 rounded-xl shadow-sm hover:shadow-md transition-shadow flex flex-col justify-between gap-4">
<div class="flex items-start gap-3">
<div class="w-10 h-10 rounded-lg bg-surface-container-high text-on-surface flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-[24px]">storefront</span>
</div>
<div>
<h3 class="font-title-md text-title-md text-on-surface font-bold">Kerajinan Suvenir Lokal</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-1">
                      Membeli cenderamata ukiran kulit kerang, kaos bertema Malin Kundang, serta kerupuk sanjai balado khas Padang.
                    </p>
</div>
</div>
<div class="flex items-center justify-between pt-2 border-t border-surface-container-high font-label-caps text-label-caps text-on-surface-variant">
<span>Ekonomi Kreatif</span>
<span class="text-on-surface font-bold">20+ Kios UMKM Binaan</span>
</div>
</div>
</div>
</section>
<!-- Section: Fasilitas & Aksesibilitas Publik -->
<section class="flex flex-col gap-5">
<h2 class="font-headline-md text-headline-md text-on-surface">Fasilitas Penunjang Kawasan</h2>
<div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-3">
<div class="p-4 rounded-xl bg-surface-container-low flex flex-col items-center text-center gap-2">
<span class="material-symbols-outlined text-primary text-[28px]">local_parking</span>
<span class="font-title-md text-title-md text-on-surface">Area Parkir Luas</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Bus, Minibus &amp; Motor</span>
</div>
<div class="p-4 rounded-xl bg-surface-container-low flex flex-col items-center text-center gap-2">
<span class="material-symbols-outlined text-primary text-[28px]">mosque</span>
<span class="font-title-md text-title-md text-on-surface">Musholla Nyaman</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Tempat wudhu bersih</span>
</div>
<div class="p-4 rounded-xl bg-surface-container-low flex flex-col items-center text-center gap-2">
<span class="material-symbols-outlined text-primary text-[28px]">shower</span>
<span class="font-title-md text-title-md text-on-surface">Kamar Bilas &amp; Toilet</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Air tawar higienis</span>
</div>
<div class="p-4 rounded-xl bg-surface-container-low flex flex-col items-center text-center gap-2">
<span class="material-symbols-outlined text-primary text-[28px]">restaurant</span>
<span class="font-title-md text-title-md text-on-surface">Sentra Kuliner Seafood</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Ikan bakar &amp; kelapa muda</span>
</div>
<div class="p-4 rounded-xl bg-surface-container-low flex flex-col items-center text-center gap-2">
<span class="material-symbols-outlined text-secondary text-[28px]">deck</span>
<span class="font-title-md text-title-md text-on-surface">Sewa Gazebo &amp; Payung</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Peneduh santai keluarga</span>
</div>
<div class="p-4 rounded-xl bg-surface-container-low flex flex-col items-center text-center gap-2">
<span class="material-symbols-outlined text-secondary text-[28px]">accessible</span>
<span class="font-title-md text-title-md text-on-surface">Akses Kursi Roda</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Jalur pedestrian plaza</span>
</div>
<div class="p-4 rounded-xl bg-surface-container-low flex flex-col items-center text-center gap-2">
<span class="material-symbols-outlined text-secondary text-[28px]">medical_services</span>
<span class="font-title-md text-title-md text-on-surface">Posko P3K &amp; Balawista</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Pengawas keselamatan laut</span>
</div>
<div class="p-4 rounded-xl bg-surface-container-low flex flex-col items-center text-center gap-2">
<span class="material-symbols-outlined text-secondary text-[28px]">wifi</span>
<span class="font-title-md text-title-md text-on-surface">Spot WiFi Padang Juara</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Koneksi gratis pemko</span>
</div>
</div>
</section>
<!-- Section: Peta Interaktif & Petunjuk Arah Lengkap -->
<section class="flex flex-col gap-5 scroll-mt-32" id="section-rute">
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
<div>
<span class="text-primary font-label-caps text-label-caps uppercase tracking-wider font-bold">Navigasi Terpadu</span>
<h2 class="font-headline-md text-headline-md text-on-surface">Peta Lokasi &amp; Aksesibilitas Rute</h2>
</div>
<div class="flex items-center gap-2">
<button class="px-3 py-1.5 rounded-lg bg-surface-container-high hover:bg-surface-variant text-on-surface font-label-md text-label-md flex items-center gap-1.5 transition-colors" onclick="navigator.clipboard.writeText('-0.990422, 100.354146'); alert('Titik koordinat berhasil disalin ke clipboard!');">
<span class="material-symbols-outlined text-[16px]">content_copy</span>
                  Salin Titik GPS
                </button>
</div>
</div>
<!-- Map View Container with data-location pipeline -->
<div class="relative w-full h-80 rounded-2xl overflow-hidden shadow-sm">
<div class="w-full h-full bg-cover bg-center flex items-end p-4 sm:p-6" data-location="Pantai Air Manis Padang West Sumatra" style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuBl9y3xXMJewRDx0POvJJxru63r1s0HzayaZ3hx1DS1jLzOyGZpbZTcq8cIAojqjofZ2XncC9jLD8ks6vCV-Zjgv6PxlqpK4riQ17UVXyxfq-bpTkDtxoRfcUs9xsNxA7x41SINj_0FFFE2vlfZlBRx7s77KVFHq8gpOOt6m5dJDBqhYQ_PZgK9uY0XiYeTtyv1d_uOHmjQRd-1NjIsHt1nteRwezO15QmEEQ4OYtwdJRwX8yE9gz-cdw')">
<div class="bg-surface/95 backdrop-blur-md p-4 rounded-xl shadow-lg max-w-sm flex flex-col gap-2">
<div class="flex items-center gap-2">
<span class="w-3 h-3 rounded-full bg-primary animate-ping"></span>
<strong class="font-title-md text-title-md text-on-surface">Pantai Air Manis Padang</strong>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant">
                    Koordinat: -0.9904° S, 100.3541° E | Akses jalan aspal hotmix halus via jalur Jembatan Siti Nurbaya &amp; Teluk Bayur.
                  </p>
<a class="mt-1 inline-flex items-center gap-1.5 text-primary font-label-md text-label-md font-bold hover:underline" href="https://maps.google.com" rel="noopener noreferrer" target="_blank">
<span>Buka Rute Navigasi Google Maps</span>
<span class="material-symbols-outlined text-[16px]">open_in_new</span>
</a>
</div>
</div>
</div>
<!-- Panduan Rute Transportasi -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-4">
<div class="p-4 rounded-xl bg-surface-container-lowest shadow-sm flex flex-col gap-2">
<div class="flex items-center gap-2 text-primary font-title-md text-title-md font-bold">
<span class="material-symbols-outlined text-[22px]">directions_car</span>
                  Kendaraan Pribadi
                </div>
<p class="font-body-sm text-body-sm text-on-surface-variant">
                  Dari pusat kota melalui Jl. Nipah &amp; Jembatan Siti Nurbaya menembus jalur baru bukit Pantai Air Manis (~15-20 menit).
                </p>
</div>
<div class="p-4 rounded-xl bg-surface-container-lowest shadow-sm flex flex-col gap-2">
<div class="flex items-center gap-2 text-secondary font-title-md text-title-md font-bold">
<span class="material-symbols-outlined text-[22px]">directions_bus</span>
                  Trans Padang (Bus)
                </div>
<p class="font-body-sm text-body-sm text-on-surface-variant">
                  Gunakan Koridor 3 (Pasar Raya – Teluk Kabung), turun di Halte Simpang Aie Manih, sambung angkutan umum lokal / ojek online (~5 menit).
                </p>
</div>
<div class="p-4 rounded-xl bg-surface-container-lowest shadow-sm flex flex-col gap-2">
<div class="flex items-center gap-2 text-on-surface font-title-md text-title-md font-bold">
<span class="material-symbols-outlined text-[22px]">flight_land</span>
                  Dari Bandara BIM
                </div>
<p class="font-body-sm text-body-sm text-on-surface-variant">
                  Jarak 29 km melintasi Jalan By Pass Padang atau Kereta Minangkabau Ekspres menuju Stasiun Simpang Haru lalu sambung taksi (~45 menit).
                </p>
</div>
</div>
</section>
<!-- Section: Tarif Retribusi Resmi & Tiket Masuk -->
<section class="flex flex-col gap-4">
<div class="flex items-center justify-between">
<h2 class="font-headline-md text-headline-md text-on-surface">Rincian Retribusi Resmi (Perda Kota Padang)</h2>
<span class="px-2.5 py-1 rounded bg-surface-container font-label-caps text-label-caps text-on-surface-variant">Update 2025</span>
</div>
<div class="overflow-x-auto rounded-xl shadow-sm bg-surface-container-lowest">
<table class="w-full text-left font-body-sm text-body-sm">
<thead class="bg-surface-container font-label-md text-label-md text-on-surface">
<tr>
<th class="p-3.5">Kategori Pengunjung / Fasilitas</th>
<th class="p-3.5">Tarif Resmi</th>
<th class="p-3.5 hidden sm:table-cell">Keterangan</th>
</tr>
</thead>
<tbody class="divide-y divide-surface-container-high text-on-surface-variant">
<tr class="hover:bg-surface-container-low transition-colors">
<td class="p-3.5 font-medium text-on-surface">Wisatawan Domestik Dewasa</td>
<td class="p-3.5 font-bold text-primary">Rp 10.000 / orang</td>
<td class="p-3.5 hidden sm:table-cell">Termasuk asuransi keselamatan Jasa Raharja</td>
</tr>
<tr class="hover:bg-surface-container-low transition-colors">
<td class="p-3.5 font-medium text-on-surface">Anak-anak (&lt; 10 tahun)</td>
<td class="p-3.5 font-bold text-primary">Rp 5.000 / orang</td>
<td class="p-3.5 hidden sm:table-cell">Anak balita usia di bawah 3 tahun gratis</td>
</tr>
<tr class="hover:bg-surface-container-low transition-colors">
<td class="p-3.5 font-medium text-on-surface">Wisatawan Mancanegara (Mancanegara)</td>
<td class="p-3.5 font-bold text-primary">Rp 25.000 / orang</td>
<td class="p-3.5 hidden sm:table-cell">Dilengkapi brosur panduan bilingual digital</td>
</tr>
<tr class="hover:bg-surface-container-low transition-colors">
<td class="p-3.5 font-medium text-on-surface">Parkir Kendaraan Roda Dua (Motor)</td>
<td class="p-3.5 font-semibold text-on-surface">Rp 3.000 / unit</td>
<td class="p-3.5 hidden sm:table-cell">Karcis resmi gate elektronik</td>
</tr>
<tr class="hover:bg-surface-container-low transition-colors">
<td class="p-3.5 font-medium text-on-surface">Parkir Kendaraan Roda Empat (Mobil)</td>
<td class="p-3.5 font-semibold text-on-surface">Rp 5.000 / unit</td>
<td class="p-3.5 hidden sm:table-cell">Area kantong parkir berkanopi pohon pelindung</td>
</tr>
</tbody>
</table>
</div>
</section>
<!-- Section: Ulasan Pengunjung & Rating Breakdown -->
<section class="flex flex-col gap-6 scroll-mt-32" id="section-ulasan">
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
<div>
<span class="text-primary font-label-caps text-label-caps uppercase tracking-wider font-bold">Suara Wisatawan</span>
<h2 class="font-headline-md text-headline-md text-on-surface">Ulasan &amp; Penilaian Pengunjung</h2>
</div>
<a href="{{ route('ulasan.create', ['tipe' => 'wisata', 'slug' => $destinasi->slug]) }}" class="px-4 py-2 rounded-lg bg-primary text-on-primary font-label-md text-label-md hover:bg-primary-container transition-colors shadow-sm flex items-center gap-1.5 self-start sm:self-auto">
    <span class="material-symbols-outlined text-[18px]">rate_review</span>
    Tulis Ulasan Destinasi
</a>
</div>
<!-- Score Summary Card with Progress Rings / Bars -->
<div class="p-6 rounded-2xl bg-surface-container-lowest shadow-sm grid grid-cols-1 md:grid-cols-12 gap-6 items-center">
<div class="md:col-span-4 flex flex-col items-center justify-center text-center border-b md:border-b-0 md:border-r border-surface-container pb-6 md:pb-0 md:pr-6">
<span class="text-5xl font-extrabold text-on-surface tracking-tight">4.8</span>
<div class="flex items-center gap-1 text-secondary mt-1">
<span class="material-symbols-outlined text-[20px]" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="material-symbols-outlined text-[20px]" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="material-symbols-outlined text-[20px]" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="material-symbols-outlined text-[20px]" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="material-symbols-outlined text-[20px]" style="font-variation-settings: 'FILL' 1;">star_half</span>
</div>
<span class="font-body-sm text-body-sm text-on-surface-variant mt-2">Berdasarkan 2,154 ulasan wisatawan terverifikasi</span>
</div>
<!-- Rating Sub-Categories Progress Bars -->
<div class="md:col-span-8 flex flex-col gap-3">
<div>
<div class="flex justify-between font-label-md text-label-md mb-1">
<span class="text-on-surface">Keindahan Panorama Alam</span>
<span class="font-bold text-primary">4.9 / 5.0</span>
</div>
<div class="w-full h-2.5 rounded-full bg-surface-container overflow-hidden">
<div class="h-full rounded-full bg-primary" style="width: 98%"></div>
</div>
</div>
<div>
<div class="flex justify-between font-label-md text-label-md mb-1">
<span class="text-on-surface">Aksesibilitas &amp; Jalan</span>
<span class="font-bold text-primary">4.8 / 5.0</span>
</div>
<div class="w-full h-2.5 rounded-full bg-surface-container overflow-hidden">
<div class="h-full rounded-full bg-primary" style="width: 96%"></div>
</div>
</div>
<div>
<div class="flex justify-between font-label-md text-label-md mb-1">
<span class="text-on-surface">Kebersihan Area Pantai</span>
<span class="font-bold text-primary">4.7 / 5.0</span>
</div>
<div class="w-full h-2.5 rounded-full bg-surface-container overflow-hidden">
<div class="h-full rounded-full bg-primary" style="width: 94%"></div>
</div>
</div>
<div>
<div class="flex justify-between font-label-md text-label-md mb-1">
<span class="text-on-surface">Kelengkapan Fasilitas &amp; Toilet</span>
<span class="font-bold text-primary">4.6 / 5.0</span>
</div>
<div class="w-full h-2.5 rounded-full bg-surface-container overflow-hidden">
<div class="h-full rounded-full bg-primary" style="width: 92%"></div>
</div>
</div>
</div>
</div>
<!-- Review Filter Pills -->
<div class="flex items-center gap-2 overflow-x-auto no-scrollbar pb-1">
<button class="px-3.5 py-1.5 rounded-full bg-primary text-on-primary font-label-md text-label-md whitespace-nowrap">Semua (2,154)</button>
<button class="px-3.5 py-1.5 rounded-full bg-surface-container hover:bg-surface-container-high text-on-surface-variant font-label-md text-label-md whitespace-nowrap">Dengan Foto (840)</button>
<button class="px-3.5 py-1.5 rounded-full bg-surface-container hover:bg-surface-container-high text-on-surface-variant font-label-md text-label-md whitespace-nowrap">Wisata Keluarga (920)</button>
<button class="px-3.5 py-1.5 rounded-full bg-surface-container hover:bg-surface-container-high text-on-surface-variant font-label-md text-label-md whitespace-nowrap">Solo Traveler (312)</button>
</div>
<!-- Reviews List -->
<div class="flex flex-col gap-4">
<!-- Review 1 -->
<div class="p-5 rounded-xl bg-surface-container-lowest shadow-sm flex flex-col gap-3">
<div class="flex items-start justify-between">
<div class="flex items-center gap-3">
<div class="w-10 h-10 rounded-full bg-primary text-on-primary font-bold flex items-center justify-center font-label-lg text-label-lg">
                      FR
                    </div>
<div>
<h4 class="font-title-md text-title-md text-on-surface font-bold">Fahri Ramadhan</h4>
<div class="flex items-center gap-2 font-body-sm text-body-sm text-on-surface-variant">
<span>Jakarta Selatan</span>
<span>•</span>
<span>Kunjungan Oktober 2024</span>
</div>
</div>
</div>
<div class="flex items-center text-secondary">
<span class="material-symbols-outlined text-[18px]" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="material-symbols-outlined text-[18px]" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="material-symbols-outlined text-[18px]" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="material-symbols-outlined text-[18px]" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="material-symbols-outlined text-[18px]" style="font-variation-settings: 'FILL' 1;">star</span>
</div>
</div>
<p class="font-body-md text-body-md text-on-surface-variant leading-relaxed">
                  "Sangat terkesan dengan revitalisasi kawasan Pantai Air Manis sekarang! Jalur pedestriannya bersih, pedagang tertib dan ramah. Pengalaman menyeberang ke Pulau Pisang Ketek saat surut sore hari itu luar biasa magis. Anak-anak juga sangat antusias melihat langsung situs batu Malin Kundang yang selama ini cuma dibaca di buku pelajaran."
                </p>
<div class="flex items-center gap-2 text-on-surface-variant font-label-caps text-label-caps">
<span class="inline-flex items-center gap-1 text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded">
<span class="material-symbols-outlined text-[12px]">verified</span> Tiket Terverifikasi
                  </span>
<span>Membantu (42 orang)</span>
</div>
</div>
<!-- Review 2 -->
<div class="p-5 rounded-xl bg-surface-container-lowest shadow-sm flex flex-col gap-3">
<div class="flex items-start justify-between">
<div class="flex items-center gap-3">
<div class="w-10 h-10 rounded-full bg-secondary-container text-on-secondary-container font-bold flex items-center justify-center font-label-lg text-label-lg">
                      AW
                    </div>
<div>
<h4 class="font-title-md text-title-md text-on-surface font-bold">Aisyah Wulandari</h4>
<div class="flex items-center gap-2 font-body-sm text-body-sm text-on-surface-variant">
<span>Pekanbaru, Riau</span>
<span>•</span>
<span>Kunjungan November 2024</span>
</div>
</div>
</div>
<div class="flex items-center text-secondary">
<span class="material-symbols-outlined text-[18px]" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="material-symbols-outlined text-[18px]" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="material-symbols-outlined text-[18px]" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="material-symbols-outlined text-[18px]" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="material-symbols-outlined text-[18px]" style="font-variation-settings: 'FILL' 1;">star</span>
</div>
</div>
<p class="font-body-md text-body-md text-on-surface-variant leading-relaxed">
                  "Jelajah ATV di bibir pantai seru banget! Tarifnya transparan dan ada pemandu lokal yang siap bantu fotoin momen keren. Pas sore matahari terbenam tepat di garis cakrawala. Rekomendasi wajib beli kelapa muda dan sala lauak di kedai dekat loket."
                </p>
<div class="flex items-center gap-2 text-on-surface-variant font-label-caps text-label-caps">
<span class="inline-flex items-center gap-1 text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded">
<span class="material-symbols-outlined text-[12px]">verified</span> Tiket Terverifikasi
                  </span>
<span>Membantu (19 orang)</span>
</div>
</div>
<!-- Review 3 -->
<div class="p-5 rounded-xl bg-surface-container-lowest shadow-sm flex flex-col gap-3">
<div class="flex items-start justify-between">
<div class="flex items-center gap-3">
<div class="w-10 h-10 rounded-full bg-primary-fixed text-primary font-bold flex items-center justify-center font-label-lg text-label-lg">
                      DM
                    </div>
<div>
<h4 class="font-title-md text-title-md text-on-surface font-bold">David Miller</h4>
<div class="flex items-center gap-2 font-body-sm text-body-sm text-on-surface-variant">
<span>Melbourne, Australia</span>
<span>•</span>
<span>Kunjungan Desember 2024</span>
</div>
</div>
</div>
<div class="flex items-center text-secondary">
<span class="material-symbols-outlined text-[18px]" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="material-symbols-outlined text-[18px]" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="material-symbols-outlined text-[18px]" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="material-symbols-outlined text-[18px]" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="material-symbols-outlined text-[18px]">star</span>
</div>
</div>
<p class="font-body-md text-body-md text-on-surface-variant leading-relaxed">
                  "Fascinating local folklore! The stone monument in the sand is truly unique with the ocean waves splashing around it. Very easy drive from Padang downtown over the bridge. Friendly locals and great fresh coconuts."
                </p>
<div class="flex items-center gap-2 text-on-surface-variant font-label-caps text-label-caps">
<span class="inline-flex items-center gap-1 text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded">
<span class="material-symbols-outlined text-[12px]">verified</span> Tiket Terverifikasi
                  </span>
<span>Membantu (8 orang)</span>
</div>
</div>
</div>
</section>
</div>
<!-- RIGHT COLUMN: Sticky Booking & Operational Status Widget (4 Columns) -->
<aside class="lg:col-span-4 flex flex-col gap-6 sticky top-24">
<!-- E-Retribusi & Booking Estimator Box -->
<div class="bg-surface-container-lowest rounded-2xl p-6 shadow-md border-t-4 border-primary flex flex-col gap-5">
<div class="flex items-start justify-between">
<div>
<span class="font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider">Tiket Retribusi Resmi</span>
<div class="flex items-baseline gap-1 mt-0.5">
<span class="text-3xl font-extrabold text-primary font-headline-md">Rp 10.000</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">/ orang</span>
</div>
</div>
<span class="px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-800 font-label-caps text-label-caps flex items-center gap-1 font-bold">
<span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span> Buka Sekarang
              </span>
</div>
<div class="h-[1px] bg-surface-container w-full"></div>
<!-- Booking Interactive Form -->
<form class="flex flex-col gap-4" id="ticketBookingForm" onsubmit="event.preventDefault(); proceedBooking();">
<!-- Date Picker -->
<div class="flex flex-col gap-1.5">
<label class="font-label-md text-label-md text-on-surface font-semibold flex items-center gap-1" for="visitDate">
<span class="material-symbols-outlined text-[16px] text-primary">calendar_today</span>
                  Tanggal Rencana Kunjungan
                </label>
<input class="w-full h-11 px-3 bg-surface-container-low rounded-lg font-body-sm text-body-sm text-on-surface focus:outline-none focus:ring-2 focus:ring-primary/20" id="visitDate" name="visitDate" type="date" value="2025-05-18"/>
</div>
<!-- Visitor Counter -->
<div class="flex flex-col gap-1.5">
<label class="font-label-md text-label-md text-on-surface font-semibold flex items-center gap-1">
<span class="material-symbols-outlined text-[16px] text-primary">group</span>
                  Jumlah Wisatawan Dewasa
                </label>
<div class="flex items-center justify-between p-1.5 bg-surface-container-low rounded-lg">
<button class="w-9 h-9 rounded-md bg-surface-container-lowest hover:bg-surface text-on-surface font-bold flex items-center justify-center transition-colors shadow-sm" onclick="adjustCount(-1)" type="button">
<span class="material-symbols-outlined text-[18px]">remove</span>
</button>
<span class="font-title-md text-title-md font-bold text-on-surface" id="visitorCount">2</span>
<button class="w-9 h-9 rounded-md bg-surface-container-lowest hover:bg-surface text-on-surface font-bold flex items-center justify-center transition-colors shadow-sm" onclick="adjustCount(1)" type="button">
<span class="material-symbols-outlined text-[18px]">add</span>
</button>
</div>
</div>
<!-- Vehicle Option -->
<div class="flex flex-col gap-1.5">
<label class="font-label-md text-label-md text-on-surface font-semibold flex items-center gap-1" for="vehicleType">
<span class="material-symbols-outlined text-[16px] text-primary">directions_car</span>
                  Retribusi Parkir Kendaraan
                </label>
<select class="w-full h-11 px-3 bg-surface-container-low rounded-lg font-body-sm text-body-sm text-on-surface focus:outline-none focus:ring-2 focus:ring-primary/20" id="vehicleType" onchange="calculateTotal()">
<option value="5000">Mobil Pribadi (+ Rp 5.000)</option>
<option value="3000">Sepeda Motor (+ Rp 3.000)</option>
<option value="15000">Bus Pariwisata (+ Rp 15.000)</option>
<option value="0">Tanpa Kendaraan (Jalan / Drop-off)</option>
</select>
</div>
<!-- Total Breakdown -->
<div class="p-3.5 rounded-lg bg-surface-container-low flex flex-col gap-1.5">
<div class="flex justify-between font-body-sm text-body-sm text-on-surface-variant">
<span>Subtotal Tiket Masuk</span>
<span id="subtotalTicket">Rp 20.000</span>
</div>
<div class="flex justify-between font-body-sm text-body-sm text-on-surface-variant">
<span>Biaya Parkir</span>
<span id="subtotalParking">Rp 5.000</span>
</div>
<div class="h-[1px] bg-surface-container-highest my-1"></div>
<div class="flex justify-between font-title-md text-title-md font-bold text-on-surface">
<span>Total Estimasi</span>
<span class="text-primary" id="grandTotal">Rp 25.000</span>
</div>
</div>
<!-- CTA Buttons -->
<div class="flex flex-col gap-2 pt-1">
{{-- Ganti seluruh form action / tombol submit menjadi --}}
<a href="{{ route('retribusi.step1', ['destinasi' => $destinasi->slug]) }}"
   class="w-full py-3 px-4 rounded-lg bg-primary hover:bg-primary-container text-on-primary font-label-lg text-label-lg font-bold flex items-center justify-center gap-2 shadow-md transition-all active:scale-[0.98]">

    <span class="material-symbols-outlined text-[20px]">
        qr_code_2
    </span>

    <span>
        Beli Tiket E-Retribusi (QRIS)
    </span>

</a>

<a class="w-full py-2.5 px-4 rounded-lg bg-surface-container hover:bg-surface-container-high text-on-surface font-label-md text-label-md font-semibold flex items-center justify-center gap-1.5 transition-colors" href="#section-rute">
<span class="material-symbols-outlined text-[18px]">navigation</span>
<span>Rencanakan Petunjuk Rute</span>
</a>
</div>
<div class="flex items-center justify-center gap-1 text-center font-label-caps text-label-caps text-on-surface-variant mt-1">
<span class="material-symbols-outlined text-[14px] text-emerald-700">lock</span>
                Portal E-Retribusi Resmi Pemkot Padang &amp; Bank Nagari
              </div>
</form>
</div>
<!-- Live Weather & Ocean Forecast Widget -->
<div class="bg-surface-container-lowest rounded-2xl p-5 shadow-sm flex flex-col gap-4">
<div class="flex items-center justify-between">
<span class="font-title-md text-title-md font-bold text-on-surface flex items-center gap-1.5">
<span class="material-symbols-outlined text-secondary text-[20px]">wb_sunny</span>
                Kondisi Cuaca &amp; Pasang
              </span>
<span class="text-primary font-label-caps text-label-caps font-bold">Stasiun Maritim Teluk Bayur</span>
</div>
<div class="flex items-center justify-between p-3 rounded-xl bg-gradient-to-r from-surface-container-low to-secondary/10">
<div class="flex items-center gap-3">
<span class="material-symbols-outlined text-secondary text-[36px]">partly_cloudy_day</span>
<div>
<div class="text-2xl font-extrabold text-on-surface">29°C</div>
<span class="font-body-sm text-body-sm text-on-surface-variant">Cerah Berawan</span>
</div>
</div>
<div class="text-right">
<div class="font-label-caps text-label-caps text-primary font-bold">Waktu Terbenam</div>
<div class="font-title-md text-title-md font-extrabold text-on-surface">18:24 WIB</div>
</div>
</div>
<div class="grid grid-cols-2 gap-2 text-on-surface-variant font-body-sm text-body-sm">
<div class="p-2.5 rounded-lg bg-surface-container-low flex flex-col">
<span class="text-[11px] font-label-caps uppercase">Tinggi Gelombang</span>
<span class="font-semibold text-on-surface mt-0.5">0.5 – 1.0 m (Tenang)</span>
</div>
<div class="p-2.5 rounded-lg bg-surface-container-low flex flex-col">
<span class="text-[11px] font-label-caps uppercase">Kecepatan Angin</span>
<span class="font-semibold text-on-surface mt-0.5">12 knot Barat Daya</span>
</div>
</div>
</div>
<!-- Emergency & Tourist Care Center Box -->
<div class="bg-surface-container-lowest rounded-2xl p-5 shadow-sm flex flex-col gap-3">
<h3 class="font-title-md text-title-md font-bold text-on-surface flex items-center gap-2">
<span class="material-symbols-outlined text-error text-[20px]">support_agent</span>
              Layanan Bantuan Wisatawan
            </h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">
              Butuh pertolongan darurat atau pengaduan retribusi pungli selama kunjungan? Hubungi petugas siaga kami:
            </p>
<div class="flex flex-col gap-2 pt-1 font-label-md text-label-md">
<a class="flex items-center justify-between p-2.5 rounded-lg bg-error-container/30 hover:bg-error-container/60 text-on-error-container font-semibold transition-colors" href="tel:112">
<span class="flex items-center gap-2">
<span class="material-symbols-outlined text-[18px] text-error">call</span>
                  Panggilan Darurat Padang Siaga
                </span>
<strong class="font-bold text-error">112 (Bebas Pulsa)</strong>
</a>
<a class="flex items-center justify-between p-2.5 rounded-lg bg-emerald-50 hover:bg-emerald-100 text-emerald-900 font-semibold transition-colors" href="https://wa.me/62811666112" rel="noopener noreferrer" target="_blank">
<span class="flex items-center gap-2">
<span class="material-symbols-outlined text-[18px] text-emerald-700">chat</span>
                  WhatsApp Halo Dispar Padang
                </span>
<strong class="text-emerald-800">0811-666-112</strong>
</a>
</div>
</div>
</aside>
</div>
<!-- BOTTOM SECTION: Destinasi Terkait & Budaya Sekitar -->
<section class="mt-12 pt-10 border-t border-surface-container-high flex flex-col gap-6">
<div class="flex flex-col sm:flex-row sm:items-end justify-between gap-2">
<div>
<span class="text-primary font-label-caps text-label-caps uppercase tracking-wider font-bold">Jelajah Lebih Lanjut</span>
<h2 class="font-headline-lg text-headline-lg text-on-surface mt-1">Destinasi Pesisir &amp; Budaya Lainnya di Dekat Sini</h2>
</div>
<a class="text-primary font-label-lg text-label-lg font-bold hover:underline flex items-center gap-1" data-path="destinasi-wisata" href="#">
<span>Lihat Semua Destinasi</span>
<span class="material-symbols-outlined text-[18px]">arrow_forward</span>
</a>
</div>
<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
<!-- Nearby Card 1 -->
<article class="bg-surface-container-lowest rounded-2xl overflow-hidden shadow-sm hover:shadow-md transition-all group flex flex-col">
<div class="relative h-48 w-full overflow-hidden">
<img alt="Jembatan Siti Nurbaya &amp; Kota Tua Padang" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" data-alt="Jembatan Siti Nurbaya in Padang illuminated by sunset lights overlooking historic Batang Arau river with colorful wooden boats and heritage Dutch colonial buildings in Old Town Padang" src="https://lh3.googleusercontent.com/aida-public/AB6AXuCTtG7CKklIl_h38eqhYCyS1nxF8ZkXVPQa-Le8nOjtgZe8YuX9b1b3piWw5Tnlee9_NAfC8kQvnjIfk_paOIL-yae0HA4psdEBek_OyCwOKkkoHNd4daUX8wUfSgucY7JmRRT0TLqnclDcbYTxdDpYrZEnXdQfbDlmKjKLsCiMsug-rpMdbUGSenbSortK3x85_fv2GElSxJDNMX1_iXTaICpoewlYtxBj32c8DCs4Z8G3mX1csj1Gtg"/>
<span class="absolute top-3 right-3 px-2.5 py-1 rounded-full bg-black/60 backdrop-blur-md text-white font-label-caps text-label-caps flex items-center gap-1">
<span class="material-symbols-outlined text-[12px] text-secondary">pin_drop</span> 5.2 km
              </span>
</div>
<div class="p-5 flex flex-col flex-1 justify-between gap-4">
<div>
<div class="flex items-center gap-1 text-secondary font-label-caps text-label-caps mb-1">
<span class="material-symbols-outlined text-[14px]" style="font-variation-settings: 'FILL' 1;">star</span>
<strong>4.9</strong> • Warisan Sejarah &amp; Kuliner
                </div>
<h3 class="font-title-md text-title-md font-bold text-on-surface group-hover:text-primary transition-colors">
                  Jembatan Siti Nurbaya &amp; Kota Tua Padang
                </h3>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-1.5 line-clamp-2">
                  Pusat lanskap bersejarah Batang Arau dengan deretan gedung kolonial megah dan sentra jagung bakar malam hari.
                </p>
</div>
<a class="inline-flex items-center gap-1 text-primary font-label-md text-label-md font-bold hover:underline self-start" href="#">
<span>Eksplorasi Destinasi</span>
<span class="material-symbols-outlined text-[16px]">chevron_right</span>
</a>
</div>
</article>
<!-- Nearby Card 2 -->
<article class="bg-surface-container-lowest rounded-2xl overflow-hidden shadow-sm hover:shadow-md transition-all group flex flex-col">
<div class="relative h-48 w-full overflow-hidden">
<img alt="Pantai Padang Taplau &amp; Monumen Muaro Lasak" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" data-alt="Pantai Padang Taplau vibrant promenade boulevard with Monument Merpati Perdamaian in Muaro Lasak park under colorful coastal sky" src="https://lh3.googleusercontent.com/aida-public/AB6AXuD-SOgTuEziwOLsqkMOaT1ZuwPa8ijXxdigTOlQTHwacfkyXLal6bpYqkLjmmJxkZlfxPHmUBFoa3AooYNEnv_z9yrOz3o8HBMLFGroEc4-do8t0EFVNLgxrwkpQCWXqqDmnxFmctHGbAlafeOvpVrA6nfkYK1t6AOpxP9ADcnPsCtWj42YrpvdhapcZ7Q2jF-d6c8e7ebKlYYBRQsDWXv2LLkcCwHDVPqI-vhg3rjlZH658OWp-tdEKg"/>
<span class="absolute top-3 right-3 px-2.5 py-1 rounded-full bg-black/60 backdrop-blur-md text-white font-label-caps text-label-caps flex items-center gap-1">
<span class="material-symbols-outlined text-[12px] text-secondary">pin_drop</span> 7.8 km
              </span>
</div>
<div class="p-5 flex flex-col flex-1 justify-between gap-4">
<div>
<div class="flex items-center gap-1 text-secondary font-label-caps text-label-caps mb-1">
<span class="material-symbols-outlined text-[14px]" style="font-variation-settings: 'FILL' 1;">star</span>
<strong>4.7</strong> • Pantai Rekreasi Kota
                </div>
<h3 class="font-title-md text-title-md font-bold text-on-surface group-hover:text-primary transition-colors">
                  Pantai Padang (Taplau) &amp; Muaro Lasak
                </h3>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-1.5 line-clamp-2">
                  Pusat rekreasi tepi laut metropolitan dengan Monumen Merpati Perdamaian dan aneka kuliner khas pantai Padang.
                </p>
</div>
<a class="inline-flex items-center gap-1 text-primary font-label-md text-label-md font-bold hover:underline self-start" href="#">
<span>Eksplorasi Destinasi</span>
<span class="material-symbols-outlined text-[16px]">chevron_right</span>
</a>
</div>
</article>
<!-- Nearby Card 3 -->
<article class="bg-surface-container-lowest rounded-2xl overflow-hidden shadow-sm hover:shadow-md transition-all group flex flex-col">
<div class="relative h-48 w-full overflow-hidden">
<img alt="Pantai Nirwana Teluk Bayur" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" data-alt="Pantai Nirwana Padang near Teluk Bayur harbor with white sand, towering palm trees reflecting in clear calm turquoise bay waters" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDc_Gb_QBMEW-8lmAp6qoX8jkrzhkeFEKRxbKR8mxOdP6ceYIgfKGo3EhebvwSCQOtAGhha8hFuCZoTX6wPXigLdTooCrA1VWeZ0NQRIWIMeVZY9Uuls5ukjhk8rKBHFcDJl13BrkWnotU5EQjrsTUqB0LDOZHrO7bcuj-EWESAT52GrZYmBnN48qKZVSAF-4W_DGu7GxVWP4amEX6k9GIJMNe3WX7GSqkjjwnWHkJ0M59hHSvQD6mk8A"/>
<span class="absolute top-3 right-3 px-2.5 py-1 rounded-full bg-black/60 backdrop-blur-md text-white font-label-caps text-label-caps flex items-center gap-1">
<span class="material-symbols-outlined text-[12px] text-secondary">pin_drop</span> 9.1 km
              </span>
</div>
<div class="p-5 flex flex-col flex-1 justify-between gap-4">
<div>
<div class="flex items-center gap-1 text-secondary font-label-caps text-label-caps mb-1">
<span class="material-symbols-outlined text-[14px]" style="font-variation-settings: 'FILL' 1;">star</span>
<strong>4.8</strong> • Teluk Tropis Teduh
                </div>
<h3 class="font-title-md text-title-md font-bold text-on-surface group-hover:text-primary transition-colors">
                  Pantai Nirwana &amp; Teluk Bayur
                </h3>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-1.5 line-clamp-2">
                  Teluk teduh berpasir putih dikelilingi rimbun kelapa dengan pemandangan kapal-kapal bersandar di pelabuhan bersejarah.
                </p>
</div>
<a class="inline-flex items-center gap-1 text-primary font-label-md text-label-md font-bold hover:underline self-start" href="#">
<span>Eksplorasi Destinasi</span>
<span class="material-symbols-outlined text-[16px]">chevron_right</span>
</a>
</div>
</article>
</div>
</section>
</div>
</div>
<!-- Interactive JavaScript logic for dynamic cost calculation, tab toggle, and favorite action -->
<script>
    let visitorCount = 2;
    const ticketRate = 10000;
    let isFavorited = false;
    let favTotal = 1842;

    function adjustCount(amount) {
      if (visitorCount + amount >= 1 && visitorCount + amount <= 50) {
        visitorCount += amount;
        document.getElementById('visitorCount').innerText = visitorCount;
        calculateTotal();
      }
    }

    function calculateTotal() {
      const parkingFee = parseInt(document.getElementById('vehicleType').value) || 0;
      const ticketSubtotal = visitorCount * ticketRate;
      const total = ticketSubtotal + parkingFee;

      document.getElementById('subtotalTicket').innerText = 'Rp ' + ticketSubtotal.toLocaleString('id-ID');
      document.getElementById('subtotalParking').innerText = 'Rp ' + parkingFee.toLocaleString('id-ID');
      document.getElementById('grandTotal').innerText = 'Rp ' + total.toLocaleString('id-ID');
    }

    function switchTab(tabId) {
      const buttons = document.querySelectorAll('#contentTabGroup .tab-trigger');
      buttons.forEach(btn => {
        btn.classList.remove('bg-primary', 'text-on-primary');
        btn.classList.add('bg-surface-container', 'text-on-surface-variant');
      });

      const activeBtn = document.getElementById('tab-btn-' + tabId);
      if (activeBtn) {
        activeBtn.classList.remove('bg-surface-container', 'text-on-surface-variant');
        activeBtn.classList.add('bg-primary', 'text-on-primary');
      }

      const targetSection = document.getElementById('section-' + tabId);
      if (targetSection) {
        targetSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
      }
    }

    function proceedBooking() {
      const date = document.getElementById('visitDate').value;
      const parkingFee = parseInt(document.getElementById('vehicleType').value) || 0;
      const total = (visitorCount * ticketRate) + parkingFee;
      alert(`Konfirmasi Pemesanan Tiket E-Retribusi Pantai Air Manis:\n\n• Tanggal Kunjungan: ${date}\n• Jumlah Wisatawan: ${visitorCount} Orang\n• Total Pembayaran: Rp ${total.toLocaleString('id-ID')}\n\nAnda akan diarahkan ke saluran pembayaran QRIS resmi Pemko Padang.`);
    }

    document.getElementById('favoriteBtn').addEventListener('click', function() {
      isFavorited = !isFavorited;
      if (isFavorited) {
        favTotal++;
        this.classList.add('bg-primary', 'text-on-primary');
        this.classList.remove('bg-surface-container', 'text-primary');
        document.getElementById('favCount').classList.remove('text-on-surface');
        document.getElementById('favCount').classList.add('text-on-primary');
      } else {
        favTotal--;
        this.classList.remove('bg-primary', 'text-on-primary');
        this.classList.add('bg-surface-container', 'text-primary');
        document.getElementById('favCount').classList.add('text-on-surface');
        document.getElementById('favCount').classList.remove('text-on-primary');
      }
      document.getElementById('favCount').innerText = favTotal.toLocaleString('id-ID') + ' tersimpan';
    });
  </script>
</div></main>
@endsection
