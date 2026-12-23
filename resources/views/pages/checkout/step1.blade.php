@extends('layouts.app')

@section('title', 'Pilih Tiket - ' . $event->title)

@section('content')
@php
    use Illuminate\Support\Facades\DB;
    use Illuminate\Support\Facades\Schema;
    use Illuminate\Support\Facades\Route;
    use Illuminate\Support\Str;
    use Carbon\Carbon;

    $bannerSrc = asset('images/placeholder-event.jpg');
    if (!empty($event->banner_url)) {
        if (Str::startsWith($event->banner_url, ['http://', 'https://'])) {
            $bannerSrc = $event->banner_url;
        } elseif (Str::startsWith($event->banner_url, ['/images/', 'images/'])) {
            $bannerSrc = asset(ltrim($event->banner_url, '/'));
        } else {
            $bannerSrc = asset('storage/' . ltrim($event->banner_url, '/'));
        }
    }

    $startDate = $event->start_date ? Carbon::parse($event->start_date) : null;
    $endDate   = $event->end_date ? Carbon::parse($event->end_date) : $startDate;

    $formAction = Route::has('checkout.step1.store')
        ? route('checkout.step1.store', $event->slug)
        : (Route::has('checkout.storeStep1')
            ? route('checkout.storeStep1', $event->slug)
            : url('/checkout/' . $event->slug . '/step1'));

    // Resolusi & Sinkronisasi Semua Jenis Tiket (5k, 10k, Lansia, VIP, Reguler, dll.)
    $resolvedTicketTypes = collect();

    if (Schema::hasTable('event_ticket_types')) {
        $ttCols  = Schema::getColumnListing('event_ticket_types');
        $dbTypes = DB::table('event_ticket_types')
            ->where('event_id', $event->id)
            ->orderBy('id')
            ->get();

        // Cek apakah terdapat definisi variasi tiket kustom dari tabel events atau mitra_events
        $rawCustomTiers = [];
        $jsonCandidates = ['ticket_types', 'tickets', 'ticket_categories', 'jenis_tiket'];

        foreach ($jsonCandidates as $col) {
            if (isset($event->{$col}) && !empty($event->{$col})) {
                $decoded = is_string($event->{$col}) ? json_decode($event->{$col}, true) : $event->{$col};
                if (is_array($decoded) && count($decoded) > 0) {
                    $rawCustomTiers = $decoded;
                    break;
                }
            }
        }

        if (empty($rawCustomTiers) && Schema::hasTable('mitra_events')) {
            $meCols = Schema::getColumnListing('mitra_events');
            $meRow  = DB::table('mitra_events')
                ->where(function ($q) use ($event, $meCols) {
                    if (!empty($event->slug) && in_array('slug', $meCols, true)) {
                        $q->orWhere('slug', $event->slug);
                    }
                    if (!empty($event->title) && in_array('title', $meCols, true)) {
                        $q->orWhere('title', $event->title);
                    }
                })
                ->orderByDesc('id')
                ->first();

            if ($meRow) {
                foreach ($jsonCandidates as $col) {
                    if (in_array($col, $meCols, true) && !empty($meRow->{$col})) {
                        $decoded = is_string($meRow->{$col}) ? json_decode($meRow->{$col}, true) : $meRow->{$col};
                        if (is_array($decoded) && count($decoded) > 0) {
                            $rawCustomTiers = $decoded;
                            break;
                        }
                    }
                }
            }
        }

        // Sinkronkan ke event_ticket_types jika masih kosong atau hanya berisi 1 baris default 'Reguler'
        $onlyDefaultReguler = $dbTypes->count() === 1
            && strtolower(trim((string) ($dbTypes->first()->name ?? ''))) === 'reguler'
            && count($rawCustomTiers) > 0
            && !(count($rawCustomTiers) === 1 && strtolower(trim((string) ($rawCustomTiers[0]['name'] ?? ''))) === 'reguler');

        if (($dbTypes->isEmpty() || $onlyDefaultReguler) && count($rawCustomTiers) > 0) {
            if ($onlyDefaultReguler) {
                $defaultId = $dbTypes->first()->id;
                $hasBookedDefault = Schema::hasTable('event_ticket_items')
                    && DB::table('event_ticket_items')->where('ticket_type_id', $defaultId)->exists();
                if (!$hasBookedDefault) {
                    DB::table('event_ticket_types')->where('id', $defaultId)->delete();
                }
            }

            foreach ($rawCustomTiers as $tier) {
                $tName = trim((string) ($tier['name'] ?? ''));
                if ($tName === '') {
                    continue;
                }

                $insertData = [
                    'event_id' => $event->id,
                    'name'     => $tName,
                    'price'    => max(0, (float) ($tier['price'] ?? 0)),
                ];
                if (in_array('quota', $ttCols, true)) {
                    $qVal = $tier['quota'] ?? null;
                    $insertData['quota'] = ($qVal !== '' && $qVal !== null) ? max(0, (int) $qVal) : null;
                }
                if (in_array('description', $ttCols, true)) {
                    $insertData['description'] = $tier['description'] ?? null;
                }
                if (in_array('is_active', $ttCols, true)) {
                    $insertData['is_active'] = 1;
                }
                if (in_array('created_at', $ttCols, true)) {
                    $insertData['created_at'] = now();
                }
                if (in_array('updated_at', $ttCols, true)) {
                    $insertData['updated_at'] = now();
                }

                DB::table('event_ticket_types')->insert($insertData);
            }

            $dbTypes = DB::table('event_ticket_types')
                ->where('event_id', $event->id)
                ->orderBy('id')
                ->get();
        }

        if ($dbTypes->isNotEmpty()) {
            $soldMap = collect();
            if (Schema::hasTable('event_ticket_items') && Schema::hasTable('event_bookings')) {
                $itemCols = Schema::getColumnListing('event_ticket_items');
                $fkCol    = in_array('booking_id', $itemCols, true) ? 'booking_id' : 'event_booking_id';
                $qtyExpr  = in_array('quantity', $itemCols, true)
                    ? 'SUM(COALESCE(event_ticket_items.quantity, 1))'
                    : (in_array('qty', $itemCols, true) ? 'SUM(COALESCE(event_ticket_items.qty, 1))' : 'COUNT(*)');

                $soldMap = DB::table('event_ticket_items')
                    ->join('event_bookings', "event_ticket_items.{$fkCol}", '=', 'event_bookings.id')
                    ->where('event_bookings.event_id', $event->id)
                    ->whereIn('event_bookings.payment_status', ['paid', 'pending'])
                    ->select('event_ticket_items.ticket_type_id', DB::raw("{$qtyExpr} as total_sold"))
                    ->groupBy('event_ticket_items.ticket_type_id')
                    ->pluck('total_sold', 'ticket_type_id');
            }

            $resolvedTicketTypes = $dbTypes->map(function ($t) use ($soldMap) {
                $t->sold_count = (int) ($soldMap[$t->id] ?? ($t->sold_count ?? 0));
                return $t;
            });
        }
    }

    if ($resolvedTicketTypes->isEmpty() && isset($ticketTypes) && $ticketTypes->count() > 0) {
        $resolvedTicketTypes = $ticketTypes;
    }

    // Batas 4 tiket khusus event gratis; event berbayar tetap maksimal 10 tiket per transaksi
    $isFreeEvent = $resolvedTicketTypes->count() > 0
        && $resolvedTicketTypes->every(fn ($t) => (float) ($t->price ?? 0) <= 0);
    $maxPerTransaction = $isFreeEvent ? 4 : 10;
@endphp

<div class="w-full bg-surface min-h-screen pt-6 pb-16">
    <div class="max-w-[1120px] mx-auto px-6 lg:px-margin">

        <!-- Breadcrumb -->
        <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-on-surface-variant font-label-md text-label-md mb-6 overflow-x-auto whitespace-nowrap">
            <a class="hover:text-primary transition-colors flex items-center gap-1" href="{{ route('home') }}">
                <span class="material-symbols-outlined text-[16px]">home</span>
                Beranda
            </a>
            <span class="material-symbols-outlined text-[14px]">chevron_right</span>
            <a class="hover:text-primary transition-colors" href="{{ route('event.index') }}">Event</a>
            <span class="material-symbols-outlined text-[14px]">chevron_right</span>
            <a class="hover:text-primary transition-colors truncate max-w-[200px]" href="{{ route('event.show', $event->slug) }}">{{ $event->title }}</a>
            <span class="material-symbols-outlined text-[14px]">chevron_right</span>
            <span class="text-primary font-bold">Pilih Tiket</span>
        </nav>

        <!-- Stepper Progress -->
        <div class="bg-surface-container-lowest p-4 sm:p-5 rounded-2xl shadow-sm mb-8">
            <div class="flex items-center justify-between max-w-2xl mx-auto">
                <div class="flex items-center gap-2.5">
                    <span class="w-8 h-8 rounded-full bg-primary text-on-primary font-bold text-sm flex items-center justify-center">1</span>
                    <span class="font-label-lg text-sm font-bold text-primary">Pilih Tiket</span>
                </div>
                <div class="flex-1 h-0.5 bg-surface-container-highest mx-3"></div>
                <div class="flex items-center gap-2.5 opacity-60">
                    <span class="w-8 h-8 rounded-full bg-surface-container-high text-on-surface-variant font-bold text-sm flex items-center justify-center">2</span>
                    <span class="font-label-lg text-sm font-semibold text-on-surface-variant hidden sm:inline">Data Pemesan</span>
                </div>
                <div class="flex-1 h-0.5 bg-surface-container-highest mx-3"></div>
                <div class="flex items-center gap-2.5 opacity-60">
                    <span class="w-8 h-8 rounded-full bg-surface-container-high text-on-surface-variant font-bold text-sm flex items-center justify-center">3</span>
                    <span class="font-label-lg text-sm font-semibold text-on-surface-variant hidden sm:inline">Pembayaran</span>
                </div>
            </div>
        </div>

        @if (session('error'))
            <div class="mb-6 p-4 rounded-xl bg-red-100 border border-red-200 text-red-800 text-sm font-medium">
                {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-6 p-4 rounded-xl bg-error-container text-on-error-container">
                <p class="font-bold text-sm mb-1">Periksa kembali pilihan tiket Anda:</p>
                <ul class="list-disc list-inside text-sm">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ $formAction }}"
              method="POST"
              id="checkout-step1-form"
              data-max-per-order="{{ $maxPerTransaction }}"
              novalidate>
            @csrf

            {{-- Hidden input fallback jika controller memvalidasi single ticket_type_id & quantity --}}
            <input type="hidden" name="ticket_type_id" id="fallback-ticket-type-id" value="">
            <input type="hidden" name="quantity" id="fallback-quantity" value="0">

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

                <!-- Kolom Kiri (7 Kolom): Pilihan Jenis Tiket -->
                <div class="lg:col-span-7 space-y-4">
                    <div class="bg-surface-container-lowest p-6 rounded-2xl shadow-sm">
                        <div class="flex flex-wrap items-center justify-between gap-2 mb-1">
                            <h1 class="font-headline-md text-headline-md text-on-surface font-bold">
                                Pilih Kategori &amp; Jumlah Tiket
                            </h1>
                            @if($resolvedTicketTypes->count() > 0)
                                <span class="px-3 py-1 rounded-full bg-primary/10 text-primary text-xs font-bold">
                                    {{ $resolvedTicketTypes->count() }} Kategori Tersedia
                                </span>
                            @endif
                        </div>
                        <p class="font-body-sm text-on-surface-variant mb-6">
                            @if($isFreeEvent)
                                Anda dapat memilih maksimal 4 tiket gratis per transaksi sesuai kuota yang tersedia.
                            @else
                                Anda dapat memilih satu atau mengombinasikan beberapa jenis tiket sekaligus (maksimal 10 tiket per transaksi).
                            @endif
                        </p>

                        @if($resolvedTicketTypes->count() > 0)
                            <div class="space-y-4">
                                @foreach($resolvedTicketTypes as $index => $ticket)
                                @php
                                    $sold       = (int) ($ticket->sold_count ?? 0);
                                    $hasQuota   = !is_null($ticket->quota);
                                    $remaining  = $hasQuota ? max(0, (int) $ticket->quota - $sold) : $maxPerTransaction;
                                    $maxBuy     = min($maxPerTransaction, $remaining);
                                    $isSoldOut  = $hasQuota && $remaining <= 0;
                                    $defaultQty = ($index === 0 && $maxBuy > 0) ? 1 : 0;
                                    $initQty    = (int) old('quantities.' . $ticket->id, $defaultQty);
                                @endphp
                                <div class="p-4 sm:p-5 rounded-xl border transition-all flex flex-col sm:flex-row sm:items-center justify-between gap-4 ticket-row {{ $initQty > 0 ? 'border-primary bg-primary/5' : 'border-surface-container bg-surface-container-low' }}"
                                     data-ticket-id="{{ $ticket->id }}"
                                     data-ticket-name="{{ $ticket->name }}"
                                     data-price="{{ (float) $ticket->price }}">

                                    <div class="space-y-1.5">
                                        <div class="flex flex-wrap items-center gap-2">
                                            <span class="px-2 py-0.5 rounded bg-primary/15 text-primary text-[10px] font-extrabold uppercase tracking-wider">
                                                Tiket #{{ $index + 1 }}
                                            </span>
                                            <h2 class="font-title-md text-title-md text-on-surface font-bold">
                                                {{ $ticket->name }}
                                            </h2>
                                        </div>

                                        @if(!empty($ticket->description))
                                            <p class="font-body-sm text-on-surface-variant">{{ $ticket->description }}</p>
                                        @endif

                                        <div class="flex flex-wrap items-center gap-3 pt-1">
                                            <span class="font-bold text-primary text-base">
                                                {{ $ticket->price > 0 ? 'Rp ' . number_format($ticket->price, 0, ',', '.') : 'Gratis' }}
                                            </span>
                                            @if($isSoldOut)
                                                <span class="text-xs px-2.5 py-0.5 rounded-full bg-red-100 text-red-700 font-bold">
                                                    Kuota Habis
                                                </span>
                                            @elseif($hasQuota)
                                                <span class="text-xs px-2.5 py-0.5 rounded-full bg-surface-container-highest text-on-surface-variant font-medium">
                                                    Sisa kuota: {{ $remaining }}
                                                </span>
                                            @else
                                                <span class="text-xs px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-700 font-medium">
                                                    Kuota Tersedia
                                                </span>
                                            @endif
                                        </div>
                                    </div>

                                    <!-- Kontrol Jumlah (+/-) -->
                                    <div class="flex items-center gap-2 self-end sm:self-center shrink-0">
                                        <button type="button"
                                                {{ $isSoldOut ? 'disabled' : '' }}
                                                class="btn-qty-minus w-9 h-9 rounded-lg bg-surface-container-lowest border border-surface-container-highest text-on-surface font-bold hover:bg-surface-container flex items-center justify-center cursor-pointer disabled:opacity-40 disabled:cursor-not-allowed">
                                            −
                                        </button>
                                        <input type="number"
                                               name="quantities[{{ $ticket->id }}]"
                                               value="{{ $isSoldOut ? 0 : $initQty }}"
                                               min="0"
                                               max="{{ $maxBuy }}"
                                               class="qty-input w-14 h-9 text-center font-bold text-sm bg-surface-container-lowest border border-surface-container-highest rounded-lg text-on-surface" />
                                        <button type="button"
                                                {{ $isSoldOut ? 'disabled' : '' }}
                                                class="btn-qty-plus w-9 h-9 rounded-lg bg-primary text-on-primary font-bold hover:bg-primary-container flex items-center justify-center cursor-pointer disabled:opacity-40 disabled:cursor-not-allowed">
                                            +
                                        </button>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        @else
                            <div class="p-6 rounded-xl bg-amber-50 border border-amber-200 text-amber-800 text-sm">
                                <p class="font-bold mb-1">Kuota Tiket Belum Tersedia</p>
                                <p>Saat ini belum ada jenis tiket aktif atau kuota tiket untuk event ini sudah habis.</p>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Kolom Kanan (5 Kolom): Ringkasan Event & Total -->
                <div class="lg:col-span-5 space-y-5">
                    <div class="bg-surface-container-lowest rounded-2xl shadow-sm overflow-hidden">
                        <div class="h-40 bg-surface-container overflow-hidden">
                            <img src="{{ $bannerSrc }}" alt="{{ $event->title }}" class="w-full h-full object-cover">
                        </div>

                        <div class="p-6 space-y-4">
                            <div>
                                <div class="flex items-center justify-between gap-2">
                                    <span class="font-label-caps text-label-caps uppercase text-primary font-bold">Ringkasan Pesanan</span>
                                    <span id="summary-total-tickets-badge" class="px-2.5 py-0.5 rounded-full bg-primary/10 text-primary text-xs font-extrabold">
                                        0 Tiket
                                    </span>
                                </div>
                                <h3 class="font-title-md text-title-md text-on-surface font-bold mt-1">
                                    {{ $event->title }}
                                </h3>
                            </div>

                            <div class="space-y-2 text-xs text-on-surface-variant border-y border-surface-container py-3">
                                <div class="flex items-center gap-2">
                                    <span class="material-symbols-outlined text-[16px] text-primary">calendar_month</span>
                                    <span>
                                        @if($startDate)
                                            {{ $startDate->translatedFormat('d M Y') }}
                                            @if($endDate && $endDate->ne($startDate))
                                                – {{ $endDate->translatedFormat('d M Y') }}
                                            @endif
                                        @else
                                            -
                                        @endif
                                    </span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <span class="material-symbols-outlined text-[16px] text-primary">pin_drop</span>
                                    <span>{{ $event->venue_name ?? $event->address ?? '-' }}</span>
                                </div>
                            </div>

                            <!-- Rincian Item Dipilih -->
                            <div id="summary-items-list" class="space-y-2 text-sm">
                                <p class="text-xs text-on-surface-variant">Belum ada tiket dipilih.</p>
                            </div>

                            <div class="pt-3 border-t border-surface-container flex items-center justify-between">
                                <span class="font-label-lg text-on-surface font-bold">Total Pembayaran</span>
                                <span id="summary-total-price" class="font-headline-sm text-primary font-extrabold">
                                    Rp 0
                                </span>
                            </div>

                            <button type="submit"
                                    id="btn-submit-step1"
                                    class="w-full inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-xl bg-primary hover:bg-primary-container text-on-primary font-label-lg font-bold shadow-md transition-all cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed">
                                <span>Lanjut ke Data Pemesan</span>
                                <span class="material-symbols-outlined text-[20px]">arrow_forward</span>
                            </button>

                            <a href="{{ route('event.show', $event->slug) }}"
                               class="block text-center text-xs font-semibold text-on-surface-variant hover:text-primary pt-1">
                                ← Kembali ke Detail Event
                            </a>
                        </div>
                    </div>
                </div>

            </div>
        </form>

    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const formEl         = document.getElementById('checkout-step1-form');
    const maxPerOrder    = parseInt(formEl?.dataset.maxPerOrder || '10', 10);
    const rows           = document.querySelectorAll('.ticket-row');
    const summaryList    = document.getElementById('summary-items-list');
    const summaryTotalEl = document.getElementById('summary-total-price');
    const summaryBadgeEl = document.getElementById('summary-total-tickets-badge');
    const fallbackTypeId = document.getElementById('fallback-ticket-type-id');
    const fallbackQty    = document.getElementById('fallback-quantity');

    const formatRupiah = (num) => {
        if (num <= 0) return 'Gratis (Rp 0)';
        return 'Rp ' + Number(num).toLocaleString('id-ID');
    };

    const recalculateSummary = () => {
        let totalQty         = 0;
        let totalPrice       = 0;
        let htmlItems        = '';
        let firstSelectedId  = '';
        let firstSelectedQty = 0;

        rows.forEach((row) => {
            const ticketId   = row.dataset.ticketId;
            const ticketName = row.dataset.ticketName;
            const price      = parseFloat(row.dataset.price) || 0;
            const input      = row.querySelector('.qty-input');
            const qty        = parseInt(input.value, 10) || 0;

            if (qty > 0) {
                row.classList.remove('border-surface-container', 'bg-surface-container-low');
                row.classList.add('border-primary', 'bg-primary/5');

                if (!firstSelectedId) {
                    firstSelectedId  = ticketId;
                    firstSelectedQty = qty;
                }
                const sub = qty * price;
                totalQty   += qty;
                totalPrice += sub;

                htmlItems += `
                    <div class="flex items-center justify-between text-xs py-1">
                        <span class="text-on-surface font-medium">${ticketName} <strong class="text-primary">x${qty}</strong></span>
                        <span class="font-bold text-on-surface">${price > 0 ? 'Rp ' + sub.toLocaleString('id-ID') : 'Gratis'}</span>
                    </div>
                `;
            } else {
                row.classList.add('border-surface-container', 'bg-surface-container-low');
                row.classList.remove('border-primary', 'bg-primary/5');
            }
        });

        fallbackTypeId.value = firstSelectedId;
        fallbackQty.value    = firstSelectedQty;

        if (summaryBadgeEl) {
            summaryBadgeEl.textContent = `${totalQty} Tiket`;
        }

        const effectiveMax = (totalQty > 0 && totalPrice <= 0) ? 4 : maxPerOrder;

        if (totalQty <= 0) {
            summaryList.innerHTML = '<p class="text-xs text-red-600 font-medium">Pilih minimal 1 tiket untuk melanjutkan.</p>';
            summaryTotalEl.textContent = 'Rp 0';
        } else if (totalQty > effectiveMax) {
            summaryList.innerHTML = htmlItems + `<p class="text-xs text-red-600 font-medium pt-1">Maksimal ${effectiveMax} tiket per transaksi.</p>`;
            summaryTotalEl.textContent = formatRupiah(totalPrice);
        } else {
            summaryList.innerHTML = htmlItems;
            summaryTotalEl.textContent = formatRupiah(totalPrice);
        }
    };

    rows.forEach((row) => {
        const minusBtn = row.querySelector('.btn-qty-minus');
        const plusBtn  = row.querySelector('.btn-qty-plus');
        const input    = row.querySelector('.qty-input');
        const maxVal   = parseInt(input.getAttribute('max'), 10) || 0;

        minusBtn.addEventListener('click', () => {
            const current = parseInt(input.value, 10) || 0;
            if (current > 0) {
                input.value = current - 1;
                recalculateSummary();
            }
        });

        plusBtn.addEventListener('click', () => {
            const current     = parseInt(input.value, 10) || 0;
            const ticketPrice = parseFloat(row.dataset.price) || 0;
            let totalNow      = 0;
            let priceIfAdded  = ticketPrice;

            rows.forEach((r) => {
                const q = parseInt(r.querySelector('.qty-input').value, 10) || 0;
                const p = parseFloat(r.dataset.price) || 0;
                totalNow += q;
                priceIfAdded += q * p;
            });

            const activeLimit = priceIfAdded <= 0 ? 4 : maxPerOrder;
            if (current < maxVal && totalNow < activeLimit) {
                input.value = current + 1;
                recalculateSummary();
            }
        });

        input.addEventListener('input', () => {
            recalculateSummary();
        });
    });

    recalculateSummary();
});
</script>
@endsection
