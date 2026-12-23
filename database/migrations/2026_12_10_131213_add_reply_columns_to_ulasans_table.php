<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ulasans', function (Blueprint $table) {
            if (! Schema::hasColumn('ulasans', 'reply')) {
                $table->text('reply')->nullable()->after('status');
            }
            if (! Schema::hasColumn('ulasans', 'replied_at')) {
                $table->timestamp('replied_at')->nullable()->after('reply');
            }
        });
    }

    public function down(): void
    {
        Schema::table('ulasans', function (Blueprint $table) {
            $cols = array_filter(
                ['reply', 'replied_at'],
                fn ($col) => Schema::hasColumn('ulasans', $col)
            );
            if (! empty($cols)) {
                $table->dropColumn($cols);
            }
        });
    }
};
