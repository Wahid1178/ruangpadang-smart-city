<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mitra_orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_code')->unique();
            $table->foreignId('mitra_id')->constrained()->cascadeOnDelete();

            $table->string('customer_name');
            $table->string('customer_phone')->nullable();
            $table->enum('order_type', ['booking', 'reservation', 'pickup', 'delivery', 'on_site'])->default('booking');
            $table->string('unit_reference')->nullable(); // no. meja/kamar/slot, bebas sesuai jenis mitra
            $table->date('reservation_date')->nullable();
            $table->time('reservation_time')->nullable();
            $table->unsignedSmallInteger('guest_count')->nullable();

            $table->enum('status', ['pending', 'confirmed', 'processing', 'completed', 'cancelled'])->default('pending');
            $table->enum('payment_status', ['unpaid', 'paid', 'partial', 'refunded'])->default('unpaid');
            $table->string('payment_method')->nullable();
            $table->decimal('total_amount', 14, 2)->default(0);
            $table->text('notes')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mitra_orders');
    }
};
