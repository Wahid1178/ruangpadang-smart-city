<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard');
    }

    /**
     * Ekspor Laporan Dampak Ekonomi & Kepariwisataan Bulanan (PDF Resmi - FE-15)
     */
    public function exportMonthlyReportPdf(Request $request)
    {
        $month = (int) $request->input('bulan', now()->month);
        $year  = (int) $request->input('tahun', now()->year);

        if ($month < 1 || $month > 12) {
            $month = now()->month;
        }
        if ($year < 2020 || $year > 2100) {
            $year = now()->year;
        }

        $periodStart = Carbon::create($year, $month, 1)->startOfMonth();
        $periodEnd   = $periodStart->copy()->endOfMonth();
        $periodeLabel = $periodStart->locale('id')->translatedFormat('F Y');

        $kecamatanList = self::padangKecamatans();

        // ------------------------------------------------------------------
        // 1. Total Event Terlaksana / Aktif pada Bulan Terpilih
        // ------------------------------------------------------------------
        $eventsInMonth = collect();
        if (Schema::hasTable('events')) {
            $eventsInMonth = DB::table('events')
                ->whereIn('status', ['published', 'upcoming', 'ongoing', 'completed'])
                ->where(function ($q) use ($periodStart, $periodEnd) {
                    $q->whereBetween('start_date', [$periodStart->toDateString(), $periodEnd->toDateString()])
                      ->orWhereBetween('end_date', [$periodStart->toDateString(), $periodEnd->toDateString()])
                      ->orWhere(function ($sub) use ($periodStart, $periodEnd) {
                          $sub->where('start_date', '<=', $periodStart->toDateString())
                              ->where('end_date', '>=', $periodEnd->toDateString());
                      });
                })
                ->orderBy('start_date')
                ->get();
        }

        $totalEventsMonth = $eventsInMonth->count();

        // ------------------------------------------------------------------
        // 2. Total Pengunjung Terdaftar, Check-In & Omzet E-Tiket Bulan Terpilih
        // ------------------------------------------------------------------
        $totalRegisteredVisitors = 0;
        $totalCheckedInVisitors  = 0;
        $totalTicketRevenueMonth = 0.0;
        $ticketsByEvent          = collect();

        if (Schema::hasTable('event_bookings')) {
            $totalTicketRevenueMonth = (float) DB::table('event_bookings')
                ->where('payment_status', 'paid')
                ->whereBetween('created_at', [$periodStart, $periodEnd])
                ->sum('total_amount');

            if (Schema::hasTable('event_ticket_items')) {
                $itemCols = Schema::getColumnListing('event_ticket_items');
                $fkCol    = in_array('booking_id', $itemCols) ? 'booking_id' : 'event_booking_id';
                $qtyExpr  = in_array('quantity', $itemCols) ? 'SUM(COALESCE(event_ticket_items.quantity, 1))' : 'COUNT(*)';

                $totalRegisteredVisitors = (int) DB::table('event_ticket_items')
                    ->join('event_bookings', "event_ticket_items.{$fkCol}", '=', 'event_bookings.id')
                    ->where('event_bookings.payment_status', 'paid')
                    ->whereBetween('event_bookings.created_at', [$periodStart, $periodEnd])
                    ->value(DB::raw($qtyExpr));

                $totalCheckedInVisitors = (int) DB::table('event_ticket_items')
                    ->join('event_bookings', "event_ticket_items.{$fkCol}", '=', 'event_bookings.id')
                    ->where('event_bookings.payment_status', 'paid')
                    ->whereIn('event_ticket_items.check_in_status', ['checked_in', 'used'])
                    ->whereBetween('event_bookings.created_at', [$periodStart, $periodEnd])
                    ->value(DB::raw($qtyExpr));

                $ticketsByEvent = DB::table('event_ticket_items')
                    ->join('event_bookings', "event_ticket_items.{$fkCol}", '=', 'event_bookings.id')
                    ->where('event_bookings.payment_status', 'paid')
                    ->whereBetween('event_bookings.created_at', [$periodStart, $periodEnd])
                    ->selectRaw("event_bookings.event_id as event_id, {$qtyExpr} as jumlah")
                    ->groupBy('event_bookings.event_id')
                    ->pluck('jumlah', 'event_id');
            } else {
                $totalRegisteredVisitors = (int) DB::table('event_bookings')
                    ->where('payment_status', 'paid')
                    ->whereBetween('created_at', [$periodStart, $periodEnd])
                    ->count();
            }
        }

        // ------------------------------------------------------------------
        // 3. Rata-Rata Kepuasan Pengunjung (Rating)
        // ------------------------------------------------------------------
        $avgRating   = null;
        $totalReview = 0;

        $reviewTable = Schema::hasTable('ulasans') ? 'ulasans' : (Schema::hasTable('reviews') ? 'reviews' : null);
        if ($reviewTable && Schema::hasColumn($reviewTable, 'rating')) {
            $monthRev = DB::table($reviewTable)
                ->whereBetween('created_at', [$periodStart, $periodEnd])
                ->selectRaw('AVG(rating) as avg_rating, COUNT(*) as total')
                ->first();

            if ($monthRev && (int) $monthRev->total > 0) {
                $avgRating   = round((float) $monthRev->avg_rating, 2);
                $totalReview = (int) $monthRev->total;
            } else {
                $allRev = DB::table($reviewTable)->selectRaw('AVG(rating) as avg_rating, COUNT(*) as total')->first();
                if ($allRev && (int) $allRev->total > 0) {
                    $avgRating   = round((float) $allRev->avg_rating, 2);
                    $totalReview = (int) $allRev->total;
                }
            }
        }

        // ------------------------------------------------------------------
        // 4. Distribusi Pemerataan 11 Kecamatan Kota Padang
        // ------------------------------------------------------------------
        $kecamatanSummary = collect($kecamatanList)->map(function ($kec) {
            return [
                'nama'       => $kec['nama'],
                'event_cnt'  => 0,
                'pengunjung' => 0,
                'destinasi'  => 0,
                'kuliner'    => 0,
            ];
        })->keyBy('nama')->toArray();

        $enrichedEvents = $eventsInMonth->map(function ($ev) use ($ticketsByEvent, &$kecamatanSummary) {
            $visitors = (int) ($ticketsByEvent[$ev->id] ?? 0);
            $kecName  = self::detectKecamatan(
                ($ev->venue_name ?? '') . ' ' . ($ev->address ?? ''),
                is_numeric($ev->latitude ?? null) ? (float) $ev->latitude : null,
                is_numeric($ev->longitude ?? null) ? (float) $ev->longitude : null
            );

            if (isset($kecamatanSummary[$kecName])) {
                $kecamatanSummary[$kecName]['event_cnt']++;
                $kecamatanSummary[$kecName]['pengunjung'] += $visitors;
            }

            $ev->kecamatan_detected = $kecName;
            $ev->visitors_count     = $visitors;
            return $ev;
        });

        // ------------------------------------------------------------------
        // 5. Daftar UMKM Kuliner & Wisata Paling Banyak Mendapat Rujukan dari Event
        // ------------------------------------------------------------------
        $umkmReferrals = collect();

        // Kumpulkan sentra kuliner & mitra UMKM
        if (Schema::hasTable('mitras')) {
            $mitraCols = Schema::getColumnListing('mitras');
            $mitras = DB::table('mitras')
                ->when(in_array('status', $mitraCols), fn($q) => $q->where('status', 'active'))
                ->when(in_array('deleted_at', $mitraCols), fn($q) => $q->whereNull('deleted_at'))
                ->get();

            foreach ($mitras as $m) {
                $namaUsaha = $m->nama_usaha ?? $m->name ?? $m->nama ?? 'UMKM Mitra';
                $kategori  = $m->kategori ?? $m->category ?? $m->jenis_usaha ?? 'Sentra Kuliner & UMKM';
                $alamat    = $m->alamat ?? $m->address ?? 'Kota Padang';
                $lat       = is_numeric($m->latitude ?? null) ? (float) $m->latitude : null;
                $lng       = is_numeric($m->longitude ?? null) ? (float) $m->longitude : null;
                $kecName   = self::detectKecamatan(($m->kecamatan ?? '') . ' ' . $alamat, $lat, $lng);

                if (isset($kecamatanSummary[$kecName])) {
                    $kecamatanSummary[$kecName]['kuliner']++;
                }

                // Hitung rujukan dari event (mitra langsung + event di radius <= 2 km / satu kecamatan)
                $directEventVisitors = 0;
                $nearbyEventsCount   = 0;
                $nearbyVisitors      = 0;
                $topSourceEvent      = '-';
                $bestSourceVisitors  = -1;

                foreach ($enrichedEvents as $ev) {
                    $isDirect = Schema::hasColumn('events', 'mitra_id') && (int) ($ev->mitra_id ?? 0) === (int) $m->id;
                    $distKm   = ($lat !== null && $lng !== null && is_numeric($ev->latitude ?? null) && is_numeric($ev->longitude ?? null))
                        ? self::haversineKm($lat, $lng, (float) $ev->latitude, (float) $ev->longitude)
                        : null;
                    $sameKec  = ($ev->kecamatan_detected === $kecName);

                    if ($isDirect || ($distKm !== null && $distKm <= 2.0) || $sameKec) {
                        $nearbyEventsCount++;
                        $weight = $isDirect ? 1.0 : ($distKm !== null && $distKm <= 1.0 ? 0.65 : 0.35);
                        $estRef = max(1, (int) round(max($ev->visitors_count, 10) * $weight));
                        if ($isDirect) {
                            $directEventVisitors += $ev->visitors_count;
                        }
                        $nearbyVisitors += $estRef;

                        if ($ev->visitors_count > $bestSourceVisitors) {
                            $bestSourceVisitors = $ev->visitors_count;
                            $topSourceEvent     = $ev->title;
                        }
                    }
                }

                $umkmReferrals->push([
                    'nama'             => $namaUsaha,
                    'jenis'            => ucfirst((string) $kategori),
                    'kecamatan'        => $kecName,
                    'alamat'           => $alamat,
                    'event_terkait'    => $nearbyEventsCount,
                    'estimasi_rujukan' => $nearbyVisitors + $directEventVisitors,
                    'event_utama'      => $topSourceEvent,
                ]);
            }
        }

        // Tambahkan juga destinasi wisata unggulan yang mendapat rujukan dari event sekitar
        $destTable = Schema::hasTable('destinasis') ? 'destinasis' : (Schema::hasTable('destinations') ? 'destinations' : null);
        if ($destTable) {
            $destCols = Schema::getColumnListing($destTable);
            $dests = DB::table($destTable)->get();

            foreach ($dests as $d) {
                $namaDest = $d->nama ?? $d->name ?? $d->title ?? 'Destinasi Wisata';
                $alamat   = $d->alamat ?? $d->address ?? $d->lokasi ?? 'Kota Padang';
                $lat      = is_numeric($d->latitude ?? null) ? (float) $d->latitude : null;
                $lng      = is_numeric($d->longitude ?? null) ? (float) $d->longitude : null;
                $kecName  = self::detectKecamatan(($d->kecamatan ?? '') . ' ' . $alamat, $lat, $lng);

                if (isset($kecamatanSummary[$kecName])) {
                    $kecamatanSummary[$kecName]['destinasi']++;
                }

                $nearbyEventsCount  = 0;
                $nearbyVisitors     = 0;
                $topSourceEvent     = '-';
                $bestSourceVisitors = -1;

                foreach ($enrichedEvents as $ev) {
                    $distKm  = ($lat !== null && $lng !== null && is_numeric($ev->latitude ?? null) && is_numeric($ev->longitude ?? null))
                        ? self::haversineKm($lat, $lng, (float) $ev->latitude, (float) $ev->longitude)
                        : null;
                    $sameKec = ($ev->kecamatan_detected === $kecName);

                    if (($distKm !== null && $distKm <= 2.5) || $sameKec) {
                        $nearbyEventsCount++;
                        $weight = ($distKm !== null && $distKm <= 1.2) ? 0.6 : 0.3;
                        $nearbyVisitors += max(1, (int) round(max($ev->visitors_count, 10) * $weight));

                        if ($ev->visitors_count > $bestSourceVisitors) {
                            $bestSourceVisitors = $ev->visitors_count;
                            $topSourceEvent     = $ev->title;
                        }
                    }
                }

                $umkmReferrals->push([
                    'nama'             => $namaDest,
                    'jenis'            => 'Destinasi Wisata',
                    'kecamatan'        => $kecName,
                    'alamat'           => $alamat,
                    'event_terkait'    => $nearbyEventsCount,
                    'estimasi_rujukan' => $nearbyVisitors,
                    'event_utama'      => $topSourceEvent,
                ]);
            }
        }

        $topUmkmReferrals = $umkmReferrals
            ->sortByDesc('estimasi_rujukan')
            ->take(10)
            ->values();

        $kecamatanRanking = collect($kecamatanSummary)
            ->sortByDesc('event_cnt')
            ->values();

        $viewData = [
            'periodeLabel'            => $periodeLabel,
            'month'                   => $month,
            'year'                    => $year,
            'generatedAt'             => now()->locale('id')->translatedFormat('d F Y, H:i') . ' WIB',
            'totalEventsMonth'        => $totalEventsMonth,
            'totalRegisteredVisitors' => $totalRegisteredVisitors,
            'totalCheckedInVisitors'  => $totalCheckedInVisitors,
            'totalTicketRevenueMonth' => $totalTicketRevenueMonth,
            'avgRating'               => $avgRating,
            'totalReview'             => $totalReview,
            'eventsInMonth'           => $enrichedEvents,
            'kecamatanRanking'        => $kecamatanRanking,
            'topUmkmReferrals'        => $topUmkmReferrals,
        ];

        // Jika package barryvdh/laravel-dompdf terpasang, langsung unduh sebagai file .pdf resmi
        if (class_exists(\Barryvdh\DomPDF\Facade\Pdf::class)) {
            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('admin.reports.monthly-impact-pdf', $viewData)
                ->setPaper('a4', 'portrait');

            $filename = 'Laporan-Dampak-Ekonomi-Pariwisata-Padang-' . $periodStart->format('Y-m') . '.pdf';
            return $pdf->download($filename);
        }

        // Fallback otomatis: Tampilan dokumen resmi A4 dengan dialog Cetak / Save as PDF browser
        return view('admin.reports.monthly-impact-pdf', array_merge($viewData, [
            'autoPrint' => true,
        ]));
    }

    public static function padangKecamatans(): array
    {
        return [
            ['nama' => 'Padang Barat',       'lat' => -0.9468, 'lng' => 100.3542],
            ['nama' => 'Padang Selatan',     'lat' => -0.9645, 'lng' => 100.3638],
            ['nama' => 'Padang Timur',       'lat' => -0.9385, 'lng' => 100.3742],
            ['nama' => 'Padang Utara',       'lat' => -0.9145, 'lng' => 100.3525],
            ['nama' => 'Koto Tangah',        'lat' => -0.8480, 'lng' => 100.3485],
            ['nama' => 'Nanggalo',           'lat' => -0.9035, 'lng' => 100.3695],
            ['nama' => 'Kuranji',            'lat' => -0.9155, 'lng' => 100.4025],
            ['nama' => 'Pauh',               'lat' => -0.9275, 'lng' => 100.4365],
            ['nama' => 'Lubuk Begalung',     'lat' => -0.9640, 'lng' => 100.3945],
            ['nama' => 'Lubuk Kilangan',     'lat' => -0.9555, 'lng' => 100.4485],
            ['nama' => 'Bungus Teluk Kabung','lat' => -1.0385, 'lng' => 100.4055],
        ];
    }

    public static function detectKecamatan(?string $text, ?float $lat = null, ?float $lng = null): string
    {
        $haystack = mb_strtolower((string) $text);
        $kecList  = self::padangKecamatans();

        foreach ($kecList as $kec) {
            if ($haystack !== '' && str_contains($haystack, mb_strtolower($kec['nama']))) {
                return $kec['nama'];
            }
        }

        // Kata kunci landmark populer Kota Padang
        $landmarks = [
            'batang arau'   => 'Padang Selatan',
            'kota tua'      => 'Padang Barat',
            'pantai padang' => 'Padang Barat',
            'taplau'        => 'Padang Barat',
            'air manis'     => 'Padang Selatan',
            'gunung padang' => 'Padang Selatan',
            'siti nurbaya'  => 'Padang Selatan',
            'jati'          => 'Padang Timur',
            'gandaria'      => 'Padang Timur',
            'gor haji agus' => 'Padang Barat',
            'khatib'        => 'Padang Utara',
            'ulak karang'   => 'Padang Utara',
            'air tawar'     => 'Padang Utara',
            'tabing'        => 'Koto Tangah',
            'pasir jambak'  => 'Koto Tangah',
            'lubuk minturun'=> 'Koto Tangah',
            'siteba'        => 'Nanggalo',
            'belimbing'     => 'Kuranji',
            'limau manis'   => 'Pauh',
            'unand'         => 'Pauh',
            'indarung'      => 'Lubuk Kilangan',
            'bungus'        => 'Bungus Teluk Kabung',
            'teluk kabung'  => 'Bungus Teluk Kabung',
            'carocok'       => 'Bungus Teluk Kabung',
            'nirwana'       => 'Lubuk Begalung',
            'teluk bayur'   => 'Padang Selatan',
        ];

        foreach ($landmarks as $kw => $kecName) {
            if ($haystack !== '' && str_contains($haystack, $kw)) {
                return $kecName;
            }
        }

        // Fallback koordinat terdekat ke centroid 11 kecamatan
        if ($lat !== null && $lng !== null) {
            $nearest = 'Padang Barat';
            $minDist = INF;
            foreach ($kecList as $kec) {
                $d = self::haversineKm($lat, $lng, $kec['lat'], $kec['lng']);
                if ($d < $minDist) {
                    $minDist = $d;
                    $nearest = $kec['nama'];
                }
            }
            return $nearest;
        }

        return 'Padang Barat';
    }

    public static function haversineKm(float $lat1, float $lon1, float $lat2, float $lon2): float
    {
        $r    = 6371.0;
        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);
        $a    = sin($dLat / 2) ** 2 + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLon / 2) ** 2;
        return 2 * $r * atan2(sqrt($a), sqrt(1 - $a));
    }
}
