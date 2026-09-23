<?php

namespace App\Http\Controllers;

use App\Models\Laporan;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    /**
     * Daftar kategori laporan.
     */
    private function categories()
    {
        return collect([
            (object) [
                'id' => 1,
                'name' => 'Infrastruktur & Jalan',
                'icon' => 'construction',
            ],
            (object) [
                'id' => 2,
                'name' => 'Kebersihan & Lingkungan',
                'icon' => 'delete_sweep',
            ],
            (object) [
                'id' => 3,
                'name' => 'Pariwisata',
                'icon' => 'travel_explore',
            ],
            (object) [
                'id' => 4,
                'name' => 'Pelayanan Publik',
                'icon' => 'support_agent',
            ],
            (object) [
                'id' => 5,
                'name' => 'Fasilitas Umum',
                'icon' => 'domain',
            ],
            (object) [
                'id' => 6,
                'name' => 'Keamanan & Ketertiban',
                'icon' => 'security',
            ],
            (object) [
                'id' => 7,
                'name' => 'Transportasi',
                'icon' => 'directions_bus',
            ],
            (object) [
                'id' => 8,
                'name' => 'Lainnya',
                'icon' => 'report',
            ],
        ]);
    }

    /**
     * Daftar kecamatan.
     */
    private function districts()
    {
        return collect([
            (object) ['id' => 1, 'name' => 'Padang Barat'],
            (object) ['id' => 2, 'name' => 'Padang Timur'],
            (object) ['id' => 3, 'name' => 'Padang Selatan'],
            (object) ['id' => 4, 'name' => 'Padang Utara'],
            (object) ['id' => 5, 'name' => 'Nanggalo'],
            (object) ['id' => 6, 'name' => 'Kuranji'],
            (object) ['id' => 7, 'name' => 'Pauh'],
            (object) ['id' => 8, 'name' => 'Koto Tangah'],
            (object) ['id' => 9, 'name' => 'Lubuk Begalung'],
            (object) ['id' => 10, 'name' => 'Lubuk Kilangan'],
            (object) ['id' => 11, 'name' => 'Bungus Teluk Kabung'],
        ]);
    }

    /**
     * Halaman laporan.
     */
    public function index()
    {
        $categories = $this->categories();
        $districts = $this->districts();

        return view('pages.laporan.index', compact(
            'categories',
            'districts'
        ));
    }

    /**
     * Simpan laporan.
     */
    public function store(Request $request)
    {
        $categoryIds = $this->categories()
            ->pluck('id')
            ->implode(',');

        $validated = $request->validate([
            'category_id' => [
                'required',
                'integer',
                'in:' . $categoryIds,
            ],

            'district_id' => [
                'required',
                'integer',
            ],

            'title' => [
                'required',
                'string',
                'max:150',
            ],

            'description' => [
                'required',
                'string',
                'max:5000',
            ],

            'location' => [
                'nullable',
                'string',
                'max:255',
            ],

            'latitude' => [
                'nullable',
                'numeric',
            ],

            'longitude' => [
                'nullable',
                'numeric',
            ],

            'photo' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],
        ]);

        /*
        |--------------------------------------------------------------------------
        | Validasi kecamatan
        |--------------------------------------------------------------------------
        */

        $districtExists = $this->districts()
            ->contains('id', (int) $validated['district_id']);

        if (!$districtExists) {
            return back()
                ->withInput()
                ->withErrors([
                    'district_id' => 'Kecamatan yang dipilih tidak valid.',
                ]);
        }

        /*
        |--------------------------------------------------------------------------
        | Upload foto
        |--------------------------------------------------------------------------
        */

        if ($request->hasFile('photo')) {
            $validated['photo'] = $request
                ->file('photo')
                ->store('laporan', 'public');
        }

        /*
        |--------------------------------------------------------------------------
        | Status awal laporan
        |--------------------------------------------------------------------------
        */

        $validated['status'] = 'pending';

        /*
        |--------------------------------------------------------------------------
        | Simpan laporan
        |--------------------------------------------------------------------------
        */

        Laporan::create($validated);

        /*
        |--------------------------------------------------------------------------
        | Kembali ke halaman laporan
        |--------------------------------------------------------------------------
        */

        return redirect()
            ->route('laporan.index')
            ->with('success', 'Laporan berhasil dikirim.');
    }
}
