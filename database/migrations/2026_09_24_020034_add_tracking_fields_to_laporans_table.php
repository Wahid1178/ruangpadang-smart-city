<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('laporans', function (Blueprint $table) {
            if (! Schema::hasColumn('laporans', 'ticket_code')) {
                $table->string('ticket_code', 32)->nullable()->unique()->after('id');
            }
            if (! Schema::hasColumn('laporans', 'sub_district')) {
                $table->string('sub_district', 100)->nullable();
            }
            if (! Schema::hasColumn('laporans', 'address_note')) {
                $table->string('address_note', 255)->nullable();
            }
            if (! Schema::hasColumn('laporans', 'reporter_name')) {
                $table->string('reporter_name', 100)->nullable();
            }
            if (! Schema::hasColumn('laporans', 'phone_number')) {
                $table->string('phone_number', 20)->nullable();
            }
            if (! Schema::hasColumn('laporans', 'is_anonymous')) {
                $table->boolean('is_anonymous')->default(false);
            }
            if (! Schema::hasColumn('laporans', 'photos')) {
                $table->json('photos')->nullable();
            }
            // pastikan status string (bukan enum ketat) jika perlu
        });
    }

    public function down(): void
    {
        Schema::table('laporans', function (Blueprint $table) {
            $cols = ['ticket_code', 'sub_district', 'address_note', 'reporter_name', 'phone_number', 'is_anonymous', 'photos'];
            foreach ($cols as $col) {
                if (Schema::hasColumn('laporans', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
