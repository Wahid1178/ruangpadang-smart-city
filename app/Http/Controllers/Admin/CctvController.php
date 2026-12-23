<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Controller;
use App\Models\Cctv;
use Illuminate\Http\Request;

class CctvController extends Controller
{
    public function index()
    {
        $cctvs      = Cctv::orderByDesc('is_active')->orderBy('name')->get();
        $kecamatans = collect(DashboardController::padangKecamatans())->pluck('nama');

        return view('admin.cctv.index', compact('cctvs', 'kecamatans'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'       => 'required|string|max:150',
            'kecamatan'  => 'required|string|max:100',
            'address'    => 'nullable|string|max:255',
            'latitude'   => 'nullable|numeric|between:-90,90',
            'longitude'  => 'nullable|numeric|between:-180,180',
            'stream_url' => 'required|url|max:1000',
            'use_proxy'  => 'nullable|boolean',
            'is_active'  => 'nullable|boolean',
        ]);

        Cctv::create([
            'name'       => $validated['name'],
            'kecamatan'  => $validated['kecamatan'],
            'address'    => $validated['address'] ?? null,
            'latitude'   => $validated['latitude'] ?? null,
            'longitude'  => $validated['longitude'] ?? null,
            'stream_url' => $validated['stream_url'],
            'use_proxy'  => $request->boolean('use_proxy', true),
            'is_active'  => $request->boolean('is_active', true),
        ]);

        return back()->with('success', 'Kamera CCTV berhasil ditambahkan.');
    }

    public function update(Request $request, Cctv $cctv)
    {
        $validated = $request->validate([
            'name'       => 'required|string|max:150',
            'kecamatan'  => 'required|string|max:100',
            'address'    => 'nullable|string|max:255',
            'latitude'   => 'nullable|numeric|between:-90,90',
            'longitude'  => 'nullable|numeric|between:-180,180',
            'stream_url' => 'required|url|max:1000',
            'use_proxy'  => 'nullable|boolean',
            'is_active'  => 'nullable|boolean',
        ]);

        $cctv->update([
            'name'       => $validated['name'],
            'kecamatan'  => $validated['kecamatan'],
            'address'    => $validated['address'] ?? null,
            'latitude'   => $validated['latitude'] ?? null,
            'longitude'  => $validated['longitude'] ?? null,
            'stream_url' => $validated['stream_url'],
            'use_proxy'  => $request->boolean('use_proxy'),
            'is_active'  => $request->boolean('is_active'),
        ]);

        return back()->with('success', 'Data kamera CCTV diperbarui.');
    }

    public function toggle(Cctv $cctv)
    {
        $cctv->update(['is_active' => ! $cctv->is_active]);

        return back()->with('success', 'Status kamera CCTV diperbarui.');
    }

    public function destroy(Cctv $cctv)
    {
        $cctv->delete();

        return back()->with('success', 'Kamera CCTV dihapus.');
    }
}
