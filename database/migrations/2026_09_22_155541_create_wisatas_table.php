<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('wisatas', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('slug')->unique();
            $table->text('deskripsi')->nullable();
            $table->text('sejarah')->nullable();

            $table->string('kategori')->nullable(); // mis. Wisata Bahari & Budaya
            $table->string('alamat')->nullable();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();

            $table->decimal('retribusi_domestik', 10, 2)->default(0);
            $table->decimal('retribusi_anak', 10, 2)->default(0);
            $table->decimal('retribusi_mancanegara', 10, 2)->default(0);
            $table->decimal('parkir_motor', 10, 2)->default(0);
            $table->decimal('parkir_mobil', 10, 2)->default(0);

            $table->string('jam_buka')->nullable(); // mis. "06:00 - 18:30"
            $table->string('foto_url')->nullable();

            $table->enum('status', ['aktif', 'nonaktif'])->default('aktif');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('wisatas');
    }
};
