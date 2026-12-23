<?php

namespace App\Http\Controllers\Mitra;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class FinanceController extends Controller
{
    public function index(Request $request)
    {
        $mitra = $request->user()->mitra()->firstOrFail();

        // Filter periode
        $period = $request->get('period', 'month'); // today, week, month

        $startDate = match($period) {
            'today' => Carbon::today(),
            'week'  => Carbon::now()->startOfWeek(),
            default => Carbon::now()->startOfMonth(),
        };
        $endDate = Carbon::now();

        // Ambil order yang sudah selesai / dibayar (sesuaikan status di sistem kamu)
        $ordersQuery = $mitra->orders()
            ->whereIn('status', ['completed', 'settled', 'paid'])
            ->whereBetween('created_at', [$startDate, $endDate]);

        $totalOmzet     = (clone $ordersQuery)->sum('total_amount') ?? 0;
$totalQris      = (clone $ordersQuery)->where('payment_method', 'qris')->sum('total_amount') ?? 0;
$totalCash      = (clone $ordersQuery)->where('payment_method', 'cash')->sum('total_amount') ?? 0;

// Karena kolom channel tidak ada, kita set 0 dulu atau pakai logika lain
$totalPaketBim  = 0; 

        // Saldo tersedia (contoh sederhana: total omzet - yang sudah ditarik)
        // Sesuaikan dengan tabel withdrawal / settlement kamu
        $saldoTersedia = $totalOmzet; // ganti dengan logika real

        // Transaksi realtime (paginated)
        $transactions = $mitra->orders()
            ->with('user') // kalau ada relasi customer
            ->latest()
            ->paginate(10)
            ->withQueryString();

        // Data chart sederhana (14 hari terakhir)
        $chartData = $mitra->orders()
            ->whereIn('status', ['completed', 'settled', 'paid'])
            ->where('created_at', '>=', Carbon::now()->subDays(13)->startOfDay())
            ->select(
                DB::raw('DATE(created_at) as tanggal'),
                DB::raw('SUM(total_amount) as total')
            )
            ->groupBy('tanggal')
            ->orderBy('tanggal')
            ->get()
            ->keyBy('tanggal');

        $chart = [];
        for ($i = 13; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i)->format('Y-m-d');
            $chart[] = [
                'label' => Carbon::parse($date)->format('d'),
                'total' => $chartData[$date]->total ?? 0,
            ];
        }

        $maxChart = max(array_column($chart, 'total') ?: [1]);

        return view('mitra.keuangan.index', compact(
            'mitra',
            'period',
            'totalOmzet',
            'totalQris',
            'totalCash',
            'totalPaketBim',
            'saldoTersedia',
            'transactions',
            'chart',
            'maxChart'
        ));
    }

    public function export(Request $request)
    {
        // Nanti bisa diganti Excel/PDF real
        return back()->with('success', 'Fitur export sedang disiapkan. Data akan diunduh dalam format Excel.');
    }

    public function withdraw(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:10000',
        ]);

        $mitra = $request->user()->mitra()->firstOrFail();

        // TODO: simpan ke tabel withdrawals
        // Withdrawal::create([...]);

        return back()->with('success', 'Permintaan penarikan saldo sebesar Rp ' . number_format($request->amount, 0, ',', '.') . ' berhasil diajukan.');
    }
}
