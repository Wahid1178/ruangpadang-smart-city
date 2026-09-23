<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('retribusi_bookings', function (Blueprint $table) {
            $table->id();

            $table->foreignId('destinasi_id')
                ->constrained('destinasis')
                ->cascadeOnDelete();

            $table->string('booking_code')->unique();

            $table->string('nama_pemesan', 150);
            $table->string('nik', 16);
            $table->string('email', 150);
            $table->string('phone', 20);

            $table->unsignedInteger('quantity');
            $table->unsignedBigInteger('harga_satuan');
            $table->unsignedBigInteger('total_amount');

            $table->string('payment_method')->default('qris');
            $table->string('payment_status')->default('pending');

            $table->timestamp('paid_at')->nullable();

            $table->string('status')->default('pending');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('retribusi_bookings');
    }
};
