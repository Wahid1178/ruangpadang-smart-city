<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    // Dashboard utama admin (tetap mengarah ke pages.admin.dashboard milik ruangpadangv2)
    public function dashboard()
    {
        return view('pages.admin.dashboard', [
            'totalPengguna' => User::count(),
            'totalPemilik' => User::where('role', 'pemilik')->count(),
            'totalPengunjung' => User::whereIn('role', ['pengunjung', 'user'])->count(),
            'menuMenunggu' => Menu::where('status', 'menunggu')->count(),
        ]);
    }

    /** Peran yang dikenal sistem (semua modul). */
    public const PERAN = [
        'admin' => 'Administrator',
        'pengelola' => 'Pengelola Wisata',
        'pemilik' => 'Pemilik Usaha Kuliner',
        'mitra' => 'Mitra Event',
        'wisatawan' => 'Wisatawan',
    ];

    // Menampilkan seluruh akun pengguna beserta filter pencarian & role
    public function pengguna(Request $request)
    {
        $pengguna = User::query()
            ->when($request->filled('cari'), fn ($q) => $q->where(fn ($w) => $w
                ->where('name', 'like', "%{$request->cari}%")->orWhere('email', 'like', "%{$request->cari}%")))
            ->when($request->filled('role'), fn ($q) => $q->where('role', $request->role))
            ->withCount(['destinasiDikelola'])
            ->latest()->paginate(15)->withQueryString();

        return view('dashboard.pengguna', [
            'pengguna' => $pengguna,
            'peran' => self::PERAN,
            'jumlah' => User::selectRaw('role, COUNT(*) c')->groupBy('role')->pluck('c', 'role'),
            // Destinasi tanpa pengelola — bisa langsung ditautkan saat membuat akun pengelola
            'destinasiTanpaPengelola' => \App\Models\Destinasi::whereNull('pengelola_id')->orderBy('nama')->get(['id', 'nama']),
        ]);
    }

    // Admin membuat akun (mis. akun pengelola wisata — laporan modul wisata)
    public function simpanPengguna(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:150',
            'email' => 'required|email|max:150|unique:users,email',
            'role' => 'required|in:' . implode(',', array_keys(self::PERAN)),
            'password' => 'required|string|min:8',
            'destinasi_ids' => 'nullable|array',
            'destinasi_ids.*' => 'integer|exists:destinasi,id',
        ]);

        $user = User::create([
            'name' => $data['name'], 'email' => $data['email'], 'role' => $data['role'],
            'password' => Hash::make($data['password']), 'is_active' => true,
        ]);
        $user->forceFill(['email_verified_at' => now()])->save();

        if ($data['role'] === 'pengelola' && ! empty($data['destinasi_ids'])) {
            \App\Models\Destinasi::whereIn('id', $data['destinasi_ids'])->whereNull('pengelola_id')->update(['pengelola_id' => $user->id]);
        }

        return back()->with('success', "Akun {$user->name} (" . self::PERAN[$user->role] . ') berhasil dibuat.');
    }

    // Mengubah role pengguna
    public function updateRole(Request $request, $id)
    {
        $request->validate(['role' => 'required|in:' . implode(',', array_keys(self::PERAN))]);
        $user = User::findOrFail($id);

        if ($user->id === Auth::id()) {
            return back()->with('error', 'Kamu tidak bisa mengubah role akun sendiri.');
        }
        if ($user->role === 'admin' && $request->role !== 'admin' && User::where('role', 'admin')->count() <= 1) {
            return back()->with('error', 'Admin terakhir tidak boleh diubah perannya.');
        }

        $user->update(['role' => $request->role]);

        return back()->with('success', "Peran {$user->name} diubah menjadi " . self::PERAN[$user->role] . '.');
    }

    // Mengaktifkan / menonaktifkan akun (akun nonaktif tidak bisa masuk dashboard)
    public function toggleAktif($id)
    {
        $user = User::findOrFail($id);
        if ($user->id === Auth::id()) {
            return back()->with('error', 'Kamu tidak bisa menonaktifkan akun sendiri.');
        }
        $user->update(['is_active' => ! $user->is_active]);

        return back()->with('success', "Akun {$user->name} " . ($user->is_active ? 'diaktifkan.' : 'dinonaktifkan.'));
    }

    // Menghapus akun pengguna
    public function hapusPengguna($id)
    {
        $user = User::findOrFail($id);

        if ($user->id === Auth::id()) {
            return back()->with('error', 'Kamu tidak bisa menghapus akun sendiri.');
        }
        if ($user->role === 'admin' && User::where('role', 'admin')->count() <= 1) {
            return back()->with('error', 'Admin terakhir tidak boleh dihapus.');
        }

        // Usaha (set null), profil mitra & event-nya (cascade) jangan sampai yatim/terhapus tanpa sengaja.
        $terkait = array_filter([
            \App\Models\Usaha::where('user_id', $user->id)->count() ? 'usaha kuliner' : null,
            \App\Models\Mitra::where('user_id', $user->id)->exists() ? 'profil mitra event' : null,
            $user->destinasiDikelola()->exists() ? 'destinasi kelolaan' : null,
        ]);
        if ($terkait) {
            return back()->with('error', "Akun {$user->name} masih memiliki " . implode(', ', $terkait) . '. Nonaktifkan akun ini, atau pindahkan datanya lebih dulu.');
        }

        try {
            // Ulasan akun ikut terhapus (cascade) → hitung ulang rating objek yang diulas.
            $diulas = \App\Models\UlasanWisata::where('user_id', $user->id)->get();
            \Illuminate\Support\Facades\DB::transaction(function () use ($user, $diulas) {
                $user->delete();
                $diulas->each->sinkronRatingObjek();
            });
        } catch (\Illuminate\Database\QueryException $e) {
            return back()->with('error', "Akun {$user->name} masih memiliki data terkait (usaha, destinasi, event, atau pesanan). Nonaktifkan akun ini sebagai gantinya.");
        }

        return back()->with('success', 'Akun pengguna berhasil dihapus.');
    }

    public function persetujuanMenu()
    {
        $menus = Menu::with('usaha')
            ->where('status', 'menunggu')
            ->latest()
            ->paginate(10);

        return view('dashboard.admin-menu', compact('menus'));
    }

    // Menyetujui menu kuliner
    public function setujuiMenu($id)
    {
        $menu = Menu::where('status', 'menunggu')->findOrFail($id);

        $menu->update([
            'status' => 'disetujui',
            'catatan_admin' => null,
        ]);

        return back()->with('success', 'Menu berhasil disetujui.');
    }

    // Menolak menu kuliner dengan catatan
    public function tolakMenu(Request $request, $id)
    {
        $data = $request->validate([
            'catatan_admin' => 'required|string|max:1000',
        ]);

        $menu = Menu::where('status', 'menunggu')->findOrFail($id);

        $menu->update([
            'status' => 'ditolak',
            'catatan_admin' => $data['catatan_admin'],
        ]);

        return back()->with('success', 'Menu berhasil ditolak.');
    }
}
