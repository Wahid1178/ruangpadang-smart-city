<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('destinasis', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('slug')->unique();
            $table->string('kategori')->nullable();          // contoh: Bahari, Religi, Sejarah
            $table->string('lokasi')->nullable();            // contoh: Padang Selatan
            $table->string('kecamatan')->nullable();
            $table->text('deskripsi')->nullable();
            $table->string('deskripsi_singkat')->nullable();
            $table->string('gambar')->nullable();
            $table->decimal('rating', 2, 1)->default(0);
            $table->unsignedInteger('jumlah_ulasan')->default(0);
            $table->string('jam_buka')->nullable();          // contoh: 06:00
            $table->string('jam_tutup')->nullable();         // contoh: 18:00
            $table->unsignedInteger('harga_tiket')->default(0);
            $table->boolean('is_gratis')->default(false);
            $table->json('fasilitas')->nullable();           // ["Parkir", "Musholla", "ATV"]
            $table->enum('status', ['aktif', 'nonaktif'])->default('aktif');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('destinasis');
    }
};  
