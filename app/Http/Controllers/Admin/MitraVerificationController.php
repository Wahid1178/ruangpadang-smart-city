<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Mitra;
use App\Models\MitraCategory;
use App\Models\User;
use Illuminate\Http\Request;

class MitraVerificationController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->get('status', 'pending'); // pending, approved, rejected, all
        $kecamatan = $request->get('kecamatan');
        $search = $request->get('q');

        $query = Mitra::with(['user', 'documents', 'category'])->latest();

        if ($status !== 'all') {
            $query->where('verification_status', $status);
        }

        if ($kecamatan) {
            $query->where('kecamatan', $kecamatan);
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('business_name', 'like', "%{$search}%")
                    ->orWhere('owner_name', 'like', "%{$search}%")
                    ->orWhere('nib', 'like', "%{$search}%");
            });
        }

        $mitras = $query->paginate(15)->withQueryString();

        $stats = [
            'pending' => Mitra::where('verification_status', 'pending')->count(),
            'approved' => Mitra::where('verification_status', 'approved')->count(),
            'rejected' => Mitra::where('verification_status', 'rejected')->count(),
            'all' => Mitra::count(),
        ];

        $kecamatans = Mitra::select('kecamatan')
            ->whereNotNull('kecamatan')
            ->distinct()
            ->orderBy('kecamatan')
            ->pluck('kecamatan');

        return view('admin.mitra.verifikasi.index', compact(
            'mitras',
            'stats',
            'status',
            'kecamatan',
            'search',
            'kecamatans'
        ));
    }

    public function create()
    {
        $categories = MitraCategory::orderBy('name')->get();
        // Kalau nama model/kolom beda, sesuaikan (misal: Category, nama, title, dll)

        return view('admin.mitra.verifikasi.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'business_name' => 'required|string|max:150',
            'owner_name' => 'required|string|max:100',
            'email' => 'nullable|email|max:100',
            'phone' => 'nullable|string|max:20',
            'kecamatan' => 'nullable|string|max:50',
            'address' => 'nullable|string',
            'mitra_category_id' => 'required|exists:mitra_categories,id', // WAJIB
            'is_halal_certified' => 'boolean',
            'logo' => 'nullable|image|max:2048',
            'photo' => 'nullable|image|max:2048',
            // Akun login
            'user_name' => 'required|string|max:100',
            'user_email' => 'required|email|unique:users,email',
            'user_password' => 'required|string|min:6',
        ]);

        // Buat akun user mitra
        $user = User::create([
            'name' => $data['user_name'],
            'email' => $data['user_email'],
            'password' => bcrypt($data['user_password']),
            'role' => 'mitra',
            'is_active' => true,
        ]);

        $logoPath = null;
        $photoPath = null;

        if ($request->hasFile('logo')) {
            $logoPath = $request->file('logo')->store('mitra/logos', 'public');
        }
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('mitra/photos', 'public');
        }

        $mitra = Mitra::create([
            'user_id' => $user->id,
            'mitra_category_id' => $data['mitra_category_id'], // WAJIB
            'business_name' => $data['business_name'],
            'owner_name' => $data['owner_name'],
            'email' => $data['email'] ?? $data['user_email'],
            'phone' => $data['phone'] ?? null,
            'kecamatan' => $data['kecamatan'] ?? null,
            'address' => $data['address'] ?? null,
            'is_halal_certified' => $request->boolean('is_halal_certified'),
            'logo_path' => $logoPath,
            'photo_path' => $photoPath,
            'verification_status' => 'approved',
            'verified_at' => now(),
        ]);

        return redirect()
            ->route('admin.mitra.verifikasi.index')
            ->with('success', 'Mitra berhasil ditambahkan dan langsung disetujui.');
    }

    public function show(Mitra $mitra)
    {
        $mitra->load(['user', 'documents', 'operationalHours', 'category']);

        return view('admin.mitra.verifikasi.show', compact('mitra'));
    }

    public function approve(Request $request, Mitra $mitra)
    {
        $mitra->update([
            'verification_status' => 'approved',
            'rejection_reason' => null,
            'verified_at' => now(),
        ]);

        return redirect()
            ->route('admin.mitra.verifikasi.index')
            ->with('success', "Mitra \"{$mitra->business_name}\" berhasil disetujui dan diaktifkan.");
    }

    public function reject(Request $request, Mitra $mitra)
    {
        $data = $request->validate([
            'rejection_reason' => 'required|string|max:1000',
        ]);

        $mitra->update([
            'verification_status' => 'rejected',
            'rejection_reason' => $data['rejection_reason'],
        ]);

        return redirect()
            ->route('admin.mitra.verifikasi')
            ->with('success', "Mitra \"{$mitra->business_name}\" ditolak. Alasan telah dikirim ke mitra.");
    }

    public function requestRevision(Request $request, Mitra $mitra)
    {
        $data = $request->validate([
            'rejection_reason' => 'required|string|max:1000',
        ]);

        $mitra->update([
            'verification_status' => 'pending',
            'rejection_reason' => $data['rejection_reason'],
        ]);

        return redirect()
            ->route('admin.mitra.verifikasi.show', $mitra)
            ->with('success', "Permintaan revisi dikirim ke \"{$mitra->business_name}\".");
    }
}
