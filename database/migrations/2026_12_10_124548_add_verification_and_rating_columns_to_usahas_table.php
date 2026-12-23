<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('usahas', function (Blueprint $table) {
            if (! Schema::hasColumn('usahas', 'status_verifikasi')) {
                $table->string('status_verifikasi', 30)->default('disetujui')->index();
            }
            if (! Schema::hasColumn('usahas', 'jumlah_ulasan')) {
                $table->unsignedInteger('jumlah_ulasan')->default(0);
            }
            if (! Schema::hasColumn('usahas', 'rating_rata')) {
                $table->decimal('rating_rata', 3, 2)->default(0);
            }
        });
    }

    public function down(): void
    {
        Schema::table('usahas', function (Blueprint $table) {
            $cols = array_filter(
                ['status_verifikasi', 'jumlah_ulasan', 'rating_rata'],
                fn ($col) => Schema::hasColumn('usahas', $col)
            );

            if (! empty($cols)) {
                $table->dropColumn($cols);
            }
        });
    }
};
