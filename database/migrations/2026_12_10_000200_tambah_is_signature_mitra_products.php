<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Kolom `is_signature` dipakai form produk mitra & pengawasan admin tetapi belum ada di tabel. */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('mitra_products', 'is_signature')) {
            Schema::table('mitra_products', fn (Blueprint $t) => $t->boolean('is_signature')->default(false)->after('is_featured'));
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('mitra_products', 'is_signature')) {
            Schema::table('mitra_products', fn (Blueprint $t) => $t->dropColumn('is_signature'));
        }
    }
};
