<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Mitra;
use Illuminate\Http\Request;

class MitraVerificationController extends Controller
{
    public function index(Request $request)
    {
        $mitras = Mitra::with(['category', 'documents'])
            ->when($request->status, fn ($q) => $q->where('verification_status', $request->status))
            ->when($request->kategori, fn ($q) => $q->where('mitra_category_id', $request->kategori))
            ->when($request->kecamatan, fn ($q) => $q->where('kecamatan', $request->kecamatan))
            ->when($request->search, fn ($q) => $q->where('business_name', 'like', "%{$request->search}%"))
            ->latest()
            ->paginate(15);

        $stats = [
            'baru' => Mitra::where('verification_status', 'pending')->count(),
            'proses' => Mitra::where('verification_status', 'in_review')->count(),
            'revisi' => Mitra::where('verification_status', 'need_revision')->count(),
            'disetujui' => Mitra::where('verification_status', 'approved')->count(),
        ];

        return view('admin.mitra.verifikasi.index', compact('mitras', 'stats'));
    }

    public function show(Mitra $mitra)
    {
        $mitra->load(['documents', 'category', 'reviews' => fn ($q) => $q->latest()->limit(5)]);

        return view('admin.mitra.verifikasi.show', compact('mitra'));
    }

    public function approve(Request $request, Mitra $mitra)
    {
        $data = $request->validate(['verification_score' => 'nullable|integer|between:0,100']);

        $mitra->update([
            'verification_status' => 'approved',
            'status' => 'active',
            'verification_score' => $data['verification_score'] ?? $mitra->verification_score,
            'verified_by' => auth()->id(),
            'verified_at' => now(),
            'rejection_reason' => null,
        ]);

        AuditLog::record('approve_mitra', 'Verifikasi Mitra', "Menyetujui mitra #{$mitra->id} ({$mitra->business_name})");

        return back()->with('success', 'Mitra berhasil disetujui dan aktif.');
    }

    public function reject(Request $request, Mitra $mitra)
    {
        $data = $request->validate(['rejection_reason' => 'required|string|max:1000']);

        $mitra->update([
            'verification_status' => 'rejected',
            'status' => 'inactive',
            'rejection_reason' => $data['rejection_reason'],
            'verified_by' => auth()->id(),
            'verified_at' => now(),
        ]);

        AuditLog::record('reject_mitra', 'Verifikasi Mitra', "Menolak mitra #{$mitra->id} ({$mitra->business_name})");

        return back()->with('success', 'Pengajuan mitra ditolak.');
    }

    public function requestRevision(Request $request, Mitra $mitra)
    {
        $data = $request->validate(['rejection_reason' => 'required|string|max:1000']);

        $mitra->update([
            'verification_status' => 'need_revision',
            'rejection_reason' => $data['rejection_reason'],
        ]);

        AuditLog::record('request_revision_mitra', 'Verifikasi Mitra', "Meminta revisi mitra #{$mitra->id}");

        return back()->with('success', 'Permintaan revisi dikirim ke mitra.');
    }
}
