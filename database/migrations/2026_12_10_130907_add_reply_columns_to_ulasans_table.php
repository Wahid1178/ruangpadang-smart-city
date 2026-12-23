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
        Schema::table('ulasans', function (\Illuminate\Database\Schema\Blueprint $table) {
    if (! \Illuminate\Support\Facades\Schema::hasColumn('ulasans', 'reply')) {
        $table->text('reply')->nullable();
    }
    if (! \Illuminate\Support\Facades\Schema::hasColumn('ulasans', 'replied_at')) {
        $table->timestamp('replied_at')->nullable();
    }
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('ulasans', function (Blueprint $table) {
            //
        });
    }
};
