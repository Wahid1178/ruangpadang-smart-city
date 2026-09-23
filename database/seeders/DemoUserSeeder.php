<?php

namespace Database\Seeders;

use App\Models\Mitra;
use App\Models\MitraCategory;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoUserSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::create([
            'name' => 'Admin Diskominfo',
            'email' => 'admin@ruangpadang.test',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'is_active' => true,
        ]);

        $mitraUser = User::create([
            'name' => 'Pemilik Usaha Demo',
            'email' => 'mitra@ruangpadang.test',
            'password' => Hash::make('password'),
            'role' => 'mitra',
            'is_active' => true,
        ]);

        $category = MitraCategory::firstOrCreate(['slug' => 'kuliner'], ['name' => 'Kuliner']);

        Mitra::create([
            'user_id' => $mitraUser->id,
            'mitra_category_id' => $category->id,
            'business_name' => 'Usaha Demo Padang',
            'owner_name' => $mitraUser->name,
            'business_type' => 'umkm',
            'kecamatan' => 'Padang Timur',
            'address' => 'Jl. Contoh No. 1, Padang',
            'verification_status' => 'approved',
            'status' => 'active',
            'verified_at' => now(),
        ]);
    }
}
