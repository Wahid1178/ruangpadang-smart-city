<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\EventBooking;
use App\Models\EventTicketType;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    /**
     * STEP 1 - Pilih Tiket
     */
    public function step1(Event $event)
    {
        $endDate = $event->end_date
            ? Carbon::parse($event->end_date)
            : ($event->start_date ? Carbon::parse($event->start_date) : null);

        if ($endDate && now()->gt($endDate->copy()->endOfDay())) {
            return redirect()
                ->route('event.show', $event->slug)
                ->with('error', 'Event ini sudah selesai sehingga pembelian tiket telah ditutup.');
        }

        $ticketTypes = $event->ticketTypes()
            ->where('is_active', true)
            ->where(function ($query) {
                $query->whereNull('quota')
                    ->orWhereRaw('quota > COALESCE(sold_count, 0)');
            })
            ->get();

        return view('pages.checkout.step1', compact('event', 'ticketTypes'));
    }

    /**
     * Simpan pilihan tiket ke session
     */
    public function storeStep1(Request $request, Event $event)
    {
        $request->validate([
            'quantities'   => 'required|array',
            'quantities.*' => 'integer|min:0',
        ], [
            'quantities.*.integer' => 'Jumlah tiket harus berupa angka bulat.',
            'quantities.*.min'     => 'Jumlah tiket tidak boleh bernilai negatif.',
        ]);

        $quantities = array_filter(
            $request->quantities,
            fn ($qty) => (int) $qty > 0
        );

        $totalQtyCheck = array_sum(array_map('intval', $quantities));

        if ($totalQtyCheck < 1) {
            return back()
                ->withInput()
                ->with('error', 'Jumlah tiket tidak valid. Pilih minimal 1 tiket untuk melanjutkan pendaftaran.');
        }

        $items    = [];
        $total    = 0;
        $totalQty = 0;

        foreach ($quantities as $ticketTypeId => $qty) {
            $qty  = (int) $qty;
            $type = EventTicketType::findOrFail($ticketTypeId);

            if ((int) $type->event_id !== (int) $event->id) {
                abort(403);
            }

            $subtotal  = (float) $type->price * $qty;
            $total    += $subtotal;
            $totalQty += $qty;

            $items[] = [
                'ticket_type'    => $type,
                'ticket_type_id' => $type->id,
                'name'           => $type->name,
                'price'          => (float) $type->price,
                'quantity'       => $qty,
                'subtotal'       => $subtotal,
            ];
        }

        $isFreeOrder       = $total <= 0;
        $maxPerTransaction = $isFreeOrder ? 4 : 10;

        if ($totalQty > $maxPerTransaction) {
            $limitLabel = $isFreeOrder ? 'tiket gratis' : 'tiket';
            return back()
                ->withInput()
                ->with('error', "Jumlah {$limitLabel} melebihi batas. Maksimal pemesanan adalah {$maxPerTransaction} tiket per transaksi.");
        }

        foreach ($items as $index => $item) {
            $type = $item['ticket_type'];
            $qty  = $item['quantity'];

            if (! is_null($type->quota)) {
                $available = (int) $type->quota - (int) ($type->sold_count ?? 0);
                if ($qty > $available) {
                    return back()
                        ->withInput()
                        ->with('error', "Kuota {$type->name} tidak mencukupi (tersisa {$available}).");
                }
            }

            unset($items[$index]['ticket_type']);
        }

        $this->cleanupPreviousPendingBooking(session('checkout.booking_code'));

        session([
            'checkout' => [
                'event_id'        => $event->id,
                'event_slug'      => $event->slug,
                'event_title'     => $event->title,
                'items'           => $items,
                'subtotal'        => $total,
                'discount_amount' => 0,
                'promo_code'      => null,
                'promo_label'     => null,
                'total'           => $total,
            ],
        ]);

        return redirect()->route('checkout.step2');
    }

    /**
     * STEP 2 - Data Pemesan
     */
    public function step2()
    {
        if (! session()->has('checkout')) {
            return redirect()
                ->route('event.index')
                ->with('error', 'Silakan pilih tiket terlebih dahulu.');
        }

        $checkout = session('checkout');

        return view('pages.checkout.step2', compact('checkout'));
    }

    /**
     * Endpoint AJAX - Cek & Terapkan Kode Promo / Diskon Kuliner di Step 2
     */
    public function checkPromo(Request $request)
    {
        if (! session()->has('checkout')) {
            return response()->json([
                'valid'   => false,
                'message' => 'Sesi checkout tidak ditemukan. Silakan pilih tiket ulang.',
            ], 422);
        }

        $checkout = session('checkout');
        $subtotal = (float) ($checkout['subtotal'] ?? $checkout['total'] ?? 0);
        $code     = strtoupper(trim((string) $request->input('promo_code', '')));
        $email    = strtolower(trim((string) $request->input('email', '')));

        if ($code === '') {
            $checkout['promo_code']      = null;
            $checkout['promo_label']     = null;
            $checkout['discount_amount'] = 0;
            $checkout['total']           = $subtotal;
            session(['checkout' => $checkout]);

            return response()->json([
                'valid'           => true,
                'discount_amount' => 0,
                'message'         => 'Kode promo dihapus.',
            ]);
        }

        if ($subtotal <= 0) {
            return response()->json([
                'valid'   => false,
                'message' => 'Kode promo hanya berlaku untuk tiket berbayar.',
            ], 422);
        }

        $result = $this->evaluatePromoCode($code, $subtotal, (int) $checkout['event_id'], $email);

        if (! $result['valid']) {
            $checkout['promo_code']      = null;
            $checkout['promo_label']     = null;
            $checkout['discount_amount'] = 0;
            $checkout['total']           = $subtotal;
            session(['checkout' => $checkout]);

            return response()->json([
                'valid'   => false,
                'message' => $result['message'],
            ], 422);
        }

        $checkout['promo_code']      = $result['code'];
        $checkout['promo_label']     = $result['label'];
        $checkout['discount_amount'] = $result['discount_amount'];
        $checkout['total']           = max(0, $subtotal - $result['discount_amount']);
        session(['checkout' => $checkout]);

        return response()->json([
            'valid'           => true,
            'label'           => $result['label'],
            'discount_amount' => $result['discount_amount'],
            'message'         => $result['message'],
        ]);
    }

    /**
     * Simpan data pemesan (+ validasi promo opsional)
     */
    public function storeStep2(Request $request)
    {
        if (! session()->has('checkout')) {
            return redirect()->route('event.index');
        }

        $validated = $request->validate([
            'nama'       => 'required|string|max:150',
            'nik'        => 'required|digits:16',
            'email'      => 'required|email|max:150',
            'phone'      => 'required|string|max:20',
            'promo_code' => 'nullable|string|max:50',
        ], [
            'nik.digits' => 'NIK harus terdiri dari 16 digit angka.',
        ]);

        $checkout      = session('checkout');
        $subtotal      = (float) ($checkout['subtotal'] ?? collect($checkout['items'] ?? [])->sum('subtotal'));
        $previousTotal = (float) ($checkout['total'] ?? $subtotal);
        $previousPromo = (string) ($checkout['promo_code'] ?? '');
        $promoCode     = strtoupper(trim((string) ($validated['promo_code'] ?? '')));

        if ($promoCode !== '' && $subtotal > 0) {
            $promoResult = $this->evaluatePromoCode(
                $promoCode,
                $subtotal,
                (int) $checkout['event_id'],
                strtolower(trim($validated['email']))
            );

            if (! $promoResult['valid']) {
                return back()
                    ->withInput()
                    ->withErrors(['promo_code' => $promoResult['message']]);
            }

            $checkout['promo_code']      = $promoResult['code'];
            $checkout['promo_label']     = $promoResult['label'];
            $checkout['discount_amount'] = $promoResult['discount_amount'];
            $checkout['total']           = max(0, $subtotal - $promoResult['discount_amount']);
        } else {
            $checkout['promo_code']      = null;
            $checkout['promo_label']     = null;
            $checkout['discount_amount'] = 0;
            $checkout['total']           = $subtotal;
        }

        $checkout['subtotal'] = $subtotal;
        $checkout['pemesan']  = [
            'nama'  => $validated['nama'],
            'nik'   => $validated['nik'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
        ];

        $totalChanged = abs((float) $checkout['total'] - $previousTotal) > 0.01;
        $promoChanged = (string) ($checkout['promo_code'] ?? '') !== $previousPromo;

        // Jika nominal/promo berubah padahal booking pending lama sudah ada, reset agar Snap Token baru dibuat
        if (! empty($checkout['booking_code']) && ($totalChanged || $promoChanged)) {
            $this->cleanupPreviousPendingBooking($checkout['booking_code']);
            unset($checkout['booking_code'], $checkout['snap_token']);
        } elseif (! empty($checkout['booking_code'])) {
            $existing = EventBooking::where('booking_code', $checkout['booking_code'])
                ->where('payment_status', 'pending')
                ->first();

            if ($existing) {
                $bookingColumns = Schema::getColumnListing('event_bookings');
                $bookingUpdate  = array_intersect_key([
                    'nama_pemesan'   => $validated['nama'],
                    'customer_name'  => $validated['nama'],
                    'nik'            => $validated['nik'],
                    'customer_nik'   => $validated['nik'],
                    'email'          => $validated['email'],
                    'customer_email' => $validated['email'],
                    'phone'          => $validated['phone'],
                    'customer_phone' => $validated['phone'],
                    'updated_at'     => now(),
                ], array_flip($bookingColumns));

                if (! empty($bookingUpdate)) {
                    DB::table('event_bookings')
                        ->where('id', $existing->id)
                        ->update($bookingUpdate);
                }

                $itemColumns = Schema::getColumnListing('event_ticket_items');
                $fkCol       = $this->getTicketItemBookingFkColumn($itemColumns);
                $itemUpdate  = array_intersect_key([
                    'holder_name'  => $validated['nama'],
                    'holder_nik'   => $validated['nik'],
                    'holder_email' => $validated['email'],
                    'holder_phone' => $validated['phone'],
                    'updated_at'   => now(),
                ], array_flip($itemColumns));

                if (! empty($itemUpdate)) {
                    DB::table('event_ticket_items')
                        ->where($fkCol, $existing->id)
                        ->update($itemUpdate);
                }
            }
        }

        session(['checkout' => $checkout]);

        return redirect()->route('checkout.pembayaran');
    }

    /**
     * STEP 3 - Halaman Pembayaran Midtrans Sandbox
     */
    public function pembayaran()
    {
        if (! session()->has('checkout.pemesan')) {
            return redirect()->route('checkout.step2');
        }

        $checkout = session('checkout');
        $total    = (float) ($checkout['total'] ?? 0);
        $isFree   = $total <= 0;

        try {
            if (empty($checkout['booking_code'])) {
                $bookingCode              = $this->createBookingRecord($checkout, $isFree);
                $checkout['booking_code'] = $bookingCode;
                session(['checkout' => $checkout]);
            } else {
                $bookingCode = $checkout['booking_code'];
            }

            $booking = EventBooking::where('booking_code', $bookingCode)->firstOrFail();

            if ($isFree || $booking->payment_status === 'paid') {
                session()->forget('checkout');
                $etiketUrl = route('checkout.etiket', ['booking_code' => $bookingCode]);

                return view('pages.checkout.pembayaran', [
                    'checkout'  => $checkout,
                    'booking'   => $booking,
                    'snapToken' => null,
                    'snapError' => null,
                    'etiketUrl' => $etiketUrl,
                ]);
            }

            $snapToken = $checkout['snap_token'] ?? null;
            $snapError = null;

            if (empty($snapToken)) {
                $snapResult = $this->requestMidtransSnapToken($booking, $checkout);
                if ($snapResult['success']) {
                    $snapToken              = $snapResult['token'];
                    $checkout['snap_token'] = $snapToken;
                    session(['checkout' => $checkout]);
                } else {
                    $snapError = $snapResult['message'];
                }
            }

            return view('pages.checkout.pembayaran', [
                'checkout'  => $checkout,
                'booking'   => $booking,
                'snapToken' => $snapToken,
                'snapError' => $snapError,
                'etiketUrl' => route('checkout.etiket', ['booking_code' => $bookingCode]),
            ]);
        } catch (\Throwable $e) {
            Log::error('Checkout pembayaran error: ' . $e->getMessage());

            return redirect()
                ->route('checkout.step2')
                ->with('error', 'Gagal menyiapkan transaksi pembayaran: ' . $e->getMessage());
        }
    }

    /**
     * Endpoint JSON cek status pembayaran langsung ke Midtrans Sandbox
     */
    public function checkPaymentStatus(string $booking_code)
    {
        $booking = EventBooking::where('booking_code', $booking_code)->firstOrFail();

        if ($booking->payment_status === 'pending') {
            $serverKey = config('services.midtrans.server_key');
            $statusUrl = config('services.midtrans.is_production')
                ? "https://api.midtrans.com/v2/{$booking_code}/status"
                : "https://api.sandbox.midtrans.com/v2/{$booking_code}/status";

            if (! empty($serverKey)) {
                try {
                    $res = Http::withBasicAuth($serverKey, '')
                        ->acceptJson()
                        ->timeout(10)
                        ->get($statusUrl);

                    if ($res->successful()) {
                        $txStatus = $res->json('transaction_status');
                        $fraud    = $res->json('fraud_status');
                        $payType  = strtoupper((string) $res->json('payment_type', 'QRIS'));

                        $this->applyMidtransStatus($booking, $txStatus, $fraud, $payType);
                    }
                } catch (\Throwable $e) {
                    Log::warning('Midtrans status check failed: ' . $e->getMessage());
                }
            }
        }

        $booking->refresh();

        if ($booking->payment_status === 'paid' && session('checkout.booking_code') === $booking_code) {
            session()->forget('checkout');
        }

        return response()->json([
            'status'       => $booking->payment_status,
            'paid'         => $booking->payment_status === 'paid',
            'redirect_url' => route('checkout.etiket', ['booking_code' => $booking->booking_code]),
        ]);
    }

    /**
     * Webhook Callback Resmi dari Midtrans
     */
    public function midtransNotification(Request $request)
    {
        $serverKey = (string) config('services.midtrans.server_key');
        $orderId   = (string) $request->input('order_id');
        $status    = (string) $request->input('status_code');
        $gross     = (string) $request->input('gross_amount');

        $expectedSignature = hash('sha512', $orderId . $status . $gross . $serverKey);

        if ($expectedSignature !== (string) $request->input('signature_key')) {
            return response()->json(['message' => 'Invalid signature'], 403);
        }

        $booking = EventBooking::where('booking_code', $orderId)->first();
        if (! $booking) {
            return response()->json(['message' => 'Booking tidak ditemukan'], 404);
        }

        $txStatus = (string) $request->input('transaction_status');
        $fraud    = $request->input('fraud_status');
        $payType  = strtoupper((string) $request->input('payment_type', 'QRIS'));

        $this->applyMidtransStatus($booking, $txStatus, $fraud, $payType);

        return response()->json(['message' => 'OK']);
    }

    /**
     * STEP 4 - E-Tiket Digital
     */
    public function etiket(string $booking_code)
    {
        $booking = EventBooking::with([
            'event',
            'ticketItems.ticketType',
        ])
            ->where('booking_code', $booking_code)
            ->firstOrFail();

        if ((float) $booking->total_amount > 0 && $booking->payment_status !== 'paid') {
            if (session()->has('checkout.pemesan') && session('checkout.booking_code') === $booking->booking_code) {
                return redirect()
                    ->route('checkout.pembayaran')
                    ->with('error', 'Selesaikan pembayaran terlebih dahulu sebelum membuka E-Tiket.');
            }

            abort(403, "E-Tiket {$booking->booking_code} belum terbit karena status pembayaran masih {$booking->payment_status}.");
        }

        return view('pages.checkout.etiket', compact('booking'));
    }

    /**
     * Validasi & perhitungan potongan untuk Kode Promo maupun Kode Diskon Kuliner
     */
    private function evaluatePromoCode(string $code, float $subtotal, int $eventId, string $email = ''): array
    {
        if (! Schema::hasTable('promo_vouchers')) {
            return [
                'valid'   => false,
                'message' => 'Fitur kode promo belum tersedia.',
            ];
        }

        $voucher = DB::table('promo_vouchers')
            ->whereRaw('UPPER(code) = ?', [$code])
            ->first();

        if (! $voucher || ! $voucher->is_active) {
            return [
                'valid'   => false,
                'message' => 'Kode promo atau diskon kuliner tidak ditemukan / sudah tidak aktif.',
            ];
        }

        $now = now();
        if (! empty($voucher->valid_from) && $now->lt(Carbon::parse($voucher->valid_from))) {
            return [
                'valid'   => false,
                'message' => 'Kode promo ini belum memasuki masa berlaku.',
            ];
        }
        if (! empty($voucher->valid_until) && $now->gt(Carbon::parse($voucher->valid_until))) {
            return [
                'valid'   => false,
                'message' => 'Kode promo atau voucher kuliner ini sudah kedaluwarsa.',
            ];
        }

        if (! is_null($voucher->event_id) && (int) $voucher->event_id !== $eventId) {
            return [
                'valid'   => false,
                'message' => 'Kode promo ini tidak berlaku untuk event yang dipilih.',
            ];
        }

        if (! empty($voucher->customer_email) && $email !== '' && strtolower(trim($voucher->customer_email)) !== $email) {
            return [
                'valid'   => false,
                'message' => 'Voucher ini khusus untuk email pemesan yang terdaftar saat klaim.',
            ];
        }

        if (! is_null($voucher->quota) && (int) $voucher->used_count >= (int) $voucher->quota) {
            return [
                'valid'   => false,
                'message' => 'Kuota penggunaan kode promo ini sudah habis.',
            ];
        }

        $minPurchase = (float) ($voucher->min_purchase ?? 0);
        if ($subtotal < $minPurchase) {
            return [
                'valid'   => false,
                'message' => 'Minimal transaksi untuk kode ini adalah Rp ' . number_format($minPurchase, 0, ',', '.') . '.',
            ];
        }

        if ($voucher->discount_type === 'percent') {
            $discount = round($subtotal * ((float) $voucher->discount_value / 100));
            if (! is_null($voucher->max_discount) && (float) $voucher->max_discount > 0) {
                $discount = min($discount, (float) $voucher->max_discount);
            }
        } else {
            $discount = (float) $voucher->discount_value;
        }

        $discount = min($subtotal, max(0, $discount));

        $sourceLabel = ($voucher->source_type ?? 'promo') === 'kuliner'
            ? "Diskon Kuliner ({$voucher->code})"
            : "Promo ({$voucher->code})";

        return [
            'valid'           => true,
            'voucher_id'      => $voucher->id,
            'code'            => $voucher->code,
            'label'           => $voucher->name ?: $sourceLabel,
            'discount_amount' => $discount,
            'message'         => "{$sourceLabel} diterapkan: hemat Rp " . number_format($discount, 0, ',', '.') . '.',
        ];
    }

    /**
     * Menyimpan record booking, item tiket, dan pemakaian voucher ke database
     */
    private function createBookingRecord(array $checkout, bool $isFree): string
    {
        $pemesan  = $checkout['pemesan'];
        $event    = Event::find($checkout['event_id']);
        $gateName = $event && ! empty($event->venue_name)
            ? 'Gate ' . Str::limit($event->venue_name, 50, '')
            : 'Gate Utama';

        return DB::transaction(function () use ($checkout, $pemesan, $gateName, $isFree) {
            $subtotal       = (float) ($checkout['subtotal'] ?? collect($checkout['items'] ?? [])->sum('subtotal'));
            $promoCode      = ! empty($checkout['promo_code']) ? strtoupper((string) $checkout['promo_code']) : null;
            $promoLabel     = $checkout['promo_label'] ?? null;
            $discountAmount = 0;

            if ($promoCode && $subtotal > 0 && Schema::hasTable('promo_vouchers')) {
                $lockedVoucher = DB::table('promo_vouchers')
                    ->whereRaw('UPPER(code) = ?', [$promoCode])
                    ->lockForUpdate()
                    ->first();

                if (! $lockedVoucher || ! $lockedVoucher->is_active) {
                    throw new \RuntimeException('Kode promo sudah tidak aktif.');
                }
                if (! is_null($lockedVoucher->quota) && (int) $lockedVoucher->used_count >= (int) $lockedVoucher->quota) {
                    throw new \RuntimeException('Kuota kode promo telah habis.');
                }

                $rechecked      = $this->evaluatePromoCode($promoCode, $subtotal, (int) $checkout['event_id'], strtolower((string) $pemesan['email']));
                if (! $rechecked['valid']) {
                    throw new \RuntimeException($rechecked['message']);
                }

                $discountAmount = (float) $rechecked['discount_amount'];
                $promoLabel     = $rechecked['label'];

                DB::table('promo_vouchers')
                    ->where('id', $lockedVoucher->id)
                    ->increment('used_count');
            }

            $finalTotal     = max(0, $subtotal - $discountAmount);
            $effectiveFree  = $isFree || $finalTotal <= 0;
            $bookingCode    = 'RP-' . now()->format('ymd') . '-' . strtoupper(Str::random(6));
            $bookingColumns = Schema::getColumnListing('event_bookings');

            $candidateData = [
                'event_id'        => $checkout['event_id'],
                'user_id'         => Auth::id(),
                'booking_code'    => $bookingCode,
                'nama_pemesan'    => $pemesan['nama'],
                'customer_name'   => $pemesan['nama'],
                'nik'             => $pemesan['nik'],
                'customer_nik'    => $pemesan['nik'],
                'email'           => $pemesan['email'],
                'customer_email'  => $pemesan['email'],
                'phone'           => $pemesan['phone'],
                'customer_phone'  => $pemesan['phone'],
                'subtotal_amount' => $subtotal,
                'discount_amount' => $discountAmount,
                'promo_code'      => $promoCode,
                'promo_label'     => $promoLabel,
                'total_amount'    => $finalTotal,
                'payment_method'  => $effectiveFree ? ($discountAmount > 0 ? 'PROMO_GRATIS' : 'GRATIS') : 'MIDTRANS_QRIS',
                'payment_status'  => $effectiveFree ? 'paid' : 'pending',
                'paid_at'         => $effectiveFree ? now() : null,
                'status'          => $effectiveFree ? 'confirmed' : 'pending',
            ];

            $bookingData = array_intersect_key($candidateData, array_flip($bookingColumns));

            if (in_array('created_at', $bookingColumns)) {
                $bookingData['created_at'] = now();
            }
            if (in_array('updated_at', $bookingColumns)) {
                $bookingData['updated_at'] = now();
            }

            $bookingId   = DB::table('event_bookings')->insertGetId($bookingData);
            $itemColumns = Schema::getColumnListing('event_ticket_items');

            foreach ($checkout['items'] as $item) {
                $qty        = (int) $item['quantity'];
                $lockedType = EventTicketType::where('id', $item['ticket_type_id'])
                    ->lockForUpdate()
                    ->firstOrFail();

                if (! is_null($lockedType->quota)) {
                    $available = (int) $lockedType->quota - (int) ($lockedType->sold_count ?? 0);
                    if ($qty > $available) {
                        throw new \RuntimeException("Kuota {$lockedType->name} tidak mencukupi (tersisa {$available}).");
                    }
                }

                $loopCount = in_array('ticket_code', $itemColumns) ? max(1, $qty) : 1;
                $unitQty   = in_array('ticket_code', $itemColumns) ? 1 : $qty;
                $unitSub   = (float) $item['price'] * $unitQty;

                for ($i = 0; $i < $loopCount; $i++) {
                    $ticketCode = 'TKT-' . strtoupper(Str::random(8));
                    $qrPayload  = json_encode([
                        'booking_code'  => $bookingCode,
                        'ticket_code'   => $ticketCode,
                        'event_id'      => $checkout['event_id'],
                        'nik'           => $pemesan['nik'],
                        'gate_assigned' => $gateName,
                    ]);

                    $candidateItem = [
                        'booking_id'       => $bookingId,
                        'event_booking_id' => $bookingId,
                        'ticket_type_id'   => $item['ticket_type_id'],
                        'ticket_code'      => $ticketCode,
                        'code'             => $ticketCode,
                        'qr_payload'       => $qrPayload,
                        'qr_code'          => $ticketCode,
                        'holder_name'      => $pemesan['nama'],
                        'holder_nik'       => $pemesan['nik'],
                        'holder_email'     => $pemesan['email'],
                        'holder_phone'     => $pemesan['phone'],
                        'gate_assigned'    => $gateName,
                        'check_in_status'  => 'not_used',
                        'quantity'         => $unitQty,
                        'qty'              => $unitQty,
                        'price'            => $item['price'],
                        'unit_price'       => $item['price'],
                        'subtotal'         => $unitSub,
                        'status'           => 'active',
                    ];

                    $itemData = array_intersect_key($candidateItem, array_flip($itemColumns));

                    if (in_array('created_at', $itemColumns)) {
                        $itemData['created_at'] = now();
                    }
                    if (in_array('updated_at', $itemColumns)) {
                        $itemData['updated_at'] = now();
                    }

                    DB::table('event_ticket_items')->insert($itemData);
                }

                $lockedType->increment('sold_count', $qty);
            }

            return $bookingCode;
        });
    }

    /**
     * Meminta Snap Token ke Midtrans Sandbox API
     */
    private function requestMidtransSnapToken(EventBooking $booking, array $checkout): array
    {
        $serverKey = config('services.midtrans.server_key');
        if (empty($serverKey)) {
            return [
                'success' => false,
                'message' => 'MIDTRANS_SERVER_KEY belum diisi di file .env.',
            ];
        }

        $snapApiUrl = config('services.midtrans.is_production')
            ? 'https://app.midtrans.com/snap/v1/transactions'
            : 'https://app.sandbox.midtrans.com/snap/v1/transactions';

        $itemDetails = [];
        $itemsSum    = 0;

        foreach ($checkout['items'] as $item) {
            $price     = (int) round($item['price']);
            $qty       = (int) $item['quantity'];
            $itemsSum += ($price * $qty);

            $itemDetails[] = [
                'id'       => 'TKT-' . $item['ticket_type_id'],
                'price'    => $price,
                'quantity' => $qty,
                'name'     => Str::limit($item['name'], 50, ''),
            ];
        }

        $grossAmount = (int) round($booking->total_amount);

        if ($grossAmount < $itemsSum) {
            $discountLine = $itemsSum - $grossAmount;
            $promoName    = $booking->promo_label ?? ($checkout['promo_label'] ?? ($booking->promo_code ?? 'Promo'));
            $itemDetails[] = [
                'id'       => 'DISKON-PROMO',
                'price'    => -$discountLine,
                'quantity' => 1,
                'name'     => Str::limit('Diskon ' . $promoName, 50, ''),
            ];
        } elseif ($grossAmount > $itemsSum) {
            $itemDetails[] = [
                'id'       => 'FEE-ADMIN',
                'price'    => $grossAmount - $itemsSum,
                'quantity' => 1,
                'name'     => 'Biaya Layanan',
            ];
        }

        $payload = [
            'transaction_details' => [
                'order_id'     => $booking->booking_code,
                'gross_amount' => $grossAmount,
            ],
            'item_details' => $itemDetails,
            'customer_details' => [
                'first_name' => $booking->customer_name,
                'email'      => $booking->customer_email,
                'phone'      => $booking->customer_phone,
            ],
            'enabled_payments' => ['other_qris', 'gopay', 'shopeepay', 'bca_va', 'bni_va', 'bri_va'],
            'callbacks' => [
                'finish' => route('checkout.etiket', ['booking_code' => $booking->booking_code]),
            ],
        ];

        $response = Http::withBasicAuth($serverKey, '')
            ->acceptJson()
            ->timeout(15)
            ->post($snapApiUrl, $payload);

        if ($response->successful() && $response->json('token')) {
            return [
                'success' => true,
                'token'   => $response->json('token'),
            ];
        }

        $errMsg = $response->json('error_messages.0')
            ?? $response->json('status_message')
            ?? 'Gagal menghubungi server Midtrans Sandbox.';

        return [
            'success' => false,
            'message' => $errMsg,
        ];
    }

    /**
     * Memperbarui status pembayaran di database berdasarkan respons Midtrans
     */
    private function applyMidtransStatus(EventBooking $booking, ?string $txStatus, ?string $fraud, string $payType): void
    {
        $bookingColumns = Schema::getColumnListing('event_bookings');

        if ($txStatus === 'settlement' || ($txStatus === 'capture' && $fraud === 'accept')) {
            $updateData = array_intersect_key([
                'payment_status' => 'paid',
                'payment_method' => $payType,
                'paid_at'        => $booking->paid_at ?? now(),
                'status'         => 'confirmed',
                'updated_at'     => now(),
            ], array_flip($bookingColumns));

            DB::table('event_bookings')
                ->where('id', $booking->id)
                ->update($updateData);
        } elseif ($txStatus === 'expire' && $booking->payment_status === 'pending') {
            $updateData = array_intersect_key([
                'payment_status' => 'expired',
                'status'         => 'expired',
                'updated_at'     => now(),
            ], array_flip($bookingColumns));

            DB::table('event_bookings')
                ->where('id', $booking->id)
                ->update($updateData);

            $this->releaseBookingQuota($booking->id);
        } elseif (in_array($txStatus, ['cancel', 'deny']) && $booking->payment_status === 'pending') {
            $updateData = array_intersect_key([
                'payment_status' => 'failed',
                'status'         => 'cancelled',
                'updated_at'     => now(),
            ], array_flip($bookingColumns));

            DB::table('event_bookings')
                ->where('id', $booking->id)
                ->update($updateData);

            $this->releaseBookingQuota($booking->id);
        }
    }

    /**
     * Mengembalikan kuota tiket dan voucher jika transaksi dibatalkan/kedaluwarsa
     */
    private function releaseBookingQuota(int $bookingId): void
    {
        $booking = EventBooking::find($bookingId);
        if ($booking && ! empty($booking->promo_code) && Schema::hasTable('promo_vouchers')) {
            DB::table('promo_vouchers')
                ->whereRaw('UPPER(code) = ?', [strtoupper((string) $booking->promo_code)])
                ->where('used_count', '>', 0)
                ->decrement('used_count');
        }

        $itemColumns = Schema::getColumnListing('event_ticket_items');
        $fkCol       = $this->getTicketItemBookingFkColumn($itemColumns);

        $items = DB::table('event_ticket_items')
            ->where($fkCol, $bookingId)
            ->get();

        foreach ($items as $item) {
            if (! empty($item->ticket_type_id)) {
                $qty = (int) ($item->quantity ?? $item->qty ?? 1);
                EventTicketType::where('id', $item->ticket_type_id)
                    ->where('sold_count', '>', 0)
                    ->decrement('sold_count', $qty);
            }
        }
    }

    /**
     * Menghapus booking pending lama jika pengguna mengulang pemilihan tiket / promo
     */
    private function cleanupPreviousPendingBooking(?string $bookingCode): void
    {
        if (empty($bookingCode)) {
            return;
        }

        $oldBooking = EventBooking::where('booking_code', $bookingCode)
            ->where('payment_status', 'pending')
            ->first();

        if ($oldBooking) {
            $itemColumns = Schema::getColumnListing('event_ticket_items');
            $fkCol       = $this->getTicketItemBookingFkColumn($itemColumns);

            $this->releaseBookingQuota($oldBooking->id);
            DB::table('event_ticket_items')->where($fkCol, $oldBooking->id)->delete();
            $oldBooking->delete();
        }
    }

    /**
     * Mendeteksi nama kolom foreign key booking pada tabel event_ticket_items
     */
    private function getTicketItemBookingFkColumn(array $itemColumns): string
    {
        return in_array('booking_id', $itemColumns) ? 'booking_id' : 'event_booking_id';
    }
}
