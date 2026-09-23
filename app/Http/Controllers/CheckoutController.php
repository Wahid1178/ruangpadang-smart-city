<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\EventTicketType;
use App\Models\EventBooking;
use App\Models\EventTicketItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    /**
     * STEP 1 - Pilih Tiket
     */
    public function step1(Event $event)
    {
        $ticketTypes = $event->ticketTypes()
            ->where('quota', '>', DB::raw('sold_count'))
            ->get();

        return view(
            'pages.checkout.step1',
            compact('event', 'ticketTypes')
        );
    }

    /**
     * Simpan pilihan tiket ke session
     */
    public function storeStep1(Request $request, Event $event)
    {
        $request->validate([
            'quantities' => 'required|array',
            'quantities.*' => 'integer|min:0',
        ]);

        $quantities = array_filter(
            $request->quantities,
            fn ($qty) => $qty > 0
        );

        if (empty($quantities)) {
            return back()->with(
                'error',
                'Pilih minimal 1 tiket.'
            );
        }

        $items = [];
        $total = 0;

        foreach ($quantities as $ticketTypeId => $qty) {

            $type = EventTicketType::findOrFail($ticketTypeId);

            if ($type->event_id !== $event->id) {
                abort(403);
            }

            $available = $type->quota - $type->sold_count;

            if ($qty > $available) {
                return back()->with(
                    'error',
                    "Kuota {$type->name} tidak mencukupi."
                );
            }

            $subtotal = $type->price * $qty;

            $total += $subtotal;

            $items[] = [
                'ticket_type_id' => $type->id,
                'name' => $type->name,
                'price' => $type->price,
                'quantity' => $qty,
                'subtotal' => $subtotal,
            ];
        }

        session([
            'checkout' => [
                'event_id' => $event->id,
                'event_slug' => $event->slug,
                'event_title' => $event->title,
                'items' => $items,
                'total' => $total,
            ],
        ]);

        return redirect()->route('checkout.step2');
    }

    /**
     * STEP 2 - Data Pemesan
     */
    public function step2()
    {
        if (!session()->has('checkout')) {
            return redirect()
                ->route('event.index')
                ->with(
                    'error',
                    'Silakan pilih tiket terlebih dahulu.'
                );
        }

        $checkout = session('checkout');

        return view(
            'pages.checkout.step2',
            compact('checkout')
        );
    }

    /**
     * Simpan data pemesan
     */
    public function storeStep2(Request $request)
    {
        if (!session()->has('checkout')) {
            return redirect()->route('event.index');
        }

        $validated = $request->validate([
            'nama' => 'required|string|max:150',
            'nik' => 'required|string|size:16',
            'email' => 'required|email|max:150',
            'phone' => 'required|string|max:20',
        ]);

        $checkout = session('checkout');

        $checkout['pemesan'] = $validated;

        session([
            'checkout' => $checkout,
        ]);

        return redirect()->route('checkout.pembayaran');
    }

    /**
     * STEP 3 - Halaman Pembayaran QRIS
     */
    public function pembayaran()
    {
        if (!session()->has('checkout.pemesan')) {
            return redirect()->route('checkout.step2');
        }

        $checkout = session('checkout');

        return view(
            'pages.checkout.pembayaran',
            compact('checkout')
        );
    }

    /**
     * Proses pembayaran
     *
     * Saat ini masih simulasi pembayaran QRIS berhasil.
     */
    public function prosesPembayaran(Request $request)
    {
        if (!session()->has('checkout.pemesan')) {
            return redirect()->route('checkout.step2');
        }

        $checkout = session('checkout');

        DB::beginTransaction();

        try {

            $bookingCode = 'RP-' . strtoupper(
                Str::random(8)
            );

            $booking = EventBooking::create([
                'event_id' => $checkout['event_id'],
                'booking_code' => $bookingCode,
                'nama_pemesan' => $checkout['pemesan']['nama'],
                'nik' => $checkout['pemesan']['nik'],
                'email' => $checkout['pemesan']['email'],
                'phone' => $checkout['pemesan']['phone'],
                'total_amount' => $checkout['total'],
                'payment_method' => 'qris',
                'payment_status' => 'paid',
                'paid_at' => now(),
                'status' => 'confirmed',
            ]);

            foreach ($checkout['items'] as $item) {

                EventTicketItem::create([
                    'booking_id' => $booking->id,
                    'ticket_type_id' => $item['ticket_type_id'],
                    'quantity' => $item['quantity'],
                    'price' => $item['price'],
                    'subtotal' => $item['subtotal'],
                ]);

                EventTicketType::where(
                    'id',
                    $item['ticket_type_id']
                )->increment(
                    'sold_count',
                    $item['quantity']
                );
            }

            DB::commit();

            session()->forget('checkout');

            return redirect()->route(
                'checkout.etiket',
                ['booking_code' => $bookingCode]
            );

        } catch (\Exception $e) {

            DB::rollBack();

            return back()->with(
                'error',
                'Gagal memproses pembayaran. Silakan coba lagi.'
            );
        }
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

        return view(
            'pages.checkout.etiket',
            compact('booking')
        );
    }
}
