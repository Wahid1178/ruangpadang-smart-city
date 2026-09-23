<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('opd_directories', function (Blueprint $table) {
            $table->id();
            $table->string('name');       // nama instansi/OPD
            $table->string('acronym')->nullable();
            $table->string('category')->nullable();
            $table->string('head_name')->nullable();
            $table->string('phone')->nullable();
            $table->string('email')->nullable();
            $table->text('address')->nullable();
            $table->enum('integration_status', ['connected', 'pending', 'disconnected'])->default('pending');
            $table->string('api_endpoint')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('opd_directories');
    }
};
