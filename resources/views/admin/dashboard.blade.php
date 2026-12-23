@extends('layouts.dashboard')

@section('title', 'Ringkasan Eksekutif — Smart City Command Center')

@section('content')
@php
    use Illuminate\Support\Facades\DB;
    use Illuminate\Support\Facades\Schema;
    use Illuminate\Support\Facades\Route;
    use App\Http\Controllers\Admin\DashboardController;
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
    // 2. Tren 7 Hari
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
        ? DB::table('events')->whereIn('status', ['published', 'upcoming', 'ongoing'])->count()
        : 0;

    $activeEvents = Schema::hasTable('events')
        ? DB::table('events')
            ->whereIn('status', ['published', 'upcoming', 'ongoing'])
            ->orderBy('start_date')
            ->limit(12)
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
    // 4. Master 11 Kecamatan & Helper Deteksi Wilayah (Anti-Error)
    // ------------------------------------------------------------------
    $kecamatanMaster = method_exists(DashboardController::class, 'padangKecamatans')
        ? DashboardController::padangKecamatans()
        : [
            ['nama' => 'Padang Barat',        'lat' => -0.9468, 'lng' => 100.3542],
            ['nama' => 'Padang Selatan',      'lat' => -0.9645, 'lng' => 100.3638],
            ['nama' => 'Padang Timur',        'lat' => -0.9385, 'lng' => 100.3742],
            ['nama' => 'Padang Utara',        'lat' => -0.9145, 'lng' => 100.3525],
            ['nama' => 'Koto Tangah',         'lat' => -0.8480, 'lng' => 100.3485],
            ['nama' => 'Nanggalo',            'lat' => -0.9035, 'lng' => 100.3695],
            ['nama' => 'Kuranji',             'lat' => -0.9155, 'lng' => 100.4025],
            ['nama' => 'Pauh',                'lat' => -0.9275, 'lng' => 100.4365],
            ['nama' => 'Lubuk Begalung',      'lat' => -0.9640, 'lng' => 100.3945],
            ['nama' => 'Lubuk Kilangan',      'lat' => -0.9555, 'lng' => 100.4485],
            ['nama' => 'Bungus Teluk Kabung', 'lat' => -1.0385, 'lng' => 100.4055],
        ];

    $detectKec = function (?string $text, ?float $lat = null, ?float $lng = null) use ($kecamatanMaster): string {
        if (method_exists(DashboardController::class, 'detectKecamatan')) {
            return DashboardController::detectKecamatan($text, $lat, $lng);
        }

        $haystack = mb_strtolower((string) $text);
        foreach ($kecamatanMaster as $kec) {
            if ($haystack !== '' && str_contains($haystack, mb_strtolower($kec['nama']))) {
                return $kec['nama'];
            }
        }

        if ($lat !== null && $lng !== null) {
            $nearest = 'Padang Barat';
            $minDist = INF;
            foreach ($kecamatanMaster as $kec) {
                $dLat = deg2rad($kec['lat'] - $lat);
                $dLon = deg2rad($kec['lng'] - $lng);
                $a = sin($dLat / 2) ** 2 + cos(deg2rad($lat)) * cos(deg2rad($kec['lat'])) * sin($dLon / 2) ** 2;
                $d = 2 * 6371.0 * atan2(sqrt($a), sqrt(1 - a));
                if ($d < $minDist) {
                    $minDist = $d;
                    $nearest = $kec['nama'];
                }
            }
            return $nearest;
        }

        return 'Padang Barat';
    };

    // ------------------------------------------------------------------
    // 5. Data GIS Multi-Layer Kota Padang (Event + Destinasi + Kuliner + CCTV)
    // ------------------------------------------------------------------
    // 5A. Layer Event
    $mapEvents = collect();
    if (Schema::hasTable('events') && Schema::hasColumn('events', 'latitude') && Schema::hasColumn('events', 'longitude')) {
        $mapEvents = DB::table('events')
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->orderByDesc('start_date')
            ->limit(200)
            ->get(['id', 'title', 'venue_name', 'address', 'latitude', 'longitude', 'start_date', 'end_date', 'status'])
            ->map(function ($e) use ($tiketPerEvent, $detectKec) {
                $lat     = (float) $e->latitude;
                $lng     = (float) $e->longitude;
                $kecName = $detectKec(($e->venue_name ?? '') . ' ' . ($e->address ?? ''), $lat, $lng);
                $monthNo = $e->start_date ? (int) Carbon::parse($e->start_date)->format('n') : null;

                return [
                    'id'        => $e->id,
                    'type'      => 'event',
                    'title'     => $e->title,
                    'venue'     => $e->venue_name,
                    'address'   => $e->address,
                    'kecamatan' => $kecName,
                    'month'     => $monthNo,
                    'lat'       => $lat,
                    'lng'       => $lng,
                    'status'    => $e->status,
                    'start'     => $e->start_date ? Carbon::parse($e->start_date)->translatedFormat('d M Y') : null,
                    'end'       => $e->end_date ? Carbon::parse($e->end_date)->translatedFormat('d M Y') : null,
                    'tickets'   => (int) ($tiketPerEvent[$e->id] ?? 0),
                ];
            })->values();
    }

    // 5B. Layer Destinasi Wisata
    $mapDestinations = collect();
    $destTable = Schema::hasTable('destinasis') ? 'destinasis' : (Schema::hasTable('destinations') ? 'destinations' : null);
    if ($destTable) {
        $destCols = Schema::getColumnListing($destTable);
        if (in_array('latitude', $destCols) && in_array('longitude', $destCols)) {
            $mapDestinations = DB::table($destTable)
                ->whereNotNull('latitude')
                ->whereNotNull('longitude')
                ->limit(200)
                ->get()
                ->map(function ($d) use ($detectKec) {
                    $lat     = (float) $d->latitude;
                    $lng     = (float) $d->longitude;
                    $nama    = $d->nama ?? $d->name ?? $d->title ?? 'Destinasi Wisata';
                    $alamat  = $d->alamat ?? $d->address ?? $d->lokasi ?? 'Kota Padang';
                    $kat     = $d->kategori ?? $d->category ?? 'Wisata Alam & Budaya';
                    $kecName = $detectKec(($d->kecamatan ?? '') . ' ' . $alamat . ' ' . $nama, $lat, $lng);

                    return [
                        'id'        => $d->id,
                        'type'      => 'destinasi',
                        'title'     => $nama,
                        'category'  => $kat,
                        'address'   => $alamat,
                        'kecamatan' => $kecName,
                        'rating'    => isset($d->rating) ? (float) $d->rating : null,
                        'lat'       => $lat,
                        'lng'       => $lng,
                    ];
                })->values();
        }
    }

    // 5C. Layer Sentra Kuliner & UMKM Mitra
    $mapCulinary = collect();
    $culTable = Schema::hasTable('kuliners') ? 'kuliners' : (Schema::hasTable('culinaries') ? 'culinaries' : null);
    if ($culTable) {
        $culCols = Schema::getColumnListing($culTable);
        if (in_array('latitude', $culCols) && in_array('longitude', $culCols)) {
            $mapCulinary = DB::table($culTable)
                ->whereNotNull('latitude')
                ->whereNotNull('longitude')
                ->limit(200)
                ->get()
                ->map(function ($c) use ($detectKec) {
                    $lat     = (float) $c->latitude;
                    $lng     = (float) $c->longitude;
                    $nama    = $c->nama ?? $c->name ?? 'Sentra Kuliner';
                    $alamat  = $c->alamat ?? $c->address ?? 'Kota Padang';
                    $kecName = $detectKec(($c->kecamatan ?? '') . ' ' . $alamat . ' ' . $nama, $lat, $lng);

                    return [
                        'id'        => 'cul-' . $c->id,
                        'type'      => 'kuliner',
                        'title'     => $nama,
                        'category'  => $c->kategori ?? $c->category ?? 'Sentra Kuliner',
                        'address'   => $alamat,
                        'kecamatan' => $kecName,
                        'lat'       => $lat,
                        'lng'       => $lng,
                    ];
                })->values();
        }
    }

    if (Schema::hasTable('mitras')) {
        $mitraCols = Schema::getColumnListing('mitras');
        if (in_array('latitude', $mitraCols) && in_array('longitude', $mitraCols)) {
            $mitraPins = DB::table('mitras')
                ->whereNotNull('latitude')
                ->whereNotNull('longitude')
                ->when(in_array('status', $mitraCols), fn($q) => $q->where('status', 'active'))
                ->when(in_array('deleted_at', $mitraCols), fn($q) => $q->whereNull('deleted_at'))
                ->limit(200)
                ->get()
                ->map(function ($m) use ($detectKec) {
                    $lat     = (float) $m->latitude;
                    $lng     = (float) $m->longitude;
                    $nama    = $m->nama_usaha ?? $m->name ?? $m->nama ?? 'UMKM Kuliner Mitra';
                    $alamat  = $m->alamat ?? $m->address ?? 'Kota Padang';
                    $kecName = $detectKec(($m->kecamatan ?? '') . ' ' . $alamat . ' ' . $nama, $lat, $lng);

                    return [
                        'id'        => 'mitra-' . $m->id,
                        'type'      => 'kuliner',
                        'title'     => $nama,
                        'category'  => $m->kategori ?? $m->category ?? 'UMKM Kuliner & Ekonomi Kreatif',
                        'address'   => $alamat,
                        'kecamatan' => $kecName,
                        'lat'       => $lat,
                        'lng'       => $lng,
                    ];
                });
            $mapCulinary = $mapCulinary->concat($mitraPins)->values();
        }
    }

    // 5D. Layer Kamera CCTV Kota Padang (Live Stream LL-HLS)
    $mapCctvs = collect();
    if (Schema::hasTable('cctvs') && class_exists(\App\Models\Cctv::class)) {
        $mapCctvs = \App\Models\Cctv::where('is_active', true)
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->get()
            ->map(function ($c) {
                return [
                    'id'        => $c->id,
                    'title'     => $c->name,
                    'kecamatan' => $c->kecamatan,
                    'address'   => $c->address,
                    'lat'       => (float) $c->latitude,
                    'lng'       => (float) $c->longitude,
                    'stream'    => $c->playback_url,
                ];
            })->values();
    }

    $mapOngoing = $mapEvents->where('status', 'ongoing')->count();

    // Lokasi kantor admin (Dinas Pariwisata Kota Padang)
    $adminLokasi = [
        'nama'   => 'Kantor Dinas Pariwisata Kota Padang',
        'alamat' => 'Jl. Gandaria No. 56, Kel. Jati Baru, Kec. Padang Timur, Kota Padang',
        'lat'    => -0.937,
        'lng'    => 100.364,
    ];

    $namaBulanList = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
        5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
        9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
    ];
@endphp

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
<style>
    .rp-map .leaflet-popup-content-wrapper { border-radius: 14px; padding: 2px; box-shadow: 0 10px 30px rgba(0,0,0,.18); }
    .rp-map .leaflet-popup-content { margin: 12px 14px; font-family: inherit; }
    .rp-map .leaflet-control-zoom { border: none !important; box-shadow: 0 4px 14px rgba(0,0,0,.15) !important; border-radius: 12px; overflow: hidden; }
    .rp-map .leaflet-control-zoom a { border: none; color: #444; }
    .rp-map .leaflet-control-layers { border: none; border-radius: 12px; box-shadow: 0 4px 14px rgba(0,0,0,.15); }
    .rp-pin { position: relative; width: 22px; height: 22px; }
    .rp-pin span.dot { position: absolute; inset: 3px; border-radius: 9999px; border: 2.5px solid #fff; box-shadow: 0 2px 6px rgba(0,0,0,.35); }
    .rp-pin span.pulse { position: absolute; inset: -6px; border-radius: 9999px; opacity: .35; animation: rp-ping 1.8s cubic-bezier(0,0,.2,1) infinite; }
    .rp-poi { width: 26px; height: 26px; border-radius: 9999px; border: 2px solid #fff; box-shadow: 0 2px 8px rgba(0,0,0,.3); display: flex; align-items: center; justify-content: center; color: #fff; }
    .rp-poi .material-symbols-outlined { font-size: 14px; }
    @keyframes rp-ping { 75%, 100% { transform: scale(1.8); opacity: 0; } }
    .rp-admin { position: relative; width: 38px; height: 38px; }
    .rp-admin .ring { position: absolute; inset: -6px; border-radius: 9999px; background: #ffc641; opacity: .45; animation: rp-ping 2s cubic-bezier(0,0,.2,1) infinite; }
    .rp-admin .core { position: absolute; inset: 0; border-radius: 12px; background: #1e293b; border: 3px solid #fff; box-shadow: 0 4px 12px rgba(0,0,0,.4); display: flex; align-items: center; justify-content: center; color: #ffc641; }
    .rp-admin .core .material-symbols-outlined { font-size: 20px; }
</style>

<div class="flex flex-col w-full min-w-0 gap-space-lg">

    {{-- ====== BARIS 1: Header + Ekspor PDF & Pintasan CCTV/Scanner ====== --}}
    <div class="bg-surface-container-lowest rounded-xl p-space-lg shadow-sm flex flex-col 2xl:flex-row 2xl:items-center justify-between gap-space-md">
        <div class="space-y-space-xs min-w-0 flex-1">
            <div class="flex items-center gap-space-xs text-on-surface-variant font-label-md text-label-md">
                <span>Super Admin</span>
                <span class="material-symbols-outlined text-[16px]">chevron_right</span>
                <span class="text-primary font-bold">Smart City GIS Command Center</span>
            </div>
            <h1 class="font-headline-lg text-headline-lg text-on-surface tracking-tight">Ringkasan Eksekutif RuangPadang</h1>
            <p class="font-body-md text-body-md text-on-surface-variant">
                Pemantauan sebaran event budaya, kepadatan destinasi wisata, sentra kuliner, pantauan CCTV langsung, serta laporan dampak ekonomi bulanan Kota Padang.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5 min-w-0">
            <span class="inline-flex items-center gap-1.5 px-3 py-2 rounded-full bg-surface-container-high text-on-surface font-label-caps text-label-caps">
                <span class="h-2 w-2 rounded-full bg-secondary animate-pulse"></span>
                Data per {{ now()->format('d M Y, H:i') }} WIB
            </span>

            {{-- Form 1-Klik Cetak Laporan Bulanan (PDF Resmi - FE-15) --}}
            @if(Route::has('admin.dashboard.laporan-pdf'))
                <form action="{{ route('admin.dashboard.laporan-pdf') }}" method="GET" target="_blank"
                      class="inline-flex flex-wrap items-center gap-1.5 bg-surface-container-low border border-outline-variant/40 rounded-xl p-1">
                    <select name="bulan" aria-label="Bulan Laporan"
                            class="h-8 pl-2.5 pr-6 rounded-lg bg-white border-0 text-xs font-bold text-on-surface focus:ring-2 focus:ring-primary">
                        @foreach($namaBulanList as $num => $nm)
                            <option value="{{ $num }}" {{ $num === (int) now()->month ? 'selected' : '' }}>{{ $nm }}</option>
                        @endforeach
                    </select>
                    <select name="tahun" aria-label="Tahun Laporan"
                            class="h-8 pl-2 pr-6 rounded-lg bg-white border-0 text-xs font-bold text-on-surface focus:ring-2 focus:ring-primary">
                        @for($y = now()->year; $y >= now()->year - 2; $y--)
                            <option value="{{ $y }}">{{ $y }}</option>
                        @endfor
                    </select>
                    <button type="submit"
                            class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg bg-primary hover:bg-primary-container text-on-primary text-xs font-bold shadow-sm transition cursor-pointer">
                        <span class="material-symbols-outlined text-[17px]">picture_as_pdf</span>
                        <span>Cetak Laporan Bulanan (PDF)</span>
                    </button>
                </form>
            @endif

            @if(Route::has('admin.cctv.index'))
                <a href="{{ route('admin.cctv.index') }}"
                   class="inline-flex items-center justify-center gap-1.5 px-3.5 py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold transition shadow-sm">
                    <span class="material-symbols-outlined text-[18px] text-sky-400">videocam</span>
                    <span>Kelola CCTV</span>
                </a>
            @endif

            @if(Route::has('admin.checkin.index'))
                <a href="{{ route('admin.checkin.index') }}"
                   class="inline-flex items-center justify-center gap-space-xs px-4 py-2.5 rounded-xl bg-[#15803D] hover:bg-[#166534] text-white font-label-lg text-label-lg transition-all shadow-sm">
                    <span class="material-symbols-outlined text-[19px]">qr_code_scanner</span>
                    <span>Scan E-Tiket</span>
                </a>
            @endif
        </div>
    </div>

    {{-- ====== BARIS 2: 6 KPI ====== --}}
    <div class="grid grid-cols-2 lg:grid-cols-3 xl:grid-cols-6 gap-space-md">
        @php
            $kpis = [
                ['label' => 'Tiket Terjual',      'value' => number_format($totalTicketsSold, 0, ',', '.'),          'sub' => $paidBookingsCount . ' booking lunas',         'icon' => 'confirmation_number', 'bg' => 'bg-primary-fixed',         'fg' => 'text-primary'],
                ['label' => 'Omzet Tiket',        'value' => 'Rp ' . number_format($totalTicketRevenue, 0, ',', '.'), 'sub' => 'Transaksi berstatus lunas',        'icon' => 'payments',            'bg' => 'bg-secondary-fixed',       'fg' => 'text-on-secondary-fixed'],
                ['label' => 'Check-In Gate',      'value' => number_format($checkedInTicketsCount, 0, ',', '.'),     'sub' => 'Rasio ' . $checkInRate . '%',              'icon' => 'how_to_reg',          'bg' => 'bg-surface-container-high', 'fg' => 'text-on-surface'],
                ['label' => 'Event Aktif',        'value' => number_format($activeEventsCount, 0, ',', '.'),         'sub' => $mapEvents->count() . ' titik event di peta', 'icon' => 'event',               'bg' => 'bg-primary-fixed',         'fg' => 'text-primary'],
                ['label' => 'Mitra & Sentra',     'value' => number_format($mitraAktifCount, 0, ',', '.'),           'sub' => $mapDestinations->count() . ' wisata • ' . $mapCulinary->count() . ' kuliner', 'icon' => 'storefront', 'bg' => 'bg-secondary-fixed', 'fg' => 'text-on-secondary-fixed'],
                ['label' => 'Antrean Verifikasi', 'value' => number_format($pendingEventCount, 0, ',', '.'),         'sub' => 'Event mitra menunggu',                    'icon' => 'pending_actions',     'bg' => 'bg-surface-container-high', 'fg' => 'text-on-surface'],
            ];
        @endphp
        @foreach($kpis as $k)
            <div class="min-w-0 bg-surface-container-lowest p-space-md rounded-xl shadow-sm flex flex-col justify-between gap-space-sm">
                <div class="flex items-center justify-between gap-2">
                    <span class="font-label-caps text-label-caps uppercase tracking-wide text-on-surface-variant truncate">{{ $k['label'] }}</span>
                    <div class="w-8 h-8 shrink-0 rounded-lg {{ $k['bg'] }} flex items-center justify-center {{ $k['fg'] }}">
                        <span class="material-symbols-outlined text-[18px]">{{ $k['icon'] }}</span>
                    </div>
                </div>
                <div class="min-w-0">
                    <div class="font-headline-md text-headline-md text-on-surface font-bold truncate">{{ $k['value'] }}</div>
                    <div class="mt-1 text-on-surface-variant font-label-md text-label-md truncate">{{ $k['sub'] }}</div>
                </div>
            </div>
        @endforeach
    </div>

    {{-- ====== BARIS 3: GIS COMMAND CENTER KOTA PADANG (FE-15 + CCTV) + PEMERATAAN KECAMATAN ====== --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-space-lg items-stretch">

        {{-- Peta Interaktif GIS Kota Padang --}}
        <div class="lg:col-span-8 min-w-0 bg-surface-container-lowest rounded-xl shadow-sm p-space-lg flex flex-col gap-space-md">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-space-sm">
                <div class="min-w-0">
                    <div class="flex items-center gap-space-xs">
                        <span class="h-3 w-3 shrink-0 rounded-full bg-primary animate-pulse"></span>
                        <h2 class="font-headline-sm text-headline-sm text-on-surface">Peta Sebaran Event, Kepadatan Wisata &amp; CCTV Padang</h2>
                    </div>
                    <p class="font-body-sm text-body-sm text-on-surface-variant mt-0.5">
                        Filter berdasarkan bulan atau 11 kecamatan untuk melihat pemerataan agenda budaya, sentra kuliner, serta pantauan CCTV langsung.
                    </p>
                </div>

                {{-- Legenda Layer --}}
                <div class="flex flex-wrap items-center gap-1.5 font-label-caps text-[11px] text-on-surface-variant shrink-0">
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-surface-container"><span class="h-2.5 w-2.5 rounded-full bg-[#15803D]"></span>Berlangsung</span>
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-surface-container"><span class="h-2.5 w-2.5 rounded-full bg-[#8b1e26]"></span>Event</span>
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-surface-container"><span class="h-2.5 w-2.5 rounded-full bg-[#0284c7]"></span>Wisata</span>
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-surface-container"><span class="h-2.5 w-2.5 rounded-full bg-[#d97706]"></span>Kuliner</span>
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-surface-container"><span class="h-2.5 w-2.5 rounded-full bg-[#0f172a] ring-2 ring-[#38bdf8]"></span>CCTV</span>
                </div>
            </div>

            {{-- Toolbar Kontrol Interaktif GIS --}}
            <div class="p-3 rounded-xl bg-surface-container-low border border-outline-variant/30 space-y-2.5">
                <div class="grid grid-cols-1 sm:grid-cols-12 gap-2.5">
                    <div class="sm:col-span-3">
                        <label class="block text-[10px] font-bold uppercase tracking-wider text-on-surface-variant mb-1">Filter Bulan Agenda</label>
                        <select id="gis-filter-month"
                                class="w-full h-9 px-3 rounded-lg bg-white border border-outline-variant/50 text-xs font-semibold text-on-surface focus:ring-2 focus:ring-primary">
                            <option value="all">Semua Bulan</option>
                            @foreach($namaBulanList as $num => $nm)
                                <option value="{{ $num }}">{{ $nm }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="sm:col-span-4">
                        <label class="block text-[10px] font-bold uppercase tracking-wider text-on-surface-variant mb-1">Filter Kecamatan (11 Wilayah)</label>
                        <select id="gis-filter-kecamatan"
                                class="w-full h-9 px-3 rounded-lg bg-white border border-outline-variant/50 text-xs font-semibold text-on-surface focus:ring-2 focus:ring-primary">
                            <option value="all">Seluruh Kota Padang (11 Kecamatan)</option>
                            @foreach($kecamatanMaster as $kec)
                                <option value="{{ $kec['nama'] }}">Kec. {{ $kec['nama'] }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="sm:col-span-3">
                        <label class="block text-[10px] font-bold uppercase tracking-wider text-on-surface-variant mb-1">Cari Titik Lokasi</label>
                        <input type="text" id="gis-search-input" placeholder="Event / wisata / CCTV..."
                               class="w-full h-9 px-3 rounded-lg bg-white border border-outline-variant/50 text-xs text-on-surface focus:ring-2 focus:ring-primary">
                    </div>

                    <div class="sm:col-span-2 flex items-end">
                        <button type="button" id="gis-reset-btn"
                                class="w-full h-9 px-3 rounded-lg bg-white hover:bg-surface-container border border-outline-variant/50 text-xs font-bold text-on-surface inline-flex items-center justify-center gap-1 transition cursor-pointer">
                            <span class="material-symbols-outlined text-[15px]">restart_alt</span>
                            <span>Reset</span>
                        </button>
                    </div>
                </div>

                {{-- Layer Switcher --}}
                <div class="flex flex-wrap items-center justify-between gap-2 pt-1.5 border-t border-outline-variant/25 text-xs">
                    <div class="flex flex-wrap items-center gap-3">
                        <label class="inline-flex items-center gap-1.5 cursor-pointer select-none font-semibold text-on-surface">
                            <input type="checkbox" id="layer-toggle-event" checked class="rounded text-[#8b1e26] focus:ring-[#8b1e26]">
                            <span>Event (<strong id="cnt-layer-event">{{ $mapEvents->count() }}</strong>)</span>
                        </label>
                        <label class="inline-flex items-center gap-1.5 cursor-pointer select-none font-semibold text-on-surface">
                            <input type="checkbox" id="layer-toggle-destinasi" checked class="rounded text-[#0284c7] focus:ring-[#0284c7]">
                            <span>Wisata (<strong id="cnt-layer-destinasi">{{ $mapDestinations->count() }}</strong>)</span>
                        </label>
                        <label class="inline-flex items-center gap-1.5 cursor-pointer select-none font-semibold text-on-surface">
                            <input type="checkbox" id="layer-toggle-kuliner" checked class="rounded text-[#d97706] focus:ring-[#d97706]">
                            <span>Kuliner (<strong id="cnt-layer-kuliner">{{ $mapCulinary->count() }}</strong>)</span>
                        </label>
                        <label class="inline-flex items-center gap-1.5 cursor-pointer select-none font-semibold text-on-surface">
                            <input type="checkbox" id="layer-toggle-cctv" checked class="rounded text-slate-900 focus:ring-slate-900">
                            <span>CCTV Live (<strong id="cnt-layer-cctv">{{ $mapCctvs->count() }}</strong>)</span>
                        </label>
                        <label class="inline-flex items-center gap-1.5 cursor-pointer select-none font-semibold text-on-surface">
                            <input type="checkbox" id="layer-toggle-zones" checked class="rounded text-slate-700 focus:ring-slate-700">
                            <span>Zona Kepadatan</span>
                        </label>
                    </div>

                    <span id="gis-active-filter-badge" class="text-[11px] font-bold text-primary">
                        Menampilkan seluruh Kota Padang
                    </span>
                </div>
            </div>

            {{-- Kanvas Peta Leaflet --}}
            <div class="rp-map relative flex-1 min-h-[450px] rounded-xl overflow-hidden ring-1 ring-black/5">
                <div id="gisMap" class="absolute inset-0 z-0"></div>

                {{-- Floating KPI Overlay --}}
                <div class="absolute top-3 left-3 z-[500] flex flex-wrap gap-2 pointer-events-none">
                    <div class="bg-white/95 backdrop-blur px-3 py-1.5 rounded-lg shadow text-xs">
                        <div class="text-[10px] uppercase tracking-wide text-slate-500">Event Terfilter</div>
                        <div id="hud-event-count" class="font-bold text-[#8b1e26] text-sm">{{ $mapEvents->count() }}</div>
                    </div>
                    <div class="bg-white/95 backdrop-blur px-3 py-1.5 rounded-lg shadow text-xs">
                        <div class="text-[10px] uppercase tracking-wide text-slate-500">Berlangsung</div>
                        <div id="hud-ongoing-count" class="font-bold text-[#15803D] text-sm">{{ $mapOngoing }}</div>
                    </div>
                    <div class="bg-white/95 backdrop-blur px-3 py-1.5 rounded-lg shadow text-xs">
                        <div class="text-[10px] uppercase tracking-wide text-slate-500">Wisata &amp; Kuliner</div>
                        <div id="hud-poi-count" class="font-bold text-[#0284c7] text-sm">{{ $mapDestinations->count() + $mapCulinary->count() }}</div>
                    </div>
                    <div class="bg-white/95 backdrop-blur px-3 py-1.5 rounded-lg shadow text-xs">
                        <div class="text-[10px] uppercase tracking-wide text-slate-500">CCTV Aktif</div>
                        <div id="hud-cctv-count" class="font-bold text-slate-900 text-sm">{{ $mapCctvs->count() }}</div>
                    </div>
                </div>

                {{-- Banner Analisis Radius saat Event Diklik --}}
                <div id="gis-radius-banner" class="hidden absolute bottom-3 left-3 right-14 z-[500] bg-slate-900/92 text-white backdrop-blur px-4 py-2.5 rounded-xl shadow-lg text-xs flex items-center justify-between gap-3">
                    <div class="min-w-0">
                        <div class="text-[10px] uppercase tracking-wider text-amber-300 font-bold">Analisis Dampak Radius 1,5 km</div>
                        <div id="gis-radius-text" class="truncate mt-0.5"></div>
                    </div>
                    <button type="button" onclick="window.clearGisRadius()" class="px-2.5 py-1 rounded-lg bg-white/15 hover:bg-white/25 text-[11px] font-bold shrink-0 cursor-pointer">
                        Tutup Radius
                    </button>
                </div>
            </div>
        </div>

        {{-- Kolom Kanan: Analisis Pemerataan 11 Kecamatan & Daftar Event Aktif --}}
        <div class="lg:col-span-4 min-w-0 bg-surface-container-lowest rounded-xl shadow-sm p-space-lg flex flex-col gap-space-md">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <div class="min-w-0">
                    <h2 class="font-headline-sm text-headline-sm text-on-surface">Pemerataan Agenda Wilayah</h2>
                    <p class="font-body-sm text-xs text-on-surface-variant">Klik kecamatan untuk sorot &amp; zoom peta.</p>
                </div>
                <div class="inline-flex rounded-lg bg-surface-container p-0.5 text-xs font-bold shrink-0">
                    <button type="button" id="tab-btn-kecamatan" onclick="window.switchGisSideTab('kecamatan')"
                            class="px-2.5 py-1 rounded-md bg-white text-primary shadow-2xs cursor-pointer">
                        11 Kecamatan
                    </button>
                    <button type="button" id="tab-btn-events" onclick="window.switchGisSideTab('events')"
                            class="px-2.5 py-1 rounded-md text-on-surface-variant hover:text-on-surface cursor-pointer">
                        Event ({{ $activeEventsCount }})
                    </button>
                </div>
            </div>

            <div id="gis-panel-kecamatan" class="flex-1 space-y-2 overflow-y-auto max-h-[535px] pr-1"></div>

            <div id="gis-panel-events" class="hidden flex-1 space-y-space-xs overflow-y-auto max-h-[535px] pr-1">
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
        <div class="lg:col-span-7 min-w-0 bg-surface-container-lowest rounded-xl shadow-sm p-space-lg flex flex-col gap-space-md">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-space-sm">
                <div>
                    <h2 class="font-headline-sm text-headline-sm text-on-surface">Tren Penjualan 7 Hari Terakhir</h2>
                    <p class="font-body-sm text-body-sm text-on-surface-variant">Tiket terjual dan omzet harian dari booking lunas.</p>
                </div>
                <div class="flex items-center gap-space-md text-xs shrink-0">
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
        <div class="lg:col-span-5 min-w-0 bg-surface-container-lowest rounded-xl shadow-sm p-space-lg flex flex-col gap-space-md">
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
                <div class="flex-1 min-w-0 space-y-space-sm">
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
                            <span class="text-on-surface-variant">{{ number_format($jumlah, 0, ',', '.') }} &bull; {{ $pct }}%</span>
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
        <div class="lg:col-span-8 min-w-0 bg-surface-container-lowest rounded-xl shadow-sm overflow-hidden flex flex-col">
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

        {{-- Kolom kanan: Gate + Verifikasi --}}
        <div class="lg:col-span-4 min-w-0 flex flex-col gap-space-lg">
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

                @if($pendingEventCount > 0 && Route::has('admin.event.index'))
                    <a href="{{ route('admin.event.index', ['status' => 'pending']) }}"
                       class="w-full py-2 rounded-lg bg-primary text-on-primary font-label-md text-label-md font-bold flex items-center justify-center gap-1 hover:bg-primary-container transition">
                        <span>Tinjau Pengajuan Event</span>
                        <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                    </a>
                @endif
            </div>
        </div>
    </div>
</div>

{{-- Modal Pemutar Live CCTV Kota Padang --}}
<div id="gis-cctv-modal" class="fixed inset-0 z-[1000] hidden bg-black/75 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="bg-slate-900 text-white rounded-2xl max-w-2xl w-full overflow-hidden border border-slate-700 shadow-2xl">
        <div class="px-4 py-3 bg-slate-800 flex items-center justify-between gap-3">
            <div class="min-w-0">
                <div class="text-[10px] uppercase tracking-wider text-sky-400 font-bold flex items-center gap-1.5">
                    <span class="h-2 w-2 rounded-full bg-red-500 animate-pulse"></span>
                    <span>CCTV Lalu Lintas &amp; Wisata Kota Padang</span>
                </div>
                <div id="gis-cctv-title" class="text-sm font-bold truncate mt-0.5">CCTV Kota Padang</div>
            </div>
            <button type="button" onclick="window.closeGisCctv()"
                    class="w-8 h-8 rounded-full bg-white/10 hover:bg-white/20 flex items-center justify-center shrink-0 cursor-pointer">
                <span class="material-symbols-outlined text-[18px]">close</span>
            </button>
        </div>
        <video id="gis-cctv-video" class="w-full aspect-video bg-black" controls autoplay muted playsinline></video>
        <div id="gis-cctv-msg" class="px-4 py-2 text-xs text-slate-300 bg-slate-950">Menghubungkan siaran langsung...</div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/hls.js@latest"></script>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
(function () {
    const eventsData       = @json($mapEvents);
    const destinationsData = @json($mapDestinations);
    const culinaryData     = @json($mapCulinary);
    const cctvsData        = @json($mapCctvs);
    const kecamatansData   = @json($kecamatanMaster);
    const adminLokasi      = @json($adminLokasi);
    const geoJsonUrl       = @json(asset('geojson/geo.json'));

    const mapEl = document.getElementById('gisMap');
    if (!mapEl || typeof L === 'undefined') return;

    const PADANG_CENTER = [-0.935, 100.375];
    const map = L.map(mapEl, { zoomControl: false, scrollWheelZoom: true }).setView(PADANG_CENTER, 12);
    L.control.zoom({ position: 'bottomright' }).addTo(map);

    const terang = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/Canvas/World_Light_Gray_Base/MapServer/tile/{z}/{y}/{x}', {
        maxNativeZoom: 16, maxZoom: 19, attribution: 'Tiles &copy; Esri'
    });
    const jalan = L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19, attribution: '&copy; OpenStreetMap contributors'
    });
    const gelap = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/Canvas/World_Dark_Gray_Base/MapServer/tile/{z}/{y}/{x}', {
        maxNativeZoom: 16, maxZoom: 19, attribution: 'Tiles &copy; Esri'
    });
    const satelit = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
        maxZoom: 19, attribution: 'Tiles &copy; Esri'
    });
    jalan.addTo(map);
    L.control.layers({ 'Peta Jalan': jalan, 'Terang': terang, 'Gelap': gelap, 'Satelit': satelit }, null, { position: 'topright' }).addTo(map);

    // Urutan layer: zona poligon di paling bawah agar pin tetap mudah diklik
    const zoneLayer      = L.layerGroup().addTo(map);
    const destinasiLayer = L.layerGroup().addTo(map);
    const kulinerLayer   = L.layerGroup().addTo(map);
    const eventLayer     = L.layerGroup().addTo(map);
    const cctvLayer      = L.layerGroup().addTo(map);

    let radiusCircle  = null;
    let activeHls     = null;
    let padangGeoJson = null;
    let geoLoadFailed = false;

    window.__gisCctvStreams = {};

    function esc(s) {
        return String(s == null ? '' : s).replace(/[&<>"']/g, c => ({
            '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
        }[c]));
    }

    function normKec(s) {
        return String(s || '')
            .toLowerCase()
            .replace(/^(kecamatan|kec\.?)\s+/i, '')
            .replace(/[^a-z0-9]/g, '');
    }

    function resolveKecamatanFromFeature(feature, statByNorm) {
        const p = (feature && feature.properties) ? feature.properties : {};
        const regencyRaw = String(
            p.WADMKK || p.NAMOBJ_KAB || p.NAME_2 || p.kabupaten || p.kota || p.city || ''
        ).toLowerCase();

        if (regencyRaw && (regencyRaw.includes('pariaman') || !regencyRaw.includes('padang'))) {
            return null;
        }

        const rawName = p.kecamatan || p.Kecamatan || p.WADMKC || p.NAMOBJ || p.NAME_3 || p.nama || p.name || '';
        return statByNorm[normKec(rawName)] || null;
    }

    function haversineKm(lat1, lon1, lat2, lon2) {
        const R = 6371;
        const dLat = (lat2 - lat1) * Math.PI / 180;
        const dLon = (lon2 - lon1) * Math.PI / 180;
        const a = Math.sin(dLat / 2) ** 2 +
            Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) * Math.sin(dLon / 2) ** 2;
        return 2 * R * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
    }

    // Pin Kantor Dinas Pariwisata Kota Padang
    const adminIcon = L.divIcon({
        className: '',
        html: '<div class="rp-admin"><span class="ring"></span><span class="core"><span class="material-symbols-outlined">apartment</span></span></div>',
        iconSize: [38, 38], iconAnchor: [19, 19], popupAnchor: [0, -22]
    });
    L.marker([adminLokasi.lat, adminLokasi.lng], { icon: adminIcon, zIndexOffset: 1000 })
        .addTo(map)
        .bindPopup(
            '<div style="min-width:210px">' +
            '<div style="font-size:10px;letter-spacing:.06em;text-transform:uppercase;color:#b45309;font-weight:700">Command Center Admin</div>' +
            '<div style="font-weight:700;font-size:14px;color:#1e293b;margin-top:2px">' + esc(adminLokasi.nama) + '</div>' +
            '<div style="font-size:12px;color:#64748b;margin-top:2px">' + esc(adminLokasi.alamat) + '</div>' +
            '</div>'
        );

    window.playGisCctvById = function (camId) {
        const cam = window.__gisCctvStreams[camId];
        if (!cam) return;
        window.openGisCctv(cam.title, cam.stream);
    };

    // Modal Pemutar Live CCTV
    window.openGisCctv = function (title, streamUrl) {
        const modal = document.getElementById('gis-cctv-modal');
        const video = document.getElementById('gis-cctv-video');
        const msg   = document.getElementById('gis-cctv-msg');
        document.getElementById('gis-cctv-title').textContent = title;
        msg.textContent = 'Menghubungkan siaran langsung...';
        modal.classList.remove('hidden');

        if (activeHls) {
            activeHls.destroy();
            activeHls = null;
        }

        if (typeof Hls !== 'undefined' && Hls.isSupported()) {
            activeHls = new Hls({
                lowLatencyMode: false,
                liveSyncDurationCount: 3,
                backBufferLength: 30
            });
            activeHls.loadSource(streamUrl);
            activeHls.attachMedia(video);
            activeHls.on(Hls.Events.MANIFEST_PARSED, () => {
                msg.textContent = 'Siaran langsung aktif';
                video.play().catch(() => {});
            });
            activeHls.on(Hls.Events.ERROR, (ev, data) => {
                console.error('HLS Detail Error:', data);
                if (data.fatal) {
                    const httpCode = data.response && data.response.code ? ' (HTTP ' + data.response.code + ')' : '';
                    msg.textContent = 'Gagal: ' + data.type + ' — ' + data.details + httpCode;
                }
            });
        } else if (video.canPlayType('application/vnd.apple.mpegurl')) {
            video.src = streamUrl;
            msg.textContent = 'Siaran langsung aktif';
            video.play().catch(() => {});
        } else {
            msg.textContent = 'Browser tidak mendukung format HLS (.m3u8).';
        }
    };

    window.closeGisCctv = function () {
        const modal = document.getElementById('gis-cctv-modal');
        const video = document.getElementById('gis-cctv-video');
        if (activeHls) {
            activeHls.destroy();
            activeHls = null;
        }
        video.pause();
        video.removeAttribute('src');
        modal.classList.add('hidden');
    };

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') window.closeGisCctv();
    });

    // Analisis Radius 1,5 km saat Event Diklik
    window.inspectEventRadius = function (lat, lng, title) {
        if (radiusCircle) map.removeLayer(radiusCircle);
        radiusCircle = L.circle([lat, lng], {
            radius: 1500,
            color: '#8b1e26',
            weight: 2,
            fillColor: '#8b1e26',
            fillOpacity: 0.08,
            dashArray: '6 6'
        }).addTo(map);

        const nearDest = destinationsData.filter(d => haversineKm(lat, lng, d.lat, d.lng) <= 1.5).length;
        const nearCul  = culinaryData.filter(c => haversineKm(lat, lng, c.lat, c.lng) <= 1.5).length;
        const nearCam  = cctvsData.filter(cam => haversineKm(lat, lng, cam.lat, cam.lng) <= 1.5).length;

        const banner = document.getElementById('gis-radius-banner');
        const txt    = document.getElementById('gis-radius-text');
        if (banner && txt) {
            txt.innerHTML = 'Di sekitar <b>' + esc(title) + '</b> terdapat <b>' + nearCul + ' kuliner/UMKM</b>, <b>' + nearDest + ' destinasi wisata</b> &amp; <b>' + nearCam + ' kamera CCTV</b>.';
            banner.classList.remove('hidden');
        }
    };

    window.clearGisRadius = function () {
        if (radiusCircle) {
            map.removeLayer(radiusCircle);
            radiusCircle = null;
        }
        const banner = document.getElementById('gis-radius-banner');
        if (banner) banner.classList.add('hidden');
    };

    window.focusKecamatan = function (kecName) {
        const sel = document.getElementById('gis-filter-kecamatan');
        if (sel) {
            sel.value = kecName;
            renderGis();
        }
    };

    window.switchGisSideTab = function (tab) {
        const pKec = document.getElementById('gis-panel-kecamatan');
        const pEv  = document.getElementById('gis-panel-events');
        const bKec = document.getElementById('tab-btn-kecamatan');
        const bEv  = document.getElementById('tab-btn-events');
        if (tab === 'kecamatan') {
            pKec.classList.remove('hidden');
            pEv.classList.add('hidden');
            bKec.className = 'px-2.5 py-1 rounded-md bg-white text-primary shadow-2xs cursor-pointer';
            bEv.className  = 'px-2.5 py-1 rounded-md text-on-surface-variant hover:text-on-surface cursor-pointer';
        } else {
            pKec.classList.add('hidden');
            pEv.classList.remove('hidden');
            bEv.className  = 'px-2.5 py-1 rounded-md bg-white text-primary shadow-2xs cursor-pointer';
            bKec.className = 'px-2.5 py-1 rounded-md text-on-surface-variant hover:text-on-surface cursor-pointer';
        }
    };

    function renderGis() {
        const monthVal = document.getElementById('gis-filter-month').value;
        const kecVal   = document.getElementById('gis-filter-kecamatan').value;
        const qVal     = document.getElementById('gis-search-input').value.trim().toLowerCase();

        const showEvent = document.getElementById('layer-toggle-event').checked;
        const showDest  = document.getElementById('layer-toggle-destinasi').checked;
        const showKul   = document.getElementById('layer-toggle-kuliner').checked;
        const showCctv  = document.getElementById('layer-toggle-cctv').checked;
        const showZones = document.getElementById('layer-toggle-zones').checked;

        eventLayer.clearLayers();
        destinasiLayer.clearLayers();
        kulinerLayer.clearLayers();
        cctvLayer.clearLayers();
        zoneLayer.clearLayers();

        const filteredEvents = eventsData.filter(e => {
            if (monthVal !== 'all' && String(e.month) !== String(monthVal)) return false;
            if (kecVal !== 'all' && e.kecamatan !== kecVal) return false;
            if (qVal !== '' && !(`${e.title} ${e.venue || ''} ${e.address || ''} ${e.kecamatan}`).toLowerCase().includes(qVal)) return false;
            return true;
        });

        const filteredDest = destinationsData.filter(d => {
            if (kecVal !== 'all' && d.kecamatan !== kecVal) return false;
            if (qVal !== '' && !(`${d.title} ${d.category || ''} ${d.address || ''} ${d.kecamatan}`).toLowerCase().includes(qVal)) return false;
            return true;
        });

        const filteredKul = culinaryData.filter(c => {
            if (kecVal !== 'all' && c.kecamatan !== kecVal) return false;
            if (qVal !== '' && !(`${c.title} ${c.category || ''} ${c.address || ''} ${c.kecamatan}`).toLowerCase().includes(qVal)) return false;
            return true;
        });

        const filteredCctv = cctvsData.filter(cam => {
            if (kecVal !== 'all' && cam.kecamatan !== kecVal) return false;
            if (qVal !== '' && !(`${cam.title} ${cam.address || ''} ${cam.kecamatan}`).toLowerCase().includes(qVal)) return false;
            return true;
        });

        // Update Counter & HUD
        document.getElementById('cnt-layer-event').textContent     = filteredEvents.length;
        document.getElementById('cnt-layer-destinasi').textContent = filteredDest.length;
        document.getElementById('cnt-layer-kuliner').textContent   = filteredKul.length;
        document.getElementById('cnt-layer-cctv').textContent      = filteredCctv.length;

        document.getElementById('hud-event-count').textContent   = filteredEvents.length;
        document.getElementById('hud-ongoing-count').textContent = filteredEvents.filter(e => e.status === 'ongoing').length;
        document.getElementById('hud-poi-count').textContent     = filteredDest.length + filteredKul.length;
        document.getElementById('hud-cctv-count').textContent    = filteredCctv.length;

        const badge = document.getElementById('gis-active-filter-badge');
        badge.textContent = kecVal === 'all'
            ? (monthVal === 'all' ? 'Menampilkan seluruh Kota Padang' : 'Filter Bulan ke-' + monthVal)
            : 'Fokus: Kec. ' + kecVal;

        const bounds = [];

        // 1. Render Event
        if (showEvent) {
            filteredEvents.forEach(e => {
                const c = e.status === 'ongoing' ? '#15803D' : (['published', 'upcoming'].includes(e.status) ? '#8b1e26' : '#64748b');
                const pulse = e.status === 'ongoing' ? `<span class="pulse" style="background:${c}"></span>` : '';
                const icon = L.divIcon({
                    className: '',
                    html: `<div class="rp-pin">${pulse}<span class="dot" style="background:${c}"></span></div>`,
                    iconSize: [22, 22], iconAnchor: [11, 11], popupAnchor: [0, -12]
                });
                const tgl = e.start ? (e.start + (e.end && e.end !== e.start ? ' – ' + e.end : '')) : '-';
                const popup =
                    `<div style="min-width:220px">` +
                    `<div style="font-size:10px;font-weight:700;text-transform:uppercase;color:${c}">Event &bull; Kec. ${esc(e.kecamatan)}</div>` +
                    `<div style="font-weight:700;font-size:14px;color:#1e293b;margin-top:2px">${esc(e.title)}</div>` +
                    `<div style="font-size:12px;color:#64748b;margin-top:2px">${esc(e.venue || '-')}</div>` +
                    `<div style="display:flex;justify-content:space-between;margin-top:8px;font-size:11px;color:#475569">` +
                    `<span>${esc(tgl)}</span><span>Tiket: <b>${e.tickets}</b></span></div>` +
                    `<button type="button" onclick="window.inspectEventRadius(${e.lat}, ${e.lng}, '${esc(e.title).replace(/'/g, "\\'")}')" ` +
                    `style="margin-top:8px;width:100%;padding:6px 10px;border-radius:8px;border:none;background:#8b1e26;color:#fff;font-size:11px;font-weight:700;cursor:pointer">` +
                    `Cek Kuliner &amp; Wisata Radius 1,5 km</button>` +
                    `</div>`;

                const marker = L.marker([e.lat, e.lng], { icon }).bindPopup(popup);
                marker.on('click', () => window.inspectEventRadius(e.lat, e.lng, e.title));
                marker.addTo(eventLayer);
                bounds.push([e.lat, e.lng]);
            });
        }

        // 2. Render Destinasi Wisata
        if (showDest) {
            filteredDest.forEach(d => {
                const icon = L.divIcon({
                    className: '',
                    html: '<div class="rp-poi" style="background:#0284c7"><span class="material-symbols-outlined">landscape</span></div>',
                    iconSize: [26, 26], iconAnchor: [13, 13], popupAnchor: [0, -14]
                });
                const popup =
                    `<div style="min-width:200px">` +
                    `<div style="font-size:10px;font-weight:700;text-transform:uppercase;color:#0284c7">Destinasi Wisata &bull; Kec. ${esc(d.kecamatan)}</div>` +
                    `<div style="font-weight:700;font-size:14px;color:#1e293b;margin-top:2px">${esc(d.title)}</div>` +
                    `<div style="font-size:11px;color:#64748b;margin-top:2px">${esc(d.address)}</div>` +
                    (d.rating ? `<div style="margin-top:6px;font-size:11px;color:#b45309;font-weight:700">Rating: ${d.rating} / 5.0</div>` : '') +
                    `</div>`;
                L.marker([d.lat, d.lng], { icon }).bindPopup(popup).addTo(destinasiLayer);
                bounds.push([d.lat, d.lng]);
            });
        }

        // 3. Render Sentra Kuliner & UMKM
        if (showKul) {
            filteredKul.forEach(c => {
                const icon = L.divIcon({
                    className: '',
                    html: '<div class="rp-poi" style="background:#d97706"><span class="material-symbols-outlined">restaurant</span></div>',
                    iconSize: [26, 26], iconAnchor: [13, 13], popupAnchor: [0, -14]
                });
                const popup =
                    `<div style="min-width:200px">` +
                    `<div style="font-size:10px;font-weight:700;text-transform:uppercase;color:#d97706">Sentra Kuliner &bull; Kec. ${esc(c.kecamatan)}</div>` +
                    `<div style="font-weight:700;font-size:14px;color:#1e293b;margin-top:2px">${esc(c.title)}</div>` +
                    `<div style="font-size:11px;color:#64748b;margin-top:2px">${esc(c.address)}</div>` +
                    `</div>`;
                L.marker([c.lat, c.lng], { icon }).bindPopup(popup).addTo(kulinerLayer);
                bounds.push([c.lat, c.lng]);
            });
        }

        // 4. Render CCTV Live (Dikelompokkan per lokasi + popup grid 2 kolom)
        if (showCctv) {
            const cctvGroups = [];
            filteredCctv.forEach(cam => {
                window.__gisCctvStreams[cam.id] = cam;

                let grp = cctvGroups.find(g =>
                    Math.abs(g.lat - cam.lat) < 0.001 &&
                    Math.abs(g.lng - cam.lng) < 0.001
                );

                if (!grp) {
                    const baseTitle = String(cam.title || 'Lokasi CCTV')
                        .replace(/\s*\(Kamera\s*\d+\)\s*$/i, '')
                        .split(' - ')[0]
                        .trim();

                    grp = {
                        title: baseTitle,
                        kecamatan: cam.kecamatan,
                        address: cam.address,
                        lat: cam.lat,
                        lng: cam.lng,
                        cameras: []
                    };
                    cctvGroups.push(grp);
                }
                grp.cameras.push(cam);
            });

            cctvGroups.forEach(grp => {
                const countBadge = grp.cameras.length > 1
                    ? `<span style="position:absolute;top:-5px;right:-6px;min-width:16px;height:16px;padding:0 4px;border-radius:9999px;background:#38bdf8;color:#0f172a;font-size:10px;font-weight:800;display:flex;align-items:center;justify-content:center;border:1.5px solid #fff">${grp.cameras.length}</span>`
                    : '';

                const camIcon = L.divIcon({
                    className: '',
                    html: `<div style="position:relative"><div class="rp-poi" style="background:#0f172a;border-color:#38bdf8"><span class="material-symbols-outlined">videocam</span></div>${countBadge}</div>`,
                    iconSize: [26, 26], iconAnchor: [13, 13], popupAnchor: [0, -14]
                });

                const cardsHtml = grp.cameras.map(cam => `
                    <button type="button" onclick="window.playGisCctvById(${cam.id})"
                            style="display:flex;flex-direction:column;align-items:center;gap:6px;padding:8px;border:1px solid #e2e8f0;border-radius:8px;background:#f8fafc;cursor:pointer;text-align:center">
                        <div style="width:100%;height:56px;border-radius:6px;background:#0f172a;display:flex;align-items:center;justify-content:center">
                            <span style="width:32px;height:32px;border-radius:9999px;border:2px solid #fff;display:flex;align-items:center;justify-content:center">
                                <span style="margin-left:3px;width:0;height:0;border-top:6px solid transparent;border-bottom:6px solid transparent;border-left:10px solid #fff"></span>
                            </span>
                        </div>
                        <span style="font-size:11px;font-weight:600;color:#1e293b;line-height:1.25">${esc(cam.title)}</span>
                    </button>
                `).join('');

                const popupHtml = `
                    <div style="min-width:260px;max-width:310px">
                        <div style="font-size:10px;font-weight:700;text-transform:uppercase;color:#0284c7">CCTV Live &bull; Kec. ${esc(grp.kecamatan)}</div>
                        <div style="font-weight:700;font-size:14px;color:#0f172a;margin-top:2px">${esc(grp.title)}</div>
                        <div style="font-size:11px;color:#64748b;border-bottom:1px solid #e2e8f0;padding-bottom:6px;margin:2px 0 8px">${grp.cameras.length} Kamera Tersedia</div>
                        <div style="display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:8px;max-height:220px;overflow-y:auto">
                            ${cardsHtml}
                        </div>
                    </div>
                `;

                L.marker([grp.lat, grp.lng], { icon: camIcon })
                    .bindPopup(popupHtml, { maxWidth: 330 })
                    .bindTooltip(`CCTV: ${grp.title} (${grp.cameras.length} kamera)`)
                    .addTo(cctvLayer);

                bounds.push([grp.lat, grp.lng]);
            });
        }

        // 5. Statistik & Zona Pemerataan 11 Kecamatan (Poligon geojson/geo.json)
        const monthFilteredEvents = eventsData.filter(e => monthVal === 'all' || String(e.month) === String(monthVal));
        const kecStats = kecamatansData.map(k => {
            const evCnt   = monthFilteredEvents.filter(e => e.kecamatan === k.nama).length;
            const destCnt = destinationsData.filter(d => d.kecamatan === k.nama).length;
            const kulCnt  = culinaryData.filter(c => c.kecamatan === k.nama).length;
            const camCnt  = cctvsData.filter(cam => cam.kecamatan === k.nama).length;
            return { ...k, evCnt, destCnt, kulCnt, camCnt };
        }).sort((a, b) => b.evCnt - a.evCnt || (b.destCnt + b.kulCnt) - (a.destCnt + a.kulCnt));

        const statByNorm = {};
        kecStats.forEach(k => { statByNorm[normKec(k.nama)] = k; });

        let selectedPolyBounds = null;

        if (showZones) {
            if (padangGeoJson) {
                const geoLayer = L.geoJSON(padangGeoJson, {
                    filter: (feature) => {
                        const k = resolveKecamatanFromFeature(feature, statByNorm);
                        if (!k) return false;
                        if (kecVal !== 'all' && k.nama !== kecVal) return false;
                        return true;
                    },
                    style: (feature) => {
                        const k = resolveKecamatanFromFeature(feature, statByNorm);
                        const evCnt = k ? k.evCnt : 0;
                        const zoneColor = evCnt >= 3 ? '#dc2626' : (evCnt >= 1 ? '#d97706' : '#64748b');
                        const isFocused = k && k.nama === kecVal;
                        return {
                            color: zoneColor,
                            weight: isFocused ? 3 : 1.75,
                            opacity: 0.9,
                            fillColor: zoneColor,
                            fillOpacity: isFocused ? 0.16 : (evCnt >= 3 ? 0.14 : (evCnt >= 1 ? 0.08 : 0.04))
                        };
                    },
                    onEachFeature: (feature, layer) => {
                        const k = resolveKecamatanFromFeature(feature, statByNorm);
                        if (!k) return;

                        if (kecVal !== 'all' && k.nama === kecVal) {
                            selectedPolyBounds = layer.getBounds();
                        }

                        layer.bindTooltip(
                            `<strong>Kec. ${esc(k.nama)}</strong>: ${k.evCnt} Event &bull; ${k.destCnt} Wisata &bull; ${k.kulCnt} Kuliner &bull; ${k.camCnt} CCTV`,
                            { sticky: true, direction: 'top' }
                        );

                        layer.on({
                            mouseover: (e) => e.target.setStyle({ weight: 3, fillOpacity: 0.22 }),
                            mouseout: (e) => geoLayer.resetStyle(e.target),
                            click: () => window.focusKecamatan(k.nama)
                        });
                    }
                }).addTo(zoneLayer);
            } else if (geoLoadFailed) {
                kecStats.forEach(k => {
                    if (kecVal !== 'all' && k.nama !== kecVal) return;
                    const zoneColor = k.evCnt >= 3 ? '#dc2626' : (k.evCnt >= 1 ? '#d97706' : '#64748b');
                    L.circle([k.lat, k.lng], {
                        radius: 1300,
                        color: zoneColor,
                        weight: k.nama === kecVal ? 2.5 : 1,
                        fillColor: zoneColor,
                        fillOpacity: k.evCnt >= 3 ? 0.14 : (k.evCnt >= 1 ? 0.08 : 0.04)
                    }).bindTooltip(`Kec. ${k.nama}: ${k.evCnt} Event • ${k.destCnt} Wisata • ${k.kulCnt} Kuliner • ${k.camCnt} CCTV`).addTo(zoneLayer);
                });
            }
        }

        const panelKec = document.getElementById('gis-panel-kecamatan');
        if (panelKec) {
            panelKec.innerHTML = kecStats.map(k => {
                const isSelected = kecVal === k.nama;
                let statusBadge = '<span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-600">Sepi Agenda</span>';
                if (k.evCnt >= 3) {
                    statusBadge = '<span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-red-100 text-red-700">Padat / Menumpuk</span>';
                } else if (k.evCnt >= 1) {
                    statusBadge = '<span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-700">Aktif Merata</span>';
                }

                return `
                    <button type="button" onclick="window.focusKecamatan('${esc(k.nama)}')"
                            class="w-full text-left p-3 rounded-xl border transition cursor-pointer ${isSelected ? 'bg-primary-fixed/40 border-primary' : 'bg-surface-container-low border-transparent hover:border-outline-variant/50'}">
                        <div class="flex items-center justify-between gap-2">
                            <span class="font-bold text-xs text-on-surface">Kec. ${esc(k.nama)}</span>
                            ${statusBadge}
                        </div>
                        <div class="mt-1.5 flex flex-wrap items-center gap-3 text-[11px] text-on-surface-variant">
                            <span><b class="text-[#8b1e26]">${k.evCnt}</b> Event</span>
                            <span><b class="text-[#0284c7]">${k.destCnt}</b> Wisata</span>
                            <span><b class="text-[#d97706]">${k.kulCnt}</b> Kuliner</span>
                            <span><b class="text-slate-900">${k.camCnt}</b> CCTV</span>
                        </div>
                    </button>
                `;
            }).join('');
        }

        // Posisikan Kamera Peta sesuai batas poligon kecamatan atau seluruh pin
        if (kecVal !== 'all') {
            if (selectedPolyBounds && selectedPolyBounds.isValid()) {
                map.fitBounds(selectedPolyBounds, { padding: [30, 30], maxZoom: 14 });
            } else {
                const targetKec = kecamatansData.find(k => k.nama === kecVal);
                if (targetKec) {
                    map.flyTo([targetKec.lat, targetKec.lng], 13, { duration: 0.8 });
                }
            }
        } else if (bounds.length > 0) {
            map.fitBounds(bounds, { padding: [45, 45], maxZoom: 14 });
        } else {
            map.setView(PADANG_CENTER, 12);
        }
    }

    ['gis-filter-month', 'gis-filter-kecamatan', 'layer-toggle-event', 'layer-toggle-destinasi', 'layer-toggle-kuliner', 'layer-toggle-cctv', 'layer-toggle-zones']
        .forEach(id => {
            const elCtrl = document.getElementById(id);
            if (elCtrl) elCtrl.addEventListener('change', renderGis);
        });

    const searchCtrl = document.getElementById('gis-search-input');
    if (searchCtrl) searchCtrl.addEventListener('input', renderGis);

    const resetBtn = document.getElementById('gis-reset-btn');
    if (resetBtn) {
        resetBtn.addEventListener('click', () => {
            document.getElementById('gis-filter-month').value = 'all';
            document.getElementById('gis-filter-kecamatan').value = 'all';
            document.getElementById('gis-search-input').value = '';
            document.getElementById('layer-toggle-event').checked = true;
            document.getElementById('layer-toggle-destinasi').checked = true;
            document.getElementById('layer-toggle-kuliner').checked = true;
            document.getElementById('layer-toggle-cctv').checked = true;
            document.getElementById('layer-toggle-zones').checked = true;
            window.clearGisRadius();
            renderGis();
        });
    }

    renderGis();

    fetch(geoJsonUrl)
        .then(res => {
            if (!res.ok) throw new Error('HTTP ' + res.status);
            return res.json();
        })
        .then(data => {
            padangGeoJson = data;
            renderGis();
        })
        .catch(err => {
            console.error('Gagal memuat geojson/geo.json:', err);
            geoLoadFailed = true;
            renderGis();
        });

    setTimeout(() => map.invalidateSize(), 250);
    window.addEventListener('resize', () => map.invalidateSize());
})();
</script>
@endsection
