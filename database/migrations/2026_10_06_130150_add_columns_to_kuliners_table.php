<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('kuliners', function (Blueprint $table) {
            $table->string('nama')->nullable();
            $table->string('slug')->unique()->nullable();
            $table->string('kategori')->nullable();          // misal: Rumah Makan Padang, Sate, Es Durian, dll
            $table->string('kawasan')->nullable();           // misal: Pondok, Taplau, dll
            $table->string('alamat')->nullable();
            $table->string('lokasi')->nullable();
            $table->text('deskripsi')->nullable();
            $table->string('deskripsi_singkat')->nullable();
            $table->string('gambar')->nullable();
            $table->decimal('rating', 3, 1)->nullable();
            $table->unsignedInteger('jumlah_ulasan')->default(0);
            $table->string('jam_buka')->nullable();
            $table->string('jam_tutup')->nullable();
            $table->string('rentang_harga')->nullable();     // misal: "Rp 30rb - 70rb"
            $table->unsignedInteger('harga_min')->nullable();
            $table->unsignedInteger('harga_max')->nullable();
            $table->string('label')->nullable();             // misal: "Sejak 1949", "Legendaris"
            $table->text('menu_andalan')->nullable();        // bisa dipisah koma
            $table->text('fasilitas')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('kuliners', function (Blueprint $table) {
            $table->dropColumn([
                'nama', 'slug', 'kategori', 'kawasan', 'alamat', 'lokasi',
                'deskripsi', 'deskripsi_singkat', 'gambar', 'rating',
                'jumlah_ulasan', 'jam_buka', 'jam_tutup', 'rentang_harga',
                'harga_min', 'harga_max', 'label', 'menu_andalan', 'fasilitas',
            ]);
        });
    }
};
