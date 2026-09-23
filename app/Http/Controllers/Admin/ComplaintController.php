<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Complaint;
use Illuminate\Http\Request;

class ComplaintController extends Controller
{
    public function index(Request $request)
    {
        $complaints = Complaint::with('opd')
            ->when($request->status, fn ($q) => $q->where('status', $request->status))
            ->when($request->priority, fn ($q) => $q->where('priority', $request->priority))
            ->latest()
            ->paginate(15);

        $overdueCount = Complaint::whereNotNull('sla_due_at')
            ->where('sla_due_at', '<', now())
            ->whereNull('resolved_at')
            ->count();

        return view('admin.pengaduan.index', compact('complaints', 'overdueCount'));
    }

    public function updateStatus(Request $request, Complaint $complaint)
    {
        $data = $request->validate(['status' => 'required|in:new,in_progress,escalated,resolved,closed']);

        $complaint->update(array_merge($data, [
            'resolved_at' => in_array($data['status'], ['resolved', 'closed']) ? now() : null,
        ]));

        return back()->with('success', 'Status pengaduan berhasil diperbarui.');
    }
}
