<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mitra_order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mitra_order_id')->constrained()->cascadeOnDelete();
            $table->foreignId('mitra_product_id')->nullable()->constrained()->nullOnDelete();
            $table->string('product_name');   // snapshot nama saat transaksi
            $table->unsignedInteger('qty')->default(1);
            $table->decimal('price', 12, 2);
            $table->decimal('subtotal', 14, 2);
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mitra_order_items');
    }
};
