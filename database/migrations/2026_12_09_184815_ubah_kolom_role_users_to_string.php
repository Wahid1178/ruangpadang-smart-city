<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('users', 'role')) {
            DB::table('users')->whereNull('role')->update(['role' => 'wisatawan']);

            if (in_array(DB::getDriverName(), ['mysql', 'mariadb'])) {
                DB::statement("ALTER TABLE `users` MODIFY COLUMN `role` VARCHAR(30) NOT NULL DEFAULT 'wisatawan'");
            }
        }
    }

    public function down(): void
    {
        // Tidak dikembalikan ke ENUM agar data role gabungan tidak terpotong.
    }
};
