<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\UlasanWisata;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/** Moderasi ulasan lintas modul (Wisata & Kuliner) — ulasan yang melanggar disembunyikan dan rating dihitung ulang. */
class UlasanModerasiController extends Controller
{
    public function index(Request $request)
    {
        $jenis = $request->query('jenis', '');
        $status = $request->query('status', '');
        $q = trim((string) $request->query('q', ''));

        $ulasan = UlasanWisata::query()
            ->when(in_array($jenis, ['wisata', 'kuliner'], true), fn ($w) => $w->where('jenis', $jenis), fn ($w) => $w->whereIn('jenis', ['wisata', 'kuliner']))
            ->when(in_array($status, ['tampil', 'disembunyikan'], true), fn ($w) => $w->where('status', $status))
            ->when($q !== '', fn ($w) => $w->where(fn ($x) => $x->where('komentar', 'like', "%{$q}%")->orWhere('nama', 'like', "%{$q}%")))
            ->latest()->paginate(20)->withQueryString();

        return view('admin.ulasan.index', compact('ulasan', 'jenis', 'status', 'q'));
    }

    public function toggle(UlasanWisata $ulasan)
    {
        DB::transaction(function () use ($ulasan) {
            $ulasan->update(['status' => $ulasan->status === 'tampil' ? 'disembunyikan' : 'tampil']);
            $ulasan->sinkronRatingObjek();
        });

        return back()->with('success', $ulasan->status === 'tampil' ? 'Ulasan ditampilkan kembali.' : 'Ulasan disembunyikan dari publik.');
    }
}
