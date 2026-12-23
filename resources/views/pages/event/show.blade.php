@extends('layouts.app')

@section('title', $event->title . ' - Event Budaya & Wisata')

@section('content')
@php
    use Illuminate\Support\Facades\DB;
    use Illuminate\Support\Facades\Schema;
    use Illuminate\Support\Str;

    // Helper konversi path gambar menjadi URL valid
    $resolveEventImageUrl = function ($path) {
        if (empty($path) || !is_string($path)) {
            return null;
        }
        $clean = trim($path);
        if ($clean === '') {
            return null;
        }
        if (Str::startsWith($clean, ['http://', 'https://'])) {
            return $clean;
        }
        if (Str::startsWith($clean, ['/images/', 'images/'])) {
            return asset(ltrim($clean, '/'));
        }
        return asset('storage/' . ltrim($clean, '/'));
    };

    // 1. Gambar sampul utama & galeri banyak foto dari Mitra
    $rawPhotos = is_array($event->photos)
        ? $event->photos
        : (is_string($event->photos) ? json_decode($event->photos, true) : []);
    $rawPhotos = is_array($rawPhotos) ? $rawPhotos : [];

    $fallbackCoverPath = null;

    // Fallback ke tabel mitra_events jika kolom photos di tabel events masih kosong
    if (empty($rawPhotos) && Schema::hasTable('mitra_events')) {
        try {
            $mitraEv = DB::table('mitra_events')
                ->where(function ($q) use ($event) {
                    if (!empty($event->slug)) {
                        $q->orWhere('slug', $event->slug);
                    }
                    if (!empty($event->title)) {
                        $q->orWhere('title', $event->title);
                    }
                })
                ->orderByDesc('id')
                ->first();

            if ($mitraEv) {
                if (!empty($mitraEv->photos)) {
                    $decoded = is_array($mitraEv->photos)
                        ? $mitraEv->photos
                        : json_decode((string) $mitraEv->photos, true);
                    if (is_array($decoded)) {
                        $rawPhotos = $decoded;
                    }
                }
                if (!empty($mitraEv->cover_path)) {
                    $fallbackCoverPath = $mitraEv->cover_path;
                }
            }
        } catch (\Throwable $e) {
            // Abaikan jika tabel belum tersedia
        }
    }

    $primaryCoverUrl = $resolveEventImageUrl($event->banner_url)
        ?? $resolveEventImageUrl($fallbackCoverPath)
        ?? $resolveEventImageUrl($rawPhotos[0] ?? null);

    $galleryUrls = collect();
    if ($primaryCoverUrl) {
        $galleryUrls->push($primaryCoverUrl);
    }
    foreach ($rawPhotos as $pPath) {
        $resolved = $resolveEventImageUrl($pPath);
        if ($resolved) {
            $galleryUrls->push($resolved);
        }
    }
    $galleryUrls = $galleryUrls->unique()->values();

    $bannerSrc = $galleryUrls->first() ?? $event->gambar_url;
    if ($galleryUrls->isEmpty()) { $galleryUrls->push($event->gambar_url); }

    // 2. Parsing tanggal & waktu
    $startDate = $event->start_date ? \Carbon\Carbon::parse($event->start_date) : null;
    $endDate   = $event->end_date ? \Carbon\Carbon::parse($event->end_date) : $startDate;

    $startTime = $event->daily_start_time ? substr($event->daily_start_time, 0, 5) : null;
    $endTime   = $event->daily_end_time ? substr($event->daily_end_time, 0, 5) : null;

    // 3. Status pelaksanaan event
    $startDay   = $startDate ? $startDate->copy()->startOfDay() : null;
    $endDay     = $endDate ? $endDate->copy()->endOfDay() : null;
    $isFinished = $endDay && now()->gt($endDay);

    if ($isFinished) {
        $statusLabel = 'Event Selesai';
        $statusClass = 'bg-neutral-900/85 text-white border border-white/15';
    } elseif ($startDay && $endDay && now()->between($startDay, $endDay)) {
        $statusLabel = 'Sedang Berlangsung';
        $statusClass = 'bg-emerald-600/95 text-white border border-emerald-400/30';
    } else {
        $statusLabel = 'Akan Datang';
        $statusClass = 'bg-secondary text-on-secondary border border-white/20';
    }

    // 4. Normalisasi elemen kuliner & wisata agar aman baik berupa array maupun object
    $normalizeNearby = function ($items) {
        return collect($items ?? [])->map(function ($item) {
            $obj = is_array($item) ? (object) $item : (is_object($item) ? clone $item : (object) []);
            $obj->name     = $obj->name ?? $obj->title ?? 'Tempat Terdekat';
            $obj->address  = $obj->address ?? $obj->location ?? '-';
            $obj->distance = isset($obj->distance) && is_numeric($obj->distance) ? (float) $obj->distance : null;
            $obj->lat      = isset($obj->lat) && is_numeric($obj->lat) ? (float) $obj->lat : (isset($obj->latitude) && is_numeric($obj->latitude) ? (float) $obj->latitude : null);
            $obj->lng      = isset($obj->lng) && is_numeric($obj->lng) ? (float) $obj->lng : (isset($obj->longitude) && is_numeric($obj->longitude) ? (float) $obj->longitude : null);
            $obj->url      = $obj->url ?? null;
            return $obj;
        });
    };

    $kulinersList = $normalizeNearby($nearbyKuliners ?? []);
    $wisatasList  = $normalizeNearby($nearbyWisatas ?? []);
    $radius       = $radiusKm ?? 10;

    // 5. Data pendukung untuk Widget Sidebar Kanan
    $minTicketPrice = ($event->ticketTypes && $event->ticketTypes->count() > 0)
        ? (float) $event->ticketTypes->min('price')
        : 0;

    $generalEventPromos = collect($promoVouchers ?? [])
        ->filter(fn ($p) => ($p->source_type ?? 'promo') === 'promo')
        ->values();

    $kulinerPartnersList = collect($eventKulinerPartners ?? []);

    $gcalStartDt = $startDate
        ? ($startTime ? \Carbon\Carbon::parse($startDate->format('Y-m-d') . ' ' . $startTime) : $startDate->copy()->setTime(9, 0))
        : now();
    $gcalEndDt = $endDate
        ? ($endTime ? \Carbon\Carbon::parse($endDate->format('Y-m-d') . ' ' . $endTime) : $endDate->copy()->setTime(17, 0))
        : $gcalStartDt->copy()->addHours(4);

    $googleCalendarUrl = 'https://calendar.google.com/calendar/render?action=TEMPLATE'
        . '&text=' . urlencode($event->title)
        . '&dates=' . $gcalStartDt->format('Ymd\THis') . '/' . $gcalEndDt->format('Ymd\THis')
        . '&location=' . urlencode(($event->venue_name ?? '') . ($event->address ? ' - ' . $event->address : ''))
        . '&details=' . urlencode('Event Budaya & Wisata RuangPadang: ' . url()->current());

    $nearestWisata  = $wisatasList->first(fn ($w) => !is_null($w->lat) && !is_null($w->lng));
    $nearestKuliner = $kulinersList->first(fn ($k) => !is_null($k->lat) && !is_null($k->lng));

    // 6. Data Lalu Lintas & Titik Keramaian Se-Kota Padang (TomTom Opsional + Laporan Warga + Event Aktif Hari Ini)
    $tomtomApiKey         = config('services.tomtom.key') ?: env('TOMTOM_API_KEY');
    $liveTrafficIncidents = collect();
    $activePadangEvents   = collect();

    try {
        $reportTable = collect(['laporans', 'laporan', 'traffic_reports', 'reports'])
            ->first(fn ($t) => Schema::hasTable($t));

        if ($reportTable) {
            $cols   = Schema::getColumnListing($reportTable);
            $latCol = collect(['latitude', 'lat'])->first(fn ($c) => in_array($c, $cols, true));
            $lngCol = collect(['longitude', 'lng', 'long'])->first(fn ($c) => in_array($c, $cols, true));

            if ($latCol && $lngCol) {
                $titleCol = collect(['title', 'judul', 'kategori', 'category', 'jenis'])->first(fn ($c) => in_array($c, $cols, true));
                $descCol  = collect(['description', 'deskripsi', 'keterangan', 'isi'])->first(fn ($c) => in_array($c, $cols, true));
                $statCol  = collect(['status'])->first(fn ($c) => in_array($c, $cols, true));

                $query = DB::table($reportTable)
                    ->whereNotNull($latCol)
                    ->whereNotNull($lngCol);

                if ($statCol) {
                    $query->whereNotIn($statCol, ['selesai', 'resolved', 'closed', 'ditolak']);
                }

                $liveTrafficIncidents = $query->orderByDesc('id')
                    ->limit(40)
                    ->get()
                    ->map(function ($row) use ($latCol, $lngCol, $titleCol, $descCol) {
                        $lat = $row->{$latCol};
                        $lng = $row->{$lngCol};
                        if (!is_numeric($lat) || !is_numeric($lng)) {
                            return null;
                        }
                        $title    = $titleCol ? (string) ($row->{$titleCol} ?? 'Laporan Lalu Lintas') : 'Laporan Lalu Lintas';
                        $desc     = $descCol ? (string) ($row->{$descCol} ?? '') : '';
                        $combined = strtolower($title . ' ' . $desc);
                        $isHeavy  = Str::contains($combined, ['macet', 'tutup', 'banjir', 'kecelakaan', 'lumpuh', 'blokir', 'parah']);

                        return (object) [
                            'title'    => $title,
                            'desc'     => Str::limit(strip_tags($desc), 95),
                            'lat'      => (float) $lat,
                            'lng'      => (float) $lng,
                            'severity' => $isHeavy ? 'macet' : 'padat',
                        ];
                    })
                    ->filter()
                    ->values();
            }
        }
    } catch (\Throwable $e) {
        $liveTrafficIncidents = collect();
    }

    try {
        if (Schema::hasTable('events')) {
            $todayStr = now()->toDateString();
            $activePadangEvents = DB::table('events')
                ->whereNotNull('latitude')
                ->whereNotNull('longitude')
                ->whereDate('start_date', '<=', $todayStr)
                ->whereDate('end_date', '>=', $todayStr)
                ->limit(15)
                ->get()
                ->map(function ($ev) {
                    if (!is_numeric($ev->latitude) || !is_numeric($ev->longitude)) {
                        return null;
                    }
                    return (object) [
                        'title' => $ev->title ?? 'Event Kota Padang',
                        'venue' => $ev->venue_name ?? $ev->address ?? 'Kota Padang',
                        'lat'   => (float) $ev->latitude,
                        'lng'   => (float) $ev->longitude,
                    ];
                })
                ->filter()
                ->values();
        }
    } catch (\Throwable $e) {
        $activePadangEvents = collect();
    }
@endphp

{{-- Leaflet CSS --}}
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="" />

<style>
    @keyframes pulse-ring {
        0% { transform: scale(0.85); opacity: 0.9; }
        70% { transform: scale(2.1); opacity: 0; }
        100% { transform: scale(2.1); opacity: 0; }
    }
    .user-pulse-dot {
        position: relative;
        width: 18px;
        height: 18px;
        background: #2563eb;
        border: 3px solid #ffffff;
        border-radius: 50%;
        box-shadow: 0 2px 6px rgba(37, 99, 235, 0.5);
    }
    .user-pulse-dot::after {
        content: '';
        position: absolute;
        inset: -6px;
        border-radius: 50%;
        border: 2px solid #2563eb;
        animation: pulse-ring 1.8s infinite ease-out;
    }
    .traffic-node-badge {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 24px;
        height: 24px;
        border-radius: 9999px;
        color: #ffffff;
        font-weight: 900;
        font-size: 12px;
        border: 2px solid #ffffff;
        box-shadow: 0 3px 10px rgba(0, 0, 0, 0.32);
    }
    .leaflet-popup-content-wrapper {
        border-radius: 14px;
        box-shadow: 0 12px 28px -6px rgba(0, 0, 0, 0.18);
        border: 1px solid rgba(0, 0, 0, 0.06);
    }
    .leaflet-popup-content {
        margin: 12px 14px;
    }
</style>

<div class="relative w-full overflow-hidden">
    {{-- Ambient Decorative Glow --}}
    <div class="absolute -top-28 right-0 w-[28rem] h-[28rem] bg-secondary/8 rounded-full blur-3xl pointer-events-none"></div>
    <div class="absolute top-[28rem] -left-20 w-[24rem] h-[24rem] bg-primary/6 rounded-full blur-3xl pointer-events-none"></div>

    <div class="max-w-[1280px] mx-auto px-5 sm:px-6 lg:px-margin pt-6 pb-20 relative">

        <!-- Breadcrumb & Back Navigation -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-3 mb-6">
            <nav aria-label="Breadcrumb"
                 class="inline-flex items-center gap-2 px-3.5 py-2 rounded-full bg-surface-container-lowest/90 backdrop-blur-xs border border-surface-container-highest/60 shadow-2xs text-on-surface-variant font-label-md text-label-md self-start">
                <a class="hover:text-primary transition-colors inline-flex items-center gap-1" href="{{ route('home') }}">
                    <span class="material-symbols-outlined text-[16px]">home</span>
                    <span>Beranda</span>
                </a>
                <span class="material-symbols-outlined text-[14px] text-outline-variant">chevron_right</span>
                <a class="hover:text-primary transition-colors" href="{{ route('event.index') }}">Event &amp; Budaya</a>
                <span class="material-symbols-outlined text-[14px] text-outline-variant">chevron_right</span>
                <span class="text-primary font-bold truncate max-w-[200px] sm:max-w-sm">{{ $event->title }}</span>
            </nav>

            <a href="{{ route('event.index') }}"
               class="inline-flex items-center gap-2 self-start md:self-auto px-4 py-2 rounded-full bg-surface-container-lowest hover:bg-surface-container-low border border-surface-container-highest/70 text-xs sm:text-sm font-semibold text-on-surface-variant hover:text-primary shadow-2xs transition-all">
                <span class="material-symbols-outlined text-[17px]">arrow_back</span>
                <span>Kembali ke Daftar Event</span>
            </a>
        </div>

        <!-- Hero Card -->
        <div class="rounded-3xl overflow-hidden bg-surface-container-lowest border border-surface-container-highest/60 shadow-[0_20px_50px_-20px_rgba(0,0,0,0.14)] mb-10">
            <div class="relative w-full h-[320px] sm:h-[420px] lg:h-[490px] bg-surface-container group">
                <img id="hero-main-image"
                     class="w-full h-full object-cover transition-all duration-500 group-hover:scale-[1.02] {{ $isFinished ? 'grayscale opacity-90' : '' }}"
                     src="{{ $bannerSrc }}"
                     onerror="this.onerror=null;this.src='{{ asset('images/placeholder-event.jpg') }}';"
                     alt="{{ $event->title }}">

                {{-- Multi-stop Cinematic Scrim --}}
                <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/45 to-black/15 pointer-events-none"></div>
                <div class="absolute inset-0 bg-gradient-to-r from-black/50 via-transparent to-transparent pointer-events-none"></div>

                @if($galleryUrls->count() > 1)
                    <!-- Navigasi Geser Foto Hero -->
                    <button type="button"
                            id="hero-prev-btn"
                            aria-label="Foto sebelumnya"
                            class="absolute left-3 sm:left-5 top-1/2 -translate-y-1/2 z-20 w-10 h-10 rounded-full bg-black/45 hover:bg-black/75 text-white border border-white/20 backdrop-blur-md flex items-center justify-center opacity-85 hover:opacity-100 transition cursor-pointer">
                        <span class="material-symbols-outlined text-[20px]">chevron_left</span>
                    </button>
                    <button type="button"
                            id="hero-next-btn"
                            aria-label="Foto berikutnya"
                            class="absolute right-3 sm:right-5 top-1/2 -translate-y-1/2 z-20 w-10 h-10 rounded-full bg-black/45 hover:bg-black/75 text-white border border-white/20 backdrop-blur-md flex items-center justify-center opacity-85 hover:opacity-100 transition cursor-pointer">
                        <span class="material-symbols-outlined text-[20px]">chevron_right</span>
                    </button>
                @endif

                <!-- Badges Atas -->
                <div class="absolute top-5 left-5 right-5 sm:top-7 sm:left-7 sm:right-7 flex flex-wrap items-center justify-between gap-2.5 z-10">
                    <span class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full backdrop-blur-md font-label-caps text-label-caps font-bold tracking-wider shadow-md {{ $statusClass }}">
                        <span class="w-1.5 h-1.5 rounded-full bg-current"></span>
                        {{ $statusLabel }}
                    </span>

                    <div class="flex items-center gap-2">
                        @if($galleryUrls->count() > 1)
                            <button type="button"
                                    onclick="window.openEventLightbox(window.currentHeroPhotoIdx || 0)"
                                    class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-black/60 hover:bg-black/80 backdrop-blur-md text-white border border-white/20 text-xs font-bold shadow-md transition cursor-pointer">
                                <span class="material-symbols-outlined text-[15px]">photo_library</span>
                                <span id="hero-photo-counter">1 / {{ $galleryUrls->count() }} Foto</span>
                            </button>
                        @endif

                        @if($event->is_national_calendar)
                        <span class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full bg-primary/95 backdrop-blur-md text-on-primary border border-white/20 font-label-caps text-label-caps font-bold tracking-wider shadow-md">
                            <span class="material-symbols-outlined text-[15px]">verified</span>
                            Kalender Event Nasional
                        </span>
                        @endif
                    </div>
                </div>

                <!-- Judul, Status Selesai, & Tombol Beli -->
                <div class="absolute bottom-6 left-5 right-5 sm:bottom-8 sm:left-8 sm:right-8 flex flex-col lg:flex-row lg:items-end justify-between gap-5 z-10">
                    <div class="max-w-3xl space-y-2.5">
                        @if($event->tagline)
                        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/12 backdrop-blur-md border border-white/15">
                            <span class="text-secondary-fixed font-label-md text-[11px] uppercase tracking-widest font-bold">
                                {{ $event->tagline }}
                            </span>
                        </div>
                        @endif

                        <h1 class="font-headline-xl text-2xl sm:text-4xl lg:text-[42px] text-white font-extrabold tracking-tight leading-[1.15] drop-shadow-md">
                            {{ $event->title }}
                        </h1>

                        @if($isFinished && $endDate)
                        <div class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-black/65 backdrop-blur-md text-gray-100 border border-white/15 text-xs sm:text-sm font-semibold">
                            <span class="material-symbols-outlined text-[18px] text-amber-400">event_busy</span>
                            <span>Event ini telah selesai pada tanggal {{ $endDate->translatedFormat('d F Y') }}</span>
                        </div>
                        @elseif($event->description)
                        <p class="font-body-md text-sm sm:text-base text-gray-200/95 max-w-2xl leading-relaxed drop-shadow line-clamp-2">
                            {{ Str::limit(strip_tags($event->description), 165) }}
                        </p>
                        @endif
                    </div>

                    @if(! $isFinished && Route::has('checkout.step1'))
                    <a href="{{ route('checkout.step1', $event->slug) }}"
                       class="inline-flex items-center justify-center gap-2.5 px-7 py-4 rounded-2xl bg-secondary hover:brightness-105 text-on-secondary font-label-lg font-extrabold shadow-xl shadow-black/25 ring-1 ring-white/25 transition-all shrink-0">
                        <span class="material-symbols-outlined text-[21px]">confirmation_number</span>
                        <span>Beli Tiket Sekarang</span>
                    </a>
                    @endif
                </div>
            </div>

            <!-- Thumbnail Strip Galeri Foto (Muncul jika Mitra mengunggah lebih dari 1 foto) -->
            @if($galleryUrls->count() > 1)
                <div class="px-5 sm:px-8 py-3.5 bg-surface-container-low border-t border-surface-container-highest/50 flex items-center justify-between gap-4 overflow-x-auto">
                    <div class="flex items-center gap-2.5 shrink-0">
                        @foreach($galleryUrls as $gIdx => $gUrl)
                            <button type="button"
                                    onclick="window.setHeroPhoto({{ $gIdx }})"
                                    data-hero-thumb="{{ $gIdx }}"
                                    class="hero-thumb-btn relative w-16 h-12 sm:w-20 sm:h-14 rounded-xl overflow-hidden border-2 transition-all shrink-0 cursor-pointer {{ $gIdx === 0 ? 'border-primary ring-2 ring-primary/25 scale-[1.03]' : 'border-transparent opacity-70 hover:opacity-100' }}">
                                <img src="{{ $gUrl }}"
                                     onerror="this.onerror=null;this.src='{{ asset('images/placeholder-event.jpg') }}';"
                                     alt="Foto {{ $gIdx + 1 }} - {{ $event->title }}"
                                     class="w-full h-full object-cover">
                            </button>
                        @endforeach
                    </div>

                    <button type="button"
                            onclick="window.openEventLightbox(window.currentHeroPhotoIdx || 0)"
                            class="hidden sm:inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-surface-container-lowest hover:bg-surface-container border border-surface-container-highest/70 text-xs font-bold text-primary shrink-0 transition cursor-pointer">
                        <span class="material-symbols-outlined text-[16px]">fullscreen</span>
                        <span>Perbesar Galeri ({{ $galleryUrls->count() }})</span>
                    </button>
                </div>
            @endif

            <!-- Key Details Bar -->
            <div class="p-6 sm:px-8 sm:py-6 bg-gradient-to-b from-surface-container-low/80 to-surface-container-lowest border-t border-surface-container-highest/50 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 lg:divide-x lg:divide-surface-container-highest/70">
                <div class="flex items-start gap-3.5">
                    <div class="w-11 h-11 rounded-2xl bg-primary-fixed/80 ring-1 ring-primary/15 flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-primary text-[22px]">calendar_month</span>
                    </div>
                    <div class="min-w-0">
                        <p class="font-label-caps text-[10px] uppercase tracking-wider text-on-surface-variant font-semibold">Tanggal Pelaksanaan</p>
                        <p class="font-title-md text-sm sm:text-base text-on-surface font-bold mt-0.5">
                            @if($startDate)
                                {{ $startDate->translatedFormat('d M Y') }}
                                @if($endDate && $endDate->ne($startDate))
                                    - {{ $endDate->translatedFormat('d M Y') }}
                                @endif
                            @else
                                -
                            @endif
                        </p>
                    </div>
                </div>

                <div class="flex items-start gap-3.5 lg:pl-6">
                    <div class="w-11 h-11 rounded-2xl bg-secondary-fixed/80 ring-1 ring-secondary/15 flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-secondary text-[22px]">schedule</span>
                    </div>
                    <div class="min-w-0">
                        <p class="font-label-caps text-[10px] uppercase tracking-wider text-on-surface-variant font-semibold">Waktu Agenda</p>
                        <p class="font-title-md text-sm sm:text-base text-on-surface font-bold mt-0.5">
                            @if($startTime || $endTime)
                                {{ $startTime ?? '-' }} - {{ $endTime ?? '-' }} WIB
                            @else
                                Menyesuaikan Jadwal
                            @endif
                        </p>
                    </div>
                </div>

                <div class="flex items-start gap-3.5 lg:pl-6">
                    <div class="w-11 h-11 rounded-2xl bg-primary-fixed/80 ring-1 ring-primary/15 flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-primary text-[22px]">pin_drop</span>
                    </div>
                    <div class="min-w-0">
                        <p class="font-label-caps text-[10px] uppercase tracking-wider text-on-surface-variant font-semibold">Lokasi Venue</p>
                        <p class="font-title-md text-sm sm:text-base text-on-surface font-bold mt-0.5">
                            {{ $event->venue_name ?? $event->address ?? '-' }}
                        </p>
                        @if($event->address && $event->venue_name && $event->address !== $event->venue_name)
                        <p class="text-xs text-on-surface-variant mt-0.5 line-clamp-1">{{ $event->address }}</p>
                        @endif
                    </div>
                </div>

                <div class="flex items-start gap-3.5 lg:pl-6">
                    <div class="w-11 h-11 rounded-2xl bg-secondary-fixed/80 ring-1 ring-secondary/15 flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-secondary text-[22px]">account_balance</span>
                    </div>
                    <div class="min-w-0">
                        <p class="font-label-caps text-[10px] uppercase tracking-wider text-on-surface-variant font-semibold">Penyelenggara</p>
                        <p class="font-title-md text-sm sm:text-base text-on-surface font-bold mt-0.5">
                            {{ $event->organizer_name ?? 'Dispar Kota Padang' }}
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Konten Utama 2 Kolom Seimbang (8 Kolom Kiri + 4 Kolom Kanan) -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

            <!-- =================================================================
                 KOLOM KIRI (8 KOLOM): TENTANG EVENT, MITRA KULINER, GALERI FOTO, SMART SPATIAL GIS & ULASAN
                 ================================================================= -->
            <div class="lg:col-span-8 space-y-8">
                <!-- Tentang Event -->
                <section class="rounded-3xl bg-surface-container-lowest p-6 sm:p-9 border border-surface-container-highest/60 shadow-sm">
                    <div class="flex items-center gap-3 mb-5 pb-4 border-b border-surface-container">
                        <div class="w-10 h-10 rounded-xl bg-primary-fixed/80 text-primary flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined text-[21px]">article</span>
                        </div>
                        <div>
                            <span class="text-[11px] font-bold uppercase tracking-widest text-primary">Informasi Acara</span>
                            <h2 class="font-headline-sm text-xl sm:text-2xl text-on-surface font-extrabold tracking-tight">Tentang Event</h2>
                        </div>
                    </div>

                    @if($event->description)
                        <div class="font-body-md text-[15px] text-on-surface-variant leading-[1.8] space-y-4">
                            {!! nl2br(e($event->description)) !!}
                        </div>
                    @else
                        <p class="font-body-md text-sm text-on-surface-variant italic">
                            Belum ada deskripsi rinci untuk agenda event ini.
                        </p>
                    @endif
                </section>

                <!-- Mitra Kuliner & Info Voucher Event (Kode Voucher diambil di Detail Usaha) -->
                @if($kulinerPartnersList->isNotEmpty())
                <section class="rounded-3xl bg-surface-container-lowest p-6 sm:p-9 border border-surface-container-highest/60 shadow-sm space-y-5">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-4 border-b border-surface-container">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-amber-100 text-amber-800 flex items-center justify-center shrink-0">
                                <span class="material-symbols-outlined text-[21px]">local_offer</span>
                            </div>
                            <div>
                                <span class="text-[11px] font-bold uppercase tracking-widest text-amber-800">Mitra Kuliner Event</span>
                                <h2 class="font-headline-sm text-xl sm:text-2xl text-on-surface font-extrabold tracking-tight">
                                    Usaha Kuliner &amp; Promo Terkait
                                </h2>
                            </div>
                        </div>
                        <span class="text-xs text-on-surface-variant">Buka detail usaha untuk menyalin kode voucher</span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        @foreach($kulinerPartnersList as $partner)
                            <div class="p-4 rounded-2xl bg-surface-container-low/80 border border-surface-container-highest/60 flex flex-col justify-between gap-3">
                                <div class="flex items-start justify-between gap-3">
                                    <div class="min-w-0">
                                        <p class="font-bold text-sm text-on-surface truncate">{{ $partner->nama }}</p>
                                        <p class="text-xs text-on-surface-variant mt-0.5">
                                            {{ $partner->kategori ?? 'Kuliner' }}
                                            @if(!empty($partner->kecamatan))
                                                &bull; {{ $partner->kecamatan }}
                                            @endif
                                        </p>
                                    </div>
                                    @if(!empty($partner->promo_diskon))
                                        <span class="px-2.5 py-1 rounded-full bg-amber-100 text-amber-900 text-[11px] font-extrabold shrink-0">
                                            Diskon {{ (int) $partner->promo_diskon }}%
                                        </span>
                                    @endif
                                </div>

                                @if(!empty($partner->promo_nama))
                                    <p class="text-xs text-on-surface font-medium bg-white/80 px-3 py-2 rounded-xl border border-surface-container-highest/50">
                                        {{ $partner->promo_nama }}
                                    </p>
                                @endif

                                <a href="{{ url('/usaha/' . $partner->id) }}"
                                   class="inline-flex items-center justify-center gap-1.5 px-3.5 py-2 rounded-xl bg-primary hover:brightness-105 text-on-primary text-xs font-bold transition">
                                    <span class="material-symbols-outlined text-[16px]">confirmation_number</span>
                                    <span>Lihat Detail Usaha &amp; Kode Voucher</span>
                                </a>
                            </div>
                        @endforeach
                    </div>
                </section>
                @endif

                <!-- Galeri Foto & Dokumentasi Event (Muncul jika ada lebih dari 1 foto) -->
                @if($galleryUrls->count() > 1)
                <section class="rounded-3xl bg-surface-container-lowest p-6 sm:p-9 border border-surface-container-highest/60 shadow-sm space-y-5">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-4 border-b border-surface-container">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-secondary-fixed/80 text-secondary flex items-center justify-center shrink-0">
                                <span class="material-symbols-outlined text-[21px]">photo_library</span>
                            </div>
                            <div>
                                <span class="text-[11px] font-bold uppercase tracking-widest text-secondary">Visual &amp; Suasana</span>
                                <h2 class="font-headline-sm text-xl sm:text-2xl text-on-surface font-extrabold tracking-tight">
                                    Galeri Foto Event ({{ $galleryUrls->count() }})
                                </h2>
                            </div>
                        </div>
                        <span class="text-xs text-on-surface-variant">Klik foto untuk memperbesar</span>
                    </div>

                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-3.5">
                        @foreach($galleryUrls as $gIdx => $gUrl)
                            <button type="button"
                                    onclick="window.openEventLightbox({{ $gIdx }})"
                                    class="group relative aspect-[4/3] rounded-2xl overflow-hidden bg-surface-container border border-surface-container-highest/60 focus:outline-none focus:ring-2 focus:ring-primary cursor-pointer">
                                <img src="{{ $gUrl }}"
                                     onerror="this.onerror=null;this.src='{{ asset('images/placeholder-event.jpg') }}';"
                                     alt="Galeri {{ $event->title }} #{{ $gIdx + 1 }}"
                                     class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                                <div class="absolute inset-0 bg-black/0 group-hover:bg-black/30 transition-colors flex items-end justify-between p-3">
                                    <span class="px-2 py-0.5 rounded-md bg-black/60 text-white text-[10px] font-bold opacity-0 group-hover:opacity-100 transition">
                                        {{ $gIdx === 0 ? 'Sampul Utama' : 'Foto #' . ($gIdx + 1) }}
                                    </span>
                                    <span class="w-8 h-8 rounded-full bg-white/90 text-on-surface flex items-center justify-center opacity-0 group-hover:opacity-100 transition shadow">
                                        <span class="material-symbols-outlined text-[18px]">zoom_in</span>
                                    </span>
                                </div>
                            </button>
                        @endforeach
                    </div>
                </section>
                @endif

                <!-- Smart Spatial & Mobility GIS (Realtime Traffic + Heatmap Se-Padang + Satellite POV) -->
                <section class="rounded-3xl bg-surface-container-lowest p-6 sm:p-9 border border-surface-container-highest/60 shadow-sm space-y-6">
                    <!-- Header & Kontrol GIS -->
                    <div class="flex flex-col xl:flex-row xl:items-center justify-between gap-4 pb-4 border-b border-surface-container">
                        <div>
                            <div class="inline-flex items-center gap-2 text-primary font-label-caps text-[11px] uppercase tracking-widest font-bold mb-1">
                                <span class="material-symbols-outlined text-[17px]">explore</span>
                                <span>Smart Spatial &amp; Mobility GIS</span>
                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-800 text-[10px] font-extrabold tracking-normal">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-600 animate-ping"></span>
                                    LIVE PADANG
                                </span>
                            </div>
                            <h2 class="font-headline-sm text-xl sm:text-2xl text-on-surface font-extrabold tracking-tight">
                                Peta Interaktif &amp; Ekosistem Terdekat (<span id="radius-title-label">{{ $radius }}</span> km)
                            </h2>
                        </div>

                        <div class="flex flex-wrap items-center gap-2">
                            <div class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-surface-container-low border border-surface-container-highest text-xs font-semibold shadow-2xs">
                                <span class="material-symbols-outlined text-[16px] text-primary">radar</span>
                                <select id="gis-radius-select" class="bg-transparent text-on-surface font-bold focus:outline-none cursor-pointer">
                                    <option value="1" {{ $radius == 1 ? 'selected' : '' }}>Radius 1 km</option>
                                    <option value="3" {{ $radius == 3 ? 'selected' : '' }}>Radius 3 km</option>
                                    <option value="5" {{ $radius == 5 ? 'selected' : '' }}>Radius 5 km</option>
                                    <option value="10" {{ $radius == 10 ? 'selected' : '' }}>Radius 10 km</option>
                                </select>
                            </div>

                            <button type="button" id="btn-toggle-traffic"
                                    class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-emerald-600 text-white border border-emerald-600 text-xs font-bold shadow-2xs transition-all cursor-pointer">
                                <span class="material-symbols-outlined text-[16px]">traffic</span>
                                <span>Arus Jalan</span>
                            </button>

                            <button type="button" id="btn-toggle-heatmap"
                                    class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-amber-600 text-white border border-amber-600 text-xs font-bold shadow-sm transition-all cursor-pointer">
                                <span class="material-symbols-outlined text-[16px]">local_fire_department</span>
                                <span>Heatmap Macet</span>
                            </button>

                            <button type="button" id="btn-locate-me"
                                    class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-blue-50/90 hover:bg-blue-100 text-blue-800 border border-blue-200/80 text-xs font-bold shadow-2xs transition-all cursor-pointer">
                                <span class="material-symbols-outlined text-[16px]">my_location</span>
                                <span>Lokasi Saya</span>
                            </button>
                        </div>
                    </div>

                    <!-- Monitor Kondisi Lalu Lintas Realtime Se-Kota Padang -->
                    <div id="live-traffic-corridor-box" class="p-4 rounded-2xl bg-emerald-50/80 border border-emerald-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3 transition-all">
                        <div class="flex items-start sm:items-center gap-3">
                            <div id="corridor-traffic-icon-box" class="w-10 h-10 rounded-xl bg-emerald-600 text-white flex items-center justify-center shrink-0 shadow-2xs">
                                <span id="corridor-traffic-icon" class="material-symbols-outlined text-[21px]">check_circle</span>
                            </div>
                            <div class="space-y-0.5">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span id="corridor-traffic-badge" class="px-2.5 py-0.5 rounded-full bg-emerald-600 text-white text-[10px] font-extrabold uppercase tracking-wider">
                                        Lalu Lintas Padang
                                    </span>
                                    <span id="corridor-traffic-updated" class="text-[11px] font-medium text-on-surface-variant">
                                        Memuat peta lalu lintas &amp; titik kemacetan Padang...
                                    </span>
                                </div>
                                <p id="corridor-traffic-summary" class="text-xs sm:text-sm font-semibold text-on-surface">
                                    Menganalisis kepadatan koridor jalan utama Kota Padang...
                                </p>
                            </div>
                        </div>

                        <div class="flex items-center gap-2 shrink-0 self-start sm:self-center">
                            <button type="button" id="btn-overview-padang"
                                    class="inline-flex items-center gap-1 px-3 py-2 rounded-xl bg-white hover:bg-gray-50 border border-gray-200 text-xs font-bold text-primary shadow-2xs transition cursor-pointer">
                                <span class="material-symbols-outlined text-[15px]">zoom_out_map</span>
                                <span>Lihat Se-Padang</span>
                            </button>

                            <button type="button" id="btn-refresh-traffic"
                                    class="inline-flex items-center gap-1 px-3 py-2 rounded-xl bg-white hover:bg-gray-50 border border-gray-200 text-xs font-bold text-on-surface shadow-2xs transition cursor-pointer">
                                <span id="refresh-traffic-spin" class="material-symbols-outlined text-[15px] text-primary">refresh</span>
                                <span>Sync</span>
                            </button>
                        </div>
                    </div>

                    <!-- Status GPS & Legenda -->
                    <div class="flex flex-col md:flex-row md:items-center justify-between gap-3 p-4 rounded-2xl bg-surface-container-low/90 border border-surface-container-highest/50 text-xs">
                        <div id="user-location-status" class="text-on-surface-variant leading-relaxed">
                            Menyiapkan deteksi lokasi GPS...
                        </div>
                        <div class="flex flex-wrap items-center gap-x-4 gap-y-1.5 font-semibold shrink-0">
                            <span class="inline-flex items-center gap-1.5">
                                <span class="w-2.5 h-2.5 rounded-full bg-blue-600 ring-2 ring-blue-600/20"></span>
                                Posisi Anda
                            </span>
                            <span class="inline-flex items-center gap-1.5">
                                <span class="w-2.5 h-2.5 rounded-full bg-red-600 ring-2 ring-red-600/20"></span>
                                Lokasi Event
                            </span>
                            <span class="inline-flex items-center gap-1.5">
                                <span class="w-2.5 h-2.5 rounded-full bg-green-600 ring-2 ring-green-600/20"></span>
                                Kuliner &le; <span class="radius-legend-val">{{ $radius }}</span> km (<strong id="count-kuliner">{{ $kulinersList->count() }}</strong>)
                            </span>
                            <span class="inline-flex items-center gap-1.5">
                                <span class="w-2.5 h-2.5 rounded-full bg-orange-500 ring-2 ring-orange-500/20"></span>
                                Wisata &le; <span class="radius-legend-val">{{ $radius }}</span> km (<strong id="count-wisata">{{ $wisatasList->count() }}</strong>)
                            </span>
                        </div>
                    </div>

                    <!-- Map Container & Basemap Switcher (Street vs Satellite POV) -->
                    <div class="relative w-full h-[410px] sm:h-[460px] rounded-2xl overflow-hidden border border-surface-container-highest shadow-inner bg-surface-container">
                        <div id="event-gis-map" class="w-full h-full z-0"></div>

                        <!-- Switcher POV Peta Jalan / Satelit -->
                        <div class="absolute top-3.5 right-3.5 z-[400] inline-flex p-1 rounded-xl shadow-lg border border-black/10 bg-white/95 backdrop-blur-md">
                            <button type="button" id="layer-street"
                                    class="px-3 py-1.5 rounded-lg text-[11px] font-bold bg-primary text-on-primary shadow-2xs transition-all cursor-pointer">
                                Peta Jalan
                            </button>
                            <button type="button" id="layer-satellite"
                                    class="px-3 py-1.5 rounded-lg text-[11px] font-bold text-on-surface-variant hover:text-on-surface hover:bg-black/5 transition-all cursor-pointer">
                                Satelit
                            </button>
                        </div>

                        <!-- Legenda Warna Kepadatan Jalan & Heatmap -->
                        <div class="absolute bottom-3.5 left-3.5 z-[400] px-3.5 py-2 rounded-xl bg-white/95 backdrop-blur-md border border-black/10 shadow-md flex flex-wrap items-center gap-3 text-[11px] font-bold text-gray-800">
                            <span class="text-gray-500 uppercase text-[10px] tracking-wider">Kepadatan Padang:</span>
                            <span class="inline-flex items-center gap-1.5">
                                <span class="w-3.5 h-1.5 rounded-full bg-green-600"></span> Lancar
                            </span>
                            <span class="inline-flex items-center gap-1.5">
                                <span class="w-3.5 h-1.5 rounded-full bg-amber-500"></span> Padat Merayap
                            </span>
                            <span class="inline-flex items-center gap-1.5">
                                <span class="w-3.5 h-1.5 rounded-full bg-red-600"></span> Macet / Hotspot
                            </span>
                        </div>
                    </div>

                    <!-- Banner Informasi Rute & Peringatan Kemacetan Realtime -->
                    <div id="route-info-banner" class="hidden p-4 sm:p-5 rounded-2xl bg-blue-50/95 border border-blue-200 space-y-3 shadow-2xs transition-all">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                            <div class="flex items-start sm:items-center gap-3 text-xs sm:text-sm text-blue-950">
                                <div id="route-icon-box" class="w-10 h-10 rounded-xl bg-blue-600 text-white flex items-center justify-center shrink-0">
                                    <span class="material-symbols-outlined text-[20px]">directions_car</span>
                                </div>
                                <div class="space-y-1">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span id="route-traffic-pill" class="px-2.5 py-0.5 rounded-full bg-emerald-600 text-white text-[10px] font-extrabold uppercase tracking-wider">
                                            Arus Lancar
                                        </span>
                                        <span id="route-speed-meta" class="text-[11px] font-bold text-gray-600"></span>
                                    </div>
                                    <p id="route-info-text" class="leading-snug">Menghitung rute perjalanan...</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-2 shrink-0">
                                <a id="btn-open-gmaps" href="#" target="_blank" rel="noopener noreferrer"
                                   class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold shadow-2xs transition">
                                    <span>Buka Google Maps</span>
                                    <span class="material-symbols-outlined text-[14px]">open_in_new</span>
                                </a>
                                <button type="button" id="btn-clear-route"
                                        class="px-3.5 py-2 rounded-xl bg-white hover:bg-gray-50 text-gray-700 border border-gray-200 text-xs font-bold transition cursor-pointer">
                                    Tutup Rute
                                </button>
                            </div>
                        </div>

                        <!-- Peringatan Khusus Apabila Jalanan Padat / Macet -->
                        <div id="route-congestion-alert" class="hidden p-3.5 rounded-xl bg-white/90 border border-amber-300 flex items-start gap-2.5 text-xs text-gray-800">
                            <span id="route-congestion-icon" class="material-symbols-outlined text-amber-600 text-[19px] shrink-0 mt-0.5">warning</span>
                            <div class="space-y-0.5">
                                <p id="route-congestion-title" class="font-extrabold text-amber-900">Peringatan Kepadatan Lalu Lintas</p>
                                <p id="route-congestion-advice" class="text-gray-700 leading-relaxed"></p>
                            </div>
                        </div>
                    </div>

                    <!-- Pesan Kosong -->
                    <div id="nearby-empty-alert" class="hidden p-4 rounded-2xl bg-amber-50 border border-amber-200 flex items-center gap-3 text-xs sm:text-sm text-amber-950">
                        <span class="material-symbols-outlined text-amber-600 text-[20px]">error</span>
                        <span>
                            Catatan: Tidak ada kuliner dan wisata terdekat dalam jarak <strong class="radius-legend-val">{{ $radius }}</strong> km dari lokasi event ini. Coba perbesar filter radius di atas.
                        </span>
                    </div>

                    <!-- Daftar Kartu Kuliner & Wisata Terdekat -->
                    <div id="nearby-cards-wrapper" class="grid grid-cols-1 md:grid-cols-2 gap-6 pt-1">
                        <div id="kuliner-list-box" class="space-y-3 {{ $kulinersList->isEmpty() ? 'hidden' : '' }}">
                            <div class="flex items-center justify-between">
                                <h3 class="font-title-md text-sm font-extrabold text-on-surface flex items-center gap-2">
                                    <span class="w-2.5 h-2.5 rounded-full bg-green-600 ring-2 ring-green-600/20"></span>
                                    <span>Kuliner Terdekat</span>
                                </h3>
                                <span class="px-2.5 py-0.5 rounded-full bg-green-100 text-green-800 text-[11px] font-bold">
                                    <span id="box-count-kuliner">{{ $kulinersList->count() }}</span> lokasi
                                </span>
                            </div>
                            <ul id="ul-kuliner-list" class="space-y-2.5">
                                @foreach($kulinersList as $kul)
                                    <li class="p-3.5 rounded-2xl bg-surface-container-low/80 hover:bg-surface-container-low border border-surface-container-highest/50 hover:border-green-600/30 flex items-center justify-between gap-3 transition-all">
                                        <div class="flex items-center gap-3 min-w-0"><img src="{{ $kul->foto ?? asset('images/seed/site-kuliner.jpg') }}" alt="" class="h-14 w-16 shrink-0 rounded-xl object-cover" loading="lazy"><div class="min-w-0">
                                            <a href="{{ $kul->url ?? '#' }}" class="block text-sm font-bold text-on-surface truncate hover:text-primary">{{ $kul->name }}</a>
                                            <p class="text-xs text-on-surface-variant truncate mt-0.5">{{ $kul->address }}</p>
                                            @if(!is_null($kul->distance))
                                                <span class="inline-flex items-center gap-1 mt-1.5 px-2 py-0.5 rounded-md bg-green-600/10 text-[11px] font-bold text-green-700">
                                                    &plusmn; {{ $kul->distance }} km
                                                </span>
                                            @endif
                                        </div></div>
                                        @if(!is_null($kul->lat) && !is_null($kul->lng))
                                            <button type="button"
                                                    onclick="window.focusAndRouteTo({{ $kul->lat }}, {{ $kul->lng }}, '{{ addslashes($kul->name) }}')"
                                                    class="px-3 py-2 rounded-xl bg-green-600 hover:bg-green-700 text-white text-xs font-bold shadow-2xs shrink-0 transition cursor-pointer">
                                                Rute
                                            </button>
                                        @endif
                                    </li>
                                @endforeach
                            </ul>
                        </div>

                        <div id="wisata-list-box" class="space-y-3 {{ $wisatasList->isEmpty() ? 'hidden' : '' }}">
                            <div class="flex items-center justify-between">
                                <h3 class="font-title-md text-sm font-extrabold text-on-surface flex items-center gap-2">
                                    <span class="w-2.5 h-2.5 rounded-full bg-orange-500 ring-2 ring-orange-500/20"></span>
                                    <span>Wisata Terdekat</span>
                                </h3>
                                <span class="px-2.5 py-0.5 rounded-full bg-orange-100 text-orange-800 text-[11px] font-bold">
                                    <span id="box-count-wisata">{{ $wisatasList->count() }}</span> lokasi
                                </span>
                            </div>
                            <ul id="ul-wisata-list" class="space-y-2.5">
                                @foreach($wisatasList as $wis)
                                    <li class="p-3.5 rounded-2xl bg-surface-container-low/80 hover:bg-surface-container-low border border-surface-container-highest/50 hover:border-orange-500/30 flex items-center justify-between gap-3 transition-all">
                                        <div class="flex items-center gap-3 min-w-0"><img src="{{ $wis->foto ?? asset('images/seed/site-kuliner.jpg') }}" alt="" class="h-14 w-16 shrink-0 rounded-xl object-cover" loading="lazy"><div class="min-w-0">
                                            <a href="{{ $wis->url ?? '#' }}" class="block text-sm font-bold text-on-surface truncate hover:text-primary">{{ $wis->name }}</a>
                                            <p class="text-xs text-on-surface-variant truncate mt-0.5">{{ $wis->address }}</p>
                                            @if(!is_null($wis->distance))
                                                <span class="inline-flex items-center gap-1 mt-1.5 px-2 py-0.5 rounded-md bg-orange-500/10 text-[11px] font-bold text-orange-700">
                                                    &plusmn; {{ $wis->distance }} km
                                                </span>
                                            @endif
                                        </div></div>
                                        @if(!is_null($wis->lat) && !is_null($wis->lng))
                                            <button type="button"
                                                    onclick="window.focusAndRouteTo({{ $wis->lat }}, {{ $wis->lng }}, '{{ addslashes($wis->name) }}')"
                                                    class="px-3 py-2 rounded-xl bg-orange-500 hover:bg-orange-600 text-white text-xs font-bold shadow-2xs shrink-0 transition cursor-pointer">
                                                Rute
                                            </button>
                                        @endif
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </section>

                <!-- Ulasan & Rating Peserta Event (W-08) -->
                <section id="ulasan-event" class="rounded-3xl bg-surface-container-lowest p-6 sm:p-9 border border-surface-container-highest/60 shadow-sm space-y-6">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-surface-container">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center shrink-0">
                                <span class="material-symbols-outlined text-[22px]">star</span>
                            </div>
                            <div>
                                <span class="text-[11px] font-bold uppercase tracking-widest text-amber-700">Penilaian Peserta</span>
                                <h2 class="font-headline-sm text-xl sm:text-2xl text-on-surface font-extrabold tracking-tight">
                                    Rating &amp; Ulasan Event
                                </h2>
                            </div>
                        </div>

                        @if(Route::has('ulasan.create'))
                            <a href="{{ route('ulasan.create', ['tipe' => 'event', 'slug' => $event->slug]) }}"
                               class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-primary hover:bg-primary-container text-on-primary text-xs sm:text-sm font-bold shadow-sm transition shrink-0">
                                <span class="material-symbols-outlined text-[18px]">rate_review</span>
                                <span>Beri Ulasan</span>
                            </a>
                        @endif
                    </div>

                    @if(session('sukses') || session('success'))
                        <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-900 text-sm font-semibold">
                            {{ session('sukses') ?? session('success') }}
                        </div>
                    @endif

                    <!-- Ringkasan Rata-Rata Rating -->
                    <div class="p-5 rounded-2xl bg-surface-container-low/80 border border-surface-container-highest/50 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div class="flex items-center gap-4">
                            <div class="text-center">
                                <p class="text-3xl sm:text-4xl font-extrabold text-on-surface">
                                    {{ number_format($avgRating ?? 0, 1) }}
                                </p>
                                <p class="text-[11px] text-on-surface-variant font-semibold">dari 5.0</p>
                            </div>
                            <div class="space-y-1">
                                <div class="flex items-center gap-0.5">
                                    @for($s = 1; $s <= 5; $s++)
                                        <span class="material-symbols-outlined text-[20px] {{ ($avgRating ?? 0) >= ($s - 0.3) ? 'text-amber-500' : 'text-outline-variant' }}">star</span>
                                    @endfor
                                </div>
                                <p class="text-xs text-on-surface-variant font-medium">
                                    Berdasarkan <strong class="text-on-surface">{{ $reviewCount ?? 0 }}</strong> ulasan terverifikasi tiket
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Daftar Ulasan -->
                    @if(isset($ulasans) && $ulasans->count() > 0)
                        <div class="space-y-4">
                            @foreach($ulasans as $ulasan)
                                <article class="p-5 rounded-2xl bg-surface-container-low/60 border border-surface-container-highest/50 space-y-2.5">
                                    <div class="flex flex-wrap items-center justify-between gap-2">
                                        <div class="flex items-center gap-2.5">
                                            <div class="w-9 h-9 rounded-full bg-primary/10 text-primary font-bold text-sm flex items-center justify-center shrink-0">
                                                {{ strtoupper(substr($ulasan->reviewer_name ?? ($ulasan->user->name ?? 'P'), 0, 1)) }}
                                            </div>
                                            <div>
                                                <p class="text-sm font-bold text-on-surface">
                                                    {{ $ulasan->reviewer_name ?? ($ulasan->user->name ?? 'Peserta Event') }}
                                                </p>
                                                <p class="text-[11px] text-on-surface-variant">
                                                    {{ $ulasan->created_at ? $ulasan->created_at->translatedFormat('d M Y, H:i') : '-' }}
                                                </p>
                                            </div>
                                        </div>

                                        <div class="inline-flex items-center gap-0.5 px-2.5 py-1 rounded-full bg-amber-50 border border-amber-200">
                                            @for($b = 1; $b <= 5; $b++)
                                                <span class="material-symbols-outlined text-[15px] {{ $ulasan->rating >= $b ? 'text-amber-500' : 'text-outline-variant' }}">star</span>
                                            @endfor
                                            <span class="ml-1 text-xs font-extrabold text-amber-800">{{ $ulasan->rating }}/5</span>
                                        </div>
                                    </div>

                                    @if(!empty($ulasan->judul))
                                        <h3 class="text-sm font-bold text-on-surface">{{ $ulasan->judul }}</h3>
                                    @endif

                                    <p class="text-sm text-on-surface-variant leading-relaxed whitespace-pre-line">{{ $ulasan->isi }}</p>
                                </article>
                            @endforeach
                        </div>
                    @else
                        <div class="p-6 rounded-2xl bg-surface-container-low/50 border border-dashed border-surface-container-highest text-center">
                            <p class="text-sm text-on-surface-variant">
                                Belum ada ulasan untuk event ini. Jadilah peserta pertama yang memberikan ulasan!
                            </p>
                        </div>
                    @endif
                </section>
            </div>

            <!-- =================================================================
                 KOLOM KANAN (4 KOLOM): TIKET, CUACA, SIMULASI BIAYA & MOBILITAS
                 ================================================================= -->
            <aside class="lg:col-span-4 space-y-6">

                <!-- 1. Kartu Tiket & Kuota + Info Promo + Simpan Kalender / Bagikan -->
                <div class="rounded-3xl bg-surface-container-lowest overflow-hidden shadow-[0_14px_35px_-15px_rgba(0,0,0,0.12)] border border-surface-container-highest/70">
                    <div class="p-6 bg-gradient-to-br from-primary to-primary/90 text-on-primary">
                        <div class="flex items-center justify-between gap-2">
                            <div class="flex items-center gap-2">
                                <span class="material-symbols-outlined text-[21px]">confirmation_number</span>
                                <h2 class="font-headline-sm text-lg font-extrabold tracking-tight">Tiket &amp; Kuota</h2>
                            </div>
                            <span class="px-2.5 py-0.5 rounded-full bg-white/15 backdrop-blur-xs text-[11px] font-bold tracking-wide">
                                E-Tiket QR
                            </span>
                        </div>
                        <p class="text-xs text-on-primary/80 mt-1.5">
                            Pilih kategori tiket resmi dan dapatkan kode QR instan.
                        </p>
                    </div>

                    <div class="p-6">
                        @if($isFinished)
                            <div class="p-4 rounded-2xl bg-surface-container-low border border-surface-container-highest text-on-surface space-y-1.5">
                                <p class="font-bold text-sm">Pemesanan Tiket Ditutup</p>
                                <p class="text-xs text-on-surface-variant leading-relaxed">
                                    Event ini telah selesai dilaksanakan pada tanggal {{ $endDate ? $endDate->translatedFormat('d F Y') : '-' }}, sehingga pembelian tiket tidak lagi tersedia.
                                </p>
                            </div>
                        @else
                            @if($event->ticketTypes && $event->ticketTypes->count() > 0)
                                <div class="space-y-2.5 mb-5">
                                    @foreach($event->ticketTypes as $ticket)
                                        @php
                                            $sisaKuota = !is_null($ticket->quota)
                                                ? max(0, (int) $ticket->quota - (int) ($ticket->sold_count ?? 0))
                                                : null;
                                        @endphp
                                        <div class="p-3.5 rounded-2xl bg-surface-container-low/80 border border-surface-container-highest/60 flex items-center justify-between gap-3">
                                            <div class="min-w-0">
                                                <p class="font-bold text-sm text-on-surface truncate">{{ $ticket->name }}</p>
                                                @if(!empty($ticket->description))
                                                    <p class="text-[11px] text-on-surface-variant line-clamp-1 mt-0.5">{{ $ticket->description }}</p>
                                                @endif
                                                @if(!is_null($sisaKuota))
                                                    <p class="text-xs text-on-surface-variant mt-0.5">
                                                        Kuota tersisa: <strong class="{{ $sisaKuota > 0 ? 'text-on-surface' : 'text-red-600' }}">{{ $sisaKuota }}</strong>
                                                    </p>
                                                @endif
                                            </div>
                                            <span class="font-extrabold text-sm text-primary bg-primary-fixed/60 px-3 py-1 rounded-xl shrink-0">
                                                @if($ticket->price > 0)
                                                    Rp {{ number_format($ticket->price, 0, ',', '.') }}
                                                @else
                                                    Gratis
                                                @endif
                                            </span>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <p class="text-sm text-on-surface-variant mb-5 leading-relaxed">
                                    Tiket / registrasi kehadiran tersedia untuk agenda ini.
                                </p>
                            @endif

                            {{-- Info Promo Event & Petunjuk Input Voucher dari Detail Usaha --}}
                            @if($generalEventPromos->isNotEmpty() || $kulinerPartnersList->isNotEmpty())
                                <div class="mb-5 p-3.5 rounded-2xl bg-amber-50/90 border border-amber-200 space-y-2.5">
                                    <div class="flex items-center gap-1.5 text-amber-900">
                                        <span class="material-symbols-outlined text-[17px]">sell</span>
                                        <span class="text-xs font-extrabold uppercase tracking-wider">Info Promo Pembayaran</span>
                                    </div>

                                    @if($generalEventPromos->isNotEmpty())
                                        <ul class="space-y-1.5 text-xs">
                                            @foreach($generalEventPromos as $gPromo)
                                                <li class="flex items-center justify-between gap-2 bg-white/90 px-2.5 py-2 rounded-xl border border-amber-200/80">
                                                    <div class="min-w-0">
                                                        <p class="font-bold text-on-surface truncate">{{ $gPromo->name }}</p>
                                                        <p class="text-[11px] text-on-surface-variant">
                                                            @if($gPromo->discount_type === 'percent')
                                                                Diskon {{ (int) $gPromo->discount_value }}%
                                                            @else
                                                                Potongan Rp {{ number_format($gPromo->discount_value, 0, ',', '.') }}
                                                            @endif
                                                            @if($gPromo->min_purchase > 0)
                                                                &bull; Min. Rp {{ number_format($gPromo->min_purchase, 0, ',', '.') }}
                                                            @endif
                                                        </p>
                                                    </div>
                                                    <button type="button"
                                                            onclick="navigator.clipboard.writeText('{{ $gPromo->code }}'); this.textContent='Disalin!';"
                                                            class="px-2.5 py-1 rounded-lg bg-amber-600 hover:bg-amber-700 text-white font-extrabold text-[11px] shrink-0 cursor-pointer transition">
                                                        {{ $gPromo->code }}
                                                    </button>
                                                </li>
                                            @endforeach
                                        </ul>
                                    @endif

                                    @if($kulinerPartnersList->isNotEmpty())
                                        <p class="text-[11px] text-amber-950 leading-relaxed">
                                            Punya kode voucher dari <strong>Detail Usaha Kuliner</strong>? Masukkan kode tersebut pada kolom promo di tahap pembayaran (Step 2).
                                        </p>
                                    @endif
                                </div>
                            @endif

                            @if(Route::has('checkout.step1'))
                                <a href="{{ route('checkout.step1', $event->slug) }}"
                                   class="w-full py-3.5 px-5 rounded-2xl bg-primary hover:brightness-105 text-on-primary font-label-lg font-extrabold flex items-center justify-center gap-2 shadow-md shadow-primary/20 transition-all">
                                    <span class="material-symbols-outlined text-[20px]">shopping_cart_checkout</span>
                                    <span>Beli / Pesan Tiket</span>
                                </a>
                            @endif
                        @endif

                        <!-- Tombol Tambah ke Google Calendar & Salin Tautan -->
                        <div class="grid grid-cols-2 gap-2.5 mt-4 pt-4 border-t border-surface-container">
                            <a href="{{ $googleCalendarUrl }}"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="py-2.5 px-3 rounded-xl bg-surface-container-low hover:bg-surface-container border border-surface-container-highest/50 text-on-surface text-xs font-bold flex items-center justify-center gap-1.5 transition">
                                <span class="material-symbols-outlined text-[16px] text-primary">event_available</span>
                                <span>Google Calendar</span>
                            </a>

                            <button type="button"
                                    id="btn-share-event-url"
                                    class="py-2.5 px-3 rounded-xl bg-surface-container-low hover:bg-surface-container border border-surface-container-highest/50 text-on-surface text-xs font-bold flex items-center justify-center gap-1.5 transition cursor-pointer">
                                <span class="material-symbols-outlined text-[16px] text-secondary">share</span>
                                <span id="share-event-label">Bagikan Link</span>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- 2. Kartu Cuaca Realtime Sekitar Venue (Open-Meteo Live) -->
                <div class="rounded-3xl bg-surface-container-lowest p-6 shadow-sm border border-surface-container-highest/60 space-y-4">
                    <div class="flex items-center justify-between gap-2">
                        <div class="flex items-center gap-2.5">
                            <div class="w-9 h-9 rounded-xl bg-secondary-fixed/80 text-secondary flex items-center justify-center shrink-0">
                                <span class="material-symbols-outlined text-[20px]">partly_cloudy_day</span>
                            </div>
                            <h3 class="font-title-md text-base font-extrabold text-on-surface">Cuaca Lokasi Acara</h3>
                        </div>
                        <span id="venue-weather-badge" class="px-2.5 py-1 rounded-full bg-secondary-fixed text-on-secondary-fixed text-[11px] font-bold">
                            Memuat...
                        </span>
                    </div>

                    <div class="p-4 rounded-2xl bg-gradient-to-br from-surface-container-low to-surface-container-low/50 border border-surface-container-highest/50 flex items-center justify-between gap-3">
                        <div class="flex items-center gap-3.5">
                            <div class="w-12 h-12 rounded-2xl bg-surface-container-lowest text-primary shadow-2xs border border-surface-container-highest/50 flex items-center justify-center shrink-0">
                                <span id="venue-weather-icon" class="material-symbols-outlined text-[26px]">wb_sunny</span>
                            </div>
                            <div>
                                <p id="venue-weather-temp" class="text-2xl font-extrabold text-on-surface tracking-tight">--&deg;C</p>
                                <p id="venue-weather-desc" class="text-xs font-medium text-on-surface-variant">Mendeteksi cuaca venue...</p>
                            </div>
                        </div>
                        <div class="text-right text-[11px] text-on-surface-variant space-y-1">
                            <p>Angin: <strong id="venue-weather-wind" class="text-on-surface">-- km/j</strong></p>
                            <p class="truncate max-w-[115px] font-medium">{{ $event->venue_name ?? 'Kota Padang' }}</p>
                        </div>
                    </div>

                    <p id="venue-weather-tip" class="text-xs text-on-surface-variant leading-relaxed">
                        Pantau kondisi cuaca sekitar venue sebelum berangkat agar perjalanan menuju lokasi acara lebih nyaman.
                    </p>
                </div>

                <!-- 3. Kartu Simulasi Estimasi Biaya Kunjungan -->
                <div class="rounded-3xl bg-surface-container-lowest p-6 shadow-sm border border-surface-container-highest/60 space-y-4">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-xl bg-primary-fixed/80 text-primary flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined text-[20px]">calculate</span>
                        </div>
                        <div>
                            <h3 class="font-title-md text-base font-extrabold text-on-surface">Simulasi Biaya Kunjungan</h3>
                            <p class="text-[11px] text-on-surface-variant">Perkiraan tiket, transportasi &amp; kuliner sekitar</p>
                        </div>
                    </div>

                    <div class="space-y-3 text-xs">
                        @if($event->ticketTypes && $event->ticketTypes->count() > 0)
                            <div>
                                <label for="sim-ticket-select" class="block font-bold text-on-surface-variant mb-1.5">Kategori Tiket</label>
                                <select id="sim-ticket-select"
                                        class="w-full h-10 px-3 rounded-xl bg-surface-container-low border border-surface-container-highest text-on-surface font-bold focus:outline-none">
                                    @foreach($event->ticketTypes as $ticket)
                                        <option value="{{ (float) $ticket->price }}">
                                            {{ $ticket->name }} ({{ $ticket->price > 0 ? 'Rp ' . number_format($ticket->price, 0, ',', '.') : 'Gratis' }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        @endif

                        <div class="flex items-center justify-between gap-2">
                            <label for="sim-visitor-qty" class="font-bold text-on-surface-variant">Jumlah Pengunjung</label>
                            <div class="flex items-center gap-1.5">
                                <input type="number" id="sim-visitor-qty" value="2" min="1" max="25"
                                       class="w-16 h-9 px-2 text-center rounded-xl bg-surface-container-low border border-surface-container-highest font-bold text-on-surface">
                                <span class="text-on-surface-variant font-medium">orang</span>
                            </div>
                        </div>

                        <div class="flex items-center justify-between gap-2">
                            <label for="sim-transport-cost" class="font-bold text-on-surface-variant">Transportasi PP</label>
                            <select id="sim-transport-cost"
                                    class="h-9 px-3 rounded-xl bg-surface-container-low border border-surface-container-highest text-on-surface font-bold max-w-[175px]">
                                <option value="7000">Trans Padang (Rp 7 rb)</option>
                                <option value="25000" selected>Ojek / Taksi Online (Rp 25 rb)</option>
                                <option value="10000">Kendaraan Pribadi (Rp 10 rb)</option>
                            </select>
                        </div>

                        <label class="flex items-center justify-between pt-1 cursor-pointer select-none">
                            <span class="font-bold text-on-surface-variant">Estimasi Kuliner Terdekat</span>
                            <input type="checkbox" id="sim-culinary-check" checked class="w-4 h-4 accent-primary rounded cursor-pointer">
                        </label>
                    </div>

                    <div class="p-4 rounded-2xl bg-gradient-to-r from-primary-fixed/60 to-primary-fixed/30 border border-primary/15 flex items-center justify-between">
                        <div>
                            <p class="text-[11px] text-on-surface-variant font-semibold">Estimasi Total Anggaran</p>
                            <p id="sim-total-result" class="text-xl font-extrabold text-primary tracking-tight mt-0.5">Rp 0</p>
                        </div>
                        <div class="w-10 h-10 rounded-xl bg-surface-container-lowest/90 text-primary flex items-center justify-center shadow-2xs">
                            <span class="material-symbols-outlined text-[22px]">payments</span>
                        </div>
                    </div>
                </div>

                <!-- 4. Kartu Rekomendasi Rute Cepat & Akses Mobilitas -->
                <div class="rounded-3xl bg-surface-container-lowest p-6 shadow-sm border border-surface-container-highest/60 space-y-4">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-xl bg-secondary-fixed/80 text-secondary flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined text-[20px]">directions</span>
                        </div>
                        <div>
                            <h3 class="font-title-md text-base font-extrabold text-on-surface">Akses &amp; Rute Cepat GIS</h3>
                            <p class="text-[11px] text-on-surface-variant">Navigasi jalan raya langsung di peta interaktif</p>
                        </div>
                    </div>

                    <div class="space-y-2.5 text-xs">
                        @if(is_numeric($event->latitude) && is_numeric($event->longitude))
                            <button type="button"
                                    onclick="window.focusAndRouteTo({{ (float) $event->latitude }}, {{ (float) $event->longitude }}, '{{ addslashes($event->title) }}')"
                                    class="w-full p-3.5 rounded-2xl bg-surface-container-low/80 hover:bg-surface-container border border-surface-container-highest/50 flex items-center justify-between gap-2.5 text-left transition cursor-pointer">
                                <div class="min-w-0">
                                    <span class="text-[10px] font-extrabold uppercase tracking-wider text-primary">Lokasi Utama Event</span>
                                    <p class="font-bold text-on-surface truncate mt-0.5">{{ $event->venue_name ?? $event->title }}</p>
                                </div>
                                <span class="px-3 py-1.5 rounded-xl bg-primary text-on-primary font-bold shadow-2xs shrink-0">Rute</span>
                            </button>
                        @endif

                        @if($nearestWisata)
                            <button type="button"
                                    onclick="window.focusAndRouteTo({{ $nearestWisata->lat }}, {{ $nearestWisata->lng }}, '{{ addslashes($nearestWisata->name) }}')"
                                    class="w-full p-3.5 rounded-2xl bg-surface-container-low/80 hover:bg-surface-container border border-surface-container-highest/50 flex items-center justify-between gap-2.5 text-left transition cursor-pointer">
                                <div class="min-w-0">
                                    <span class="text-[10px] font-extrabold uppercase tracking-wider text-orange-600">
                                        Wisata Terdekat {{ !is_null($nearestWisata->distance) ? '(' . $nearestWisata->distance . ' km)' : '' }}
                                    </span>
                                    <p class="font-bold text-on-surface truncate mt-0.5">{{ $nearestWisata->name }}</p>
                                </div>
                                <span class="px-3 py-1.5 rounded-xl bg-orange-500 text-white font-bold shadow-2xs shrink-0">Rute</span>
                            </button>
                        @endif

                        @if($nearestKuliner)
                            <button type="button"
                                    onclick="window.focusAndRouteTo({{ $nearestKuliner->lat }}, {{ $nearestKuliner->lng }}, '{{ addslashes($nearestKuliner->name) }}')"
                                    class="w-full p-3.5 rounded-2xl bg-surface-container-low/80 hover:bg-surface-container border border-surface-container-highest/50 flex items-center justify-between gap-2.5 text-left transition cursor-pointer">
                                <div class="min-w-0">
                                    <span class="text-[10px] font-extrabold uppercase tracking-wider text-green-700">
                                        Kuliner Terdekat {{ !is_null($nearestKuliner->distance) ? '(' . $nearestKuliner->distance . ' km)' : '' }}
                                    </span>
                                    <p class="font-bold text-on-surface truncate mt-0.5">{{ $nearestKuliner->name }}</p>
                                </div>
                                <span class="px-3 py-1.5 rounded-xl bg-green-600 text-white font-bold shadow-2xs shrink-0">Rute</span>
                            </button>
                        @endif
                    </div>

                    <div class="pt-3.5 border-t border-surface-container space-y-2.5 text-xs text-on-surface-variant">
                        <div class="flex items-start gap-2.5">
                            <span class="material-symbols-outlined text-[17px] text-primary mt-0.5">directions_bus</span>
                            <span>Terjangkau layanan angkutan umum <strong>Trans Padang</strong> &amp; transportasi daring.</span>
                        </div>
                        <div class="flex items-start gap-2.5">
                            <span class="material-symbols-outlined text-[17px] text-secondary mt-0.5">local_parking</span>
                            <span>Tersedia kantong parkir resmi di area sekitar lokasi pelaksanaan event.</span>
                        </div>
                    </div>

                    @if(Route::has('laporan.create'))
                        <a href="{{ route('laporan.create') }}"
                           class="w-full py-3 px-4 rounded-2xl bg-secondary-fixed/60 hover:bg-secondary-fixed text-on-secondary-fixed font-bold text-xs flex items-center justify-center gap-1.5 transition">
                            <span class="material-symbols-outlined text-[17px]">campaign</span>
                            <span>Laporkan Kendala Akses / Fasilitas</span>
                        </a>
                    @endif
                </div>

            </aside>

        </div>
    </div>
</div>

<!-- Modal Lightbox Galeri Foto Fullscreen -->
@if($galleryUrls->count() > 0)
<div id="event-lightbox-modal"
     class="fixed inset-0 z-[9999] hidden bg-black/92 backdrop-blur-md flex flex-col justify-between p-4 sm:p-6 select-none"
     role="dialog"
     aria-modal="true">
    <div class="flex items-center justify-between text-white">
        <span id="lightbox-counter" class="text-xs sm:text-sm font-bold px-3.5 py-1.5 rounded-full bg-white/10 border border-white/15">
            1 / {{ $galleryUrls->count() }}
        </span>
        <button type="button"
                id="lightbox-close-btn"
                class="w-10 h-10 rounded-full bg-white/10 hover:bg-white/25 text-white flex items-center justify-center transition cursor-pointer">
            <span class="material-symbols-outlined text-[22px]">close</span>
        </button>
    </div>

    <div class="relative flex-1 flex items-center justify-center my-4 min-h-0">
        @if($galleryUrls->count() > 1)
            <button type="button"
                    id="lightbox-prev-btn"
                    class="absolute left-1 sm:left-4 z-10 w-11 h-11 rounded-full bg-white/15 hover:bg-white/30 text-white flex items-center justify-center transition cursor-pointer">
                <span class="material-symbols-outlined text-[24px]">chevron_left</span>
            </button>
        @endif

        <img id="lightbox-main-img"
             src="{{ $bannerSrc }}"
             onerror="this.onerror=null;this.src='{{ asset('images/placeholder-event.jpg') }}';"
             alt="{{ $event->title }}"
             class="max-h-[76vh] max-w-full rounded-2xl object-contain shadow-2xl">

        @if($galleryUrls->count() > 1)
            <button type="button"
                    id="lightbox-next-btn"
                    class="absolute right-1 sm:right-4 z-10 w-11 h-11 rounded-full bg-white/15 hover:bg-white/30 text-white flex items-center justify-center transition cursor-pointer">
                <span class="material-symbols-outlined text-[24px]">chevron_right</span>
            </button>
        @endif
    </div>

    @if($galleryUrls->count() > 1)
        <div class="flex items-center justify-center gap-2 overflow-x-auto py-1">
            @foreach($galleryUrls as $lIdx => $lUrl)
                <button type="button"
                        onclick="window.openEventLightbox({{ $lIdx }})"
                        data-lightbox-thumb="{{ $lIdx }}"
                        class="lightbox-thumb-btn w-14 h-10 rounded-lg overflow-hidden border-2 transition shrink-0 cursor-pointer {{ $lIdx === 0 ? 'border-secondary opacity-100' : 'border-transparent opacity-55 hover:opacity-90' }}">
                    <img src="{{ $lUrl }}" alt="Thumb {{ $lIdx + 1 }}" class="w-full h-full object-cover">
                </button>
            @endforeach
        </div>
    @endif
</div>
@endif

{{-- Leaflet JS & Plugin Leaflet.heat untuk Spatial Heatmap --}}
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
<script src="https://unpkg.com/leaflet.heat@0.2.0/dist/leaflet-heat.js"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
    // =========================================================================
    // 0. GALERI FOTO HERO & LIGHTBOX FULLSCREEN
    // =========================================================================
    const eventGalleryUrls   = @json($galleryUrls->values());
    const fallbackPlaceholder = @json(asset('images/placeholder-event.jpg'));
    window.currentHeroPhotoIdx = 0;
    let currentLightboxIdx     = 0;

    window.setHeroPhoto = (index) => {
        if (!Array.isArray(eventGalleryUrls) || eventGalleryUrls.length === 0) return;
        const total = eventGalleryUrls.length;
        const safeIdx = ((index % total) + total) % total;
        window.currentHeroPhotoIdx = safeIdx;

        const heroImg     = document.getElementById('hero-main-image');
        const counterEl   = document.getElementById('hero-photo-counter');
        const thumbBtns   = document.querySelectorAll('.hero-thumb-btn');

        if (heroImg) {
            heroImg.src = eventGalleryUrls[safeIdx] || fallbackPlaceholder;
        }
        if (counterEl) {
            counterEl.textContent = `${safeIdx + 1} / ${total} Foto`;
        }
        thumbBtns.forEach((btn, idx) => {
            if (idx === safeIdx) {
                btn.className = 'hero-thumb-btn relative w-16 h-12 sm:w-20 sm:h-14 rounded-xl overflow-hidden border-2 transition-all shrink-0 cursor-pointer border-primary ring-2 ring-primary/25 scale-[1.03]';
            } else {
                btn.className = 'hero-thumb-btn relative w-16 h-12 sm:w-20 sm:h-14 rounded-xl overflow-hidden border-2 transition-all shrink-0 cursor-pointer border-transparent opacity-70 hover:opacity-100';
            }
        });
    };

    const heroPrevBtn = document.getElementById('hero-prev-btn');
    const heroNextBtn = document.getElementById('hero-next-btn');
    if (heroPrevBtn) {
        heroPrevBtn.addEventListener('click', () => window.setHeroPhoto(window.currentHeroPhotoIdx - 1));
    }
    if (heroNextBtn) {
        heroNextBtn.addEventListener('click', () => window.setHeroPhoto(window.currentHeroPhotoIdx + 1));
    }

    const lightboxModal   = document.getElementById('event-lightbox-modal');
    const lightboxMainImg = document.getElementById('lightbox-main-img');
    const lightboxCounter = document.getElementById('lightbox-counter');

    window.openEventLightbox = (index = 0) => {
        if (!lightboxModal || !Array.isArray(eventGalleryUrls) || eventGalleryUrls.length === 0) return;
        const total = eventGalleryUrls.length;
        currentLightboxIdx = ((index % total) + total) % total;

        if (lightboxMainImg) {
            lightboxMainImg.src = eventGalleryUrls[currentLightboxIdx] || fallbackPlaceholder;
        }
        if (lightboxCounter) {
            lightboxCounter.textContent = `${currentLightboxIdx + 1} / ${total}`;
        }
        document.querySelectorAll('.lightbox-thumb-btn').forEach((btn, idx) => {
            btn.className = idx === currentLightboxIdx
                ? 'lightbox-thumb-btn w-14 h-10 rounded-lg overflow-hidden border-2 transition shrink-0 cursor-pointer border-secondary opacity-100'
                : 'lightbox-thumb-btn w-14 h-10 rounded-lg overflow-hidden border-2 transition shrink-0 cursor-pointer border-transparent opacity-55 hover:opacity-90';
        });

        lightboxModal.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    };

    const closeEventLightbox = () => {
        if (!lightboxModal) return;
        lightboxModal.classList.add('hidden');
        document.body.style.overflow = '';
    };

    const lbCloseBtn = document.getElementById('lightbox-close-btn');
    const lbPrevBtn  = document.getElementById('lightbox-prev-btn');
    const lbNextBtn  = document.getElementById('lightbox-next-btn');

    if (lbCloseBtn) lbCloseBtn.addEventListener('click', closeEventLightbox);
    if (lbPrevBtn) lbPrevBtn.addEventListener('click', () => window.openEventLightbox(currentLightboxIdx - 1));
    if (lbNextBtn) lbNextBtn.addEventListener('click', () => window.openEventLightbox(currentLightboxIdx + 1));
    if (lightboxModal) {
        lightboxModal.addEventListener('click', (e) => {
            if (e.target === lightboxModal) closeEventLightbox();
        });
    }
    document.addEventListener('keydown', (e) => {
        if (!lightboxModal || lightboxModal.classList.contains('hidden')) return;
        if (e.key === 'Escape') closeEventLightbox();
        if (e.key === 'ArrowLeft') window.openEventLightbox(currentLightboxIdx - 1);
        if (e.key === 'ArrowRight') window.openEventLightbox(currentLightboxIdx + 1);
    });

    const hasEventCoords     = {{ (is_numeric($event->latitude) && is_numeric($event->longitude)) ? 'true' : 'false' }};
    const eventLat           = {{ is_numeric($event->latitude) ? (float) $event->latitude : -0.9471 }};
    const eventLng           = {{ is_numeric($event->longitude) ? (float) $event->longitude : 100.4172 }};
    const isEventOngoing     = {{ (!$isFinished && $startDay && $endDay && now()->between($startDay, $endDay)) ? 'true' : 'false' }};
    let currentRadiusKm      = {{ (float) $radius }};
    const allKuliners        = @json($kulinersList);
    const allWisatas         = @json($wisatasList);
    const citizenIncidents   = @json($liveTrafficIncidents);
    const activePadangEvents = @json($activePadangEvents);
    const tomtomApiKey       = @json($tomtomApiKey);

    // =========================================================================
    // WIDGET SIDEBAR KANAN: BAGIKAN LINK, CUACA LIVE & SIMULASI BIAYA
    // =========================================================================
    const shareBtn   = document.getElementById('btn-share-event-url');
    const shareLabel = document.getElementById('share-event-label');
    if (shareBtn && shareLabel) {
        shareBtn.addEventListener('click', async () => {
            try {
                await navigator.clipboard.writeText(window.location.href);
                shareLabel.textContent = 'Tautan Tersalin!';
                setTimeout(() => { shareLabel.textContent = 'Bagikan Link'; }, 2000);
            } catch (e) {
                prompt('Salin tautan event ini:', window.location.href);
            }
        });
    }

    // Cuaca Realtime Venue via Open-Meteo API
    fetch(`https://api.open-meteo.com/v1/forecast?latitude=${eventLat}&longitude=${eventLng}&current_weather=true`)
        .then(res => res.json())
        .then(data => {
            if (!data || !data.current_weather) return;
            const cw   = data.current_weather;
            const code = cw.weathercode;

            let desc = 'Cerah Berawan';
            let icon = 'partly_cloudy_day';
            let tip  = 'Cuaca bersahabat untuk menghadiri rangkaian event dan menjelajahi lokasi sekitar.';

            if (code === 0) {
                desc = 'Cerah';
                icon = 'wb_sunny';
            } else if (code >= 51 && code <= 67) {
                desc = 'Hujan Ringan';
                icon = 'rainy';
                tip  = 'Terpantau gerimis di sekitar venue. Disarankan membawa payung lipat atau jas hujan.';
            } else if (code >= 80) {
                desc = 'Hujan Lebat';
                icon = 'thunderstorm';
                tip  = 'Potensi hujan cukup tinggi. Gunakan transportasi tertutup dan datang lebih awal.';
            }

            document.getElementById('venue-weather-temp').innerHTML  = `${Math.round(cw.temperature)}&deg;C`;
            document.getElementById('venue-weather-desc').textContent = desc;
            document.getElementById('venue-weather-icon').textContent = icon;
            document.getElementById('venue-weather-wind').textContent = `${Math.round(cw.windspeed)} km/j`;
            document.getElementById('venue-weather-badge').textContent = 'Live GPS';
            document.getElementById('venue-weather-tip').textContent  = tip;
        })
        .catch(() => {
            document.getElementById('venue-weather-badge').textContent = 'Padang';
            document.getElementById('venue-weather-temp').innerHTML  = '29&deg;C';
            document.getElementById('venue-weather-desc').textContent = 'Cerah Berawan';
        });

    // Kalkulator Simulasi Biaya Kunjungan
    const ticketSelect    = document.getElementById('sim-ticket-select');
    const qtyInput        = document.getElementById('sim-visitor-qty');
    const transportSelect = document.getElementById('sim-transport-cost');
    const culinaryCheck   = document.getElementById('sim-culinary-check');
    const totalOutput     = document.getElementById('sim-total-result');
    const defaultPrice    = {{ (float) $minTicketPrice }};

    const recalculateTripCost = () => {
        if (!qtyInput || !transportSelect || !culinaryCheck || !totalOutput) return;
        const unitPrice  = ticketSelect ? parseFloat(ticketSelect.value || '0') : defaultPrice;
        const qty        = Math.max(1, parseInt(qtyInput.value || '1', 10));
        const transport  = parseInt(transportSelect.value || '0', 10);
        const culinary   = culinaryCheck.checked ? (35000 * qty) : 0;
        const grandTotal = (unitPrice * qty) + transport + culinary;
        totalOutput.textContent = 'Rp ' + grandTotal.toLocaleString('id-ID');
    };

    if (ticketSelect) ticketSelect.addEventListener('change', recalculateTripCost);
    if (qtyInput) qtyInput.addEventListener('input', recalculateTripCost);
    if (transportSelect) transportSelect.addEventListener('change', recalculateTripCost);
    if (culinaryCheck) culinaryCheck.addEventListener('change', recalculateTripCost);
    recalculateTripCost();

    // =========================================================================
    // 1. INISIALISASI PETA & MULTI-BASEMAP (STREET VS SATELLITE POV)
    // =========================================================================
    const streetLayer = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; OpenStreetMap'
    });

    const satelliteLayer = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
        maxZoom: 19,
        attribution: '&copy; Esri World Imagery'
    });

    const liveTrafficTileLayer = tomtomApiKey
        ? L.tileLayer(`https://api.tomtom.com/traffic/map/4/tile/flow/relative0/{z}/{x}/{y}.png?key=${tomtomApiKey}&tileSize=256`, {
            maxZoom: 19,
            opacity: 0.9,
            zIndex: 350,
            attribution: '&copy; TomTom Traffic'
        })
        : null;

    const map = L.map('event-gis-map', {
        center: [eventLat, eventLng],
        zoom: hasEventCoords ? 13 : 12,
        layers: liveTrafficTileLayer ? [streetLayer, liveTrafficTileLayer] : [streetLayer]
    });

    // Switcher Basemap
    const btnStreet = document.getElementById('layer-street');
    const btnSat    = document.getElementById('layer-satellite');

    btnStreet.addEventListener('click', () => {
        map.removeLayer(satelliteLayer);
        map.addLayer(streetLayer);
        btnStreet.className = 'px-3 py-1.5 rounded-lg text-[11px] font-bold bg-primary text-on-primary shadow-2xs transition-all cursor-pointer';
        btnSat.className    = 'px-3 py-1.5 rounded-lg text-[11px] font-bold text-on-surface-variant hover:text-on-surface hover:bg-black/5 transition-all cursor-pointer';
    });

    btnSat.addEventListener('click', () => {
        map.removeLayer(streetLayer);
        map.addLayer(satelliteLayer);
        btnSat.className    = 'px-3 py-1.5 rounded-lg text-[11px] font-bold bg-primary text-on-primary shadow-2xs transition-all cursor-pointer';
        btnStreet.className = 'px-3 py-1.5 rounded-lg text-[11px] font-bold text-on-surface-variant hover:text-on-surface hover:bg-black/5 transition-all cursor-pointer';
    });

    // Helper Haversine Jarak (km)
    const calcDistanceKm = (lat1, lon1, lat2, lon2) => {
        const R    = 6371;
        const dLat = (lat2 - lat1) * Math.PI / 180;
        const dLon = (lon2 - lon1) * Math.PI / 180;
        const a    = Math.sin(dLat / 2) ** 2 +
                     Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) *
                     Math.sin(dLon / 2) ** 2;
        return R * (2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a)));
    };

    // Helper Pin Marker Kustom
    const createColorPin = (bgColor, labelText) => {
        return L.divIcon({
            className: 'custom-gis-pin',
            html: `<div style="background-color:${bgColor};width:28px;height:28px;border-radius:50% 50% 50% 0;transform:rotate(-45deg);border:3px solid #ffffff;box-shadow:0 3px 8px rgba(0,0,0,0.35);display:flex;align-items:center;justify-content:center;"><span style="transform:rotate(45deg);color:#fff;font-size:11px;font-weight:800;">${labelText}</span></div>`,
            iconSize: [28, 28],
            iconAnchor: [14, 28],
            popupAnchor: [0, -26]
        });
    };

    // Layer Groups Dinamis
    const cityTrafficCorridorLayer = L.layerGroup().addTo(map);
    const nearbyMarkersLayer       = L.layerGroup().addTo(map);
    let radiusCircleLayer          = null;
    let routeCasingLayer           = null;
    let routePolylineLayer         = null;
    let heatLayer                  = null;
    let isHeatmapActive            = true;
    let isTrafficOverlayOn         = true;
    let userCoords                 = null;
    let userMarker                 = null;
    let activeRouteTarget          = null;
    const cachedOsrmGeometries     = {};

    // =========================================================================
    // 2. KORIDOR JALAN UTAMA KOTA PADANG & HEATMAP KEMACETAN LANGSUNG DI PETA
    // =========================================================================
    const padangCorridors = [
        {
            id: 'pasar-raya',
            name: 'Koridor Pasar Raya - Jl. Bagindo Aziz Chan',
            baseCongestion: 0.85,
            reason: 'Kawasan pusat perdagangan & terminal angkot Pasar Raya Padang',
            points: [[-0.9532, 100.3596], [-0.9498, 100.3624], [-0.9462, 100.3658], [-0.9428, 100.3694]]
        },
        {
            id: 'sudirman-khatib',
            name: 'Jl. Jend. Sudirman - Jl. Khatib Sulaiman',
            baseCongestion: 0.65,
            reason: 'Jalur protokol perkantoran, pusat kuliner & pemerintahan Kota Padang',
            points: [[-0.9428, 100.3694], [-0.9315, 100.3672], [-0.9178, 100.3636], [-0.9035, 100.3598]]
        },
        {
            id: 'pantai-padang',
            name: 'Jl. Samudera - Kawasan Wisata Pantai Padang',
            baseCongestion: 0.60,
            reason: 'Koridor wisata pesisir & titik kumpul pengunjung sore/akhir pekan',
            points: [[-0.9585, 100.3526], [-0.9465, 100.3534], [-0.9332, 100.3539], [-0.9225, 100.3545]]
        },
        {
            id: 'simpang-haru',
            name: 'Simpang Haru - Jl. Dr. Sutomo - Andalas',
            baseCongestion: 0.78,
            reason: 'Simpul pertemuan arus kendaraan menuju Padang Timur & kampus',
            points: [[-0.9462, 100.3658], [-0.9445, 100.3768], [-0.9412, 100.3885], [-0.9385, 100.3992]]
        },
        {
            id: 'veteran-rasuna',
            name: 'Jl. Veteran - Jl. H.R. Rasuna Said',
            baseCongestion: 0.52,
            reason: 'Akses penghubung Padang Barat & pusat perbelanjaan',
            points: [[-0.9428, 100.3694], [-0.9355, 100.3618], [-0.9278, 100.3585], [-0.9178, 100.3636]]
        },
        {
            id: 'hamka-airtawar',
            name: 'Jl. Prof. Dr. Hamka - Air Tawar - Tabing',
            baseCongestion: 0.68,
            reason: 'Koridor utama akses utara Kota Padang & kawasan pendidikan',
            points: [[-0.9035, 100.3598], [-0.8920, 100.3565], [-0.8785, 100.3532], [-0.8645, 100.3502]]
        },
        {
            id: 'bypass-lubeg',
            name: 'Jl. Bypass Padang - Lubuk Begalung',
            baseCongestion: 0.42,
            reason: 'Jalur arteri lintas timur Kota Padang',
            points: [[-0.9645, 100.3965], [-0.9482, 100.4025], [-0.9295, 100.4068], [-0.9110, 100.4055]]
        }
    ];

    const fetchCorridorRoadGeometry = async (corridor) => {
        if (cachedOsrmGeometries[corridor.id]) {
            return cachedOsrmGeometries[corridor.id];
        }
        try {
            const coordStr = corridor.points.map(p => `${p[1]},${p[0]}`).join(';');
            const url      = `https://router.project-osrm.org/route/v1/driving/${coordStr}?overview=full&geometries=geojson`;
            const res      = await fetch(url);
            const data     = await res.json();
            if (data.code === 'Ok' && data.routes && data.routes[0]) {
                const roadCoords = data.routes[0].geometry.coordinates.map(c => [c[1], c[0]]);
                cachedOsrmGeometries[corridor.id] = roadCoords;
                return roadCoords;
            }
        } catch (e) {
            // Fallback ke titik koordinat koridor
        }
        cachedOsrmGeometries[corridor.id] = corridor.points;
        return corridor.points;
    };

    const renderCitywidePadangTrafficAndHeatmap = async () => {
        const spinEl  = document.getElementById('refresh-traffic-spin');
        const box     = document.getElementById('live-traffic-corridor-box');
        const iconBox = document.getElementById('corridor-traffic-icon-box');
        const iconEl  = document.getElementById('corridor-traffic-icon');
        const badge   = document.getElementById('corridor-traffic-badge');
        const updated = document.getElementById('corridor-traffic-updated');
        const summary = document.getElementById('corridor-traffic-summary');

        if (spinEl) spinEl.classList.add('animate-spin');

        cityTrafficCorridorLayer.clearLayers();

        const now       = new Date();
        const nowTime   = now.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' });
        const hour      = now.getHours();
        const isWeekend = (now.getDay() === 0 || now.getDay() === 6);
        const isPeak    = (hour >= 7 && hour <= 9) || (hour >= 12 && hour <= 13) || (hour >= 16 && hour <= 19);
        const isEvening = (hour >= 16 && hour <= 21);

        const cityHeatPoints = [];
        let macetCount       = 0;
        let padatCount       = 0;
        let hottestCorridor  = null;

        for (const corridor of padangCorridors) {
            const roadLatLngs = await fetchCorridorRoadGeometry(corridor);

            let score = corridor.baseCongestion;
            if (isPeak) score += 0.16;
            if (isWeekend && corridor.id === 'pantai-padang' && isEvening) score += 0.25;
            if (isWeekend && corridor.id === 'pasar-raya') score += 0.12;

            const corridorReports = (citizenIncidents || []).filter(inc =>
                corridor.points.some(pt => calcDistanceKm(pt[0], pt[1], inc.lat, inc.lng) <= 1.2)
            );
            if (corridorReports.length > 0) {
                score += corridorReports.some(r => r.severity === 'macet') ? 0.35 : 0.20;
            }

            if (hasEventCoords && isEventOngoing) {
                const nearVenue = corridor.points.some(pt => calcDistanceKm(pt[0], pt[1], eventLat, eventLng) <= 1.5);
                if (nearVenue) score += 0.22;
            }

            let liveSpeedText = '';
            if (tomtomApiKey) {
                try {
                    const midPt  = corridor.points[Math.floor(corridor.points.length / 2)];
                    const ttRes  = await fetch(`https://api.tomtom.com/traffic/services/4/flowSegmentData/relative0/10/json?point=${midPt[0]},${midPt[1]}&key=${tomtomApiKey}`);
                    const ttData = await ttRes.json();
                    if (ttData && ttData.flowSegmentData) {
                        const fsd   = ttData.flowSegmentData;
                        const ratio = fsd.freeFlowSpeed > 0 ? (fsd.currentSpeed / fsd.freeFlowSpeed) : 1;
                        liveSpeedText = ` • Kecepatan aktual ${Math.round(fsd.currentSpeed)} km/jam`;
                        if (fsd.roadClosure || ratio < 0.45) score = 0.92;
                        else if (ratio < 0.75) score = 0.68;
                        else score = 0.32;
                    }
                } catch (e) {
                    // Tetap gunakan skor gabungan
                }
            }

            let level      = 'lancar';
            let lineColor  = '#16a34a';
            let statusText = 'Lancar';
            let pillBg     = '#dcfce7';
            let pillColor  = '#166534';
            let estSpeed   = '38–45 km/jam';

            if (score >= 0.80) {
                level      = 'macet';
                lineColor  = '#dc2626';
                statusText = 'Macet / Padat Tinggi';
                pillBg     = '#fee2e2';
                pillColor  = '#991b1b';
                estSpeed   = '8–14 km/jam';
                macetCount++;
                if (!hottestCorridor) hottestCorridor = corridor.name;
            } else if (score >= 0.56) {
                level      = 'padat';
                lineColor  = '#f59e0b';
                statusText = 'Padat Merayap';
                pillBg     = '#fef3c7';
                pillColor  = '#92400e';
                estSpeed   = '18–26 km/jam';
                padatCount++;
                if (!hottestCorridor) hottestCorridor = corridor.name;
            }

            const popupHtml = `
                <div style="min-width:205px;">
                    <span style="background:${pillBg};color:${pillColor};padding:2px 7px;border-radius:4px;font-size:10px;font-weight:800;text-transform:uppercase;">${statusText}</span><br>
                    <strong style="font-size:13px;display:inline-block;margin-top:4px;">${corridor.name}</strong><br>
                    <small style="color:#4b5563;">Estimasi laju: <strong>${estSpeed}</strong>${liveSpeedText}</small><br>
                    <small style="color:#6b7280;display:block;margin-top:3px;">${corridorReports.length > 0 ? 'Laporan warga: ' + corridorReports[0].title : corridor.reason}</small>
                </div>
            `;

            L.polyline(roadLatLngs, {
                color: '#ffffff',
                weight: level === 'macet' ? 8 : 6,
                opacity: 0.75
            }).addTo(cityTrafficCorridorLayer);

            L.polyline(roadLatLngs, {
                color: lineColor,
                weight: level === 'macet' ? 5.5 : 4,
                opacity: 0.88
            }).bindPopup(popupHtml).addTo(cityTrafficCorridorLayer);

            if (level !== 'lancar') {
                const midIdx   = Math.floor(roadLatLngs.length / 2);
                const midCoord = roadLatLngs[midIdx];
                const badgeIcon = L.divIcon({
                    className: 'traffic-hotspot-icon',
                    html: `<div class="traffic-node-badge" style="background:${lineColor};" title="${corridor.name} (${statusText})">${level === 'macet' ? '!' : '~'}</div>`,
                    iconSize: [24, 24],
                    iconAnchor: [12, 12]
                });
                L.marker(midCoord, { icon: badgeIcon })
                    .bindPopup(popupHtml)
                    .addTo(cityTrafficCorridorLayer);
            }

            const heatWeight = level === 'macet' ? 1.0 : (level === 'padat' ? 0.65 : 0.22);
            roadLatLngs.forEach((pt, idx) => {
                if (idx % 2 === 0) {
                    cityHeatPoints.push([pt[0], pt[1], heatWeight]);
                }
            });
        }

        (citizenIncidents || []).forEach(inc => {
            const isMacet = inc.severity === 'macet';
            const pinBg   = isMacet ? '#dc2626' : '#f59e0b';
            const badgeIcon = L.divIcon({
                className: 'citizen-traffic-pin',
                html: `<div class="traffic-node-badge" style="background:${pinBg};">!</div>`,
                iconSize: [24, 24],
                iconAnchor: [12, 12]
            });

            L.marker([inc.lat, inc.lng], { icon: badgeIcon })
                .bindPopup(`
                    <div style="min-width:190px;">
                        <span style="background:#fee2e2;color:#991b1b;padding:2px 6px;border-radius:4px;font-size:10px;font-weight:bold;">LAPORAN LALU LINTAS WARGA</span><br>
                        <strong style="font-size:13px;">${inc.title}</strong><br>
                        <small style="color:#555;">${inc.desc || 'Terpantau kepadatan lalu lintas di titik ini.'}</small>
                    </div>
                `)
                .addTo(cityTrafficCorridorLayer);

            cityHeatPoints.push([inc.lat, inc.lng, isMacet ? 1.0 : 0.78]);
        });

        (activePadangEvents || []).forEach(ev => {
            cityHeatPoints.push([ev.lat, ev.lng, 0.85]);
        });
        if (hasEventCoords) {
            cityHeatPoints.push([eventLat, eventLng, isEventOngoing ? 0.95 : 0.65]);
        }

        if (heatLayer) {
            map.removeLayer(heatLayer);
        }
        if (typeof L.heatLayer === 'function' && cityHeatPoints.length > 0) {
            heatLayer = L.heatLayer(cityHeatPoints, {
                radius: 30,
                blur: 22,
                maxZoom: 15,
                gradient: {
                    0.25: '#22c55e',
                    0.50: '#facc15',
                    0.75: '#f97316',
                    1.00: '#dc2626'
                }
            });
            if (isHeatmapActive) {
                heatLayer.addTo(map);
            }
        }

        if (macetCount > 0) {
            box.className     = 'p-4 rounded-2xl bg-red-50/90 border border-red-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3 transition-all';
            iconBox.className = 'w-10 h-10 rounded-xl bg-red-600 text-white flex items-center justify-center shrink-0 shadow-2xs';
            iconEl.textContent = 'report';
            badge.className   = 'px-2.5 py-0.5 rounded-full bg-red-600 text-white text-[10px] font-extrabold uppercase tracking-wider';
            badge.textContent = `${macetCount} Titik Macet • ${padatCount} Padat`;
            summary.textContent = `Terpantau kemacetan di ${hottestCorridor} dan ${padatCount} koridor padat merayap di Kota Padang (ditandai garis & heatmap merah di peta).`;
        } else if (padatCount > 0) {
            box.className     = 'p-4 rounded-2xl bg-amber-50/90 border border-amber-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3 transition-all';
            iconBox.className = 'w-10 h-10 rounded-xl bg-amber-500 text-white flex items-center justify-center shrink-0 shadow-2xs';
            iconEl.textContent = 'warning';
            badge.className   = 'px-2.5 py-0.5 rounded-full bg-amber-500 text-white text-[10px] font-extrabold uppercase tracking-wider';
            badge.textContent = `${padatCount} Koridor Padat Merayap`;
            summary.textContent = `Arus kendaraan terpantau padat merayap di ${hottestCorridor} (ditandai jalur oranye pada peta Kota Padang).`;
        } else {
            box.className     = 'p-4 rounded-2xl bg-emerald-50/80 border border-emerald-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3 transition-all';
            iconBox.className = 'w-10 h-10 rounded-xl bg-emerald-600 text-white flex items-center justify-center shrink-0 shadow-2xs';
            iconEl.textContent = 'check_circle';
            badge.className   = 'px-2.5 py-0.5 rounded-full bg-emerald-600 text-white text-[10px] font-extrabold uppercase tracking-wider';
            badge.textContent = 'Padang Terpantau Lancar';
            summary.textContent = 'Seluruh koridor jalan utama Kota Padang saat ini terpantau lancar (ditandai jalur hijau pada peta).';
        }

        updated.textContent = `Update pukul ${nowTime} WIB • Auto-sync 60 detik`;

        setTimeout(() => {
            if (spinEl) spinEl.classList.remove('animate-spin');
        }, 450);
    };

    const btnTraffic = document.getElementById('btn-toggle-traffic');
    if (btnTraffic) {
        btnTraffic.addEventListener('click', () => {
            isTrafficOverlayOn = !isTrafficOverlayOn;
            if (isTrafficOverlayOn) {
                if (liveTrafficTileLayer) liveTrafficTileLayer.addTo(map);
                cityTrafficCorridorLayer.addTo(map);
                btnTraffic.className = 'inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-emerald-600 text-white border border-emerald-600 text-xs font-bold shadow-2xs transition-all cursor-pointer';
            } else {
                if (liveTrafficTileLayer) map.removeLayer(liveTrafficTileLayer);
                map.removeLayer(cityTrafficCorridorLayer);
                btnTraffic.className = 'inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-surface-container-low hover:bg-surface-container text-on-surface-variant border border-surface-container-highest text-xs font-bold shadow-2xs transition-all cursor-pointer';
            }
        });
    }

    const btnHeatmap = document.getElementById('btn-toggle-heatmap');
    if (btnHeatmap) {
        btnHeatmap.addEventListener('click', () => {
            isHeatmapActive = !isHeatmapActive;
            if (isHeatmapActive) {
                if (heatLayer) heatLayer.addTo(map);
                btnHeatmap.className = 'inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-amber-600 text-white border border-amber-600 text-xs font-bold shadow-sm transition-all cursor-pointer';
            } else {
                if (heatLayer) map.removeLayer(heatLayer);
                btnHeatmap.className = 'inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-amber-50/90 hover:bg-amber-100 text-amber-900 border border-amber-200/80 text-xs font-bold shadow-2xs transition-all cursor-pointer';
            }
        });
    }

    const btnOverviewPadang = document.getElementById('btn-overview-padang');
    if (btnOverviewPadang) {
        btnOverviewPadang.addEventListener('click', () => {
            map.setView([-0.9285, 100.3710], 12);
        });
    }

    // 3. Marker Utama Event (Merah)
    if (hasEventCoords) {
        const eventMarker = L.marker([eventLat, eventLng], {
            icon: createColorPin('#dc2626', 'E')
        }).addTo(map);

        eventMarker.bindPopup(`
            <div style="min-width:190px;">
                <span style="background:#fee2e2;color:#991b1b;padding:2px 6px;border-radius:4px;font-size:10px;font-weight:bold;">LOKASI EVENT UTAMA</span><br>
                <strong style="font-size:13px;">{{ e($event->title) }}</strong><br>
                <small style="color:#555;">{{ e($event->venue_name ?? $event->address ?? '') }}</small><br>
                <div style="margin-top:6px;display:flex;gap:6px;">
                    <button type="button" onclick="window.drawSmartRoute(${eventLat}, ${eventLng}, '{{ addslashes($event->title) }}')" style="background:#2563eb;color:#fff;border:none;padding:4px 8px;border-radius:4px;font-size:11px;font-weight:bold;cursor:pointer;">Rute ke Event</button>
                    <a href="https://www.google.com/maps/dir/?api=1&destination=${eventLat},${eventLng}" target="_blank" rel="noopener noreferrer" style="background:#f3f4f6;color:#111;padding:4px 8px;border-radius:4px;font-size:11px;font-weight:bold;text-decoration:none;">GMaps &nearr;</a>
                </div>
            </div>
        `);
    }

    // 4. Fungsi Render Spatial Buffer, Marker Kuliner/Wisata & Daftar Kartu berdasarkan Radius
    const renderSpatialData = (radiusKm) => {
        nearbyMarkersLayer.clearLayers();
        if (radiusCircleLayer) {
            map.removeLayer(radiusCircleLayer);
        }

        if (hasEventCoords) {
            radiusCircleLayer = L.circle([eventLat, eventLng], {
                color: '#dc2626',
                fillColor: '#dc2626',
                fillOpacity: 0.04,
                weight: 1.5,
                dashArray: '6, 6',
                radius: radiusKm * 1000
            }).addTo(map);
        }

        const filteredKuliners = allKuliners.filter(k => k.distance === null || isNaN(parseFloat(k.distance)) || parseFloat(k.distance) <= radiusKm);
        const filteredWisatas  = allWisatas.filter(w => w.distance === null || isNaN(parseFloat(w.distance)) || parseFloat(w.distance) <= radiusKm);
        const boundsPoints = hasEventCoords ? [[eventLat, eventLng]] : [];

        filteredKuliners.forEach(item => {
            if (!item.lat || !item.lng) return;
            const marker = L.marker([item.lat, item.lng], {
                icon: createColorPin('#16a34a', 'K')
            });
            const detailLink = item.url ? `<a href="${item.url}" style="color:#16a34a;font-weight:bold;font-size:11px;text-decoration:none;">Detail &rarr;</a>` : '';
            const safeName   = String(item.name || '').replace(/'/g, "\\'");
            const distLabel  = (item.distance !== null && item.distance !== undefined) ? ` &bull; ${item.distance} km` : '';
            marker.bindPopup(`
                <div style="min-width:185px;">
                    <span style="background:#dcfce7;color:#166534;padding:2px 6px;border-radius:4px;font-size:10px;font-weight:bold;">Kuliner${distLabel}</span><br>
                    <strong style="font-size:13px;">${item.name}</strong><br>
                    <small style="color:#555;">${item.address ?? ''}</small>
                    <div style="margin-top:6px;display:flex;align-items:center;justify-content:space-between;gap:6px;">
                        <button type="button" onclick="window.drawSmartRoute(${item.lat}, ${item.lng}, '${safeName}')" style="background:#16a34a;color:#fff;border:none;padding:3px 8px;border-radius:4px;font-size:11px;font-weight:bold;cursor:pointer;">Tampilkan Rute</button>
                        ${detailLink}
                    </div>
                </div>
            `);
            nearbyMarkersLayer.addLayer(marker);
            boundsPoints.push([item.lat, item.lng]);
        });

        filteredWisatas.forEach(item => {
            if (!item.lat || !item.lng) return;
            const marker = L.marker([item.lat, item.lng], {
                icon: createColorPin('#f97316', 'W')
            });
            const detailLink = item.url ? `<a href="${item.url}" style="color:#ea580c;font-weight:bold;font-size:11px;text-decoration:none;">Detail &rarr;</a>` : '';
            const safeName   = String(item.name || '').replace(/'/g, "\\'");
            const distLabel  = (item.distance !== null && item.distance !== undefined) ? ` &bull; ${item.distance} km` : '';
            marker.bindPopup(`
                <div style="min-width:185px;">
                    <span style="background:#ffedd5;color:#9a3412;padding:2px 6px;border-radius:4px;font-size:10px;font-weight:bold;">Wisata${distLabel}</span><br>
                    <strong style="font-size:13px;">${item.name}</strong><br>
                    <small style="color:#555;">${item.address ?? ''}</small>
                    <div style="margin-top:6px;display:flex;align-items:center;justify-content:space-between;gap:6px;">
                        <button type="button" onclick="window.drawSmartRoute(${item.lat}, ${item.lng}, '${safeName}')" style="background:#f97316;color:#fff;border:none;padding:3px 8px;border-radius:4px;font-size:11px;font-weight:bold;cursor:pointer;">Tampilkan Rute</button>
                        ${detailLink}
                    </div>
                </div>
            `);
            nearbyMarkersLayer.addLayer(marker);
            boundsPoints.push([item.lat, item.lng]);
        });

        document.getElementById('radius-title-label').textContent = radiusKm;
        document.querySelectorAll('.radius-legend-val').forEach(el => el.textContent = radiusKm);
        document.getElementById('count-kuliner').textContent = filteredKuliners.length;
        document.getElementById('count-wisata').textContent  = filteredWisatas.length;
        document.getElementById('box-count-kuliner').textContent = filteredKuliners.length;
        document.getElementById('box-count-wisata').textContent  = filteredWisatas.length;

        const emptyAlert   = document.getElementById('nearby-empty-alert');
        const cardsWrapper = document.getElementById('nearby-cards-wrapper');
        const kulinerBox   = document.getElementById('kuliner-list-box');
        const wisataBox    = document.getElementById('wisata-list-box');

        if (filteredKuliners.length === 0 && filteredWisatas.length === 0) {
            emptyAlert.classList.remove('hidden');
            cardsWrapper.classList.add('hidden');
        } else {
            emptyAlert.classList.add('hidden');
            cardsWrapper.classList.remove('hidden');
            kulinerBox.classList.toggle('hidden', filteredKuliners.length === 0);
            wisataBox.classList.toggle('hidden', filteredWisatas.length === 0);

            document.getElementById('ul-kuliner-list').innerHTML = filteredKuliners.map(k => {
                const safeKName = String(k.name || '').replace(/'/g, "\\'");
                const btnRoute = (k.lat && k.lng)
                    ? `<button type="button" onclick="window.focusAndRouteTo(${k.lat}, ${k.lng}, '${safeKName}')" class="px-3 py-2 rounded-xl bg-green-600 hover:bg-green-700 text-white text-xs font-bold shadow-2xs shrink-0 transition cursor-pointer">Rute</button>`
                    : '';
                return `
                    <li class="p-3.5 rounded-2xl bg-surface-container-low/80 hover:bg-surface-container-low border border-surface-container-highest/50 hover:border-green-600/30 flex items-center justify-between gap-3 transition-all">
                        <div class="min-w-0">
                            <p class="text-sm font-bold text-on-surface truncate">${k.name}</p>
                            <p class="text-xs text-on-surface-variant truncate mt-0.5">${k.address ?? '-'}</p>
                            ${k.distance !== null && k.distance !== undefined ? `<span class="inline-flex items-center gap-1 mt-1.5 px-2 py-0.5 rounded-md bg-green-600/10 text-[11px] font-bold text-green-700">&plusmn; ${k.distance} km</span>` : ''}
                        </div>
                        ${btnRoute}
                    </li>
                `;
            }).join('');

            document.getElementById('ul-wisata-list').innerHTML = filteredWisatas.map(w => {
                const safeWName = String(w.name || '').replace(/'/g, "\\'");
                const btnRoute = (w.lat && w.lng)
                    ? `<button type="button" onclick="window.focusAndRouteTo(${w.lat}, ${w.lng}, '${safeWName}')" class="px-3 py-2 rounded-xl bg-orange-500 hover:bg-orange-600 text-white text-xs font-bold shadow-2xs shrink-0 transition cursor-pointer">Rute</button>`
                    : '';
                return `
                    <li class="p-3.5 rounded-2xl bg-surface-container-low/80 hover:bg-surface-container-low border border-surface-container-highest/50 hover:border-orange-500/30 flex items-center justify-between gap-3 transition-all">
                        <div class="min-w-0">
                            <p class="text-sm font-bold text-on-surface truncate">${w.name}</p>
                            <p class="text-xs text-on-surface-variant truncate mt-0.5">${w.address ?? '-'}</p>
                            ${w.distance !== null && w.distance !== undefined ? `<span class="inline-flex items-center gap-1 mt-1.5 px-2 py-0.5 rounded-md bg-orange-500/10 text-[11px] font-bold text-orange-700">&plusmn; ${w.distance} km</span>` : ''}
                        </div>
                        ${btnRoute}
                    </li>
                `;
            }).join('');
        }

        if (userCoords) boundsPoints.push(userCoords);
        if (boundsPoints.length > 1) {
            map.fitBounds(boundsPoints, { padding: [45, 45] });
        } else if (hasEventCoords) {
            map.setView([eventLat, eventLng], radiusKm <= 2 ? 14 : 13);
        }
    };

    document.getElementById('gis-radius-select').addEventListener('change', (e) => {
        currentRadiusKm = parseFloat(e.target.value);
        renderSpatialData(currentRadiusKm);
    });

    const paintTrafficRoutePolyline = (latLngs, statusLevel, fitView = true) => {
        if (routeCasingLayer) map.removeLayer(routeCasingLayer);
        if (routePolylineLayer) map.removeLayer(routePolylineLayer);

        const colorMap = {
            lancar: '#16a34a',
            padat:  '#f59e0b',
            macet:  '#dc2626'
        };
        const routeColor = colorMap[statusLevel] || '#2563eb';

        routeCasingLayer = L.polyline(latLngs, {
            color: '#ffffff',
            weight: 9,
            opacity: 0.95
        }).addTo(map);

        routePolylineLayer = L.polyline(latLngs, {
            color: routeColor,
            weight: 5.5,
            opacity: 0.98
        }).addTo(map);

        if (fitView) {
            map.fitBounds(routePolylineLayer.getBounds(), { padding: [50, 50] });
        }
    };

    // 5. Smart Mobility Routing (TomTom Real-Time Traffic + OSRM Road Routing + Congestion Alert)
    window.drawSmartRoute = async (destLat, destLng, destName, fitView = true) => {
        activeRouteTarget = { destLat, destLng, destName };

        const originLat   = userCoords ? userCoords[0] : eventLat;
        const originLng   = userCoords ? userCoords[1] : eventLng;
        const originLabel = userCoords ? 'Lokasi Anda' : 'Lokasi Event';

        const banner          = document.getElementById('route-info-banner');
        const infoText        = document.getElementById('route-info-text');
        const gmapsBtn        = document.getElementById('btn-open-gmaps');
        const trafficPill     = document.getElementById('route-traffic-pill');
        const speedMeta       = document.getElementById('route-speed-meta');
        const routeIconBox    = document.getElementById('route-icon-box');
        const congestionBox   = document.getElementById('route-congestion-alert');
        const congestionIcon  = document.getElementById('route-congestion-icon');
        const congestionTitle = document.getElementById('route-congestion-title');
        const congestionAdv   = document.getElementById('route-congestion-advice');

        banner.classList.remove('hidden');
        infoText.textContent = `Menganalisis kondisi lalu lintas & jalur tercepat dari ${originLabel} ke ${destName}...`;
        gmapsBtn.href = `https://www.google.com/maps/dir/?api=1&origin=${originLat},${originLng}&destination=${destLat},${destLng}&travelmode=driving`;

        let latLngs      = [];
        let distKm       = 0;
        let durMin       = 1;
        let delayMin     = 0;
        let avgSpeedKmh  = 35;
        let trafficState = 'lancar';
        let incidentHits = [];

        let usedTomTom = false;
        if (tomtomApiKey) {
            try {
                const ttUrl = `https://api.tomtom.com/routing/1/calculateRoute/${originLat},${originLng}:${destLat},${destLng}/json?key=${tomtomApiKey}&traffic=true&travelMode=car&routeType=fastest&computeTravelTimeFor=all`;
                const res   = await fetch(ttUrl);
                const data  = await res.json();

                if (data && data.routes && data.routes.length > 0) {
                    const rt      = data.routes[0];
                    const summary = rt.summary;
                    distKm        = parseFloat((summary.lengthInMeters / 1000).toFixed(2));
                    durMin        = Math.max(1, Math.round(summary.travelTimeInSeconds / 60));
                    delayMin      = Math.max(0, Math.round((summary.trafficDelayInSeconds || 0) / 60));
                    const freeMin = Math.max(1, Math.round((summary.noTrafficTravelTimeInSeconds || summary.travelTimeInSeconds) / 60));
                    avgSpeedKmh   = durMin > 0 ? Math.round((distKm / (durMin / 60))) : 35;

                    rt.legs.forEach(leg => {
                        leg.points.forEach(pt => latLngs.push([pt.latitude, pt.longitude]));
                    });

                    const delayRatio = delayMin / freeMin;
                    if (delayMin >= 6 || delayRatio >= 0.45 || avgSpeedKmh < 14) {
                        trafficState = 'macet';
                    } else if (delayMin >= 2 || delayRatio >= 0.18 || avgSpeedKmh < 24) {
                        trafficState = 'padat';
                    } else {
                        trafficState = 'lancar';
                    }
                    usedTomTom = true;
                }
            } catch (err) {
                usedTomTom = false;
            }
        }

        if (!usedTomTom) {
            try {
                const osrmUrl  = `https://router.project-osrm.org/route/v1/driving/${originLng},${originLat};${destLng},${destLat}?overview=full&geometries=geojson`;
                const response = await fetch(osrmUrl);
                const data     = await response.json();

                if (data.code === 'Ok' && data.routes && data.routes.length > 0) {
                    const route      = data.routes[0];
                    distKm           = parseFloat((route.distance / 1000).toFixed(2));
                    const baseDurMin = Math.max(1, Math.round(route.duration / 60));
                    latLngs          = route.geometry.coordinates.map(coord => [coord[1], coord[0]]);

                    if (Array.isArray(citizenIncidents) && citizenIncidents.length > 0) {
                        incidentHits = citizenIncidents.filter(inc =>
                            latLngs.some((pt, idx) => idx % 3 === 0 && calcDistanceKm(pt[0], pt[1], inc.lat, inc.lng) <= 0.45)
                        );
                    }

                    const hour       = new Date().getHours();
                    const isPeakHour = (hour >= 7 && hour <= 9) || (hour >= 12 && hour <= 13) || (hour >= 16 && hour <= 19);
                    const hasHeavy   = incidentHits.some(i => i.severity === 'macet');

                    if (hasHeavy) {
                        trafficState = 'macet';
                        delayMin     = Math.max(5, Math.round(baseDurMin * 0.55));
                    } else if (incidentHits.length > 0 || isPeakHour || isEventOngoing) {
                        trafficState = 'padat';
                        delayMin     = Math.max(2, Math.round(baseDurMin * 0.25));
                    } else {
                        trafficState = 'lancar';
                        delayMin     = 0;
                    }

                    durMin      = baseDurMin + delayMin;
                    avgSpeedKmh = durMin > 0 ? Math.max(8, Math.round(distKm / (durMin / 60))) : 35;
                } else {
                    throw new Error('Route not found');
                }
            } catch (err) {
                latLngs     = [[originLat, originLng], [destLat, destLng]];
                distKm      = parseFloat(calcDistanceKm(originLat, originLng, destLat, destLng).toFixed(2));
                durMin      = Math.max(2, Math.round((distKm / 28) * 60));
                avgSpeedKmh = 28;
            }
        }

        paintTrafficRoutePolyline(latLngs, trafficState, fitView);

        const delayLabel      = delayMin > 0 ? ` • Tundaan +${delayMin} mnt` : '';
        speedMeta.textContent = `Rata-rata ${avgSpeedKmh} km/jam${delayLabel}`;
        infoText.innerHTML    = `Rute <strong>${originLabel} &rarr; ${destName}</strong>: Jarak jalan <strong>${distKm.toFixed(2)} km</strong> (&plusmn; <strong>${durMin} menit</strong> berkendara)`;

        if (trafficState === 'macet') {
            banner.className           = 'p-4 sm:p-5 rounded-2xl bg-red-50/95 border border-red-200 space-y-3 shadow-2xs transition-all';
            routeIconBox.className     = 'w-10 h-10 rounded-xl bg-red-600 text-white flex items-center justify-center shrink-0';
            trafficPill.className      = 'px-2.5 py-0.5 rounded-full bg-red-600 text-white text-[10px] font-extrabold uppercase tracking-wider';
            trafficPill.textContent    = 'Macet / Tersendat';

            congestionBox.classList.remove('hidden');
            congestionBox.className    = 'p-3.5 rounded-xl bg-white/95 border border-red-300 flex items-start gap-2.5 text-xs text-gray-800';
            congestionIcon.className   = 'material-symbols-outlined text-red-600 text-[19px] shrink-0 mt-0.5';
            congestionIcon.textContent = 'report';
            congestionTitle.className  = 'font-extrabold text-red-900';
            congestionTitle.textContent = `Peringatan Kemacetan di Jalur Menuju ${destName}`;
            congestionAdv.textContent   = incidentHits.length > 0
                ? `Terdeteksi hambatan "${incidentHits[0].title}" di sepanjang rute (estimasi tundaan +${delayMin} menit). Disarankan berangkat lebih awal atau gunakan Google Maps untuk pengalihan jalur.`
                : `Arus kendaraan terpantau macet (estimasi tundaan +${delayMin} menit). Pertimbangkan berangkat lebih awal atau gunakan layanan Trans Padang.`;
        } else if (trafficState === 'padat') {
            banner.className           = 'p-4 sm:p-5 rounded-2xl bg-amber-50/95 border border-amber-200 space-y-3 shadow-2xs transition-all';
            routeIconBox.className     = 'w-10 h-10 rounded-xl bg-amber-500 text-white flex items-center justify-center shrink-0';
            trafficPill.className      = 'px-2.5 py-0.5 rounded-full bg-amber-500 text-white text-[10px] font-extrabold uppercase tracking-wider';
            trafficPill.textContent    = 'Padat Merayap';

            congestionBox.classList.remove('hidden');
            congestionBox.className    = 'p-3.5 rounded-xl bg-white/95 border border-amber-300 flex items-start gap-2.5 text-xs text-gray-800';
            congestionIcon.className   = 'material-symbols-outlined text-amber-600 text-[19px] shrink-0 mt-0.5';
            congestionIcon.textContent = 'warning';
            congestionTitle.className  = 'font-extrabold text-amber-900';
            congestionTitle.textContent = 'Informasi Kepadatan Lalu Lintas';
            congestionAdv.textContent   = `Volume kendaraan di jalur ini sedang meningkat (estimasi tambahan waktu +${delayMin} menit). Tetap berhati-hati dan siapkan waktu cadangan perjalanan.`;
        } else {
            banner.className        = 'p-4 sm:p-5 rounded-2xl bg-emerald-50/95 border border-emerald-200 space-y-3 shadow-2xs transition-all';
            routeIconBox.className  = 'w-10 h-10 rounded-xl bg-emerald-600 text-white flex items-center justify-center shrink-0';
            trafficPill.className   = 'px-2.5 py-0.5 rounded-full bg-emerald-600 text-white text-[10px] font-extrabold uppercase tracking-wider';
            trafficPill.textContent = 'Arus Lancar';
            congestionBox.classList.add('hidden');
        }
    };

    window.focusAndRouteTo = (lat, lng, name) => {
        document.getElementById('event-gis-map').scrollIntoView({ behavior: 'smooth', block: 'center' });
        window.drawSmartRoute(lat, lng, name, true);
    };

    document.getElementById('btn-clear-route').addEventListener('click', () => {
        activeRouteTarget = null;
        if (routeCasingLayer) map.removeLayer(routeCasingLayer);
        if (routePolylineLayer) map.removeLayer(routePolylineLayer);
        document.getElementById('route-info-banner').classList.add('hidden');
    });

    // 6. Deteksi Lokasi Pengguna (GPS dengan Animasi Pulse)
    const statusText = document.getElementById('user-location-status');
    const locateBtn  = document.getElementById('btn-locate-me');

    const detectUserLocation = (focusToUser = false) => {
        if (!navigator.geolocation) {
            statusText.innerHTML = 'Browser Anda tidak mendukung deteksi lokasi GPS.';
            return;
        }

        statusText.innerHTML = 'Mengambil koordinat titik lokasi Anda saat ini...';

        navigator.geolocation.getCurrentPosition(
            (position) => {
                const uLat = position.coords.latitude;
                const uLng = position.coords.longitude;
                userCoords = [uLat, uLng];

                const pulseIcon = L.divIcon({
                    className: 'user-location-pulse-wrapper',
                    html: '<div class="user-pulse-dot"></div>',
                    iconSize: [18, 18],
                    iconAnchor: [9, 9]
                });

                if (userMarker) {
                    userMarker.setLatLng(userCoords);
                } else {
                    userMarker = L.marker(userCoords, { icon: pulseIcon }).addTo(map);
                }

                userMarker.bindPopup(`
                    <div>
                        <strong style="color:#2563eb;">Posisi Anda Saat Ini</strong><br>
                        <small>Lat: ${uLat.toFixed(5)}, Lng: ${uLng.toFixed(5)}</small>
                    </div>
                `);

                if (focusToUser) {
                    map.setView(userCoords, 15);
                    userMarker.openPopup();
                } else {
                    renderSpatialData(currentRadiusKm);
                }

                if (activeRouteTarget) {
                    window.drawSmartRoute(activeRouteTarget.destLat, activeRouteTarget.destLng, activeRouteTarget.destName, false);
                }

                statusText.innerHTML = `<span class="text-blue-700 font-medium">Posisi GPS aktif (${uLat.toFixed(5)}, ${uLng.toFixed(5)}). Jalur berwarna &amp; heatmap kemacetan Padang langsung ditampilkan di peta.</span>`;
            },
            () => {
                statusText.innerHTML = 'Izin lokasi diblokir browser. Rute dihitung dari titik Lokasi Event. Klik "Lokasi Saya" untuk mengaktifkan GPS.';
            },
            { enableHighAccuracy: true, timeout: 10000 }
        );
    };

    const btnRefreshTraffic = document.getElementById('btn-refresh-traffic');
    if (btnRefreshTraffic) {
        btnRefreshTraffic.addEventListener('click', () => {
            renderCitywidePadangTrafficAndHeatmap();
            if (activeRouteTarget) {
                window.drawSmartRoute(activeRouteTarget.destLat, activeRouteTarget.destLng, activeRouteTarget.destName, false);
            }
        });
    }

    setInterval(() => {
        renderCitywidePadangTrafficAndHeatmap();
        if (activeRouteTarget) {
            window.drawSmartRoute(activeRouteTarget.destLat, activeRouteTarget.destLng, activeRouteTarget.destName, false);
        }
    }, 60000);

    // Jalankan Inisialisasi Awal
    renderSpatialData(currentRadiusKm);
    renderCitywidePadangTrafficAndHeatmap();
    detectUserLocation(false);
    locateBtn.addEventListener('click', () => detectUserLocation(true));
});
</script>
@endsection
