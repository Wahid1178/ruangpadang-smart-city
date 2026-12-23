<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class MitraController extends Controller
{
    /** Formulir pendaftaran mitra event (Modul Event). */
    public function register()
    {
        if (Auth::check() && \App\Models\Mitra::where('user_id', Auth::id())->exists()) {
            return redirect()->route('mitra.dashboard')->with('info', 'Akun Anda sudah terdaftar sebagai mitra.');
        }

        return view('mitra.register', ['categories' => \App\Models\MitraCategory::orderBy('name')->get()]);
    }

    /** Simpan pendaftaran mitra: status `pending` sampai diverifikasi admin (menu Verifikasi Mitra Event). */
    public function store(Request $request)
    {
        $data = $request->validate([
            'mitra_category_id' => 'nullable|exists:mitra_categories,id',
            'nama_usaha' => 'required|string|max:150',
            'nama_pemilik' => 'required|string|max:150',
            'nik' => 'nullable|digits:16',
            'nib' => 'nullable|string|max:30',
            'no_wa' => 'required|string|max:20',
            'email' => Auth::check() ? 'nullable|email' : 'required|email|unique:users,email',
            'password' => Auth::check() ? 'nullable' : 'required|string|min:8|confirmed',
            'kecamatan' => 'required|string|max:60',
            'kelurahan' => 'nullable|string|max:60',
            'alamat' => 'required|string|max:255',
            'google_maps_url' => 'nullable|url|max:500',
            'sosial_media' => 'nullable|string|max:150',
            'dokumen' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:4096',
            'setuju_verifikasi' => 'accepted',
            'setuju_etika' => 'accepted',
        ]);

        $user = DB::transaction(function () use ($request, $data) {
            $user = Auth::user() ?? \App\Models\User::create([
                'name' => $data['nama_pemilik'],
                'email' => $data['email'],
                'password' => \Illuminate\Support\Facades\Hash::make($data['password']),
                'role' => 'mitra',
            ]);
            if (! in_array($user->role, ['mitra', 'admin'], true)) {
                $user->update(['role' => 'mitra']);
            }

            \App\Models\Mitra::create([
                'user_id' => $user->id,
                'mitra_category_id' => $data['mitra_category_id'] ?? \App\Models\MitraCategory::value('id'),
                'business_name' => $data['nama_usaha'],
                'owner_name' => $data['nama_pemilik'],
                'business_type' => 'umkm',
                'nib' => $data['nib'] ?? null,
                'kecamatan' => \Illuminate\Support\Str::of($data['kecamatan'])->replace('-', ' ')->title(),
                'address' => trim($data['alamat'] . (! empty($data['kelurahan']) ? ', Kel. ' . $data['kelurahan'] : '')),
                'phone' => $data['no_wa'],
                'whatsapp' => $data['no_wa'],
                'email' => $data['email'] ?? $user->email,
                'description' => $data['sosial_media'] ?? null,
                'cover_path' => $request->file('dokumen')?->store('mitra/dokumen', 'public'),
                'verification_status' => 'pending',
                'status' => 'inactive',
            ]);

            return $user;
        });

        if (! Auth::check()) {
            Auth::login($user);
        }

        return redirect()->route('mitra.dashboard')
            ->with('success', 'Pendaftaran mitra terkirim dan menunggu verifikasi administrator.');
    }
    public function dashboard()
    {
        $user = Auth::user();

        $mitra = Schema::hasTable('mitras')
            ? DB::table('mitras')->where('user_id', $user->id)->first()
            : null;

        if (! $mitra) {
            return redirect()->route('mitra.register')
                ->with('error', 'Silakan lengkapi pendaftaran akun Mitra terlebih dahulu.');
        }

        // 1. Deteksi apakah akun ini merupakan Mitra Event
        $typeCandidates = [
            $mitra->business_type ?? null,
            $mitra->type ?? null,
            $mitra->kategori ?? null,
            $mitra->category ?? null,
            $mitra->jenis_mitra ?? null,
            $mitra->bidang_usaha ?? null,
        ];

        $isEventMitra = collect($typeCandidates)
            ->filter()
            ->contains(fn ($val) => str_contains(strtolower((string) $val), 'event'));

        // Fallback deteksi: jika punya data di mitra_events dan tidak punya produk kuliner
        if (! $isEventMitra && Schema::hasTable('mitra_events')) {
            $hasMitraEvents = DB::table('mitra_events')->where('mitra_id', $mitra->id)->exists();
            $hasProducts    = Schema::hasTable('products')
                ? DB::table('products')->where('mitra_id', $mitra->id)->exists()
                : false;

            if ($hasMitraEvents && ! $hasProducts) {
                $isEventMitra = true;
            }
        }

        // Jika Mitra Event, muat metrik & grafik khusus Event
        if ($isEventMitra) {
            return view('mitra.dashboard', array_merge(
                ['mitra' => $mitra, 'isEventMitra' => true],
                $this->buildEventDashboardData($mitra, $user->id)
            ));
        }

        // Fallback untuk Mitra Kuliner (jika ada akun kuliner yang login)
        return view('mitra.dashboard', array_merge(
            ['mitra' => $mitra, 'isEventMitra' => false],
            $this->buildKulinerDashboardData($mitra)
        ));
    }

    /**
     * Mengumpulkan KPI, Data Chart, & Pembelian Tiket khusus Mitra Event
     */
    private function buildEventDashboardData(object $mitra, int $userId): array
    {
        $mitraEvents = Schema::hasTable('mitra_events')
            ? DB::table('mitra_events')
                ->where('mitra_id', $mitra->id)
                ->orderByDesc('created_at')
                ->get()
            : collect();

        // Cocokkan ID event pada tabel `events` (yang terhubung dengan `event_bookings`)
        $eventIds = collect();
        $publicEvents = collect();

        if (Schema::hasTable('events')) {
            $eventCols = Schema::getColumnListing('events');
            $query     = DB::table('events');

            $query->where(function ($q) use ($eventCols, $mitra, $userId, $mitraEvents) {
                $hasCondition = false;

                if (in_array('mitra_id', $eventCols)) {
                    $q->orWhere('mitra_id', $mitra->id);
                    $hasCondition = true;
                }
                if (in_array('user_id', $eventCols)) {
                    $q->orWhere('user_id', $userId);
                    $hasCondition = true;
                }

                $slugs  = $mitraEvents->pluck('slug')->filter()->values()->all();
                $titles = $mitraEvents->pluck('title')->filter()->values()->all();

                if (! empty($slugs) && in_array('slug', $eventCols)) {
                    $q->orWhereIn('slug', $slugs);
                    $hasCondition = true;
                }
                if (! empty($titles) && in_array('title', $eventCols)) {
                    $q->orWhereIn('title', $titles);
                    $hasCondition = true;
                }

                if (! $hasCondition) {
                    $q->whereRaw('1 = 0');
                }
            });

            $publicEvents = $query->get();
            $eventIds     = $publicEvents->pluck('id');
        }

        // Statistik Event
        $totalEvents   = $mitraEvents->count() > 0 ? $mitraEvents->count() : $publicEvents->count();
        $activeEvents  = $mitraEvents->count() > 0
            ? $mitraEvents->whereIn('status', ['published', 'ongoing'])->count()
            : $publicEvents->whereIn('status', ['published', 'ongoing'])->count();
        $pendingEvents = $mitraEvents->where('verification_status', 'pending')->count();

        // Statistik Pembelian & Tiket Terjual
        $totalPurchases  = 0;
        $todayPurchases  = 0;
        $pendingBookings = 0;
        $totalTickets    = 0;
        $totalRevenue    = 0;
        $monthRevenue    = 0;
        $recentBookings  = collect();

        // Array Chart 7 Hari Terakhir
        $chartLabels  = [];
        $chartTickets = [];
        $chartRevenue = [];
        $daysMap      = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $key  = $date->format('Y-m-d');
            $daysMap[$key] = [
                'label'   => $date->translatedFormat('d M'),
                'tickets' => 0,
                'revenue' => 0,
            ];
        }

        // Array Chart Perbandingan Tiket per Event
        $eventChartLabels    = [];
        $eventChartSold      = [];
        $eventChartRemaining = [];

        if ($eventIds->isNotEmpty() && Schema::hasTable('event_bookings')) {
            $paidBookings = DB::table('event_bookings')
                ->whereIn('event_id', $eventIds)
                ->where('payment_status', 'paid')
                ->get();

            $paidBookingIds  = $paidBookings->pluck('id');
            $totalPurchases  = $paidBookings->count();
            $todayPurchases  = $paidBookings->filter(fn ($b) => Carbon::parse($b->paid_at ?? $b->created_at)->isToday())->count();
            $totalRevenue    = (float) $paidBookings->sum('total_amount');
            $monthRevenue    = (float) $paidBookings->filter(function ($b) {
                $dt = Carbon::parse($b->paid_at ?? $b->created_at);
                return $dt->month === now()->month && $dt->year === now()->year;
            })->sum('total_amount');

            $pendingBookings = DB::table('event_bookings')
                ->whereIn('event_id', $eventIds)
                ->where('payment_status', 'pending')
                ->count();

            // Hitung total tiket terjual & per booking
            $ticketsByBooking = collect();
            $ticketsByEvent   = collect();

            if ($paidBookingIds->isNotEmpty() && Schema::hasTable('event_ticket_items')) {
                $itemCols = Schema::getColumnListing('event_ticket_items');
                $fkCol    = in_array('booking_id', $itemCols) ? 'booking_id' : 'event_booking_id';
                $qtyExpr  = in_array('quantity', $itemCols) ? 'SUM(COALESCE(quantity, 1))' : 'COUNT(*)';

                $ticketRows = DB::table('event_ticket_items')
                    ->whereIn($fkCol, $paidBookingIds)
                    ->select($fkCol . ' as b_id', DB::raw($qtyExpr . ' as qty_total'))
                    ->groupBy($fkCol)
                    ->get();

                $ticketsByBooking = $ticketRows->pluck('qty_total', 'b_id');
                $totalTickets     = (int) $ticketsByBooking->sum();
            }

            // Isi data tren 7 hari terakhir
            foreach ($paidBookings as $booking) {
                $dateKey = Carbon::parse($booking->paid_at ?? $booking->created_at)->format('Y-m-d');
                $qty     = (int) ($ticketsByBooking[$booking->id] ?? 1);

                if (isset($daysMap[$dateKey])) {
                    $daysMap[$dateKey]['tickets'] += $qty;
                    $daysMap[$dateKey]['revenue'] += (float) $booking->total_amount;
                }

                $evId = $booking->event_id;
                $ticketsByEvent[$evId] = ($ticketsByEvent[$evId] ?? 0) + $qty;
            }

            // Daftar 8 pembelian terbaru (semua status agar mitra bisa pantau pending & paid)
            $eventTitleMap  = $publicEvents->pluck('title', 'id');
            $recentBookings = DB::table('event_bookings')
                ->whereIn('event_id', $eventIds)
                ->orderByDesc('created_at')
                ->limit(8)
                ->get()
                ->map(function ($row) use ($eventTitleMap, $ticketsByBooking) {
                    $row->event_title  = $eventTitleMap[$row->event_id] ?? 'Event';
                    $row->ticket_count = (int) ($ticketsByBooking[$row->id] ?? 1);
                    return $row;
                });

            // Data Chart Perbandingan Kuota & Penjualan per Event (maks 6 event)
            foreach ($publicEvents->take(6) as $ev) {
                $sold  = (int) ($ticketsByEvent[$ev->id] ?? 0);
                $quota = (int) ($ev->quota ?? $ev->capacity ?? 0);

                // Jika kuota ada di event_ticket_types
                if ($quota <= 0 && Schema::hasTable('event_ticket_types')) {
                    $quota = (int) DB::table('event_ticket_types')
                        ->where('event_id', $ev->id)
                        ->sum('quota');
                }

                $eventChartLabels[]    = \Illuminate\Support\Str::limit($ev->title, 22);
                $eventChartSold[]      = $sold;
                $eventChartRemaining[] = max(0, $quota - $sold);
            }
        }

        foreach ($daysMap as $day) {
            $chartLabels[]  = $day['label'];
            $chartTickets[] = $day['tickets'];
            $chartRevenue[] = $day['revenue'];
        }

        // Ulasan pengunjung untuk Event milik Mitra
        $latestReviews = collect();
        $avgRating     = 0.0;
        $totalReviews  = 0;

        if ($eventIds->isNotEmpty() && Schema::hasTable('ulasans')) {
            $reviewsQuery = DB::table('ulasans')
                ->leftJoin('users', 'ulasans.user_id', '=', 'users.id')
                ->whereIn('ulasans.ulasanable_type', ['App\\Models\\Event', 'event'])
                ->whereIn('ulasans.ulasanable_id', $eventIds)
                ->where('ulasans.status', 'terbit');

            $totalReviews  = (clone $reviewsQuery)->count();
            $avgRating     = $totalReviews > 0 ? round((float) (clone $reviewsQuery)->avg('ulasans.rating'), 1) : 0.0;
            $latestReviews = $reviewsQuery
                ->select('ulasans.*', DB::raw("COALESCE(users.name, 'Pengunjung') as reviewer_name"))
                ->orderByDesc('ulasans.created_at')
                ->limit(4)
                ->get();
        }

        return [
            'totalEvents'         => $totalEvents,
            'activeEvents'        => $activeEvents,
            'pendingEvents'       => $pendingEvents,
            'totalPurchases'      => $totalPurchases,
            'todayPurchases'      => $todayPurchases,
            'pendingBookings'     => $pendingBookings,
            'totalTickets'        => $totalTickets,
            'totalRevenue'        => $totalRevenue,
            'monthRevenue'        => $monthRevenue,
            'recentBookings'      => $recentBookings,
            'myEvents'            => $mitraEvents->count() > 0 ? $mitraEvents->take(5) : $publicEvents->take(5),
            'chartLabels'         => $chartLabels,
            'chartTickets'        => $chartTickets,
            'chartRevenue'        => $chartRevenue,
            'eventChartLabels'    => $eventChartLabels,
            'eventChartSold'      => $eventChartSold,
            'eventChartRemaining' => $eventChartRemaining,
            'avgRating'           => $avgRating,
            'totalReviews'        => $totalReviews,
            'latestReviews'       => $latestReviews,
        ];
    }

    /**
     * Fallback data jika akun adalah Mitra Kuliner
     */
    private function buildKulinerDashboardData(object $mitra): array
    {
        return [
            'todayOrders'       => 0,
            'pendingOrders'     => 0,
            'monthOmzet'        => 0,
            'availableProducts' => 0,
            'lowStock'          => 0,
            'avgRating'         => 0,
            'totalReviews'      => 0,
            'pendingList'       => collect(),
            'stockItems'        => collect(),
            'latestReviews'     => collect(),
        ];
    }
}
