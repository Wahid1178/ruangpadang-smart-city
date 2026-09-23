<?php

namespace App\Http\Controllers;

use App\Models\Destinasi;
use App\Models\RetribusiBooking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class RetribusiController extends Controller
{
    /**
     * STEP 1
     * Pilih jumlah tiket retribusi
     */
    public function step1(Destinasi $destinasi)
    {
        if ($destinasi->is_gratis || $destinasi->harga_tiket <= 0) {
            return back()->with(
                'error',
                'Destinasi ini tidak memiliki tiket berbayar.'
            );
        }

        return view(
            'pages.checkout.retribusi.step1',
            compact('destinasi')
        );
    }

    /**
     * Simpan pilihan jumlah tiket
     */
    public function storeStep1(
        Request $request,
        Destinasi $destinasi
    ) {
        $validated = $request->validate([
            'quantity' => [
                'required',
                'integer',
                'min:1',
                'max:20',
            ],
        ]);

        $quantity = $validated['quantity'];

        $harga = $destinasi->harga_tiket;

        $total = $harga * $quantity;

        session([
            'retribusi_checkout' => [
                'destinasi_id' => $destinasi->id,
                'destinasi_slug' => $destinasi->slug,
                'destinasi_nama' => $destinasi->nama,
                'quantity' => $quantity,
                'harga_satuan' => $harga,
                'total' => $total,
            ],
        ]);

        return redirect()->route(
            'retribusi.step2'
        );
    }

    /**
     * STEP 2
     * Data pemesan
     */
    public function step2()
    {
        if (!session()->has('retribusi_checkout')) {
            return redirect()
                ->route('destinasi.index')
                ->with(
                    'error',
                    'Silakan pilih destinasi terlebih dahulu.'
                );
        }

        $checkout = session('retribusi_checkout');

        return view(
            'pages.checkout.retribusi.step2',
            compact('checkout')
        );
    }

    /**
     * Simpan data pemesan
     */
    public function storeStep2(Request $request)
{
    if (!session()->has('retribusi_checkout')) {
        return redirect()
            ->route('destinasi.index')
            ->with('error', 'Silakan pilih tiket terlebih dahulu.');
    }

    $validated = $request->validate([
        'nama' => 'required|string|max:150',
        'nik' => 'required|string|size:16',
        'email' => 'required|email|max:150',
        'phone' => 'required|string|max:20',
    ]);

    $checkout = session('retribusi_checkout');

    $checkout['pemesan'] = $validated;

    session([
        'retribusi_checkout' => $checkout
    ]);

    return redirect()->route('retribusi.pembayaran');
}

    /**
     * STEP 3
     * Pembayaran QRIS
     */
    public function pembayaran()
{
    if (!session()->has('retribusi_checkout')) {
        return redirect()->route('destinasi.index');
    }

    $checkout = session('retribusi_checkout');

    return view('pages.checkout.retribusi.pembayaran', compact('checkout'));
}

    /**
     * Proses pembayaran
     *
     * Saat ini simulasi pembayaran berhasil.
     */
    public function prosesPembayaran(Request $request)
{
    if (!session()->has('retribusi_checkout')) {
        return redirect()->route('destinasi.index')
            ->with('error', 'Sesi checkout sudah berakhir.');
    }

    $checkout = session('retribusi_checkout');

    DB::beginTransaction();

    try {
        $bookingCode = 'RET-' . strtoupper(Str::random(8));

        $booking = RetribusiBooking::create([
            'destinasi_id' => $checkout['destinasi_id'],
            'booking_code' => $bookingCode,

            'nama_pemesan' => $checkout['pemesan']['nama'] ?? 'Pemesan',
            'nik' => $checkout['pemesan']['nik'] ?? '',
            'email' => $checkout['pemesan']['email'] ?? '',
            'phone' => $checkout['pemesan']['phone'] ?? '',

            'quantity' => $checkout['quantity'],
            'harga_satuan' => 0,
            'total_amount' => $checkout['total'],

            'payment_method' => 'qris',
            'payment_status' => 'paid',
            'paid_at' => now(),
            'status' => 'confirmed',
        ]);

        DB::commit();

        session()->forget('retribusi_checkout');

        return redirect()->route('retribusi.etiket', [
            'booking_code' => $bookingCode
        ]);

    } catch (\Throwable $e) {

        DB::rollBack();

        return back()->with(
            'error',
            'Pembayaran gagal diproses. Silakan coba lagi.'
        );
    }
}

    /**
     * STEP 4
     * E-Retribusi
     */
    public function etiket(string $booking_code)
    {
        $booking = RetribusiBooking::with('destinasi')
            ->where('booking_code', $booking_code)
            ->firstOrFail();

        return view(
            'pages.checkout.retribusi.etiket',
            compact('booking')
        );
    }
}
