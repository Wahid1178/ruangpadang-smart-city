<?php

namespace App\Http\Controllers;

use App\Models\MakananKhas;
use App\Models\UlasanWisata;
use App\Models\Usaha;
use App\Services\GeoService;
use App\Support\Kartu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * MODUL KULINER — halaman publik (laporan Bulan Derby):
 * UC-03 Mencari & memfilter usaha (FR-01, FR-04, FR-05), UC-04 Detail usaha & peta (FR-02, FR-06),
 * UC-10 Katalog makanan khas (FR-03), FR-11 daftar ulasan & rating.
 */
class KulinerController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q'));
        $kecamatan = trim((string) $request->query('kecamatan'));
        $makanan = $request->query('makanan');
        $rating = (float) $request->query('rating', 0);
        $urut = $request->query('urut', 'populer');

        $usaha = Usaha::publik()->with('menuPublik')
            ->when($q !== '', fn ($w) => $w->where(fn ($x) => $x->where('nama', 'like', "%{$q}%")
                ->orWhere('alamat', 'like', "%{$q}%")->orWhere('kategori', 'like', "%{$q}%")
                ->orWhereHas('menus', fn ($m) => $m->where('status', 'disetujui')->where('nama', 'like', "%{$q}%"))))
            ->when($kecamatan !== '', fn ($w) => $w->where('kecamatan', $kecamatan))
            ->when($makanan, fn ($w) => $w->whereHas('menus', fn ($m) => $m->where('status', 'disetujui')
                ->whereHas('makananKhas', fn ($k) => $k->where('slug', $makanan))))
            ->when($rating > 0, fn ($w) => $w->where('rating_rata', '>=', $rating))
            ->when($urut === 'populer', fn ($w) => $w->orderByDesc('jumlah_ulasan')->orderByDesc('rating_rata'))
            ->when($urut === 'rating', fn ($w) => $w->orderByDesc('rating_rata')->orderByDesc('jumlah_ulasan'))
            ->when($urut === 'nama', fn ($w) => $w->orderBy('nama'))
            ->when($urut === 'terbaru', fn ($w) => $w->latest())
            ->paginate(12)->withQueryString();

        return view('kuliner.index', [
            'usaha' => $usaha,
            'kartu' => $usaha->getCollection()->map(fn ($u) => Kartu::kuliner($u)),
            'daftarKecamatan' => Usaha::KECAMATAN,
            'makananKhas' => MakananKhas::orderBy('nama')->get(),
            'q' => $q, 'kecamatan' => $kecamatan, 'makananAktif' => $makanan, 'rating' => $rating, 'urut' => $urut,
        ]);
    }

    public function show(Usaha $usaha, GeoService $geo)
    {
        $user = auth()->user();
        if ($usaha->status_verifikasi !== 'disetujui') {
            abort_unless($user && ($user->role === 'admin' || (int) $usaha->user_id === (int) $user->id), 404);
        }

        $usaha->load(['menuPublik.makananKhas', 'pemilik']);
        $basis = UlasanWisata::jenis('kuliner')->where('referensi_id', $usaha->id);

        // Integrasi Modul Event: event yang diikuti usaha + promo voucher aktifnya.
        $eventDiikuti = $usaha->events()->mendatang()->with('ticketTypes')->orderBy('start_date')->get();
        $promo = collect();
        if (Schema::hasTable('vouchers')) {
            $promo = DB::table('vouchers')->join('events', 'vouchers.event_id', '=', 'events.id')
                ->where('vouchers.usaha_id', $usaha->id)->where('vouchers.aktif', 1)
                ->select('vouchers.kode', 'vouchers.nama', 'vouchers.deskripsi', 'vouchers.diskon', 'events.title as event', 'events.slug as event_slug')
                ->get();
        }

        return view('kuliner.show', [
            'u' => $usaha,
            'ulasan' => (clone $basis)->tampil()->with('user')->latest()->paginate(5)->withQueryString(),
            'ulasanSaya' => $user ? (clone $basis)->where('user_id', $user->id)->first() : null,
            'distribusi' => (clone $basis)->tampil()->selectRaw('rating, COUNT(*) as n')->groupBy('rating')->pluck('n', 'rating'),
            'eventDiikuti' => $eventDiikuti->map(fn ($e) => Kartu::event($e)),
            'promo' => $promo,
            'sekitar' => [
                'wisata' => $geo->wisataTerdekat($usaha->latitude, $usaha->longitude, 2, 4),
                'event' => $geo->eventTerdekat($usaha->latitude, $usaha->longitude, 2, 4),
                'kuliner' => $geo->kulinerTerdekat($usaha->latitude, $usaha->longitude, 1.5, 4, $usaha->id),
            ],
        ]);
    }

    /** UC-10 katalog makanan khas Minang. */
    public function makanan()
    {
        return view('kuliner.makanan', [
            'makanan' => MakananKhas::withCount(['menus' => fn ($m) => $m->where('status', 'disetujui')
                ->whereHas('usaha', fn ($u) => $u->publik())])->orderBy('nama')->get(),
        ]);
    }

    public function makananShow(MakananKhas $makanan)
    {
        $usaha = Usaha::publik()->with('menuPublik')
            ->whereHas('menus', fn ($m) => $m->where('status', 'disetujui')->where('makanan_khas_id', $makanan->id))
            ->orderByDesc('rating_rata')->get();

        return view('kuliner.makanan-show', [
            'm' => $makanan,
            'kartu' => $usaha->map(fn ($u) => Kartu::kuliner($u)),
            'lainnya' => MakananKhas::where('id', '!=', $makanan->id)->inRandomOrder()->take(4)->get(),
        ]);
    }
}
