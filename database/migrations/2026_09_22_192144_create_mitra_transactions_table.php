<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mitra_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mitra_id')->constrained()->cascadeOnDelete();
            $table->foreignId('mitra_order_id')->nullable()->constrained()->nullOnDelete();
            $table->string('reference_no')->unique();
            $table->enum('transaction_type', ['qris', 'cash', 'transfer', 'ticket'])->default('qris');
            $table->decimal('gross_amount', 14, 2);
            $table->decimal('admin_fee', 14, 2)->default(0);
            $table->decimal('net_amount', 14, 2);
            $table->enum('status', ['success', 'pending', 'failed', 'refunded'])->default('pending');
            $table->timestamp('settled_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mitra_transactions');
    }
};
