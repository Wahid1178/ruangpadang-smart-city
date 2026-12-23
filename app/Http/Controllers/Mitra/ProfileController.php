<?php

namespace App\Http\Controllers\Mitra;

use App\Http\Controllers\Controller;
use App\Models\MitraDocument;
use App\Models\MitraOperationalHour;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function edit(Request $request)
    {
        $mitra = $request->user()->mitra()->with(['documents', 'operationalHours', 'category'])->firstOrFail();

        return view('mitra.profile.edit', compact('mitra'));
    }

    public function update(Request $request)
    {
        $mitra = $request->user()->mitra()->firstOrFail();

        $data = $request->validate([
            'business_name' => 'required|string|max:150',
            'brand_name' => 'nullable|string|max:150',
            'owner_name' => 'required|string|max:150',
            'business_type' => 'required|in:perorangan,umkm,cv,pt,koperasi',
            'nib' => 'nullable|string|max:50',
            'is_halal_certified' => 'boolean',
            'halal_cert_number' => 'nullable|string|max:50',
            'description' => 'nullable|string',
            'kecamatan' => 'required|string|max:100',
            'address' => 'required|string',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'phone' => 'nullable|string|max:20',
            'whatsapp' => 'nullable|string|max:20',
            'email' => 'nullable|email',
            'logo' => 'nullable|image|max:2048',
            'cover' => 'nullable|image|max:4096',
        ]);

        if ($request->hasFile('logo')) {
            $data['logo_path'] = $request->file('logo')->store('mitra/logo', 'public');
        }
        if ($request->hasFile('cover')) {
            $data['cover_path'] = $request->file('cover')->store('mitra/cover', 'public');
        }

        // Perubahan data inti memicu review ulang admin
        $data['verification_status'] = 'in_review';

        $mitra->update($data);

        return back()->with('success', 'Profil berhasil diperbarui dan diajukan untuk peninjauan ulang.');
    }

    public function uploadDocument(Request $request)
    {
        $mitra = $request->user()->mitra()->firstOrFail();

        $data = $request->validate([
            'document_type' => 'required|in:nib,halal,siup,npwp,ktp_pemilik,izin_lokasi,lainnya',
            'file' => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ]);

        $path = $request->file('file')->store('mitra/documents', 'public');

        MitraDocument::create([
            'mitra_id' => $mitra->id,
            'document_type' => $data['document_type'],
            'file_name' => $request->file('file')->getClientOriginalName(),
            'file_path' => $path,
            'status' => 'pending',
        ]);

        return back()->with('success', 'Dokumen berhasil diunggah, menunggu verifikasi admin.');
    }

    public function updateOperationalHours(Request $request)
    {
        $mitra = $request->user()->mitra()->firstOrFail();

        $data = $request->validate([
            'hours' => 'required|array|size:7',
            'hours.*.day_of_week' => 'required|integer|between:0,6',
            'hours.*.open_time' => 'nullable|date_format:H:i',
            'hours.*.close_time' => 'nullable|date_format:H:i',
            'hours.*.is_closed' => 'boolean',
        ]);

        foreach ($data['hours'] as $row) {
            MitraOperationalHour::updateOrCreate(
                ['mitra_id' => $mitra->id, 'day_of_week' => $row['day_of_week']],
                $row
            );
        }

        return back()->with('success', 'Jam operasional berhasil diperbarui.');
    }

    public function publicView(Request $request)
{
    $mitra = $request->user()->mitra()->with('category')->firstOrFail();
    return view('mitra.profile.public', compact('mitra'));
}

public function rekap(Request $request)
{
    $mitra = $request->user()->mitra()->with(['documents', 'operationalHours'])->firstOrFail();
    return view('mitra.profile.rekap', compact('mitra'));
}
}
