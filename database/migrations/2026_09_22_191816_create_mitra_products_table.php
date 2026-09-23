<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mitra_products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mitra_id')->constrained()->cascadeOnDelete();
            $table->string('name');                 // nama produk/layanan (bisa makanan, kamar, paket wisata, kerajinan)
            $table->string('category')->nullable(); // sub-kategori bebas sesuai jenis mitra
            $table->text('description')->nullable();
            $table->decimal('price', 12, 2)->default(0);
            $table->string('unit')->default('pcs');  // porsi/malam/paket/pcs/orang
            $table->integer('stock')->nullable();     // null = tanpa stok (jasa)
            $table->string('sku')->nullable();
            $table->string('image_path')->nullable();
            $table->boolean('is_available')->default(true);
            $table->boolean('is_featured')->default(false);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mitra_products');
    }
};
