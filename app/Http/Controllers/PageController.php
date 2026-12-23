<?php

namespace App\Http\Controllers;

use App\Models\Destinasi;
use App\Models\Event;
use App\Models\Usaha;
use App\Support\Kartu;

/** Halaman terpadu lintas modul: peta Wisata + Kuliner + Event, dan panduan wisata yang bisa dicetak. */
class PageController extends Controller
{
    public function peta()
    {
        $wisata = Destinasi::publik()->with(['kategori', 'sampul'])->get()->map(fn ($d) => Kartu::wisata($d));
        $kuliner = Usaha::publik()->with('menuPublik')->whereNotNull('latitude')->get()->map(fn ($u) => Kartu::kuliner($u));
        $event = Event::mendatang()->with('ticketTypes')->whereNotNull('latitude')->get()->map(fn ($e) => Kartu::event($e));

        $marker = fn ($k) => ['lat' => $k['lat'], 'lng' => $k['lng'], 'nama' => $k['judul'], 'jenis' => $k['jenis'],
            'url' => $k['url'], 'kategori' => $k['label'] . ' · ' . $k['badge'], 'rating' => $k['rating'], 'gambar' => $k['foto']];

        return view('peta', [
            'jumlah' => ['wisata' => $wisata->count(), 'kuliner' => $kuliner->count(), 'event' => $event->count()],
            'markers' => $wisata->concat($kuliner)->concat($event)->map($marker)->values(),
        ]);
    }

    /** Panduan "3 Hari Eksplorasi Padang" — disusun otomatis dari data ketiga modul; dicetak/simpan PDF via browser. */
    public function panduan()
    {
        return view('pages.panduan', [
            'wisata' => Destinasi::publik()->with(['kategori', 'sampul'])->orderByDesc('rating_rata')->take(9)->get(),
            'kuliner' => Usaha::publik()->with('menuPublik')->orderByDesc('rating_rata')->orderByDesc('jumlah_ulasan')->take(9)->get(),
            'event' => Event::mendatang()->orderBy('start_date')->take(6)->get(),
        ]);
    }
}
