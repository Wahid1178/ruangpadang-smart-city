<?php

namespace App\Http\Controllers;

use App\Models\Destinasi;
use App\Models\Event;
use App\Models\Kategori;
use App\Models\UlasanWisata;
use App\Services\GeoService;
use App\Support\Kartu;
use Illuminate\Http\Request;

/** MODUL WISATA — halaman publik (laporan Clarissa UC-03 s.d. UC-06, UC-16; FR-03..FR-08, FR-19). */
class DestinasiController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q'));
        $kategori = $request->query('kategori');
        $kecamatan = trim((string) $request->query('kecamatan'));
        $urut = $request->query('urut', 'rating');

        $destinasi = Destinasi::publik()->with(['kategori', 'sampul'])
            ->when($q !== '', fn ($w) => $w->where(fn ($x) => $x->where('nama', 'like', "%{$q}%")
                ->orWhere('alamat', 'like', "%{$q}%")->orWhere('deskripsi', 'like', "%{$q}%")))
            ->when($kategori, fn ($w) => $w->whereHas('kategori', fn ($k) => $k->where('slug', $kategori)))
            ->when($kecamatan !== '', fn ($w) => $w->where('alamat', 'like', "%{$kecamatan}%"))
            ->when($urut === 'rating', fn ($w) => $w->orderByDesc('rating_rata')->orderByDesc('jumlah_ulasan'))
            ->when($urut === 'ulasan', fn ($w) => $w->orderByDesc('jumlah_ulasan'))
            ->when($urut === 'nama', fn ($w) => $w->orderBy('nama'))
            ->when($urut === 'terbaru', fn ($w) => $w->latest())
            ->paginate(9)->withQueryString();

        return view('wisata.index', [
            'destinasi' => $destinasi,
            'kartu' => $destinasi->getCollection()->map(fn ($d) => Kartu::wisata($d)),
            'kategori' => Kategori::withCount(['destinasi' => fn ($x) => $x->publik()])->orderBy('nama')->get(),
            'q' => $q,
            'kategoriAktif' => $kategori,
            'kecamatan' => $kecamatan,
            'urut' => $urut,
        ]);
    }

    public function show(Destinasi $destinasi, GeoService $geo)
    {
        $user = auth()->user();
        // Destinasi yang belum publik hanya boleh dilihat admin / pengelolanya (pratinjau).
        if (! ($destinasi->status_verifikasi === 'disetujui' && $destinasi->is_published)) {
            abort_unless($user && ($user->role === 'admin' || (int) $destinasi->pengelola_id === (int) $user->id), 404);
        }

        $destinasi->load(['kategori', 'foto', 'pengelola']);

        $basis = UlasanWisata::jenis('wisata')->where('referensi_id', $destinasi->id);

        // FR-19: event terbit yang berlokasi di destinasi ini + event, kuliner, wisata terdekat.
        $eventDiSini = Event::mendatang()->with('ticketTypes')->where('destinasi_id', $destinasi->id)
            ->orderBy('start_date')->get()->map(fn ($e) => Kartu::event($e));

        return view('wisata.show', [
            'd' => $destinasi,
            'ulasan' => (clone $basis)->tampil()->with('user')->latest()->paginate(5)->withQueryString(),
            'ulasanSaya' => $user ? (clone $basis)->where('user_id', $user->id)->first() : null,
            'distribusi' => (clone $basis)->tampil()->selectRaw('rating, COUNT(*) as n')->groupBy('rating')->pluck('n', 'rating'),
            'eventDiSini' => $eventDiSini,
            'sekitar' => [
                'kuliner' => $geo->kulinerTerdekat($destinasi->latitude, $destinasi->longitude, 2, 4),
                'event' => $geo->eventTerdekat($destinasi->latitude, $destinasi->longitude, 2, 4)
                    ->reject(fn ($e) => $eventDiSini->pluck('id')->contains($e['id']))->values(),
                'wisata' => $geo->wisataTerdekat($destinasi->latitude, $destinasi->longitude, 5, 4, $destinasi->id),
            ],
        ]);
    }

    /** FR-21: data destinasi terpublikasi (baca-saja) untuk Modul Event & Kuliner. */
    public function api()
    {
        return response()->json(
            Destinasi::publik()->orderBy('nama')->get(['id', 'nama', 'slug', 'alamat', 'latitude', 'longitude', 'rating_rata'])
        );
    }
}
