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
    Schema::create('event_ticket_types', function (Blueprint $table) {
        $table->id();
        $table->foreignId('event_id')->constrained()->onDelete('cascade');
        $table->string('name'); // Early Bird, Regular, VIP
        $table->decimal('price', 12, 2);
        $table->unsignedInteger('quota');
        $table->unsignedInteger('sold_count')->default(0);
        $table->text('perks')->nullable();
        $table->string('gate_access')->nullable();
        $table->dateTime('sales_start_at')->nullable();
        $table->dateTime('sales_end_at')->nullable();
        $table->boolean('is_active')->default(true);
        $table->timestamps();
    });
}
};
