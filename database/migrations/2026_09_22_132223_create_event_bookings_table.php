<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::create('event_bookings', function (Blueprint $table) {
        $table->id();
        $table->string('booking_code')->unique(); // RP-SNF-2025-XXXXXX
        $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
        $table->string('customer_name');
        $table->string('customer_email');
        $table->string('customer_phone');
        $table->string('customer_nik');
        $table->decimal('total_amount', 12, 2);
        $table->decimal('platform_fee', 10, 2)->default(1000);
        $table->decimal('tax_amount', 10, 2)->default(0);
        $table->string('payment_method')->default('QRIS');
        $table->enum('payment_status', ['pending', 'paid', 'expired', 'failed'])->default('pending');
        $table->timestamp('paid_at')->nullable();
        $table->timestamps();
    });
}
};
