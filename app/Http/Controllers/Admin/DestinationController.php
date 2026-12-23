<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\KelolaDestinasi;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreDestinasiRequest;
use App\Models\Destinasi;
use App\Models\Kategori;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

/**
 * Admin mengelola Modul Wisata (laporan Clarissa): UC-08 kelola destinasi, UC-10 verifikasi destinasi
 * pengajuan pengelola. Memakai tabel `destinasi` yang sama dengan halaman publik & pengelola.
 */
class DestinationController extends Controller
{
    use KelolaDestinasi;

    private function formData(Destinasi $d): array
    {
        return [
            'd' => $d,
            'kategori' => Kategori::orderBy('nama')->get(),
            'pengelola' => User::where('role', 'pengelola')->orderBy('name')->get(['id', 'name']),
        ];
    }

    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        $status = $request->query('status', '');

        $destinasi = Destinasi::with(['kategori', 'pengelola', 'sampul'])
            ->when($q !== '', fn ($w) => $w->where(fn ($x) => $x->where('nama', 'like', "%{$q}%")->orWhere('alamat', 'like', "%{$q}%")))
            ->when(in_array($status, ['menunggu', 'disetujui', 'ditolak'], true), fn ($w) => $w->where('status_verifikasi', $status))
            ->latest()->paginate(15)->withQueryString();

        return view('admin.destinasi.index', compact('destinasi', 'q', 'status'));
    }

    public function create()
    {
        return view('admin.destinasi.form', $this->formData(new Destinasi()));
    }

    public function store(StoreDestinasiRequest $request)
    {
        $request->validate(['pengelola_id' => 'nullable|exists:users,id']);
        $d = $this->simpanDestinasi($request, new Destinasi(), [
            'pengelola_id' => $request->input('pengelola_id') ?: null,
            'created_by' => $request->user()->id,
            'status_verifikasi' => 'disetujui',
            'is_published' => $request->boolean('is_published'),
            'diverifikasi_oleh' => $request->user()->id,
            'diverifikasi_pada' => now(),
        ]);

        return redirect()->route('admin.destinasi.index')->with('success', "Destinasi {$d->nama} ditambahkan.");
    }

    public function show(Destinasi $destinasi)
    {
        return redirect()->route('wisata.show', $destinasi);
    }

    public function edit(Destinasi $destinasi)
    {
        return view('admin.destinasi.form', $this->formData($destinasi->load('foto')));
    }

    public function update(StoreDestinasiRequest $request, Destinasi $destinasi)
    {
        $request->validate(['pengelola_id' => 'nullable|exists:users,id']);
        $this->simpanDestinasi($request, $destinasi, [
            'pengelola_id' => $request->input('pengelola_id') ?: null,
            'is_published' => $request->boolean('is_published') && $destinasi->status_verifikasi === 'disetujui',
        ]);

        return redirect()->route('admin.destinasi.index')->with('success', 'Destinasi diperbarui.');
    }

    public function destroy(Destinasi $destinasi)
    {
        foreach ($destinasi->foto as $f) {
            if (! str_starts_with($f->path, 'images/')) {
                Storage::disk('public')->delete($f->path);
            }
        }
        $destinasi->ulasan()->delete();
        $destinasi->delete();

        return back()->with('success', 'Destinasi dihapus.');
    }

    public function publikasi(Destinasi $destinasi)
    {
        if ($destinasi->status_verifikasi !== 'disetujui') {
            return back()->with('error', 'Destinasi harus disetujui sebelum ditayangkan.');
        }
        $destinasi->update(['is_published' => ! $destinasi->is_published]);

        return back()->with('success', $destinasi->is_published ? 'Destinasi ditayangkan.' : 'Destinasi disembunyikan dari publik.');
    }

    public function verifikasi()
    {
        $antrian = Destinasi::with(['kategori', 'pengelola', 'foto'])->where('status_verifikasi', 'menunggu')->oldest()->get();

        return view('admin.destinasi.verifikasi', compact('antrian'));
    }

    public function setujui(Request $request, Destinasi $destinasi)
    {
        $destinasi->update([
            'status_verifikasi' => 'disetujui', 'is_published' => true, 'catatan_verifikasi' => null,
            'diverifikasi_oleh' => $request->user()->id, 'diverifikasi_pada' => now(),
        ]);

        return back()->with('success', "{$destinasi->nama} disetujui dan dipublikasikan.");
    }

    public function tolak(Request $request, Destinasi $destinasi)
    {
        $data = $request->validate(['catatan_verifikasi' => 'required|string|min:5|max:1000']);
        $destinasi->update($data + [
            'status_verifikasi' => 'ditolak', 'is_published' => false,
            'diverifikasi_oleh' => $request->user()->id, 'diverifikasi_pada' => now(),
        ]);

        return back()->with('success', "{$destinasi->nama} ditolak; catatan dikirim ke pengelola.");
    }
}
