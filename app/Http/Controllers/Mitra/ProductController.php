<?php

namespace App\Http\Controllers\Mitra;

use App\Http\Controllers\Controller;
use App\Models\MitraProduct;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $mitra = $request->user()->mitra()->firstOrFail();
        $this->ensureNotEventMitra($mitra);

        $search   = $request->get('q');
        $category = $request->get('category');
        $stock    = $request->get('stock'); // all, ready, low, out

        $query = $mitra->products()->latest();

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('sku', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($category && $category !== 'all') {
            $query->where('category', $category);
        }

        if ($stock === 'ready') {
            $query->where('stock', '>', 10)->where('is_available', true);
        } elseif ($stock === 'low') {
            $query->where('stock', '>', 0)->where('stock', '<=', 10);
        } elseif ($stock === 'out') {
            $query->where(function ($q) {
                $q->where('stock', '<=', 0)->orWhere('is_available', false);
            });
        }

        $products = $query->paginate(12)->withQueryString();

        $stats = [
            'total'     => $mitra->products()->count(),
            'available' => $mitra->products()->where('is_available', true)->count(),
            'low'       => $mitra->products()->where('stock', '>', 0)->where('stock', '<=', 10)->count(),
            'out'       => $mitra->products()->where(function ($q) {
                $q->where('stock', '<=', 0)->orWhere('is_available', false);
            })->count(),
        ];

        $categories = $mitra->products()
            ->select('category')
            ->whereNotNull('category')
            ->distinct()
            ->pluck('category');

        return view('mitra.produk.index', compact(
            'mitra', 'products', 'stats', 'categories', 'search', 'category', 'stock'
        ));
    }

    public function create(Request $request)
    {
        $mitra = $request->user()->mitra()->firstOrFail();
        $this->ensureNotEventMitra($mitra);

        return view('mitra.produk.create');
    }

    public function store(Request $request)
    {
        $mitra = $request->user()->mitra()->firstOrFail();
        $this->ensureNotEventMitra($mitra);

        $data = $request->validate([
            'name'         => 'required|string|max:150',
            'description'  => 'nullable|string',
            'price'        => 'required|numeric|min:0',
            'stock'        => 'nullable|integer|min:0',
            'category'     => 'nullable|string|max:50',
            'sku'          => 'nullable|string|max:50',
            'is_available' => 'boolean',
            'is_signature' => 'boolean',
            'image'        => 'nullable|image|max:2048',
        ]);

        $data['mitra_id']     = $mitra->id;
        $data['is_available'] = $request->boolean('is_available', true);
        $data['is_signature'] = $request->boolean('is_signature', false);
        $data['stock']        = $data['stock'] ?? 0;

        if (empty($data['sku'])) {
            $data['sku'] = 'SKU-' . strtoupper(Str::random(6));
        }

        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('mitra/products', 'public');
        }

        MitraProduct::create($data);

        return redirect()->route('mitra.produk.index')
            ->with('success', 'Menu berhasil ditambahkan.');
    }

    public function edit(MitraProduct $produk)
    {
        $this->authorizeMitra($produk);

        return view('mitra.produk.edit', ['product' => $produk]);
    }

    public function update(Request $request, MitraProduct $produk)
    {
        $this->authorizeMitra($produk);

        $data = $request->validate([
            'name'         => 'required|string|max:150',
            'description'  => 'nullable|string',
            'price'        => 'required|numeric|min:0',
            'stock'        => 'nullable|integer|min:0',
            'category'     => 'nullable|string|max:50',
            'sku'          => 'nullable|string|max:50',
            'is_available' => 'boolean',
            'is_signature' => 'boolean',
            'image'        => 'nullable|image|max:2048',
        ]);

        $data['is_available'] = $request->boolean('is_available');
        $data['is_signature'] = $request->boolean('is_signature');

        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('mitra/products', 'public');
        }

        $produk->update($data);

        return redirect()->route('mitra.produk.index')
            ->with('success', 'Menu berhasil diperbarui.');
    }

    public function destroy(MitraProduct $produk)
    {
        $this->authorizeMitra($produk);
        $produk->delete();

        return back()->with('success', 'Menu berhasil dihapus.');
    }

    public function toggle(MitraProduct $produk)
    {
        $this->authorizeMitra($produk);
        $produk->update(['is_available' => ! $produk->is_available]);

        return back()->with('success', 'Status ketersediaan diperbarui.');
    }

    private function authorizeMitra(MitraProduct $product): void
    {
        $mitra = auth()->user()->mitra;

        if (! $mitra) {
            abort(403);
        }

        $this->ensureNotEventMitra($mitra);

        if ((int) $product->mitra_id !== (int) $mitra->id) {
            abort(403);
        }
    }

    /**
     * Memastikan akun Mitra Event tidak dapat mengakses atau menambah produk kuliner
     */
    private function ensureNotEventMitra($mitra): void
    {
        $typeCandidates = [
            $mitra->business_type ?? null,
            $mitra->type ?? null,
            $mitra->kategori ?? null,
            $mitra->category ?? null,
            $mitra->jenis_mitra ?? null,
            $mitra->bidang_usaha ?? null,
        ];

        $isEventMitra = collect($typeCandidates)
            ->filter()
            ->contains(fn ($val) => str_contains(strtolower((string) $val), 'event'));

        if (! $isEventMitra && Schema::hasTable('mitra_events')) {
            $hasMitraEvents = DB::table('mitra_events')->where('mitra_id', $mitra->id)->exists();
            $hasProducts    = $mitra->products()->exists();

            if ($hasMitraEvents && ! $hasProducts) {
                $isEventMitra = true;
            }
        }

        if ($isEventMitra) {
            throw new HttpResponseException(
                redirect()
                    ->route('mitra.dashboard')
                    ->with('error', 'Akun Mitra Event hanya difokuskan pada pengelolaan Event dan tidak dapat menambahkan atau mengelola produk kuliner.')
            );
        }
    }
}
