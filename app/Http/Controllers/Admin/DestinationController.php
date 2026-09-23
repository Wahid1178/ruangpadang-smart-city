<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Destination;
use Illuminate\Http\Request;

class DestinationController extends Controller
{
    public function index(Request $request)
    {
        $destinations = Destination::when($request->category, fn ($q) => $q->where('category', $request->category))
            ->when($request->status, fn ($q) => $q->where('status', $request->status))
            ->latest()
            ->paginate(15);

        return view('admin.destinasi.index', compact('destinations'));
    }

    public function create()
    {
        return view('admin.destinasi.create');
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        if ($request->hasFile('cover_image')) {
            $data['cover_image'] = $request->file('cover_image')->store('destinasi', 'public');
        }

        Destination::create($data);

        return redirect()->route('admin.destinasi.index')->with('success', 'Destinasi berhasil ditambahkan.');
    }

    public function edit(Destination $destinasi)
    {
        return view('admin.destinasi.edit', ['destination' => $destinasi]);
    }

    public function update(Request $request, Destination $destinasi)
    {
        $data = $this->validated($request);

        if ($request->hasFile('cover_image')) {
            $data['cover_image'] = $request->file('cover_image')->store('destinasi', 'public');
        }

        $destinasi->update($data);

        return redirect()->route('admin.destinasi.index')->with('success', 'Destinasi berhasil diperbarui.');
    }

    public function show(Destination $destinasi)
    {
        return view('admin.destinasi.show', ['destination' => $destinasi]);
    }

    public function destroy(Destination $destinasi)
    {
        $destinasi->delete();

        return back()->with('success', 'Destinasi berhasil dihapus.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'name' => 'required|string|max:150',
            'category' => 'required|in:wisata_alam,wisata_bahari,cagar_budaya,heritage,kuliner_area,lainnya',
            'kecamatan' => 'required|string|max:100',
            'description' => 'nullable|string',
            'address' => 'nullable|string',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'status' => 'required|in:draft,curated,published,archived',
            'cover_image' => 'nullable|image|max:4096',
        ]);
    }
}
