<?php

namespace App\Http\Controllers\Pengelola;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Ulasan;

/** UC-15 Dashboard pengelola wisata (FR-18) */
class DashboardController extends Controller
{
    public function index()
    {
        $uid = auth()->id();
        $destinasi = auth()->user()->destinasiDikelola()->with(['kategori', 'sampul'])->latest()->get();
        $ids = $destinasi->pluck('id');
        return view('pengelola.dashboard', [
            'destinasi' => $destinasi,
            'ulasanTerbaru' => Ulasan::where('jenis', 'wisata')->whereIn('referensi_id', $ids)->tampil()->with('ulasanable')->latest()->take(6)->get(),
            // Integrasi Modul Event: event di destinasi saya
            'eventDiDestinasi' => Event::with('wisata')->whereIn('wisata_id', $ids)->whereIn('status', ['terbit', 'menunggu'])
                ->where('tanggal_selesai', '>=', now())->orderBy('tanggal_mulai')->get(),
            'rataRating' => round((float) $destinasi->where('jumlah_ulasan', '>', 0)->avg('rating_rata'), 1),
            'totalUlasan' => $destinasi->sum('jumlah_ulasan'),
        ]);
    }
}
