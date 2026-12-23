<?php

namespace App\Http\Controllers\Mitra;

use App\Http\Controllers\Controller;
use App\Models\MitraEvent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class EventController extends Controller
{
    public function index(Request $request)
    {
        $mitra  = $request->user()->mitra()->firstOrFail();
        $status = $request->get('status', 'all');
        $search = trim((string) $request->get('q', ''));

        $baseQuery = MitraEvent::where('mitra_id', $mitra->id);

        $stats = [
            'total'    => (clone $baseQuery)->count(),
            'pending'  => (clone $baseQuery)->where('verification_status', 'pending')->count(),
            'approved' => (clone $baseQuery)->where('verification_status', 'approved')->count(),
            'rejected' => (clone $baseQuery)->where('verification_status', 'rejected')->count(),
        ];

        $query = (clone $baseQuery)->latest();

        if (in_array($status, ['pending', 'approved', 'rejected'])) {
            $query->where('verification_status', $status);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('location', 'like', "%{$search}%")
                  ->orWhere('category', 'like', "%{$search}%");
            });
        }

        $events = $query->paginate(10)->withQueryString();

        // Hitung statistik penjualan tiket real-time untuk seluruh event mitra
        $allMitraEvents  = (clone $baseQuery)->get();
        $totalTicketsAll = 0;
        $totalRevenueAll = 0;

        foreach ($allMitraEvents as $mEv) {
            $sales = $this->getEventSalesSummary($mEv);
            $totalTicketsAll += $sales['sold_count'];
            $totalRevenueAll += $sales['revenue'];
        }

        $stats['tickets_sold']  = $totalTicketsAll;
        $stats['total_revenue'] = $totalRevenueAll;

        // Sisipkan data penjualan ke tiap item pada halaman paginasi saat ini
        $events->getCollection()->transform(function ($item) {
            $sales = $this->getEventSalesSummary($item);
            $item->sold_count      = $sales['sold_count'];
            $item->total_quota     = $sales['total_quota'];
            $item->remaining_quota = $sales['remaining_quota'];
            $item->event_revenue   = $sales['revenue'];
            $item->public_slug     = $sales['public_slug'];
            return $item;
        });

        return view('mitra.event.index', compact('events', 'stats', 'status', 'search'));
    }

    /**
     * Halaman Detail Event, Rincian Jenis Tiket, & Daftar Pembeli
     */
    public function show(Request $request, MitraEvent $event)
    {
        $this->authorizeMitraEvent($request, $event);

        $sales       = $this->getEventSalesSummary($event);
        $publicEvent = $this->findMatchedPublicEvent($event);

        // Kumpulkan data penjualan existing dari event_ticket_types (jika sudah pernah tayang)
        $dbTicketMap = collect();
        if ($publicEvent && Schema::hasTable('event_ticket_types')) {
            $types = DB::table('event_ticket_types')
                ->where('event_id', $publicEvent->id)
                ->get();

            foreach ($types as $t) {
                $sold      = (int) ($t->sold_count ?? 0);
                $quota     = is_null($t->quota) ? null : (int) $t->quota;
                $remaining = is_null($quota) ? null : max(0, $quota - $sold);
                $percent   = ($quota && $quota > 0) ? min(100, round(($sold / $quota) * 100)) : 0;

                $typeRevenue = 0;
                if (Schema::hasTable('event_ticket_items') && Schema::hasTable('event_bookings')) {
                    $itemCols = Schema::getColumnListing('event_ticket_items');
                    $fkCol    = in_array('booking_id', $itemCols) ? 'booking_id' : 'event_booking_id';
                    $subCol   = in_array('subtotal', $itemCols) ? 'event_ticket_items.subtotal' : '0';

                    $typeRevenue = (float) DB::table('event_ticket_items')
                        ->join('event_bookings', "event_ticket_items.{$fkCol}", '=', 'event_bookings.id')
                        ->where('event_ticket_items.ticket_type_id', $t->id)
                        ->where('event_bookings.payment_status', 'paid')
                        ->sum(DB::raw($subCol));
                }

                if ($typeRevenue <= 0 && $sold > 0) {
                    $typeRevenue = $sold * (float) ($t->price ?? 0);
                }

                $dbTicketMap->put(strtolower(trim((string) $t->name)), (object) [
                    'id'          => $t->id,
                    'name'        => $t->name,
                    'description' => $t->description ?? null,
                    'price'       => (float) ($t->price ?? 0),
                    'quota'       => $quota,
                    'sold'        => $sold,
                    'remaining'   => $remaining,
                    'percent'     => $percent,
                    'revenue'     => $typeRevenue,
                    'is_active'   => (bool) ($t->is_active ?? true),
                ]);
            }
        }

        // 1. Susun Rincian Jenis Tiket:
        // Jika event berstatus approved & tabel publik sudah tersinkron, pakai data publik.
        // Jika event masih pending/rejected (baru dibuat atau baru diedit), tampilkan seluruh variasi terbaru dari $event->ticket_types.
        $ticketTypes = collect();
        $draftTiers  = is_array($event->ticket_types) ? $event->ticket_types : [];

        if ($event->verification_status === 'approved' && $dbTicketMap->isNotEmpty()) {
            $ticketTypes = $dbTicketMap->values();
        } elseif (count($draftTiers) > 0) {
            foreach ($draftTiers as $idx => $tier) {
                $tierName = trim((string) ($tier['name'] ?? 'Tiket #' . ($idx + 1)));
                $matched  = $dbTicketMap->get(strtolower($tierName));

                $tQuota = isset($tier['quota']) && $tier['quota'] !== '' && $tier['quota'] !== null
                    ? (int) $tier['quota']
                    : null;
                $sold   = $matched ? $matched->sold : 0;
                $rem    = is_null($tQuota) ? null : max(0, $tQuota - $sold);
                $pct    = ($tQuota && $tQuota > 0) ? min(100, round(($sold / $tQuota) * 100)) : 0;

                $ticketTypes->push((object) [
                    'id'          => $matched->id ?? ($idx + 1),
                    'name'        => $tierName,
                    'description' => $tier['description'] ?? null,
                    'price'       => (float) ($tier['price'] ?? 0),
                    'quota'       => $tQuota,
                    'sold'        => $sold,
                    'remaining'   => $rem,
                    'percent'     => $pct,
                    'revenue'     => $matched ? $matched->revenue : 0.0,
                    'is_active'   => $event->verification_status === 'approved',
                ]);
            }
        } elseif ($dbTicketMap->isNotEmpty()) {
            $ticketTypes = $dbTicketMap->values();
        }

        // Fallback terakhir jika belum ada data ticket_types sama sekali
        if ($ticketTypes->isEmpty()) {
            $quota = is_null($event->quota) ? null : (int) $event->quota;
            $sold  = $sales['sold_count'];
            $ticketTypes->push((object) [
                'id'          => null,
                'name'        => 'Tiket Reguler / Umum',
                'description' => null,
                'price'       => (float) ($event->price ?? 0),
                'quota'       => $quota,
                'sold'        => $sold,
                'remaining'   => is_null($quota) ? null : max(0, $quota - $sold),
                'percent'     => ($quota && $quota > 0) ? min(100, round(($sold / $quota) * 100)) : 0,
                'revenue'     => $sales['revenue'],
                'is_active'   => $event->verification_status === 'approved',
            ]);
        }

        // 2. Daftar Transaksi Pembelian & Peserta
        $bookings     = collect();
        $ticketHolder = collect();
        $payFilter    = $request->get('payment', 'all');

        if ($publicEvent && Schema::hasTable('event_bookings')) {
            $bookingQuery = DB::table('event_bookings')
                ->where('event_id', $publicEvent->id)
                ->orderByDesc('created_at');

            if (in_array($payFilter, ['paid', 'pending', 'expired', 'failed'])) {
                $bookingQuery->where('payment_status', $payFilter);
            }

            $rawBookings = $bookingQuery->get();

            $qtyByBooking = collect();
            if ($rawBookings->isNotEmpty() && Schema::hasTable('event_ticket_items')) {
                $itemCols = Schema::getColumnListing('event_ticket_items');
                $fkCol    = in_array('booking_id', $itemCols) ? 'booking_id' : 'event_booking_id';
                $qtyExpr  = in_array('quantity', $itemCols) ? 'SUM(COALESCE(quantity, 1))' : 'COUNT(*)';

                $qtyByBooking = DB::table('event_ticket_items')
                    ->whereIn($fkCol, $rawBookings->pluck('id'))
                    ->select($fkCol . ' as b_id', DB::raw($qtyExpr . ' as total_qty'))
                    ->groupBy($fkCol)
                    ->pluck('total_qty', 'b_id');

                $ticketHolder = DB::table('event_ticket_items')
                    ->join('event_bookings', "event_ticket_items.{$fkCol}", '=', 'event_bookings.id')
                    ->leftJoin('event_ticket_types', 'event_ticket_items.ticket_type_id', '=', 'event_ticket_types.id')
                    ->where('event_bookings.event_id', $publicEvent->id)
                    ->where('event_bookings.payment_status', 'paid')
                    ->select(
                        'event_ticket_items.*',
                        'event_bookings.booking_code',
                        'event_bookings.customer_name',
                        'event_ticket_types.name as ticket_type_name'
                    )
                    ->orderByDesc('event_ticket_items.id')
                    ->limit(50)
                    ->get();
            }

            $bookings = $rawBookings->map(function ($b) use ($qtyByBooking) {
                $b->ticket_qty = (int) ($qtyByBooking[$b->id] ?? 1);
                return $b;
            });
        }

        return view('mitra.event.show', compact(
            'event',
            'publicEvent',
            'sales',
            'ticketTypes',
            'bookings',
            'ticketHolder',
            'payFilter'
        ));
    }

    /** Titik wisata & kuliner terverifikasi untuk panel rekomendasi di form event. */
    private function tempatSekitar(): array
    {
        $wisata = \App\Models\Destinasi::publik()->get()->map(fn ($d) => (object) [
            'name' => $d->nama, 'address' => $d->alamat, 'lat' => (float) $d->latitude, 'lng' => (float) $d->longitude]);
        $kuliner = \App\Models\Usaha::publik()->whereNotNull('latitude')->get()->map(fn ($u) => (object) [
            'name' => $u->nama, 'address' => $u->alamat, 'lat' => (float) $u->latitude, 'lng' => (float) $u->longitude]);

        return ['tempatWisata' => $wisata, 'tempatKuliner' => $kuliner];
    }

    public function create(Request $request)
    {
        $request->user()->mitra()->firstOrFail();

        return view('mitra.event.create', $this->tempatSekitar());
    }

    public function store(Request $request)
    {
        $mitra = $request->user()->mitra()->firstOrFail();

        $validated = $request->validate([
            'title'                      => 'required|string|max:255',
            'category'                   => 'nullable|string|max:100',
            'description'                => 'nullable|string',
            'start_date'                 => 'required|date',
            'end_date'                   => 'nullable|date|after_or_equal:start_date',
            'quota'                      => 'nullable|integer|min:0',
            'price'                      => 'nullable|numeric|min:0',
            'ticket_types'               => 'required|array|min:1',
            'ticket_types.*.name'        => 'required|string|max:100',
            'ticket_types.*.price'       => 'required|numeric|min:0',
            'ticket_types.*.quota'       => 'nullable|integer|min:0',
            'ticket_types.*.description' => 'nullable|string|max:255',
            'location'                   => 'required|string|max:255',
            'latitude'                   => 'required|numeric|between:-90,90',
            'longitude'                  => 'required|numeric|between:-180,180',
            'image'                      => 'nullable|image|mimes:jpeg,png,webp|max:2048',
            'photos'                     => 'nullable|array|max:10',
            'photos.*'                   => 'image|mimes:jpeg,png,webp|max:2048',
        ]);

        $normalizedTicketTypes = [];
        $prices                = [];
        $totalQuota            = 0;
        $hasQuota              = false;

        foreach ($validated['ticket_types'] as $tier) {
            $name  = trim((string) ($tier['name'] ?? ''));
            $price = max(0, (float) ($tier['price'] ?? 0));
            $qRaw  = $tier['quota'] ?? null;
            $quota = ($qRaw !== '' && $qRaw !== null) ? max(0, (int) $qRaw) : null;
            $desc  = isset($tier['description']) && trim((string) $tier['description']) !== ''
                ? trim((string) $tier['description'])
                : null;

            if ($name === '') {
                continue;
            }

            $normalizedTicketTypes[] = [
                'name'        => $name,
                'price'       => $price,
                'quota'       => $quota,
                'description' => $desc,
            ];

            $prices[] = $price;
            if (!is_null($quota)) {
                $hasQuota    = true;
                $totalQuota += $quota;
            }
        }

        $basePrice  = !empty($prices) ? min($prices) : (float) ($validated['price'] ?? 0);
        $finalQuota = $hasQuota ? $totalQuota : ($validated['quota'] ?? null);

        $coverPath = null;
        if ($request->hasFile('image')) {
            $coverPath = $request->file('image')->store('mitra/events/covers', 'public');
        }

        $storedPhotos = [];
        if ($request->hasFile('photos')) {
            foreach ($request->file('photos') as $file) {
                $storedPhotos[] = $file->store('mitra/events/gallery', 'public');
            }
        }

        if (!$coverPath && !empty($storedPhotos)) {
            $coverPath = $storedPhotos[0];
        }

        $slug = Str::slug($validated['title']) . '-' . strtolower(Str::random(5));

        MitraEvent::create([
            'mitra_id'            => $mitra->id,
            'title'               => $validated['title'],
            'slug'                => $slug,
            'category'            => $validated['category'] ?? 'Budaya & Seni',
            'description'         => $validated['description'] ?? null,
            'start_date'          => $validated['start_date'],
            'end_date'            => $validated['end_date'] ?? $validated['start_date'],
            'quota'               => $finalQuota,
            'price'               => $basePrice,
            'ticket_types'        => $normalizedTicketTypes,
            'location'            => $validated['location'],
            'destinasi_id'        => app(\App\Services\GeoService::class)->destinasiTerdekat((float) $validated['latitude'], (float) $validated['longitude'])?->id,
            'latitude'            => $validated['latitude'],
            'longitude'           => $validated['longitude'],
            'cover_path'          => $coverPath,
            'photos'              => $storedPhotos,
            'verification_status' => 'pending',
        ]);

        return redirect()
            ->route('mitra.event.index')
            ->with('success', 'Pengajuan event dengan ' . count($normalizedTicketTypes) . ' jenis tiket berhasil dikirim dan menunggu verifikasi Admin.');
    }

    public function edit(Request $request, MitraEvent $event)
    {
        $this->authorizeMitraEvent($request, $event);

        return view('mitra.event.edit', compact('event'));
    }

    public function update(Request $request, MitraEvent $event)
    {
        $this->authorizeMitraEvent($request, $event);

        $wasApproved = $event->verification_status === 'approved';

        $validated = $request->validate([
            'title'                      => 'required|string|max:255',
            'category'                   => 'nullable|string|max:100',
            'description'                => 'nullable|string',
            'start_date'                 => 'required|date',
            'end_date'                   => 'nullable|date|after_or_equal:start_date',
            'quota'                      => 'nullable|integer|min:0',
            'price'                      => 'nullable|numeric|min:0',
            'ticket_types'               => 'required|array|min:1',
            'ticket_types.*.name'        => 'required|string|max:100',
            'ticket_types.*.price'       => 'required|numeric|min:0',
            'ticket_types.*.quota'       => 'nullable|integer|min:0',
            'ticket_types.*.description' => 'nullable|string|max:255',
            'location'                   => 'required|string|max:255',
            'latitude'                   => 'required|numeric|between:-90,90',
            'longitude'                  => 'required|numeric|between:-180,180',
            'image'                      => 'nullable|image|mimes:jpeg,png,webp|max:2048',
            'existing_photos'            => 'nullable|array',
            'existing_photos.*'          => 'string',
            'photos'                     => 'nullable|array|max:10',
            'photos.*'                   => 'image|mimes:jpeg,png,webp|max:2048',
        ]);

        $normalizedTicketTypes = [];
        $prices                = [];
        $totalQuota            = 0;
        $hasQuota              = false;

        foreach ($validated['ticket_types'] as $tier) {
            $name = trim((string) ($tier['name'] ?? ''));
            if ($name === '') {
                continue;
            }
            $price = max(0, (float) ($tier['price'] ?? 0));
            $qRaw  = $tier['quota'] ?? null;
            $quota = ($qRaw !== '' && $qRaw !== null) ? max(0, (int) $qRaw) : null;
            $desc  = isset($tier['description']) && trim((string) $tier['description']) !== ''
                ? trim((string) $tier['description'])
                : null;

            $normalizedTicketTypes[] = [
                'name'        => $name,
                'price'       => $price,
                'quota'       => $quota,
                'description' => $desc,
            ];

            $prices[] = $price;
            if (!is_null($quota)) {
                $hasQuota    = true;
                $totalQuota += $quota;
            }
        }

        $basePrice  = !empty($prices) ? min($prices) : (float) ($validated['price'] ?? $event->price ?? 0);
        $finalQuota = !empty($normalizedTicketTypes)
            ? ($hasQuota ? $totalQuota : null)
            : ($validated['quota'] ?? $event->quota);

        $coverPath = $event->cover_path;
        if ($request->hasFile('image')) {
            $oldCover  = $coverPath;
            $coverPath = $request->file('image')->store('mitra/events/covers', 'public');

            if ($oldCover && !$wasApproved && Storage::disk('public')->exists($oldCover)) {
                Storage::disk('public')->delete($oldCover);
            }
        }

        $keptPhotos = $validated['existing_photos'] ?? [];
        $oldPhotos  = is_array($event->photos) ? $event->photos : [];

        if (!$wasApproved) {
            foreach ($oldPhotos as $oldPath) {
                if (!in_array($oldPath, $keptPhotos) && $oldPath !== $coverPath && Storage::disk('public')->exists($oldPath)) {
                    Storage::disk('public')->delete($oldPath);
                }
            }
        }

        $newPhotos = [];
        if ($request->hasFile('photos')) {
            foreach ($request->file('photos') as $file) {
                $newPhotos[] = $file->store('mitra/events/gallery', 'public');
            }
        }

        $mergedPhotos = array_slice(array_merge($keptPhotos, $newPhotos), 0, 10);
        if (!$coverPath && !empty($mergedPhotos)) {
            $coverPath = $mergedPhotos[0];
        }

        $event->update([
            'title'               => $validated['title'],
            'category'            => $validated['category'] ?? $event->category,
            'description'         => $validated['description'] ?? null,
            'start_date'          => $validated['start_date'],
            'end_date'            => $validated['end_date'] ?? $validated['start_date'],
            'quota'               => $finalQuota,
            'price'               => $basePrice,
            'ticket_types'        => $normalizedTicketTypes,
            'location'            => $validated['location'],
            'destinasi_id'        => app(\App\Services\GeoService::class)->destinasiTerdekat((float) $validated['latitude'], (float) $validated['longitude'])?->id,
            'latitude'            => $validated['latitude'],
            'longitude'           => $validated['longitude'],
            'cover_path'          => $coverPath,
            'photos'              => $mergedPhotos,
            'verification_status' => 'pending',
            'rejection_reason'    => null,
        ]);

        $message = $wasApproved
            ? 'Perubahan pada event tayang berhasil disimpan dan masuk antrean peninjauan ulang Admin sebelum diperbarui di halaman publik.'
            : 'Perubahan event berhasil disimpan dan diajukan ulang untuk verifikasi Admin.';

        return redirect()
            ->route('mitra.event.index')
            ->with('success', $message);
    }

    public function destroy(Request $request, MitraEvent $event)
    {
        $this->authorizeMitraEvent($request, $event);

        if (!in_array($event->verification_status, ['pending', 'rejected'])) {
            return back()->with('error', 'Event yang sudah disetujui dan tayang tidak dapat dihapus. Anda dapat mengeditnya untuk ditinjau ulang Admin.');
        }

        if ($event->cover_path && Storage::disk('public')->exists($event->cover_path)) {
            Storage::disk('public')->delete($event->cover_path);
        }

        $photos = is_array($event->photos) ? $event->photos : [];
        foreach ($photos as $path) {
            if (Storage::disk('public')->exists($path)) {
                Storage::disk('public')->delete($path);
            }
        }

        $event->delete();

        return redirect()
            ->route('mitra.event.index')
            ->with('success', 'Pengajuan event berhasil dihapus.');
    }

    private function authorizeMitraEvent(Request $request, MitraEvent $event): void
    {
        $mitra = $request->user()->mitra()->firstOrFail();

        if ((int) $event->mitra_id !== (int) $mitra->id) {
            abort(403);
        }
    }

    private function findMatchedPublicEvent(MitraEvent $mitraEvent): ?object
    {
        if (!Schema::hasTable('events')) {
            return null;
        }

        $cols  = Schema::getColumnListing('events');
        $query = DB::table('events');

        $query->where(function ($q) use ($cols, $mitraEvent) {
            $hasCond = false;

            if (in_array('slug', $cols) && !empty($mitraEvent->slug)) {
                $q->orWhere('slug', $mitraEvent->slug);
                $hasCond = true;
            }
            if (in_array('title', $cols) && !empty($mitraEvent->title)) {
                $q->orWhere('title', $mitraEvent->title);
                $hasCond = true;
            }
            if (!$hasCond) {
                $q->whereRaw('1 = 0');
            }
        });

        return $query->first();
    }

    private function getEventSalesSummary(MitraEvent $mitraEvent): array
    {
        $publicEvent = $this->findMatchedPublicEvent($mitraEvent);
        $soldCount   = 0;
        $totalQuota  = is_null($mitraEvent->quota) ? null : (int) $mitraEvent->quota;
        $revenue     = 0.0;
        $txCount     = 0;

        if ($publicEvent) {
            if (Schema::hasTable('event_ticket_types')) {
                $types = DB::table('event_ticket_types')
                    ->where('event_id', $publicEvent->id)
                    ->get();

                if ($types->isNotEmpty()) {
                    $soldCount = (int) $types->sum('sold_count');
                    if ($mitraEvent->verification_status === 'approved') {
                        $hasNullQuota = $types->contains(fn ($t) => is_null($t->quota));
                        $totalQuota   = $hasNullQuota ? null : (int) $types->sum('quota');
                    }
                }
            }

            if (Schema::hasTable('event_bookings')) {
                $paidBookings = DB::table('event_bookings')
                    ->where('event_id', $publicEvent->id)
                    ->where('payment_status', 'paid')
                    ->get();

                $txCount = $paidBookings->count();
                $revenue = (float) $paidBookings->sum('total_amount');

                if ($soldCount === 0 && $paidBookings->isNotEmpty() && Schema::hasTable('event_ticket_items')) {
                    $itemCols = Schema::getColumnListing('event_ticket_items');
                    $fkCol    = in_array('booking_id', $itemCols) ? 'booking_id' : 'event_booking_id';
                    $qtyExpr  = in_array('quantity', $itemCols) ? 'SUM(COALESCE(quantity, 1))' : 'COUNT(*)';

                    $soldCount = (int) DB::table('event_ticket_items')
                        ->whereIn($fkCol, $paidBookings->pluck('id'))
                        ->value(DB::raw($qtyExpr));
                }
            }
        }

        $remainingQuota = is_null($totalQuota) ? null : max(0, $totalQuota - $soldCount);
        $occupancyPct   = ($totalQuota && $totalQuota > 0)
            ? min(100, (int) round(($soldCount / $totalQuota) * 100))
            : 0;

        return [
            'sold_count'      => $soldCount,
            'total_quota'     => $totalQuota,
            'remaining_quota' => $remainingQuota,
            'occupancy_pct'   => $occupancyPct,
            'revenue'         => $revenue,
            'tx_count'        => $txCount,
            'public_slug'     => $publicEvent->slug ?? null,
        ];
    }
}
