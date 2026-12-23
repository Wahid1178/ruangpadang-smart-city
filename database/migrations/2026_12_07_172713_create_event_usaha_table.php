<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('event_usaha', function (Blueprint $table) {
            $table->id();

            $table->foreignId('event_id')
                ->constrained('events')
                ->cascadeOnDelete();

            $table->foreignId('usaha_id')
                ->constrained('usahas')
                ->cascadeOnDelete();

            $table->timestamps();

            $table->unique(['event_id', 'usaha_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('event_usaha');
    }
};