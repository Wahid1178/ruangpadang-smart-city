<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('gerais', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('nama_gerai');
            $table->string('tagline')->nullable();
            $table->string('tahun_berdiri', 10)->nullable();
            $table->text('alamat')->nullable();
            $table->string('latitude', 20)->nullable();
            $table->string('longitude', 20)->nullable();
            $table->string('wa', 20)->nullable();
            $table->string('telepon', 20)->nullable();
            $table->boolean('status_buka')->default(true);
            $table->json('jadwal')->nullable();          // jam operasional
            $table->json('layanan')->nullable();         // model penyajian
            $table->json('fasilitas')->nullable();
            $table->string('foto_utama')->nullable();
            $table->json('galeri')->nullable();          // array path foto
            $table->string('rekening_bank')->nullable();
            $table->string('nama_rekening')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gerais');
    }
};
