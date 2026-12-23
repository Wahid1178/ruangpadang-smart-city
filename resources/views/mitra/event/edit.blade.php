@extends('layouts.dashboard')

@section('title', 'Edit & Revisi Event - Portal Mitra')

@section('content')
@php
    use Illuminate\Support\Facades\DB;
    use Illuminate\Support\Facades\Schema;
    use Carbon\Carbon;

    $startDateVal    = $event->start_date ? Carbon::parse($event->start_date)->format('Y-m-d') : '';
    $endDateVal      = $event->end_date ? Carbon::parse($event->end_date)->format('Y-m-d') : '';
    $currentCover    = $event->cover_path;
    $existingGallery = is_array($event->photos)
        ? $event->photos
        : ($event->cover_path ? [$event->cover_path] : []);

    // Memuat variasi tiket yang tersimpan pada event
    $editTicketTypes = old('ticket_types');
    if (!is_array($editTicketTypes) || count($editTicketTypes) === 0) {
        if (is_array($event->ticket_types) && count($event->ticket_types) > 0) {
            $editTicketTypes = $event->ticket_types;
        } elseif (Schema::hasTable('events') && Schema::hasTable('event_ticket_types')) {
            $pubEv = DB::table('events')
                ->where('slug', $event->slug)
                ->orWhere('title', $event->title)
                ->first();

            if ($pubEv) {
                $dbTypes = DB::table('event_ticket_types')
                    ->where('event_id', $pubEv->id)
                    ->orderBy('id')
                    ->get();

                if ($dbTypes->isNotEmpty()) {
                    $editTicketTypes = $dbTypes->map(fn ($t) => [
                        'name'        => $t->name,
                        'price'       => (float) $t->price,
                        'quota'       => $t->quota,
                        'description' => $t->description ?? '',
                    ])->toArray();
                }
            }
        }
    }

    if (!is_array($editTicketTypes) || count($editTicketTypes) === 0) {
        $editTicketTypes = [
            [
                'name'        => 'Reguler',
                'price'       => old('price', $event->price ?? 0),
                'quota'       => old('quota', $event->quota ?? ''),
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
                <span class="text-primary font-bold">Edit Event</span>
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
                    Perbarui Data Event
                </span>
                <h1 class="font-headline-lg text-headline-lg font-bold mt-1">Edit Event: {{ $event->title }}</h1>
                <p class="font-body-sm text-body-sm text-on-primary/85 mt-1">
                    Setelah disimpan, hasil perubahan akan dikirim ke Admin untuk ditinjau ulang sebelum diperbarui ke publik.
                </p>
            </div>

            <div class="p-6 sm:p-8">

                @if($event->verification_status === 'approved')
                    <div class="mb-6 p-4 rounded-xl bg-amber-50 border border-amber-200 text-amber-900">
                        <div class="flex items-center gap-2 font-bold text-sm mb-1">
                            <span class="material-symbols-outlined text-[18px] text-amber-600">info</span>
                            <span>Informasi Peninjauan Ulang Admin</span>
                        </div>
                        <p class="text-xs sm:text-sm leading-relaxed">
                            Event ini berstatus <strong>Disetujui &amp; Tayang</strong>. Apabila Anda menyimpan perubahan pada formulir ini, status pengajuan akan berubah menjadi <strong>Menunggu Verifikasi Admin</strong> untuk ditinjau kembali.
                        </p>
                    </div>
                @endif

                @if($event->verification_status === 'rejected' && $event->rejection_reason)
                    <div class="mb-6 p-4 rounded-xl bg-red-50 border border-red-200 text-red-800">
                        <div class="flex items-center gap-2 font-bold text-sm mb-1">
                            <span class="material-symbols-outlined text-[18px] text-red-600">warning</span>
                            <span>Alasan Penolakan / Revisi dari Admin:</span>
                        </div>
                        <p class="text-sm">{{ $event->rejection_reason }}</p>
                    </div>
                @endif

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

                <form action="{{ route('mitra.event.update', $event) }}" method="POST" enctype="multipart/form-data" class="space-y-8">
                    @csrf
                    @method('PUT')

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
                                       value="{{ old('title', $event->title) }}"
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
                                        <option value="{{ $cat }}" {{ old('category', $event->category) === $cat ? 'selected' : '' }}>{{ $cat }}</option>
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
                                      class="w-full p-3.5 rounded-xl bg-surface-container-low border border-surface-container-highest text-on-surface font-body-md focus:outline-none focus:ring-2 focus:ring-primary">{{ old('description', $event->description) }}</textarea>
                        </div>
                    </div>

                    <!-- BAGIAN 2: JADWAL & PENGATURAN MULTI-JENIS TIKET -->
                    <div class="space-y-5">
                        <div class="flex items-center gap-2.5 pb-2 border-b border-surface-container">
                            <span class="w-7 h-7 rounded-lg bg-primary text-on-primary text-xs font-bold flex items-center justify-center">2</span>
                            <h2 class="font-bold text-base text-on-surface">Jadwal Pelaksanaan &amp; Jenis Tiket</h2>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div class="space-y-1.5">
                                <label for="start_date" class="block font-label-lg text-label-lg text-on-surface font-semibold">
                                    Tanggal Mulai <span class="text-error">*</span>
                                </label>
                                <input type="date"
                                       id="start_date"
                                       name="start_date"
                                       value="{{ old('start_date', $startDateVal) }}"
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
                                       value="{{ old('end_date', $endDateVal) }}"
                                       class="w-full h-11 px-3.5 rounded-xl bg-surface-container-low border border-surface-container-highest text-on-surface font-body-md focus:outline-none focus:ring-2 focus:ring-primary" />
                            </div>
                        </div>

                        <!-- Pengaturan Multi-Kategori Tiket -->
                        <div class="p-4 sm:p-5 rounded-xl bg-surface-container-low border border-surface-container space-y-4">
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                <div>
                                    <h3 class="font-label-lg text-label-lg text-on-surface font-bold flex items-center gap-1.5">
                                        <span class="material-symbols-outlined text-primary text-[20px]">confirmation_number</span>
                                        <span>Kategori &amp; Harga Tiket Event <span class="text-error">*</span></span>
                                    </h3>
                                    <p class="font-body-sm text-body-sm text-on-surface-variant mt-0.5">
                                        Sesuaikan nama jenis tiket (misal: <strong>Reguler, VIP, Extra, 5k, 10k, Lansia</strong>), harga, dan kuotanya.
                                    </p>
                                </div>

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

                            <input type="hidden" id="synced-base-price" name="price" value="{{ old('price', $event->price ?? 0) }}" />
                            <input type="hidden" id="synced-total-quota" name="quota" value="{{ old('quota', $event->quota ?? '') }}" />

                            <div id="ticket-tiers-container" class="space-y-3">
                                @foreach($editTicketTypes as $idx => $tier)
                                    <div class="ticket-tier-row p-4 rounded-xl bg-surface-container-lowest border border-surface-container-highest shadow-2xs space-y-3" data-tier-index="{{ $idx }}">
                                        <div class="flex items-center justify-between gap-2">
                                            <span class="inline-flex items-center gap-1.5 text-xs font-extrabold text-primary uppercase tracking-wider tier-badge-label">
                                                <span class="w-5 h-5 rounded-full bg-primary/10 text-primary flex items-center justify-center text-[11px] tier-number">{{ $idx + 1 }}</span>
                                                <span>Jenis Tiket #{{ $idx + 1 }}</span>
                                            </span>
                                            <button type="button"
                                                    class="btn-remove-ticket-tier inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-red-50 hover:bg-red-100 text-red-700 text-xs font-bold transition cursor-pointer {{ count($editTicketTypes) <= 1 ? 'hidden' : '' }}">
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
                                                   placeholder="Contoh: Akses area utama, kursi barisan depan, free snack..."
                                                   class="tier-desc-input w-full h-9 px-3 rounded-lg bg-surface-container-low border border-surface-container-highest text-xs text-on-surface focus:outline-none focus:ring-2 focus:ring-primary" />
                                        </div>
                                    </div>
                                @endforeach
                            </div>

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

                    <!-- BAGIAN 3: LOKASI & PETA KOORDINAT GIS -->
                    <div class="space-y-4">
                        <div class="flex items-center gap-2.5 pb-2 border-b border-surface-container">
                            <span class="w-7 h-7 rounded-lg bg-primary text-on-primary text-xs font-bold flex items-center justify-center">3</span>
                            <h2 class="font-bold text-base text-on-surface">Lokasi &amp; Titik Koordinat GIS</h2>
                        </div>

                        <div class="space-y-1.5">
                            <label for="location" class="block font-label-lg text-label-lg text-on-surface font-semibold">
                                Nama Tempat / Alamat Lokasi <span class="text-error">*</span>
                            </label>
                            <input type="text"
                                   id="location"
                                   name="location"
                                   value="{{ old('location', $event->location) }}"
                                   required
                                   class="w-full h-11 px-3.5 rounded-xl bg-surface-container-low border border-surface-container-highest text-on-surface font-body-md focus:outline-none focus:ring-2 focus:ring-primary" />
                        </div>

                        <div class="space-y-3 p-4 sm:p-5 rounded-xl bg-surface-container-low border border-surface-container">
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                                <div>
                                    <label class="block font-label-lg text-label-lg text-on-surface font-bold">
                                        Titik Koordinat Lokasi di Peta <span class="text-error">*</span>
                                    </label>
                                    <p class="font-body-sm text-body-sm text-on-surface-variant">
                                        Klik pada peta, geser pin, atau cari nama lokasi untuk memperbarui koordinat event.
                                    </p>
                                </div>

                                <button type="button"
                                        id="btn-use-current-location"
                                        class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg bg-primary text-on-primary text-xs font-bold hover:bg-primary-container transition-colors self-start sm:self-auto cursor-pointer">
                                    <span class="material-symbols-outlined text-[16px]">my_location</span>
                                    <span>Lokasi Saya Saat Ini</span>
                                </button>
                            </div>

                            <div class="flex gap-2">
                                <div class="relative flex-1">
                                    <span class="material-symbols-outlined absolute left-3 top-2.5 text-on-surface-variant text-[18px]">search</span>
                                    <input type="text"
                                           id="map-search-input"
                                           placeholder="Cari tempat di Padang..."
                                           class="w-full h-10 pl-9 pr-3 rounded-lg bg-surface-container-lowest border border-surface-container-highest text-sm text-on-surface focus:outline-none focus:ring-2 focus:ring-primary" />
                                </div>
                                <button type="button"
                                        id="btn-map-search"
                                        class="px-4 h-10 rounded-lg bg-secondary text-on-secondary text-xs font-bold hover:opacity-90 transition-opacity cursor-pointer">
                                    Cari
                                </button>
                            </div>

                            <div id="mitra-event-picker-map" class="w-full h-[320px] rounded-xl overflow-hidden border border-surface-container-highest z-0"></div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-1">
                                <div>
                                    <label for="latitude" class="block font-label-md text-label-md text-on-surface font-semibold mb-1">
                                        Latitude <span class="text-error">*</span>
                                    </label>
                                    <input type="text"
                                           id="latitude"
                                           name="latitude"
                                           value="{{ old('latitude', $event->latitude) }}"
                                           placeholder="-0.947100"
                                           required
                                           class="w-full h-10 px-3 rounded-lg bg-surface-container-lowest border border-surface-container-highest text-sm text-on-surface font-mono focus:outline-none focus:ring-2 focus:ring-primary" />
                                </div>

                                <div>
                                    <label for="longitude" class="block font-label-md text-label-md text-on-surface font-semibold mb-1">
                                        Longitude <span class="text-error">*</span>
                                    </label>
                                    <input type="text"
                                           id="longitude"
                                           name="longitude"
                                           value="{{ old('longitude', $event->longitude) }}"
                                           placeholder="100.417200"
                                           required
                                           class="w-full h-10 px-3 rounded-lg bg-surface-container-lowest border border-surface-container-highest text-sm text-on-surface font-mono focus:outline-none focus:ring-2 focus:ring-primary" />
                                </div>
                            </div>

                            <p id="picker-status-text" class="text-xs text-on-surface-variant flex items-center gap-1">
                                <span class="material-symbols-outlined text-[15px] text-primary">pin_drop</span>
                                <span>Klik titik lokasi pelaksanaan event pada peta di atas.</span>
                            </p>
                        </div>
                    </div>

                    <!-- BAGIAN 4: FOTO SAMPUL INDEX & GALERI HALAMAN DETAIL EVENT -->
                    <div class="space-y-5">
                        <div class="flex items-center gap-2.5 pb-2 border-b border-surface-container">
                            <span class="w-7 h-7 rounded-lg bg-primary text-on-primary text-xs font-bold flex items-center justify-center">4</span>
                            <h2 class="font-bold text-base text-on-surface">Foto Sampul Index &amp; Galeri Halaman Detail Event</h2>
                        </div>

                        <!-- 4A. FOTO SAMPUL UTAMA (TAMPILAN INDEX) -->
                        <div class="space-y-3 p-4 sm:p-5 rounded-xl bg-surface-container-low border border-surface-container">
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                                <div>
                                    <div class="flex items-center gap-2">
                                        <span class="px-2 py-0.5 rounded bg-primary text-on-primary text-[10px] font-extrabold uppercase tracking-wider">
                                            Tampilan Index
                                        </span>
                                        <label for="cover_image" class="block font-label-lg text-label-lg text-on-surface font-bold">
                                            Foto Sampul Utama (Thumbnail Kartu Event)
                                        </label>
                                    </div>
                                    <p class="font-body-sm text-body-sm text-on-surface-variant mt-1">
                                        Unggah foto baru jika ingin mengganti foto sampul utama pada katalog event (Index). Kosongkan jika tetap memakai sampul saat ini.
                                    </p>
                                </div>
                            </div>

                            @if($currentCover)
                                <div class="grid grid-cols-1 md:grid-cols-12 gap-4 items-center p-3.5 rounded-xl bg-surface-container-lowest border border-surface-container-highest">
                                    <div class="md:col-span-5 relative rounded-xl overflow-hidden border border-surface-container aspect-video bg-surface-container">
                                        <img id="cover-preview-img" src="{{ asset('storage/' . $currentCover) }}" alt="Sampul Index Saat Ini" class="w-full h-full object-cover" />
                                        <span class="absolute top-2 left-2 px-2.5 py-0.5 rounded-md bg-primary text-on-primary text-[10px] font-extrabold shadow">
                                            Sampul Index
                                        </span>
                                    </div>

                                    <div class="md:col-span-7 space-y-2">
                                        <p id="cover-status-label" class="text-xs font-bold text-emerald-700 flex items-center gap-1">
                                            <span class="material-symbols-outlined text-[15px]">check_circle</span>
                                            <span>Foto sampul terpasang saat ini</span>
                                        </p>
                                        <label for="cover_image"
                                               class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg bg-primary text-on-primary text-xs font-bold cursor-pointer hover:bg-primary-container transition">
                                            <span class="material-symbols-outlined text-[16px]">swap_horiz</span>
                                            <span>Pilih Foto Sampul Pengganti</span>
                                        </label>
                                    </div>
                                </div>
                            @else
                                <label for="cover_image"
                                       class="flex flex-col items-center justify-center p-5 rounded-xl border-2 border-dashed border-surface-container-highest bg-surface-container-lowest hover:bg-surface-container transition-colors cursor-pointer text-center">
                                    <span class="material-symbols-outlined text-primary text-[28px] mb-1">image</span>
                                    <p class="text-sm font-bold text-on-surface">Pilih 1 Foto Sampul Utama untuk tampilan Index</p>
                                    <p class="text-xs text-on-surface-variant mt-0.5">JPG, PNG, WEBP (Maks. 2MB)</p>
                                </label>
                            @endif

                            <input type="file"
                                   id="cover_image"
                                   name="image"
                                   accept="image/jpeg,image/png,image/webp"
                                   class="hidden" />
                        </div>

                        <!-- 4B. GALERI BANYAK FOTO (TAMPILAN SHOW / DETAIL EVENT) -->
                        <div class="space-y-4 p-4 sm:p-5 rounded-xl bg-surface-container-low border border-surface-container">
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                                <div>
                                    <div class="flex items-center gap-2">
                                        <span class="px-2 py-0.5 rounded bg-secondary text-on-secondary text-[10px] font-extrabold uppercase tracking-wider">
                                            Tampilan Show / Detail
                                        </span>
                                        <label class="block font-label-lg text-label-lg text-on-surface font-bold">
                                            Galeri Banyak Foto Event (Maksimal 10 Foto)
                                        </label>
                                    </div>
                                    <p class="font-body-sm text-body-sm text-on-surface-variant mt-1">
                                        Hapus foto galeri lama yang tidak diinginkan atau tambahkan beberapa foto baru sekaligus untuk halaman detail event.
                                    </p>
                                </div>
                                <span id="photo-counter-badge" class="px-2.5 py-1 rounded-full bg-secondary/15 text-secondary text-xs font-bold w-fit shrink-0">
                                    0 Foto Baru Dipilih
                                </span>
                            </div>

                            @if(count($existingGallery) > 0)
                            <div>
                                <p class="text-xs font-bold text-on-surface mb-2">Foto Galeri Tersimpan Saat Ini:</p>
                                <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-3" id="existing-photos-grid">
                                    @foreach($existingGallery as $idx => $photoPath)
                                    <div class="relative rounded-xl overflow-hidden border border-surface-container-highest bg-surface-container-lowest shadow-sm aspect-square existing-photo-card">
                                        <img src="{{ asset('storage/' . $photoPath) }}" alt="Foto Galeri {{ $idx + 1 }}" class="w-full h-full object-cover" />
                                        <input type="hidden" name="existing_photos[]" value="{{ $photoPath }}" />
                                        <span class="absolute top-2 left-2 px-2 py-0.5 rounded bg-secondary text-on-secondary text-[10px] font-bold shadow">
                                            Galeri #{{ $idx + 1 }}
                                        </span>
                                        <button type="button"
                                                onclick="this.closest('.existing-photo-card').remove()"
                                                title="Hapus foto tersimpan ini"
                                                class="absolute top-2 right-2 w-7 h-7 rounded-full bg-red-600 hover:bg-red-700 text-white flex items-center justify-center shadow cursor-pointer">
                                            <span class="material-symbols-outlined text-[16px]">delete</span>
                                        </button>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                            @endif

                            <div>
                                <label for="photos"
                                       id="photo-dropzone"
                                       class="flex flex-col items-center justify-center p-5 rounded-xl border-2 border-dashed border-surface-container-highest bg-surface-container-lowest hover:bg-surface-container transition-colors cursor-pointer text-center">
                                    <span class="material-symbols-outlined text-secondary text-[28px] mb-1">add_photo_alternate</span>
                                    <p class="text-sm font-bold text-on-surface">Klik untuk menambah banyak foto galeri baru sekaligus</p>
                                    <p class="text-xs text-on-surface-variant mt-0.5">JPG, PNG, WEBP (Maks. 2MB per foto)</p>
                                </label>

                                <input type="file"
                                       id="photos"
                                       name="photos[]"
                                       accept="image/jpeg,image/png,image/webp"
                                       multiple
                                       class="hidden" />

                                <div id="photos-preview-grid" class="hidden grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-3 pt-3"></div>
                            </div>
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
                            <span class="material-symbols-outlined text-[20px]">save</span>
                            <span>Simpan &amp; Ajukan Verifikasi Admin</span>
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
    // ==================== 0. PENGATURAN MULTI-JENIS TIKET DINAMIS ====================
    const tiersContainer      = document.getElementById('ticket-tiers-container');
    const btnAddTicketTier    = document.getElementById('btn-add-ticket-tier');
    const presetButtons       = document.querySelectorAll('[data-add-ticket-preset]');
    const syncedBasePriceEl   = document.getElementById('synced-base-price');
    const syncedTotalQuotaEl  = document.getElementById('synced-total-quota');
    const summaryTierCountEl  = document.getElementById('summary-tier-count');
    const summaryPriceRangeEl = document.getElementById('summary-price-range');
    const estimateEl          = document.getElementById('ticket-revenue-estimate');

    const reindexAndRecalculateTickets = () => {
        const rows = tiersContainer.querySelectorAll('.ticket-tier-row');
        let totalQuota     = 0;
        let hasAnyQuota    = false;
        let minPrice       = Infinity;
        let maxPrice       = 0;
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

        if (syncedBasePriceEl) syncedBasePriceEl.value = minPrice;
        if (syncedTotalQuotaEl) syncedTotalQuotaEl.value = hasAnyQuota ? totalQuota : '';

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
                       placeholder="Contoh: Akses area utama, kursi barisan depan, free snack..."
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

    // ==================== 1A. PREVIEW PENGGANTI FOTO SAMPUL INDEX ====================
    const coverInput      = document.getElementById('cover_image');
    const coverPreviewImg = document.getElementById('cover-preview-img');
    const coverStatusLbl  = document.getElementById('cover-status-label');

    if (coverInput) {
        coverInput.addEventListener('change', (e) => {
            const file = e.target.files && e.target.files[0];
            if (!file || !file.type.startsWith('image/')) return;
            const reader = new FileReader();
            reader.onload = (ev) => {
                if (coverPreviewImg) coverPreviewImg.src = ev.target.result;
                if (coverStatusLbl) {
                    coverStatusLbl.innerHTML = `<span class="material-symbols-outlined text-[15px]">check_circle</span>
                        <span>Sampul baru dipilih: ${file.name}</span>`;
                }
            };
            reader.readAsDataURL(file);
        });
    }

    // ==================== 1B. MULTI-PHOTO UPLOAD & PREVIEW ====================
    const photoInput   = document.getElementById('photos');
    const dropzone     = document.getElementById('photo-dropzone');
    const previewGrid  = document.getElementById('photos-preview-grid');
    const counterBadge = document.getElementById('photo-counter-badge');
    const maxPhotos    = 10;
    let fileBuffer     = new DataTransfer();

    const syncAndRenderPhotos = () => {
        photoInput.files = fileBuffer.files;
        const count = fileBuffer.files.length;
        counterBadge.textContent = `${count} Foto Baru Dipilih`;

        previewGrid.innerHTML = '';
        if (count === 0) {
            previewGrid.classList.add('hidden');
            previewGrid.classList.remove('grid');
            return;
        }

        previewGrid.classList.remove('hidden');
        previewGrid.classList.add('grid');

        Array.from(fileBuffer.files).forEach((file, index) => {
            const reader = new FileReader();
            reader.onload = (e) => {
                const card = document.createElement('div');
                card.className = 'relative rounded-xl overflow-hidden border border-surface-container-highest bg-surface-container-lowest shadow-sm aspect-square';
                card.innerHTML = `
                    <img src="${e.target.result}" alt="${file.name}" class="w-full h-full object-cover" />
                    <span class="absolute top-2 left-2 px-2 py-0.5 rounded bg-emerald-600 text-white text-[10px] font-bold shadow">
                        Baru #${index + 1}
                    </span>
                    <button type="button"
                            data-remove-index="${index}"
                            title="Batal unggah foto ini"
                            class="absolute top-2 right-2 w-7 h-7 rounded-full bg-red-600 hover:bg-red-700 text-white flex items-center justify-center shadow cursor-pointer">
                        <span class="material-symbols-outlined text-[16px]">close</span>
                    </button>
                    <div class="absolute bottom-0 inset-x-0 bg-black/60 text-white text-[10px] px-2 py-1 truncate">
                        ${file.name}
                    </div>
                `;
                previewGrid.appendChild(card);
            };
            reader.readAsDataURL(file);
        });
    };

    const addFilesToBuffer = (filesList) => {
        for (const file of Array.from(filesList)) {
            if (!file.type.startsWith('image/')) continue;
            if (fileBuffer.files.length >= maxPhotos) {
                alert(`Maksimal ${maxPhotos} foto baru.`);
                break;
            }
            const exists = Array.from(fileBuffer.files).some(
                f => f.name === file.name && f.size === file.size
            );
            if (!exists) {
                fileBuffer.items.add(file);
            }
        }
        syncAndRenderPhotos();
    };

    photoInput.addEventListener('change', (e) => addFilesToBuffer(e.target.files));

    previewGrid.addEventListener('click', (e) => {
        const btn = e.target.closest('[data-remove-index]');
        if (!btn) return;
        const removeIdx = parseInt(btn.dataset.removeIndex, 10);
        const nextBuffer = new DataTransfer();
        Array.from(fileBuffer.files).forEach((file, idx) => {
            if (idx !== removeIdx) nextBuffer.items.add(file);
        });
        fileBuffer = nextBuffer;
        syncAndRenderPhotos();
    });

    dropzone.addEventListener('dragover', (e) => {
        e.preventDefault();
        dropzone.classList.add('border-primary', 'bg-primary/5');
    });
    dropzone.addEventListener('dragleave', () => {
        dropzone.classList.remove('border-primary', 'bg-primary/5');
    });
    dropzone.addEventListener('drop', (e) => {
        e.preventDefault();
        dropzone.classList.remove('border-primary', 'bg-primary/5');
        if (e.dataTransfer.files && e.dataTransfer.files.length > 0) {
            addFilesToBuffer(e.dataTransfer.files);
        }
    });

    // ==================== 2. PETA LEAFLET KOORDINAT ====================
    const latInput    = document.getElementById('latitude');
    const lngInput    = document.getElementById('longitude');
    const statusText  = document.getElementById('picker-status-text');
    const searchInput = document.getElementById('map-search-input');
    const searchBtn   = document.getElementById('btn-map-search');
    const locateBtn   = document.getElementById('btn-use-current-location');

    const defaultLat = -0.9471;
    const defaultLng = 100.4172;

    const initialLat = parseFloat(latInput.value);
    const initialLng = parseFloat(lngInput.value);
    const hasInitial = !isNaN(initialLat) && !isNaN(initialLng);

    const map = L.map('mitra-event-picker-map').setView(
        hasInitial ? [initialLat, initialLng] : [defaultLat, defaultLng],
        hasInitial ? 15 : 13
    );

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; OpenStreetMap'
    }).addTo(map);

    let marker = null;

    const setCoordinate = (lat, lng, zoomTo = false) => {
        const fixedLat = Number(lat).toFixed(6);
        const fixedLng = Number(lng).toFixed(6);

        latInput.value = fixedLat;
        lngInput.value = fixedLng;

        if (marker) {
            marker.setLatLng([fixedLat, fixedLng]);
        } else {
            marker = L.marker([fixedLat, fixedLng], { draggable: true }).addTo(map);
            marker.on('dragend', (e) => {
                const pos = e.target.getLatLng();
                setCoordinate(pos.lat, pos.lng, false);
            });
        }

        marker.bindPopup(`<b>Lokasi Event Dipilih</b><br>Lat: ${fixedLat}, Lng: ${fixedLng}`).openPopup();

        if (zoomTo) {
            map.setView([fixedLat, fixedLng], 16);
        }

        statusText.innerHTML = `<span class="material-symbols-outlined text-[15px] text-emerald-600">check_circle</span>
            <span class="text-emerald-700 font-medium">Koordinat terkunci: ${fixedLat}, ${fixedLng}</span>`;
    };

    if (hasInitial) {
        setCoordinate(initialLat, initialLng, false);
    }

    map.on('click', (e) => setCoordinate(e.latlng.lat, e.latlng.lng, false));

    const syncFromManualInput = () => {
        const lat = parseFloat(latInput.value);
        const lng = parseFloat(lngInput.value);
        if (!isNaN(lat) && !isNaN(lng) && lat >= -90 && lat <= 90 && lng >= -180 && lng <= 180) {
            setCoordinate(lat, lng, true);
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
            (pos) => setCoordinate(pos.coords.latitude, pos.coords.longitude, true),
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
                setCoordinate(data[0].lat, data[0].lon, true);
            } else {
                alert('Lokasi tidak ditemukan. Silakan klik titik lokasi langsung di peta.');
            }
        } catch (err) {
            alert('Gagal mencari lokasi. Silakan klik titik lokasi langsung di peta.');
        } finally {
            searchBtn.disabled = false;
            searchBtn.textContent = 'Cari';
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
