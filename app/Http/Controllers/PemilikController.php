<?php

namespace App\Http\Controllers;

use App\Models\UlasanWisata;
use App\Models\Usaha;
use App\Services\GeoService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Dashboard Pemilik Usaha Kuliner (laporan Bulan Derby):
 * UC-06 Mendaftarkan usaha (FR-08), profil usaha, pemantauan ulasan (Gambar 3.3e).
 */
class PemilikController extends Controller
{
    private function milik($id): Usaha
    {
        return Usaha::where('user_id', Auth::id())->where('id', $id)->firstOrFail();
    }

    public function dashboard()
    {
        $usahas = Usaha::where('user_id', Auth::id())->withCount([
            'menus',
            'menus as menu_menunggu_count' => fn ($q) => $q->where('status', 'menunggu'),
        ])->orderBy('nama')->get();

        $ulasanTerbaru = UlasanWisata::jenis('kuliner')->whereIn('referensi_id', $usahas->pluck('id'))
            ->tampil()->latest()->take(6)->get();

        return view('dashboard.pemilik', compact('usahas', 'ulasanTerbaru'));
    }

    public function create()
    {
        return view('dashboard.pemilik.edit-profil', ['usaha' => new Usaha(), 'kecamatan' => Usaha::KECAMATAN]);
    }

    public function store(Request $request)
    {
        $data = $this->validasi($request, true);
        $usaha = new Usaha($data);
        $usaha->user_id = Auth::id();
        $usaha->slug = $this->slug($data['nama']);
        $usaha->status_verifikasi = 'menunggu';
        $usaha->foto = $request->file('foto')->store('usaha', 'public');
        $usaha->save();

        return redirect()->route('pemilik.usaha.kelola', $usaha->id)
            ->with('success', 'Usaha berhasil didaftarkan dan menunggu verifikasi administrator.');
    }

    public function kelolaUsaha($id, GeoService $geo)
    {
        $usaha = $this->milik($id);
        $usaha->load(['menus' => fn ($q) => $q->with('makananKhas')->orderBy('nama')]);
        $ulasan = UlasanWisata::jenis('kuliner')->where('referensi_id', $usaha->id)->latest()->paginate(8);

        return view('dashboard.pemilik.kelola-usaha', [
            'usaha' => $usaha,
            'ulasan' => $ulasan,
            // Integrasi: destinasi & event di sekitar usaha (Gambar 3.3d)
            'wisataDekat' => $geo->wisataTerdekat($usaha->latitude, $usaha->longitude, 2, 3),
            'eventDekat' => $geo->eventTerdekat($usaha->latitude, $usaha->longitude, 2, 3),
            'eventDiikuti' => $usaha->events()->orderByDesc('start_date')->get(),
        ]);
    }

    public function editProfilUsaha($id)
    {
        return view('dashboard.pemilik.edit-profil', ['usaha' => $this->milik($id), 'kecamatan' => Usaha::KECAMATAN]);
    }

    public function updateProfilUsaha(Request $request, $id)
    {
        $usaha = $this->milik($id);
        $data = $this->validasi($request, false);
        if ($request->hasFile('foto')) {
            if ($usaha->foto && ! str_starts_with($usaha->foto, 'images/')) {
                Storage::disk('public')->delete($usaha->foto);
            }
            $data['foto'] = $request->file('foto')->store('usaha', 'public');
        }
        $usaha->fill($data);
        // Usaha yang ditolak diajukan ulang setelah diperbaiki.
        if ($usaha->status_verifikasi === 'ditolak') {
            $usaha->status_verifikasi = 'menunggu';
        }
        $usaha->save();

        return redirect()->route('pemilik.usaha.kelola', $usaha->id)->with('success', 'Profil usaha berhasil diperbarui.');
    }

    private function validasi(Request $request, bool $baru): array
    {
        return $request->validate([
            'nama' => 'required|string|max:150',
            'kategori' => 'nullable|string|max:100',
            'alamat' => 'required|string|max:255',
            'kecamatan' => 'required|in:' . implode(',', Usaha::KECAMATAN),
            'jam_operasional' => 'nullable|string|max:100',
            'telepon' => 'nullable|string|max:30',
            'website' => 'nullable|string|max:255',
            'deskripsi' => 'nullable|string|max:2000',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'foto' => ($baru ? 'required' : 'nullable') . '|image|mimes:jpg,jpeg,png|max:2048',
        ], [], ['latitude' => 'titik lokasi', 'longitude' => 'titik lokasi']);
    }

    private function slug(string $nama): string
    {
        $base = Str::slug($nama) ?: 'usaha';
        $slug = $base;
        $i = 2;
        while (Usaha::where('slug', $slug)->exists()) {
            $slug = $base . '-' . $i++;
        }

        return $slug;
    }
}
