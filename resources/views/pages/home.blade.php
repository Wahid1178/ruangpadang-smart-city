@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
@php
    // Data disiapkan HomeController dari tabel modul yang benar: destinasi, usahas, events (App\Support\Kartu).
    $wisataList  = collect($wisataList ?? []);
    $kulinerList = collect($kulinerList ?? []);
    $eventList   = collect($eventList ?? []);
    $totalWisata  = $stats['destinasi'] ?? $wisataList->count();
    $totalKuliner = $stats['kuliner'] ?? $kulinerList->count();
    $totalEvent   = $stats['event'] ?? $eventList->count();
    $totalLaporan = $stats['laporan'] ?? 0;

    // Slide rekomendasi terpadu: tiap slide berisi 1 Wisata, 1 Kuliner, 1 Event
    $maxSlides = min(6, max($wisataList->count(), $kulinerList->count(), $eventList->count()));
    $comboSlides = collect(range(0, max(0, $maxSlides - 1)))->take($maxSlides)->map(fn ($i) => [
        'wisata'  => $wisataList->isNotEmpty()  ? $wisataList[$i % $wisataList->count()]   : null,
        'kuliner' => $kulinerList->isNotEmpty() ? $kulinerList[$i % $kulinerList->count()] : null,
        'event'   => $eventList->isNotEmpty()   ? $eventList[$i % $eventList->count()]     : null,
    ]);

    $wisataChunks  = $wisataList->chunk(3)->values();
    $eventChunks   = $eventList->chunk(3)->values();
    $kulinerChunks = $kulinerList->chunk(3)->values();
@endphp

<!-- HERO SECTION -->
<section class="relative w-full -mt-20 overflow-hidden bg-primary text-on-primary">
    <div class="absolute inset-0 w-full h-full bg-cover bg-center mix-blend-overlay opacity-30"
         style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuD_DmOrMdPF3GqvBF2SHzKGApfaoMCpH53Ekieih4VDLkFMMEqOrY4EJVRburOSAyVIfpxCKzIfXeGhyokS0StnvUPlXJzURjasP1Xq7RxxiI2vN7gV-nspMprI5WBka1Gt_eN5sMGmiLQJYiP4Uqo_Rfb7HlHZhG5aITRzs_LPaPlJYjLGwjXrffw9gxjaahF00Ve0gnZj0Ho3JOzkMZy-k00IUSVph8nYOY21NdFc_iuczPdX3fsmWg')">
    </div>
    <div class="absolute inset-0 bg-gradient-to-t from-surface via-primary/80 to-primary/95"></div>

    <div class="absolute -right-16 -top-16 w-96 h-96 opacity-10 pointer-events-none">
        <svg class="w-full h-full text-secondary fill-current" viewBox="0 0 200 200">
            <path d="M10,190 L100,10 L190,190 L130,170 L100,140 L70,170 Z"></path>
        </svg>
    </div>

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

            <div class="flex flex-wrap items-center gap-space-sm">
                <a class="inline-flex items-center gap-space-xs bg-secondary hover:bg-secondary-fixed text-on-secondary-fixed font-label-lg text-label-lg px-6 py-3.5 rounded-lg shadow-md transition-all transform hover:-translate-y-0.5" href="#highlight-wisata">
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

        <!-- Search Bar -->
        <div class="w-full bg-surface-container-lowest rounded-xl p-6 lg:p-8 shadow-xl text-on-surface relative z-10">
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

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-space-md items-center">
                <div class="lg:col-span-6 relative flex items-center bg-surface-container-low rounded-lg px-4 py-2.5">
                    <span class="material-symbols-outlined text-primary mr-3 text-[22px]">search</span>
                    <input id="hero-search-q"
                           class="w-full bg-transparent text-on-surface placeholder:text-on-surface-variant font-body-md text-body-md focus:outline-none"
                           placeholder="Cari pantai, rendang legendaris, festival randai, atau museum..." type="text"/>
                </div>
                <div class="lg:col-span-3 relative flex items-center bg-surface-container-low rounded-lg px-4 py-2.5">
                    <span class="material-symbols-outlined text-secondary mr-2 text-[20px]">location_on</span>
                    <select id="hero-search-kec" class="w-full bg-transparent text-on-surface font-body-md text-body-md focus:outline-none cursor-pointer">
                        <option value="">Seluruh Wilayah Padang</option>
                        <option value="Padang Barat">Padang Barat (Pantai &amp; Kota Lama)</option>
                        <option value="Padang Selatan">Padang Selatan (Muaro &amp; Siti Nurbaya)</option>
                        <option value="Kuranji">Kuranji &amp; Belimbing</option>
                        <option value="Bungus Teluk Kabung">Bungus Teluk Kabung (Wisata Pulau)</option>
                        <option value="Koto Tangah">Koto Tangah &amp; Pasir Jambak</option>
                    </select>
                </div>
                <div class="lg:col-span-3">
                    <button id="hero-search-btn"
                            class="w-full h-full min-h-[48px] bg-primary hover:bg-primary-container text-on-primary font-label-lg text-label-lg rounded-lg shadow-sm flex items-center justify-center gap-2 transition-all cursor-pointer"
                            type="button">
                        <span class="material-symbols-outlined text-[20px]">search_check</span>
                        <span>Cari Informasi</span>
                    </button>
                </div>
            </div>

            <div class="mt-4 pt-3 flex flex-wrap items-center gap-2 text-on-surface-variant font-body-sm text-body-sm">
                <span class="font-label-md text-label-md text-on-surface font-semibold flex items-center gap-1">
                    <span class="material-symbols-outlined text-[16px] text-secondary">trending_up</span> Tren Pencarian:
                </span>
                <a class="px-2.5 py-1 rounded bg-surface hover:bg-surface-container text-primary font-label-caps text-label-caps transition-colors" href="{{ route('wisata.index', ['kategori' => 'pantai-pulau']) }}">#PantaiPadang</a>
                <a class="px-2.5 py-1 rounded bg-surface hover:bg-surface-container text-primary font-label-caps text-label-caps transition-colors" href="{{ route('kuliner.index', ['makanan' => 'rendang']) }}">#RendangOtentik</a>
                <a class="px-2.5 py-1 rounded bg-surface hover:bg-surface-container text-primary font-label-caps text-label-caps transition-colors" href="{{ route('event.index', ['q' => 'Siti Nurbaya']) }}">#FestivalSitiNurbaya</a>
                <a class="px-2.5 py-1 rounded bg-surface hover:bg-surface-container text-primary font-label-caps text-label-caps transition-colors" href="{{ route('wisata.index', ['q' => 'Masjid Raya']) }}">#MasjidRayaSumbar</a>
                <a class="px-2.5 py-1 rounded bg-surface hover:bg-surface-container text-primary font-label-caps text-label-caps transition-colors" href="{{ route('wisata.index', ['q' => 'Pulau']) }}">#PulauPadang</a>
            </div>
        </div>
    </div>
</section>

<!-- STATS -->
<section class="w-full bg-surface-container-lowest shadow-sm relative z-20">
    <div class="max-w-[1280px] mx-auto px-6 lg:px-margin py-8">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6 lg:gap-8">
            <div class="flex items-center gap-4 p-3 rounded-xl hover:bg-surface-container-low transition-colors">
                <div class="w-12 h-12 rounded-lg bg-surface-container-high flex items-center justify-center text-primary flex-shrink-0">
                    <span class="material-symbols-outlined text-[26px]">map</span>
                </div>
                <div class="flex flex-col">
                    <span class="font-headline-lg text-headline-lg text-primary font-extrabold leading-none">{{ number_format($totalWisata, 0, ',', '.') }}+</span>
                    <span class="font-label-lg text-label-lg text-on-surface font-bold mt-1">Destinasi Terkurasi</span>
                    <span class="font-body-sm text-body-sm text-on-surface-variant">Bahari, sejarah, &amp; perbukitan</span>
                </div>
            </div>
            <div class="flex items-center gap-4 p-3 rounded-xl hover:bg-surface-container-low transition-colors">
                <div class="w-12 h-12 rounded-lg bg-surface-container-high flex items-center justify-center text-secondary flex-shrink-0">
                    <span class="material-symbols-outlined text-[26px]">dinner_dining</span>
                </div>
                <div class="flex flex-col">
                    <span class="font-headline-lg text-headline-lg text-secondary font-extrabold leading-none">{{ number_format($totalKuliner, 0, ',', '.') }}+</span>
                    <span class="font-label-lg text-label-lg text-on-surface font-bold mt-1">Kuliner Legendaris</span>
                    <span class="font-body-sm text-body-sm text-on-surface-variant">Lauk otentik &amp; jajanan khas</span>
                </div>
            </div>
            <div class="flex items-center gap-4 p-3 rounded-xl hover:bg-surface-container-low transition-colors">
                <div class="w-12 h-12 rounded-lg bg-surface-container-high flex items-center justify-center text-tertiary flex-shrink-0">
                    <span class="material-symbols-outlined text-[26px]">celebration</span>
                </div>
                <div class="flex flex-col">
                    <span class="font-headline-lg text-headline-lg text-tertiary font-extrabold leading-none">{{ number_format($totalEvent, 0, ',', '.') }}+</span>
                    <span class="font-label-lg text-label-lg text-on-surface font-bold mt-1">Festival &amp; Agenda</span>
                    <span class="font-body-sm text-body-sm text-on-surface-variant">Pentas seni Minangkabau</span>
                </div>
            </div>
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

<!-- 4 PILAR -->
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
                <a class="inline-flex items-center gap-1 font-label-md text-label-md text-primary font-bold group-hover:text-primary-container" href="{{ route('wisata.index', ['kategori' => 'alam']) }}">
                    <span>Eksplor Destinasi</span>
                    <span class="material-symbols-outlined text-[16px] transition-transform group-hover:translate-x-1">arrow_forward</span>
                </a>
            </div>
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
                <a class="inline-flex items-center gap-1 font-label-md text-label-md text-secondary font-bold" href="{{ route('kuliner.index') }}">
                    <span>Daftar Rumah Makan</span>
                    <span class="material-symbols-outlined text-[16px] transition-transform group-hover:translate-x-1">arrow_forward</span>
                </a>
            </div>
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
                <a class="inline-flex items-center gap-1 font-label-md text-label-md text-primary-container font-bold" href="{{ route('event.index') }}">
                    <span>Jadwal Agenda</span>
                    <span class="material-symbols-outlined text-[16px] transition-transform group-hover:translate-x-1">arrow_forward</span>
                </a>
            </div>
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
                <a class="inline-flex items-center gap-1 font-label-md text-label-md text-tertiary font-bold" href="{{ route('wisata.index', ['kategori' => 'budaya']) }}">
                    <span>Warisan Sejarah</span>
                    <span class="material-symbols-outlined text-[16px] transition-transform group-hover:translate-x-1">arrow_forward</span>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- REKOMENDASI TERPADU: WISATA, KULINER & EVENT (OTOMATIS BERGANTI TIAP 10 DETIK) -->
<section class="w-full py-12 lg:py-16 bg-surface-container-low" id="highlight-wisata">
    <div class="max-w-[1280px] mx-auto px-6 lg:px-margin">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-6">
            <div>
                <div class="flex items-center gap-2 text-primary mb-1">
                    <span class="material-symbols-outlined text-[20px]">auto_awesome</span>
                    <span class="font-label-caps text-label-caps tracking-widest uppercase font-bold">Rekomendasi Pilihan Hari Ini</span>
                </div>
                <h2 class="font-headline-lg text-headline-lg text-on-surface font-extrabold tracking-tight">
                    Sorotan Wisata, Kuliner &amp; Event
                </h2>
                <p class="font-body-sm text-body-sm text-on-surface-variant mt-0.5">
                    Rekomendasi berganti otomatis setiap 10 detik untuk membantu Anda menemukan inspirasi terbaik di Kota Padang.
                </p>
            </div>

            @if ($comboSlides->count() > 1)
                <div class="flex items-center gap-3">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-surface-container-lowest text-xs font-semibold text-on-surface-variant shadow-sm">
                        <span class="h-2 w-2 rounded-full bg-primary animate-pulse"></span>
                        <span>Berganti dalam <strong id="combo-countdown" class="text-primary">10</strong>d</span>
                    </span>
                    <div class="flex items-center gap-1.5">
                        <button type="button" data-carousel-prev="rekomendasi-carousel" aria-label="Rekomendasi sebelumnya"
                                class="w-9 h-9 rounded-full bg-surface-container-lowest hover:bg-primary hover:text-on-primary text-on-surface shadow-sm flex items-center justify-center transition-colors cursor-pointer">
                            <span class="material-symbols-outlined text-[18px]">chevron_left</span>
                        </button>
                        <button type="button" data-carousel-next="rekomendasi-carousel" aria-label="Rekomendasi berikutnya"
                                class="w-9 h-9 rounded-full bg-surface-container-lowest hover:bg-primary hover:text-on-primary text-on-surface shadow-sm flex items-center justify-center transition-colors cursor-pointer">
                            <span class="material-symbols-outlined text-[18px]">chevron_right</span>
                        </button>
                    </div>
                </div>
            @endif
        </div>

        @if ($comboSlides->isNotEmpty())
            <div id="rekomendasi-carousel" data-auto-carousel="10000" data-countdown-id="combo-countdown" data-progress-id="combo-progress" class="relative">
                {{-- Progress bar 10 detik --}}
                @if ($comboSlides->count() > 1)
                    <div class="w-full h-1 bg-surface-container rounded-full overflow-hidden mb-5">
                        <div id="combo-progress" class="h-full bg-primary transition-all duration-100" style="width: 0%"></div>
                    </div>
                @endif

                <div class="relative">
                    @foreach ($comboSlides as $idx => $slide)
                        <div data-carousel-slide
                             class="{{ $idx === 0 ? 'grid opacity-100' : 'hidden opacity-0' }} grid-cols-1 md:grid-cols-3 gap-6 transition-opacity duration-500">
                            @foreach (['wisata' => ['label' => 'Rekomendasi Wisata', 'accent' => 'bg-primary text-on-primary', 'linkColor' => 'text-primary'],
                                       'kuliner' => ['label' => 'Rekomendasi Kuliner', 'accent' => 'bg-secondary text-on-secondary', 'linkColor' => 'text-secondary'],
                                       'event' => ['label' => 'Rekomendasi Event', 'accent' => 'bg-primary-container text-on-primary', 'linkColor' => 'text-primary-container']] as $key => $cfg)
                                @php $item = $slide[$key] ?? null; @endphp
                                <div class="group bg-surface-container-lowest rounded-2xl overflow-hidden shadow-sm hover:shadow-lg transition-all duration-300 flex flex-col">
                                    <div class="relative h-48 bg-surface-container overflow-hidden">
                                        @if ($item && !empty($item['foto']))
                                            <img src="{{ $item['foto'] }}" alt="{{ $item['judul'] }}"
                                                 onerror="this.style.display='none'; this.nextElementSibling.classList.remove('hidden');"
                                                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                            <div class="hidden w-full h-full flex items-center justify-center bg-gradient-to-br from-primary/10 to-secondary/15 text-primary/40">
                                                <span class="material-symbols-outlined text-5xl">{{ $item['icon'] ?? 'explore' }}</span>
                                            </div>
                                        @else
                                            <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-primary/10 to-secondary/15 text-primary/40">
                                                <span class="material-symbols-outlined text-5xl">{{ $item['icon'] ?? ($key === 'kuliner' ? 'restaurant' : ($key === 'event' ? 'event' : 'landscape')) }}</span>
                                            </div>
                                        @endif

                                        <span class="absolute top-3 left-3 px-3 py-1 rounded-full {{ $cfg['accent'] }} font-label-caps text-[10px] uppercase tracking-wider shadow-sm">
                                            {{ $cfg['label'] }}
                                        </span>
                                        @if ($item && !empty($item['meta']))
                                            <span class="absolute bottom-3 right-3 px-2.5 py-1 rounded-lg bg-black/70 backdrop-blur text-white text-[11px] font-semibold">
                                                {{ $item['meta'] }}
                                            </span>
                                        @endif
                                    </div>

                                    <div class="p-5 flex-1 flex flex-col justify-between gap-3">
                                        @if ($item)
                                            <div>
                                                <div class="text-[11px] font-bold uppercase tracking-wide text-on-surface-variant mb-1">
                                                    {{ $item['badge'] }}
                                                </div>
                                                <h3 class="font-headline-sm text-headline-sm text-on-surface font-bold line-clamp-1">
                                                    {{ $item['judul'] }}
                                                </h3>
                                                <p class="font-body-sm text-body-sm text-on-surface-variant mt-1.5 line-clamp-2">
                                                    {{ $item['desc'] }}
                                                </p>
                                            </div>
                                            <div class="pt-3 border-t border-surface-container flex items-center justify-between gap-2">
                                                <span class="inline-flex items-center gap-1 text-xs text-on-surface-variant truncate">
                                                    <span class="material-symbols-outlined text-[15px] text-secondary">location_on</span>
                                                    <span class="truncate">{{ $item['lokasi'] }}</span>
                                                </span>
                                                <a href="{{ $item['url'] }}" class="shrink-0 inline-flex items-center gap-1 text-xs font-bold {{ $cfg['linkColor'] }} hover:underline">
                                                    <span>Lihat</span>
                                                    <span class="material-symbols-outlined text-[15px]">arrow_forward</span>
                                                </a>
                                            </div>
                                        @else
                                            <div class="py-6 text-center text-on-surface-variant text-sm">
                                                Belum ada data {{ strtolower($cfg['label']) }}.
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endforeach
                </div>

                @if ($comboSlides->count() > 1)
                    <div class="flex items-center justify-center gap-2 mt-6">
                        @foreach ($comboSlides as $idx => $slide)
                            <button type="button" data-carousel-dot="{{ $idx }}" aria-label="Slide {{ $idx + 1 }}"
                                    class="h-2.5 rounded-full transition-all cursor-pointer {{ $idx === 0 ? 'w-7 bg-primary' : 'w-2.5 bg-outline-variant hover:bg-primary/50' }}"></button>
                        @endforeach
                    </div>
                @endif
            </div>
        @else
            <div class="text-center py-16 text-on-surface-variant bg-surface-container-lowest rounded-2xl">
                <span class="material-symbols-outlined text-5xl mb-3 block">auto_awesome</span>
                <p class="font-body-md">Belum ada rekomendasi wisata, kuliner, maupun event.</p>
            </div>
        @endif
    </div>
</section>

<!-- DESTINASI -->
<section class="w-full py-16 lg:py-24 bg-surface" id="destinasi">
    <div class="max-w-[1280px] mx-auto px-6 lg:px-margin">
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
            @if ($wisataChunks->count() > 1)
                <div class="flex items-center gap-2">
                    <button type="button" data-carousel-prev="destinasi-carousel" class="w-9 h-9 rounded-full bg-surface-container-low hover:bg-primary hover:text-on-primary flex items-center justify-center transition-colors cursor-pointer">
                        <span class="material-symbols-outlined text-[18px]">chevron_left</span>
                    </button>
                    <button type="button" data-carousel-next="destinasi-carousel" class="w-9 h-9 rounded-full bg-surface-container-low hover:bg-primary hover:text-on-primary flex items-center justify-center transition-colors cursor-pointer">
                        <span class="material-symbols-outlined text-[18px]">chevron_right</span>
                    </button>
                </div>
            @endif
        </div>

        @if ($wisataChunks->isNotEmpty())
            <div id="destinasi-carousel" data-auto-carousel="10000">
                @foreach ($wisataChunks as $cIdx => $chunk)
                    <div data-carousel-slide class="{{ $cIdx === 0 ? 'grid opacity-100' : 'hidden opacity-0' }} grid-cols-1 md:grid-cols-3 gap-6 transition-opacity duration-500">
                        @foreach ($chunk as $item)
                            @include('partials.kartu', ['k' => $item])
                        @endforeach
                    </div>
                @endforeach

                @if ($wisataChunks->count() > 1)
                    <div class="flex items-center justify-center gap-2 mt-6">
                        @foreach ($wisataChunks as $cIdx => $chunk)
                            <button type="button" data-carousel-dot="{{ $cIdx }}" class="h-2 rounded-full transition-all cursor-pointer {{ $cIdx === 0 ? 'w-6 bg-primary' : 'w-2 bg-outline-variant' }}"></button>
                        @endforeach
                    </div>
                @endif
            </div>
        @else
            <div class="text-center py-16 text-on-surface-variant bg-surface-container-low rounded-2xl">
                <span class="material-symbols-outlined text-5xl mb-3 block">explore_off</span>
                <p class="font-body-md">Belum ada destinasi yang ditampilkan.</p>
            </div>
        @endif
    </div>
</section>

<!-- EVENT -->
<section class="w-full py-16 lg:py-24 bg-surface-container-low" id="event">
    <div class="max-w-[1280px] mx-auto px-6 lg:px-margin">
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
            @if ($eventChunks->count() > 1)
                <div class="flex items-center gap-2">
                    <button type="button" data-carousel-prev="event-carousel" class="w-9 h-9 rounded-full bg-surface-container-lowest hover:bg-primary hover:text-on-primary flex items-center justify-center shadow-sm transition-colors cursor-pointer">
                        <span class="material-symbols-outlined text-[18px]">chevron_left</span>
                    </button>
                    <button type="button" data-carousel-next="event-carousel" class="w-9 h-9 rounded-full bg-surface-container-lowest hover:bg-primary hover:text-on-primary flex items-center justify-center shadow-sm transition-colors cursor-pointer">
                        <span class="material-symbols-outlined text-[18px]">chevron_right</span>
                    </button>
                </div>
            @endif
        </div>

        @if ($eventChunks->isNotEmpty())
            <div id="event-carousel" data-auto-carousel="10000">
                @foreach ($eventChunks as $cIdx => $chunk)
                    <div data-carousel-slide class="{{ $cIdx === 0 ? 'grid opacity-100' : 'hidden opacity-0' }} grid-cols-1 md:grid-cols-3 gap-6 transition-opacity duration-500">
                        @foreach ($chunk as $item)
                            @include('partials.kartu', ['k' => $item])
                        @endforeach
                    </div>
                @endforeach

                @if ($eventChunks->count() > 1)
                    <div class="flex items-center justify-center gap-2 mt-6">
                        @foreach ($eventChunks as $cIdx => $chunk)
                            <button type="button" data-carousel-dot="{{ $cIdx }}" class="h-2 rounded-full transition-all cursor-pointer {{ $cIdx === 0 ? 'w-6 bg-primary-container' : 'w-2 bg-outline-variant' }}"></button>
                        @endforeach
                    </div>
                @endif
            </div>
        @else
            <div class="text-center py-16 text-on-surface-variant bg-surface-container-lowest rounded-2xl">
                <span class="material-symbols-outlined text-5xl mb-3 block">event_busy</span>
                <p class="font-body-md">Belum ada event yang dijadwalkan.</p>
            </div>
        @endif
    </div>
</section>

<!-- KULINER -->
<section class="w-full py-16 lg:py-24 bg-surface" id="kuliner">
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
            @if ($kulinerChunks->count() > 1)
                <div class="flex items-center gap-2">
                    <button type="button" data-carousel-prev="kuliner-carousel" class="w-9 h-9 rounded-full bg-surface-container-low hover:bg-secondary hover:text-on-secondary flex items-center justify-center transition-colors cursor-pointer">
                        <span class="material-symbols-outlined text-[18px]">chevron_left</span>
                    </button>
                    <button type="button" data-carousel-next="kuliner-carousel" class="w-9 h-9 rounded-full bg-surface-container-low hover:bg-secondary hover:text-on-secondary flex items-center justify-center transition-colors cursor-pointer">
                        <span class="material-symbols-outlined text-[18px]">chevron_right</span>
                    </button>
                </div>
            @endif
        </div>

        @if ($kulinerChunks->isNotEmpty())
            <div id="kuliner-carousel" data-auto-carousel="10000">
                @foreach ($kulinerChunks as $cIdx => $chunk)
                    <div data-carousel-slide class="{{ $cIdx === 0 ? 'grid opacity-100' : 'hidden opacity-0' }} grid-cols-1 md:grid-cols-3 gap-6 transition-opacity duration-500">
                        @foreach ($chunk as $item)
                            @include('partials.kartu', ['k' => $item])
                        @endforeach
                    </div>
                @endforeach

                @if ($kulinerChunks->count() > 1)
                    <div class="flex items-center justify-center gap-2 mt-6">
                        @foreach ($kulinerChunks as $cIdx => $chunk)
                            <button type="button" data-carousel-dot="{{ $cIdx }}" class="h-2 rounded-full transition-all cursor-pointer {{ $cIdx === 0 ? 'w-6 bg-secondary' : 'w-2 bg-outline-variant' }}"></button>
                        @endforeach
                    </div>
                @endif
            </div>
        @else
            <div class="text-center py-16 text-on-surface-variant bg-surface-container-low rounded-2xl">
                <span class="material-symbols-outlined text-5xl mb-3 block">restaurant</span>
                <p class="font-body-md">Belum ada data kuliner.</p>
            </div>
        @endif
    </div>
</section>

<!-- SUARA WARGA -->
<section class="w-full py-16 lg:py-20 bg-surface-container-low" id="laporan-warga">
    <div class="max-w-[1280px] mx-auto px-6 lg:px-margin">
        <div class="relative bg-gradient-to-br from-primary via-primary-container to-primary text-on-primary rounded-3xl p-8 lg:p-12 overflow-hidden shadow-xl">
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
                    <div class="flex flex-wrap items-center gap-6 pt-2">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-surface-container-lowest/15 flex items-center justify-center text-secondary-fixed">
                                <span class="material-symbols-outlined">mark_chat_read</span>
                            </div>
                            <div>
                                <p class="font-headline-sm text-headline-sm text-on-primary font-extrabold leading-tight">{{ number_format($totalLaporan, 0, ',', '.') }}+</p>
                                <p class="font-body-sm text-body-sm text-primary-fixed">Laporan Masuk</p>
                            </div>
                        </div>
                        <div class="w-px h-10 bg-primary-fixed/20 hidden sm:block"></div>
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-surface-container-lowest/15 flex items-center justify-center text-secondary-fixed">
                                <span class="material-symbols-outlined">check_circle</span>
                            </div>
                            <div>
                                <p class="font-headline-sm text-headline-sm text-on-primary font-extrabold leading-tight">96%</p>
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

                <div class="lg:col-span-5 bg-surface-container-lowest text-on-surface rounded-2xl p-6 lg:p-8 shadow-xl flex flex-col gap-4">
                    <h3 class="font-title-md text-title-md font-bold text-on-surface">Pilih Jenis Layanan Laporan</h3>
                    <div class="flex flex-col gap-2.5">
                        <a class="p-3 rounded-xl bg-surface-container-low hover:bg-surface-container flex items-center justify-between transition-colors group" href="{{ route('laporan.index') }}">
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
                        <a class="p-3 rounded-xl bg-surface-container-low hover:bg-surface-container flex items-center justify-between transition-colors group" href="{{ route('laporan.index') }}">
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
                        <a class="p-3 rounded-xl bg-surface-container-low hover:bg-surface-container flex items-center justify-between transition-colors group" href="{{ route('laporan.index') }}">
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
                        <a class="flex-1 bg-primary hover:bg-primary-container text-on-primary py-3 rounded-lg font-label-lg text-label-lg font-bold text-center transition-colors" href="{{ route('laporan.index') }}">
                            Buat Laporan Baru
                        </a>
                        <a class="flex-1 bg-surface-container-high hover:bg-surface-container text-on-surface py-3 rounded-lg font-label-md text-label-md font-bold text-center transition-colors" href="{{ route('laporan.lacak') }}">
                            Cek Tiket Laporan
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- E-BOOK / NEWSLETTER -->
<section class="w-full py-16 bg-surface">
    <div class="max-w-[1280px] mx-auto px-6 lg:px-margin">
        <div class="bg-surface-container-lowest rounded-3xl p-8 lg:p-12 shadow-sm flex flex-col lg:flex-row items-center justify-between gap-8">
            <div class="max-w-xl">
                <div class="flex items-center gap-2 text-secondary mb-2">
                    <span class="material-symbols-outlined text-[20px]">menu_book</span>
                    <span class="font-label-caps text-label-caps uppercase font-bold tracking-wider">Panduan Resmi Wisata Padang</span>
                </div>
                <h2 class="font-headline-lg text-headline-lg text-on-surface font-extrabold tracking-tight">
                    Unduh E-Book Gratis: 3 Hari Eksplorasi Padang Tanpa Bingung
                </h2>
                <p class="font-body-md text-body-md text-on-surface-variant mt-3 leading-relaxed">
                    Berisi peta rute transportasi umum Trans Padang, daftar 50 kuliner halal legendaris terverifikasi, kontak sewa perahu ke pulau, serta etika adat Minang praktis.
                </p>
            </div>
            <div class="w-full lg:w-auto flex-1 max-w-md">
                <form class="flex flex-col gap-3" method="GET" action="{{ route('panduan') }}" target="_blank">
                    @csrf
                    <div class="flex flex-col sm:flex-row gap-2">
                        <input class="flex-1 px-4 py-3 rounded-lg bg-surface-container text-on-surface placeholder:text-on-surface-variant font-body-md text-body-md focus:outline-none focus:bg-surface-container-lowest"
                               name="email"
                               placeholder="Masukkan alamat email aktif..."
                               required
                               type="email"/>
                        <button class="bg-secondary hover:bg-secondary-fixed text-on-secondary-fixed font-label-lg text-label-lg font-bold px-6 py-3 rounded-lg transition-colors flex items-center justify-center gap-2 whitespace-nowrap shadow-sm"
                                type="submit">
                            <span class="material-symbols-outlined text-[18px]">download</span>
                            <span>Unduh PDF</span>
                        </button>
                    </div>
                    <p class="font-body-sm text-body-sm text-on-surface-variant flex items-center gap-1.5">
                        <span class="material-symbols-outlined text-[16px] text-primary">security</span>
                        Bebas spam. Data Anda dilindungi undang-undang privasi daerah.
                    </p>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- SCRIPT -->
<script>
document.addEventListener('DOMContentLoaded', () => {
    // 1. Tab & Pencarian Hero
    const tabs = document.querySelectorAll('#hero-tabs .tab-btn');
    let activeTab = 'semua';

    tabs.forEach(tab => {
        tab.addEventListener('click', () => {
            activeTab = tab.dataset.tab || 'semua';
            tabs.forEach(t => {
                t.classList.remove('bg-primary-container', 'text-on-primary');
                t.classList.add('bg-surface-container-low', 'text-on-surface-variant');
            });
            tab.classList.remove('bg-surface-container-low', 'text-on-surface-variant');
            tab.classList.add('bg-primary-container', 'text-on-primary');
        });
    });

    const routeMap = {
        semua: @json(route('wisata.index')),
        destinasi: @json(route('wisata.index')),
        budaya: @json(route('wisata.index', ['kategori' => 'budaya'])),
        kuliner: @json(route('kuliner.index')),
        event: @json(route('event.index')),
    };

    const searchBtn = document.getElementById('hero-search-btn');
    const searchInput = document.getElementById('hero-search-q');
    const searchKec = document.getElementById('hero-search-kec');

    function handleHeroSearch() {
        const target = routeMap[activeTab] || '#highlight-wisata';
        if (target.startsWith('#')) {
            document.querySelector(target)?.scrollIntoView({ behavior: 'smooth' });
            return;
        }
        const url = new URL(target, window.location.origin);
        if (searchInput && searchInput.value.trim()) url.searchParams.set('q', searchInput.value.trim());
        if (searchKec && searchKec.value) url.searchParams.set('kecamatan', searchKec.value);
        window.location.href = url.toString();
    }

    if (searchBtn) searchBtn.addEventListener('click', handleHeroSearch);
    if (searchInput) {
        searchInput.addEventListener('keydown', (e) => {
            if (e.key === 'Enter') {
                e.preventDefault();
                handleHeroSearch();
            }
        });
    }

    // 2. Mesin Carousel Otomatis 10 Detik (Rekomendasi Wisata, Kuliner & Event)
    document.querySelectorAll('[data-auto-carousel]').forEach((root) => {
        const intervalMs = parseInt(root.dataset.autoCarousel || '10000', 10);
        const slides = Array.from(root.querySelectorAll('[data-carousel-slide]'));
        const dots = Array.from(root.querySelectorAll('[data-carousel-dot]'));
        const prevBtn = document.querySelector(`[data-carousel-prev="${root.id}"]`);
        const nextBtn = document.querySelector(`[data-carousel-next="${root.id}"]`);
        const countdownEl = root.dataset.countdownId ? document.getElementById(root.dataset.countdownId) : null;
        const progressEl = root.dataset.progressId ? document.getElementById(root.dataset.progressId) : null;

        if (slides.length <= 1) return;

        let current = 0;
        let elapsedMs = 0;
        let paused = false;
        const tickMs = 100;

        function showSlide(index) {
            current = (index + slides.length) % slides.length;
            slides.forEach((s, i) => {
                if (i === current) {
                    s.classList.remove('hidden');
                    requestAnimationFrame(() => {
                        s.classList.remove('opacity-0');
                        s.classList.add('opacity-100');
                    });
                } else {
                    s.classList.remove('opacity-100');
                    s.classList.add('opacity-0', 'hidden');
                }
            });

            dots.forEach((d, i) => {
                if (i === current) {
                    d.classList.remove('w-2', 'w-2.5', 'bg-outline-variant');
                    d.classList.add(root.id === 'rekomendasi-carousel' ? 'w-7' : 'w-6');
                    if (root.id === 'kuliner-carousel') d.classList.add('bg-secondary');
                    else if (root.id === 'event-carousel') d.classList.add('bg-primary-container');
                    else d.classList.add('bg-primary');
                } else {
                    d.classList.remove('w-6', 'w-7', 'bg-primary', 'bg-secondary', 'bg-primary-container');
                    d.classList.add(root.id === 'rekomendasi-carousel' ? 'w-2.5' : 'w-2', 'bg-outline-variant');
                }
            });

            elapsedMs = 0;
            updateProgressUI();
        }

        function updateProgressUI() {
            if (countdownEl) {
                const remain = Math.max(1, Math.ceil((intervalMs - elapsedMs) / 1000));
                countdownEl.textContent = remain;
            }
            if (progressEl) {
                const pct = Math.min(100, (elapsedMs / intervalMs) * 100);
                progressEl.style.width = `${pct}%`;
            }
        }

        if (prevBtn) prevBtn.addEventListener('click', () => showSlide(current - 1));
        if (nextBtn) nextBtn.addEventListener('click', () => showSlide(current + 1));
        dots.forEach((d, i) => d.addEventListener('click', () => showSlide(i)));

        root.addEventListener('mouseenter', () => { paused = true; });
        root.addEventListener('mouseleave', () => { paused = false; });

        setInterval(() => {
            if (paused) return;
            elapsedMs += tickMs;
            if (elapsedMs >= intervalMs) {
                showSlide(current + 1);
            } else {
                updateProgressUI();
            }
        }, tickMs);
    });
});
</script>

@endsection
