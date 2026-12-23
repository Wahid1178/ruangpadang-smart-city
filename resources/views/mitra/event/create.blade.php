@extends('layouts.dashboard')

@section('title', 'Ajukan Event Baru - Portal Mitra')

@section('content')
@php
    use Illuminate\Support\Facades\DB;
    use Illuminate\Support\Facades\Schema;

    $extractPlaces = function (array $candidateTables, ?string $mitraCategoryKeyword = null) {
        foreach ($candidateTables as $table) {
            if (!Schema::hasTable($table)) {
                continue;
            }
            $cols   = Schema::getColumnListing($table);
            $latCol = collect(['latitude', 'lat'])->first(fn ($c) => in_array($c, $cols, true));
            $lngCol = collect(['longitude', 'lng', 'long'])->first(fn ($c) => in_array($c, $cols, true));

            if (!$latCol || !$lngCol) {
                continue;
            }

            $nameCol = collect(['name', 'nama', 'title', 'judul', 'business_name'])->first(fn ($c) => in_array($c, $cols, true));
            $addrCol = collect(['address', 'alamat', 'location', 'lokasi'])->first(fn ($c) => in_array($c, $cols, true));

            $rows = DB::table($table)
                ->whereNotNull($latCol)
                ->whereNotNull($lngCol)
                ->limit(150)
                ->get()
                ->map(function ($row) use ($latCol, $lngCol, $nameCol, $addrCol) {
                    $lat = $row->{$latCol};
                    $lng = $row->{$lngCol};
                    if (!is_numeric($lat) || !is_numeric($lng)) {
                        return null;
                    }
                    return (object) [
                        'name'    => $nameCol ? ($row->{$nameCol} ?? 'Lokasi Terdaftar') : 'Lokasi Terdaftar',
                        'address' => $addrCol ? ($row->{$addrCol} ?? 'Kota Padang') : 'Kota Padang',
                        'lat'     => (float) $lat,
                        'lng'     => (float) $lng,
                    ];
                })
                ->filter()
                ->values();

            if ($rows->isNotEmpty()) {
                return $rows;
            }
        }

        // Fallback jika data kuliner/wisata disimpan pada tabel mitras berdasarkan jenis usaha
        if ($mitraCategoryKeyword && Schema::hasTable('mitras')) {
            $mCols   = Schema::getColumnListing('mitras');
            $latCol  = collect(['latitude', 'lat'])->first(fn ($c) => in_array($c, $mCols, true));
            $lngCol  = collect(['longitude', 'lng', 'long'])->first(fn ($c) => in_array($c, $mCols, true));
            $typeCol = collect(['business_type', 'category', 'jenis_usaha', 'type'])->first(fn ($c) => in_array($c, $mCols, true));

            if ($latCol && $lngCol && $typeCol) {
                return DB::table('mitras')
                    ->whereNotNull($latCol)
                    ->whereNotNull($lngCol)
                    ->where($typeCol, 'like', '%' . $mitraCategoryKeyword . '%')
                    ->limit(100)
                    ->get()
                    ->map(function ($m) use ($latCol, $lngCol) {
                        if (!is_numeric($m->{$latCol}) || !is_numeric($m->{$lngCol})) {
                            return null;
                        }
                        return (object) [
                            'name'    => $m->business_name ?? $m->name ?? 'Mitra Padang',
                            'address' => $m->address ?? $m->location ?? 'Kota Padang',
                            'lat'     => (float) $m->{$latCol},
                            'lng'     => (float) $m->{$lngCol},
                        ];
                    })
                    ->filter()
                    ->values();
            }
        }

        return collect();
    };

    $availableKuliners = $tempatKuliner ?? $extractPlaces(['kuliners', 'kuliner', 'culinaries', 'places_kuliner'], 'kuliner');
    $availableWisatas  = $tempatWisata ?? $extractPlaces(['wisatas', 'wisata', 'destinasis', 'destinations', 'attractions'], 'wisata');

    $oldTicketTypes = old('ticket_types');
    if (!is_array($oldTicketTypes) || count($oldTicketTypes) === 0) {
        $oldTicketTypes = [
            [
                'name'        => 'Reguler',
                'price'       => old('price', 0),
                'quota'       => old('quota', ''),
                'description' => '',
            ],
        ];
    }
@endphp

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="" />

<div class="w-full bg-surface min-h-screen py-8">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Breadcrumb & Back -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-6">
            <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-on-surface-variant font-label-md text-label-md">
                <a href="{{ route('mitra.dashboard') }}" class="hover:text-primary transition-colors">Dashboard Mitra</a>
                <span class="material-symbols-outlined text-[14px]">chevron_right</span>
                <a href="{{ route('mitra.event.index') }}" class="hover:text-primary transition-colors">Event Saya</a>
                <span class="material-symbols-outlined text-[14px]">chevron_right</span>
                <span class="text-primary font-bold">Ajukan Event</span>
            </nav>

            <a href="{{ route('mitra.event.index') }}"
               class="inline-flex items-center gap-1.5 text-sm font-semibold text-on-surface-variant hover:text-primary transition-colors">
                <span class="material-symbols-outlined text-[18px]">arrow_back</span>
                <span>Kembali ke Daftar Event</span>
            </a>
        </div>

        <!-- Main Card -->
        <div class="bg-surface-container-lowest rounded-2xl shadow-sm overflow-hidden border border-surface-container/60">
            <div class="p-6 sm:p-8 bg-primary-container text-on-primary">
                <span class="font-label-caps text-label-caps text-secondary-fixed uppercase tracking-wider font-bold">
                    Portal Pengajuan Agenda Mitra
                </span>
                <h1 class="font-headline-lg text-headline-lg font-bold mt-1">Ajukan Event Budaya &amp; Wisata Baru</h1>
                <p class="font-body-sm text-body-sm text-on-primary/85 mt-1">
                    Event yang Anda ajukan akan ditinjau oleh Admin RuangPadang sebelum dipublikasikan ke wisatawan.
                </p>
            </div>

            <div class="p-6 sm:p-8">
                @if ($errors->any())
                    <div class="mb-6 p-4 rounded-xl bg-error-container text-on-error-container">
                        <p class="font-bold text-sm mb-1">Periksa kembali isian formulir Anda:</p>
                        <ul class="list-disc list-inside text-sm space-y-0.5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('mitra.event.store') }}" method="POST" enctype="multipart/form-data" class="space-y-8">
                    @csrf

                    <!-- BAGIAN 1: INFORMASI DASAR -->
                    <div class="space-y-4">
                        <div class="flex items-center gap-2.5 pb-2 border-b border-surface-container">
                            <span class="w-7 h-7 rounded-lg bg-primary text-on-primary text-xs font-bold flex items-center justify-center">1</span>
                            <h2 class="font-bold text-base text-on-surface">Informasi Dasar Event</h2>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                            <div class="sm:col-span-2 space-y-1.5">
                                <label for="title" class="block font-label-lg text-label-lg text-on-surface font-semibold">
                                    Judul Event <span class="text-error">*</span>
                                </label>
                                <input type="text"
                                       id="title"
                                       name="title"
                                       value="{{ old('title') }}"
                                       placeholder="Contoh: Festival Kuliner Minang &amp; Tari Piring Malam"
                                       required
                                       class="w-full h-11 px-3.5 rounded-xl bg-surface-container-low border border-surface-container-highest text-on-surface font-body-md focus:outline-none focus:ring-2 focus:ring-primary" />
                            </div>

                            <div class="space-y-1.5">
                                <label for="category" class="block font-label-lg text-label-lg text-on-surface font-semibold">
                                    Kategori Event
                                </label>
                                <select id="category"
                                        name="category"
                                        class="w-full h-11 px-3.5 rounded-xl bg-surface-container-low border border-surface-container-highest text-on-surface font-body-md focus:outline-none focus:ring-2 focus:ring-primary">
                                    @foreach(['Budaya & Seni', 'Festival Kuliner', 'Musik & Hiburan', 'Pameran & Expo', 'Olahraga & Rekreasi', 'Seminar & Komunitas'] as $cat)
                                        <option value="{{ $cat }}" {{ old('category') === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="space-y-1.5">
                            <label for="description" class="block font-label-lg text-label-lg text-on-surface font-semibold">
                                Deskripsi Event
                            </label>
                            <textarea id="description"
                                      name="description"
                                      rows="4"
                                      placeholder="Jelaskan rangkaian acara, daya tarik utama, serta ketentuan bagi pengunjung..."
                                      class="w-full p-3.5 rounded-xl bg-surface-container-low border border-surface-container-highest text-on-surface font-body-md focus:outline-none focus:ring-2 focus:ring-primary">{{ old('description') }}</textarea>
                        </div>
                    </div>

                    <!-- BAGIAN 2: JADWAL & PENGATURAN MULTI-JENIS TIKET -->
                    <div class="space-y-5">
                        <div class="flex items-center gap-2.5 pb-2 border-b border-surface-container">
                            <span class="w-7 h-7 rounded-lg bg-primary text-on-primary text-xs font-bold flex items-center justify-center">2</span>
                            <h2 class="font-bold text-base text-on-surface">Jadwal Pelaksanaan &amp; Jenis Tiket</h2>
                        </div>

                        <!-- Jadwal -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div class="space-y-1.5">
                                <label for="start_date" class="block font-label-lg text-label-lg text-on-surface font-semibold">
                                    Tanggal Mulai <span class="text-error">*</span>
                                </label>
                                <input type="date"
                                       id="start_date"
                                       name="start_date"
                                       value="{{ old('start_date') }}"
                                       required
                                       class="w-full h-11 px-3.5 rounded-xl bg-surface-container-low border border-surface-container-highest text-on-surface font-body-md focus:outline-none focus:ring-2 focus:ring-primary" />
                            </div>

                            <div class="space-y-1.5">
                                <label for="end_date" class="block font-label-lg text-label-lg text-on-surface font-semibold">
                                    Tanggal Selesai
                                </label>
                                <input type="date"
                                       id="end_date"
                                       name="end_date"
                                       value="{{ old('end_date') }}"
                                       class="w-full h-11 px-3.5 rounded-xl bg-surface-container-low border border-surface-container-highest text-on-surface font-body-md focus:outline-none focus:ring-2 focus:ring-primary" />
                                <p class="text-xs text-on-surface-variant">Kosongkan jika event hanya berlangsung 1 hari.</p>
                            </div>
                        </div>

                        <!-- Pengaturan Multi-Kategori Tiket (Reguler, VIP, Extra, dll.) -->
                        <div class="p-4 sm:p-5 rounded-xl bg-surface-container-low border border-surface-container space-y-4">
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                <div>
                                    <h3 class="font-label-lg text-label-lg text-on-surface font-bold flex items-center gap-1.5">
                                        <span class="material-symbols-outlined text-primary text-[20px]">confirmation_number</span>
                                        <span>Kategori &amp; Harga Tiket Event <span class="text-error">*</span></span>
                                    </h3>
                                    <p class="font-body-sm text-body-sm text-on-surface-variant mt-0.5">
                                        Atur satu atau beberapa jenis tiket (misal: <strong>Reguler, VIP, VVIP, Early Bird, Extra</strong>) beserta harga dan kuotanya masing-masing.
                                    </p>
                                </div>

                                <!-- Tombol Tambah Cepat Preset & Kustom -->
                                <div class="flex flex-wrap items-center gap-1.5 shrink-0">
                                    <button type="button"
                                            data-add-ticket-preset="Reguler"
                                            class="px-2.5 py-1.5 rounded-lg bg-surface-container-lowest hover:bg-surface-container border border-surface-container-highest text-xs font-bold text-on-surface transition cursor-pointer">
                                        + Reguler
                                    </button>
                                    <button type="button"
                                            data-add-ticket-preset="VIP"
                                            class="px-2.5 py-1.5 rounded-lg bg-amber-50 hover:bg-amber-100 border border-amber-200 text-xs font-bold text-amber-800 transition cursor-pointer">
                                        + VIP
                                    </button>
                                    <button type="button"
                                            data-add-ticket-preset="Extra"
                                            class="px-2.5 py-1.5 rounded-lg bg-blue-50 hover:bg-blue-100 border border-blue-200 text-xs font-bold text-blue-800 transition cursor-pointer">
                                        + Extra
                                    </button>
                                    <button type="button"
                                            id="btn-add-ticket-tier"
                                            class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-primary hover:bg-primary-container text-on-primary text-xs font-bold shadow-2xs transition cursor-pointer">
                                        <span class="material-symbols-outlined text-[16px]">add</span>
                                        <span>Jenis Lainnya</span>
                                    </button>
                                </div>
                            </div>

                            <!-- Input Tersembunyi untuk Sinkronisasi Harga Dasar & Total Kuota -->
                            <input type="hidden" id="synced-base-price" name="price" value="{{ old('price', 0) }}" />
                            <input type="hidden" id="synced-total-quota" name="quota" value="{{ old('quota', '') }}" />

                            <!-- Daftar Baris Jenis Tiket -->
                            <div id="ticket-tiers-container" class="space-y-3">
                                @foreach($oldTicketTypes as $idx => $tier)
                                    <div class="ticket-tier-row p-4 rounded-xl bg-surface-container-lowest border border-surface-container-highest shadow-2xs space-y-3" data-tier-index="{{ $idx }}">
                                        <div class="flex items-center justify-between gap-2">
                                            <span class="inline-flex items-center gap-1.5 text-xs font-extrabold text-primary uppercase tracking-wider tier-badge-label">
                                                <span class="w-5 h-5 rounded-full bg-primary/10 text-primary flex items-center justify-center text-[11px] tier-number">{{ $idx + 1 }}</span>
                                                <span>Jenis Tiket #{{ $idx + 1 }}</span>
                                            </span>
                                            <button type="button"
                                                    class="btn-remove-ticket-tier inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-red-50 hover:bg-red-100 text-red-700 text-xs font-bold transition cursor-pointer {{ count($oldTicketTypes) <= 1 ? 'hidden' : '' }}">
                                                <span class="material-symbols-outlined text-[15px]">delete</span>
                                                <span>Hapus</span>
                                            </button>
                                        </div>

                                        <div class="grid grid-cols-1 sm:grid-cols-12 gap-3">
                                            <div class="sm:col-span-5 space-y-1">
                                                <label class="block text-xs font-semibold text-on-surface">
                                                    Nama Jenis Tiket <span class="text-error">*</span>
                                                </label>
                                                <input type="text"
                                                       name="ticket_types[{{ $idx }}][name]"
                                                       value="{{ $tier['name'] ?? '' }}"
                                                       placeholder="Contoh: Reguler, VIP, Extra..."
                                                       required
                                                       class="tier-name-input w-full h-10 px-3 rounded-lg bg-surface-container-low border border-surface-container-highest text-sm text-on-surface font-semibold focus:outline-none focus:ring-2 focus:ring-primary" />
                                            </div>

                                            <div class="sm:col-span-4 space-y-1">
                                                <label class="block text-xs font-semibold text-on-surface">
                                                    Harga Tiket (Rp) <span class="text-error">*</span>
                                                </label>
                                                <input type="number"
                                                       name="ticket_types[{{ $idx }}][price]"
                                                       value="{{ $tier['price'] ?? 0 }}"
                                                       min="0"
                                                       step="500"
                                                       placeholder="0 jika gratis"
                                                       required
                                                       class="tier-price-input w-full h-10 px-3 rounded-lg bg-surface-container-low border border-surface-container-highest text-sm text-on-surface font-mono focus:outline-none focus:ring-2 focus:ring-primary" />
                                            </div>

                                            <div class="sm:col-span-3 space-y-1">
                                                <label class="block text-xs font-semibold text-on-surface">
                                                    Kuota Tiket
                                                </label>
                                                <input type="number"
                                                       name="ticket_types[{{ $idx }}][quota]"
                                                       value="{{ $tier['quota'] ?? '' }}"
                                                       min="0"
                                                       placeholder="Contoh: 100"
                                                       class="tier-quota-input w-full h-10 px-3 rounded-lg bg-surface-container-low border border-surface-container-highest text-sm text-on-surface font-mono focus:outline-none focus:ring-2 focus:ring-primary" />
                                            </div>
                                        </div>

                                        <div class="space-y-1">
                                            <label class="block text-xs font-semibold text-on-surface-variant">
                                                Keterangan / Fasilitas Tiket (Opsional)
                                            </label>
                                            <input type="text"
                                                   name="ticket_types[{{ $idx }}][description]"
                                                   value="{{ $tier['description'] ?? '' }}"
                                                   placeholder="Contoh: Akses area utama, kursi barisan depan, free snack &amp; merchandise..."
                                                   class="tier-desc-input w-full h-9 px-3 rounded-lg bg-surface-container-low border border-surface-container-highest text-xs text-on-surface focus:outline-none focus:ring-2 focus:ring-primary" />
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            <!-- Ringkasan Keseluruhan Jenis Tiket -->
                            <div class="p-3.5 rounded-xl bg-primary/5 border border-primary/15 grid grid-cols-1 sm:grid-cols-3 gap-3 text-xs">
                                <div>
                                    <span class="text-on-surface-variant block">Variasi &amp; Total Kuota</span>
                                    <strong id="summary-tier-count" class="text-on-surface text-sm">1 Jenis Tiket • Kuota Bebas</strong>
                                </div>
                                <div>
                                    <span class="text-on-surface-variant block">Rentang Harga Tiket</span>
                                    <strong id="summary-price-range" class="text-primary text-sm">Gratis (Rp 0)</strong>
                                </div>
                                <div>
                                    <span class="text-on-surface-variant block">Estimasi Potensi Maksimal</span>
                                    <strong id="ticket-revenue-estimate" class="text-emerald-700 text-sm">Gratis (Rp 0)</strong>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- BAGIAN 3: INTERACTIVE PIN-DROP LOCATION PICKER & PRATINJAU KULINER/WISATA (FE-10) -->
                    <div class="space-y-4">
                        <div class="flex items-center gap-2.5 pb-2 border-b border-surface-container">
                            <span class="w-7 h-7 rounded-lg bg-primary text-on-primary text-xs font-bold flex items-center justify-center">3</span>
                            <h2 class="font-bold text-base text-on-surface">Lokasi &amp; Interactive Pin-Drop GIS</h2>
                        </div>

                        <div class="space-y-1.5">
                            <label for="location" class="block font-label-lg text-label-lg text-on-surface font-semibold">
                                Nama Tempat / Alamat Lokasi <span class="text-error">*</span>
                            </label>
                            <input type="text"
                                   id="location"
                                   name="location"
                                   value="{{ old('location') }}"
                                   placeholder="Contoh: Pelataran Parkir GOR H. Agus Salim, Padang"
                                   required
                                   class="w-full h-11 px-3.5 rounded-xl bg-surface-container-low border border-surface-container-highest text-on-surface font-body-md focus:outline-none focus:ring-2 focus:ring-primary" />

                            {{-- Saran Nama Alamat Otomatis dari Reverse Geocoding Pin Peta --}}
                            <div id="reverse-geocode-suggestion" class="hidden pt-1">
                                <button type="button"
                                        id="btn-apply-reverse-address"
                                        class="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg bg-blue-50 hover:bg-blue-100 text-blue-800 border border-blue-200 text-xs font-semibold transition cursor-pointer">
                                    <span class="material-symbols-outlined text-[15px]">auto_fix_high</span>
                                    <span id="reverse-address-text">Gunakan alamat terdeteksi dari pin peta</span>
                                </button>
                            </div>
                        </div>

                        <div class="space-y-3.5 p-4 sm:p-5 rounded-xl bg-surface-container-low border border-surface-container">
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                                <div>
                                    <label class="block font-label-lg text-label-lg text-on-surface font-bold">
                                        Geser Pin atau Cari Nama Lokasi Event <span class="text-error">*</span>
                                    </label>
                                    <p class="font-body-sm text-body-sm text-on-surface-variant">
                                        Tidak perlu mengetik angka koordinat manual. Geser pin merah di peta untuk mengisi koordinat otomatis sekaligus melihat kuliner &amp; wisata terdekat.
                                    </p>
                                </div>

                                <div class="flex flex-wrap items-center gap-2 self-start sm:self-auto shrink-0">
                                    <select id="preview-radius-select"
                                            aria-label="Radius Pratinjau Terdekat"
                                            class="h-9 px-2.5 rounded-lg bg-surface-container-lowest border border-surface-container-highest text-xs font-bold text-on-surface focus:outline-none">
                                        <option value="3">Radius 3 km</option>
                                        <option value="5">Radius 5 km</option>
                                        <option value="10" selected>Radius 10 km</option>
                                    </select>

                                    <button type="button"
                                            id="btn-use-current-location"
                                            class="inline-flex items-center gap-1.5 h-9 px-3.5 rounded-lg bg-primary text-on-primary text-xs font-bold hover:bg-primary-container transition-colors cursor-pointer">
                                        <span class="material-symbols-outlined text-[16px]">my_location</span>
                                        <span>GPS Saya</span>
                                    </button>
                                </div>
                            </div>

                            {{-- Pencarian Tempat / Landmark Padang --}}
                            <div class="flex gap-2">
                                <div class="relative flex-1">
                                    <span class="material-symbols-outlined absolute left-3 top-2.5 text-on-surface-variant text-[18px]">search</span>
                                    <input type="text"
                                           id="map-search-input"
                                           placeholder="Cari tempat di Padang (misal: Pantai Padang, Taman Budaya, Museum Adityawarman)..."
                                           class="w-full h-10 pl-9 pr-3 rounded-lg bg-surface-container-lowest border border-surface-container-highest text-sm text-on-surface focus:outline-none focus:ring-2 focus:ring-primary" />
                                </div>
                                <button type="button"
                                        id="btn-map-search"
                                        class="px-4 h-10 rounded-lg bg-secondary text-on-secondary text-xs font-bold hover:opacity-90 transition-opacity cursor-pointer">
                                    Cari Lokasi
                                </button>
                            </div>

                            {{-- Container Peta Mini Leaflet dengan Basemap Switcher --}}
                            <div class="relative w-full h-[340px] rounded-xl overflow-hidden border border-surface-container-highest">
                                <div id="mitra-event-picker-map" class="w-full h-full z-0"></div>

                                <div class="absolute top-2.5 right-2.5 z-[400] inline-flex p-0.5 rounded-lg bg-white/95 shadow border border-black/10">
                                    <button type="button" id="picker-layer-street"
                                            class="px-2.5 py-1 rounded-md text-[11px] font-bold bg-primary text-on-primary cursor-pointer">
                                        Peta Jalan
                                    </button>
                                    <button type="button" id="picker-layer-sat"
                                            class="px-2.5 py-1 rounded-md text-[11px] font-bold text-gray-700 hover:bg-black/5 cursor-pointer">
                                        Satelit
                                    </button>
                                </div>

                                <div class="absolute bottom-2.5 left-2.5 z-[400] px-3 py-1.5 rounded-lg bg-white/95 backdrop-blur-xs border border-black/10 shadow text-[11px] font-semibold flex flex-wrap items-center gap-3 text-gray-800">
                                    <span class="inline-flex items-center gap-1">
                                        <span class="w-2.5 h-2.5 rounded-full bg-red-600"></span> Pin Event (Geser)
                                    </span>
                                    <span class="inline-flex items-center gap-1">
                                        <span class="w-2.5 h-2.5 rounded-full bg-green-600"></span> Kuliner Terdekat
                                    </span>
                                    <span class="inline-flex items-center gap-1">
                                        <span class="w-2.5 h-2.5 rounded-full bg-orange-500"></span> Wisata Terdekat
                                    </span>
                                </div>
                            </div>

                            {{-- Koordinat Otomatis (Readonly Anti Salah Ketik + Opsi Override) --}}
                            <div class="pt-1 space-y-2">
                                <div class="flex items-center justify-between">
                                    <span class="text-xs font-bold text-on-surface flex items-center gap-1.5">
                                        <span class="material-symbols-outlined text-[16px] text-emerald-600">lock</span>
                                        Koordinat GPS Otomatis (Anti Salah Ketik)
                                    </span>
                                    <button type="button"
                                            id="btn-toggle-manual-coords"
                                            class="text-[11px] font-semibold text-primary hover:underline cursor-pointer">
                                        Buka kunci input manual
                                    </button>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <div>
                                        <label for="latitude" class="block font-label-md text-label-md text-on-surface-variant font-semibold mb-1">
                                            Latitude <span class="text-error">*</span>
                                        </label>
                                        <input type="text"
                                               id="latitude"
                                               name="latitude"
                                               value="{{ old('latitude') }}"
                                               placeholder="Otomatis terisi dari pin peta..."
                                               readonly
                                               required
                                               class="w-full h-10 px-3 rounded-lg bg-surface-container border border-surface-container-highest text-sm text-on-surface font-mono focus:outline-none focus:ring-2 focus:ring-primary" />
                                    </div>

                                    <div>
                                        <label for="longitude" class="block font-label-md text-label-md text-on-surface-variant font-semibold mb-1">
                                            Longitude <span class="text-error">*</span>
                                        </label>
                                        <input type="text"
                                               id="longitude"
                                               name="longitude"
                                               value="{{ old('longitude') }}"
                                               placeholder="Otomatis terisi dari pin peta..."
                                               readonly
                                               required
                                               class="w-full h-10 px-3 rounded-lg bg-surface-container border border-surface-container-highest text-sm text-on-surface font-mono focus:outline-none focus:ring-2 focus:ring-primary" />
                                    </div>
                                </div>
                            </div>

                            <p id="picker-status-text" class="text-xs text-on-surface-variant flex items-center gap-1">
                                <span class="material-symbols-outlined text-[15px] text-primary">pin_drop</span>
                                <span>Klik pada peta atau cari nama tempat untuk menempatkan pin lokasi acara.</span>
                            </p>

                            {{-- Pratinjau Kuliner & Wisata Terdekat yang Otomatis Terhubung dengan Event --}}
                            <div id="connected-ecosystem-preview" class="mt-2 p-4 rounded-xl bg-surface-container-lowest border border-surface-container-highest space-y-3">
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <div class="flex items-center gap-2">
                                        <span class="material-symbols-outlined text-primary text-[19px]">hub</span>
                                        <h3 class="font-bold text-xs sm:text-sm text-on-surface">
                                            Pratinjau Ekosistem Kuliner &amp; Wisata Terhubung (&le; <span id="preview-radius-label">10</span> km)
                                        </h3>
                                    </div>
                                    <div class="flex items-center gap-2 text-[11px] font-bold">
                                        <span class="px-2.5 py-0.5 rounded-full bg-green-100 text-green-800">
                                            <span id="preview-kuliner-count">0</span> Kuliner
                                        </span>
                                        <span class="px-2.5 py-0.5 rounded-full bg-orange-100 text-orange-800">
                                            <span id="preview-wisata-count">0</span> Wisata
                                        </span>
                                    </div>
                                </div>

                                <p id="preview-empty-hint" class="text-xs text-on-surface-variant">
                                    Pilih atau geser pin lokasi acara di peta untuk melihat daftar destinasi kuliner dan wisata sekitar yang otomatis direkomendasikan kepada pengunjung event Anda.
                                </p>

                                <div id="preview-lists-grid" class="hidden grid-cols-1 md:grid-cols-2 gap-4 pt-1">
                                    <div class="space-y-1.5">
                                        <p class="text-[11px] font-extrabold uppercase tracking-wider text-green-700 flex items-center gap-1">
                                            <span class="w-2 h-2 rounded-full bg-green-600"></span>
                                            Kuliner Terdekat Terhubung
                                        </p>
                                        <ul id="preview-kuliner-list" class="space-y-1.5 text-xs"></ul>
                                    </div>

                                    <div class="space-y-1.5">
                                        <p class="text-[11px] font-extrabold uppercase tracking-wider text-orange-600 flex items-center gap-1">
                                            <span class="w-2 h-2 rounded-full bg-orange-500"></span>
                                            Wisata Terdekat Terhubung
                                        </p>
                                        <ul id="preview-wisata-list" class="space-y-1.5 text-xs"></ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- BAGIAN 4: FOTO SAMPUL INDEX & GALERI DETAIL EVENT (SHOW) -->
                    <div class="space-y-5">
                        <div class="flex items-center gap-2.5 pb-2 border-b border-surface-container">
                            <span class="w-7 h-7 rounded-lg bg-primary text-on-primary text-xs font-bold flex items-center justify-center">4</span>
                            <h2 class="font-bold text-base text-on-surface">Foto Sampul Index &amp; Galeri Halaman Detail Event</h2>
                        </div>

                        <!-- 4A. FOTO SAMPUL UTAMA (UNTUK TAMPILAN INDEX / DAFTAR EVENT) -->
                        <div class="space-y-3 p-4 sm:p-5 rounded-xl bg-surface-container-low border border-surface-container">
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                                <div>
                                    <div class="flex items-center gap-2">
                                        <span class="px-2 py-0.5 rounded bg-primary text-on-primary text-[10px] font-extrabold uppercase tracking-wider">
                                            Tampilan Index
                                        </span>
                                        <label for="cover_image" class="block font-label-lg text-label-lg text-on-surface font-bold">
                                            Foto Sampul Utama (Thumbnail Kartu Event) <span class="text-error">*</span>
                                        </label>
                                    </div>
                                    <p class="font-body-sm text-body-sm text-on-surface-variant mt-1">
                                        Foto ini ditampilkan sebagai sampul utama pada daftar katalog event (halaman Index) dan banner teratas. Format JPG, PNG, atau WEBP (maks. 2MB).
                                    </p>
                                </div>
                                <span id="cover-status-badge" class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-amber-100 text-amber-800 text-xs font-bold w-fit shrink-0">
                                    Belum Dipilih
                                </span>
                            </div>

                            <!-- Dropzone Foto Sampul Index -->
                            <label for="cover_image"
                                   id="cover-dropzone"
                                   class="flex flex-col items-center justify-center p-6 rounded-xl border-2 border-dashed border-surface-container-highest bg-surface-container-lowest hover:bg-surface-container transition-colors cursor-pointer text-center">
                                <div class="w-12 h-12 rounded-full bg-primary/10 text-primary flex items-center justify-center mb-2">
                                    <span class="material-symbols-outlined text-[26px]">image</span>
                                </div>
                                <p class="font-title-md text-title-md text-on-surface font-bold">
                                    Pilih atau seret 1 Foto Sampul Utama untuk tampilan Index
                                </p>
                                <p class="font-body-sm text-body-sm text-on-surface-variant mt-1">
                                    Disarankan rasio lanskap (16:9 atau 4:3) agar tampil proporsional di kartu event
                                </p>
                                <span class="mt-3 px-4 py-1.5 rounded-lg bg-primary text-on-primary text-xs font-bold shadow-sm">
                                    Pilih Foto Sampul Index
                                </span>
                            </label>

                            <input type="file"
                                   id="cover_image"
                                   name="image"
                                   accept="image/jpeg,image/png,image/webp"
                                   required
                                   class="hidden" />

                            <!-- Pratinjau Kartu Index Setelah Foto Dipilih -->
                            <div id="cover-preview-wrapper" class="hidden">
                                <div class="grid grid-cols-1 md:grid-cols-12 gap-4 items-center p-4 rounded-xl bg-surface-container-lowest border border-surface-container-highest">
                                    <div class="md:col-span-5 relative rounded-xl overflow-hidden border border-surface-container aspect-video bg-surface-container">
                                        <img id="cover-preview-img" src="" alt="Pratinjau Sampul Index" class="w-full h-full object-cover" />
                                        <span class="absolute top-2 left-2 px-2.5 py-0.5 rounded-md bg-primary text-on-primary text-[10px] font-extrabold shadow">
                                            Sampul Index
                                        </span>
                                    </div>

                                    <div class="md:col-span-7 space-y-2.5">
                                        <div>
                                            <span class="text-[11px] font-extrabold uppercase tracking-wider text-emerald-700 flex items-center gap-1">
                                                <span class="material-symbols-outlined text-[15px]">check_circle</span>
                                                Siap Tampil di Halaman Index Event
                                            </span>
                                            <p id="cover-file-name" class="font-bold text-sm text-on-surface truncate mt-0.5">-</p>
                                            <p id="cover-file-size" class="text-xs text-on-surface-variant">-</p>
                                        </div>

                                        <div class="flex flex-wrap items-center gap-2 pt-1">
                                            <label for="cover_image"
                                                   class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg bg-surface-container hover:bg-surface-container-high text-on-surface text-xs font-bold cursor-pointer transition">
                                                <span class="material-symbols-outlined text-[16px]">swap_horiz</span>
                                                <span>Ganti Foto Sampul</span>
                                            </label>
                                            <button type="button"
                                                    id="btn-remove-cover"
                                                    class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg bg-red-50 hover:bg-red-100 text-red-700 text-xs font-bold cursor-pointer transition">
                                                <span class="material-symbols-outlined text-[16px]">delete</span>
                                                <span>Hapus</span>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- 4B. GALERI BANYAK FOTO (UNTUK TAMPILAN SHOW / DETAIL EVENT) -->
                        <div class="space-y-3 p-4 sm:p-5 rounded-xl bg-surface-container-low border border-surface-container">
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                                <div>
                                    <div class="flex items-center gap-2">
                                        <span class="px-2 py-0.5 rounded bg-secondary text-on-secondary text-[10px] font-extrabold uppercase tracking-wider">
                                            Tampilan Show / Detail
                                        </span>
                                        <label for="gallery_photos" class="block font-label-lg text-label-lg text-on-surface font-bold">
                                            Galeri Banyak Foto Event (Maksimal 10 Foto)
                                        </label>
                                    </div>
                                    <p class="font-body-sm text-body-sm text-on-surface-variant mt-1">
                                        Unggah banyak foto sekaligus (suasana acara, lokasi, bintang tamu, denah, dll.) yang akan ditampilkan pada galeri/slider halaman detail event (Show).
                                    </p>
                                </div>
                                <div class="flex items-center gap-2 self-start sm:self-auto shrink-0">
                                    <span id="gallery-counter-badge" class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-secondary/15 text-secondary text-xs font-bold">
                                        0 / 10 Foto Galeri
                                    </span>
                                    <button type="button"
                                            id="btn-clear-all-gallery"
                                            class="hidden px-2.5 py-1 rounded-lg bg-red-50 hover:bg-red-100 text-red-700 text-[11px] font-bold cursor-pointer transition">
                                        Hapus Semua
                                    </button>
                                </div>
                            </div>

                            <label for="gallery_photos"
                                   id="gallery-dropzone"
                                   class="flex flex-col items-center justify-center p-6 rounded-xl border-2 border-dashed border-surface-container-highest bg-surface-container-lowest hover:bg-surface-container transition-colors cursor-pointer text-center">
                                <div class="w-12 h-12 rounded-full bg-secondary/15 text-secondary flex items-center justify-center mb-2">
                                    <span class="material-symbols-outlined text-[26px]">add_photo_alternate</span>
                                </div>
                                <p class="font-title-md text-title-md text-on-surface font-bold">
                                    Klik untuk memilih banyak foto sekaligus atau seret ke sini
                                </p>
                                <p class="font-body-sm text-body-sm text-on-surface-variant mt-1">
                                    Anda dapat menambahkan foto lagi dalam beberapa kali pemilihan tanpa menghapus foto sebelumnya
                                </p>
                                <span class="mt-3 px-4 py-1.5 rounded-lg bg-secondary text-on-secondary text-xs font-bold shadow-sm">
                                    + Tambah Foto Galeri Show
                                </span>
                            </label>

                            <input type="file"
                                   id="gallery_photos"
                                   name="photos[]"
                                   accept="image/jpeg,image/png,image/webp"
                                   multiple
                                   class="hidden" />

                            <div id="gallery-preview-grid" class="hidden grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-3 pt-2"></div>
                        </div>
                    </div>

                    <!-- Tombol Submit -->
                    <div class="pt-4 border-t border-surface-container flex flex-col sm:flex-row items-center justify-end gap-3">
                        <a href="{{ route('mitra.event.index') }}"
                           class="w-full sm:w-auto px-5 py-3 rounded-xl bg-surface-container text-on-surface font-label-lg font-semibold text-center hover:bg-surface-container-high transition-colors">
                            Batal
                        </a>
                        <button type="submit"
                                class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-3 rounded-xl bg-primary hover:bg-primary-container text-on-primary font-label-lg font-bold shadow-md transition-all cursor-pointer">
                            <span class="material-symbols-outlined text-[20px]">send</span>
                            <span>Ajukan Event Sekarang</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>
</div>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const dbKuliners = @json($availableKuliners);
    const dbWisatas  = @json($availableWisatas);

    const formatBytes = (bytes) => {
        if (!bytes) return '0 KB';
        const kb = bytes / 1024;
        return kb >= 1024 ? `${(kb / 1024).toFixed(2)} MB` : `${Math.round(kb)} KB`;
    };

    // ==================== 0. PENGATURAN MULTI-JENIS TIKET DINAMIS ====================
    const tiersContainer     = document.getElementById('ticket-tiers-container');
    const btnAddTicketTier   = document.getElementById('btn-add-ticket-tier');
    const presetButtons      = document.querySelectorAll('[data-add-ticket-preset]');
    const syncedBasePriceEl  = document.getElementById('synced-base-price');
    const syncedTotalQuotaEl = document.getElementById('synced-total-quota');
    const summaryTierCountEl = document.getElementById('summary-tier-count');
    const summaryPriceRangeEl= document.getElementById('summary-price-range');
    const estimateEl         = document.getElementById('ticket-revenue-estimate');

    const reindexAndRecalculateTickets = () => {
        const rows = tiersContainer.querySelectorAll('.ticket-tier-row');
        let totalQuota = 0;
        let hasAnyQuota = false;
        let minPrice = Infinity;
        let maxPrice = 0;
        let totalPotential = 0;

        rows.forEach((row, idx) => {
            row.dataset.tierIndex = idx;

            const badgeLabel = row.querySelector('.tier-badge-label');
            if (badgeLabel) {
                badgeLabel.innerHTML = `
                    <span class="w-5 h-5 rounded-full bg-primary/10 text-primary flex items-center justify-center text-[11px] tier-number">${idx + 1}</span>
                    <span>Jenis Tiket #${idx + 1}</span>
                `;
            }

            const nameInput  = row.querySelector('.tier-name-input');
            const priceInput = row.querySelector('.tier-price-input');
            const quotaInput = row.querySelector('.tier-quota-input');
            const descInput  = row.querySelector('.tier-desc-input');
            const removeBtn  = row.querySelector('.btn-remove-ticket-tier');

            if (nameInput) nameInput.name   = `ticket_types[${idx}][name]`;
            if (priceInput) priceInput.name = `ticket_types[${idx}][price]`;
            if (quotaInput) quotaInput.name = `ticket_types[${idx}][quota]`;
            if (descInput) descInput.name   = `ticket_types[${idx}][description]`;

            if (removeBtn) {
                if (rows.length <= 1) {
                    removeBtn.classList.add('hidden');
                } else {
                    removeBtn.classList.remove('hidden');
                }
            }

            const pVal = Math.max(0, parseFloat(priceInput?.value || '0') || 0);
            const qRaw = quotaInput?.value ?? '';
            const qVal = qRaw !== '' ? Math.max(0, parseInt(qRaw, 10) || 0) : 0;

            if (pVal < minPrice) minPrice = pVal;
            if (pVal > maxPrice) maxPrice = pVal;

            if (qRaw !== '' && qVal > 0) {
                hasAnyQuota = true;
                totalQuota += qVal;
                totalPotential += pVal * qVal;
            }
        });

        if (minPrice === Infinity) minPrice = 0;

        // Sinkronkan input hidden price & quota untuk kompatibilitas tabel utama
        if (syncedBasePriceEl) syncedBasePriceEl.value = minPrice;
        if (syncedTotalQuotaEl) syncedTotalQuotaEl.value = hasAnyQuota ? totalQuota : '';

        // Update Ringkasan
        const countLabel = `${rows.length} Jenis Tiket`;
        const quotaLabel = hasAnyQuota ? `Total ${totalQuota.toLocaleString('id-ID')} Tiket` : 'Kuota Bebas';
        summaryTierCountEl.textContent = `${countLabel} • ${quotaLabel}`;

        if (maxPrice <= 0) {
            summaryPriceRangeEl.textContent = 'Gratis (Rp 0)';
        } else if (minPrice === maxPrice) {
            summaryPriceRangeEl.textContent = `Rp ${minPrice.toLocaleString('id-ID')}`;
        } else {
            summaryPriceRangeEl.textContent = `Rp ${minPrice.toLocaleString('id-ID')} – Rp ${maxPrice.toLocaleString('id-ID')}`;
        }

        if (totalPotential > 0) {
            estimateEl.textContent = `Rp ${totalPotential.toLocaleString('id-ID')}`;
        } else if (maxPrice <= 0) {
            estimateEl.textContent = 'Gratis (Rp 0)';
        } else {
            estimateEl.textContent = 'Menunggu input kuota tiket';
        }
    };

    const createTicketTierRow = (presetName = '', presetDesc = '') => {
        const nextIndex = tiersContainer.querySelectorAll('.ticket-tier-row').length;
        const wrapper = document.createElement('div');
        wrapper.className = 'ticket-tier-row p-4 rounded-xl bg-surface-container-lowest border border-surface-container-highest shadow-2xs space-y-3';
        wrapper.dataset.tierIndex = nextIndex;

        wrapper.innerHTML = `
            <div class="flex items-center justify-between gap-2">
                <span class="inline-flex items-center gap-1.5 text-xs font-extrabold text-primary uppercase tracking-wider tier-badge-label">
                    <span class="w-5 h-5 rounded-full bg-primary/10 text-primary flex items-center justify-center text-[11px] tier-number">${nextIndex + 1}</span>
                    <span>Jenis Tiket #${nextIndex + 1}</span>
                </span>
                <button type="button"
                        class="btn-remove-ticket-tier inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-red-50 hover:bg-red-100 text-red-700 text-xs font-bold transition cursor-pointer">
                    <span class="material-symbols-outlined text-[15px]">delete</span>
                    <span>Hapus</span>
                </button>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-12 gap-3">
                <div class="sm:col-span-5 space-y-1">
                    <label class="block text-xs font-semibold text-on-surface">
                        Nama Jenis Tiket <span class="text-error">*</span>
                    </label>
                    <input type="text"
                           name="ticket_types[${nextIndex}][name]"
                           value="${presetName}"
                           placeholder="Contoh: Reguler, VIP, Extra..."
                           required
                           class="tier-name-input w-full h-10 px-3 rounded-lg bg-surface-container-low border border-surface-container-highest text-sm text-on-surface font-semibold focus:outline-none focus:ring-2 focus:ring-primary" />
                </div>

                <div class="sm:col-span-4 space-y-1">
                    <label class="block text-xs font-semibold text-on-surface">
                        Harga Tiket (Rp) <span class="text-error">*</span>
                    </label>
                    <input type="number"
                           name="ticket_types[${nextIndex}][price]"
                           value="0"
                           min="0"
                           step="500"
                           placeholder="0 jika gratis"
                           required
                           class="tier-price-input w-full h-10 px-3 rounded-lg bg-surface-container-low border border-surface-container-highest text-sm text-on-surface font-mono focus:outline-none focus:ring-2 focus:ring-primary" />
                </div>

                <div class="sm:col-span-3 space-y-1">
                    <label class="block text-xs font-semibold text-on-surface">
                        Kuota Tiket
                    </label>
                    <input type="number"
                           name="ticket_types[${nextIndex}][quota]"
                           value=""
                           min="0"
                           placeholder="Contoh: 50"
                           class="tier-quota-input w-full h-10 px-3 rounded-lg bg-surface-container-low border border-surface-container-highest text-sm text-on-surface font-mono focus:outline-none focus:ring-2 focus:ring-primary" />
                </div>
            </div>

            <div class="space-y-1">
                <label class="block text-xs font-semibold text-on-surface-variant">
                    Keterangan / Fasilitas Tiket (Opsional)
                </label>
                <input type="text"
                       name="ticket_types[${nextIndex}][description]"
                       value="${presetDesc}"
                       placeholder="Contoh: Akses area utama, kursi barisan depan, free snack &amp; merchandise..."
                       class="tier-desc-input w-full h-9 px-3 rounded-lg bg-surface-container-low border border-surface-container-highest text-xs text-on-surface focus:outline-none focus:ring-2 focus:ring-primary" />
            </div>
        `;

        tiersContainer.appendChild(wrapper);
        reindexAndRecalculateTickets();

        const targetInput = presetName ? wrapper.querySelector('.tier-price-input') : wrapper.querySelector('.tier-name-input');
        if (targetInput) {
            targetInput.focus();
            if (presetName) targetInput.select();
        }
    };

    btnAddTicketTier.addEventListener('click', () => createTicketTierRow('', ''));

    presetButtons.forEach((btn) => {
        btn.addEventListener('click', () => {
            const preset = btn.dataset.addTicketPreset || '';
            const descMap = {
                'Reguler': 'Akses masuk area acara reguler',
                'VIP': 'Akses prioritas, area kursi depan & fasilitas eksklusif',
                'Extra': 'Paket tambahan / akses khusus rangkaian acara',
            };
            createTicketTierRow(preset, descMap[preset] || '');
        });
    });

    tiersContainer.addEventListener('input', (e) => {
        if (e.target.matches('.tier-name-input, .tier-price-input, .tier-quota-input')) {
            reindexAndRecalculateTickets();
        }
    });

    tiersContainer.addEventListener('click', (e) => {
        const removeBtn = e.target.closest('.btn-remove-ticket-tier');
        if (!removeBtn) return;
        const rows = tiersContainer.querySelectorAll('.ticket-tier-row');
        if (rows.length <= 1) return;
        const row = removeBtn.closest('.ticket-tier-row');
        if (row) {
            row.remove();
            reindexAndRecalculateTickets();
        }
    });

    reindexAndRecalculateTickets();

    // ==================== 1A. UPLOAD FOTO SAMPUL UTAMA (TAMPILAN INDEX) ====================
    const coverInput          = document.getElementById('cover_image');
    const coverDropzone       = document.getElementById('cover-dropzone');
    const coverPreviewWrapper = document.getElementById('cover-preview-wrapper');
    const coverPreviewImg     = document.getElementById('cover-preview-img');
    const coverFileName       = document.getElementById('cover-file-name');
    const coverFileSize       = document.getElementById('cover-file-size');
    const coverStatusBadge    = document.getElementById('cover-status-badge');
    const btnRemoveCover      = document.getElementById('btn-remove-cover');

    const renderCoverPreview = (file) => {
        if (!file || !file.type.startsWith('image/')) {
            return;
        }
        const reader = new FileReader();
        reader.onload = (e) => {
            coverPreviewImg.src = e.target.result;
            coverFileName.textContent = file.name;
            coverFileSize.textContent = `Ukuran file: ${formatBytes(file.size)}`;

            coverDropzone.classList.add('hidden');
            coverPreviewWrapper.classList.remove('hidden');

            coverStatusBadge.className = 'inline-flex items-center gap-1 px-3 py-1 rounded-full bg-emerald-100 text-emerald-800 text-xs font-bold w-fit shrink-0';
            coverStatusBadge.textContent = '1 Sampul Terpasang';
        };
        reader.readAsDataURL(file);
    };

    const clearCoverPreview = () => {
        coverInput.value = '';
        coverPreviewImg.src = '';
        coverPreviewWrapper.classList.add('hidden');
        coverDropzone.classList.remove('hidden');

        coverStatusBadge.className = 'inline-flex items-center gap-1 px-3 py-1 rounded-full bg-amber-100 text-amber-800 text-xs font-bold w-fit shrink-0';
        coverStatusBadge.textContent = 'Belum Dipilih';
    };

    coverInput.addEventListener('change', (e) => {
        const file = e.target.files && e.target.files[0];
        if (file) renderCoverPreview(file);
    });

    btnRemoveCover.addEventListener('click', clearCoverPreview);

    coverDropzone.addEventListener('dragover', (e) => {
        e.preventDefault();
        coverDropzone.classList.add('border-primary', 'bg-primary/5');
    });
    coverDropzone.addEventListener('dragleave', () => {
        coverDropzone.classList.remove('border-primary', 'bg-primary/5');
    });
    coverDropzone.addEventListener('drop', (e) => {
        e.preventDefault();
        coverDropzone.classList.remove('border-primary', 'bg-primary/5');
        const droppedFile = e.dataTransfer.files && e.dataTransfer.files[0];
        if (droppedFile && droppedFile.type.startsWith('image/')) {
            const dt = new DataTransfer();
            dt.items.add(droppedFile);
            coverInput.files = dt.files;
            renderCoverPreview(droppedFile);
        }
    });

    // ==================== 1B. MULTI-PHOTO UPLOAD (TAMPILAN SHOW / DETAIL EVENT) ====================
    const galleryInput        = document.getElementById('gallery_photos');
    const galleryDropzone     = document.getElementById('gallery-dropzone');
    const galleryPreviewGrid  = document.getElementById('gallery-preview-grid');
    const galleryCounterBadge = document.getElementById('gallery-counter-badge');
    const btnClearAllGallery  = document.getElementById('btn-clear-all-gallery');
    const maxGalleryPhotos    = 10;
    let galleryBuffer         = new DataTransfer();

    const syncAndRenderGallery = () => {
        galleryInput.files = galleryBuffer.files;
        const count = galleryBuffer.files.length;
        galleryCounterBadge.textContent = `${count} / ${maxGalleryPhotos} Foto Galeri`;

        galleryPreviewGrid.innerHTML = '';
        if (count === 0) {
            galleryPreviewGrid.classList.add('hidden');
            galleryPreviewGrid.classList.remove('grid');
            btnClearAllGallery.classList.add('hidden');
            return;
        }

        galleryPreviewGrid.classList.remove('hidden');
        galleryPreviewGrid.classList.add('grid');
        btnClearAllGallery.classList.remove('hidden');

        Array.from(galleryBuffer.files).forEach((file, index) => {
            const reader = new FileReader();
            reader.onload = (e) => {
                const card = document.createElement('div');
                card.className = 'relative group rounded-xl overflow-hidden border border-surface-container-highest bg-surface-container-lowest shadow-sm aspect-square';
                card.innerHTML = `
                    <img src="${e.target.result}" alt="${file.name}" class="w-full h-full object-cover" />
                    <span class="absolute top-2 left-2 px-2 py-0.5 rounded bg-secondary text-on-secondary text-[10px] font-bold shadow">
                        Galeri #${index + 1}
                    </span>
                    <button type="button"
                            data-remove-gallery-index="${index}"
                            title="Hapus foto galeri ini"
                            class="absolute top-2 right-2 w-7 h-7 rounded-full bg-red-600 hover:bg-red-700 text-white flex items-center justify-center shadow cursor-pointer">
                        <span class="material-symbols-outlined text-[16px]">close</span>
                    </button>
                    <div class="absolute bottom-0 inset-x-0 bg-black/65 text-white text-[10px] px-2 py-1 flex items-center justify-between gap-1">
                        <span class="truncate">${file.name}</span>
                        <span class="shrink-0 opacity-80">${formatBytes(file.size)}</span>
                    </div>
                `;
                galleryPreviewGrid.appendChild(card);
            };
            reader.readAsDataURL(file);
        });
    };

    const addFilesToGalleryBuffer = (filesList) => {
        for (const file of Array.from(filesList)) {
            if (!file.type.startsWith('image/')) continue;
            if (galleryBuffer.files.length >= maxGalleryPhotos) {
                alert(`Maksimal ${maxGalleryPhotos} foto galeri yang dapat diunggah sekaligus.`);
                break;
            }
            const exists = Array.from(galleryBuffer.files).some(
                f => f.name === file.name && f.size === file.size
            );
            if (!exists) {
                galleryBuffer.items.add(file);
            }
        }
        syncAndRenderGallery();
    };

    galleryInput.addEventListener('change', (e) => addFilesToGalleryBuffer(e.target.files));

    galleryPreviewGrid.addEventListener('click', (e) => {
        const btn = e.target.closest('[data-remove-gallery-index]');
        if (!btn) return;
        const removeIdx = parseInt(btn.dataset.removeGalleryIndex, 10);
        const nextBuffer = new DataTransfer();
        Array.from(galleryBuffer.files).forEach((file, idx) => {
            if (idx !== removeIdx) nextBuffer.items.add(file);
        });
        galleryBuffer = nextBuffer;
        syncAndRenderGallery();
    });

    btnClearAllGallery.addEventListener('click', () => {
        galleryBuffer = new DataTransfer();
        syncAndRenderGallery();
    });

    galleryDropzone.addEventListener('dragover', (e) => {
        e.preventDefault();
        galleryDropzone.classList.add('border-secondary', 'bg-secondary/5');
    });
    galleryDropzone.addEventListener('dragleave', () => {
        galleryDropzone.classList.remove('border-secondary', 'bg-secondary/5');
    });
    galleryDropzone.addEventListener('drop', (e) => {
        e.preventDefault();
        galleryDropzone.classList.remove('border-secondary', 'bg-secondary/5');
        if (e.dataTransfer.files && e.dataTransfer.files.length > 0) {
            addFilesToGalleryBuffer(e.dataTransfer.files);
        }
    });

    // ==================== 2. INTERACTIVE PIN-DROP PICKER & PRATINJAU EKOSISTEM (FE-10) ====================
    const locationInput      = document.getElementById('location');
    const latInput           = document.getElementById('latitude');
    const lngInput           = document.getElementById('longitude');
    const statusText         = document.getElementById('picker-status-text');
    const searchInput        = document.getElementById('map-search-input');
    const searchBtn          = document.getElementById('btn-map-search');
    const locateBtn          = document.getElementById('btn-use-current-location');
    const radiusSelect       = document.getElementById('preview-radius-select');
    const toggleManualBtn    = document.getElementById('btn-toggle-manual-coords');
    const reverseSuggestBox  = document.getElementById('reverse-geocode-suggestion');
    const applyReverseBtn    = document.getElementById('btn-apply-reverse-address');
    const reverseAddrText    = document.getElementById('reverse-address-text');
    let latestDetectedAddr   = '';

    const defaultLat = -0.9471;
    const defaultLng = 100.4172;

    const initialLat = parseFloat(latInput.value);
    const initialLng = parseFloat(lngInput.value);
    const hasInitial = !isNaN(initialLat) && !isNaN(initialLng);

    const streetTile = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; OpenStreetMap'
    });
    const satTile = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
        maxZoom: 19,
        attribution: '&copy; Esri World Imagery'
    });

    const map = L.map('mitra-event-picker-map', {
        center: hasInitial ? [initialLat, initialLng] : [defaultLat, defaultLng],
        zoom: hasInitial ? 15 : 13,
        layers: [streetTile]
    });

    const btnLayerStreet = document.getElementById('picker-layer-street');
    const btnLayerSat    = document.getElementById('picker-layer-sat');
    btnLayerStreet.addEventListener('click', () => {
        map.removeLayer(satTile);
        map.addLayer(streetTile);
        btnLayerStreet.className = 'px-2.5 py-1 rounded-md text-[11px] font-bold bg-primary text-on-primary cursor-pointer';
        btnLayerSat.className    = 'px-2.5 py-1 rounded-md text-[11px] font-bold text-gray-700 hover:bg-black/5 cursor-pointer';
    });
    btnLayerSat.addEventListener('click', () => {
        map.removeLayer(streetTile);
        map.addLayer(satTile);
        btnLayerSat.className    = 'px-2.5 py-1 rounded-md text-[11px] font-bold bg-primary text-on-primary cursor-pointer';
        btnLayerStreet.className = 'px-2.5 py-1 rounded-md text-[11px] font-bold text-gray-700 hover:bg-black/5 cursor-pointer';
    });

    // Toggle Kunci/Buka Input Manual Koordinat
    let isManualUnlocked = false;
    toggleManualBtn.addEventListener('click', () => {
        isManualUnlocked = !isManualUnlocked;
        latInput.readOnly = !isManualUnlocked;
        lngInput.readOnly = !isManualUnlocked;
        if (isManualUnlocked) {
            latInput.classList.remove('bg-surface-container');
            latInput.classList.add('bg-surface-container-lowest');
            lngInput.classList.remove('bg-surface-container');
            lngInput.classList.add('bg-surface-container-lowest');
            toggleManualBtn.textContent = 'Kunci kembali (Mode Otomatis)';
        } else {
            latInput.classList.add('bg-surface-container');
            latInput.classList.remove('bg-surface-container-lowest');
            lngInput.classList.add('bg-surface-container');
            lngInput.classList.remove('bg-surface-container-lowest');
            toggleManualBtn.textContent = 'Buka kunci input manual';
        }
    });

    // Haversine Jarak (km)
    const calcDistanceKm = (lat1, lon1, lat2, lon2) => {
        const R    = 6371;
        const dLat = (lat2 - lat1) * Math.PI / 180;
        const dLon = (lon2 - lon1) * Math.PI / 180;
        const a    = Math.sin(dLat / 2) ** 2 +
                     Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) *
                     Math.sin(dLon / 2) ** 2;
        return R * (2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a)));
    };

    const createPinIcon = (bgColor, label) => L.divIcon({
        className: 'custom-picker-pin',
        html: `<div style="background:${bgColor};width:28px;height:28px;border-radius:50% 50% 50% 0;transform:rotate(-45deg);border:3px solid #fff;box-shadow:0 3px 8px rgba(0,0,0,0.35);display:flex;align-items:center;justify-content:center;"><span style="transform:rotate(45deg);color:#fff;font-size:11px;font-weight:800;">${label}</span></div>`,
        iconSize: [28, 28],
        iconAnchor: [14, 28],
        popupAnchor: [0, -26]
    });

    let eventMarker      = null;
    let radiusCircle     = null;
    const nearbyLayer    = L.layerGroup().addTo(map);
    let selectedLatLng   = hasInitial ? [initialLat, initialLng] : null;

    // Render Pratinjau Kuliner & Wisata Terdekat di Peta & Kartu Bawah Peta
    const updateNearbyEcosystemPreview = (lat, lng) => {
        const radiusKm = parseFloat(radiusSelect.value || '10');
        document.getElementById('preview-radius-label').textContent = radiusKm;

        nearbyLayer.clearLayers();
        if (radiusCircle) {
            map.removeLayer(radiusCircle);
        }

        radiusCircle = L.circle([lat, lng], {
            color: '#dc2626',
            fillColor: '#dc2626',
            fillOpacity: 0.06,
            weight: 1.5,
            dashArray: '5, 5',
            radius: radiusKm * 1000
        }).addTo(map);

        const nearKuliners = (dbKuliners || [])
            .map(k => ({ ...k, distance: calcDistanceKm(lat, lng, k.lat, k.lng) }))
            .filter(k => k.distance <= radiusKm)
            .sort((a, b) => a.distance - b.distance);

        const nearWisatas = (dbWisatas || [])
            .map(w => ({ ...w, distance: calcDistanceKm(lat, lng, w.lat, w.lng) }))
            .filter(w => w.distance <= radiusKm)
            .sort((a, b) => a.distance - b.distance);

        document.getElementById('preview-kuliner-count').textContent = nearKuliners.length;
        document.getElementById('preview-wisata-count').textContent  = nearWisatas.length;

        nearKuliners.forEach(k => {
            L.marker([k.lat, k.lng], { icon: createPinIcon('#16a34a', 'K') })
                .bindPopup(`<b>${k.name}</b><br><small>Kuliner Terdekat &bull; ${k.distance.toFixed(2)} km</small>`)
                .addTo(nearbyLayer);
        });

        nearWisatas.forEach(w => {
            L.marker([w.lat, w.lng], { icon: createPinIcon('#f97316', 'W') })
                .bindPopup(`<b>${w.name}</b><br><small>Wisata Terdekat &bull; ${w.distance.toFixed(2)} km</small>`)
                .addTo(nearbyLayer);
        });

        const hintEl  = document.getElementById('preview-empty-hint');
        const gridEl  = document.getElementById('preview-lists-grid');
        const kulUl   = document.getElementById('preview-kuliner-list');
        const wisUl   = document.getElementById('preview-wisata-list');

        if (nearKuliners.length === 0 && nearWisatas.length === 0) {
            hintEl.classList.remove('hidden');
            hintEl.textContent = `Belum ditemukan data kuliner atau wisata terdaftar dalam radius ${radiusKm} km dari titik pin ini. Coba perbesar radius pratinjau atau geser pin ke pusat kota.`;
            gridEl.classList.add('hidden');
            gridEl.classList.remove('grid');
            return;
        }

        hintEl.classList.add('hidden');
        gridEl.classList.remove('hidden');
        gridEl.classList.add('grid');

        kulUl.innerHTML = nearKuliners.length > 0
            ? nearKuliners.slice(0, 5).map(k => `
                <li class="p-2 rounded-lg bg-surface-container-low flex items-center justify-between gap-2">
                    <span class="font-semibold text-on-surface truncate">${k.name}</span>
                    <span class="px-2 py-0.5 rounded bg-green-100 text-green-800 font-bold text-[10px] shrink-0">${k.distance.toFixed(1)} km</span>
                </li>
            `).join('')
            : `<li class="text-on-surface-variant italic py-1">Tidak ada kuliner dalam radius ${radiusKm} km.</li>`;

        wisUl.innerHTML = nearWisatas.length > 0
            ? nearWisatas.slice(0, 5).map(w => `
                <li class="p-2 rounded-lg bg-surface-container-low flex items-center justify-between gap-2">
                    <span class="font-semibold text-on-surface truncate">${w.name}</span>
                    <span class="px-2 py-0.5 rounded bg-orange-100 text-orange-800 font-bold text-[10px] shrink-0">${w.distance.toFixed(1)} km</span>
                </li>
            `).join('')
            : `<li class="text-on-surface-variant italic py-1">Tidak ada wisata dalam radius ${radiusKm} km.</li>`;
    };

    // Reverse Geocoding untuk Menyarankan Nama Lokasi Saat Pin Digeser
    const reverseGeocodeLocation = async (lat, lng) => {
        try {
            const url = `https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}&zoom=17`;
            const res = await fetch(url);
            const data = await res.json();
            if (data && data.display_name) {
                const shortAddr = data.display_name.split(',').slice(0, 3).join(',').trim();
                latestDetectedAddr = shortAddr;
                if (!locationInput.value.trim()) {
                    locationInput.value = shortAddr;
                    reverseSuggestBox.classList.add('hidden');
                } else {
                    reverseAddrText.textContent = `Terdeteksi: "${shortAddr}" — Klik untuk gunakan`;
                    reverseSuggestBox.classList.remove('hidden');
                }
            }
        } catch (e) {
            // Abaikan jika gagal reverse geocode
        }
    };

    if (applyReverseBtn) {
        applyReverseBtn.addEventListener('click', () => {
            if (latestDetectedAddr) {
                locationInput.value = latestDetectedAddr;
                reverseSuggestBox.classList.add('hidden');
            }
        });
    }

    const setCoordinate = (lat, lng, zoomTo = false, shouldReverseGeocode = true) => {
        const fixedLat = Number(lat).toFixed(6);
        const fixedLng = Number(lng).toFixed(6);
        selectedLatLng = [parseFloat(fixedLat), parseFloat(fixedLng)];

        latInput.value = fixedLat;
        lngInput.value = fixedLng;

        if (eventMarker) {
            eventMarker.setLatLng([fixedLat, fixedLng]);
        } else {
            eventMarker = L.marker([fixedLat, fixedLng], {
                draggable: true,
                icon: createPinIcon('#dc2626', 'E')
            }).addTo(map);

            eventMarker.on('dragend', (e) => {
                const pos = e.target.getLatLng();
                setCoordinate(pos.lat, pos.lng, false, true);
            });
        }

        eventMarker.bindPopup(`<b>Lokasi Event Dipilih</b><br><small>Geser pin ini untuk menyesuaikan titik</small><br>Lat: ${fixedLat}, Lng: ${fixedLng}`).openPopup();

        if (zoomTo) {
            map.setView([fixedLat, fixedLng], 15);
        }

        statusText.innerHTML = `<span class="material-symbols-outlined text-[15px] text-emerald-600">check_circle</span>
            <span class="text-emerald-700 font-medium">Koordinat otomatis terkunci: ${fixedLat}, ${fixedLng}</span>`;

        updateNearbyEcosystemPreview(parseFloat(fixedLat), parseFloat(fixedLng));

        if (shouldReverseGeocode) {
            reverseGeocodeLocation(fixedLat, fixedLng);
        }
    };

    if (hasInitial) {
        setCoordinate(initialLat, initialLng, false, false);
    }

    map.on('click', (e) => setCoordinate(e.latlng.lat, e.latlng.lng, false, true));

    radiusSelect.addEventListener('change', () => {
        if (selectedLatLng) {
            updateNearbyEcosystemPreview(selectedLatLng[0], selectedLatLng[1]);
        }
    });

    const syncFromManualInput = () => {
        const lat = parseFloat(latInput.value);
        const lng = parseFloat(lngInput.value);
        if (!isNaN(lat) && !isNaN(lng) && lat >= -90 && lat <= 90 && lng >= -180 && lng <= 180) {
            setCoordinate(lat, lng, true, false);
        }
    };
    latInput.addEventListener('change', syncFromManualInput);
    lngInput.addEventListener('change', syncFromManualInput);

    locateBtn.addEventListener('click', () => {
        if (!navigator.geolocation) {
            alert('Browser Anda tidak mendukung fitur GPS.');
            return;
        }
        statusText.innerHTML = '<span class="text-primary font-medium">Mengambil posisi GPS perangkat Anda...</span>';
        navigator.geolocation.getCurrentPosition(
            (pos) => setCoordinate(pos.coords.latitude, pos.coords.longitude, true, true),
            () => alert('Gagal mengambil lokasi. Pastikan izin GPS di browser aktif.')
        );
    });

    const searchLocation = async () => {
        const query = searchInput.value.trim();
        if (!query) return;

        searchBtn.disabled = true;
        searchBtn.textContent = '...';

        try {
            const url = `https://nominatim.openstreetmap.org/search?format=json&limit=1&q=${encodeURIComponent(query + ', Padang, Sumatera Barat')}`;
            const res = await fetch(url);
            const data = await res.json();

            if (data && data.length > 0) {
                setCoordinate(data[0].lat, data[0].lon, true, true);
            } else {
                alert('Lokasi tidak ditemukan. Silakan klik atau geser pin langsung di peta.');
            }
        } catch (err) {
            alert('Gagal mencari lokasi. Silakan klik atau geser pin langsung di peta.');
        } finally {
            searchBtn.disabled = false;
            searchBtn.textContent = 'Cari Lokasi';
        }
    };

    searchBtn.addEventListener('click', searchLocation);
    searchInput.addEventListener('keydown', (e) => {
        if (e.key === 'Enter') {
            e.preventDefault();
            searchLocation();
        }
    });
});
</script>
@endsection
