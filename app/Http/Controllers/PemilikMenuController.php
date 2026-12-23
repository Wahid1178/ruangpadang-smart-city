<?php

namespace App\Http\Controllers;

use App\Models\MakananKhas;
use App\Models\Menu;
use Illuminate\Support\Facades\Storage;
use App\Models\Usaha;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PemilikMenuController extends Controller
{
    // Memastikan usaha merupakan milik pemilik yang login
    private function cariUsaha($id)
    {
        return Usaha::where('user_id', Auth::id())
            ->where('id', $id)
            ->firstOrFail();
    }

    // Menampilkan daftar menu
    public function index($usahaId)
    {
        $usaha = $this->cariUsaha($usahaId);

        $menus = Menu::where('usaha_id', $usaha->id)
            ->orderBy('nama')
            ->get();

        return redirect()->to(route('pemilik.usaha.kelola', $usaha->id) . '#menu');
    }

    // Form tambah menu
    public function create($usahaId)
    {
        $usaha = $this->cariUsaha($usahaId);

        return view('dashboard.pemilik.menu.form', compact('usaha') + ['makananKhas' => MakananKhas::orderBy('nama')->get()]);
    }

    // Simpan menu baru
    public function store(Request $request, $usahaId)
    {
        $usaha = $this->cariUsaha($usahaId);

        $data = $request->validate([
            'nama' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'harga' => 'required|integer|min:1',
            'makanan_khas_id' => 'nullable|exists:makanan_khas,id',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data['usaha_id'] = $usaha->id;
        $data['tersedia'] = $request->boolean('tersedia', true);
        $data['foto'] = $request->file('foto')?->store('menu', 'public');
        $data['status'] = 'menunggu';
        $data['catatan_admin'] = null;

        Menu::create($data);

        return redirect()
            ->route('pemilik.usaha.kelola', $usaha->id)
            ->with('success', 'Menu berhasil ditambahkan dan menunggu persetujuan admin.');
    }

    // Form edit menu
    public function edit($usahaId, $menuId)
    {
        $usaha = $this->cariUsaha($usahaId);

        $menu = Menu::where('usaha_id', $usaha->id)
            ->where('id', $menuId)
            ->firstOrFail();

        return view('dashboard.pemilik.menu.form', compact('usaha', 'menu') + ['makananKhas' => MakananKhas::orderBy('nama')->get()]);
    }

    // Simpan perubahan menu
    public function update(Request $request, $usahaId, $menuId)
    {
        $usaha = $this->cariUsaha($usahaId);

        $menu = Menu::where('usaha_id', $usaha->id)
            ->where('id', $menuId)
            ->firstOrFail();

        $data = $request->validate([
            'nama' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'harga' => 'required|integer|min:1',
            'makanan_khas_id' => 'nullable|exists:makanan_khas,id',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data['tersedia'] = $request->boolean('tersedia');
        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('menu', 'public');
        } else {
            unset($data['foto']);
        }
        $data['status'] = 'menunggu';
        $data['catatan_admin'] = null;

        $menu->update($data);

        return redirect()
            ->route('pemilik.usaha.kelola', $usaha->id)
            ->with('success', 'Menu diperbarui dan dikirim kembali untuk persetujuan admin.');
    }

    // Hapus menu
    public function destroy($usahaId, $menuId)
    {
        $usaha = $this->cariUsaha($usahaId);

        $menu = Menu::where('usaha_id', $usaha->id)
            ->where('id', $menuId)
            ->firstOrFail();

        $menu->delete();

        return redirect()
            ->route('pemilik.usaha.kelola', $usaha->id)
            ->with('success', 'Menu berhasil dihapus.');
    }
}
