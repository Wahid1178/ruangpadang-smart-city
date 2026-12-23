@extends('layouts.dashboard')

@section('title', 'Ringkasan Eksekutif — Smart City Command Center')

@section('content')
@php
    use Illuminate\Support\Facades\DB;
    use Illuminate\Support\Facades\Schema;
    use Illuminate\Support\Facades\Route;
    use Carbon\Carbon;

    // ------------------------------------------------------------------
    // 1. E-Tiket, Omzet, Check-In
    // ------------------------------------------------------------------
    $totalTicketsSold      = 0;
    $checkedInTicketsCount = 0;
    $totalTicketRevenue    = 0;
    $paidBookingsCount     = 0;
    $recentTicketLogs      = collect();
    $tiketPerHari          = collect();
    $omzetPerHari          = collect();
    $tiketPerEvent         = collect();
    $statusBooking         = collect();
    $mulaiTren             = now()->subDays(6)->toDateString();

    if (Schema::hasTable('event_bookings')) {
        $totalTicketRevenue = (float) DB::table('event_bookings')
            ->where('payment_status', 'paid')
            ->sum('total_amount');

        $paidBookingsCount = DB::table('event_bookings')
            ->where('payment_status', 'paid')
            ->count();

        $omzetPerHari = DB::table('event_bookings')
            ->where('payment_status', 'paid')
            ->whereDate('created_at', '>=', $mulaiTren)
            ->selectRaw('DATE(created_at) as tgl, SUM(total_amount) as total')
            ->groupBy('tgl')
            ->pluck('total', 'tgl');

        $statusBooking = DB::table('event_bookings')
            ->selectRaw('payment_status, COUNT(*) as jumlah')
            ->groupBy('payment_status')
            ->pluck('jumlah', 'payment_status');
    }

    if (Schema::hasTable('event_ticket_items') && Schema::hasTable('event_bookings')) {
        $itemCols = Schema::getColumnListing('event_ticket_items');
        $fkCol    = in_array('booking_id', $itemCols) ? 'booking_id' : 'event_booking_id';
        $qtyExpr  = in_array('quantity', $itemCols) ? 'SUM(COALESCE(event_ticket_items.quantity, 1))' : 'COUNT(*)';

        $totalTicketsSold = (int) DB::table('event_ticket_items')
            ->join('event_bookings', "event_ticket_items.{$fkCol}", '=', 'event_bookings.id')
            ->where('event_bookings.payment_status', 'paid')
            ->value(DB::raw($qtyExpr));

        $checkedInTicketsCount = (int) DB::table('event_ticket_items')
            ->whereIn('check_in_status', ['checked_in', 'used'])
            ->count();

        $tiketPerHari = DB::table('event_ticket_items')
            ->join('event_bookings', "event_ticket_items.{$fkCol}", '=', 'event_bookings.id')
            ->where('event_bookings.payment_status', 'paid')
            ->whereDate('event_bookings.created_at', '>=', $mulaiTren)
            ->selectRaw("DATE(event_bookings.created_at) as tgl, {$qtyExpr} as jumlah")
            ->groupBy('tgl')
            ->pluck('jumlah', 'tgl');

        $tiketPerEvent = DB::table('event_ticket_items')
            ->join('event_bookings', "event_ticket_items.{$fkCol}", '=', 'event_bookings.id')
            ->where('event_bookings.payment_status', 'paid')
            ->selectRaw("event_bookings.event_id as event_id, {$qtyExpr} as jumlah")
            ->groupBy('event_bookings.event_id')
            ->pluck('jumlah', 'event_id');

        $recentTicketLogs = DB::table('event_ticket_items')
            ->join('event_bookings', "event_ticket_items.{$fkCol}", '=', 'event_bookings.id')
            ->leftJoin('events', 'event_bookings.event_id', '=', 'events.id')
            ->select(
                'event_ticket_items.*',
                'event_bookings.booking_code',
                'event_bookings.customer_name',
                'event_bookings.payment_status',
                'events.title as event_title',
                'events.venue_name as event_location'
            )
            ->orderByDesc('event_ticket_items.id')
            ->limit(6)
            ->get();
    }

    $belumCheckIn = max(0, $totalTicketsSold - $checkedInTicketsCount);
    $checkInRate  = $totalTicketsSold > 0
        ? round($checkedInTicketsCount / $totalTicketsSold * 100, 1)
        : 0;
    $totalBooking = (int) $statusBooking->sum();

    // ------------------------------------------------------------------
    // 2. Tren 7 hari
    // ------------------------------------------------------------------
    $trend = collect(range(6, 0))->map(function ($i) use ($tiketPerHari, $omzetPerHari) {
        $hari = now()->subDays($i);
        $key  = $hari->toDateString();

        return [
            'label' => $i === 0 ? 'Hari Ini' : $hari->locale('id')->isoFormat('ddd'),
            'tiket' => (int) ($tiketPerHari[$key] ?? 0),
            'omzet' => (float) ($omzetPerHari[$key] ?? 0),
            'today' => $i === 0,
        ];
    })->values();

    $maxTiket = max(1, $trend->max('tiket'));
    $maxOmzet = max(1, $trend->max('omzet'));

    // ------------------------------------------------------------------
    // 3. Event, Mitra, Verifikasi
    // ------------------------------------------------------------------
    $activeEventsCount = Schema::hasTable('events')
        ? DB::table('events')->whereIn('status', ['published', 'ongoing'])->count()
        : 0;

    $activeEvents = Schema::hasTable('events')
        ? DB::table('events')
            ->whereIn('status', ['published', 'ongoing'])
            ->orderBy('start_date')
            ->limit(8)
            ->get(['id', 'title', 'venue_name', 'address', 'start_date', 'end_date', 'status'])
        : collect();

    $mitraAktifCount = Schema::hasTable('mitras')
        ? DB::table('mitras')->where('status', 'active')->whereNull('deleted_at')->count()
        : 0;

    $pendingMitraEvents = Schema::hasTable('mitra_events')
        ? DB::table('mitra_events')->where('verification_status', 'pending')->orderByDesc('created_at')->limit(4)->get()
        : collect();

    $pendingEventCount = Schema::hasTable('mitra_events')
        ? DB::table('mitra_events')->where('verification_status', 'pending')->count()
        : 0;

    // ------------------------------------------------------------------
    // 4. Data GIS (event yang punya koordinat)
    // ------------------------------------------------------------------
    $mapData = collect();
    if (Schema::hasTable('events') && Schema::hasColumn('events', 'latitude') && Schema::hasColumn('events', 'longitude')) {
        $mapData = DB::table('events')
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->orderByDesc('start_date')
            ->limit(150)
            ->get(['id', 'title', 'venue_name', 'address', 'latitude', 'longitude', 'start_date', 'end_date', 'status'])
            ->map(function ($e) use ($tiketPerEvent) {
                return [
                    'id'      => $e->id,
                    'title'   => $e->title,
                    'venue'   => $e->venue_name,
                    'address' => $e->address,
                    'lat'     => (float) $e->latitude,
                    'lng'     => (float) $e->longitude,
                    'status'  => $e->status,
                    'start'   => $e->start_date ? Carbon::parse($e->start_date)->format('d M Y') : null,
                    'end'     => $e->end_date ? Carbon::parse($e->end_date)->format('d M Y') : null,
                    'tickets' => (int) ($tiketPerEvent[$e->id] ?? 0),
                ];
            })->values();
    }
    $mapOngoing = $mapData->where('status', 'ongoing')->count();

    // Lokasi kantor admin (Dinas Pariwisata Kota Padang).
    // Alamat resmi dari pariwisata.padang.go.id. Koordinat di bawah masih PERKIRAAN
    // (titik tengah Kelurahan Jati Baru). Ganti dengan koordinat gedung yang tepat.
    $adminLokasi = [
        'nama'   => 'Kantor Dinas Pariwisata Kota Padang',
        'alamat' => 'Jl. Gandaria No. 56, Kel. Jati Baru, Kec. Padang Timur, Kota Padang',
        'lat'    => -0.937,
        'lng'    => 100.364,
    ];
@endphp

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
<style>
    .rp-map .leaflet-popup-content-wrapper { border-radius: 14px; padding: 2px; box-shadow: 0 10px 30px rgba(0,0,0,.18); }
    .rp-map .leaflet-popup-content { margin: 12px 14px; font-family: inherit; }
    .rp-map .leaflet-control-zoom { border: none !important; box-shadow: 0 4px 14px rgba(0,0,0,.15) !important; border-radius: 12px; overflow: hidden; }
    .rp-map .leaflet-control-zoom a { border: none; color: #444; }
    .rp-map .leaflet-control-layers { border: none; border-radius: 12px; box-shadow: 0 4px 14px rgba(0,0,0,.15); }
    .rp-pin { position: relative; width: 18px; height: 18px; }
    .rp-pin span.dot { position: absolute; inset: 3px; border-radius: 9999px; border: 2px solid #fff; box-shadow: 0 2px 6px rgba(0,0,0,.35); }
    .rp-pin span.pulse { position: absolute; inset: -6px; border-radius: 9999px; opacity: .35; animation: rp-ping 1.8s cubic-bezier(0,0,.2,1) infinite; }
    @keyframes rp-ping { 75%, 100% { transform: scale(1.8); opacity: 0; } }
    .rp-admin { position: relative; width: 38px; height: 38px; }
    .rp-admin .ring { position: absolute; inset: -6px; border-radius: 9999px; background: #ffc641; opacity: .45; animation: rp-ping 2s cubic-bezier(0,0,.2,1) infinite; }
    .rp-admin .core { position: absolute; inset: 0; border-radius: 12px; background: #1e293b; border: 3px solid #fff; box-shadow: 0 4px 12px rgba(0,0,0,.4); display: flex; align-items: center; justify-content: center; color: #ffc641; }
    .rp-admin .core .material-symbols-outlined { font-size: 20px; }
</style>

<div class="flex flex-col w-full gap-space-lg">

    {{-- ====== BARIS 1: Header ====== --}}
    <div class="bg-surface-container-lowest rounded-xl p-space-lg shadow-sm flex flex-col xl:flex-row xl:items-center justify-between gap-space-md">
        <div class="space-y-space-xs max-w-4xl">
            <div class="flex items-center gap-space-xs text-on-surface-variant font-label-md text-label-md">
                <span>Super Admin</span>
                <span class="material-symbols-outlined text-[16px]">chevron_right</span>
                <span class="text-primary font-bold">Ringkasan Eksekutif</span>
            </div>
            <h1 class="font-headline-lg text-headline-lg text-on-surface tracking-tight">Ringkasan Eksekutif RuangPadang</h1>
            <p class="font-body-md text-body-md text-on-surface-variant">
                Penjualan e-tiket, check-in gate, sebaran lokasi event, dan antrean verifikasi mitra berdasarkan data terbaru di database.
            </p>
        </div>
        <div class="flex flex-wrap items-center gap-space-sm shrink-0">
            <span class="inline-flex items-center gap-1.5 px-3 py-2 rounded-full bg-surface-container-high text-on-surface font-label-caps text-label-caps">
                <span class="h-2 w-2 rounded-full bg-secondary animate-pulse"></span>
                Data per {{ now()->format('d M Y, H:i') }} WIB
            </span>
            @if(Route::has('admin.checkin.index'))
                <a href="{{ route('admin.checkin.index') }}"
                   class="inline-flex items-center justify-center gap-space-xs px-4 py-2.5 rounded-lg bg-[#15803D] hover:bg-[#166534] text-white font-label-lg text-label-lg transition-all shadow-md">
                    <span class="material-symbols-outlined text-[20px]">qr_code_scanner</span>
                    <span>Scan &amp; Validasi E-Tiket</span>
                </a>
            @endif
        </div>
    </div>

    {{-- ====== BARIS 2: 6 KPI ====== --}}
    <div class="grid grid-cols-2 lg:grid-cols-3 xl:grid-cols-6 gap-space-md">
        @php
            $kpis = [
                ['label' => 'Tiket Terjual',  'value' => number_format($totalTicketsSold, 0, ',', '.'),     'sub' => $paidBookingsCount . ' booking lunas',     'icon' => 'confirmation_number', 'bg' => 'bg-primary-fixed',        'fg' => 'text-primary'],
                ['label' => 'Omzet Tiket',    'value' => 'Rp ' . number_format($totalTicketRevenue, 0, ',', '.'), 'sub' => 'Transaksi berstatus lunas',    'icon' => 'payments',            'bg' => 'bg-secondary-fixed',      'fg' => 'text-on-secondary-fixed'],
                ['label' => 'Check-In Gate',  'value' => number_format($checkedInTicketsCount, 0, ',', '.'), 'sub' => 'Rasio ' . $checkInRate . '%',          'icon' => 'how_to_reg',          'bg' => 'bg-surface-container-high','fg' => 'text-on-surface'],
                ['label' => 'Event Aktif',    'value' => number_format($activeEventsCount, 0, ',', '.'),     'sub' => $mapData->count() . ' titik di peta',   'icon' => 'event',               'bg' => 'bg-primary-fixed',        'fg' => 'text-primary'],
                ['label' => 'Mitra Aktif',    'value' => number_format($mitraAktifCount, 0, ',', '.'),       'sub' => 'Terdaftar & aktif',                    'icon' => 'storefront',          'bg' => 'bg-secondary-fixed',      'fg' => 'text-on-secondary-fixed'],
                ['label' => 'Antrean Verifikasi', 'value' => number_format($pendingEventCount, 0, ',', '.'), 'sub' => 'Event mitra menunggu',                'icon' => 'pending_actions',     'bg' => 'bg-surface-container-high','fg' => 'text-on-surface'],
            ];
        @endphp
        @foreach($kpis as $k)
            <div class="bg-surface-container-lowest p-space-md rounded-xl shadow-sm flex flex-col justify-between gap-space-sm">
                <div class="flex items-center justify-between gap-2">
                    <span class="font-label-caps text-label-caps uppercase tracking-wide text-on-surface-variant">{{ $k['label'] }}</span>
                    <div class="w-8 h-8 shrink-0 rounded-lg {{ $k['bg'] }} flex items-center justify-center {{ $k['fg'] }}">
                        <span class="material-symbols-outlined text-[18px]">{{ $k['icon'] }}</span>
                    </div>
                </div>
                <div>
                    <div class="font-headline-md text-headline-md text-on-surface font-bold truncate">{{ $k['value'] }}</div>
                    <div class="mt-1 text-on-surface-variant font-label-md text-label-md">{{ $k['sub'] }}</div>
                </div>
            </div>
        @endforeach
    </div>

    {{-- ====== BARIS 3: GIS + Event Aktif ====== --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-space-lg items-stretch">

        {{-- GIS --}}
        <div class="lg:col-span-8 bg-surface-container-lowest rounded-xl shadow-sm p-space-lg flex flex-col gap-space-md">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-space-sm">
                <div>
                    <div class="flex items-center gap-space-xs">
                        <span class="h-3 w-3 rounded-full bg-primary animate-pulse"></span>
                        <h2 class="font-headline-sm text-headline-sm text-on-surface">Peta Sebaran Lokasi Event</h2>
                    </div>
                    <p class="font-body-sm text-body-sm text-on-surface-variant mt-0.5">
                        Titik diambil dari koordinat event di database. Klik penanda untuk melihat detail.
                    </p>
                </div>
                <div class="flex flex-wrap items-center gap-2 font-label-caps text-label-caps text-on-surface-variant">
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-surface-container"><span class="h-2.5 w-2.5 rounded-full bg-[#15803D]"></span>Berlangsung</span>
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-surface-container"><span class="h-2.5 w-2.5 rounded-full bg-[#8b1e26]"></span>Terbit</span>
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-surface-container"><span class="h-2.5 w-2.5 rounded-full bg-[#64748b]"></span>Lainnya</span>
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-surface-container"><span class="h-2.5 w-2.5 rounded-sm bg-[#1e293b] ring-2 ring-[#ffc641]"></span>Lokasi Admin</span>
                </div>
            </div>

            <div class="rp-map relative flex-1 min-h-[420px] rounded-xl overflow-hidden ring-1 ring-black/5">
                <div id="gisMap" class="absolute inset-0 z-0"></div>

                <div class="absolute top-3 left-3 z-[500] flex gap-2 pointer-events-none">
                    <div class="bg-white/90 backdrop-blur px-3 py-1.5 rounded-lg shadow text-xs">
                        <div class="text-[10px] uppercase tracking-wide text-slate-500">Titik Event</div>
                        <div class="font-bold text-slate-800 text-sm">{{ $mapData->count() }}</div>
                    </div>
                    <div class="bg-white/90 backdrop-blur px-3 py-1.5 rounded-lg shadow text-xs">
                        <div class="text-[10px] uppercase tracking-wide text-slate-500">Berlangsung</div>
                        <div class="font-bold text-[#15803D] text-sm">{{ $mapOngoing }}</div>
                    </div>
                </div>

                @if($mapData->isEmpty())
                    <div class="absolute bottom-3 left-3 z-[400] pointer-events-none">
                        <div class="bg-white rounded-xl shadow-lg px-4 py-3 max-w-xs">
                            <span class="material-symbols-outlined text-primary text-[28px]">location_off</span>
                            <p class="text-sm font-semibold text-slate-800 mt-1">Belum ada event dengan koordinat</p>
                            <p class="text-xs text-slate-500 mt-0.5">Isi kolom latitude dan longitude pada event agar tampil di peta.</p>
                        </div>
                    </div>
                @endif
            </div>
        </div>

        {{-- Event Aktif --}}
        <div class="lg:col-span-4 bg-surface-container-lowest rounded-xl shadow-sm p-space-lg flex flex-col gap-space-md">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="font-headline-sm text-headline-sm text-on-surface">Event Aktif</h2>
                    <p class="font-body-sm text-xs text-on-surface-variant">Diurutkan dari tanggal mulai terdekat.</p>
                </div>
                <span class="px-2.5 py-0.5 rounded-full bg-primary-fixed text-primary font-label-caps text-label-caps font-bold">{{ $activeEventsCount }}</span>
            </div>

            <div class="flex-1 space-y-space-xs lg:overflow-y-auto lg:max-h-[520px] pr-1">
                @forelse($activeEvents as $ev)
                    <div class="p-3 rounded-xl bg-surface-container-low flex items-start justify-between gap-2">
                        <div class="min-w-0">
                            <p class="font-title-md text-sm text-on-surface font-semibold truncate">{{ $ev->title }}</p>
                            <p class="font-body-sm text-xs text-on-surface-variant truncate">{{ $ev->venue_name ?? '-' }}</p>
                            <p class="font-body-sm text-[11px] text-on-surface-variant mt-0.5">
                                {{ !empty($ev->start_date) ? Carbon::parse($ev->start_date)->format('d M Y') : '-' }}
                                @if(!empty($ev->end_date) && $ev->end_date !== $ev->start_date)
                                    – {{ Carbon::parse($ev->end_date)->format('d M Y') }}
                                @endif
                            </p>
                        </div>
                        <span class="shrink-0 px-2 py-0.5 rounded-full font-label-caps text-label-caps {{ $ev->status === 'ongoing' ? 'bg-[#F0FDF4] text-[#15803D]' : 'bg-surface-container text-on-surface-variant' }}">
                            {{ ucfirst($ev->status) }}
                        </span>
                    </div>
                @empty
                    <div class="h-full min-h-[200px] flex flex-col items-center justify-center text-center text-on-surface-variant">
                        <span class="material-symbols-outlined text-[32px]">event_busy</span>
                        <p class="text-sm mt-1">Belum ada event aktif.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- ====== BARIS 4: Tren + Check-In & Status Booking ====== --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-space-lg items-stretch">

        {{-- Tren --}}
        <div class="lg:col-span-7 bg-surface-container-lowest rounded-xl shadow-sm p-space-lg flex flex-col gap-space-md">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-space-sm">
                <div>
                    <h2 class="font-headline-sm text-headline-sm text-on-surface">Tren Penjualan 7 Hari Terakhir</h2>
                    <p class="font-body-sm text-body-sm text-on-surface-variant">Tiket terjual dan omzet harian dari booking lunas.</p>
                </div>
                <div class="flex items-center gap-space-md text-xs">
                    <div class="flex items-center gap-1.5 font-label-caps text-label-caps text-on-surface"><span class="h-3 w-3 rounded-sm bg-primary-container"></span><span>Tiket</span></div>
                    <div class="flex items-center gap-1.5 font-label-caps text-label-caps text-secondary"><span class="h-3 w-3 rounded-full bg-secondary"></span><span>Omzet (Rp)</span></div>
                </div>
            </div>

            <div class="flex-1 min-h-[240px] w-full">
                <svg class="w-full h-full" fill="none" preserveAspectRatio="none" viewBox="0 0 700 200">
                    <line stroke="#eeeeeb" stroke-width="1" x1="0" x2="700" y1="40" y2="40"></line>
                    <line stroke="#eeeeeb" stroke-width="1" x1="0" x2="700" y1="90" y2="90"></line>
                    <line stroke="#eeeeeb" stroke-width="1" x1="0" x2="700" y1="140" y2="140"></line>
                    <line stroke="#e2e3e0" stroke-width="1.5" x1="0" x2="700" y1="190" y2="190"></line>
                    @php $titik = []; @endphp
                    @foreach($trend as $i => $d)
                        @php
                            $barH = $d['tiket'] > 0 ? max(4, ($d['tiket'] / $maxTiket) * 160) : 0;
                            $cx   = 50 + ($i * 100);
                            $cy   = 190 - (($d['omzet'] / $maxOmzet) * 150);
                            $titik[] = round($cx, 1) . ' ' . round($cy, 1);
                        @endphp
                        <rect fill="{{ $d['today'] ? '#8b1e26' : '#ffb3b1' }}" height="{{ $barH }}" rx="4" width="40" x="{{ $cx - 20 }}" y="{{ 190 - $barH }}"></rect>
                    @endforeach
                    <path d="M {{ implode(' L ', $titik) }}" fill="none" stroke="#795900" stroke-linecap="round" stroke-width="3"></path>
                    @foreach($trend as $i => $d)
                        @php
                            $cx = 50 + ($i * 100);
                            $cy = 190 - (($d['omzet'] / $maxOmzet) * 150);
                        @endphp
                        <circle cx="{{ $cx }}" cy="{{ round($cy, 1) }}" fill="#ffc641" r="4" stroke="#795900" stroke-width="2"></circle>
                    @endforeach
                </svg>
            </div>

            <div class="grid grid-cols-7 text-center font-label-caps text-label-caps text-on-surface-variant">
                @foreach($trend as $d)
                    <div class="{{ $d['today'] ? 'text-primary font-bold' : '' }}">
                        {{ $d['label'] }}
                        <div class="text-[10px] normal-case">{{ number_format($d['tiket'], 0, ',', '.') }} tiket</div>
                        <div class="text-[10px] normal-case">Rp {{ number_format($d['omzet'], 0, ',', '.') }}</div>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Check-in & status booking --}}
        <div class="lg:col-span-5 bg-surface-container-lowest rounded-xl shadow-sm p-space-lg flex flex-col gap-space-md">
            <div>
                <h2 class="font-headline-sm text-headline-sm text-on-surface">Kehadiran &amp; Status Booking</h2>
                <p class="font-body-sm text-body-sm text-on-surface-variant">Realisasi check-in tiket dan komposisi status pembayaran.</p>
            </div>

            <div class="flex items-center gap-space-lg">
                <div class="relative w-32 h-32 shrink-0">
                    <svg viewBox="0 0 36 36" class="w-full h-full -rotate-90">
                        <circle cx="18" cy="18" r="15.9155" fill="none" stroke="#eeeeeb" stroke-width="4"></circle>
                        <circle cx="18" cy="18" r="15.9155" fill="none" stroke="#15803D" stroke-width="4" stroke-linecap="round"
                                stroke-dasharray="{{ $checkInRate }} {{ 100 - $checkInRate }}"></circle>
                    </svg>
                    <div class="absolute inset-0 flex flex-col items-center justify-center">
                        <span class="font-headline-md text-headline-md font-bold text-on-surface">{{ $checkInRate }}%</span>
                        <span class="text-[10px] text-on-surface-variant uppercase">Check-in</span>
                    </div>
                </div>
                <div class="flex-1 space-y-space-sm">
                    <div class="flex items-center justify-between text-sm">
                        <span class="flex items-center gap-2 text-on-surface-variant"><span class="h-2.5 w-2.5 rounded-full bg-[#15803D]"></span>Sudah masuk</span>
                        <span class="font-bold text-on-surface">{{ number_format($checkedInTicketsCount, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex items-center justify-between text-sm">
                        <span class="flex items-center gap-2 text-on-surface-variant"><span class="h-2.5 w-2.5 rounded-full bg-[#eeeeeb] ring-1 ring-black/10"></span>Belum masuk</span>
                        <span class="font-bold text-on-surface">{{ number_format($belumCheckIn, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex items-center justify-between text-sm">
                        <span class="text-on-surface-variant">Total tiket lunas</span>
                        <span class="font-bold text-on-surface">{{ number_format($totalTicketsSold, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>

            <div class="border-t border-outline-variant/40 pt-space-md flex-1 space-y-space-sm">
                <div class="font-label-caps text-label-caps uppercase text-on-surface-variant">Status Pembayaran Booking ({{ number_format($totalBooking, 0, ',', '.') }})</div>
                @forelse($statusBooking as $status => $jumlah)
                    @php $pct = $totalBooking > 0 ? round($jumlah / $totalBooking * 100, 1) : 0; @endphp
                    <div class="space-y-1">
                        <div class="flex justify-between text-sm">
                            <span class="text-on-surface font-semibold">{{ ucfirst($status) }}</span>
                            <span class="text-on-surface-variant">{{ number_format($jumlah, 0, ',', '.') }} • {{ $pct }}%</span>
                        </div>
                        <div class="w-full h-2 bg-surface-container rounded-full overflow-hidden">
                            <div class="h-full {{ $status === 'paid' ? 'bg-[#15803D]' : 'bg-secondary' }}" style="width: {{ $pct }}%"></div>
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-on-surface-variant">Belum ada data booking.</p>
                @endforelse
            </div>
        </div>
    </div>

    {{-- ====== BARIS 5: Log E-Tiket + Gate & Verifikasi ====== --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-space-lg items-stretch">

        {{-- Log E-Tiket --}}
        <div class="lg:col-span-8 bg-surface-container-lowest rounded-xl shadow-sm overflow-hidden flex flex-col">
            <div class="p-space-lg pb-space-sm flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                <div>
                    <h2 class="font-headline-sm text-headline-sm text-on-surface">Log E-Tiket Terbaru</h2>
                    <p class="font-body-sm text-body-sm text-on-surface-variant">6 tiket terakhir yang tercatat di sistem.</p>
                </div>
                @if(Route::has('admin.checkin.index'))
                    <a href="{{ route('admin.checkin.index') }}" class="inline-flex items-center gap-1 font-label-md text-label-md text-primary font-bold hover:text-primary-container">
                        <span>Buka Scanner</span>
                        <span class="material-symbols-outlined text-[16px]">qr_code_scanner</span>
                    </a>
                @endif
            </div>
            <div class="overflow-x-auto flex-1">
                <table class="w-full text-left font-body-sm text-body-sm">
                    <thead class="bg-surface-container-low text-on-surface-variant font-label-caps text-label-caps uppercase">
                        <tr>
                            <th class="py-3 px-space-md">Waktu</th>
                            <th class="py-3 px-space-md">ID E-Tiket</th>
                            <th class="py-3 px-space-md">Event</th>
                            <th class="py-3 px-space-md">Lokasi</th>
                            <th class="py-3 px-space-md">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentTicketLogs as $tLog)
                            @php $waktuLog = $tLog->checked_in_at ?? $tLog->created_at ?? null; @endphp
                            <tr class="hover:bg-surface-container-low transition-colors">
                                <td class="py-3.5 px-space-md font-mono text-xs text-on-surface">{{ $waktuLog ? Carbon::parse($waktuLog)->format('d M H:i') : '-' }}</td>
                                <td class="py-3.5 px-space-md">
                                    <div class="font-semibold text-on-surface font-mono">{{ $tLog->ticket_code ?? '-' }}</div>
                                    <div class="text-xs text-on-surface-variant">{{ $tLog->holder_name ?? $tLog->customer_name ?? 'Pengunjung' }} ({{ $tLog->booking_code }})</div>
                                </td>
                                <td class="py-3.5 px-space-md text-on-surface">{{ $tLog->event_title ?? '-' }}</td>
                                <td class="py-3.5 px-space-md text-on-surface">{{ $tLog->event_location ?? '-' }}</td>
                                <td class="py-3.5 px-space-md">
                                    @if(in_array($tLog->check_in_status ?? 'not_used', ['checked_in', 'used'], true))
                                        <span class="font-label-caps text-label-caps px-2 py-0.5 rounded-full bg-[#F0FDF4] text-[#15803D] font-bold">Sudah Check-In</span>
                                    @elseif(($tLog->payment_status ?? '') === 'paid')
                                        <span class="font-label-caps text-label-caps px-2 py-0.5 rounded-full bg-[#EEF2FF] text-[#4338CA] font-bold">Siap Scan Gate</span>
                                    @else
                                        <span class="font-label-caps text-label-caps px-2 py-0.5 rounded-full bg-[#FEF9E7] text-[#B45309] font-bold">Menunggu Bayar</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="py-10 px-space-md text-center text-on-surface-variant">Belum ada data e-tiket.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Kolom kanan: Gate + Verifikasi (tinggi mengikuti kolom kiri) --}}
        <div class="lg:col-span-4 flex flex-col gap-space-lg">

            <div class="bg-primary-container text-on-primary rounded-xl shadow-sm p-space-lg flex flex-col gap-space-sm">
                <div class="flex items-center gap-space-xs">
                    <span class="material-symbols-outlined text-secondary-fixed text-[22px]">qr_code_scanner</span>
                    <h2 class="font-headline-sm text-headline-sm text-on-primary">Gate Validasi E-Tiket</h2>
                </div>
                <p class="font-body-sm text-xs text-on-primary/85 leading-relaxed">
                    Pindai QR Code e-tiket dengan kamera perangkat atau ketik ID e-tiket secara manual untuk validasi pintu masuk event.
                </p>
                <div class="grid grid-cols-2 gap-space-sm">
                    <div class="rounded-lg bg-white/10 px-3 py-2">
                        <div class="text-[10px] uppercase opacity-80">Sudah masuk</div>
                        <div class="font-bold text-lg">{{ number_format($checkedInTicketsCount, 0, ',', '.') }}</div>
                    </div>
                    <div class="rounded-lg bg-white/10 px-3 py-2">
                        <div class="text-[10px] uppercase opacity-80">Belum masuk</div>
                        <div class="font-bold text-lg">{{ number_format($belumCheckIn, 0, ',', '.') }}</div>
                    </div>
                </div>
                @if(Route::has('admin.checkin.index'))
                    <a href="{{ route('admin.checkin.index') }}"
                       class="w-full py-2.5 px-4 rounded-lg bg-secondary-fixed text-on-secondary-fixed hover:brightness-95 font-label-lg text-label-lg font-bold flex items-center justify-center gap-2 transition shadow-sm">
                        <span class="material-symbols-outlined text-[18px]">photo_camera</span>
                        <span>Buka Scanner &amp; Input ID Tiket</span>
                    </a>
                @endif
            </div>

            <div class="flex-1 bg-surface-container-lowest rounded-xl shadow-sm p-space-lg flex flex-col gap-space-md">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-space-xs">
                        <span class="material-symbols-outlined text-primary text-[22px]">event_upcoming</span>
                        <h2 class="font-headline-sm text-headline-sm text-on-surface">Verifikasi Event Mitra</h2>
                    </div>
                    <span class="px-2 py-0.5 rounded-full bg-secondary-fixed text-on-secondary-fixed font-label-caps text-label-caps font-bold">{{ $pendingEventCount }} Menunggu</span>
                </div>

                <div class="flex-1 space-y-space-xs">
                    @forelse($pendingMitraEvents as $pEv)
                        <div class="p-3 rounded-xl bg-surface-container-low space-y-1">
                            <p class="font-title-md text-sm text-on-surface font-semibold">{{ $pEv->title ?? '-' }}</p>
                            <p class="font-body-sm text-xs text-on-surface-variant truncate">{{ $pEv->location ?? $pEv->venue_name ?? '-' }}</p>
                        </div>
                    @empty
                        <div class="h-full min-h-[120px] flex flex-col items-center justify-center text-center text-on-surface-variant">
                            <span class="material-symbols-outlined text-[28px] text-[#15803D]">task_alt</span>
                            <p class="text-sm mt-1">Tidak ada pengajuan yang menunggu.</p>
                        </div>
                    @endforelse
                </div>

                @if($pendingEventCount > 0 && Route::has('admin.events.index'))
                    <a href="{{ route('admin.events.index') }}"
                       class="w-full py-2 rounded-lg bg-primary text-on-primary font-label-md text-label-md font-bold flex items-center justify-center gap-1 hover:bg-primary-container transition">
                        <span>Tinjau Pengajuan Event</span>
                        <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                    </a>
                @endif
            </div>
        </div>
    </div>
</div>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    (function () {
        var events = @json($mapData);
        var admin = @json($adminLokasi);
        var el = document.getElementById('gisMap');
        if (!el || typeof L === 'undefined') return;

        var map = L.map(el, { zoomControl: false, scrollWheelZoom: true }).setView([admin.lat, admin.lng], 13);
        L.control.zoom({ position: 'bottomright' }).addTo(map);

        var terang = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/Canvas/World_Light_Gray_Base/MapServer/tile/{z}/{y}/{x}', {
            maxNativeZoom: 16, maxZoom: 19, attribution: 'Tiles &copy; Esri'
        });
        var jalan = L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19, attribution: '&copy; OpenStreetMap contributors'
        });
        var gelap = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/Canvas/World_Dark_Gray_Base/MapServer/tile/{z}/{y}/{x}', {
            maxNativeZoom: 16, maxZoom: 19, attribution: 'Tiles &copy; Esri'
        });
        var satelit = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
            maxZoom: 19, attribution: 'Tiles &copy; Esri'
        });
        terang.addTo(map);
        L.control.layers({ 'Terang': terang, 'Jalan': jalan, 'Gelap': gelap, 'Satelit': satelit }, null, { position: 'topright' }).addTo(map);

        function esc(s) {
            return String(s == null ? '' : s).replace(/[&<>"']/g, function (c) {
                return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
            });
        }
        function warna(status) {
            if (status === 'ongoing') return '#15803D';
            if (status === 'published') return '#8b1e26';
            return '#64748b';
        }

        var bounds = [];

        // Penanda lokasi admin (kantor Dinas Pariwisata)
        var adminIcon = L.divIcon({
            className: '',
            html: '<div class="rp-admin"><span class="ring"></span><span class="core"><span class="material-symbols-outlined">apartment</span></span></div>',
            iconSize: [38, 38], iconAnchor: [19, 19], popupAnchor: [0, -22]
        });
        L.marker([admin.lat, admin.lng], { icon: adminIcon, zIndexOffset: 1000 })
            .addTo(map)
            .bindPopup(
                '<div style="min-width:200px">' +
                '<div style="font-size:10px;letter-spacing:.06em;text-transform:uppercase;color:#b45309;font-weight:700">Lokasi Admin</div>' +
                '<div style="font-weight:700;font-size:14px;color:#1e293b;margin-top:2px">' + esc(admin.nama) + '</div>' +
                '<div style="font-size:12px;color:#64748b;margin-top:2px">' + esc(admin.alamat) + '</div>' +
                '</div>'
            );
        bounds.push([admin.lat, admin.lng]);

        events.forEach(function (e) {
            var c = warna(e.status);
            var pulse = e.status === 'ongoing' ? '<span class="pulse" style="background:' + c + '"></span>' : '';
            var icon = L.divIcon({
                className: '',
                html: '<div class="rp-pin">' + pulse + '<span class="dot" style="background:' + c + '"></span></div>',
                iconSize: [18, 18], iconAnchor: [9, 9], popupAnchor: [0, -10]
            });
            var tgl = e.start ? (e.start + (e.end && e.end !== e.start ? ' – ' + e.end : '')) : '-';
            var html =
                '<div style="min-width:200px">' +
                '<div style="font-weight:700;font-size:14px;color:#1e293b">' + esc(e.title) + '</div>' +
                '<div style="font-size:12px;color:#64748b;margin-top:2px">' + esc(e.venue || '-') + '</div>' +
                (e.address ? '<div style="font-size:11px;color:#94a3b8">' + esc(e.address) + '</div>' : '') +
                '<div style="display:flex;justify-content:space-between;margin-top:8px;font-size:12px">' +
                '<span style="color:#475569">' + esc(tgl) + '</span>' +
                '<span style="color:' + c + ';font-weight:700">' + esc(e.status) + '</span></div>' +
                '<div style="margin-top:6px;font-size:12px;color:#475569">Tiket terjual: <b>' + e.tickets + '</b></div>' +
                '</div>';
            L.marker([e.lat, e.lng], { icon: icon }).addTo(map).bindPopup(html);
            bounds.push([e.lat, e.lng]);
        });

        if (bounds.length === 1) {
            map.setView(bounds[0], 15);
        } else if (bounds.length > 1) {
            map.fitBounds(bounds, { padding: [50, 50], maxZoom: 15 });
        }

        setTimeout(function () { map.invalidateSize(); }, 250);
        window.addEventListener('resize', function () { map.invalidateSize(); });
    })();
</script>
@endsection
