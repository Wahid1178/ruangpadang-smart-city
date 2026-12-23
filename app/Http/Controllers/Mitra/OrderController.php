<?php

namespace App\Http\Controllers\Mitra;

use App\Http\Controllers\Controller;
use App\Models\MitraOrder;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $mitra = $request->user()->mitra()->firstOrFail();

        $status = $request->get('status', 'all'); // all, pending, processing, ready, completed, cancelled

        $query = $mitra->orders()->with(['items', 'user'])->latest();

        if ($status !== 'all') {
            $query->where('status', $status);
        }

        $orders = $query->paginate(15)->withQueryString();

        $stats = [
            'all'        => $mitra->orders()->count(),
            'pending'    => $mitra->orders()->where('status', 'pending')->count(),
            'processing' => $mitra->orders()->where('status', 'processing')->count(),
            'ready'      => $mitra->orders()->where('status', 'ready')->count(),
            'completed'  => $mitra->orders()->where('status', 'completed')->count(),
        ];

        $todayCount = $mitra->orders()->whereDate('created_at', today())->count();
        $todayOmzet = $mitra->orders()
            ->whereDate('created_at', today())
            ->whereIn('status', ['completed', 'ready', 'processing'])
            ->sum('total_amount');

        return view('mitra.pesanan.index', compact(
            'mitra', 'orders', 'stats', 'status', 'todayCount', 'todayOmzet'
        ));
    }

    public function show(MitraOrder $pesanan)
    {
        $this->authorizeMitra($pesanan);
        $pesanan->load(['items.product', 'user']);

        return view('mitra.pesanan.show', ['order' => $pesanan]);
    }

    public function updateStatus(Request $request, MitraOrder $order)
    {
        $this->authorizeMitra($order);

        $data = $request->validate([
            'status' => 'required|in:pending,processing,ready,completed,cancelled',
            'note'   => 'nullable|string|max:500',
        ]);

        $order->update([
            'status' => $data['status'],
            'status_note' => $data['note'] ?? $order->status_note,
        ]);

        return back()->with('success', 'Status pesanan diperbarui menjadi: ' . ucfirst($data['status']));
    }

    private function authorizeMitra(MitraOrder $order)
    {
        if ($order->mitra_id !== auth()->user()->mitra->id) {
            abort(403);
        }
    }
}
