<?php

namespace App\Http\Controllers;

use App\Models\Destinasi;
use App\Models\Event;
use App\Models\Laporan;
use App\Models\Usaha;
use App\Support\Kartu;
use Illuminate\Support\Facades\Schema;

/** Beranda: rekomendasi terpadu Wisata + Kuliner + Event (semua kartu bergambar). */
class HomeController extends Controller
{
    public function index()
    {
        $wisataList = Destinasi::publik()->with(['kategori', 'sampul'])
            ->orderByDesc('rating_rata')->orderByDesc('jumlah_ulasan')
            ->take(12)->get()
            ->map(fn ($d) => Kartu::wisata($d))->values();

        $kulinerList = Usaha::publik()->with('menuPublik')
            ->orderByDesc('jumlah_ulasan')->orderByDesc('rating_rata')
            ->take(12)->get()
            ->map(fn ($u) => Kartu::kuliner($u))->values();

        $eventList = Event::mendatang()->with('ticketTypes')
            ->orderBy('start_date')
            ->take(12)->get()
            ->map(fn ($e) => Kartu::event($e))->values();

        $stats = [
            'destinasi' => Destinasi::publik()->count(),
            'kuliner' => Usaha::publik()->count(),
            'event' => Event::mendatang()->count(),
            'laporan' => Schema::hasTable('laporans') ? Laporan::count() : 0,
        ];

        return view('pages.home', compact('wisataList', 'kulinerList', 'eventList', 'stats'));
    }
}
