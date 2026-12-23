<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::table('mitra_events', function (Blueprint $table) {
        if (!Schema::hasColumn('mitra_events', 'verification_status')) {
            $table->string('verification_status')->default('pending')->after('id'); // pending, approved, rejected
        }
        if (!Schema::hasColumn('mitra_events', 'rejection_reason')) {
            $table->text('rejection_reason')->nullable();
        }
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('mitra_events', function (Blueprint $table) {
            //
        });
    }
};
