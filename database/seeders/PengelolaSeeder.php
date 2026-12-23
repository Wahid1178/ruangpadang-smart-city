<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class PengelolaSeeder extends Seeder
{
    public function run(): void
    {
        $email = 'pengelola@example.com';

        $attributes = [
            'name'     => 'Pengelola Wisata',
            'password' => Hash::make('password123'),
            'role'     => 'pengelola',
        ];

        if (Schema::hasColumn('users', 'is_active')) {
            $attributes['is_active'] = true;
        }

        if (Schema::hasColumn('users', 'email_verified_at')) {
            $attributes['email_verified_at'] = now();
        }

        if (Schema::hasColumn('users', 'phone_number')) {
            $attributes['phone_number'] = '081234567890';
        }

        if (Schema::hasColumn('users', 'nik')) {
            $attributes['nik'] = '1371010101010001';
        }

        User::updateOrCreate(
            ['email' => $email],
            $attributes
        );
    }
}

