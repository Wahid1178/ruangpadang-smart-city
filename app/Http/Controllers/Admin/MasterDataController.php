<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use App\Models\MakananKhas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

/**
 * Data master lintas modul:
 * - Kategori wisata (Modul Wisata) — dipakai filter & form destinasi.
 * - Katalog makanan khas (Modul Kuliner) — dipakai menu pemilik & halaman /makanan-khas.
 */
class MasterDataController extends Controller
{
    // ===================== KATEGORI WISATA =====================

    public function kategori()
    {
        return view('admin.master.kategori', [
            'kategori' => Kategori::withCount('destinasi')->orderBy('nama')->get(),
        ]);
    }

    public function kategoriStore(Request $request)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:60|unique:kategori,nama',
            'ikon' => 'nullable|string|max:40',
        ]);
        Kategori::create($data + ['slug' => $this->slug(Kategori::class, $data['nama'])]);

        return back()->with('success', "Kategori {$data['nama']} ditambahkan.");
    }

    public function kategoriUpdate(Request $request, Kategori $kategori)
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:60', Rule::unique('kategori', 'nama')->ignore($kategori->id)],
            'ikon' => 'nullable|string|max:40',
        ]);
        $kategori->update($data + ['slug' => $this->slug(Kategori::class, $data['nama'], $kategori->id)]);

        return back()->with('success', 'Kategori diperbarui.');
    }

    public function kategoriDestroy(Kategori $kategori)
    {
        if ($kategori->destinasi()->exists()) {
            return back()->with('error', "Kategori {$kategori->nama} masih dipakai {$kategori->destinasi()->count()} destinasi; pindahkan dulu destinasinya.");
        }
        $kategori->delete();

        return back()->with('success', 'Kategori dihapus.');
    }

    // ===================== MAKANAN KHAS =====================

    public function makanan(Request $request)
    {
        $q = trim((string) $request->query('q', ''));

        return view('admin.master.makanan', [
            'makanan' => MakananKhas::withCount('menus')
                ->when($q !== '', fn ($w) => $w->where('nama', 'like', "%{$q}%"))
                ->orderBy('nama')->get(),
            'q' => $q,
            'edit' => $request->filled('edit') ? MakananKhas::find($request->query('edit')) : null,
        ]);
    }

    public function makananStore(Request $request)
    {
        $data = $this->validasiMakanan($request);
        $data['slug'] = $this->slug(MakananKhas::class, $data['nama']);
        $data['gambar'] = $request->file('gambar')?->store('makanan', 'public');
        MakananKhas::create($data);

        return redirect()->route('admin.makanan.index')->with('success', "{$data['nama']} ditambahkan ke katalog.");
    }

    public function makananUpdate(Request $request, MakananKhas $makanan)
    {
        $data = $this->validasiMakanan($request, $makanan->id);
        $data['slug'] = $this->slug(MakananKhas::class, $data['nama'], $makanan->id);
        if ($request->hasFile('gambar')) {
            $this->hapusGambar($makanan->gambar);
            $data['gambar'] = $request->file('gambar')->store('makanan', 'public');
        } else {
            unset($data['gambar']);
        }
        $makanan->update($data);

        return redirect()->route('admin.makanan.index')->with('success', 'Makanan khas diperbarui.');
    }

    public function makananDestroy(MakananKhas $makanan)
    {
        // Menu yang menautkan makanan ini tetap ada; kolom makanan_khas_id menjadi null (nullOnDelete).
        $this->hapusGambar($makanan->gambar);
        $makanan->delete();

        return back()->with('success', 'Makanan khas dihapus dari katalog.');
    }

    private function validasiMakanan(Request $request, ?int $id = null): array
    {
        return $request->validate([
            'nama' => ['required', 'string', 'max:100', Rule::unique('makanan_khas', 'nama')->ignore($id)],
            'asal_daerah' => 'nullable|string|max:100',
            'deskripsi' => 'nullable|string|max:2000',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);
    }

    private function hapusGambar(?string $path): void
    {
        if ($path && ! str_starts_with($path, 'images/') && ! str_starts_with($path, 'http')) {
            Storage::disk('public')->delete($path);
        }
    }

    private function slug(string $model, string $nama, ?int $kecuali = null): string
    {
        $base = Str::slug($nama) ?: 'item';
        $slug = $base;
        $i = 2;
        while ($model::where('slug', $slug)->when($kecuali, fn ($q) => $q->where('id', '!=', $kecuali))->exists()) {
            $slug = $base . '-' . $i++;
        }

        return $slug;
    }
}
