<?php

namespace App\Http\Controllers\Pengelola;

use App\Http\Controllers\Concerns\KelolaDestinasi;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreDestinasiRequest;
use App\Models\Destinasi;
use App\Models\Event;
use App\Models\Kategori;
use App\Models\UlasanWisata;
use App\Services\GeoService;
use Illuminate\Support\Facades\Storage;

/**
 * UC-09 Pengelola mengelola destinasi miliknya.
 * Setiap tambah/ubah -> status kembali 'menunggu' & tidak tampil sampai disetujui admin (FR-12, FR-16).
 */
class DestinasiController extends Controller
{
    use KelolaDestinasi;

    private function milik(Destinasi $d): void
    {
        abort_unless((int) $d->pengelola_id === (int) auth()->id(), 403);
    }

    public function dashboard()
    {
        $destinasi = auth()->user()
            ->destinasiDikelola()
            ->with(['kategori', 'sampul'])
            ->latest()
            ->get();

        $destinasiIds = $destinasi->pluck('id');

        $totalUlasan = (int) $destinasi->sum('jumlah_ulasan');
        $rataRating  = $totalUlasan > 0
            ? (float) ($destinasi->sum(fn ($d) => (float) $d->rating_rata * (int) $d->jumlah_ulasan) / $totalUlasan)
            : (float) ($destinasi->avg('rating_rata') ?? 0);

        // Ulasan wisata tersimpan di tabel `ulasan` (jenis = wisata)
        $ulasanTerbaru = UlasanWisata::jenis('wisata')->whereIn('referensi_id', $destinasiIds)
            ->latest()->take(5)->get();

        // Integrasi Modul Event: event yang diselenggarakan di destinasi milik pengelola
        $eventDiDestinasi = Event::whereIn('destinasi_id', $destinasiIds)->with('destinasi')
            ->latest('start_date')->get();

        // Integrasi Modul Kuliner: usaha terverifikasi di sekitar destinasi (radius 1 km)
        $geo = app(GeoService::class);
        $kulinerSekitar = $destinasi->mapWithKeys(fn ($d) => [$d->id => $geo->kulinerTerdekat($d->latitude, $d->longitude, 1, 3)]);

        return view('pengelola.dashboard', compact(
            'destinasi',
            'rataRating',
            'totalUlasan',
            'ulasanTerbaru',
            'eventDiDestinasi',
            'kulinerSekitar'
        ));
    }

    public function index()
    {
        $destinasi = auth()->user()
            ->destinasiDikelola()
            ->with(['kategori', 'sampul'])
            ->latest()
            ->paginate(10);

        return view('pengelola.destinasi.index', compact('destinasi'));
    }

    public function create()
    {
        return view('pengelola.destinasi.form', [
            'd'        => new Destinasi(),
            'kategori' => Kategori::orderBy('nama')->get(),
        ]);
    }

    public function store(StoreDestinasiRequest $request)
    {
        $this->simpanDestinasi($request, new Destinasi(), [
            'pengelola_id'      => $request->user()->id,
            'created_by'        => $request->user()->id,
            'status_verifikasi' => 'menunggu',
            'is_published'      => false,
        ]);

        return redirect()
            ->route('pengelola.destinasi.index')
            ->with('success', 'Destinasi diajukan dan menunggu verifikasi admin.');
    }

    public function edit(Destinasi $destinasi)
    {
        $this->milik($destinasi);

        return view('pengelola.destinasi.form', [
            'd'        => $destinasi->load('foto'),
            'kategori' => Kategori::orderBy('nama')->get(),
        ]);
    }

    public function update(StoreDestinasiRequest $request, Destinasi $destinasi)
    {
        $this->milik($destinasi);

        $this->simpanDestinasi($request, $destinasi, [
            'status_verifikasi'  => 'menunggu',
            'is_published'       => false,
            'catatan_verifikasi' => null,
        ]);

        return redirect()
            ->route('pengelola.destinasi.index')
            ->with('success', 'Perubahan diajukan ulang untuk verifikasi admin.');
    }

    public function destroy(Destinasi $destinasi)
    {
        $this->milik($destinasi);

        foreach ($destinasi->foto as $f) {
            if (! str_starts_with($f->path, 'images/')) {
                Storage::disk('public')->delete($f->path);
            }
        }

        $destinasi->ulasan()->delete();
        $destinasi->delete();

        return back()->with('success', 'Destinasi dihapus.');
    }
}
