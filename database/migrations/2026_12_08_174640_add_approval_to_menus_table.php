<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('menus', function (Blueprint $table) {
            $table->string('status')
                ->default('menunggu');

            $table->text('catatan_admin')->nullable();
        });

        // Menu lama tetap tampil di website.
        DB::table('menus')->update([
            'status' => 'disetujui',
        ]);
    }

    public function down(): void
    {
        Schema::table('menus', function (Blueprint $table) {
            $table->dropColumn(['status', 'catatan_admin']);
        });
    }
};