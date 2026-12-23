<?php

namespace App\Http\Controllers;

use App\Models\Destinasi;
use App\Models\UlasanWisata;
use App\Models\Usaha;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * Ulasan & rating Wisata (laporan Clarissa UC-07/UC-08) dan Kuliner (laporan Bulan UC-05).
 * Satu ulasan per pengguna per objek; rating rata-rata dihitung ulang dalam transaksi yang sama.
 */
class UlasanWisataController extends Controller
{
    public const PERAN_PENGULAS = ['wisatawan', 'pengunjung', 'warga', 'user'];

    /** Panjang minimal komentar: wisata 10 karakter (Tabel 3.36), kuliner 20 karakter (Tabel 3.27). */
    private const MIN = ['wisata' => 10, 'kuliner' => 20];

    public function store(Request $request, Destinasi $destinasi): RedirectResponse
    {
        abort_unless($destinasi->status_verifikasi === 'disetujui' && $destinasi->is_published, 404);

        return $this->simpan($request, 'wisata', $destinasi);
    }

    public function storeKuliner(Request $request, Usaha $usaha): RedirectResponse
    {
        abort_unless($usaha->status_verifikasi === 'disetujui', 404);

        return $this->simpan($request, 'kuliner', $usaha);
    }

    public function update(Request $request, UlasanWisata $ulasan): RedirectResponse
    {
        abort_unless(in_array($ulasan->jenis, ['wisata', 'kuliner'], true) && (int) $ulasan->user_id === (int) $request->user()?->id, 403);
        $data = $this->validasi($request, $ulasan->jenis);

        DB::transaction(function () use ($ulasan, $data) {
            $ulasan->update(['rating' => $data['rating'], 'komentar' => $data['komentar']]);
            $ulasan->sinkronRatingObjek();
        });

        return back()->with('success', 'Ulasan Anda berhasil diperbarui.');
    }

    public function destroy(Request $request, UlasanWisata $ulasan): RedirectResponse
    {
        $user = $request->user();
        abort_unless($user && ((int) $ulasan->user_id === (int) $user->id || $user->role === 'admin'), 403);

        DB::transaction(function () use ($ulasan) {
            $objek = $ulasan->objek;
            $ulasan->delete();
            $objek?->hitungUlangRating();
        });

        return back()->with('success', 'Ulasan berhasil dihapus.');
    }

    private function simpan(Request $request, string $jenis, $objek): RedirectResponse
    {
        abort_unless(in_array(strtolower((string) $request->user()?->role), self::PERAN_PENGULAS, true), 403,
            'Ulasan hanya dapat diberikan oleh akun pengunjung/wisatawan.');
        $data = $this->validasi($request, $jenis);

        DB::transaction(function () use ($request, $jenis, $objek, $data) {
            UlasanWisata::updateOrCreate(
                ['jenis' => $jenis, 'referensi_id' => $objek->id, 'user_id' => $request->user()->id],
                ['nama' => $request->user()->name, 'rating' => $data['rating'], 'komentar' => $data['komentar'], 'status' => 'tampil']
            );
            $objek->hitungUlangRating();
        });

        return back()->with('success', 'Terima kasih, ulasan Anda berhasil disimpan.');
    }

    private function validasi(Request $request, string $jenis): array
    {
        return $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'komentar' => ['required', 'string', 'min:' . (self::MIN[$jenis] ?? 10), 'max:1000'],
        ], [], ['komentar' => 'isi ulasan']);
    }
}
