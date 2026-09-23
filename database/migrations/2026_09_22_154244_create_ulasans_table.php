<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ulasans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            // Relasi polymorphic: bisa ke Kuliner, Wisata, atau Event
            $table->morphs('ulasanable'); // ulasanable_id, ulasanable_type

            $table->unsignedTinyInteger('rating'); // 1 - 5
            $table->string('judul');
            $table->text('isi');

            $table->string('waktu_kunjungan', 7)->nullable(); // format YYYY-MM
            $table->enum('pengeluaran', ['kurang_25k', '25k_50k', '50k_100k', 'lebih_100k'])->nullable();
            $table->enum('rombongan', ['keluarga', 'pasangan', 'solo', 'komunitas', 'dinas'])->nullable();

            $table->enum('status', ['pending', 'terbit', 'ditolak'])->default('pending');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ulasans');
    }
};
