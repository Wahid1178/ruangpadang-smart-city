<?php

namespace App\Http\Controllers;

use App\Models\Kuliner;
use App\Models\Ulasan;
use App\Models\Wisata;
use Illuminate\Http\Request;

class UlasanController extends Controller
{
    // Mapping slug URL -> Model, tambahkan wisata/event di sini nanti
    protected array $tipeModel = [
        'kuliner' => Kuliner::class,
        'wisata' => Wisata::class,
        'event'  => Event::class,
    ];

    public function create(string $tipe, string $slug)
    {
        abort_unless(array_key_exists($tipe, $this->tipeModel), 404);

        $model = $this->tipeModel[$tipe]::where('slug', $slug)->firstOrFail();

        return view('ulasan.create', [
            'objek' => $model,
            'tipe' => $tipe,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'ulasanable_id' => 'required|integer',
            'ulasanable_type' => 'required|string',
            'rating' => 'required|integer|min:1|max:5',
            'judul' => 'required|string|max:150',
            'isi' => 'required|string|min:50',
            'waktu_kunjungan' => 'nullable|string',
            'pengeluaran' => 'nullable|in:kurang_25k,25k_50k,50k_100k,lebih_100k',
            'rombongan' => 'nullable|in:keluarga,pasangan,solo,komunitas,dinas',
        ]);

        // Batasi tipe model yang diizinkan supaya tidak disalahgunakan
        abort_unless(in_array($validated['ulasanable_type'], $this->tipeModel), 403);

        Ulasan::create([
            'user_id' => auth()->id(),
            'ulasanable_id' => $validated['ulasanable_id'],
            'ulasanable_type' => $validated['ulasanable_type'],
            'rating' => $validated['rating'],
            'judul' => $validated['judul'],
            'isi' => $validated['isi'],
            'waktu_kunjungan' => $validated['waktu_kunjungan'] ?? null,
            'pengeluaran' => $validated['pengeluaran'] ?? null,
            'rombongan' => $validated['rombongan'] ?? null,
            'status' => 'pending',
        ]);

        return redirect()->back()->with('sukses', 'Ulasan berhasil dikirim dan menunggu moderasi.');
    }
}
