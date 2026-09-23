<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\EventBooking;
use App\Models\EventTicketType;
use App\Models\EventTicketItem;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BookingController extends Controller
{
    // STEP 1: Pilih jenis tiket & jumlah
    public function step1(string $eventSlug)
    {
        $event = Event::where('slug', $eventSlug)
            ->with(['ticketTypes' => function ($q) {
                $q->where('is_active', true);
            }])
            ->firstOrFail();

        return view('pages.checkout.step1', compact('event'));
    }

    public function storeStep1(Request $request, string $eventSlug)
    {
        $event = Event::where('slug', $eventSlug)->firstOrFail();

        $request->validate([
            'tickets' => 'required|array|min:1',
            'tickets.*.ticket_type_id' => 'required|exists:event_ticket_types,id',
            'tickets.*.qty' => 'required|integer|min:1|max:10',
        ]);

        $total = 0;
        $itemsData = [];

        foreach ($request->tickets as $item) {
            if ($item['qty'] < 1) continue;

            $type = EventTicketType::where('id', $item['ticket_type_id'])
                ->where('event_id', $event->id)
                ->firstOrFail();

            if (($type->sold_count + $item['qty']) > $type->quota) {
                return back()->withErrors([
                    'quota' => "Kuota tiket \"{$type->name}\" sudah habis / tidak mencukupi."
                ])->withInput();
            }

            $subtotal = $type->price * $item['qty'];
            $total += $subtotal;

            $itemsData[] = [
                'ticket_type_id' => $type->id,
                'name' => $type->name,
                'price' => $type->price,
                'qty' => $item['qty'],
                'subtotal' => $subtotal,
                'gate_access' => $type->gate_access,
            ];
        }

        if (empty($itemsData)) {
            return back()->withErrors(['tickets' => 'Pilih minimal 1 tiket.'])->withInput();
        }

        $platformFee = 1000;
        $grandTotal = $total + $platformFee;

        $booking = EventBooking::create([
            'booking_code'   => 'RP-' . strtoupper(Str::random(8)),
            'user_id'        => auth()->id(),
            'customer_name'  => '',
            'customer_email' => '',
            'customer_phone' => '',
            'customer_nik'   => '',
            'total_amount'   => $grandTotal,
            'platform_fee'   => $platformFee,
            'tax_amount'     => 0,
            'payment_method' => 'QRIS',
            'payment_status' => 'pending',
        ]);

        // Simpan data sementara di session
        session([
            'booking_temp_items' => $itemsData,
            'booking_id' => $booking->id,
        ]);

        return redirect()->route('checkout.step2', $booking->booking_code);
    }

    // STEP 2: Data Pemesan (NIK, Nama, dll)
    public function step2(string $bookingCode)
    {
        $booking = EventBooking::where('booking_code', $bookingCode)
            ->where('payment_status', 'pending')
            ->firstOrFail();

        $tempItems = session('booking_temp_items', []);

        return view('pages.checkout.step2', compact('booking', 'tempItems'));
    }

    public function storeStep2(Request $request, string $bookingCode)
    {
        $booking = EventBooking::where('booking_code', $bookingCode)
            ->where('payment_status', 'pending')
            ->firstOrFail();

        $validated = $request->validate([
            'customer_name'  => 'required|string|max:150',
            'customer_email' => 'required|email|max:150',
            'customer_phone' => 'required|string|max:25',
            'customer_nik'   => 'required|string|size:16',
        ]);

        $booking->update($validated);

        return redirect()->route('checkout.pembayaran', $booking->booking_code);
    }

    // STEP 3: Halaman Pembayaran QRIS
    public function pembayaran(string $bookingCode)
    {
        $booking = EventBooking::where('booking_code', $bookingCode)
            ->where('payment_status', 'pending')
            ->firstOrFail();

        $tempItems = session('booking_temp_items', []);

        return view('pages.checkout.pembayaran', compact('booking', 'tempItems'));
    }

    // Konfirmasi Pembayaran (sementara manual / nanti diganti callback payment gateway)
    public function konfirmasiPembayaran(Request $request, string $bookingCode)
    {
        $booking = EventBooking::where('booking_code', $bookingCode)
            ->where('payment_status', 'pending')
            ->firstOrFail();

        $tempItems = session('booking_temp_items', []);

        if (empty($tempItems)) {
            return redirect()->route('home')->with('error', 'Sesi booking sudah habis.');
        }

        // Update status jadi paid
        $booking->update([
            'payment_status' => 'paid',
            'paid_at' => now(),
        ]);

        // Generate tiket digital + QR payload
        foreach ($tempItems as $item) {
            for ($i = 0; $i < $item['qty']; $i++) {
                $ticketCode = 'TKT-' . strtoupper(Str::random(10));

                EventTicketItem::create([
                    'booking_id'     => $booking->id,
                    'ticket_type_id' => $item['ticket_type_id'],
                    'ticket_code'    => $ticketCode,
                    'qr_payload'     => json_encode([
                        'ticket_code'  => $ticketCode,
                        'booking_code' => $booking->booking_code,
                        'gate'         => $item['gate_access'] ?? 'Gate Utama',
                        'holder'       => $booking->customer_name,
                    ]),
                    'holder_name'    => $booking->customer_name,
                    'gate_assigned'  => $item['gate_access'] ?? 'Gate Utama',
                    'check_in_status'=> 'not_used',
                ]);

                // Update sold_count
                EventTicketType::where('id', $item['ticket_type_id'])->increment('sold_count');
            }
        }

        // Bersihkan session
        session()->forget(['booking_temp_items', 'booking_id']);

        return redirect()->route('checkout.etiket', $booking->booking_code);
    }

    // STEP 4: E-Tiket Digital
    public function eTiket(string $bookingCode)
    {
        $booking = EventBooking::where('booking_code', $bookingCode)
            ->where('payment_status', 'paid')
            ->with(['items.ticketType'])
            ->firstOrFail();

        return view('pages.checkout.etiket', compact('booking'));
    }
}
