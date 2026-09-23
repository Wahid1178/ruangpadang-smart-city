<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('destinations', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->enum('category', ['wisata_alam', 'wisata_bahari', 'cagar_budaya', 'heritage', 'kuliner_area', 'lainnya']);
            $table->string('kecamatan');
            $table->text('description')->nullable();
            $table->text('address')->nullable();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->string('cover_image')->nullable();
            $table->json('gallery')->nullable();
            $table->enum('status', ['draft', 'curated', 'published', 'archived'])->default('draft');
            $table->foreignId('curated_by')->nullable()->constrained('users');
            $table->timestamp('curated_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('destinations');
    }
};
