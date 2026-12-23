<?php

/**
 * MODUL WISATA (Clarissa Agatha Hasianna)
 * Tabel: kategori, destinasi, foto_destinasi
 * Ulasan destinasi disimpan di tabel bersama `ulasan` (jenis = 'wisata').
 */

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kategori', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 50)->unique();
            $table->string('slug', 60)->unique();
            $table->string('ikon', 50)->nullable();
            $table->timestamps();
        });

        Schema::create('destinasi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kategori_id')->constrained('kategori')->restrictOnDelete();
            $table->foreignId('pengelola_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('created_by')->constrained('users')->restrictOnDelete();
            $table->foreignId('diverifikasi_oleh')->nullable()->constrained('users')->nullOnDelete();
            $table->string('nama', 150)->index();
            $table->string('slug', 170)->unique();
            $table->text('deskripsi');
            $table->string('alamat', 255);
            $table->decimal('latitude', 10, 7);
            $table->decimal('longitude', 10, 7);
            $table->string('jam_operasional', 100)->nullable();
            $table->string('harga_tiket', 100)->nullable();
            $table->string('kontak', 50)->nullable();
            $table->decimal('rating_rata', 2, 1)->default(0);
            $table->unsignedInteger('jumlah_ulasan')->default(0);
            $table->boolean('is_published')->default(false);
            $table->enum('status_verifikasi', ['menunggu', 'disetujui', 'ditolak'])->default('menunggu')->index();
            $table->text('catatan_verifikasi')->nullable();
            $table->timestamp('diverifikasi_pada')->nullable();
            $table->timestamps();

            $table->index(['status_verifikasi', 'is_published']);
        });

        Schema::create('foto_destinasi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('destinasi_id')->constrained('destinasi')->cascadeOnDelete();
            $table->string('path', 255);
            $table->boolean('is_sampul')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('foto_destinasi');
        Schema::dropIfExists('destinasi');
        Schema::dropIfExists('kategori');
    }
};
