<?php

namespace App\Http\Controllers\Concerns;

use App\Http\Requests\StoreDestinasiRequest;
use App\Models\Destinasi;
use App\Models\FotoDestinasi;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/** Logika simpan destinasi & foto, dipakai Admin dan Pengelola Wisata */
trait KelolaDestinasi
{
    protected function slugUnik(string $nama, ?int $kecualiId = null): string
    {
        $base = Str::slug($nama) ?: 'destinasi';
        $slug = $base; $i = 2;
        while (Destinasi::where('slug', $slug)->when($kecualiId, fn ($q) => $q->where('id', '!=', $kecualiId))->exists()) {
            $slug = $base . '-' . $i++;
        }
        return $slug;
    }

    protected function simpanDestinasi(StoreDestinasiRequest $request, Destinasi $d, array $paksa = []): Destinasi
    {
        return DB::transaction(function () use ($request, $d, $paksa) {
            $data = $request->safe()->only(['kategori_id', 'nama', 'deskripsi', 'alamat', 'latitude', 'longitude',
                'jam_operasional', 'harga_tiket', 'kontak']);
            $d->fill($data + $paksa);
            $d->slug = $this->slugUnik($d->nama, $d->id);
            $d->save();

            // hapus foto terpilih
            foreach ((array) $request->input('hapus_foto', []) as $fid) {
                $f = $d->foto()->find($fid);
                if ($f) {
                    if (! str_starts_with($f->path, 'images/')) Storage::disk('public')->delete($f->path);
                    $f->delete();
                }
            }
            // unggah foto baru (JPG/PNG maks 2 MB)
            foreach ((array) $request->file('foto', []) as $file) {
                $d->foto()->create(['path' => $file->store('destinasi', 'public'), 'is_sampul' => false]);
            }
            // tentukan sampul
            $sampulId = $request->input('sampul_id');
            $foto = $d->foto()->get();
            if ($foto->isNotEmpty()) {
                $pilih = $foto->firstWhere('id', (int) $sampulId) ?? $foto->firstWhere('is_sampul', true) ?? $foto->first();
                FotoDestinasi::where('destinasi_id', $d->id)->update(['is_sampul' => false]);
                $pilih->update(['is_sampul' => true]);
            }
            return $d;
        });
    }
}
