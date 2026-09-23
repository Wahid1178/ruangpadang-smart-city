<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Complaint;
use App\Models\Mitra;
use App\Models\MitraTransaction;

class DashboardController extends Controller
{
    public function index()
    {
        $summary = [
            'total_mitra_aktif' => Mitra::where('status', 'active')->count(),
            'mitra_menunggu_verifikasi' => Mitra::where('verification_status', 'pending')->count(),
            'pendapatan_bulan_ini' => MitraTransaction::where('status', 'success')
                ->whereMonth('created_at', now()->month)->sum('net_amount'),
            'pengaduan_terbuka' => Complaint::whereNotIn('status', ['resolved', 'closed'])->count(),
        ];

        $mitraTerbaru = Mitra::latest()->limit(5)->get();
        $pengaduanUrgent = Complaint::where('priority', 'urgent')
            ->whereNotIn('status', ['resolved', 'closed'])->latest()->limit(5)->get();

        return view('admin.dashboard.index', compact('summary', 'mitraTerbaru', 'pengaduanUrgent'));
    }
}
