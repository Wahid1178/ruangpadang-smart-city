<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class TicketCheckInController extends Controller
{
    public function adminIndex(Request $request)
    {
        $selectedEventId = $request->integer('event_id') ?: null;
        $events          = $this->getAllEventsForSelect();
        $recentCheckIns  = $this->getRecentCheckIns($selectedEventId ? [$selectedEventId] : null, 12);

        return view('admin.checkin.index', [
            'events'          => $events,
            'selectedEventId' => $selectedEventId,
            'recentCheckIns'  => $recentCheckIns,
            'lookupUrl'       => route('admin.checkin.lookup'),
            'confirmUrl'      => route('admin.checkin.confirm'),
        ]);
    }

    public function adminLookup(Request $request)
    {
        $rawCode = (string) ($request->input('code') ?? $request->input('ticket_code') ?? '');
        if (trim($rawCode) === '') {
            return response()->json([
                'status'  => 'not_found',
                'message' => 'Kode e-tiket wajib diisi.',
            ], 422);
        }

        $code            = $this->normalizeTicketCode($rawCode);
        $eventId         = $request->integer('event_id') ?: null;
        $autoCheckIn     = $request->boolean('auto_checkin');
        $scannerLat      = is_numeric($request->input('scanner_lat')) ? (float) $request->input('scanner_lat') : null;
        $scannerLng      = is_numeric($request->input('scanner_lng')) ? (float) $request->input('scanner_lng') : null;
        // Dikomentari sementara karena pengujian dilakukan di luar Padang (bukan radius 500m):
        // $enforceGeofence = $request->boolean('enforce_geofence', true);
        $enforceGeofence = false;
        $visitorOrigin   = $this->sanitizeOrigin($request->input('visitor_origin'));

        if ($autoCheckIn) {
            return response()->json(
                $this->performCheckInByCode($code, null, $eventId, $request->user()?->id, 'admin', $scannerLat, $scannerLng, $enforceGeofence, $visitorOrigin)
            );
        }

        return response()->json(
            $this->inspectTicketByCode($code, null, $eventId, $scannerLat, $scannerLng, $enforceGeofence, $visitorOrigin)
        );
    }

    public function adminConfirm(Request $request)
    {
        $ticketId        = $request->integer('ticket_id') ?: null;
        $rawCode         = (string) ($request->input('code') ?? $request->input('ticket_code') ?? '');
        $eventId         = $request->integer('event_id') ?: null;
        $scannerLat      = is_numeric($request->input('scanner_lat')) ? (float) $request->input('scanner_lat') : null;
        $scannerLng      = is_numeric($request->input('scanner_lng')) ? (float) $request->input('scanner_lng') : null;
        // Dikomentari sementara karena pengujian dilakukan di luar Padang (bukan radius 500m):
        // $enforceGeofence = $request->boolean('enforce_geofence', true);
        $enforceGeofence = false;
        $visitorOrigin   = $this->sanitizeOrigin($request->input('visitor_origin'));

        if ($ticketId) {
            return response()->json(
                $this->performCheckInById($ticketId, null, $eventId, $request->user()?->id, 'admin', $scannerLat, $scannerLng, $enforceGeofence, $visitorOrigin)
            );
        }

        return response()->json(
            $this->performCheckInByCode($this->normalizeTicketCode($rawCode), null, $eventId, $request->user()?->id, 'admin', $scannerLat, $scannerLng, $enforceGeofence, $visitorOrigin)
        );
    }

    public function mitraIndex(Request $request)
    {
        $mitra = $this->resolveCurrentMitra($request);

        if (! $mitra) {
            abort(403, 'Akun Anda belum terhubung dengan profil Mitra.');
        }

        $mitraEvents    = $this->getMitraEvents($mitra->id);
        $publicEvents   = $this->resolvePublicEventsForMitra($mitraEvents);
        $allowedEventId = $publicEvents->pluck('id')->all();

        $selectedEventId = $request->integer('event_id') ?: null;
        if ($selectedEventId && ! in_array($selectedEventId, $allowedEventId, true)) {
            $selectedEventId = null;
        }

        $targetIds      = $selectedEventId ? [$selectedEventId] : $allowedEventId;
        $recentCheckIns = $this->getRecentCheckIns($targetIds, 12);

        return view('mitra.checkin.index', [
            'mitra'           => $mitra,
            'events'          => $publicEvents,
            'selectedEventId' => $selectedEventId,
            'recentCheckIns'  => $recentCheckIns,
            'lookupUrl'       => route('mitra.checkin.lookup'),
            'confirmUrl'      => route('mitra.checkin.confirm'),
        ]);
    }

    public function mitraLookup(Request $request)
    {
        $mitra = $this->resolveCurrentMitra($request);
        if (! $mitra) {
            return response()->json([
                'status'  => 'forbidden',
                'message' => 'Profil Mitra tidak ditemukan.',
            ], 403);
        }

        $rawCode = (string) ($request->input('code') ?? $request->input('ticket_code') ?? '');
        if (trim($rawCode) === '') {
            return response()->json([
                'status'  => 'not_found',
                'message' => 'Kode e-tiket wajib diisi.',
            ], 422);
        }

        $mitraEvents     = $this->getMitraEvents($mitra->id);
        $publicEvents    = $this->resolvePublicEventsForMitra($mitraEvents);
        $allowedEventId  = $publicEvents->pluck('id')->all();

        $code            = $this->normalizeTicketCode($rawCode);
        $eventId         = $request->integer('event_id') ?: null;
        $autoCheckIn     = $request->boolean('auto_checkin');
        $scannerLat      = is_numeric($request->input('scanner_lat')) ? (float) $request->input('scanner_lat') : null;
        $scannerLng      = is_numeric($request->input('scanner_lng')) ? (float) $request->input('scanner_lng') : null;
        // Dikomentari sementara karena pengujian dilakukan di luar Padang (bukan radius 500m):
        // $enforceGeofence = $request->boolean('enforce_geofence', true);
        $enforceGeofence = false;
        $visitorOrigin   = $this->sanitizeOrigin($request->input('visitor_origin'));

        if ($autoCheckIn) {
            return response()->json(
                $this->performCheckInByCode($code, $allowedEventId, $eventId, $request->user()?->id, 'mitra', $scannerLat, $scannerLng, $enforceGeofence, $visitorOrigin)
            );
        }

        return response()->json(
            $this->inspectTicketByCode($code, $allowedEventId, $eventId, $scannerLat, $scannerLng, $enforceGeofence, $visitorOrigin)
        );
    }

    public function mitraConfirm(Request $request)
    {
        $mitra = $this->resolveCurrentMitra($request);
        if (! $mitra) {
            return response()->json([
                'status'  => 'forbidden',
                'message' => 'Profil Mitra tidak ditemukan.',
            ], 403);
        }

        $mitraEvents     = $this->getMitraEvents($mitra->id);
        $publicEvents    = $this->resolvePublicEventsForMitra($mitraEvents);
        $allowedEventId  = $publicEvents->pluck('id')->all();

        $ticketId        = $request->integer('ticket_id') ?: null;
        $rawCode         = (string) ($request->input('code') ?? $request->input('ticket_code') ?? '');
        $eventId         = $request->integer('event_id') ?: null;
        $scannerLat      = is_numeric($request->input('scanner_lat')) ? (float) $request->input('scanner_lat') : null;
        $scannerLng      = is_numeric($request->input('scanner_lng')) ? (float) $request->input('scanner_lng') : null;
        // Dikomentari sementara karena pengujian dilakukan di luar Padang (bukan radius 500m):
        // $enforceGeofence = $request->boolean('enforce_geofence', true);
        $enforceGeofence = false;
        $visitorOrigin   = $this->sanitizeOrigin($request->input('visitor_origin'));

        if ($ticketId) {
            return response()->json(
                $this->performCheckInById($ticketId, $allowedEventId, $eventId, $request->user()?->id, 'mitra', $scannerLat, $scannerLng, $enforceGeofence, $visitorOrigin)
            );
        }

        return response()->json(
            $this->performCheckInByCode($this->normalizeTicketCode($rawCode), $allowedEventId, $eventId, $request->user()?->id, 'mitra', $scannerLat, $scannerLng, $enforceGeofence, $visitorOrigin)
        );
    }

    private function sanitizeOrigin($raw): ?string
    {
        if (! is_string($raw)) {
            return null;
        }
        $clean = trim(strip_tags($raw));
        return $clean !== '' ? Str::limit($clean, 100, '') : null;
    }

    private function normalizeTicketCode(string $raw): string
    {
        $value = trim($raw);

        if (Str::startsWith($value, '{') && Str::endsWith($value, '}')) {
            $decoded = json_decode($value, true);
            if (is_array($decoded)) {
                foreach (['ticket_code', 'booking_code', 'code', 'id', 'ticket_id'] as $key) {
                    if (! empty($decoded[$key]) && is_string($decoded[$key])) {
                        $value = trim($decoded[$key]);
                        break;
                    }
                }
            }
        }

        if (preg_match('/(?:ticket|tiket|booking|code)[=\/:]([A-Za-z0-9\-_]+)/i', $value, $matches)) {
            $value = $matches[1];
        }

        return strtoupper($value);
    }

    private function queryBaseTicket()
    {
        $itemCols     = Schema::getColumnListing('event_ticket_items');
        $fkCol        = in_array('booking_id', $itemCols, true) ? 'booking_id' : 'event_booking_id';
        $eventCols    = Schema::hasTable('events') ? Schema::getColumnListing('events') : [];
        $locationCol  = $this->detectEventLocationColumn($eventCols);
        $locationExpr = $locationCol ? "events.{$locationCol} as event_location" : DB::raw("'' as event_location");
        $latExpr      = in_array('latitude', $eventCols, true) ? 'events.latitude as event_latitude' : DB::raw('NULL as event_latitude');
        $lngExpr      = in_array('longitude', $eventCols, true) ? 'events.longitude as event_longitude' : DB::raw('NULL as event_longitude');

        return DB::table('event_ticket_items')
            ->join('event_bookings', "event_ticket_items.{$fkCol}", '=', 'event_bookings.id')
            ->leftJoin('events', 'event_bookings.event_id', '=', 'events.id')
            ->leftJoin('event_ticket_types', 'event_ticket_items.ticket_type_id', '=', 'event_ticket_types.id')
            ->select(
                'event_ticket_items.*',
                'event_bookings.booking_code',
                'event_bookings.event_id',
                'event_bookings.customer_name',
                'event_bookings.customer_email',
                'event_bookings.customer_phone',
                'event_bookings.payment_status',
                'event_bookings.total_amount',
                'events.title as event_title',
                $locationExpr,
                $latExpr,
                $lngExpr,
                'event_ticket_types.name as ticket_type_name',
                'event_ticket_types.price as ticket_price'
            );
    }

    private function inspectTicketByCode(
        string $ticketCode,
        ?array $allowedEventIds,
        ?int $filterEventId,
        ?float $scannerLat = null,
        ?float $scannerLng = null,
        bool $enforceGeofence = false,
        ?string $visitorOrigin = null
    ): array {
        if (! Schema::hasTable('event_ticket_items') || ! Schema::hasTable('event_bookings')) {
            return [
                'status'  => 'not_found',
                'message' => 'Tabel event_ticket_items atau event_bookings belum tersedia.',
            ];
        }

        // 1. Cari berdasarkan kode item e-tiket (misalnya TKT-4LQOVBZ9)
        $ticket = $this->queryBaseTicket()
            ->whereRaw('UPPER(event_ticket_items.ticket_code) = ?', [$ticketCode])
            ->first();

        // 2. Jika tidak ketemu, cek apakah input merupakan kode booking (misalnya RP-261201-BQUKZR)
        if (! $ticket) {
            $bookingTickets = $this->queryBaseTicket()
                ->whereRaw('UPPER(event_bookings.booking_code) = ?', [$ticketCode])
                ->orderBy('event_ticket_items.id')
                ->get();

            if ($bookingTickets->isNotEmpty()) {
                $ticket = $bookingTickets->first(function ($item) {
                    return ($item->check_in_status ?? 'not_used') === 'not_used';
                }) ?? $bookingTickets->first();
            }
        }

        return $this->evaluateTicketObject($ticket, $ticketCode, $allowedEventIds, $filterEventId, $scannerLat, $scannerLng, $enforceGeofence, $visitorOrigin);
    }

    private function evaluateTicketObject(
        ?object $ticket,
        string $fallbackCode,
        ?array $allowedEventIds,
        ?int $filterEventId,
        ?float $scannerLat,
        ?float $scannerLng,
        bool $enforceGeofence,
        ?string $visitorOrigin
    ): array {
        if (! $ticket) {
            return [
                'status'  => 'not_found',
                'message' => "E-Tiket dengan kode {$fallbackCode} tidak ditemukan.",
            ];
        }

        $geo = $this->evaluateGeofence($ticket, $scannerLat, $scannerLng);

        if (is_array($allowedEventIds) && ! in_array((int) $ticket->event_id, $allowedEventIds, true)) {
            return [
                'status'  => 'forbidden',
                'message' => 'E-Tiket ini bukan milik event yang dikelola oleh akun Mitra Anda.',
                'ticket'  => $this->formatTicketPayload($ticket, $geo, $visitorOrigin),
            ];
        }

        if ($filterEventId && (int) $ticket->event_id !== $filterEventId) {
            return [
                'status'  => 'wrong_event',
                'message' => "E-Tiket terdaftar untuk event \"{$ticket->event_title}\", bukan filter event yang sedang dipilih.",
                'ticket'  => $this->formatTicketPayload($ticket, $geo, $visitorOrigin),
            ];
        }

        if (($ticket->payment_status ?? '') !== 'paid') {
            return [
                'status'  => 'unpaid',
                'message' => 'Pembayaran booking belum lunas (Status: ' . strtoupper((string) $ticket->payment_status) . ').',
                'ticket'  => $this->formatTicketPayload($ticket, $geo, $visitorOrigin),
            ];
        }

        if (($ticket->check_in_status ?? 'not_used') === 'checked_in') {
            $checkedTime = ! empty($ticket->checked_in_at)
                ? \Carbon\Carbon::parse($ticket->checked_in_at)->translatedFormat('d M Y H:i:s')
                : 'sebelumnya';

            return [
                'status'  => 'already_used',
                'message' => "E-Tiket sudah digunakan / check-in pada {$checkedTime}.",
                'ticket'  => $this->formatTicketPayload($ticket, $geo, $visitorOrigin),
            ];
        }

        // Dikomentari sementara untuk pengujian di luar Padang (radius 500m):
        // if ($enforceGeofence && $geo['distance_meters'] !== null && $geo['distance_meters'] > 500) {
        //     return [
        //         'status'  => 'out_of_geofence',
        //         'message' => "Perangkat berada {$geo['distance_meters']} meter dari lokasi event (batas maksimal geofencing gate adalah 500 meter).",
        //         'ticket'  => $this->formatTicketPayload($ticket, $geo, $visitorOrigin),
        //     ];
        // }

        return [
            'status'  => 'valid',
            'message' => 'E-Tiket valid dan siap dilakukan check-in masuk.',
            'ticket'  => $this->formatTicketPayload($ticket, $geo, $visitorOrigin),
        ];
    }

    private function performCheckInByCode(
        string $ticketCode,
        ?array $allowedEventIds,
        ?int $filterEventId,
        ?int $actorId,
        string $actorRole,
        ?float $scannerLat,
        ?float $scannerLng,
        bool $enforceGeofence,
        ?string $visitorOrigin
    ): array {
        return DB::transaction(function () use ($ticketCode, $allowedEventIds, $filterEventId, $actorId, $actorRole, $scannerLat, $scannerLng, $enforceGeofence, $visitorOrigin) {
            $inspection = $this->inspectTicketByCode($ticketCode, $allowedEventIds, $filterEventId, $scannerLat, $scannerLng, $enforceGeofence, $visitorOrigin);
            if (($inspection['status'] ?? '') !== 'valid') {
                return $inspection;
            }

            $ticketId = (int) ($inspection['ticket']['id'] ?? 0);
            return $this->finalizeTicketUpdate($ticketId, $inspection['ticket'], $actorId, $actorRole, $scannerLat, $scannerLng, $visitorOrigin);
        });
    }

    private function performCheckInById(
        int $ticketId,
        ?array $allowedEventIds,
        ?int $filterEventId,
        ?int $actorId,
        string $actorRole,
        ?float $scannerLat,
        ?float $scannerLng,
        bool $enforceGeofence,
        ?string $visitorOrigin
    ): array {
        if (! Schema::hasTable('event_ticket_items') || ! Schema::hasTable('event_bookings')) {
            return [
                'status'  => 'not_found',
                'message' => 'Tabel database e-tiket tidak ditemukan.',
            ];
        }

        return DB::transaction(function () use ($ticketId, $allowedEventIds, $filterEventId, $actorId, $actorRole, $scannerLat, $scannerLng, $enforceGeofence, $visitorOrigin) {
            $ticket = $this->queryBaseTicket()
                ->where('event_ticket_items.id', $ticketId)
                ->first();

            $inspection = $this->evaluateTicketObject($ticket, "#{$ticketId}", $allowedEventIds, $filterEventId, $scannerLat, $scannerLng, $enforceGeofence, $visitorOrigin);
            if (($inspection['status'] ?? '') !== 'valid') {
                return $inspection;
            }

            return $this->finalizeTicketUpdate($ticketId, $inspection['ticket'], $actorId, $actorRole, $scannerLat, $scannerLng, $visitorOrigin);
        });
    }

    private function finalizeTicketUpdate(
        int $ticketId,
        array $ticketPayload,
        ?int $actorId,
        string $actorRole,
        ?float $scannerLat,
        ?float $scannerLng,
        ?string $visitorOrigin
    ): array {
        $itemCols = Schema::getColumnListing('event_ticket_items');
        $now      = now();

        $updateData = [
            'check_in_status' => 'checked_in',
        ];

        if (in_array('checked_in_at', $itemCols, true)) {
            $updateData['checked_in_at'] = $now;
        }
        if (in_array('checked_in_by', $itemCols, true) && $actorId) {
            $updateData['checked_in_by'] = $actorId;
        }
        if (in_array('checked_in_role', $itemCols, true)) {
            $updateData['checked_in_role'] = $actorRole;
        }
        if ($visitorOrigin !== null && in_array('visitor_origin', $itemCols, true)) {
            $updateData['visitor_origin'] = $visitorOrigin;
        }
        if ($scannerLat !== null && in_array('checkin_lat', $itemCols, true)) {
            $updateData['checkin_lat'] = $scannerLat;
        }
        if ($scannerLng !== null && in_array('checkin_lng', $itemCols, true)) {
            $updateData['checkin_lng'] = $scannerLng;
        }
        if (isset($ticketPayload['distance_meters']) && in_array('distance_meters', $itemCols, true)) {
            $updateData['distance_meters'] = $ticketPayload['distance_meters'];
        }
        if (isset($ticketPayload['geofence_status']) && in_array('geofence_status', $itemCols, true)) {
            $updateData['geofence_status'] = $ticketPayload['geofence_status'];
        }
        if (in_array('updated_at', $itemCols, true)) {
            $updateData['updated_at'] = $now;
        }

        DB::table('event_ticket_items')
            ->where('id', $ticketId)
            ->update($updateData);

        $ticketPayload['check_in_status'] = 'checked_in';
        $ticketPayload['checked_in_at']   = $now->translatedFormat('d M Y H:i:s');
        if ($visitorOrigin !== null) {
            $ticketPayload['visitor_origin'] = $visitorOrigin;
        }

        return [
            'status'  => 'checked_in',
            'message' => "Check-in berhasil! E-Tiket {$ticketPayload['ticket_code']} telah divalidasi masuk.",
            'ticket'  => $ticketPayload,
        ];
    }

    private function evaluateGeofence(object $ticket, ?float $scannerLat, ?float $scannerLng): array
    {
        // Dikomentari sementara karena pengujian dilakukan di luar Padang (radius 500m):
        // if (
        //     $scannerLat === null ||
        //     $scannerLng === null ||
        //     ! is_numeric($ticket->event_latitude ?? null) ||
        //     ! is_numeric($ticket->event_longitude ?? null)
        // ) {
        //     return [
        //         'distance_meters' => null,
        //         'geofence_status' => 'unverified',
        //     ];
        // }
        //
        // $meters = $this->calculateDistanceMeters(
        //     $scannerLat,
        //     $scannerLng,
        //     (float) $ticket->event_latitude,
        //     (float) $ticket->event_longitude
        // );
        //
        // return [
        //     'distance_meters' => $meters,
        //     'geofence_status' => $meters <= 500 ? 'verified' : 'outside',
        // ];

        return [
            'distance_meters' => null,
            'geofence_status' => 'bypassed_testing',
        ];
    }

    private function calculateDistanceMeters(float $lat1, float $lon1, float $lat2, float $lon2): int
    {
        $earthRadius = 6371000;
        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);

        $a = sin($dLat / 2) * sin($dLat / 2) +
             cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
             sin($dLon / 2) * sin($dLon / 2);

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return (int) round($earthRadius * $c);
    }

    private function formatTicketPayload(object $ticket, array $geo, ?string $inputOrigin = null): array
    {
        $origin = $inputOrigin ?? ($ticket->visitor_origin ?? $ticket->asal_daerah ?? null);

        return [
            'id'               => $ticket->id,
            'ticket_code'      => $ticket->ticket_code,
            'booking_code'     => $ticket->booking_code,
            'event_id'         => $ticket->event_id,
            'event_title'      => $ticket->event_title ?? '-',
            'event_location'   => $ticket->event_location ?? '-',
            'ticket_type'      => $ticket->ticket_type_name ?? 'Tiket Reguler',
            'ticket_type_name' => $ticket->ticket_type_name ?? 'Tiket Reguler',
            'gate_assigned'    => $ticket->gate_assigned ?? 'Gate Utama',
            'holder_name'      => $ticket->holder_name ?? $ticket->customer_name ?? 'Pengunjung',
            'customer_email'   => $ticket->customer_email ?? '-',
            'customer_phone'   => $ticket->customer_phone ?? '-',
            'visitor_origin'   => $origin,
            'distance_meters'  => $geo['distance_meters'],
            'geofence_status'  => $geo['geofence_status'],
            'payment_status'   => $ticket->payment_status ?? 'pending',
            'check_in_status'  => $ticket->check_in_status ?? 'not_used',
            'checked_in_at'    => ! empty($ticket->checked_in_at)
                ? \Carbon\Carbon::parse($ticket->checked_in_at)->translatedFormat('d M Y H:i:s')
                : null,
        ];
    }

    private function detectEventLocationColumn(array $eventCols): ?string
    {
        foreach (['venue_name', 'location', 'lokasi', 'venue', 'tempat', 'address', 'alamat'] as $candidate) {
            if (in_array($candidate, $eventCols, true)) {
                return $candidate;
            }
        }

        return null;
    }

    private function resolveCurrentMitra(Request $request): ?object
    {
        $user = $request->user();
        if (! $user || ! Schema::hasTable('mitras')) {
            return null;
        }

        $query = DB::table('mitras')->where('user_id', $user->id);
        if (Schema::hasColumn('mitras', 'deleted_at')) {
            $query->whereNull('deleted_at');
        }

        return $query->first();
    }

    private function getMitraEvents(int $mitraId)
    {
        if (! Schema::hasTable('mitra_events')) {
            return collect();
        }

        $query = DB::table('mitra_events')->where('mitra_id', $mitraId);
        if (Schema::hasColumn('mitra_events', 'start_date')) {
            $query->orderByDesc('start_date');
        } else {
            $query->orderByDesc('id');
        }

        return $query->get();
    }

    private function getAllEventsForSelect()
    {
        if (! Schema::hasTable('events')) {
            return collect();
        }

        $cols   = Schema::getColumnListing('events');
        $select = ['id', 'title'];

        if (in_array('start_date', $cols, true)) {
            $select[] = 'start_date';
        }
        $locCol = $this->detectEventLocationColumn($cols);
        if ($locCol) {
            $select[] = $locCol;
        }

        $query = DB::table('events')->select($select);
        if (in_array('start_date', $cols, true)) {
            $query->orderByDesc('start_date');
        } else {
            $query->orderByDesc('id');
        }

        $rows = $query->get();

        if ($locCol && $locCol !== 'location') {
            $rows->each(function ($row) use ($locCol) {
                $row->location = $row->{$locCol};
            });
        }

        return $rows;
    }

    private function resolvePublicEventsForMitra($mitraEvents)
    {
        if (! Schema::hasTable('events') || $mitraEvents->isEmpty()) {
            return collect();
        }

        $slugs  = $mitraEvents->pluck('slug')->filter()->values()->all();
        $titles = $mitraEvents->pluck('title')->filter()->values()->all();
        $cols   = Schema::getColumnListing('events');
        $select = ['id', 'title'];

        if (in_array('start_date', $cols, true)) {
            $select[] = 'start_date';
        }
        $locCol = $this->detectEventLocationColumn($cols);
        if ($locCol) {
            $select[] = $locCol;
        }

        $query = DB::table('events')
            ->select($select)
            ->where(function ($q) use ($cols, $slugs, $titles) {
                $hasCondition = false;
                if (! empty($slugs) && in_array('slug', $cols, true)) {
                    $q->whereIn('slug', $slugs);
                    $hasCondition = true;
                }
                if (! empty($titles) && in_array('title', $cols, true)) {
                    if ($hasCondition) {
                        $q->orWhereIn('title', $titles);
                    } else {
                        $q->whereIn('title', $titles);
                    }
                    $hasCondition = true;
                }
                if (! $hasCondition) {
                    $q->whereRaw('1 = 0');
                }
            });

        if (in_array('start_date', $cols, true)) {
            $query->orderByDesc('start_date');
        } else {
            $query->orderByDesc('id');
        }

        $rows = $query->get();

        if ($locCol && $locCol !== 'location') {
            $rows->each(function ($row) use ($locCol) {
                $row->location = $row->{$locCol};
            });
        }

        return $rows;
    }

    private function getRecentCheckIns(?array $eventIds, int $limit = 10)
    {
        if (! Schema::hasTable('event_ticket_items') || ! Schema::hasTable('event_bookings')) {
            return collect();
        }

        if (is_array($eventIds) && empty($eventIds)) {
            return collect();
        }

        $itemCols = Schema::getColumnListing('event_ticket_items');
        $fkCol    = in_array('booking_id', $itemCols, true) ? 'booking_id' : 'event_booking_id';
        $orderCol = in_array('checked_in_at', $itemCols, true)
            ? 'event_ticket_items.checked_in_at'
            : 'event_ticket_items.id';

        $query = DB::table('event_ticket_items')
            ->join('event_bookings', "event_ticket_items.{$fkCol}", '=', 'event_bookings.id')
            ->leftJoin('events', 'event_bookings.event_id', '=', 'events.id')
            ->leftJoin('event_ticket_types', 'event_ticket_items.ticket_type_id', '=', 'event_ticket_types.id')
            ->where('event_ticket_items.check_in_status', 'checked_in')
            ->select(
                'event_ticket_items.*',
                'event_bookings.booking_code',
                'event_bookings.customer_name',
                'events.title as event_title',
                'event_ticket_types.name as ticket_type_name'
            );

        if (is_array($eventIds)) {
            $query->whereIn('event_bookings.event_id', $eventIds);
        }

        return $query->orderByDesc($orderCol)->limit($limit)->get();
    }
}
