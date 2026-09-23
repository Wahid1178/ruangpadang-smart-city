<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mitra_event_tickets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mitra_event_id')->constrained()->cascadeOnDelete();
            $table->string('name');           // Reguler, VIP, Early Bird
            $table->decimal('price', 12, 2)->default(0);
            $table->unsignedInteger('quota');
            $table->unsignedInteger('sold')->default(0);
            $table->dateTime('sales_start')->nullable();
            $table->dateTime('sales_end')->nullable();
            $table->enum('status', ['active', 'inactive', 'sold_out'])->default('active');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mitra_event_tickets');
    }
};
