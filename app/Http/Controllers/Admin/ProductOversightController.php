<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MitraProduct;
use Illuminate\Http\Request;

class ProductOversightController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->get('status', 'all'); // all, available, unavailable

        $query = MitraProduct::with('mitra')->latest();

        if ($status === 'available') {
            $query->where('is_available', true);
        } elseif ($status === 'unavailable') {
            $query->where('is_available', false);
        }

        $products = $query->paginate(12)->withQueryString();

        $stats = [
            'total'       => MitraProduct::count(),
            'available'   => MitraProduct::where('is_available', true)->count(),
            'unavailable' => MitraProduct::where('is_available', false)->count(),
            'signature'   => MitraProduct::where('is_signature', true)->count(),
        ];

        return view('admin.produk.index', compact('products', 'stats', 'status'));
    }

    public function show(MitraProduct $product)
    {
        $product->load('mitra');

        return view('admin.produk.show', compact('product'));
    }

    public function toggleAvailability(MitraProduct $product)
    {
        $product->update([
            'is_available' => !$product->is_available,
        ]);

        $status = $product->is_available ? 'tersedia' : 'tidak tersedia';

        return back()->with('success', "Menu berhasil diubah menjadi {$status}.");
    }

    public function destroy(MitraProduct $product)
    {
        // Hapus gambar jika ada
        if ($product->image_path && \Storage::disk('public')->exists($product->image_path)) {
            \Storage::disk('public')->delete($product->image_path);
        }

        $product->delete();

        return redirect()
            ->route('admin.produk.index')
            ->with('success', 'Menu berhasil dihapus.');
    }
}
