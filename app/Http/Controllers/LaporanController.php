<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index()
    {
        return view('pages.laporan.index');
    }

    public function store(Request $request)
    {
        return redirect()->route('laporan.index')
            ->with('success', 'Laporan berhasil dikirim. Terima kasih atas partisipasi Anda!');
    }

    public function lacak()
{
    return view('pages.laporan.lacak');
}

public function cekStatus(Request $request)
{
    // Nanti bisa diganti dengan pencarian database
    return redirect()->route('laporan.lacak')
        ->with('kode', $request->kode)
        ->with('success', 'Status aduan ditemukan.');
}
}
