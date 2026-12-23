<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\EventBooking;
use App\Models\Kuliner;
use App\Models\Ulasan;
use App\Models\Wisata;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class UlasanController extends Controller
{
    protected array $tipeModel = [
        'kuliner' => Kuliner::class,
        'wisata'  => Wisata::class,
        'event'   => Event::class,
    ];

    public function create(string $tipe, string $slug)
    {
        // Ulasan wisata & kuliner ditulis langsung di halaman detail (form + rating ringkasan).
        if ($tipe === 'wisata') {
            return redirect()->to(route('wisata.show', $slug) . '#ulasan');
        }
        if ($tipe === 'kuliner') {
            $id = \App\Models\Usaha::where('slug', $slug)->orWhere('id', $slug)->value('id');
            abort_unless($id, 404);

            return redirect()->to(route('kuliner.show', $id) . '#ulasan');
        }

        abort_unless(array_key_exists($tipe, $this->tipeModel), 404);

        if ($tipe !== 'event' && ! Auth::check()) {
            return redirect()->route('login');
        }

        $model = $this->tipeModel[$tipe]::where('slug', $slug)->firstOrFail();

        return view('pages.ulasan.create', [
            'objek' => $model,
            'tipe'  => $tipe,
        ]);
    }

    public function store(Request $request)
    {
        // Normalisasi CRLF -> LF agar hitungan panjang karakter (1000 vs 1001) persis sama dengan browser
        if ($request->has('isi')) {
            $request->merge([
                'isi' => str_replace(["\r\n", "\r"], "\n", (string) $request->input('isi')),
            ]);
        }

        $isEventRequest = $request->input('ulasanable_type') === Event::class
            || $request->input('tipe') === 'event';

        if (! $isEventRequest && ! Auth::check()) {
            return redirect()->route('login');
        }

        $rules = [
            'ulasanable_id'   => 'required|integer',
            'ulasanable_type' => 'required|string',
            'rating'          => 'required|integer|min:1|max:5',
            'judul'           => ($isEventRequest ? 'nullable' : 'required') . '|string|max:150',
            'isi'             => 'required|string|min:' . ($isEventRequest ? '1' : '50') . '|max:1000',
            'waktu_kunjungan' => 'nullable|string|max:100',
            'pengeluaran'     => 'nullable|in:kurang_25k,25k_50k,50k_100k,lebih_100k',
            'rombongan'       => 'nullable|in:keluarga,pasangan,solo,komunitas,dinas',
        ];

        if ($isEventRequest) {
            $rules['ticket_code'] = 'required|string|max:100';
            $rules['email']       = 'required|email|max:150';
        }

        $messages = [
            'ticket_code.required' => 'Kode tiket / kode booking wajib diisi.',
            'email.required'       => 'Email pemesan wajib diisi.',
            'email.email'          => 'Format email pemesan tidak valid.',
            'rating.required'      => 'Rating wajib dipilih (1 sampai 5 bintang).',
            'rating.integer'       => 'Rating harus berupa angka bulat 1 sampai 5.',
            'rating.min'           => 'Rating minimal adalah 1 bintang.',
            'rating.max'           => 'Rating maksimal adalah 5 bintang.',
            'isi.required'         => 'Komentar ulasan tidak boleh kosong.',
            'isi.min'              => 'Komentar ulasan minimal :min karakter.',
            'isi.max'              => 'Komentar ulasan tidak boleh lebih dari 1.000 karakter.',
        ];

        $validated = $request->validate($rules, $messages);

        abort_unless(in_array($validated['ulasanable_type'], $this->tipeModel, true), 403);

        if ($isEventRequest) {
            $event = Event::findOrFail($validated['ulasanable_id']);
            $kode  = strtoupper(trim($validated['ticket_code']));
            $email = strtolower(trim($validated['email']));

            $verified = $this->verifyEventTicket($event->id, $kode, $email);

            if (! $verified) {
                return back()
                    ->withInput()
                    ->with('error', 'Tiket tidak valid atau email tidak sesuai dengan data pendaftaran event ini.');
            }

            // Cek apakah tiket ini sudah pernah dipakai untuk mengulas
            $alreadyReviewed = Ulasan::where('ulasanable_type', Event::class)
                ->where('ulasanable_id', $event->id)
                ->where(function ($q) use ($verified) {
                    $q->where('ticket_code', $verified['canonical_code']);
                    if (! empty($verified['booking_code']) && $verified['booking_code'] !== $verified['canonical_code']) {
                        $q->orWhere('ticket_code', $verified['booking_code']);
                    }
                })
                ->exists();

            if ($alreadyReviewed) {
                return back()
                    ->withInput()
                    ->with('error', 'Tiket ini sudah pernah memberi ulasan. Hanya satu ulasan per tiket yang diperbolehkan.');
            }

            Ulasan::create([
                'user_id'         => Auth::id(),
                'ulasanable_id'   => $event->id,
                'ulasanable_type' => Event::class,
                'booking_id'      => $verified['booking_id'],
                'ticket_code'     => $verified['canonical_code'],
                'reviewer_name'   => $verified['reviewer_name'],
                'reviewer_email'  => $email,
                'rating'          => (int) $validated['rating'],
                'judul'           => trim((string) ($validated['judul'] ?? '')) ?: 'Ulasan Peserta',
                'isi'             => $validated['isi'],
                'status'          => 'terbit',
            ]);

            return redirect()
                ->to(route('event.show', $event->slug) . '#ulasan-event')
                ->with('success', 'Terima kasih! Ulasan Anda berhasil dikirim dan tampil pada detail event.');
        }

        Ulasan::create([
            'user_id'         => Auth::id(),
            'ulasanable_id'   => $validated['ulasanable_id'],
            'ulasanable_type' => $validated['ulasanable_type'],
            'rating'          => (int) $validated['rating'],
            'judul'           => $validated['judul'],
            'isi'             => $validated['isi'],
            'waktu_kunjungan' => $validated['waktu_kunjungan'] ?? null,
            'pengeluaran'     => $validated['pengeluaran'] ?? null,
            'rombongan'       => $validated['rombongan'] ?? null,
            'status'          => 'pending',
        ]);

        return redirect()->back()->with('success', 'Ulasan berhasil dikirim dan menunggu moderasi.');
    }

    /**
     * Memverifikasi kepemilikan tiket terbit (lunas atau gratis) untuk event tertentu.
     */
    private function verifyEventTicket(int $eventId, string $kode, string $email): ?array
    {
        $booking       = null;
        $matchedItem   = null;
        $canonicalCode = $kode;

        if (Schema::hasTable('event_ticket_items')) {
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
                $booking = EventBooking::where('id', $matchedItem->{$fkCol})
                    ->where('event_id', $eventId)
                    ->first();
                $canonicalCode = strtoupper((string) ($matchedItem->ticket_code ?? $matchedItem->code ?? $kode));
            }
        }

        if (! $booking) {
            $booking = EventBooking::whereRaw('UPPER(booking_code) = ?', [$kode])
                ->where('event_id', $eventId)
                ->first();
        }

        if (! $booking) {
            return null;
        }

        // Pastikan tiket sudah terbit (lunas atau gratis)
        $isIssued = $booking->payment_status === 'paid' || (float) ($booking->total_amount ?? 0) <= 0;
        if (! $isIssued) {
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

        $reviewerName = $matchedItem->holder_name
            ?? $booking->customer_name
            ?? $booking->nama_pemesan
            ?? 'Peserta Event';

        return [
            'booking_id'     => $booking->id,
            'booking_code'   => strtoupper((string) $booking->booking_code),
            'canonical_code' => $canonicalCode,
            'reviewer_name'  => $reviewerName,
        ];
    }
}
