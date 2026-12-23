<?php

namespace Database\Seeders;

use App\Models\Usaha;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class PemilikSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $pemilik = User::firstOrNew(['email' => 'pemilik@ruangpadang.test']);
        $pemilik->name = 'Pemilik Kuliner Padang';
        $pemilik->password = Hash::make('password');
        $pemilik->role = 'pemilik';
        $pemilik->is_active = true;
        $pemilik->email_verified_at = now();
        $pemilik->save();

        // Pastikan akun pemilik punya usaha agar dashboard tidak kosong
        if (Usaha::where('user_id', $pemilik->id)->doesntExist()) {
            $usahaKosong = Usaha::whereNull('user_id')->take(4)->get();

            if ($usahaKosong->isNotEmpty()) {
                Usaha::whereIn('id', $usahaKosong->pluck('id'))
                    ->update(['user_id' => $pemilik->id]);
            } else {
                $contohUsaha = [
                    [
                        'nama'      => 'Rumah Makan Lamun Ombak',
                        'kategori'  => 'Rumah Makan Padang',
                        'alamat'    => 'Jl. Khatib Sulaiman No. 99',
                        'kecamatan' => 'Padang Utara',
                        'telepon'   => '081234567801',
                        'deskripsi' => 'Sajian masakan Minang autentik di Kota Padang.',
                        'latitude'  => -0.9189,
                        'longitude' => 100.3584,
                    ],
                    [
                        'nama'      => 'Sate Mak Syukur Padang',
                        'kategori'  => 'Sate Padang',
                        'alamat'    => 'Jl. S. Parman No. 12',
                        'kecamatan' => 'Padang Utara',
                        'telepon'   => '081234567802',
                        'deskripsi' => 'Sate Padang daging sapi dengan kuah kental khas.',
                        'latitude'  => -0.9235,
                        'longitude' => 100.3531,
                    ],
                    [
                        'nama'      => 'Ado Kopi Padang',
                        'kategori'  => 'Cafe & Kopi',
                        'alamat'    => 'Jl. Pondok No. 45',
                        'kecamatan' => 'Padang Barat',
                        'telepon'   => '081234567803',
                        'deskripsi' => 'Kedai kopi dan camilan khas di pusat kota.',
                        'latitude'  => -0.9551,
                        'longitude' => 100.3592,
                    ],
                    [
                        'nama'      => 'Martabak Kubang Hayuda',
                        'kategori'  => 'Kuliner Malam',
                        'alamat'    => 'Jl. Prof. M. Yamin SH No. 138B',
                        'kecamatan' => 'Padang Barat',
                        'telepon'   => '081234567804',
                        'deskripsi' => 'Martabak mesir dan roti cane khas Minangkabau.',
                        'latitude'  => -0.9512,
                        'longitude' => 100.3578,
                    ],
                ];

                foreach ($contohUsaha as $item) {
                    Usaha::forceCreate(array_merge($item, [
                        'user_id' => $pemilik->id,
                    ]));
                }
            }
        }
    }
}
