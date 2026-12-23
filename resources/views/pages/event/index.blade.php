@extends('layouts.app')

@section('title', 'Event Budaya & Wisata')

@section('content')

@php
    $searchQuery    = trim((string) request('q', ''));
    $selectedCat    = (string) request('kategori', '');
    $selectedDate   = (string) request('tanggal', '');
    $selectedPrice  = (string) request('harga', 'semua');
    $hasActiveFilter = $searchQuery !== '' || $selectedCat !== '' || $selectedDate !== '' || ($selectedPrice !== '' && $selectedPrice !== 'semua');

    // Daftar kategori fallback jika controller belum mengirim $categories
    $filterCategories = isset($categories) && count($categories) > 0
        ? $categories
        : ['Festival', 'Tari & Musik', 'Pameran & Kuliner', 'Wisata Alam', 'Tradisi & Adat'];
@endphp

<div class="relative w-full overflow-hidden">
    <div class="absolute -top-24 right-0 w-96 h-96 bg-secondary/5 rounded-full blur-3xl pointer-events-none"></div>
    <div class="absolute top-96 left-0 w-80 h-80 bg-primary/5 rounded-full blur-3xl pointer-events-none"></div>

    <div class="max-w-[1280px] mx-auto px-6 lg:px-margin pt-6 pb-16">

        <!-- Breadcrumb -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
            <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-on-surface-variant font-label-md text-label-md">
                <a class="hover:text-primary transition-colors flex items-center gap-1" href="{{ route('home') }}">
                    <span class="material-symbols-outlined text-[16px]">home</span>
                    Beranda
                </a>
                <span class="material-symbols-outlined text-[14px] text-outline-variant">chevron_right</span>
                <span class="text-primary font-bold">Event &amp; Budaya</span>
            </nav>

            @if(Route::has('event.kalender'))
            <a href="{{ route('event.kalender') }}"
               class="inline-flex items-center gap-2 self-start md:self-auto px-4 py-2 rounded-lg bg-surface-container-low hover:bg-surface-container text-primary font-label-md font-bold transition-colors">
                <span class="material-symbols-outlined text-[18px]">calendar_month</span>
                Lihat Kalender Event
            </a>
            @endif
        </div>

        {{-- ==================== PENCARIAN & FILTER (W-01 / W-02) ==================== --}}
        <section class="mb-10 bg-surface-container-lowest rounded-2xl p-5 lg:p-6 shadow-sm border border-surface-container">
            <div class="mb-4">
                <span class="font-label-caps text-label-caps uppercase text-secondary font-bold tracking-wider">
                    Agenda Wisata &amp; Tradisi
                </span>
                <h1 class="font-headline-lg text-headline-lg text-on-surface font-extrabold">
                    Event Budaya Kota Padang
                </h1>
            </div>

            <form action="{{ url()->current() }}" method="GET" class="space-y-4">
                {{-- Bar Pencarian --}}
                <div class="flex flex-col sm:flex-row gap-3">
                    <div class="relative flex-1">
                        <span class="material-symbols-outlined text-[20px] text-on-surface-variant absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none">
                            search
                        </span>
                        <input type="text"
                               name="q"
                               value="{{ $searchQuery }}"
                               placeholder="Cari event, lokasi, atau penyelenggara (mis. Tabuik, Pantai Padang)..."
                               class="w-full pl-11 pr-4 py-2.5 rounded-xl bg-surface-container-low border border-surface-container-high text-on-surface placeholder:text-on-surface-variant/70 focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary text-sm">
                    </div>
                    <button type="submit"
                            class="inline-flex items-center justify-center gap-2 bg-primary hover:bg-primary-container text-on-primary font-label-md font-bold px-6 py-2.5 rounded-xl transition-colors shrink-0">
                        <span>Cari Event</span>
                        <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
                    </button>
                </div>

                {{-- Bar Filter --}}
                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3 pt-2 border-t border-surface-container">
                    <div class="flex flex-wrap items-center gap-3">
                        {{-- Filter Kategori --}}
                        <div class="relative">
                            <select name="kategori"
                                    aria-label="Filter Kategori"
                                    class="pl-3.5 pr-9 py-2 rounded-lg bg-surface-container-low border border-surface-container-high text-on-surface text-sm font-medium focus:outline-none focus:ring-2 focus:ring-primary/30">
                                <option value="">Semua Kategori</option>
                                @foreach($filterCategories as $cat)
                                    @php
                                        $catValue = is_object($cat) ? ($cat->slug ?? $cat->id ?? $cat->name) : $cat;
                                        $catLabel = is_object($cat) ? ($cat->name ?? $cat->title) : $cat;
                                    @endphp
                                    <option value="{{ $catValue }}" {{ (string) $selectedCat === (string) $catValue ? 'selected' : '' }}>
                                        {{ $catLabel }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Filter Tanggal --}}
                        <div class="relative flex items-center">
                            <input type="date"
                                   name="tanggal"
                                   value="{{ $selectedDate }}"
                                   aria-label="Filter Tanggal Event"
                                   class="px-3.5 py-2 rounded-lg bg-surface-container-low border border-surface-container-high text-on-surface text-sm font-medium focus:outline-none focus:ring-2 focus:ring-primary/30">
                        </div>

                        {{-- Filter Harga (Semua / Gratis / Berbayar) --}}
                        <div class="inline-flex items-center p-1 rounded-lg bg-surface-container-low border border-surface-container-high">
                            @foreach(['semua' => 'Semua', 'gratis' => 'Gratis', 'berbayar' => 'Berbayar'] as $priceKey => $priceLabel)
                            <label class="cursor-pointer">
                                <input type="radio"
                                       name="harga"
                                       value="{{ $priceKey }}"
                                       class="peer sr-only"
                                       {{ ($selectedPrice ?: 'semua') === $priceKey ? 'checked' : '' }}>
                                <span class="block px-3 py-1 rounded-md text-xs font-bold transition-colors text-on-surface-variant peer-checked:bg-primary peer-checked:text-on-primary">
                                    {{ $priceLabel }}
                                </span>
                            </label>
                            @endforeach
                        </div>
                    </div>

                    <div class="flex items-center gap-2">
                        @if($hasActiveFilter)
                        <a href="{{ url()->current() }}"
                           class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg bg-surface-container hover:bg-surface-container-high text-on-surface-variant text-xs font-bold transition-colors">
                            <span class="material-symbols-outlined text-[16px]">close</span>
                            Reset
                        </a>
                        @endif

                        <button type="submit"
                                class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-secondary hover:opacity-90 text-on-secondary text-xs font-bold transition-opacity">
                            <span class="material-symbols-outlined text-[16px]">tune</span>
                            Terapkan Filter
                        </button>
                    </div>
                </div>
            </form>
        </section>

        @if(isset($events) && $events->count() > 0)

            {{-- ==================== HIGHLIGHT EVENT (Hanya tampil saat tidak sedang filter/cari) ==================== --}}
            @php
                $highlightItems = (isset($highlights) && $highlights->count() > 0)
                    ? $highlights
                    : $events->take(3);
            @endphp

            @if(! $hasActiveFilter && $highlightItems->count() > 0)
            <section class="mb-12">
                <div class="flex items-center justify-between mb-4">
                    <div class="flex items-center gap-2 text-primary">
                        <span class="material-symbols-outlined text-[20px]">auto_awesome</span>
                        <span class="font-label-caps text-label-caps tracking-widest uppercase font-bold">Highlight Event</span>
                    </div>
                    @if($highlightItems->count() > 1)
                    <span class="font-body-sm text-on-surface-variant flex items-center gap-1">
                        <span class="material-symbols-outlined text-[16px]">schedule</span>
                        Berubah setiap 10 detik
                    </span>
                    @endif
                </div>

                <div id="event-highlight-container" class="relative overflow-hidden rounded-2xl shadow-lg">
                    @foreach($highlightItems as $index => $item)
                    @php
                        $bannerSrc = $item->gambar_url;

                        $startDate  = $item->start_date ? \Carbon\Carbon::parse($item->start_date) : null;
                        $endDate    = $item->end_date ? \Carbon\Carbon::parse($item->end_date) : $startDate;
                        $isFinished = $endDate && now()->gt($endDate->copy()->endOfDay());

                        // Hitung kuota secara fleksibel dari atribut atau relasi ticketTypes
                        $hlRemaining = $item->remaining_quota ?? $item->sisa_kuota ?? null;
                        if ($hlRemaining === null && isset($item->ticketTypes) && $item->ticketTypes->count() > 0) {
                            $hlRemaining = $item->ticketTypes->sum(fn($t) => max(0, (int) ($t->remaining_quota ?? (($t->quota ?? 0) - ($t->sold ?? 0)))));
                        } elseif ($hlRemaining === null && isset($item->quota)) {
                            $hlRemaining = max(0, (int) $item->quota - (int) ($item->sold_count ?? 0));
                        }
                        $hlSoldOut = $hlRemaining !== null && (int) $hlRemaining <= 0;
                        $hlLimited = $hlRemaining !== null && (int) $hlRemaining > 0 && (int) $hlRemaining <= 20;
                    @endphp
                    <div class="event-highlight-slide {{ $index === 0 ? '' : 'hidden' }}" data-index="{{ $index }}">
                        <div class="grid grid-cols-1 lg:grid-cols-2 bg-surface-container-lowest">
                            <div class="relative h-60 lg:h-80 overflow-hidden bg-surface-container">
                                <img class="w-full h-full object-cover {{ ($isFinished || $hlSoldOut) ? 'grayscale opacity-85' : '' }}"
                                     src="{{ $bannerSrc }}"
                                     alt="{{ $item->title }}">
                                <div class="absolute top-4 left-4 flex flex-wrap gap-2">
                                    <span class="{{ $isFinished ? 'bg-gray-800 text-white' : 'bg-secondary text-on-secondary' }} px-3 py-1 rounded-full font-label-caps text-label-caps font-bold">
                                        {{ $isFinished ? 'Selesai' : 'Highlight' }}
                                    </span>

                                    @if(! $isFinished && $hlSoldOut)
                                    <span class="bg-red-700 text-white px-3 py-1 rounded-full font-label-caps text-label-caps font-bold">
                                        Kuota Habis
                                    </span>
                                    @elseif(! $isFinished && $hlLimited)
                                    <span class="bg-amber-600 text-white px-3 py-1 rounded-full font-label-caps text-label-caps font-bold">
                                        Kuota Terbatas • Sisa {{ (int) $hlRemaining }}
                                    </span>
                                    @elseif(! $isFinished && $hlRemaining !== null)
                                    <span class="bg-black/70 text-white px-3 py-1 rounded-full font-label-caps text-label-caps font-bold">
                                        Sisa {{ (int) $hlRemaining }} Tiket
                                    </span>
                                    @endif
                                </div>
                            </div>
                            <div class="p-6 lg:p-8 flex flex-col justify-center">
                                <span class="text-xs font-semibold uppercase tracking-wider text-primary mb-1">
                                    {{ $item->organizer_name ?? 'Dispar Kota Padang' }}
                                </span>
                                <h2 class="font-headline-lg text-headline-lg text-on-surface font-extrabold mb-2">
                                    {{ $item->title }}
                                </h2>

                                @if($isFinished && $endDate)
                                <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg bg-gray-100 text-gray-700 text-xs font-semibold mb-3 w-fit">
                                    <span class="material-symbols-outlined text-[15px]">event_busy</span>
                                    <span>Event telah selesai pada tanggal {{ $endDate->translatedFormat('d M Y') }}</span>
                                </div>
                                @endif

                                <p class="font-body-md text-body-md text-on-surface-variant mb-4 line-clamp-3">
                                    {{ $item->tagline ?: \Illuminate\Support\Str::limit(strip_tags($item->description ?? ''), 150) }}
                                </p>
                                <div class="flex flex-wrap items-center gap-4 text-on-surface-variant font-body-sm mb-5">
                                    @if($startDate)
                                    <span class="flex items-center gap-1">
                                        <span class="material-symbols-outlined text-[16px] text-primary">calendar_month</span>
                                        {{ $startDate->translatedFormat('d M Y') }}
                                        @if($endDate && $endDate->ne($startDate))
                                            - {{ $endDate->translatedFormat('d M Y') }}
                                        @endif
                                    </span>
                                    @endif
                                    <span class="flex items-center gap-1">
                                        <span class="material-symbols-outlined text-[16px] text-primary">pin_drop</span>
                                        {{ $item->venue_name ?? $item->address ?? '-' }}
                                    </span>
                                </div>

                                <div class="flex flex-wrap items-center gap-3">
                                    <a href="{{ route('event.show', $item->slug) }}"
                                       class="inline-flex items-center gap-2 bg-primary hover:bg-primary-container text-on-primary font-label-md font-bold px-5 py-2.5 rounded-lg transition-colors">
                                        Lihat Detail
                                        <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
                                    </a>

                                    {{-- Tombol Beli hanya tampil jika event belum selesai & kuota masih ada --}}
                                    @if(! $isFinished && ! $hlSoldOut && Route::has('checkout.step1'))
                                    <a href="{{ route('checkout.step1', $item->slug) }}"
                                       class="inline-flex items-center gap-2 bg-secondary hover:opacity-90 text-on-secondary font-label-md font-bold px-5 py-2.5 rounded-lg transition-colors">
                                        <span class="material-symbols-outlined text-[18px]">confirmation_number</span>
                                        Beli Tiket
                                    </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>

                @if($highlightItems->count() > 1)
                <div class="flex justify-center gap-2 mt-4" id="event-highlight-dots">
                    @foreach($highlightItems as $index => $item)
                    <button type="button"
                            class="event-highlight-dot h-2.5 rounded-full transition-all {{ $index === 0 ? 'bg-primary w-6' : 'bg-surface-container-high w-2.5' }}"
                            data-index="{{ $index }}"></button>
                    @endforeach
                </div>
                @endif
            </section>
            @endif

            {{-- ==================== DAFTAR SEMUA EVENT ==================== --}}
            <section>
                <div class="flex flex-col sm:flex-row sm:items-end justify-between mb-6 gap-2">
                    <div>
                        <span class="font-label-caps text-label-caps uppercase text-secondary font-bold tracking-wider">
                            {{ $hasActiveFilter ? 'Hasil Pencarian & Filter' : 'Agenda Wisata Sumatera Barat' }}
                        </span>
                        <h2 class="font-headline-lg text-headline-lg text-on-surface font-bold">
                            {{ $hasActiveFilter ? 'Event yang Ditemukan' : 'Semua Event Budaya & Wisata' }}
                        </h2>
                    </div>
                    <p class="font-body-sm text-on-surface-variant">
                        Menampilkan {{ method_exists($events, 'total') ? $events->total() : $events->count() }} agenda event
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($events as $item)
                    @php
                        // Gambar asli warna mitra
                        $cardBanner = $item->gambar_url;

                        // Cek status waktu pelaksanaan
                        $start      = $item->start_date ? \Carbon\Carbon::parse($item->start_date)->startOfDay() : null;
                        $end        = $item->end_date ? \Carbon\Carbon::parse($item->end_date)->endOfDay() : ($start ? $start->copy()->endOfDay() : null);
                        $isFinished = $end && now()->gt($end);

                        if ($isFinished) {
                            $statusLabel = 'Selesai';
                            $statusClass = 'bg-gray-800/90 text-white';
                        } elseif ($start && $end && now()->between($start, $end)) {
                            $statusLabel = 'Berlangsung';
                            $statusClass = 'bg-green-600 text-white';
                        } else {
                            $statusLabel = 'Akan Datang';
                            $statusClass = 'bg-secondary text-on-secondary';
                        }

                        // Hitung sisa kuota & harga terendah secara aman
                        $remainingQuota = $item->remaining_quota ?? $item->sisa_kuota ?? null;
                        $totalQuota     = $item->total_quota ?? $item->quota ?? null;
                        $minPrice       = $item->min_price ?? $item->price ?? null;

                        if ($remainingQuota === null && isset($item->ticketTypes) && $item->ticketTypes->count() > 0) {
                            $totalQuota     = (int) $item->ticketTypes->sum('quota');
                            $remainingQuota = (int) $item->ticketTypes->sum(fn($t) => max(0, (int) ($t->remaining_quota ?? (($t->quota ?? 0) - ($t->sold ?? 0)))));
                            $minPrice       = $item->ticketTypes->min('price');
                        } elseif ($remainingQuota === null && ! empty($item->ticket_types)) {
                            $decodedTypes = is_string($item->ticket_types) ? json_decode($item->ticket_types, true) : $item->ticket_types;
                            if (is_array($decodedTypes) && count($decodedTypes) > 0) {
                                $totalQuota     = collect($decodedTypes)->sum(fn($t) => (int) ($t['quota'] ?? 0));
                                $remainingQuota = collect($decodedTypes)->sum(fn($t) => max(0, (int) ($t['remaining_quota'] ?? (($t['quota'] ?? 0) - ($t['sold'] ?? 0)))));
                                $minPrice       = collect($decodedTypes)->min('price');
                            }
                        } elseif ($remainingQuota === null && $totalQuota !== null) {
                            $remainingQuota = max(0, (int) $totalQuota - (int) ($item->sold_count ?? 0));
                        }

                        $isSoldOut      = $remainingQuota !== null && (int) $remainingQuota <= 0;
                        $isLimitedQuota = ! $isSoldOut && $remainingQuota !== null && (
                            (int) $remainingQuota <= 20 ||
                            ($totalQuota && (int) $totalQuota > 0 && ((int) $remainingQuota / (int) $totalQuota) <= 0.2)
                        );
                    @endphp

                    <div class="bg-surface-container-lowest rounded-xl overflow-hidden shadow-sm hover:shadow-md transition-all flex flex-col group">
                        <div class="relative h-48 overflow-hidden bg-surface-container">
                            {{-- Gambar abu-abu jika selesai atau kuota habis --}}
                            <img class="w-full h-full object-cover transition-transform duration-300 {{ ($isFinished || $isSoldOut) ? 'grayscale opacity-85' : 'group-hover:scale-105' }}"
                                 src="{{ $cardBanner }}"
                                 alt="{{ $item->title }}">

                            @if($start)
                            <div class="absolute top-3 left-3 {{ $isFinished ? 'bg-gray-700 text-white' : 'bg-primary text-on-primary' }} font-label-caps text-label-caps px-2.5 py-1 rounded shadow font-bold">
                                {{ $start->translatedFormat('d M Y') }}
                            </div>
                            @endif

                            <div class="absolute top-3 right-3 font-label-caps text-label-caps px-2.5 py-1 rounded shadow font-bold {{ $statusClass }}">
                                {{ $statusLabel }}
                            </div>

                            {{-- Badge Kuota pada bagian bawah banner --}}
                            @if(! $isFinished && $remainingQuota !== null)
                                @if($isSoldOut)
                                <div class="absolute bottom-3 left-3 inline-flex items-center gap-1 bg-red-700/95 text-white text-xs px-2.5 py-1 rounded-md shadow font-bold">
                                    <span class="material-symbols-outlined text-[14px]">block</span>
                                    <span>Kuota Habis</span>
                                </div>
                                @elseif($isLimitedQuota)
                                <div class="absolute bottom-3 left-3 inline-flex items-center gap-1 bg-amber-600/95 text-white text-xs px-2.5 py-1 rounded-md shadow font-bold">
                                    <span class="material-symbols-outlined text-[14px]">local_fire_department</span>
                                    <span>Kuota Terbatas • Sisa {{ (int) $remainingQuota }}</span>
                                </div>
                                @else
                                <div class="absolute bottom-3 left-3 inline-flex items-center gap-1 bg-black/75 backdrop-blur-sm text-white text-xs px-2.5 py-1 rounded-md shadow font-semibold">
                                    <span class="material-symbols-outlined text-[14px]">confirmation_number</span>
                                    <span>Sisa {{ (int) $remainingQuota }} tiket</span>
                                </div>
                                @endif
                            @endif
                        </div>

                        <div class="p-5 flex flex-col flex-1 justify-between">
                            <div>
                                <div class="flex items-center justify-between gap-2 mb-1">
                                    <p class="text-xs text-on-surface-variant font-medium truncate">
                                        {{ $item->organizer_name ?? 'Dispar Kota Padang' }}
                                    </p>

                                    @if($minPrice !== null)
                                        @if((float) $minPrice <= 0)
                                        <span class="shrink-0 text-[11px] font-bold px-2 py-0.5 rounded bg-green-100 text-green-800">
                                            Gratis
                                        </span>
                                        @else
                                        <span class="shrink-0 text-[11px] font-bold px-2 py-0.5 rounded bg-primary/10 text-primary">
                                            Mulai Rp {{ number_format((float) $minPrice, 0, ',', '.') }}
                                        </span>
                                        @endif
                                    @endif
                                </div>

                                <h3 class="font-title-md text-title-md text-on-surface font-bold group-hover:text-primary transition-colors line-clamp-2">
                                    <a href="{{ route('event.show', $item->slug) }}">
                                        {{ $item->title }}
                                    </a>
                                </h3>

                                {{-- Pemberitahuan tanggal selesai jika event sudah berakhir --}}
                                @if($isFinished && $end)
                                <p class="mt-2 inline-flex items-center gap-1 text-xs font-semibold text-gray-600 bg-gray-100 px-2.5 py-1 rounded-md">
                                    <span class="material-symbols-outlined text-[14px]">event_busy</span>
                                    <span>Selesai pada {{ $end->translatedFormat('d M Y') }}</span>
                                </p>
                                @endif

                                <p class="font-body-sm text-body-sm text-on-surface-variant mt-2 line-clamp-2">
                                    {{ $item->tagline ?: \Illuminate\Support\Str::limit(strip_tags($item->description ?? 'Tidak ada deskripsi singkat.'), 110) }}
                                </p>
                            </div>

                            <div class="pt-4 mt-4 border-t border-surface-container flex items-center justify-between gap-2">
                                <span class="font-body-sm text-body-sm text-on-surface-variant flex items-center gap-1 truncate">
                                    <span class="material-symbols-outlined text-[16px] text-primary shrink-0">pin_drop</span>
                                    <span class="truncate">{{ $item->venue_name ?? $item->address ?? '-' }}</span>
                                </span>

                                <div class="flex items-center gap-2 shrink-0">
                                    {{-- Tombol Beli hanya muncul jika event masih berjalan/akan datang & kuota masih tersedia --}}
                                    @if(! $isFinished && ! $isSoldOut && Route::has('checkout.step1'))
                                    <a class="px-3 py-1.5 rounded-lg bg-secondary text-on-secondary text-xs font-bold hover:opacity-90 transition-opacity"
                                       href="{{ route('checkout.step1', $item->slug) }}">
                                        Beli Tiket
                                    </a>
                                    @elseif(! $isFinished && $isSoldOut)
                                    <span class="px-3 py-1.5 rounded-lg bg-gray-200 text-gray-500 text-xs font-bold cursor-not-allowed">
                                        Habis
                                    </span>
                                    @endif

                                    <a class="font-label-md text-label-md text-primary hover:underline font-bold"
                                       href="{{ route('event.show', $item->slug) }}">
                                        Detail →
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>

                {{-- Pagination (tetap membawa parameter pencarian & filter) --}}
                @if(method_exists($events, 'hasPages') && $events->hasPages())
                <div class="mt-8">
                    {{ $events->withQueryString()->links() }}
                </div>
                @endif
            </section>

        @elseif($hasActiveFilter)
            <div class="text-center py-20 text-on-surface-variant bg-surface-container-lowest rounded-2xl border border-surface-container">
                <span class="material-symbols-outlined text-6xl mb-4 block text-outline">search_off</span>
                <h2 class="font-headline-lg text-headline-lg text-on-surface font-bold mb-2">Event Tidak Ditemukan</h2>
                <p class="font-body-md max-w-md mx-auto">
                    Tidak ada event budaya yang cocok dengan kata kunci atau filter yang dipilih. Coba ubah kata kunci atau reset filter.
                </p>
                <a href="{{ url()->current() }}"
                   class="inline-flex items-center gap-2 mt-6 px-6 py-3 bg-primary text-on-primary rounded-lg font-label-lg font-bold hover:bg-primary-container transition-colors">
                    <span class="material-symbols-outlined text-[18px]">refresh</span>
                    Reset Pencarian &amp; Filter
                </a>
            </div>

        @else
            <div class="text-center py-24 text-on-surface-variant">
                <span class="material-symbols-outlined text-6xl mb-4 block">event_busy</span>
                <h2 class="font-headline-lg text-headline-lg text-on-surface font-bold mb-2">Belum Ada Event</h2>
                <p class="font-body-md max-w-md mx-auto">
                    Data event budaya belum tersedia. Silakan kembali lagi nanti atau hubungi admin untuk menambahkan agenda.
                </p>
                <a href="{{ route('home') }}"
                   class="inline-flex items-center gap-2 mt-6 px-6 py-3 bg-primary text-on-primary rounded-lg font-label-lg font-bold hover:bg-primary-container transition-colors">
                    <span class="material-symbols-outlined text-[18px]">home</span>
                    Kembali ke Beranda
                </a>
            </div>
        @endif

    </div>
</div>

@if(! $hasActiveFilter && isset($events) && $events->count() > 1)
<script>
document.addEventListener('DOMContentLoaded', () => {
    const slides = document.querySelectorAll('.event-highlight-slide');
    const dots = document.querySelectorAll('.event-highlight-dot');
    let current = 0;

    if (slides.length > 1) {
        const showSlide = (idx) => {
            current = idx;
            slides.forEach((s, i) => s.classList.toggle('hidden', i !== current));
            dots.forEach((d, i) => {
                d.classList.toggle('bg-primary', i === current);
                d.classList.toggle('w-6', i === current);
                d.classList.toggle('bg-surface-container-high', i !== current);
                d.classList.toggle('w-2.5', i !== current);
            });
        };

        setInterval(() => {
            showSlide((current + 1) % slides.length);
        }, 10000);

        dots.forEach(dot => {
            dot.addEventListener('click', () => {
                showSlide(parseInt(dot.dataset.index));
            });
        });
    }
});
</script>
@endif

@endsection
