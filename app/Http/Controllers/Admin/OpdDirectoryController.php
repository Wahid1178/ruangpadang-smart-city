<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\OpdDirectory;
use Illuminate\Http\Request;

class OpdDirectoryController extends Controller
{
    public function index(Request $request)
    {
        $opds = OpdDirectory::when($request->search, fn ($q) => $q->where('name', 'like', "%{$request->search}%"))
            ->when($request->status, fn ($q) => $q->where('integration_status', $request->status))
            ->paginate(15);

        return view('admin.opd.index', compact('opds'));
    }

    public function create()
    {
        return view('admin.opd.create');
    }

    public function store(Request $request)
    {
        OpdDirectory::create($this->validated($request));

        return redirect()->route('admin.opd.index')->with('success', 'OPD berhasil ditambahkan.');
    }

    public function edit(OpdDirectory $opd)
    {
        return view('admin.opd.edit', compact('opd'));
    }

    public function update(Request $request, OpdDirectory $opd)
    {
        $opd->update($this->validated($request));

        return redirect()->route('admin.opd.index')->with('success', 'OPD berhasil diperbarui.');
    }

    public function show(OpdDirectory $opd)
    {
        return view('admin.opd.show', compact('opd'));
    }

    public function destroy(OpdDirectory $opd)
    {
        $opd->delete();

        return back()->with('success', 'OPD berhasil dihapus.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'name' => 'required|string|max:150',
            'acronym' => 'nullable|string|max:30',
            'category' => 'nullable|string|max:100',
            'head_name' => 'nullable|string|max:150',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email',
            'address' => 'nullable|string',
            'integration_status' => 'required|in:connected,pending,disconnected',
            'api_endpoint' => 'nullable|url',
        ]);
    }
}
