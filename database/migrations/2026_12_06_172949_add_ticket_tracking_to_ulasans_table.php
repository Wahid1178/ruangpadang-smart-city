<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ulasans', function (Blueprint $table) {
            if (Schema::hasColumn('ulasans', 'user_id')) {
                $table->unsignedBigInteger('user_id')->nullable()->change();
            }
            if (! Schema::hasColumn('ulasans', 'booking_id')) {
                $table->unsignedBigInteger('booking_id')->nullable()->after('ulasanable_id');
            }
            if (! Schema::hasColumn('ulasans', 'ticket_code')) {
                $table->string('ticket_code', 100)->nullable()->index()->after('booking_id');
            }
            if (! Schema::hasColumn('ulasans', 'reviewer_name')) {
                $table->string('reviewer_name', 150)->nullable()->after('ticket_code');
            }
            if (! Schema::hasColumn('ulasans', 'reviewer_email')) {
                $table->string('reviewer_email', 150)->nullable()->after('reviewer_name');
            }
        });
    }

    public function down(): void
    {
        Schema::table('ulasans', function (Blueprint $table) {
            foreach (['booking_id', 'ticket_code', 'reviewer_name', 'reviewer_email'] as $col) {
                if (Schema::hasColumn('ulasans', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
