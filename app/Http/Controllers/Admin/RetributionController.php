<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MitraTransaction;
use Illuminate\Http\Request;

class RetributionController extends Controller
{
    public function index(Request $request)
    {
        $transactions = MitraTransaction::with('mitra')
            ->when($request->status, fn ($q) => $q->where('status', $request->status))
            ->when($request->from, fn ($q) => $q->whereDate('created_at', '>=', $request->from))
            ->when($request->to, fn ($q) => $q->whereDate('created_at', '<=', $request->to))
            ->latest()
            ->paginate(20);

        $summary = [
            'total_masuk' => MitraTransaction::where('status', 'success')->sum('gross_amount'),
            'total_retribusi' => MitraTransaction::where('status', 'success')->sum('admin_fee'),
            'gagal' => MitraTransaction::where('status', 'failed')->count(),
        ];

        return view('admin.retribusi.index', compact('transactions', 'summary'));
    }
}
