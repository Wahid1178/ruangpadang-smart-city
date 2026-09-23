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
    Schema::create('event_ticket_items', function (Blueprint $table) {
        $table->id();
        $table->foreignId('booking_id')->constrained('event_bookings')->onDelete('cascade');
        $table->foreignId('ticket_type_id')->constrained('event_ticket_types');
        $table->string('ticket_code')->unique();
        $table->text('qr_payload');
        $table->string('holder_name');
        $table->string('gate_assigned');
        $table->enum('check_in_status', ['not_used', 'checked_in'])->default('not_used');
        $table->timestamp('checked_in_at')->nullable();
        $table->timestamps();
    });
}
};
