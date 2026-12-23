<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\EventBooking;
use App\Models\Ulasan;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;

class EventController extends Controller
{
    public function index(Request $request)
    {
        $search   = trim((string) $request->input('q', ''));
        $kategori = trim((string) $request->input('kategori', ''));
        $tanggal  = trim((string) $request->input('tanggal', ''));
        $harga    = strtolower(trim((string) $request->input('harga', 'semua')));

        $query = Event::where('status', '!=', 'cancelled')
            ->with(['ticketTypes' => function ($q) {
                $q->where('is_active', true);
            }]);

        if ($search !== '') {
            $like = '%' . $search . '%';
            $query->where(function ($q) use ($like) {
                $q->where('title', 'like', $like)
                  ->orWhere('tagline', 'like', $like)
                  ->orWhere('description', 'like', $like)
                  ->orWhere('venue_name', 'like', $like)
                  ->orWhere('address', 'like', $like)
                  ->orWhere('organizer_name', 'like', $like);
            });
        }

        if ($tanggal !== '') {
            try {
                $targetDate = Carbon::parse($tanggal)->toDateString();
                $query->whereDate('start_date', '<=', $targetDate)
                      ->where(function ($q) use ($targetDate) {
                          $q->whereDate('end_date', '>=', $targetDate)
                            ->orWhere(function ($sub) use ($targetDate) {
                                $sub->whereNull('end_date')
                                    ->whereDate('start_date', '=', $targetDate);
                            });
                      });
            } catch (\Throwable $e) {
                // Abaikan format tanggal tidak valid
            }
        }

        if ($kategori !== '') {
            $eventCols = Schema::getColumnListing('events');
            if (in_array('category', $eventCols, true)) {
                $query->where('category', $kategori);
            } elseif (in_array('kategori', $eventCols, true)) {
                $query->where('kategori', $kategori);
            } else {
                $keywordMap = [
                    'Festival'          => ['festival', 'tabuik', 'pekan', 'perayaan'],
                    'Tari & Musik'      => ['tari', 'musik', 'randai', 'saluang', 'pasambahan', 'seni'],
                    'Pameran & Kuliner' => ['pameran', 'kuliner', 'ekshibisi', 'songket', 'bazar', 'kerajinan'],
                    'Wisata Alam'       => ['wisata', 'alam', 'pantai', 'gunung', 'trekking', 'eco', 'forest'],
                    'Tradisi & Adat'    => ['tradisi', 'adat', 'budaya', 'sejarah', 'heritage', 'warisan'],
                ];

                $keywords = $keywordMap[$kategori] ?? array_filter(preg_split('/[\s,&]+/', strtolower($kategori)));
                if (! empty($keywords)) {
                    $query->where(function ($q) use ($keywords) {
                        foreach ($keywords as $kw) {
                            $like = '%' . $kw . '%';
                            $q->orWhere('title', 'like', $like)
                              ->orWhere('tagline', 'like', $like)
                              ->orWhere('description', 'like', $like);
                        }
                    });
                }
            }
        }

        if ($harga === 'gratis') {
            $query->whereHas('ticketTypes', function ($q) {
                $q->where('is_active', true)->where('price', '<=', 0);
            });
        } elseif ($harga === 'berbayar') {
            $query->whereHas('ticketTypes', function ($q) {
                $q->where('is_active', true)->where('price', '>', 0);
            });
        }

        $events = $query->orderByDesc('start_date')
            ->paginate(12)
            ->withQueryString();

        $events->getCollection()->transform(function ($event) {
            $activeTypes = $event->ticketTypes ?? collect();
            if ($activeTypes->isNotEmpty()) {
                $event->total_quota     = (int) $activeTypes->sum('quota');
                $event->remaining_quota = (int) $activeTypes->sum(function ($t) {
                    return max(0, (int) $t->quota - (int) ($t->sold_count ?? 0));
                });
                $event->min_price       = (float) $activeTypes->min('price');
            } else {
                $event->total_quota     = null;
                $event->remaining_quota = null;
                $event->min_price       = null;
            }

            return $event;
        });

        return view('pages.event.index', compact('events'));
    }

    public function kalender()
    {
        $events = Event::where('status', '!=', 'cancelled')
            ->orderByDesc('start_date')
            ->get();

        return view('pages.event.kalender', compact('events'));
    }

    public function tiket()
    {
        $bookings = $this->getUserBookings();

        $cekBooking = null;
        if (session()->has('cek_tiket_booking_id')) {
            $cekBooking = EventBooking::with(['event', 'ticketItems.ticketType'])
                ->find(session('cek_tiket_booking_id'));
        }

        return view('pages.event.tiket', compact('bookings', 'cekBooking'));
    }

    /**
     * Pencarian Publik Cek Tiket berdasarkan Kode Tiket/Booking + Email Pemesan
     * Dilengkapi Rate Limiter (maks 5 percobaan gagal per 60 detik per IP).
     */
    public function cekTiket(Request $request)
    {
        $kode  = strtoupper(trim((string) $request->input('kode_tiket', '')));
        $email = strtolower(trim((string) $request->input('email', '')));

        if ($kode === '' || $email === '') {
            return redirect()
                ->route('event.tiket')
                ->withInput()
                ->with('cek_error', 'Kode tiket dan email pemesan wajib diisi.');
        }

        if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return redirect()
                ->route('event.tiket')
                ->withInput()
                ->with('cek_error', 'Format email pemesan tidak valid.');
        }

        $throttleKey  = 'cek-tiket:' . $request->ip();
        $maxAttempts  = 5;
        $decaySeconds = 60;

        if (RateLimiter::tooManyAttempts($throttleKey, $maxAttempts)) {
            $seconds  = RateLimiter::availableIn($throttleKey);
            $bookings = $this->getUserBookings();
            $cekError = "Terlalu banyak percobaan pencarian tiket. Permintaan ditolak sementara, silakan coba lagi dalam {$seconds} detik.";

            return response()->view('pages.event.tiket', [
                'bookings'   => $bookings,
                'cekBooking' => null,
                'cekError'   => $cekError,
            ], 429);
        }

        $booking = $this->findBookingByCodeAndEmail($kode, $email);

        if (! $booking) {
            RateLimiter::hit($throttleKey, $decaySeconds);

            return redirect()
                ->route('event.tiket')
                ->withInput()
                ->with('cek_error', 'Tiket tidak ditemukan atau email tidak cocok dengan data pemesan.');
        }

        RateLimiter::clear($throttleKey);

        return redirect()
            ->route('event.tiket')
            ->withInput()
            ->with('cek_tiket_booking_id', $booking->id)
            ->with('cek_tiket_code', $kode);
    }

    public function show(string $slug)
    {
        $event = Event::where('slug', $slug)
            ->with(['ticketTypes' => function ($q) {
                $q->where('is_active', true)->orderBy('price');
            }])
            ->firstOrFail();

        // Integrasi Wisata & Kuliner lewat GeoService (Haversine) — kartu lengkap dengan foto & tautan detail.
        $radiusKm = 3;
        $geo = app(\App\Services\GeoService::class);
        $nearbyKuliners = $geo->kulinerTerdekat($event->latitude, $event->longitude, $radiusKm, 8);
        $nearbyWisatas  = $geo->wisataTerdekat($event->latitude, $event->longitude, $radiusKm, 8);
        $event->loadMissing('destinasi');

        $smartItinerary = $this->buildSmartItinerary($event, $nearbyKuliners, $nearbyWisatas);

        $ulasans = Ulasan::where('ulasanable_type', Event::class)
            ->where('ulasanable_id', $event->id)
            ->where('status', 'terbit')
            ->with('user')
            ->latest()
            ->get();

        $reviewCount = $ulasans->count();
        $avgRating   = $reviewCount > 0 ? round((float) $ulasans->avg('rating'), 1) : 0;

        // Promo event resmi yang aktif di checkout
        $promoVouchers = collect();
        if (Schema::hasTable('promo_vouchers')) {
            $promoVouchers = DB::table('promo_vouchers')
                ->where('is_active', 1)
                ->where(function ($q) use ($event) {
                    $q->where('event_id', $event->id)
                      ->orWhereNull('event_id');
                })
                ->where(function ($q) {
                    $q->whereNull('valid_from')->orWhere('valid_from', '<=', now());
                })
                ->where(function ($q) {
                    $q->whereNull('valid_until')->orWhere('valid_until', '>=', now());
                })
                ->where(function ($q) {
                    $q->whereNull('quota')->orWhereColumn('used_count', '<', 'quota');
                })
                ->orderByDesc('discount_value')
                ->get();
        }

        // Mitra kuliner peserta event (kode voucher tetap diambil di halaman Detail Usaha)
        $eventKulinerPartners = collect();
        if (Schema::hasTable('event_usaha') && Schema::hasTable('usahas')) {
            $usahaCols = Schema::getColumnListing('usahas');
            $nameCol   = collect(['nama', 'nama_usaha', 'name'])->first(fn ($c) => in_array($c, $usahaCols, true));
            $katCol    = collect(['kategori', 'category'])->first(fn ($c) => in_array($c, $usahaCols, true));
            $kecCol    = collect(['kecamatan'])->first(fn ($c) => in_array($c, $usahaCols, true));
            $fotoCol   = collect(['foto', 'photo', 'gambar'])->first(fn ($c) => in_array($c, $usahaCols, true));

            $partnerQuery = DB::table('event_usaha')
                ->join('usahas', 'event_usaha.usaha_id', '=', 'usahas.id')
                ->where('event_usaha.event_id', $event->id);

            $selects = [
                'usahas.id',
                $nameCol ? "usahas.{$nameCol} as nama" : DB::raw("'Usaha Kuliner' as nama"),
                $katCol ? "usahas.{$katCol} as kategori" : DB::raw("NULL as kategori"),
                $kecCol ? "usahas.{$kecCol} as kecamatan" : DB::raw("NULL as kecamatan"),
                $fotoCol ? "usahas.{$fotoCol} as foto" : DB::raw("NULL as foto"),
            ];

            if (Schema::hasTable('vouchers')) {
                $partnerQuery->leftJoin('vouchers', function ($join) use ($event) {
                    $join->on('vouchers.usaha_id', '=', 'usahas.id')
                         ->where('vouchers.event_id', '=', $event->id)
                         ->where('vouchers.aktif', '=', 1);
                });
                $selects[] = 'vouchers.nama as promo_nama';
                $selects[] = 'vouchers.diskon as promo_diskon';
            } else {
                $selects[] = DB::raw('NULL as promo_nama');
                $selects[] = DB::raw('NULL as promo_diskon');
            }

            $eventKulinerPartners = $partnerQuery->select($selects)->get();
        }

        return view('pages.event.show', compact(
            'event',
            'nearbyKuliners',
            'nearbyWisatas',
            'radiusKm',
            'smartItinerary',
            'ulasans',
            'reviewCount',
            'avgRating',
            'promoVouchers',
            'eventKulinerPartners'
        ));
    }

    private function getUserBookings()
    {
        if (! Auth::check()) {
            return collect();
        }

        $query = EventBooking::where('user_id', Auth::id())->latest();

        if (method_exists(EventBooking::class, 'event')) {
            $query->with('event');
        }

        return $query->paginate(10);
    }

    private function findBookingByCodeAndEmail(string $kode, string $email): ?EventBooking
    {
        $booking = EventBooking::with(['event', 'ticketItems.ticketType'])
            ->whereRaw('UPPER(booking_code) = ?', [$kode])
            ->first();

        $matchedItem = null;

        if (! $booking && Schema::hasTable('event_ticket_items')) {
            $itemCols = Schema::getColumnListing('event_ticket_items');
            $fkCol    = in_array('booking_id', $itemCols, true) ? 'booking_id' : 'event_booking_id';

            $matchedItem = DB::table('event_ticket_items')
                ->where(function ($q) use ($kode, $itemCols) {
                    if (in_array('ticket_code', $itemCols, true)) {
                        $q->orWhereRaw('UPPER(ticket_code) = ?', [$kode]);
                    }
                    if (in_array('code', $itemCols, true)) {
                        $q->orWhereRaw('UPPER(code) = ?', [$kode]);
                    }
                })
                ->first();

            if ($matchedItem) {
                $booking = EventBooking::with(['event', 'ticketItems.ticketType'])
                    ->find($matchedItem->{$fkCol});
            }
        }

        if (! $booking) {
            return null;
        }

        $candidateEmails = array_filter([
            strtolower(trim((string) ($booking->customer_email ?? ''))),
            strtolower(trim((string) ($booking->email ?? ''))),
            $matchedItem ? strtolower(trim((string) ($matchedItem->holder_email ?? ''))) : '',
        ]);

        if (! in_array($email, $candidateEmails, true)) {
            return null;
        }

        return $booking;
    }

    private function buildSmartItinerary(Event $event, $kuliners, $wisatas): array
    {
        $startRaw = $event->daily_start_time ? substr((string) $event->daily_start_time, 0, 5) : '14:00';
        $endRaw   = $event->daily_end_time ? substr((string) $event->daily_end_time, 0, 5) : '17:00';

        try {
            $eventStart = Carbon::createFromFormat('H:i', $startRaw);
        } catch (\Throwable $e) {
            $eventStart = Carbon::createFromFormat('H:i', '14:00');
        }

        try {
            $eventEnd = Carbon::createFromFormat('H:i', $endRaw);
            if ($eventEnd->lessThanOrEqualTo($eventStart)) {
                $eventEnd = $eventStart->copy()->addHours(3);
            }
        } catch (\Throwable $e) {
            $eventEnd = $eventStart->copy()->addHours(3);
        }

        $topKuliner = collect($kuliners)->first();
        $topWisata  = collect($wisatas)->first();

        $kulinerTravelMin = ($topKuliner && isset($topKuliner['distance']))
            ? max(10, (int) round(((float) $topKuliner['distance']) * 4))
            : 15;
        $kulinerStart = $eventStart->copy()->subMinutes(90 + $kulinerTravelMin);
        $kulinerEnd   = $eventStart->copy()->subMinutes($kulinerTravelMin + 10);

        $wisataTravelMin = ($topWisata && isset($topWisata['distance']))
            ? max(10, (int) round(((float) $topWisata['distance']) * 4))
            : 15;
        $wisataStart = $eventEnd->copy()->addMinutes($wisataTravelMin);
        $wisataEnd   = $wisataStart->copy()->addMinutes(90);

        $steps = [];

        if ($topKuliner) {
            $steps[] = [
                'order'       => 1,
                'phase'       => 'Pra-Event • Kuliner',
                'time_range'  => $kulinerStart->format('H:i') . ' – ' . $kulinerEnd->format('H:i') . ' WIB',
                'title'       => $topKuliner['name'],
                'subtitle'    => 'Singgah kuliner & isi energi sebelum menuju venue (' . ($topKuliner['distance'] ?? '-') . ' km dari event)',
                'address'     => $topKuliner['address'] ?? '-',
                'lat'         => $topKuliner['lat'] ?? null,
                'lng'         => $topKuliner['lng'] ?? null,
                'url'         => $topKuliner['url'] ?? null,
                'badge_color' => 'bg-green-100 text-green-800',
            ];
        }

        $steps[] = [
            'order'       => count($steps) + 1,
            'phase'       => 'Agenda Utama • Event Budaya',
            'time_range'  => $eventStart->format('H:i') . ' – ' . $eventEnd->format('H:i') . ' WIB',
            'title'       => $event->title,
            'subtitle'    => 'Mengikuti rangkaian utama event di ' . ($event->venue_name ?? $event->address ?? 'lokasi acara'),
            'address'     => $event->address ?? ($event->venue_name ?? '-'),
            'lat'         => is_numeric($event->latitude) ? (float) $event->latitude : null,
            'lng'         => is_numeric($event->longitude) ? (float) $event->longitude : null,
            'url'         => null,
            'badge_color' => 'bg-primary-fixed text-primary',
        ];

        if ($topWisata) {
            $steps[] = [
                'order'       => count($steps) + 1,
                'phase'       => 'Pasca-Event • Wisata',
                'time_range'  => $wisataStart->format('H:i') . ' – ' . $wisataEnd->format('H:i') . ' WIB',
                'title'       => $topWisata['name'],
                'subtitle'    => 'Eksplorasi destinasi wisata terdekat setelah acara (' . ($topWisata['distance'] ?? '-') . ' km dari event)',
                'address'     => $topWisata['address'] ?? '-',
                'lat'         => $topWisata['lat'] ?? null,
                'lng'         => $topWisata['lng'] ?? null,
                'url'         => $topWisata['url'] ?? null,
                'badge_color' => 'bg-orange-100 text-orange-800',
            ];
        }

        return [
            'event_date' => $event->start_date ? Carbon::parse($event->start_date)->translatedFormat('l, d F Y') : 'Jadwal Event',
            'steps'      => $steps,
        ];
    }

    private function getNearbyFromTables(array $tables, float $eventLat, float $eventLng, float $radiusKm, string $type)
    {
        $results = collect();

        foreach ($tables as $table) {
            if (! Schema::hasTable($table)) {
                continue;
            }

            $columns = Schema::getColumnListing($table);

            $latCol = collect(['latitude', 'lat'])->first(fn ($c) => in_array($c, $columns, true));
            $lngCol = collect(['longitude', 'lng', 'long'])->first(fn ($c) => in_array($c, $columns, true));

            if (empty($latCol) || empty($lngCol)) {
                continue;
            }

            $rows = DB::table($table)
                ->whereNotNull($latCol)
                ->whereNotNull($lngCol)
                ->get();

            foreach ($rows as $row) {
                if (! is_numeric($row->$latCol) || ! is_numeric($row->$lngCol)) {
                    continue;
                }

                $lat = (float) $row->$latCol;
                $lng = (float) $row->$lngCol;
                $distance = $this->calculateDistanceKm($eventLat, $eventLng, $lat, $lng);

                if ($distance <= $radiusKm) {
                    $name = $row->nama ?? $row->name ?? $row->title ?? ucfirst($type);
                    $address = $row->alamat ?? $row->address ?? $row->lokasi ?? null;
                    if (! $address && ! empty($row->kecamatan)) {
                        $address = "Kec. {$row->kecamatan}, Kota Padang";
                    }
                    $address = $address ?: "Koordinat {$lat}, {$lng}";

                    $url = null;
                    if ($type === 'kuliner') {
                        if (Route::has('usaha.detail')) {
                            $url = route('usaha.detail', $row->id);
                        } elseif (Route::has('kuliner.show')) {
                            $url = route('kuliner.show', $row->id);
                        } else {
                            $url = url('/usaha/' . $row->id);
                        }
                    } elseif ($type === 'wisata') {
                        if (Route::has('destinasi.show')) {
                            $url = route('destinasi.show', $row->id);
                        } elseif (Route::has('wisata.detail') && ! empty($row->slug)) {
                            $url = route('wisata.detail', $row->slug);
                        }
                    }

                    $results->push([
                        'id'       => $row->id,
                        'name'     => $name,
                        'address'  => $address,
                        'lat'      => $lat,
                        'lng'      => $lng,
                        'distance' => $distance,
                        'type'     => $type,
                        'url'      => $url,
                    ]);
                }
            }

            if ($results->isNotEmpty()) {
                break;
            }
        }

        return $results->sortBy('distance')->values();
    }

    private function calculateDistanceKm(float $lat1, float $lon1, float $lat2, float $lon2): float
    {
        $earthRadius = 6371;
        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);

        $a = sin($dLat / 2) * sin($dLat / 2) +
             cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
             sin($dLon / 2) * sin($dLon / 2);

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return round($earthRadius * $c, 2);
    }
}
