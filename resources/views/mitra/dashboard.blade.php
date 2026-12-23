@extends('layouts.dashboard')

@section('title', ($isEventMitra ?? true) ? 'Dasbor Mitra Event' : 'Dasbor Mitra')

@section('content')
@php
    use Illuminate\Support\Facades\DB;
    use Illuminate\Support\Facades\Schema;
    use Illuminate\Support\Facades\Route;
    use Carbon\Carbon;

    $dashRecentCheckIns     = collect();
    $dashTotalCheckedIn     = 0;
    $dashTotalPaidItems     = 0;
    $dashGeofenceVerified   = 0;
    $dashEventQuotaSummary  = collect();
    $dashOriginStats        = collect();
    $dashAllEventsList      = collect();
    $dashParticipantRoster  = collect();

    // Data default grafik pertumbuhan pendaftar harian (14 hari terakhir)
    $dashReg14Labels  = [];
    $dashReg14New     = [];
    $dashReg14Cum     = [];
    $dashReg14Checkin = [];

    for ($i = 13; $i >= 0; $i--) {
        $d = now()->subDays($i);
        $dashReg14Labels[]  = $d->translatedFormat('d M');
        $dashReg14New[]     = 0;
        $dashReg14Cum[]     = 0;
        $dashReg14Checkin[] = 0;
    }

    if (isset($mitra) && Schema::hasTable('mitra_events') && Schema::hasTable('events')) {
        $mEvents = DB::table('mitra_events')
            ->where('mitra_id', $mitra->id)
            ->orderByDesc('start_date')
            ->get();

        $slugs  = $mEvents->pluck('slug')->filter()->values()->all();
        $titles = $mEvents->pluck('title')->filter()->values()->all();
        $evCols = Schema::getColumnListing('events');

        $publicEvents = DB::table('events')
            ->where(function ($q) use ($evCols, $slugs, $titles) {
                if (!empty($slugs) && in_array('slug', $evCols, true)) {
                    $q->orWhereIn('slug', $slugs);
                }
                if (!empty($titles) && in_array('title', $evCols, true)) {
                    $q->orWhereIn('title', $titles);
                }
            })
            ->orderByDesc('start_date')
            ->get();

        $dashAllEventsList = $publicEvents->map(fn ($ev) => (object) [
            'id'         => $ev->id,
            'title'      => $ev->title,
            'start_date' => $ev->start_date ?? null,
            'location'   => $ev->venue_name ?? $ev->location ?? $ev->address ?? '-',
        ]);

        $publicEventIds = $publicEvents->pluck('id')->all();

        if (!empty($publicEventIds) && Schema::hasTable('event_bookings') && Schema::hasTable('event_ticket_items')) {
            $itemCols    = Schema::getColumnListing('event_ticket_items');
            $bookingCols = Schema::getColumnListing('event_bookings');
            $fkCol       = in_array('booking_id', $itemCols, true) ? 'booking_id' : 'event_booking_id';
            $orderCol    = in_array('checked_in_at', $itemCols, true) ? 'event_ticket_items.checked_in_at' : 'event_ticket_items.id';
            $hasStatus   = in_array('check_in_status', $itemCols, true);
            $hasTicketTypes = Schema::hasTable('event_ticket_types');
            $ttCols      = $hasTicketTypes ? Schema::getColumnListing('event_ticket_types') : [];

            $dashTotalPaidItems = (int) DB::table('event_ticket_items')
                ->join('event_bookings', "event_ticket_items.{$fkCol}", '=', 'event_bookings.id')
                ->whereIn('event_bookings.event_id', $publicEventIds)
                ->where('event_bookings.payment_status', 'paid')
                ->count();

            if ($hasStatus) {
                $dashTotalCheckedIn = (int) DB::table('event_ticket_items')
                    ->join('event_bookings', "event_ticket_items.{$fkCol}", '=', 'event_bookings.id')
                    ->whereIn('event_bookings.event_id', $publicEventIds)
                    ->whereIn('event_ticket_items.check_in_status', ['checked_in', 'used'])
                    ->count();

                if (in_array('geofence_status', $itemCols, true)) {
                    $dashGeofenceVerified = (int) DB::table('event_ticket_items')
                        ->join('event_bookings', "event_ticket_items.{$fkCol}", '=', 'event_bookings.id')
                        ->whereIn('event_bookings.event_id', $publicEventIds)
                        ->whereIn('event_ticket_items.check_in_status', ['checked_in', 'used'])
                        ->where('event_ticket_items.geofence_status', 'verified')
                        ->count();
                }

                $dashRecentCheckIns = DB::table('event_ticket_items')
                    ->join('event_bookings', "event_ticket_items.{$fkCol}", '=', 'event_bookings.id')
                    ->leftJoin('events', 'event_bookings.event_id', '=', 'events.id')
                    ->leftJoin('event_ticket_types', 'event_ticket_items.ticket_type_id', '=', 'event_ticket_types.id')
                    ->whereIn('event_bookings.event_id', $publicEventIds)
                    ->whereIn('event_ticket_items.check_in_status', ['checked_in', 'used'])
                    ->select(
                        'event_ticket_items.*',
                        'event_bookings.booking_code',
                        'event_bookings.customer_name',
                        'events.title as event_title',
                        'event_ticket_types.name as ticket_type_name'
                    )
                    ->orderByDesc($orderCol)
                    ->limit(5)
                    ->get();
            }

            // Query Rekap Lengkap Peserta & Kehadiran untuk Export Excel/CSV & Grafik Harian (FE-11)
            $rosterQuery = DB::table('event_ticket_items')
                ->join('event_bookings', "event_ticket_items.{$fkCol}", '=', 'event_bookings.id')
                ->leftJoin('events', 'event_bookings.event_id', '=', 'events.id');

            if ($hasTicketTypes && in_array('ticket_type_id', $itemCols, true)) {
                $rosterQuery->leftJoin('event_ticket_types', 'event_ticket_items.ticket_type_id', '=', 'event_ticket_types.id');
            }

            $selectFields = [
                'event_ticket_items.id as item_id',
                'event_bookings.id as booking_id',
                'event_bookings.event_id',
                'event_bookings.booking_code',
                'event_bookings.customer_name',
                'event_bookings.payment_status',
                'event_bookings.created_at as booking_created_at',
                'events.title as event_title',
                'events.start_date as event_start_date',
            ];

            if (in_array('ticket_code', $itemCols, true)) $selectFields[] = 'event_ticket_items.ticket_code';
            if (in_array('holder_name', $itemCols, true)) $selectFields[] = 'event_ticket_items.holder_name';
            if (in_array('check_in_status', $itemCols, true)) $selectFields[] = 'event_ticket_items.check_in_status';
            if (in_array('checked_in_at', $itemCols, true)) $selectFields[] = 'event_ticket_items.checked_in_at';
            if (in_array('geofence_status', $itemCols, true)) $selectFields[] = 'event_ticket_items.geofence_status';
            if (in_array('visitor_origin', $itemCols, true)) $selectFields[] = 'event_ticket_items.visitor_origin as item_origin';
            if (in_array('price', $itemCols, true)) $selectFields[] = 'event_ticket_items.price as item_price';
            if (in_array('created_at', $itemCols, true)) $selectFields[] = 'event_ticket_items.created_at as item_created_at';

            if (in_array('customer_email', $bookingCols, true)) $selectFields[] = 'event_bookings.customer_email';
            if (in_array('customer_phone', $bookingCols, true)) $selectFields[] = 'event_bookings.customer_phone';
            if (in_array('payment_method', $bookingCols, true)) $selectFields[] = 'event_bookings.payment_method';
            if (in_array('total_amount', $bookingCols, true)) $selectFields[] = 'event_bookings.total_amount';
            if (in_array('visitor_origin', $bookingCols, true)) $selectFields[] = 'event_bookings.visitor_origin as booking_origin';

            if ($hasTicketTypes && in_array('ticket_type_id', $itemCols, true)) {
                $selectFields[] = 'event_ticket_types.name as ticket_type_name';
                if (in_array('price', $ttCols, true)) {
                    $selectFields[] = 'event_ticket_types.price as type_price';
                }
            }

            $rawRoster = $rosterQuery
                ->whereIn('event_bookings.event_id', $publicEventIds)
                ->where('event_bookings.payment_status', 'paid')
                ->select($selectFields)
                ->orderByDesc('event_bookings.created_at')
                ->get();

            $dashParticipantRoster = $rawRoster->map(function ($row) {
                $regTimestamp = $row->item_created_at ?? $row->booking_created_at ?? now()->toDateTimeString();
                $regCarbon    = Carbon::parse($regTimestamp);
                $isCheckedIn  = in_array($row->check_in_status ?? '', ['checked_in', 'used'], true) || ! empty($row->checked_in_at);
                $origin       = trim((string) ($row->item_origin ?? $row->booking_origin ?? ''));

                return (object) [
                    'event_id'        => (int) ($row->event_id ?? 0),
                    'event_title'     => $row->event_title ?? 'Event Mitra',
                    'event_date'      => !empty($row->event_start_date) ? Carbon::parse($row->event_start_date)->format('d/m/Y') : '-',
                    'booking_code'    => $row->booking_code ?? '-',
                    'ticket_code'     => $row->ticket_code ?? ('TKT-' . str_pad((string) ($row->item_id ?? 0), 5, '0', STR_PAD_LEFT)),
                    'participant'     => trim((string) ($row->holder_name ?? '')) ?: ($row->customer_name ?? 'Pengunjung'),
                    'email'           => $row->customer_email ?? '-',
                    'phone'           => $row->customer_phone ?? '-',
                    'ticket_type'     => $row->ticket_type_name ?? 'Reguler',
                    'price'           => (float) ($row->item_price ?? $row->type_price ?? 0),
                    'payment_method'  => strtoupper((string) ($row->payment_method ?? 'QRIS')),
                    'origin'          => $origin !== '' ? $origin : 'Tidak tercatat',
                    'is_checked_in'   => $isCheckedIn,
                    'status_label'    => $isCheckedIn ? 'Hadir (Sudah Check-In)' : 'Belum Check-In',
                    'checked_in_at'   => !empty($row->checked_in_at) ? Carbon::parse($row->checked_in_at)->format('d/m/Y H:i') : '-',
                    'geofence'        => ($row->geofence_status ?? '') === 'verified' ? 'Tervalidasi GPS' : ($isCheckedIn ? 'Manual Gate' : '-'),
                    'registered_date' => $regCarbon->format('Y-m-d'),
                    'registered_at'   => $regCarbon->format('d/m/Y H:i'),
                ];
            });

            // Hitung Pertumbuhan Pendaftar Harian (14 Hari Terakhir & Akumulasi Total)
            $startWindowStr = now()->subDays(13)->startOfDay()->format('Y-m-d');
            $priorCount = $dashParticipantRoster->filter(fn ($p) => $p->registered_date < $startWindowStr)->count();

            $dailyNewMap     = [];
            $dailyCheckinMap = [];
            for ($i = 13; $i >= 0; $i--) {
                $dateKey = now()->subDays($i)->format('Y-m-d');
                $dailyNewMap[$dateKey]     = 0;
                $dailyCheckinMap[$dateKey] = 0;
            }

            foreach ($dashParticipantRoster as $p) {
                if (array_key_exists($p->registered_date, $dailyNewMap)) {
                    $dailyNewMap[$p->registered_date]++;
                    if ($p->is_checked_in) {
                        $dailyCheckinMap[$p->registered_date]++;
                    }
                }
            }

            $dashReg14Labels  = [];
            $dashReg14New     = [];
            $dashReg14Cum     = [];
            $dashReg14Checkin = [];
            $runningTotal     = $priorCount;

            foreach ($dailyNewMap as $dateKey => $newCount) {
                $runningTotal += $newCount;
                $dashReg14Labels[]  = Carbon::parse($dateKey)->translatedFormat('d M');
                $dashReg14New[]     = $newCount;
                $dashReg14Cum[]     = $runningTotal;
                $dashReg14Checkin[] = $dailyCheckinMap[$dateKey];
            }

            // Statistik Asal Daerah Pengunjung (dari kolom yang tersedia)
            $itemOriginCol = collect(['visitor_origin', 'asal_daerah', 'city', 'kota'])
                ->first(fn ($c) => in_array($c, $itemCols, true));
            $bookOriginCol = collect(['visitor_origin', 'asal_daerah', 'customer_city', 'city', 'kota'])
                ->first(fn ($c) => in_array($c, $bookingCols, true));

            if ($itemOriginCol || $bookOriginCol) {
                $originExpr = $itemOriginCol && $bookOriginCol
                    ? "COALESCE(NULLIF(TRIM(event_ticket_items.{$itemOriginCol}), ''), NULLIF(TRIM(event_bookings.{$bookOriginCol}), ''))"
                    : ($itemOriginCol
                        ? "NULLIF(TRIM(event_ticket_items.{$itemOriginCol}), '')"
                        : "NULLIF(TRIM(event_bookings.{$bookOriginCol}), '')");

                $rawOrigins = DB::table('event_ticket_items')
                    ->join('event_bookings', "event_ticket_items.{$fkCol}", '=', 'event_bookings.id')
                    ->whereIn('event_bookings.event_id', $publicEventIds)
                    ->where('event_bookings.payment_status', 'paid')
                    ->selectRaw("{$originExpr} as origin_name, COUNT(*) as total")
                    ->whereRaw("{$originExpr} IS NOT NULL")
                    ->groupBy('origin_name')
                    ->orderByDesc('total')
                    ->limit(5)
                    ->get();

                $totalOriginCount = max(1, (int) $rawOrigins->sum('total'));
                $dashOriginStats = $rawOrigins->map(function ($row) use ($totalOriginCount) {
                    return (object) [
                        'name'    => $row->origin_name,
                        'total'   => (int) $row->total,
                        'percent' => min(100, round(((int) $row->total / $totalOriginCount) * 100)),
                    ];
                });
            }

            // Ringkasan kuota & terjual per event
            $soldByEvent = DB::table('event_ticket_items')
                ->join('event_bookings', "event_ticket_items.{$fkCol}", '=', 'event_bookings.id')
                ->whereIn('event_bookings.event_id', $publicEventIds)
                ->where('event_bookings.payment_status', 'paid')
                ->select('event_bookings.event_id', DB::raw('COUNT(*) as sold_count'))
                ->groupBy('event_bookings.event_id')
                ->pluck('sold_count', 'event_id');

            $quotaByTicketType = collect();
            if ($hasTicketTypes && in_array('quota', $ttCols, true)) {
                $quotaByTicketType = DB::table('event_ticket_types')
                    ->whereIn('event_id', $publicEventIds)
                    ->select('event_id', DB::raw('SUM(COALESCE(quota, 0)) as total_quota'))
                    ->groupBy('event_id')
                    ->pluck('total_quota', 'event_id');
            }

            $dashEventQuotaSummary = $publicEvents->take(4)->map(function ($ev) use ($soldByEvent, $quotaByTicketType) {
                $sold  = (int) ($soldByEvent[$ev->id] ?? 0);
                $quota = (int) ($ev->quota ?? ($quotaByTicketType[$ev->id] ?? 0));
                $pct   = $quota > 0 ? min(100, round(($sold / $quota) * 100)) : ($sold > 0 ? 100 : 0);

                return (object) [
                    'id'         => $ev->id,
                    'title'      => $ev->title,
                    'start_date' => $ev->start_date ?? null,
                    'location'   => $ev->venue_name ?? $ev->location ?? $ev->address ?? '-',
                    'sold'       => $sold,
                    'quota'      => $quota,
                    'percent'    => $pct,
                ];
            });
        }
    }

    $checkInRate = $dashTotalPaidItems > 0
        ? min(100, round(($dashTotalCheckedIn / $dashTotalPaidItems) * 100))
        : 0;
@endphp

@if($isEventMitra ?? true)
{{-- =====================================================================
     DASBOR KHUSUS MITRA EVENT (TATA LETAK SEIMBANG & LENGKAP)
     ===================================================================== --}}
<div class="flex flex-col w-full gap-6">

    {{-- Header Mitra Event --}}
    <section class="relative overflow-hidden rounded-xl bg-surface-container-lowest p-6 shadow-sm border border-surface-container/60">
        <div class="absolute -right-12 -top-16 w-80 h-80 rounded-full bg-primary-fixed/20 blur-3xl pointer-events-none"></div>
        <div class="relative flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div class="max-w-2xl">
                <div class="flex flex-wrap items-center gap-2 mb-2">
                    @if(($mitra->verification_status ?? '') === 'approved')
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-50 text-emerald-800 border border-emerald-200 text-xs font-semibold uppercase tracking-wider">
                            <span class="material-symbols-outlined text-[15px] text-emerald-600">verified_user</span>
                            Mitra Event Terverifikasi
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-amber-50 text-amber-800 border border-amber-200 text-xs font-semibold uppercase tracking-wider">
                            <span class="material-symbols-outlined text-[15px] text-amber-600">pending</span>
                            Status: {{ ucfirst($mitra->verification_status ?? 'Menunggu Verifikasi') }}
                        </span>
                    @endif
                    <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-surface-container-high text-on-surface-variant text-xs font-mono">
                        ID Mitra: #{{ $mitra->id }}
                    </span>
                </div>
                <h1 class="text-2xl font-bold text-on-surface tracking-tight">
                    Dasbor Event — {{ $mitra->business_name ?? 'Penyelenggara Event' }}
                </h1>
                <p class="text-sm text-on-surface-variant mt-1">
                    Pantau jumlah pembelian tiket, pertumbuhan pendaftar harian, kuota peserta, asal daerah pengunjung, dan unduh rekap absensi panitia.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <button type="button"
                        onclick="window.scrollToExportPanel()"
                        class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg bg-blue-50 hover:bg-blue-100 text-blue-800 border border-blue-200 text-sm font-semibold shadow-2xs transition cursor-pointer">
                    <span class="material-symbols-outlined text-[18px]">download</span>
                    Unduh Rekap Excel/CSV
                </button>
                @if(Route::has('mitra.checkin.index'))
                    <a href="{{ route('mitra.checkin.index') }}"
                       class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold shadow-sm transition">
                        <span class="material-symbols-outlined text-[18px]">qr_code_scanner</span>
                        Scan / Check-In Tiket
                    </a>
                @endif
                @if(Route::has('mitra.keuangan.index'))
                    <a href="{{ route('mitra.keuangan.index') }}"
                       class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg bg-surface-container hover:bg-surface-container-high text-sm font-medium shadow-sm transition">
                        <span class="material-symbols-outlined text-[18px] text-primary">account_balance_wallet</span>
                        Keuangan
                    </a>
                @endif
                @if(Route::has('mitra.event.index'))
                    <a href="{{ route('mitra.event.index') }}"
                       class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg bg-secondary-container text-on-secondary-fixed text-sm font-medium shadow-sm hover:brightness-95 transition">
                        <span class="material-symbols-outlined text-[18px]">event_note</span>
                        Kelola Event ({{ $totalEvents ?? 0 }})
                    </a>
                @endif
                @if(Route::has('mitra.event.create'))
                    <a href="{{ route('mitra.event.create') }}"
                       class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-primary text-on-primary text-sm font-semibold shadow-sm hover:opacity-90 transition">
                        <span class="material-symbols-outlined text-[18px]">add_circle</span>
                        + Tambah Event
                    </a>
                @endif
            </div>
        </div>
    </section>

    {{-- 4 KPI Cards Fokus Pembelian & Performa Event --}}
    <section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
        {{-- Card 1: Jumlah Pembelian --}}
        <div class="rounded-xl bg-surface-container-lowest p-5 shadow-sm flex flex-col justify-between border border-surface-container/60">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-xs uppercase tracking-wider text-on-surface-variant font-semibold">Jumlah Pembelian</p>
                    <p class="text-3xl font-extrabold text-on-surface mt-1">{{ number_format($totalPurchases ?? 0) }}</p>
                    <p class="text-xs text-on-surface-variant mt-0.5">Transaksi tiket lunas</p>
                </div>
                <div class="w-11 h-11 rounded-xl bg-primary-fixed flex items-center justify-center text-primary">
                    <span class="material-symbols-outlined text-[24px]">shopping_bag</span>
                </div>
            </div>
            <div class="mt-3 flex flex-wrap items-center gap-1.5">
                <span class="px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-800 text-xs font-bold">
                    +{{ $todayPurchases ?? 0 }} hari ini
                </span>
                @if(($pendingBookings ?? 0) > 0)
                    <span class="px-2 py-0.5 rounded-full bg-amber-100 text-amber-800 text-xs font-semibold">
                        {{ $pendingBookings }} pending
                    </span>
                @endif
            </div>
        </div>

        {{-- Card 2: Total Tiket Terjual --}}
        <div class="rounded-xl bg-surface-container-lowest p-5 shadow-sm flex flex-col justify-between border border-surface-container/60">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-xs uppercase tracking-wider text-on-surface-variant font-semibold">Tiket Terjual</p>
                    <p class="text-3xl font-extrabold text-on-surface mt-1">{{ number_format($totalTickets ?? 0) }}</p>
                    <p class="text-xs text-on-surface-variant mt-0.5">
                        {{ number_format($dashTotalCheckedIn) }} sudah check-in gate
                    </p>
                </div>
                <div class="w-11 h-11 rounded-xl bg-secondary-fixed flex items-center justify-center text-secondary">
                    <span class="material-symbols-outlined text-[24px]">confirmation_number</span>
                </div>
            </div>
            @if(Route::has('mitra.event.index'))
                <a href="{{ route('mitra.event.index') }}" class="mt-3 text-xs font-semibold text-primary hover:underline inline-flex items-center gap-1">
                    Cek kuota &amp; detail tiket <span class="material-symbols-outlined text-[14px]">arrow_forward</span>
                </a>
            @endif
        </div>

        {{-- Card 3: Pendapatan Penjualan Tiket --}}
        <div class="rounded-xl bg-surface-container-lowest p-5 shadow-sm flex flex-col justify-between border border-surface-container/60">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-xs uppercase tracking-wider text-on-surface-variant font-semibold">Total Pendapatan</p>
                    <p class="text-2xl font-extrabold text-on-surface mt-1">
                        Rp {{ number_format($totalRevenue ?? 0, 0, ',', '.') }}
                    </p>
                    <p class="text-xs text-on-surface-variant mt-0.5">
                        Bulan ini: <strong class="text-on-surface">Rp {{ number_format($monthRevenue ?? 0, 0, ',', '.') }}</strong>
                    </p>
                </div>
                <div class="w-11 h-11 rounded-xl bg-emerald-100 flex items-center justify-center text-emerald-700">
                    <span class="material-symbols-outlined text-[24px]">payments</span>
                </div>
            </div>
            @if(Route::has('mitra.keuangan.index'))
                <a href="{{ route('mitra.keuangan.index') }}" class="mt-3 text-xs font-semibold text-primary hover:underline inline-flex items-center gap-1">
                    Rincian pencairan dana <span class="material-symbols-outlined text-[14px]">arrow_forward</span>
                </a>
            @endif
        </div>

        {{-- Card 4: Event Aktif & Rating Pengunjung --}}
        <div class="rounded-xl bg-surface-container-lowest p-5 shadow-sm flex flex-col justify-between border border-surface-container/60">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-xs uppercase tracking-wider text-on-surface-variant font-semibold">Event Aktif &amp; Rating</p>
                    <div class="flex items-baseline gap-2 mt-1">
                        <span class="text-3xl font-extrabold text-on-surface">{{ $activeEvents ?? 0 }}</span>
                        <span class="text-xs text-on-surface-variant">event tayang</span>
                    </div>
                    <div class="flex items-center gap-1 mt-0.5 text-xs text-on-surface-variant">
                        <span class="material-symbols-outlined text-amber-500 text-[16px]" style="font-variation-settings: 'FILL' 1;">star</span>
                        <strong class="text-on-surface">{{ number_format($avgRating ?? 0, 1) }}</strong>
                        <span>({{ number_format($totalReviews ?? 0) }} ulasan)</span>
                    </div>
                </div>
                <div class="w-11 h-11 rounded-xl bg-surface-container-high flex items-center justify-center text-primary">
                    <span class="material-symbols-outlined text-[24px]">festival</span>
                </div>
            </div>
            @if(($pendingEvents ?? 0) > 0)
                <div class="mt-3">
                    <span class="px-2 py-0.5 rounded-full bg-amber-100 text-amber-800 text-xs font-bold">
                        {{ $pendingEvents }} menunggu verifikasi admin
                    </span>
                </div>
            @else
                <p class="mt-3 text-xs text-emerald-700 font-medium">Semua event terverifikasi</p>
            @endif
        </div>
    </section>

    {{-- =====================================================================
         FE-11: ANALITIK PERTUMBUHAN PENDAFTAR HARIAN & EXPORT REKAP EXCEL/CSV
         ===================================================================== --}}
    <section id="fe11-analytics-export-section" class="rounded-2xl bg-surface-container-lowest p-5 sm:p-6 shadow-sm border border-surface-container/70 space-y-6">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 pb-4 border-b border-surface-container">
            <div>
                <div class="inline-flex items-center gap-1.5 text-primary text-xs font-extrabold uppercase tracking-wider mb-1">
                    <span class="material-symbols-outlined text-[17px]">insights</span>
                    <span>Analitik Kunjungan &amp; Laporan Panitia</span>
                </div>
                <h2 class="font-bold text-lg sm:text-xl text-on-surface">
                    Pertumbuhan Pendaftar Harian &amp; Unduh Rekap Peserta
                </h2>
                <p class="text-xs sm:text-sm text-on-surface-variant mt-0.5">
                    Pantau kurva pertumbuhan pendaftar setiap hari serta ekspor daftar hadir (Excel/CSV) untuk absensi gate dan laporan pertanggungjawaban panitia.
                </p>
            </div>

            {{-- Toolbar Filter & Tombol Unduh Excel / CSV --}}
            <div class="flex flex-wrap items-center gap-2.5">
                <select id="export-event-filter"
                        aria-label="Filter Event Rekap"
                        class="h-10 px-3 rounded-xl bg-surface-container-low border border-surface-container-highest text-xs font-bold text-on-surface focus:outline-none focus:ring-2 focus:ring-primary max-w-[210px]">
                    <option value="all">Semua Event ({{ $dashAllEventsList->count() }})</option>
                    @foreach($dashAllEventsList as $evOpt)
                        <option value="{{ $evOpt->id }}">{{ $evOpt->title }}</option>
                    @endforeach
                </select>

                <select id="export-status-filter"
                        aria-label="Filter Status Kehadiran"
                        class="h-10 px-3 rounded-xl bg-surface-container-low border border-surface-container-highest text-xs font-bold text-on-surface focus:outline-none focus:ring-2 focus:ring-primary">
                    <option value="all">Semua Peserta Lunas</option>
                    <option value="checked_in">Sudah Check-In (Hadir)</option>
                    <option value="not_checked_in">Belum Check-In</option>
                </select>

                <button type="button"
                        id="btn-export-excel"
                        class="inline-flex items-center gap-1.5 h-10 px-4 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-extrabold shadow-sm transition cursor-pointer">
                    <span class="material-symbols-outlined text-[17px]">table_view</span>
                    <span>Unduh Excel (.xls)</span>
                </button>

                <button type="button"
                        id="btn-export-csv"
                        class="inline-flex items-center gap-1.5 h-10 px-4 rounded-xl bg-primary hover:opacity-90 text-on-primary text-xs font-extrabold shadow-sm transition cursor-pointer">
                    <span class="material-symbols-outlined text-[17px]">csv</span>
                    <span>Unduh CSV</span>
                </button>
            </div>
        </div>

        {{-- Grid 2 Kolom: Grafik Pertumbuhan Pendaftar Harian (Kiri) + Ringkasan & Aksi Rekap (Kanan) --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">
            {{-- Grafik Pertumbuhan Pendaftar Harian --}}
            <div class="lg:col-span-8 rounded-xl bg-surface-container-low/60 p-4 sm:p-5 border border-surface-container flex flex-col justify-between">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-3">
                    <div>
                        <h3 class="font-bold text-sm sm:text-base text-on-surface flex items-center gap-2">
                            <span class="material-symbols-outlined text-primary text-[19px]">trending_up</span>
                            Grafik Pertumbuhan Pendaftar Harian
                        </h3>
                        <p class="text-xs text-on-surface-variant">Pendaftar baru harian vs pertumbuhan akumulasi peserta terverifikasi</p>
                    </div>
                    <div class="inline-flex p-0.5 rounded-lg bg-surface-container border border-surface-container-highest self-start sm:self-auto">
                        <button type="button" id="btn-growth-7d"
                                class="px-2.5 py-1 rounded-md text-[11px] font-bold text-on-surface-variant hover:text-on-surface transition cursor-pointer">
                            7 Hari
                        </button>
                        <button type="button" id="btn-growth-14d"
                                class="px-2.5 py-1 rounded-md text-[11px] font-bold bg-primary text-on-primary shadow-2xs transition cursor-pointer">
                            14 Hari
                        </button>
                    </div>
                </div>

                <div class="relative h-[240px] w-full">
                    <canvas id="dailyRegistrantGrowthChart"></canvas>
                </div>
            </div>

            {{-- Panel Ringkasan Siap Ekspor & Pratinjau Absensi --}}
            <div class="lg:col-span-4 rounded-xl bg-surface-container-low/80 p-4 sm:p-5 border border-surface-container flex flex-col justify-between space-y-4">
                <div class="space-y-3">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-extrabold uppercase tracking-wider text-on-surface-variant">Ringkasan Data Ekspor</span>
                        <span id="export-filtered-badge" class="px-2.5 py-0.5 rounded-full bg-primary/10 text-primary text-xs font-extrabold">
                            {{ $dashParticipantRoster->count() }} Peserta
                        </span>
                    </div>

                    <div class="grid grid-cols-2 gap-2.5">
                        <div class="p-3 rounded-xl bg-surface-container-lowest border border-surface-container">
                            <p class="text-[11px] text-on-surface-variant">Total Terfilter</p>
                            <p id="export-stat-total" class="text-xl font-extrabold text-on-surface mt-0.5">{{ $dashParticipantRoster->count() }}</p>
                        </div>
                        <div class="p-3 rounded-xl bg-surface-container-lowest border border-surface-container">
                            <p class="text-[11px] text-on-surface-variant">Sudah Check-In</p>
                            <p id="export-stat-checkin" class="text-xl font-extrabold text-emerald-700 mt-0.5">{{ $dashParticipantRoster->where('is_checked_in', true)->count() }}</p>
                        </div>
                        <div class="p-3 rounded-xl bg-surface-container-lowest border border-surface-container">
                            <p class="text-[11px] text-on-surface-variant">Belum Hadir</p>
                            <p id="export-stat-pending" class="text-xl font-extrabold text-amber-600 mt-0.5">{{ $dashParticipantRoster->where('is_checked_in', false)->count() }}</p>
                        </div>
                        <div class="p-3 rounded-xl bg-surface-container-lowest border border-surface-container">
                            <p class="text-[11px] text-on-surface-variant">Rasio Kehadiran</p>
                            <p id="export-stat-rate" class="text-xl font-extrabold text-blue-700 mt-0.5">{{ $checkInRate }}%</p>
                        </div>
                    </div>

                    <p class="text-xs text-on-surface-variant leading-relaxed">
                        File rekap mencakup <strong>Kode E-Tiket, Nama Peserta, Kontak, Kategori Tiket, Asal Daerah, Status &amp; Waktu Check-In</strong>, serta kolom <strong>Paraf Absensi Panitia</strong>.
                    </p>
                </div>

                <button type="button"
                        id="btn-toggle-roster-preview"
                        class="w-full py-2.5 px-3.5 rounded-xl bg-surface-container-lowest hover:bg-surface-container border border-surface-container-highest text-xs font-bold text-on-surface flex items-center justify-center gap-1.5 transition cursor-pointer">
                    <span class="material-symbols-outlined text-[17px] text-primary">visibility</span>
                    <span id="label-toggle-roster-preview">Lihat Pratinjau Tabel Peserta</span>
                </button>
            </div>
        </div>

        {{-- Pratinjau Tabel Rekap Peserta (Collapsible) --}}
        <div id="roster-preview-container" class="hidden pt-2 space-y-3">
            <div class="flex items-center justify-between">
                <h4 class="text-xs font-extrabold uppercase tracking-wider text-on-surface-variant">
                    Pratinjau Daftar Peserta &amp; Absensi (Maks. 15 Baris Pertama)
                </h4>
                <span id="roster-preview-info" class="text-xs text-on-surface-variant"></span>
            </div>
            <div class="overflow-x-auto rounded-xl border border-surface-container">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="bg-surface-container-low text-on-surface-variant uppercase tracking-wider">
                            <th class="py-2.5 px-3">No</th>
                            <th class="py-2.5 px-3">Kode E-Tiket</th>
                            <th class="py-2.5 px-3">Nama Peserta</th>
                            <th class="py-2.5 px-3">Event &amp; Kategori</th>
                            <th class="py-2.5 px-3">Asal Daerah</th>
                            <th class="py-2.5 px-3">Status Absensi</th>
                            <th class="py-2.5 px-3">Waktu Check-In</th>
                        </tr>
                    </thead>
                    <tbody id="roster-preview-tbody" class="divide-y divide-surface-container bg-surface-container-lowest"></tbody>
                </table>
            </div>
        </div>
    </section>

    {{-- Bagian Chart Analitik Penjualan & Kuota Event --}}
    <section class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        {{-- Chart 1: Tren Pembelian Tiket & Pendapatan 7 Hari Terakhir --}}
        <div class="lg:col-span-7 rounded-xl bg-surface-container-lowest p-5 sm:p-6 shadow-sm border border-surface-container/60">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-4">
                <div>
                    <h2 class="font-bold text-base sm:text-lg text-on-surface flex items-center gap-2">
                        <span class="material-symbols-outlined text-primary text-[20px]">monitoring</span>
                        Grafik Penjualan Tiket (7 Hari Terakhir)
                    </h2>
                    <p class="text-xs text-on-surface-variant">Jumlah tiket terjual dan pendapatan harian</p>
                </div>
                <span class="text-xs font-semibold px-2.5 py-1 rounded-lg bg-primary/10 text-primary self-start sm:self-auto">
                    7 Hari Terakhir
                </span>
            </div>
            <div class="relative h-[260px] w-full">
                <canvas id="eventSalesTrendChart"></canvas>
            </div>
        </div>

        {{-- Chart 2: Perbandingan Tiket Terjual vs Sisa Kuota per Event --}}
        <div class="lg:col-span-5 rounded-xl bg-surface-container-lowest p-5 sm:p-6 shadow-sm border border-surface-container/60">
            <div class="mb-4">
                <h2 class="font-bold text-base sm:text-lg text-on-surface flex items-center gap-2">
                    <span class="material-symbols-outlined text-secondary text-[20px]">pie_chart</span>
                    Okupansi Tiket per Event
                </h2>
                <p class="text-xs text-on-surface-variant">Perbandingan tiket terjual dengan sisa kuota</p>
            </div>

            @if(count($eventChartLabels ?? []) > 0)
                <div class="relative h-[260px] w-full">
                    <canvas id="eventQuotaComparisonChart"></canvas>
                </div>
            @else
                <div class="h-[260px] flex flex-col items-center justify-center text-center text-on-surface-variant bg-surface-container-low/50 rounded-xl p-4">
                    <span class="material-symbols-outlined text-[36px] text-outline mb-1">bar_chart</span>
                    <p class="text-sm font-medium">Belum ada data kuota event</p>
                    <p class="text-xs mt-0.5">Tambahkan event pertama Anda untuk melihat grafik okupansi tiket.</p>
                </div>
            @endif
        </div>
    </section>

    {{-- Main Grid Bawah: 2 Kolom Seimbang (Kiri 8 Kolom, Kanan 4 Kolom) --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

        {{-- =================================================================
             KOLOM KIRI (8 KOLOM): TRANSAKSI + MONITORING GATE CHECK-IN + KUOTA
             ================================================================= --}}
        <section class="lg:col-span-8 flex flex-col gap-6">

            {{-- PANEL 1: Riwayat Pembelian Tiket Terbaru --}}
            <div class="rounded-xl bg-surface-container-lowest shadow-sm p-5 sm:p-6 border border-surface-container/60">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-4">
                    <div>
                        <h2 class="font-bold text-lg text-on-surface flex items-center gap-2">
                            <span class="w-2.5 h-2.5 rounded-full bg-emerald-600"></span>
                            Riwayat Pembelian Tiket Terbaru
                        </h2>
                        <p class="text-xs sm:text-sm text-on-surface-variant mt-0.5">
                            Daftar transaksi pembelian e-tiket pengunjung pada event Anda
                        </p>
                    </div>
                    <div class="flex items-center gap-3">
                        <input type="text"
                               id="dashboardBookingSearch"
                               placeholder="Cari kode / pembeli..."
                               class="h-9 px-3 rounded-lg bg-surface-container-low border border-surface-container-highest text-xs text-on-surface focus:outline-none focus:ring-2 focus:ring-primary w-44 sm:w-52">
                        @if(Route::has('mitra.keuangan.index'))
                            <a href="{{ route('mitra.keuangan.index') }}"
                               class="text-xs sm:text-sm text-primary font-semibold hover:underline inline-flex items-center gap-1 shrink-0">
                                Semua
                                <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                            </a>
                        @endif
                    </div>
                </div>

                @if(isset($recentBookings) && $recentBookings->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm" id="dashboardBookingTable">
                            <thead>
                                <tr class="bg-surface-container-low text-on-surface-variant text-xs uppercase tracking-wider">
                                    <th class="py-3 px-4 rounded-l-lg">Kode Booking &amp; Pembeli</th>
                                    <th class="py-3 px-3">Event</th>
                                    <th class="py-3 px-3 text-center">Tiket</th>
                                    <th class="py-3 px-3">Total Bayar</th>
                                    <th class="py-3 px-4 text-right rounded-r-lg">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentBookings as $booking)
                                    @php
                                        $payStatus = $booking->payment_status ?? 'pending';
                                        $badgeClass = match($payStatus) {
                                            'paid'    => 'bg-emerald-100 text-emerald-800',
                                            'pending' => 'bg-amber-100 text-amber-800',
                                            'expired' => 'bg-gray-200 text-gray-700',
                                            default   => 'bg-red-100 text-red-800',
                                        };
                                        $badgeLabel = match($payStatus) {
                                            'paid'    => 'Lunas',
                                            'pending' => 'Menunggu',
                                            'expired' => 'Kedaluwarsa',
                                            default   => 'Gagal',
                                        };
                                    @endphp
                                    <tr class="booking-row border-b border-surface-container-low hover:bg-surface-container-low/50 transition">
                                        <td class="py-3.5 px-4">
                                            <p class="font-mono font-bold text-xs text-primary">{{ $booking->booking_code }}</p>
                                            <p class="font-semibold text-on-surface text-sm">{{ $booking->customer_name ?? 'Pengunjung' }}</p>
                                            <p class="text-[11px] text-on-surface-variant">
                                                {{ \Carbon\Carbon::parse($booking->created_at)->format('d M Y, H:i') }}
                                            </p>
                                        </td>
                                        <td class="py-3.5 px-3 text-on-surface font-medium max-w-[200px] truncate">
                                            {{ $booking->event_title }}
                                        </td>
                                        <td class="py-3.5 px-3 text-center font-bold text-on-surface">
                                            {{ $booking->ticket_count }}x
                                        </td>
                                        <td class="py-3.5 px-3 whitespace-nowrap">
                                            <p class="font-bold text-on-surface">
                                                Rp {{ number_format($booking->total_amount ?? 0, 0, ',', '.') }}
                                            </p>
                                            <p class="text-[11px] text-on-surface-variant uppercase">
                                                {{ $booking->payment_method ?? 'QRIS' }}
                                            </p>
                                        </td>
                                        <td class="py-3.5 px-4 text-right whitespace-nowrap">
                                            <span class="px-2.5 py-1 rounded-full text-xs font-bold {{ $badgeClass }}">
                                                {{ $badgeLabel }}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="py-10 text-center text-on-surface-variant">
                        <span class="material-symbols-outlined text-[40px] text-outline mb-2">confirmation_number</span>
                        <p class="font-medium text-on-surface">Belum ada transaksi pembelian tiket</p>
                        <p class="text-xs mt-1">Transaksi pembelian tiket dari pengunjung akan otomatis tampil di tabel ini.</p>
                    </div>
                @endif
            </div>

            {{-- PANEL 2: Monitoring Check-In & Aktivitas Gate E-Tiket --}}
            <div class="rounded-xl bg-surface-container-lowest shadow-sm p-5 sm:p-6 border border-surface-container/60 space-y-4">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div>
                        <h2 class="font-bold text-base sm:text-lg text-on-surface flex items-center gap-2">
                            <span class="material-symbols-outlined text-emerald-600 text-[22px]">how_to_reg</span>
                            Monitoring Check-In &amp; Aktivitas Gate E-Tiket
                        </h2>
                        <p class="text-xs text-on-surface-variant mt-0.5">
                            Rekap pengunjung yang telah memindai QR Code atau divalidasi ID E-Tiket di pintu masuk acara
                        </p>
                    </div>

                    @if(Route::has('mitra.checkin.index'))
                        <a href="{{ route('mitra.checkin.index') }}"
                           class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg bg-primary text-on-primary text-xs font-bold hover:opacity-90 transition shrink-0 self-start sm:self-auto">
                            <span class="material-symbols-outlined text-[16px]">qr_code_scanner</span>
                            <span>Scan / Input ID Tiket</span>
                        </a>
                    @endif
                </div>

                {{-- Ringkasan Progress Kehadiran Gate --}}
                <div class="p-4 rounded-xl bg-surface-container-low border border-surface-container space-y-2">
                    <div class="flex flex-wrap items-center justify-between gap-2 text-xs">
                        <span class="font-semibold text-on-surface">
                            Tingkat Kehadiran Gate: <strong class="text-emerald-700">{{ $dashTotalCheckedIn }}</strong> dari <strong>{{ $dashTotalPaidItems }}</strong> e-tiket lunas
                            @if($dashGeofenceVerified > 0)
                                <span class="text-blue-700 font-semibold">({{ $dashGeofenceVerified }} tervalidasi GPS &le; 500m)</span>
                            @endif
                        </span>
                        <span class="px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-800 font-extrabold">
                            {{ $checkInRate }}% Masuk
                        </span>
                    </div>
                    <div class="w-full h-2.5 rounded-full bg-surface-container-high overflow-hidden">
                        <div class="h-full bg-emerald-600 rounded-full transition-all duration-500" style="width: {{ $checkInRate }}%"></div>
                    </div>
                </div>

                {{-- Daftar Pengunjung Terbaru yang Sudah Check-In --}}
                @if($dashRecentCheckIns->count() > 0)
                    <div class="divide-y divide-surface-container">
                        @foreach($dashRecentCheckIns as $ci)
                            <div class="py-3 flex items-center justify-between gap-3 text-xs sm:text-sm">
                                <div class="flex items-center gap-3 min-w-0">
                                    <div class="w-9 h-9 rounded-lg bg-emerald-50 text-emerald-700 flex items-center justify-center shrink-0">
                                        <span class="material-symbols-outlined text-[18px]">verified</span>
                                    </div>
                                    <div class="min-w-0">
                                        <div class="flex flex-wrap items-center gap-1.5">
                                            <span class="font-mono font-bold text-xs text-primary">{{ $ci->ticket_code }}</span>
                                            <span class="text-[11px] px-2 py-0.5 rounded bg-surface-container text-on-surface-variant font-medium">
                                                {{ $ci->ticket_type_name ?? 'Reguler' }}
                                            </span>
                                            @if(!empty($ci->visitor_origin))
                                                <span class="text-[11px] px-2 py-0.5 rounded bg-blue-50 text-blue-700 font-semibold">
                                                    {{ $ci->visitor_origin }}
                                                </span>
                                            @endif
                                        </div>
                                        <p class="font-semibold text-on-surface truncate">
                                            {{ $ci->holder_name ?? $ci->customer_name ?? 'Pengunjung' }}
                                            <span class="text-on-surface-variant font-normal">• {{ $ci->event_title ?? '-' }}</span>
                                        </p>
                                    </div>
                                </div>
                                <div class="text-right shrink-0">
                                    <span class="px-2.5 py-1 rounded-full bg-emerald-100 text-emerald-800 text-[11px] font-bold">
                                        Sudah Masuk
                                    </span>
                                    @if(!empty($ci->checked_in_at))
                                        <p class="text-[11px] text-on-surface-variant mt-0.5">
                                            {{ \Carbon\Carbon::parse($ci->checked_in_at)->format('d M, H:i') }}
                                        </p>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="p-4 rounded-xl bg-surface-container-low/60 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs">
                        <div class="flex items-center gap-3 text-on-surface-variant">
                            <span class="material-symbols-outlined text-[24px] text-primary">qr_code_2</span>
                            <span>Belum ada pengunjung yang melakukan check-in gate. Gunakan kamera pemindai saat acara berlangsung.</span>
                        </div>
                        @if(Route::has('mitra.checkin.index'))
                            <a href="{{ route('mitra.checkin.index') }}" class="font-bold text-primary hover:underline shrink-0">
                                Coba Pemindai →
                            </a>
                        @endif
                    </div>
                @endif
            </div>

            {{-- PANEL 3: Status Kuota & Kapasitas Tiket per Event --}}
            <div class="rounded-xl bg-surface-container-lowest shadow-sm p-5 sm:p-6 border border-surface-container/60 space-y-4">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="font-bold text-base sm:text-lg text-on-surface flex items-center gap-2">
                            <span class="material-symbols-outlined text-secondary text-[22px]">analytics</span>
                            Status Kuota &amp; Kapasitas Tiket per Event
                        </h2>
                        <p class="text-xs text-on-surface-variant mt-0.5">
                            Pemantauan ketersediaan kuota tiket untuk setiap acara aktif Anda
                        </p>
                    </div>
                    @if(Route::has('mitra.event.index'))
                        <a href="{{ route('mitra.event.index') }}" class="text-xs font-semibold text-primary hover:underline">
                            Atur Tiket →
                        </a>
                    @endif
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                    @forelse($dashEventQuotaSummary as $eq)
                        <div class="p-3.5 rounded-xl bg-surface-container-low border border-surface-container space-y-2">
                            <div class="flex items-start justify-between gap-2">
                                <p class="font-bold text-sm text-on-surface line-clamp-1">{{ $eq->title }}</p>
                                <span class="text-xs font-extrabold text-primary shrink-0">{{ $eq->percent }}%</span>
                            </div>
                            <div class="w-full h-2 rounded-full bg-surface-container-high overflow-hidden">
                                <div class="h-full bg-primary rounded-full" style="width: {{ $eq->percent }}%"></div>
                            </div>
                            <div class="flex items-center justify-between text-[11px] text-on-surface-variant">
                                <span>Terjual: <strong class="text-on-surface">{{ number_format($eq->sold) }}</strong> tiket</span>
                                <span>Kuota: <strong class="text-on-surface">{{ $eq->quota > 0 ? number_format($eq->quota) : 'Tanpa Batas' }}</strong></span>
                            </div>
                        </div>
                    @empty
                        <div class="sm:col-span-2 py-4 text-center text-xs text-on-surface-variant">
                            Data kuota tiket akan muncul otomatis setelah event tayang.
                        </div>
                    @endforelse
                </div>
            </div>

        </section>

        {{-- =================================================================
             KOLOM KANAN (4 KOLOM): GATE CHECK-IN, ASAL DAERAH, EVENT SAYA, ULASAN
             ================================================================= --}}
        <section class="lg:col-span-4 flex flex-col gap-5">

            {{-- Card Akses Cepat Check-In Gate --}}
            @if(Route::has('mitra.checkin.index'))
            <div class="rounded-xl bg-primary-container text-on-primary p-5 shadow-sm relative overflow-hidden">
                <div class="absolute -right-6 -top-6 w-28 h-28 rounded-full bg-white/10 blur-xl pointer-events-none"></div>
                <div class="relative z-10 space-y-3">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <span class="material-symbols-outlined text-secondary-fixed text-[22px]">qr_code_scanner</span>
                            <span class="text-xs uppercase tracking-wider text-secondary-fixed font-bold">Validasi Gate Masuk</span>
                        </div>
                        <span class="px-2 py-0.5 rounded bg-white/15 text-[10px] font-bold">GPS &le; 500m</span>
                    </div>
                    <h3 class="font-bold text-base leading-snug">Scan QR &amp; Verifikasi ID E-Tiket</h3>
                    <p class="text-xs text-on-primary/85 leading-relaxed">
                        Pindai QR Code e-tiket pengunjung menggunakan kamera, validasi geofencing radius 500m, dan catat asal daerah pengunjung.
                    </p>
                    <a href="{{ route('mitra.checkin.index') }}"
                       class="w-full py-2.5 px-4 rounded-lg bg-secondary-fixed hover:brightness-95 text-on-secondary-fixed font-extrabold text-xs uppercase tracking-wider flex items-center justify-center gap-2 transition shadow-sm">
                        <span class="material-symbols-outlined text-[18px]">photo_camera</span>
                        Buka Pemindai E-Tiket
                    </a>
                </div>
            </div>
            @endif

            {{-- Statistik Asal Daerah Pengunjung --}}
            <div class="rounded-xl bg-surface-container-lowest shadow-sm p-5 border border-surface-container/60 space-y-3">
                <div class="flex items-center justify-between">
                    <h3 class="font-bold text-on-surface flex items-center gap-2 text-sm sm:text-base">
                        <span class="material-symbols-outlined text-blue-600 text-[20px]">travel_explore</span>
                        Statistik Asal Daerah Pengunjung
                    </h3>
                </div>

                @if($dashOriginStats->count() > 0)
                    <div class="space-y-2.5">
                        @foreach($dashOriginStats as $orig)
                            <div class="space-y-1">
                                <div class="flex items-center justify-between text-xs">
                                    <span class="font-semibold text-on-surface truncate">{{ $orig->name }}</span>
                                    <span class="text-on-surface-variant font-bold shrink-0">{{ $orig->total }} orang ({{ $orig->percent }}%)</span>
                                </div>
                                <div class="w-full h-1.5 rounded-full bg-surface-container-high overflow-hidden">
                                    <div class="h-full bg-blue-600 rounded-full" style="width: {{ $orig->percent }}%"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-xs text-on-surface-variant leading-relaxed py-2">
                        Belum ada data asal daerah tercatat. Statistik kota/kabupaten pengunjung otomatis terisi saat proses check-in tiket di gate.
                    </p>
                @endif
            </div>

            {{-- Daftar Event yang Ditambahkan Mitra --}}
            <div class="rounded-xl bg-surface-container-lowest shadow-sm p-5 border border-surface-container/60">
                <div class="flex items-center justify-between mb-3">
                    <h3 class="font-bold text-on-surface flex items-center gap-2">
                        <span class="material-symbols-outlined text-primary text-[20px]">event_available</span>
                        Event Saya
                    </h3>
                    @if(Route::has('mitra.event.index'))
                        <a href="{{ route('mitra.event.index') }}" class="text-xs font-semibold text-primary hover:underline">Kelola Semua</a>
                    @endif
                </div>

                <div class="space-y-2.5">
                    @forelse($myEvents ?? [] as $ev)
                        @php
                            $verStatus = $ev->verification_status ?? $ev->status ?? 'published';
                            $evBadge = match($verStatus) {
                                'approved', 'published', 'ongoing' => 'bg-emerald-100 text-emerald-800',
                                'pending', 'draft'                 => 'bg-amber-100 text-amber-800',
                                default                            => 'bg-red-100 text-red-800',
                            };
                        @endphp
                        <div class="p-3 rounded-xl bg-surface-container-low flex items-start justify-between gap-2">
                            <div class="min-w-0">
                                <p class="font-semibold text-sm text-on-surface truncate">{{ $ev->title }}</p>
                                <p class="text-xs text-on-surface-variant mt-0.5">
                                    {{ !empty($ev->start_date) ? \Carbon\Carbon::parse($ev->start_date)->translatedFormat('d M Y') : '-' }}
                                    @if(!empty($ev->quota))
                                        • Kuota {{ number_format($ev->quota) }}
                                    @endif
                                </p>
                            </div>
                            <span class="px-2 py-0.5 rounded-full text-[11px] font-bold shrink-0 {{ $evBadge }}">
                                {{ ucfirst($verStatus) }}
                            </span>
                        </div>
                    @empty
                        <p class="text-sm text-on-surface-variant py-4 text-center">Belum ada event yang ditambahkan.</p>
                    @endforelse
                </div>

                @if(Route::has('mitra.event.create'))
                    <a href="{{ route('mitra.event.create') }}"
                       class="mt-3 w-full py-2.5 rounded-lg bg-primary text-on-primary text-sm font-semibold hover:opacity-90 flex items-center justify-center gap-1.5 transition">
                        <span class="material-symbols-outlined text-[18px]">add</span>
                        Buat Event Baru
                    </a>
                @endif
            </div>

            {{-- Ulasan Pengunjung Event --}}
            <div class="rounded-xl bg-surface-container-lowest shadow-sm p-5 border border-surface-container/60">
                <div class="flex items-center justify-between mb-3">
                    <h3 class="font-bold text-on-surface flex items-center gap-2">
                        <span class="material-symbols-outlined text-secondary text-[20px]">rate_review</span>
                        Ulasan Pengunjung Event
                    </h3>
                </div>

                @forelse($latestReviews ?? [] as $review)
                    <div class="p-3 rounded-xl bg-surface-container-low mb-2 last:mb-0">
                        <div class="flex items-center justify-between mb-1">
                            <div class="flex items-center gap-2">
                                <div class="w-7 h-7 rounded-full bg-secondary-container text-on-secondary-fixed flex items-center justify-center text-xs font-bold">
                                    {{ strtoupper(substr($review->reviewer_name ?? 'P', 0, 2)) }}
                                </div>
                                <div>
                                    <p class="text-xs font-bold text-on-surface">{{ $review->reviewer_name ?? 'Pengunjung' }}</p>
                                    <p class="text-[11px] text-on-surface-variant">
                                        {{ \Carbon\Carbon::parse($review->created_at)->diffForHumans() }}
                                    </p>
                                </div>
                            </div>
                            <span class="text-xs font-bold text-amber-600">★ {{ $review->rating ?? 0 }}/5</span>
                        </div>
                        <p class="text-xs text-on-surface line-clamp-2 italic">
                            “{{ \Illuminate\Support\Str::limit($review->isi ?? $review->judul ?? '-', 100) }}”
                        </p>
                    </div>
                @empty
                    <p class="text-xs text-on-surface-variant py-3 text-center">Belum ada ulasan pengunjung pada event Anda.</p>
                @endforelse
            </div>

            {{-- Info Integrasi Otomatis Wisata & Kuliner Terdekat --}}
            <div class="rounded-xl bg-primary p-5 text-on-primary shadow-sm relative overflow-hidden">
                <div class="absolute -right-8 -bottom-8 w-32 h-32 rounded-full bg-primary-container/40 blur-xl pointer-events-none"></div>
                <div class="relative z-10">
                    <div class="flex items-center gap-2 mb-1.5">
                        <span class="material-symbols-outlined text-secondary-fixed text-[20px]">pin_drop</span>
                        <span class="text-xs uppercase tracking-wider text-primary-fixed font-semibold">Integrasi Peta GIS</span>
                    </div>
                    <h4 class="font-bold text-sm leading-snug">Wisata &amp; Kuliner Sekitar Otomatis</h4>
                    <p class="text-xs text-primary-fixed mt-1 opacity-95 leading-relaxed">
                        Destinasi wisata dan kuliner terdekat (radius 10 km) di halaman event otomatis terhubung dengan titik GPS lokasi acara Anda.
                    </p>
                </div>
            </div>

        </section>
    </div>
</div>

{{-- Chart.js, Filter Pencarian & Mesin Export Rekap Excel/CSV (FE-11) --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const mitraBusinessName = @json($mitra->business_name ?? 'Penyelenggara Event');
    const participantRoster = @json($dashParticipantRoster);
    const allEventsMeta     = @json($dashAllEventsList);

    const reg14Labels  = @json($dashReg14Labels);
    const reg14New     = @json($dashReg14New);
    const reg14Cum     = @json($dashReg14Cum);
    const reg14Checkin = @json($dashReg14Checkin);

    window.scrollToExportPanel = () => {
        const el = document.getElementById('fe11-analytics-export-section');
        if (el) el.scrollIntoView({ behavior: 'smooth', block: 'start' });
    };

    // 1. Filter Pencarian Tabel Riwayat Pembelian
    const searchInput = document.getElementById('dashboardBookingSearch');
    const bookingRows = document.querySelectorAll('#dashboardBookingTable .booking-row');
    if (searchInput && bookingRows.length > 0) {
        searchInput.addEventListener('input', () => {
            const q = searchInput.value.toLowerCase().trim();
            bookingRows.forEach(row => {
                row.style.display = row.textContent.toLowerCase().includes(q) ? '' : 'none';
            });
        });
    }

    // 2. Grafik Pertumbuhan Pendaftar Harian (FE-11)
    let growthChartInstance = null;
    const growthCtx = document.getElementById('dailyRegistrantGrowthChart');
    const btn7d     = document.getElementById('btn-growth-7d');
    const btn14d    = document.getElementById('btn-growth-14d');

    const renderDailyGrowthChart = (daysCount = 14) => {
        if (!growthCtx || typeof Chart === 'undefined') return;
        const sliceStart = Math.max(0, reg14Labels.length - daysCount);
        const labels     = reg14Labels.slice(sliceStart);
        const newSeries  = reg14New.slice(sliceStart);
        const cumSeries  = reg14Cum.slice(sliceStart);
        const ciSeries   = reg14Checkin.slice(sliceStart);

        if (growthChartInstance) {
            growthChartInstance.destroy();
        }

        growthChartInstance = new Chart(growthCtx, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [
                    {
                        label: 'Pendaftar Baru / Hari',
                        data: newSeries,
                        backgroundColor: 'rgba(16, 185, 129, 0.78)',
                        borderColor: '#059669',
                        borderWidth: 1,
                        borderRadius: 6,
                        yAxisID: 'y',
                    },
                    {
                        label: 'Sudah Check-In',
                        data: ciSeries,
                        backgroundColor: 'rgba(245, 158, 11, 0.78)',
                        borderColor: '#d97706',
                        borderWidth: 1,
                        borderRadius: 6,
                        yAxisID: 'y',
                    },
                    {
                        label: 'Total Akumulasi Pendaftar',
                        data: cumSeries,
                        type: 'line',
                        borderColor: '#2563eb',
                        backgroundColor: 'rgba(37, 99, 235, 0.12)',
                        borderWidth: 2.5,
                        pointRadius: 3.5,
                        tension: 0.35,
                        fill: true,
                        yAxisID: 'y1',
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: { mode: 'index', intersect: false },
                plugins: {
                    legend: { position: 'top' }
                },
                scales: {
                    y: {
                        type: 'linear',
                        position: 'left',
                        beginAtZero: true,
                        ticks: { precision: 0 },
                        title: { display: true, text: 'Pendaftar Harian' }
                    },
                    y1: {
                        type: 'linear',
                        position: 'right',
                        beginAtZero: true,
                        ticks: { precision: 0 },
                        grid: { drawOnChartArea: false },
                        title: { display: true, text: 'Akumulasi Total' }
                    }
                }
            }
        });
    };

    if (btn7d && btn14d) {
        btn7d.addEventListener('click', () => {
            btn7d.className  = 'px-2.5 py-1 rounded-md text-[11px] font-bold bg-primary text-on-primary shadow-2xs transition cursor-pointer';
            btn14d.className = 'px-2.5 py-1 rounded-md text-[11px] font-bold text-on-surface-variant hover:text-on-surface transition cursor-pointer';
            renderDailyGrowthChart(7);
        });
        btn14d.addEventListener('click', () => {
            btn14d.className = 'px-2.5 py-1 rounded-md text-[11px] font-bold bg-primary text-on-primary shadow-2xs transition cursor-pointer';
            btn7d.className  = 'px-2.5 py-1 rounded-md text-[11px] font-bold text-on-surface-variant hover:text-on-surface transition cursor-pointer';
            renderDailyGrowthChart(14);
        });
    }
    renderDailyGrowthChart(14);

    // 3. Logika Filter & Export Rekap Peserta ke Excel (.xls) dan CSV (.csv)
    const eventFilterEl   = document.getElementById('export-event-filter');
    const statusFilterEl  = document.getElementById('export-status-filter');
    const filteredBadgeEl = document.getElementById('export-filtered-badge');
    const statTotalEl     = document.getElementById('export-stat-total');
    const statCheckinEl   = document.getElementById('export-stat-checkin');
    const statPendingEl   = document.getElementById('export-stat-pending');
    const statRateEl      = document.getElementById('export-stat-rate');
    const previewBox      = document.getElementById('roster-preview-container');
    const previewTbody    = document.getElementById('roster-preview-tbody');
    const previewInfo     = document.getElementById('roster-preview-info');
    const togglePrevBtn   = document.getElementById('btn-toggle-roster-preview');
    const togglePrevLabel = document.getElementById('label-toggle-roster-preview');

    const getFilteredParticipants = () => {
        const evVal     = eventFilterEl ? eventFilterEl.value : 'all';
        const statusVal = statusFilterEl ? statusFilterEl.value : 'all';

        return (participantRoster || []).filter(item => {
            if (evVal !== 'all' && String(item.event_id) !== String(evVal)) {
                return false;
            }
            if (statusVal === 'checked_in' && !item.is_checked_in) {
                return false;
            }
            if (statusVal === 'not_checked_in' && item.is_checked_in) {
                return false;
            }
            return true;
        });
    };

    const escapeHtml = (str) => String(str ?? '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;');

    const refreshExportSummaryAndPreview = () => {
        const list       = getFilteredParticipants();
        const total      = list.length;
        const checkedIn  = list.filter(i => i.is_checked_in).length;
        const notChecked = total - checkedIn;
        const rate       = total > 0 ? Math.round((checkedIn / total) * 100) : 0;

        if (filteredBadgeEl) filteredBadgeEl.textContent = `${total} Peserta`;
        if (statTotalEl) statTotalEl.textContent         = total;
        if (statCheckinEl) statCheckinEl.textContent     = checkedIn;
        if (statPendingEl) statPendingEl.textContent     = notChecked;
        if (statRateEl) statRateEl.textContent           = `${rate}%`;

        if (previewTbody) {
            if (list.length === 0) {
                previewTbody.innerHTML = `
                    <tr>
                        <td colspan="7" class="py-6 text-center text-on-surface-variant">
                            Tidak ada data peserta yang sesuai dengan filter terpilih.
                        </td>
                    </tr>
                `;
            } else {
                previewTbody.innerHTML = list.slice(0, 15).map((p, idx) => `
                    <tr class="hover:bg-surface-container-low/50">
                        <td class="py-2.5 px-3 font-semibold">${idx + 1}</td>
                        <td class="py-2.5 px-3 font-mono font-bold text-primary">${escapeHtml(p.ticket_code)}</td>
                        <td class="py-2.5 px-3">
                            <p class="font-bold text-on-surface">${escapeHtml(p.participant)}</p>
                            <p class="text-[11px] text-on-surface-variant">${escapeHtml(p.booking_code)}</p>
                        </td>
                        <td class="py-2.5 px-3">
                            <p class="font-medium text-on-surface truncate max-w-[180px]">${escapeHtml(p.event_title)}</p>
                            <p class="text-[11px] text-on-surface-variant">${escapeHtml(p.ticket_type)}</p>
                        </td>
                        <td class="py-2.5 px-3">${escapeHtml(p.origin)}</td>
                        <td class="py-2.5 px-3">
                            <span class="px-2 py-0.5 rounded-full text-[11px] font-bold ${p.is_checked_in ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800'}">
                                ${escapeHtml(p.status_label)}
                            </span>
                        </td>
                        <td class="py-2.5 px-3 text-on-surface-variant">${escapeHtml(p.checked_in_at)}</td>
                    </tr>
                `).join('');
            }
        }
        if (previewInfo) {
            previewInfo.textContent = `Menampilkan ${Math.min(15, total)} dari ${total} peserta`;
        }
    };

    if (eventFilterEl) eventFilterEl.addEventListener('change', refreshExportSummaryAndPreview);
    if (statusFilterEl) statusFilterEl.addEventListener('change', refreshExportSummaryAndPreview);

    if (togglePrevBtn && previewBox) {
        togglePrevBtn.addEventListener('click', () => {
            const isHidden = previewBox.classList.contains('hidden');
            previewBox.classList.toggle('hidden');
            togglePrevLabel.textContent = isHidden ? 'Sembunyikan Pratinjau Tabel' : 'Lihat Pratinjau Tabel Peserta';
        });
    }
    refreshExportSummaryAndPreview();

    const getSelectedEventFilenameSlug = () => {
        const evVal = eventFilterEl ? eventFilterEl.value : 'all';
        if (evVal === 'all') return 'semua-event';
        const found = (allEventsMeta || []).find(e => String(e.id) === String(evVal));
        return found
            ? String(found.title).toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, '')
            : 'event';
    };

    // Unduh Rekap CSV (UTF-8 BOM)
    const btnCsv = document.getElementById('btn-export-csv');
    if (btnCsv) {
        btnCsv.addEventListener('click', () => {
            const rows = getFilteredParticipants();
            if (rows.length === 0) {
                alert('Belum ada data peserta lunas pada filter ini untuk diunduh.');
                return;
            }

            const headers = [
                'No',
                'Kode Booking',
                'Kode E-Tiket',
                'Nama Peserta',
                'Email',
                'No. Telepon',
                'Nama Event',
                'Tanggal Event',
                'Kategori Tiket',
                'Harga Tiket (Rp)',
                'Metode Pembayaran',
                'Waktu Pendaftaran',
                'Asal Daerah',
                'Status Kehadiran (Absensi)',
                'Waktu Check-In Gate',
                'Validasi Geofencing',
                'Paraf / Catatan Panitia'
            ];

            const csvEscape = (val) => `"${String(val ?? '').replace(/"/g, '""')}"`;

            const csvLines = [
                headers.map(csvEscape).join(','),
                ...rows.map((p, i) => [
                    i + 1,
                    p.booking_code,
                    p.ticket_code,
                    p.participant,
                    p.email,
                    p.phone,
                    p.event_title,
                    p.event_date,
                    p.ticket_type,
                    p.price,
                    p.payment_method,
                    p.registered_at,
                    p.origin,
                    p.status_label,
                    p.checked_in_at,
                    p.geofence,
                    ''
                ].map(csvEscape).join(','))
            ];

            const blob     = new Blob(['\uFEFF' + csvLines.join('\r\n')], { type: 'text/csv;charset=utf-8;' });
            const url      = URL.createObjectURL(blob);
            const link     = document.createElement('a');
            const dateSlug = new Date().toISOString().slice(0, 10);
            link.href      = url;
            link.download  = `rekap-peserta-absensi-${getSelectedEventFilenameSlug()}-${dateSlug}.csv`;
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
            URL.revokeObjectURL(url);
        });
    }

    // Unduh Rekap Excel (.xls) dengan Kop Laporan Pertanggungjawaban Panitia
    const btnExcel = document.getElementById('btn-export-excel');
    if (btnExcel) {
        btnExcel.addEventListener('click', () => {
            const rows = getFilteredParticipants();
            if (rows.length === 0) {
                alert('Belum ada data peserta lunas pada filter ini untuk diunduh.');
                return;
            }

            const totalHadir   = rows.filter(r => r.is_checked_in).length;
            const belumHadir   = rows.length - totalHadir;
            const totalNominal = rows.reduce((acc, r) => acc + Number(r.price || 0), 0);
            const printedAt    = new Date().toLocaleString('id-ID');
            const selectedEventName = eventFilterEl && eventFilterEl.value !== 'all'
                ? eventFilterEl.options[eventFilterEl.selectedIndex].text
                : 'Semua Event Mitra';

            const tableRowsHtml = rows.map((p, idx) => `
                <tr>
                    <td style="border:1px solid #cbd5e1;padding:6px;text-align:center;">${idx + 1}</td>
                    <td style="border:1px solid #cbd5e1;padding:6px;font-family:monospace;">${escapeHtml(p.booking_code)}</td>
                    <td style="border:1px solid #cbd5e1;padding:6px;font-family:monospace;font-weight:bold;">${escapeHtml(p.ticket_code)}</td>
                    <td style="border:1px solid #cbd5e1;padding:6px;font-weight:bold;">${escapeHtml(p.participant)}</td>
                    <td style="border:1px solid #cbd5e1;padding:6px;">${escapeHtml(p.email)}</td>
                    <td style="border:1px solid #cbd5e1;padding:6px;">${escapeHtml(p.phone)}</td>
                    <td style="border:1px solid #cbd5e1;padding:6px;">${escapeHtml(p.event_title)}</td>
                    <td style="border:1px solid #cbd5e1;padding:6px;">${escapeHtml(p.ticket_type)}</td>
                    <td style="border:1px solid #cbd5e1;padding:6px;text-align:right;">${Number(p.price || 0).toLocaleString('id-ID')}</td>
                    <td style="border:1px solid #cbd5e1;padding:6px;">${escapeHtml(p.origin)}</td>
                    <td style="border:1px solid #cbd5e1;padding:6px;background:${p.is_checked_in ? '#dcfce7' : '#fef3c7'};font-weight:bold;">${escapeHtml(p.status_label)}</td>
                    <td style="border:1px solid #cbd5e1;padding:6px;">${escapeHtml(p.checked_in_at)}</td>
                    <td style="border:1px solid #cbd5e1;padding:6px;width:110px;"></td>
                </tr>
            `).join('');

            const excelHtml = `
                <html xmlns:o="urn:schemas-microsoft-com:office:office"
                      xmlns:x="urn:schemas-microsoft-com:office:excel"
                      xmlns="http://www.w3.org/TR/REC-html40">
                <head><meta charset="utf-8" /></head>
                <body>
                    <table style="border-collapse:collapse;font-family:Arial,sans-serif;font-size:12px;">
                        <tr>
                            <td colspan="13" style="font-size:16px;font-weight:bold;padding:8px 4px;">
                                REKAPITULASI PESERTA, DAFTAR HADIR (ABSENSI) &amp; LAPORAN PANITIA ACARA
                            </td>
                        </tr>
                        <tr>
                            <td colspan="13" style="padding:3px 4px;">
                                Penyelenggara: <strong>${escapeHtml(mitraBusinessName)}</strong> | Agenda: <strong>${escapeHtml(selectedEventName)}</strong> | Diunduh: ${escapeHtml(printedAt)}
                            </td>
                        </tr>
                        <tr>
                            <td colspan="13" style="padding:6px 4px;background:#f1f5f9;">
                                Total Peserta Terdaftar: <strong>${rows.length}</strong> |
                                Sudah Check-In (Hadir): <strong>${totalHadir}</strong> |
                                Belum Check-In: <strong>${belumHadir}</strong> |
                                Total Nilai Tiket: <strong>Rp ${totalNominal.toLocaleString('id-ID')}</strong>
                            </td>
                        </tr>
                        <tr><td colspan="13" style="height:8px;"></td></tr>
                        <thead>
                            <tr style="background:#0f766e;color:#ffffff;font-weight:bold;">
                                <th style="border:1px solid #0f766e;padding:8px;">No</th>
                                <th style="border:1px solid #0f766e;padding:8px;">Kode Booking</th>
                                <th style="border:1px solid #0f766e;padding:8px;">Kode E-Tiket</th>
                                <th style="border:1px solid #0f766e;padding:8px;">Nama Peserta</th>
                                <th style="border:1px solid #0f766e;padding:8px;">Email</th>
                                <th style="border:1px solid #0f766e;padding:8px;">No. Telepon</th>
                                <th style="border:1px solid #0f766e;padding:8px;">Nama Event</th>
                                <th style="border:1px solid #0f766e;padding:8px;">Kategori Tiket</th>
                                <th style="border:1px solid #0f766e;padding:8px;">Harga Tiket (Rp)</th>
                                <th style="border:1px solid #0f766e;padding:8px;">Asal Daerah</th>
                                <th style="border:1px solid #0f766e;padding:8px;">Status Kehadiran</th>
                                <th style="border:1px solid #0f766e;padding:8px;">Waktu Check-In</th>
                                <th style="border:1px solid #0f766e;padding:8px;">Paraf Absensi</th>
                            </tr>
                        </thead>
                        <tbody>
                            ${tableRowsHtml}
                        </tbody>
                    </table>
                </body>
                </html>
            `;

            const blob     = new Blob(['\uFEFF' + excelHtml], { type: 'application/vnd.ms-excel;charset=utf-8;' });
            const url      = URL.createObjectURL(blob);
            const link     = document.createElement('a');
            const dateSlug = new Date().toISOString().slice(0, 10);
            link.href      = url;
            link.download  = `laporan-rekap-peserta-${getSelectedEventFilenameSlug()}-${dateSlug}.xls`;
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
            URL.revokeObjectURL(url);
        });
    }

    // 4. Chart Penjualan Tiket 7 Hari Terakhir
    const labels       = @json($chartLabels ?? []);
    const ticketsData  = @json($chartTickets ?? []);
    const revenueData  = @json($chartRevenue ?? []);

    const trendCtx = document.getElementById('eventSalesTrendChart');
    if (trendCtx && typeof Chart !== 'undefined') {
        new Chart(trendCtx, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [
                    {
                        label: 'Tiket Terjual (Lembar)',
                        data: ticketsData,
                        backgroundColor: 'rgba(16, 185, 129, 0.8)',
                        borderColor: '#059669',
                        borderWidth: 1,
                        borderRadius: 6,
                        yAxisID: 'y',
                    },
                    {
                        label: 'Pendapatan (Rp)',
                        data: revenueData,
                        type: 'line',
                        borderColor: '#2563eb',
                        backgroundColor: 'rgba(37, 99, 235, 0.15)',
                        borderWidth: 2.5,
                        tension: 0.35,
                        fill: true,
                        yAxisID: 'y1',
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: { mode: 'index', intersect: false },
                plugins: {
                    legend: { position: 'top' }
                },
                scales: {
                    y: {
                        type: 'linear',
                        position: 'left',
                        beginAtZero: true,
                        ticks: { precision: 0 },
                        title: { display: true, text: 'Tiket' }
                    },
                    y1: {
                        type: 'linear',
                        position: 'right',
                        beginAtZero: true,
                        grid: { drawOnChartArea: false },
                        title: { display: true, text: 'Rupiah (Rp)' }
                    }
                }
            }
        });
    }

    // 5. Chart Okupansi Tiket per Event
    const evLabels    = @json($eventChartLabels ?? []);
    const evSold      = @json($eventChartSold ?? []);
    const evRemaining = @json($eventChartRemaining ?? []);

    const quotaCtx = document.getElementById('eventQuotaComparisonChart');
    if (quotaCtx && typeof Chart !== 'undefined' && evLabels.length > 0) {
        new Chart(quotaCtx, {
            type: 'bar',
            data: {
                labels: evLabels,
                datasets: [
                    {
                        label: 'Tiket Terjual',
                        data: evSold,
                        backgroundColor: '#059669',
                        borderRadius: 4,
                    },
                    {
                        label: 'Sisa Kuota',
                        data: evRemaining,
                        backgroundColor: '#e5e7eb',
                        borderRadius: 4,
                    }
                ]
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'top' }
                },
                scales: {
                    x: { stacked: true, beginAtZero: true, ticks: { precision: 0 } },
                    y: { stacked: true }
                }
            }
        });
    }
});
</script>

@else
{{-- =====================================================================
     FALLBACK DASBOR MITRA NON-EVENT (KULINER / UMKM)
     ===================================================================== --}}
<div class="flex flex-col w-full gap-6">
    <section class="rounded-xl bg-surface-container-lowest p-6 shadow-sm border border-surface-container/60 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-on-surface">Dasbor — {{ $mitra->business_name ?? 'Gerai Anda' }}</h1>
            <p class="text-sm text-on-surface-variant mt-1">Pantau pesanan, menu gerai, dan ulasan pelanggan Anda.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            @if(Route::has('mitra.checkin.index'))
                <a href="{{ route('mitra.checkin.index') }}"
                   class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-emerald-600 text-white text-sm font-semibold shadow-sm hover:bg-emerald-700 transition">
                    <span class="material-symbols-outlined text-[18px]">qr_code_scanner</span>
                    Scan E-Tiket
                </a>
            @endif
            @if(Route::has('mitra.produk.create'))
                <a href="{{ route('mitra.produk.create') }}"
                   class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-primary text-on-primary text-sm font-semibold shadow-sm hover:opacity-90 transition">
                    <span class="material-symbols-outlined text-[18px]">add_circle</span>
                    + Tambah Menu
                </a>
            @endif
        </div>
    </section>
</div>
@endif
@endsection
