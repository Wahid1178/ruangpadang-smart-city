<?php

namespace App\Http\Controllers\Mitra;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class FinanceController extends Controller
{
    public function index(Request $request)
    {
        $mitra = $request->user()->mitra;

        $transactions = $mitra->transactions()
            ->when($request->from, fn ($q) => $q->whereDate('created_at', '>=', $request->from))
            ->when($request->to, fn ($q) => $q->whereDate('created_at', '<=', $request->to))
            ->when($request->status, fn ($q) => $q->where('status', $request->status))
            ->latest()
            ->paginate(20);

        $summary = [
            'gross' => $mitra->transactions()->where('status', 'success')->sum('gross_amount'),
            'net' => $mitra->transactions()->where('status', 'success')->sum('net_amount'),
            'pending' => $mitra->transactions()->where('status', 'pending')->sum('gross_amount'),
        ];

        return view('mitra.keuangan.index', compact('transactions', 'summary'));
    }

    public function export(Request $request)
    {
        // TODO: implementasi export CSV/Excel rekonsiliasi QRIS
        return back()->with('info', 'Fitur export sedang diproses.');
    }
}
