<?php

namespace App\Http\Controllers\Mitra;

use App\Http\Controllers\Controller;
use App\Models\MitraOrder;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $mitra = $request->user()->mitra;

        $orders = $mitra->orders()
            ->with('items')
            ->when($request->status, fn ($q) => $q->where('status', $request->status))
            ->when($request->date, fn ($q) => $q->whereDate('reservation_date', $request->date))
            ->latest()
            ->paginate(15);

        return view('mitra.pesanan.index', compact('orders'));
    }

    public function show(MitraOrder $order)
    {
        abort_unless($order->mitra_id === auth()->user()->mitra->id, 403);
        $order->load('items', 'transaction');

        return view('mitra.pesanan.show', compact('order'));
    }

    public function updateStatus(Request $request, MitraOrder $order)
    {
        abort_unless($order->mitra_id === auth()->user()->mitra->id, 403);

        $data = $request->validate([
            'status' => 'required|in:pending,confirmed,processing,completed,cancelled',
        ]);

        $order->update($data);

        return back()->with('success', 'Status pesanan berhasil diperbarui.');
    }
}
