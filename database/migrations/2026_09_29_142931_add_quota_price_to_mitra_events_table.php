<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('mitra_events', function (Blueprint $table) {
            // Cek dulu kolom mana yang belum ada, sesuaikan jika perlu
            if (!Schema::hasColumn('mitra_events', 'quota')) {
                $table->unsignedInteger('quota')->nullable()->after('end_date');
            }

            if (!Schema::hasColumn('mitra_events', 'price')) {
                $table->decimal('price', 15, 2)->nullable()->after('quota');
            }

            if (!Schema::hasColumn('mitra_events', 'cover_path')) {
                $table->string('cover_path')->nullable()->after('price');
            }

            if (!Schema::hasColumn('mitra_events', 'verification_status')) {
                $table->string('verification_status')->default('pending')->after('cover_path');
            }

            if (!Schema::hasColumn('mitra_events', 'rejection_reason')) {
                $table->text('rejection_reason')->nullable()->after('verification_status');
            }

            if (!Schema::hasColumn('mitra_events', 'slug')) {
                $table->string('slug')->nullable()->after('title');
            }
        });
    }

    public function down(): void
    {
        Schema::table('mitra_events', function (Blueprint $table) {
            $table->dropColumn([
                'quota',
                'price',
                'cover_path',
                'verification_status',
                'rejection_reason',
                'slug',
            ]);
        });
    }
};
