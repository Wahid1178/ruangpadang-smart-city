<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Laporan;
use Illuminate\Http\Request;

class PengaduanController extends Controller
{
    public function index(Request $request)
    {
        $query = Laporan::query()->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($w) use ($q) {
                $w->where('ticket_code', 'like', "%{$q}%")
                  ->orWhere('title', 'like', "%{$q}%")
                  ->orWhere('reporter_name', 'like', "%{$q}%")
                  ->orWhere('phone_number', 'like', "%{$q}%");
            });
        }

        $laporans = $query->paginate(20)->withQueryString();

        $stats = [
            'total'   => Laporan::count(),
            'baru'    => Laporan::whereIn('status', ['submitted', 'pending'])->count(),
            'proses'  => Laporan::whereIn('status', ['verified', 'disposition', 'in_progress'])->count(),
            'selesai' => Laporan::whereIn('status', ['resolved', 'closed'])->count(),
        ];

        return view('admin.pengaduan.index', compact('laporans', 'stats'));
    }

    public function show(Laporan $laporan)
    {
        return view('admin.pengaduan.show', compact('laporan'));
    }

    public function updateStatus(Request $request, Laporan $laporan)
    {
        $request->validate([
            'status' => 'required|in:submitted,verified,disposition,in_progress,resolved,closed',
        ]);

        $laporan->status = $request->status;
        $laporan->save();

        return back()->with('success', 'Status laporan diperbarui menjadi: ' . $request->status);
    }
}
