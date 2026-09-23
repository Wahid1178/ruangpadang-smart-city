<?php

namespace App\Http\Controllers\Mitra;

use App\Http\Controllers\Controller;
use App\Models\MitraProduct;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $mitra = $request->user()->mitra;

        $products = $mitra->products()
            ->when($request->search, fn ($q) => $q->where('name', 'like', "%{$request->search}%"))
            ->when($request->category, fn ($q) => $q->where('category', $request->category))
            ->latest()
            ->paginate(15);

        return view('mitra.produk.index', compact('products'));
    }

    public function create()
    {
        return view('mitra.produk.create');
    }

    public function store(Request $request)
    {
        $mitra = $request->user()->mitra;

        $data = $this->validated($request);

        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('mitra/produk', 'public');
        }

        $mitra->products()->create($data);

        return redirect()->route('mitra.produk.index')->with('success', 'Produk/layanan berhasil ditambahkan.');
    }

    public function edit(MitraProduct $produk)
    {
        $this->authorizeOwnership($produk);

        return view('mitra.produk.edit', ['product' => $produk]);
    }

    public function update(Request $request, MitraProduct $produk)
    {
        $this->authorizeOwnership($produk);

        $data = $this->validated($request);

        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('mitra/produk', 'public');
        }

        $produk->update($data);

        return redirect()->route('mitra.produk.index')->with('success', 'Produk/layanan berhasil diperbarui.');
    }

    public function destroy(MitraProduct $produk)
    {
        $this->authorizeOwnership($produk);
        $produk->delete();

        return back()->with('success', 'Produk/layanan berhasil dihapus.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'name' => 'required|string|max:150',
            'category' => 'nullable|string|max:100',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'unit' => 'required|string|max:30',
            'stock' => 'nullable|integer|min:0',
            'sku' => 'nullable|string|max:50',
            'is_available' => 'boolean',
            'is_featured' => 'boolean',
            'image' => 'nullable|image|max:2048',
        ]);
    }

    private function authorizeOwnership(MitraProduct $produk): void
    {
        abort_unless($produk->mitra_id === auth()->user()->mitra->id, 403);
    }
}
