<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Penyelarasan tiga modul RuangPadang.
 *
 * Kuliner (laporan Bulan Derby, Tabel 3.24–3.27):
 *  - usahas      : status_verifikasi, catatan/oleh/pada verifikasi, jam_operasional, rating_rata, jumlah_ulasan
 *  - makanan_khas: katalog makanan khas Minang (UC-10)
 *  - menus       : relasi ke makanan_khas + status ketersediaan
 *
 * Wisata (laporan Clarissa, Tabel 3.37 "destinasi - event"):
 *  - events / mitra_events : destinasi_id (ON DELETE SET NULL) agar event dapat ditautkan ke destinasi
 */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('makanan_khas')) {
            Schema::create('makanan_khas', function (Blueprint $t) {
                $t->id();
                $t->string('nama', 100)->unique();
                $t->string('slug', 120)->unique();
                $t->string('asal_daerah', 100)->nullable();
                $t->text('deskripsi')->nullable();
                $t->string('gambar')->nullable();
                $t->timestamps();
            });
        }

        Schema::table('usahas', function (Blueprint $t) {
            if (! Schema::hasColumn('usahas', 'jam_operasional')) {
                $t->string('jam_operasional', 100)->nullable()->after('deskripsi');
            }
            if (! Schema::hasColumn('usahas', 'status_verifikasi')) {
                $t->enum('status_verifikasi', ['menunggu', 'disetujui', 'ditolak'])->default('menunggu')->index()->after('website');
                $t->text('catatan_verifikasi')->nullable()->after('status_verifikasi');
                $t->foreignId('diverifikasi_oleh')->nullable()->after('catatan_verifikasi')->constrained('users')->nullOnDelete();
                $t->timestamp('diverifikasi_pada')->nullable()->after('diverifikasi_oleh');
            }
            if (! Schema::hasColumn('usahas', 'rating_rata')) {
                $t->decimal('rating_rata', 2, 1)->default(0)->after('diverifikasi_pada');
                $t->unsignedInteger('jumlah_ulasan')->default(0)->after('rating_rata');
            }
        });

        // Data usaha yang sudah ada sebelumnya dianggap sudah terverifikasi.
        DB::table('usahas')->update(['status_verifikasi' => 'disetujui']);

        Schema::table('menus', function (Blueprint $t) {
            if (! Schema::hasColumn('menus', 'makanan_khas_id')) {
                $t->foreignId('makanan_khas_id')->nullable()->after('usaha_id')->constrained('makanan_khas')->nullOnDelete();
            }
            if (! Schema::hasColumn('menus', 'tersedia')) {
                $t->boolean('tersedia')->default(true)->after('foto');
            }
        });

        foreach (['events', 'mitra_events'] as $tabel) {
            if (Schema::hasTable($tabel) && ! Schema::hasColumn($tabel, 'destinasi_id')) {
                Schema::table($tabel, function (Blueprint $t) {
                    $t->foreignId('destinasi_id')->nullable()->after('id')->constrained('destinasi')->nullOnDelete();
                });
            }
        }
    }

    public function down(): void
    {
        foreach (['events', 'mitra_events'] as $tabel) {
            if (Schema::hasColumn($tabel, 'destinasi_id')) {
                Schema::table($tabel, function (Blueprint $t) {
                    $t->dropConstrainedForeignId('destinasi_id');
                });
            }
        }

        Schema::table('menus', function (Blueprint $t) {
            if (Schema::hasColumn('menus', 'makanan_khas_id')) {
                $t->dropConstrainedForeignId('makanan_khas_id');
            }
            if (Schema::hasColumn('menus', 'tersedia')) {
                $t->dropColumn('tersedia');
            }
        });

        Schema::table('usahas', function (Blueprint $t) {
            if (Schema::hasColumn('usahas', 'diverifikasi_oleh')) {
                $t->dropConstrainedForeignId('diverifikasi_oleh');
            }
            foreach (['jam_operasional', 'status_verifikasi', 'catatan_verifikasi', 'diverifikasi_pada', 'rating_rata', 'jumlah_ulasan'] as $c) {
                if (Schema::hasColumn('usahas', $c)) {
                    $t->dropColumn($c);
                }
            }
        });

        Schema::dropIfExists('makanan_khas');
    }
};
