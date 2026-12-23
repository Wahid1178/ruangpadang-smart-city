<?php

namespace App\Http\Controllers\Mitra;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Mitra;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class ReviewController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        [$mitraId, $eventMap, $productIds] = $this->resolveMitraContext($user);

        $allReviews = $this->collectMitraAndEventReviews($mitraId, $eventMap, $productIds);

        // Statistik agregat sebelum filter
        $totalReviews     = $allReviews->count();
        $avgRating        = $totalReviews > 0 ? round((float) $allReviews->avg('rating'), 1) : 0.0;
        $unrepliedCount   = $allReviews->filter(fn ($r) => blank($r->reply))->count();
        $eventReviewCount = $allReviews->where('source_type', 'event')->count();

        $ratingBreakdown = [];
        for ($star = 5; $star >= 1; $star--) {
            $count = $allReviews->filter(fn ($r) => (int) round((float) $r->rating) === $star)->count();
            $ratingBreakdown[$star] = [
                'count'   => $count,
                'percent' => $totalReviews > 0 ? (int) round(($count / $totalReviews) * 100) : 0,
            ];
        }

        // Filter query string
        $search  = trim((string) $request->input('q', ''));
        $filter  = (string) $request->input('filter', 'all');
        $rating  = $request->filled('rating') ? (int) $request->input('rating') : null;
        $eventId = $request->filled('event_id') ? (int) $request->input('event_id') : null;

        $filtered = $allReviews->filter(function ($r) use ($search, $filter, $rating, $eventId) {
            if ($filter === 'unreplied' && filled($r->reply)) {
                return false;
            }
            if ($filter === 'event' && $r->source_type !== 'event') {
                return false;
            }
            if ($rating !== null && (int) round((float) $r->rating) !== $rating) {
                return false;
            }
            if ($eventId !== null && (int) ($r->event_id ?? 0) !== $eventId) {
                return false;
            }
            if ($search !== '') {
                $needle = mb_strtolower($search);
                $haystack = mb_strtolower(
                    ($r->title ?? '') . ' ' .
                    ($r->comment ?? '') . ' ' .
                    ($r->user?->name ?? '') . ' ' .
                    ($r->event_title ?? '') . ' ' .
                    ($r->ticket_code ?? '')
                );
                if (! str_contains($haystack, $needle)) {
                    return false;
                }
            }

            return true;
        })->values();

        // Paginasi manual
        $perPage     = 10;
        $currentPage = LengthAwarePaginator::resolveCurrentPage();
        $reviews     = new LengthAwarePaginator(
            $filtered->forPage($currentPage, $perPage)->values(),
            $filtered->count(),
            $perPage,
            $currentPage,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        $mitraEvents = collect($eventMap)
            ->map(fn ($title, $id) => (object) ['id' => $id, 'title' => $title])
            ->values();

        return view('mitra.ulasan.index', compact(
            'reviews',
            'totalReviews',
            'avgRating',
            'unrepliedCount',
            'eventReviewCount',
            'ratingBreakdown',
            'search',
            'filter',
            'rating',
            'eventId',
            'mitraEvents'
        ));
    }

    public function reply(Request $request, int $review)
    {
        $validated = $request->validate([
            'reply'        => ['required', 'string', 'max:2000'],
            'source_table' => ['nullable', 'string'],
        ]);

        $user = Auth::user();
        [$mitraId, $eventMap, $productIds] = $this->resolveMitraContext($user);
        $eventIds = array_keys($eventMap);

        $allowedTables  = ['ulasans', 'reviews', 'mitra_reviews', 'event_reviews'];
        $preferredTable = in_array($validated['source_table'] ?? '', $allowedTables, true)
            ? $validated['source_table']
            : null;

        $candidateTables = $preferredTable ? [$preferredTable] : $allowedTables;

        foreach ($candidateTables as $table) {
            if (! Schema::hasTable($table)) {
                continue;
            }

            $row = DB::table($table)->where('id', $review)->first();
            if (! $row || ! $this->belongsToMitra($row, $mitraId, $eventIds, $productIds)) {
                continue;
            }

            $cols   = Schema::getColumnListing($table);
            $update = [];

            foreach (['reply', 'balasan', 'tanggapan'] as $replyCol) {
                if (in_array($replyCol, $cols, true)) {
                    $update[$replyCol] = $validated['reply'];
                    break;
                }
            }

            if (empty($update)) {
                return back()->with('error', "Tabel {$table} belum memiliki kolom balasan (reply). Jalankan migration penambahan kolom reply terlebih dahulu.");
            }

            foreach (['replied_at', 'dibalas_at', 'updated_at'] as $tsCol) {
                if (in_array($tsCol, $cols, true)) {
                    $update[$tsCol] = now();
                }
            }

            DB::table($table)->where('id', $review)->update($update);

            return back()->with('success', 'Balasan resmi berhasil dikirim.');
        }

        abort(404, 'Ulasan tidak ditemukan atau bukan milik mitra ini.');
    }

    /**
     * Mengambil ID Mitra, daftar Event milik Mitra [event_id => title], dan ID Produk milik Mitra.
     */
    private function resolveMitraContext($user): array
    {
        $mitraId        = null;
        $candidateNames = [];

        if (! empty($user->name)) {
            $candidateNames[] = mb_strtolower(trim((string) $user->name));
        }

        if (Schema::hasTable('mitras')) {
            $mitraCols = Schema::getColumnListing('mitras');
            $q = DB::table('mitras');

            if (in_array('deleted_at', $mitraCols, true)) {
                $q->whereNull('deleted_at');
            }

            $q->where(function ($sub) use ($mitraCols, $user) {
                if (in_array('user_id', $mitraCols, true)) {
                    $sub->orWhere('user_id', $user->id);
                }
                if (in_array('email', $mitraCols, true) && ! empty($user->email)) {
                    $sub->orWhere('email', $user->email);
                }
            });

            $mitraRow = $q->first();
            if ($mitraRow) {
                $mitraId = (int) $mitraRow->id;

                foreach ([
                    'business_name',
                    'nama_usaha',
                    'nama_bisnis',
                    'nama_mitra',
                    'organizer_name',
                    'nama_toko',
                    'nama',
                    'name',
                ] as $nameCol) {
                    if (! empty($mitraRow->{$nameCol})) {
                        $candidateNames[] = mb_strtolower(trim((string) $mitraRow->{$nameCol}));
                    }
                }
            }
        }

        $candidateNames = array_values(array_unique(array_filter($candidateNames)));

        $slugsFromMitra  = [];
        $titleDatePairs  = [];

        if (Schema::hasTable('mitra_events')) {
            $mCols = Schema::getColumnListing('mitra_events');
            $mq    = DB::table('mitra_events');

            if (in_array('deleted_at', $mCols, true)) {
                $mq->whereNull('deleted_at');
            }

            $mq->where(function ($sub) use ($mCols, $mitraId, $user) {
                if ($mitraId && in_array('mitra_id', $mCols, true)) {
                    $sub->orWhere('mitra_id', $mitraId);
                } elseif (in_array('user_id', $mCols, true)) {
                    $sub->orWhere('user_id', $user->id);
                } else {
                    $sub->whereRaw('1 = 0');
                }
            });

            foreach ($mq->get(['slug', 'title', 'start_date']) as $me) {
                if (! empty($me->slug)) {
                    $slugsFromMitra[] = $me->slug;
                }
                if (! empty($me->title)) {
                    $titleDatePairs[] = [
                        'title'      => $me->title,
                        'start_date' => $me->start_date,
                    ];
                }
            }
        }

        $eventMap = [];

        if (Schema::hasTable('events')) {
            $eQuery = DB::table('events');

            $eQuery->where(function ($sub) use ($slugsFromMitra, $titleDatePairs, $candidateNames) {
                $hasCondition = false;

                if (! empty($slugsFromMitra)) {
                    $sub->orWhereIn('slug', $slugsFromMitra);
                    $hasCondition = true;
                }

                if (! empty($titleDatePairs)) {
                    foreach ($titleDatePairs as $pair) {
                        $sub->orWhere(function ($td) use ($pair) {
                            $td->where('title', $pair['title']);
                            if (! empty($pair['start_date'])) {
                                $td->whereDate('start_date', $pair['start_date']);
                            }
                        });
                    }
                    $hasCondition = true;
                }

                if (! empty($candidateNames)) {
                    $sub->orWhere(function ($org) use ($candidateNames) {
                        foreach ($candidateNames as $name) {
                            $org->orWhereRaw('LOWER(TRIM(organizer_name)) = ?', [$name]);
                        }
                    });
                    $hasCondition = true;
                }

                if (! $hasCondition) {
                    $sub->whereRaw('1 = 0');
                }
            });

            foreach ($eQuery->get(['id', 'title']) as $ev) {
                $eventMap[(int) $ev->id] = $ev->title;
            }
        }

        $productIds = [];
        if ($mitraId && Schema::hasTable('products') && Schema::hasColumn('products', 'mitra_id')) {
            $productIds = DB::table('products')
                ->where('mitra_id', $mitraId)
                ->pluck('id')
                ->map(fn ($id) => (int) $id)
                ->all();
        }

        return [$mitraId, $eventMap, $productIds];
    }

    private function collectMitraAndEventReviews(?int $mitraId, array $eventMap, array $productIds)
    {
        $eventIds = array_keys($eventMap);
        $items    = collect();

        $tables = ['ulasans', 'reviews', 'mitra_reviews', 'event_reviews'];

        foreach ($tables as $table) {
            if (! Schema::hasTable($table)) {
                continue;
            }

            $cols  = Schema::getColumnListing($table);
            $query = DB::table($table);

            if (in_array('deleted_at', $cols, true)) {
                $query->whereNull('deleted_at');
            }

            $query->where(function ($sub) use ($cols, $mitraId, $eventIds, $productIds) {
                $matched = false;

                if ($mitraId && in_array('mitra_id', $cols, true)) {
                    $sub->orWhere('mitra_id', $mitraId);
                    $matched = true;
                }

                if (! empty($productIds) && in_array('product_id', $cols, true)) {
                    $sub->orWhereIn('product_id', $productIds);
                    $matched = true;
                }

                if (! empty($eventIds) && in_array('event_id', $cols, true)) {
                    $sub->orWhereIn('event_id', $eventIds);
                    $matched = true;
                }

                // Polimorfik: ulasanable_type = App\Models\Event & ulasanable_id IN $eventIds
                foreach ([
                    ['ulasanable_type', 'ulasanable_id'],
                    ['reviewable_type', 'reviewable_id'],
                    ['model_type', 'model_id'],
                ] as [$typeCol, $idCol]) {
                    if (! empty($eventIds) && in_array($typeCol, $cols, true) && in_array($idCol, $cols, true)) {
                        $sub->orWhere(function ($poly) use ($typeCol, $idCol, $eventIds) {
                            $poly->whereIn($idCol, $eventIds)
                                ->where(function ($t) use ($typeCol) {
                                    $t->where($typeCol, Event::class)
                                      ->orWhere($typeCol, 'event')
                                      ->orWhere($typeCol, 'like', '%Event%');
                                });
                        });
                        $matched = true;
                    }

                    if ($mitraId && in_array($typeCol, $cols, true) && in_array($idCol, $cols, true)) {
                        $sub->orWhere(function ($poly) use ($typeCol, $idCol, $mitraId) {
                            $poly->where($idCol, $mitraId)
                                ->where(function ($t) use ($typeCol) {
                                    $t->where($typeCol, Mitra::class)
                                      ->orWhere($typeCol, 'mitra')
                                      ->orWhere($typeCol, 'like', '%Mitra%');
                                });
                        });
                        $matched = true;
                    }
                }

                if (! $matched) {
                    $sub->whereRaw('1 = 0');
                }
            });

            // Untuk tabel ulasans, kecualikan ulasan yang ditolak jika kolom status ada
            if ($table === 'ulasans' && in_array('status', $cols, true)) {
                $query->where(function ($q) {
                    $q->whereNull('status')
                      ->orWhereIn('status', ['terbit', 'published', 'approved', 'disetujui']);
                });
            }

            $rows = $query->get();
            if ($rows->isEmpty()) {
                continue;
            }

            $userIds = $rows->pluck('user_id')->filter()->unique()->all();
            $users   = (! empty($userIds) && Schema::hasTable('users'))
                ? DB::table('users')->whereIn('id', $userIds)->pluck('name', 'id')
                : collect();

            foreach ($rows as $row) {
                $resolvedEventId = $this->extractEventId($row);
                $isEvent = $resolvedEventId !== null && isset($eventMap[$resolvedEventId]);

                $rawPhotos = $row->photos ?? $row->foto ?? $row->photo ?? null;
                if (is_string($rawPhotos)) {
                    $decoded   = json_decode($rawPhotos, true);
                    $rawPhotos = is_array($decoded) ? $decoded : ($rawPhotos !== '' ? [$rawPhotos] : []);
                } elseif (! is_array($rawPhotos)) {
                    $rawPhotos = [];
                }

                // Prioritaskan reviewer_name dari tiket event, lalu nama akun user
                $userName = $row->reviewer_name
                    ?? ((! empty($row->user_id) && isset($users[$row->user_id])) ? $users[$row->user_id] : null)
                    ?? $row->nama_pengunjung
                    ?? 'Peserta Event';

                $items->push((object) [
                    'id'           => $row->id,
                    'source_table' => $table,
                    'unique_key'   => $table . '-' . $row->id,
                    'source_type'  => $isEvent ? 'event' : 'mitra',
                    'event_id'     => $isEvent ? $resolvedEventId : null,
                    'event_title'  => $isEvent ? ($eventMap[$resolvedEventId] ?? 'Event') : null,
                    'ticket_code'  => $row->ticket_code ?? null,
                    'title'        => $row->judul ?? null,
                    'user_id'      => $row->user_id ?? null,
                    'user'         => (object) ['name' => $userName],
                    'rating'       => (float) ($row->rating ?? 0),
                    'comment'      => $row->isi ?? $row->comment ?? $row->komentar ?? $row->review ?? $row->content ?? '-',
                    'photos'       => $rawPhotos,
                    'reply'        => $row->reply ?? $row->balasan ?? $row->tanggapan ?? null,
                    'replied_at'   => $row->replied_at ?? $row->dibalas_at ?? null,
                    'created_at'   => $row->created_at ?? now()->toDateTimeString(),
                ]);
            }
        }

        return $items
            ->unique(fn ($item) => $item->source_table . ':' . $item->id)
            ->sortByDesc('created_at')
            ->values();
    }

    private function extractEventId(object $row): ?int
    {
        if (! empty($row->event_id)) {
            return (int) $row->event_id;
        }

        foreach ([
            ['ulasanable_type', 'ulasanable_id'],
            ['reviewable_type', 'reviewable_id'],
            ['model_type', 'model_id'],
        ] as [$typeCol, $idCol]) {
            if (! empty($row->{$typeCol}) && ! empty($row->{$idCol})) {
                $typeVal = (string) $row->{$typeCol};
                if ($typeVal === Event::class || Str::contains(strtolower($typeVal), 'event')) {
                    return (int) $row->{$idCol};
                }
            }
        }

        return null;
    }

    private function belongsToMitra(object $row, ?int $mitraId, array $eventIds, array $productIds): bool
    {
        if ($mitraId && isset($row->mitra_id) && (int) $row->mitra_id === $mitraId) {
            return true;
        }
        if (isset($row->product_id) && in_array((int) $row->product_id, $productIds, true)) {
            return true;
        }
        $evId = $this->extractEventId($row);
        if ($evId !== null && in_array($evId, $eventIds, true)) {
            return true;
        }

        return false;
    }
}
