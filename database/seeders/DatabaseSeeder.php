<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Urutan penting: akun → Wisata (destinasi) → Kuliner & Event (butuh koordinat destinasi).
     */
    public function run(): void
    {
        $this->call([
            DemoUserSeeder::class,          // admin@ruangpadang.test, mitra@ruangpadang.test
            WisataIntegrasiSeeder::class,   // Modul Wisata: kategori, destinasi, foto, ulasan, akun pengelola & wisatawan
            PengelolaSeeder::class,
            PemilikSeeder::class,
            ModulTerpaduSeeder::class,      // Modul Kuliner + Event sesuai laporan, tertaut ke destinasi
            CctvSeeder::class,
        ]);
    }
}
