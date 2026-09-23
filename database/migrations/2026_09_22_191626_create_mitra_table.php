<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mitras', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('mitra_category_id')->constrained('mitra_categories');

            $table->string('business_name');
            $table->string('brand_name')->nullable();
            $table->string('owner_name');
            $table->enum('business_type', ['perorangan', 'umkm', 'cv', 'pt', 'koperasi'])->default('umkm');

            $table->string('nib')->nullable();               // Nomor Induk Berusaha
            $table->boolean('is_halal_certified')->default(false);
            $table->string('halal_cert_number')->nullable();

            $table->text('description')->nullable();
            $table->string('kecamatan');
            $table->text('address');
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();

            $table->string('phone')->nullable();
            $table->string('whatsapp')->nullable();
            $table->string('email')->nullable();
            $table->string('logo_path')->nullable();
            $table->string('cover_path')->nullable();

            $table->enum('verification_status', ['pending', 'in_review', 'need_revision', 'approved', 'rejected'])
                  ->default('pending');
            $table->unsignedTinyInteger('verification_score')->nullable(); // skor AI Fit 0-100
            $table->text('rejection_reason')->nullable();
            $table->foreignId('verified_by')->nullable()->constrained('users');
            $table->timestamp('verified_at')->nullable();

            $table->enum('status', ['active', 'inactive', 'suspended'])->default('inactive');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mitras');
    }
};
