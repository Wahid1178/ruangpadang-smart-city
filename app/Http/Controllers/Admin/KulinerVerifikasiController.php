<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Usaha;
use Illuminate\Http\Request;

/** Admin memverifikasi pendaftaran usaha kuliner (laporan Bulan Derby: UC-07 / FR-10). */
class KulinerVerifikasiController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status', 'menunggu');
        $q = trim((string) $request->query('q', ''));

        $usaha = Usaha::with('pemilik')->withCount('menus')
            ->when(in_array($status, ['menunggu', 'disetujui', 'ditolak'], true), fn ($w) => $w->where('status_verifikasi', $status))
            ->when($q !== '', fn ($w) => $w->where('nama', 'like', "%{$q}%"))
            ->orderByRaw("FIELD(status_verifikasi, 'menunggu', 'ditolak', 'disetujui')")->latest()
            ->paginate(15)->withQueryString();

        $jumlah = Usaha::selectRaw('status_verifikasi, COUNT(*) c')->groupBy('status_verifikasi')->pluck('c', 'status_verifikasi');

        return view('admin.kuliner.index', compact('usaha', 'status', 'q', 'jumlah'));
    }

    public function setujui(Request $request, Usaha $usaha)
    {
        $usaha->update(['status_verifikasi' => 'disetujui', 'catatan_verifikasi' => null,
            'diverifikasi_oleh' => $request->user()->id, 'diverifikasi_pada' => now()]);

        return back()->with('success', "{$usaha->nama} disetujui dan tampil di halaman kuliner.");
    }

    public function tolak(Request $request, Usaha $usaha)
    {
        $data = $request->validate(['catatan_verifikasi' => 'required|string|min:5|max:1000']);
        $usaha->update($data + ['status_verifikasi' => 'ditolak',
            'diverifikasi_oleh' => $request->user()->id, 'diverifikasi_pada' => now()]);

        return back()->with('success', "{$usaha->nama} ditolak; catatan dikirim ke pemilik.");
    }
}
