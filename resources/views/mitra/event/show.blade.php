@extends('layouts.dashboard')

@section('title', 'Detail Tiket & Event - ' . $event->title)

@section('content')
@php
    $photosList = is_array($event->photos) && count($event->photos) > 0
        ? $event->photos
        : ($event->cover_path ? [$event->cover_path] : []);
    $coverPath  = $event->cover_path ?: ($photosList[0] ?? null);
    $coverUrl   = $coverPath ? asset('storage/' . $coverPath) : null;

    if ($event->verification_status === 'approved') {
        $badgeClass = 'bg-emerald-50 text-emerald-700 border-emerald-200';
        $badgeText  = 'Disetujui & Tayang';
    } elseif ($event->verification_status === 'rejected') {
        $badgeClass = 'bg-red-50 text-red-700 border-red-200';
        $badgeText  = 'Ditolak / Perlu Revisi';
    } else {
        $badgeClass = 'bg-amber-50 text-amber-700 border-amber-200';
        $badgeText  = 'Menunggu Verifikasi Admin';
    }

    // Ambil seluruh variasi tiket yang tersimpan di MitraEvent (baik array maupun JSON string)
    $rawSavedTiers = is_array($event->ticket_types)
        ? $event->ticket_types
        : (is_string($event->ticket_types) ? json_decode($event->ticket_types, true) : []);

    $incomingCollection = collect($ticketTypes ?? []);
    $isGenericFallback  = $incomingCollection->count() <= 1
        && in_array(
            strtolower(trim((string) ($incomingCollection->first()->name ?? ''))),
            ['', 'tiket / voucher reguler', 'tiket reguler / umum'],
            true
        );

    // Gunakan variasi terbaru dari $event->ticket_types jika status masih pending/rejected
    // atau jika controller hanya mengirim 1 fallback default
    if (is_array($rawSavedTiers) && count($rawSavedTiers) > 0 && ($event->verification_status !== 'approved' || $isGenericFallback)) {
        $existingByName = $incomingCollection->keyBy(fn ($item) => strtolower(trim((string) ($item->name ?? ''))));
        $displayTicketTypes = collect();

        foreach ($rawSavedTiers as $idx => $tier) {
            $tName = trim((string) ($tier['name'] ?? 'Tiket #' . ($idx + 1)));
            if ($tName === '') {
                continue;
            }

            $matched    = $existingByName->get(strtolower($tName));
            $tPrice     = (float) ($tier['price'] ?? 0);
            $tQuota     = (isset($tier['quota']) && $tier['quota'] !== '' && $tier['quota'] !== null)
                ? (int) $tier['quota']
                : null;
            $tSold      = $matched ? (int) ($matched->sold ?? 0) : 0;
            $tRevenue   = $matched ? (float) ($matched->revenue ?? 0) : 0.0;
            $tRemaining = is_null($tQuota) ? null : max(0, $tQuota - $tSold);
            $tPercent   = ($tQuota && $tQuota > 0) ? min(100, round(($tSold / $tQuota) * 100)) : 0;

            $displayTicketTypes->push((object) [
                'id'          => $matched->id ?? ($idx + 1),
                'name'        => $tName,
                'description' => $tier['description'] ?? null,
                'price'       => $tPrice,
                'quota'       => $tQuota,
                'sold'        => $tSold,
                'remaining'   => $tRemaining,
                'percent'     => $tPercent,
                'revenue'     => $tRevenue,
                'is_active'   => $event->verification_status === 'approved',
            ]);
        }
    } else {
        $displayTicketTypes = $incomingCollection;
    }
@endphp

<div class="w-full bg-surface min-h-screen py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

        <!-- Breadcrumb & Navigasi -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-on-surface-variant text-xs sm:text-sm">
                <a href="{{ route('mitra.dashboard') }}" class="hover:text-primary transition-colors">Dashboard</a>
                <span class="material-symbols-outlined text-[15px]">chevron_right</span>
                <a href="{{ route('mitra.event.index') }}" class="hover:text-primary transition-colors">Event Saya</a>
                <span class="material-symbols-outlined text-[15px]">chevron_right</span>
                <span class="text-primary font-bold truncate max-w-[240px]">{{ $event->title }}</span>
            </nav>

            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('mitra.event.index') }}"
                   class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-surface-container text-on-surface text-xs font-bold hover:bg-surface-container-high transition">
                    <span class="material-symbols-outlined text-[16px]">arrow_back</span>
                    <span>Kembali</span>
                </a>

                <a href="{{ route('mitra.event.edit', $event) }}"
                   class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-secondary text-on-secondary text-xs font-bold shadow-sm hover:opacity-95 transition">
                    <span class="material-symbols-outlined text-[16px]">edit</span>
                    <span>{{ $event->verification_status === 'approved' ? 'Edit Event (Tinjau Ulang)' : 'Edit Pengajuan' }}</span>
                </a>

                @if(!empty($sales['public_slug']))
                    <a href="{{ route('event.show', $sales['public_slug']) }}"
                       target="_blank"
                       class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-primary text-on-primary text-xs font-bold shadow-sm hover:bg-primary-container transition">
                        <span class="material-symbols-outlined text-[16px]">open_in_new</span>
                        <span>Lihat Halaman Publik</span>
                    </a>
                @endif
            </div>
        </div>

        <!-- Alert Catatan Penolakan Admin (Jika Ditolak) -->
        @if($event->verification_status === 'rejected' && !empty($event->rejection_reason))
            <div class="p-4 rounded-2xl bg-red-50 border border-red-200 text-red-800 flex items-start gap-3">
                <span class="material-symbols-outlined text-red-600 text-[22px] mt-0.5">warning</span>
                <div class="text-xs sm:text-sm">
                    <p class="font-bold">Catatan Revisi dari Admin:</p>
                    <p class="mt-0.5 leading-relaxed">{{ $event->rejection_reason }}</p>
                </div>
            </div>
        @endif

        <!-- Header Card Detail Event -->
        <div class="bg-surface-container-lowest rounded-2xl shadow-sm overflow-hidden border border-surface-container/60">
            <div class="grid grid-cols-1 lg:grid-cols-12">
                <!-- Thumbnail Poster & Galeri Mini -->
                <div class="lg:col-span-4 bg-surface-container flex flex-col justify-between relative">
                    <div class="relative min-h-[220px] flex-1">
                        @if($coverUrl)
                            <img src="{{ $coverUrl }}" alt="{{ $event->title }}" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full min-h-[220px] flex flex-col items-center justify-center text-on-surface-variant">
                                <span class="material-symbols-outlined text-[42px] mb-1">festival</span>
                                <span class="text-xs">Tidak ada poster</span>
                            </div>
                        @endif
                        <span class="absolute top-3 left-3 px-3 py-1 rounded-full text-xs font-bold border shadow-sm {{ $badgeClass }}">
                            {{ $badgeText }}
                        </span>
                    </div>

                    @if(count($photosList) > 1)
                        <div class="p-2.5 bg-surface-container-low border-t border-surface-container flex items-center gap-2 overflow-x-auto">
                            @foreach($photosList as $gIdx => $gPath)
                                <a href="{{ asset('storage/' . $gPath) }}"
                                   target="_blank"
                                   title="Lihat Foto Galeri #{{ $gIdx + 1 }}"
                                   class="w-12 h-12 rounded-lg overflow-hidden border border-surface-container-highest shrink-0 hover:opacity-85 transition">
                                    <img src="{{ asset('storage/' . $gPath) }}" alt="Galeri {{ $gIdx + 1 }}" class="w-full h-full object-cover">
                                </a>
                            @endforeach
                        </div>
                    @endif
                </div>

                <!-- Informasi Utama Event -->
                <div class="lg:col-span-8 p-6 sm:p-7 flex flex-col justify-between space-y-4">
                    <div>
                        <div class="flex flex-wrap items-center gap-2 mb-1.5">
                            <span class="px-2.5 py-0.5 rounded-md bg-primary/10 text-primary text-xs font-bold">
                                {{ $event->category ?? 'Event Wisata & Budaya' }}
                            </span>
                            <span class="text-xs text-on-surface-variant font-mono">
                                ID Pengajuan: #{{ $event->id }}
                            </span>
                        </div>

                        <h1 class="text-xl sm:text-2xl font-extrabold text-on-surface tracking-tight">
                            {{ $event->title }}
                        </h1>

                        @if($event->description)
                            <p class="text-sm text-on-surface-variant mt-2 line-clamp-3 leading-relaxed">
                                {{ $event->description }}
                            </p>
                        @endif
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 pt-4 border-t border-surface-container text-xs">
                        <div class="flex items-start gap-2.5">
                            <span class="material-symbols-outlined text-primary text-[20px]">calendar_month</span>
                            <div>
                                <p class="text-on-surface-variant">Tanggal Pelaksanaan</p>
                                <p class="font-bold text-on-surface mt-0.5">
                                    {{ $event->start_date ? \Carbon\Carbon::parse($event->start_date)->translatedFormat('d M Y') : '-' }}
                                    @if($event->end_date && $event->end_date != $event->start_date)
                                        - {{ \Carbon\Carbon::parse($event->end_date)->translatedFormat('d M Y') }}
                                    @endif
                                </p>
                            </div>
                        </div>

                        <div class="flex items-start gap-2.5">
                            <span class="material-symbols-outlined text-secondary text-[20px]">pin_drop</span>
                            <div>
                                <p class="text-on-surface-variant">Lokasi Acara</p>
                                <p class="font-bold text-on-surface mt-0.5">{{ $event->location ?? '-' }}</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-2.5">
                            <span class="material-symbols-outlined text-emerald-600 text-[20px]">my_location</span>
                            <div>
                                <p class="text-on-surface-variant">Koordinat GPS (GIS)</p>
                                <p class="font-mono font-bold text-on-surface mt-0.5">
                                    {{ $event->latitude ?? '-' }}, {{ $event->longitude ?? '-' }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- 4 KPI Ringkasan Penjualan Tiket Event Ini -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-surface-container-lowest p-5 rounded-2xl shadow-sm border border-surface-container/60">
                <div class="flex items-center justify-between">
                    <p class="text-xs font-bold uppercase tracking-wider text-on-surface-variant">Tiket Terjual</p>
                    <div class="w-9 h-9 rounded-lg bg-primary-fixed text-primary flex items-center justify-center">
                        <span class="material-symbols-outlined text-[20px]">confirmation_number</span>
                    </div>
                </div>
                <p class="text-3xl font-extrabold text-on-surface mt-2">
                    {{ number_format($sales['sold_count'] ?? 0) }}
                </p>
                <p class="text-xs text-on-surface-variant mt-1">
                    Okupansi: <strong class="text-primary">{{ $sales['occupancy_pct'] ?? 0 }}%</strong> dari kuota
                </p>
            </div>

            <div class="bg-surface-container-lowest p-5 rounded-2xl shadow-sm border border-surface-container/60">
                <div class="flex items-center justify-between">
                    <p class="text-xs font-bold uppercase tracking-wider text-on-surface-variant">Sisa Kuota</p>
                    <div class="w-9 h-9 rounded-lg bg-secondary-fixed text-secondary flex items-center justify-center">
                        <span class="material-symbols-outlined text-[20px]">event_seat</span>
                    </div>
                </div>
                <p class="text-3xl font-extrabold text-on-surface mt-2">
                    {{ is_null($sales['remaining_quota']) ? 'Bebas' : number_format($sales['remaining_quota']) }}
                </p>
                <p class="text-xs text-on-surface-variant mt-1">
                    Total kuota: <strong>{{ is_null($sales['total_quota']) ? 'Tidak terbatas' : number_format($sales['total_quota']) . ' tiket' }}</strong>
                </p>
            </div>

            <div class="bg-surface-container-lowest p-5 rounded-2xl shadow-sm border border-surface-container/60">
                <div class="flex items-center justify-between">
                    <p class="text-xs font-bold uppercase tracking-wider text-on-surface-variant">Pendapatan Event</p>
                    <div class="w-9 h-9 rounded-lg bg-emerald-100 text-emerald-700 flex items-center justify-center">
                        <span class="material-symbols-outlined text-[20px]">payments</span>
                    </div>
                </div>
                <p class="text-2xl font-extrabold text-emerald-700 mt-2">
                    Rp {{ number_format($sales['revenue'] ?? 0, 0, ',', '.') }}
                </p>
                <p class="text-xs text-on-surface-variant mt-1">Dari transaksi terverifikasi lunas</p>
            </div>

            <div class="bg-surface-container-lowest p-5 rounded-2xl shadow-sm border border-surface-container/60">
                <div class="flex items-center justify-between">
                    <p class="text-xs font-bold uppercase tracking-wider text-on-surface-variant">Transaksi Sukses</p>
                    <div class="w-9 h-9 rounded-lg bg-surface-container-high text-primary flex items-center justify-center">
                        <span class="material-symbols-outlined text-[20px]">receipt_long</span>
                    </div>
                </div>
                <p class="text-3xl font-extrabold text-on-surface mt-2">
                    {{ number_format($sales['tx_count'] ?? 0) }}
                </p>
                <p class="text-xs text-on-surface-variant mt-1">Pesanan e-tiket selesai bayar</p>
            </div>
        </div>

        <!-- Tabel Rincian Kategori / Jenis Tiket -->
        <div class="bg-surface-container-lowest rounded-2xl shadow-sm overflow-hidden border border-surface-container/60">
            <div class="p-6 border-b border-surface-container flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                <div>
                    <h2 class="text-lg font-bold text-on-surface flex items-center gap-2">
                        <span class="material-symbols-outlined text-primary text-[22px]">sell</span>
                        <span>Rincian Kategori &amp; Penjualan Tiket ({{ $displayTicketTypes->count() }} Jenis)</span>
                    </h2>
                    <p class="text-xs text-on-surface-variant mt-0.5">
                        Breakdown jumlah tiket terjual, sisa kuota, dan pendapatan per jenis tiket
                    </p>
                </div>

                @if($event->verification_status === 'pending' && !empty($publicEvent))
                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-amber-50 border border-amber-200 text-amber-800 text-xs font-bold">
                        <span class="material-symbols-outlined text-[16px] text-amber-600">schedule</span>
                        <span>Perubahan tiket terbaru menunggu persetujuan Admin</span>
                    </span>
                @endif
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="bg-surface-container-low text-xs font-bold text-on-surface-variant uppercase tracking-wider border-b border-surface-container">
                            <th class="py-3.5 px-5">Jenis / Kategori Tiket</th>
                            <th class="py-3.5 px-4">Harga Satuan</th>
                            <th class="py-3.5 px-4 text-center">Kuota</th>
                            <th class="py-3.5 px-4 text-center">Terjual</th>
                            <th class="py-3.5 px-4 text-center">Sisa</th>
                            <th class="py-3.5 px-4 min-w-[160px]">Progres Penjualan</th>
                            <th class="py-3.5 px-5 text-right">Pendapatan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-surface-container">
                        @foreach($displayTicketTypes as $t)
                        <tr class="hover:bg-surface-container-low/50 transition">
                            <td class="py-4 px-5">
                                <p class="font-bold text-on-surface">{{ $t->name }}</p>
                                @if(!empty($t->description))
                                    <p class="text-xs text-on-surface-variant mt-0.5">{{ $t->description }}</p>
                                @endif
                                <span class="inline-block mt-1 text-[10px] font-bold px-2 py-0.5 rounded {{ $t->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">
                                    {{ $t->is_active ? 'Aktif Dijual' : 'Menunggu Verifikasi Admin' }}
                                </span>
                            </td>
                            <td class="py-4 px-4 font-semibold text-on-surface whitespace-nowrap">
                                {{ $t->price > 0 ? 'Rp ' . number_format($t->price, 0, ',', '.') : 'Gratis' }}
                            </td>
                            <td class="py-4 px-4 text-center font-medium text-on-surface">
                                {{ is_null($t->quota) ? '∞' : number_format($t->quota) }}
                            </td>
                            <td class="py-4 px-4 text-center">
                                <span class="px-2.5 py-1 rounded-full bg-primary/10 text-primary font-extrabold text-xs">
                                    {{ number_format($t->sold) }}
                                </span>
                            </td>
                            <td class="py-4 px-4 text-center font-semibold text-on-surface">
                                {{ is_null($t->remaining) ? '∞' : number_format($t->remaining) }}
                            </td>
                            <td class="py-4 px-4">
                                @if(!is_null($t->quota) && $t->quota > 0)
                                    <div class="flex items-center gap-2">
                                        <div class="flex-1 h-2 rounded-full bg-surface-container overflow-hidden">
                                            <div class="h-full bg-emerald-600 rounded-full" style="width: {{ $t->percent }}%"></div>
                                        </div>
                                        <span class="text-xs font-bold text-on-surface w-9 text-right">{{ $t->percent }}%</span>
                                    </div>
                                @else
                                    <span class="text-xs text-on-surface-variant">-</span>
                                @endif
                            </td>
                            <td class="py-4 px-5 text-right font-extrabold text-emerald-700 whitespace-nowrap">
                                Rp {{ number_format($t->revenue, 0, ',', '.') }}
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Tabel Daftar Transaksi Pembelian Tiket -->
        <div class="bg-surface-container-lowest rounded-2xl shadow-sm overflow-hidden border border-surface-container/60">
            <div class="p-6 border-b border-surface-container flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div>
                    <h2 class="text-lg font-bold text-on-surface flex items-center gap-2">
                        <span class="material-symbols-outlined text-secondary text-[22px]">groups</span>
                        <span>Daftar Pemesanan &amp; Pembeli Tiket</span>
                    </h2>
                    <p class="text-xs text-on-surface-variant mt-0.5">
                        Riwayat transaksi pengunjung yang memesan tiket event ini
                    </p>
                </div>

                @php
                    $payTabs = [
                        'all'     => 'Semua',
                        'paid'    => 'Lunas',
                        'pending' => 'Pending',
                        'expired' => 'Kedaluwarsa',
                    ];
                @endphp
                <div class="flex flex-wrap items-center gap-1.5">
                    @foreach($payTabs as $pKey => $pLabel)
                        <a href="{{ route('mitra.event.show', [$event, 'payment' => $pKey]) }}"
                           class="px-3 py-1.5 rounded-lg text-xs font-bold transition {{ ($payFilter ?? 'all') === $pKey ? 'bg-primary text-on-primary' : 'bg-surface-container text-on-surface-variant hover:text-primary' }}">
                            {{ $pLabel }}
                        </a>
                    @endforeach
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="bg-surface-container-low text-xs font-bold text-on-surface-variant uppercase tracking-wider border-b border-surface-container">
                            <th class="py-3.5 px-5">Kode Booking</th>
                            <th class="py-3.5 px-4">Nama Pemesan &amp; Kontak</th>
                            <th class="py-3.5 px-4 text-center">Jumlah Tiket</th>
                            <th class="py-3.5 px-4">Total Bayar</th>
                            <th class="py-3.5 px-4">Waktu Pesan</th>
                            <th class="py-3.5 px-5 text-right">Status Pembayaran</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-surface-container">
                        @forelse($bookings as $b)
                            @php
                                $st = $b->payment_status ?? 'pending';
                                $stClass = match($st) {
                                    'paid'    => 'bg-emerald-100 text-emerald-800',
                                    'pending' => 'bg-amber-100 text-amber-800',
                                    'expired' => 'bg-gray-200 text-gray-700',
                                    default   => 'bg-red-100 text-red-800',
                                };
                                $stText = match($st) {
                                    'paid'    => 'Lunas',
                                    'pending' => 'Menunggu Bayar',
                                    'expired' => 'Kedaluwarsa',
                                    default   => 'Gagal',
                                };
                            @endphp
                            <tr class="hover:bg-surface-container-low/50 transition">
                                <td class="py-3.5 px-5 font-mono font-bold text-xs text-primary whitespace-nowrap">
                                    {{ $b->booking_code }}
                                </td>
                                <td class="py-3.5 px-4">
                                    <p class="font-bold text-on-surface">{{ $b->customer_name ?? '-' }}</p>
                                    <p class="text-xs text-on-surface-variant">
                                        {{ $b->customer_email ?? '-' }} • {{ $b->customer_phone ?? '-' }}
                                    </p>
                                </td>
                                <td class="py-3.5 px-4 text-center font-extrabold text-on-surface">
                                    {{ $b->ticket_qty }}x
                                </td>
                                <td class="py-3.5 px-4 whitespace-nowrap">
                                    <p class="font-bold text-on-surface">
                                        Rp {{ number_format($b->total_amount ?? 0, 0, ',', '.') }}
                                    </p>
                                    <p class="text-[11px] text-on-surface-variant uppercase">
                                        {{ $b->payment_method ?? 'QRIS' }}
                                    </p>
                                </td>
                                <td class="py-3.5 px-4 text-xs text-on-surface-variant whitespace-nowrap">
                                    {{ \Carbon\Carbon::parse($b->created_at)->translatedFormat('d M Y, H:i') }}
                                </td>
                                <td class="py-3.5 px-5 text-right whitespace-nowrap">
                                    <span class="px-2.5 py-1 rounded-full text-xs font-bold {{ $stClass }}">
                                        {{ $stText }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-12 text-center text-on-surface-variant text-sm">
                                    Belum ada transaksi pembelian tiket pada kategori ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Tabel Kode E-Tiket Pengunjung (Lunas) -->
        @if(isset($ticketHolder) && $ticketHolder->count() > 0)
        <div class="bg-surface-container-lowest rounded-2xl shadow-sm overflow-hidden border border-surface-container/60">
            <div class="p-6 border-b border-surface-container">
                <h2 class="text-lg font-bold text-on-surface flex items-center gap-2">
                    <span class="material-symbols-outlined text-primary text-[22px]">qr_code_2</span>
                    <span>Daftar E-Tiket Terbit ({{ $ticketHolder->count() }} Tiket Terbaru)</span>
                </h2>
                <p class="text-xs text-on-surface-variant mt-0.5">
                    Kode e-tiket valid milik pengunjung yang telah melunasi pembayaran
                </p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="bg-surface-container-low text-xs font-bold text-on-surface-variant uppercase tracking-wider border-b border-surface-container">
                            <th class="py-3 px-5">Kode Tiket</th>
                            <th class="py-3 px-4">Pemegang Tiket</th>
                            <th class="py-3 px-4">Kategori</th>
                            <th class="py-3 px-4">Gate Masuk</th>
                            <th class="py-3 px-5 text-right">Status Check-In</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-surface-container text-xs">
                        @foreach($ticketHolder as $tItem)
                        <tr class="hover:bg-surface-container-low/50">
                            <td class="py-3 px-5 font-mono font-bold text-primary">
                                {{ $tItem->ticket_code ?? '-' }}
                            </td>
                            <td class="py-3 px-4">
                                <p class="font-bold text-on-surface">{{ $tItem->holder_name ?? $tItem->customer_name ?? '-' }}</p>
                                @if(!empty($tItem->holder_nik))
                                    <p class="text-on-surface-variant font-mono">NIK: {{ $tItem->holder_nik }}</p>
                                @endif
                            </td>
                            <td class="py-3 px-4 font-semibold text-on-surface">
                                {{ $tItem->ticket_type_name ?? 'Tiket Umum' }}
                            </td>
                            <td class="py-3 px-4 text-on-surface-variant">
                                {{ $tItem->gate_assigned ?? 'Gate Utama' }}
                            </td>
                            <td class="py-3 px-5 text-right">
                                @if(in_array($tItem->check_in_status ?? 'not_used', ['checked_in', 'used'], true))
                                    <span class="px-2.5 py-1 rounded-full bg-emerald-100 text-emerald-800 font-bold">
                                        Sudah Check-In
                                    </span>
                                @else
                                    <span class="px-2.5 py-1 rounded-full bg-surface-container text-on-surface-variant font-semibold">
                                        Belum Digunakan
                                    </span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @endif

    </div>
</div>
@endsection
