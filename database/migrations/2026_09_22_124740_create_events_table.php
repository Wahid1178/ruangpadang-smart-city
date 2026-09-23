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
    Schema::create('events', function (Blueprint $table) {
        $table->id();
        $table->string('title');
        $table->string('slug')->unique();
        $table->string('organizer_name')->default('Dinas Pariwisata Kota Padang');
        $table->string('tagline')->nullable();
        $table->longText('description');
        $table->string('venue_name');
        $table->text('address');
        $table->decimal('latitude', 10, 8)->nullable();
        $table->decimal('longitude', 11, 8)->nullable();
        $table->string('banner_url');
        $table->date('start_date');
        $table->date('end_date');
        $table->time('daily_start_time');
        $table->time('daily_end_time');
        $table->boolean('is_national_calendar')->default(false);
        $table->enum('status', ['upcoming', 'ongoing', 'completed', 'cancelled'])->default('upcoming');
        $table->timestamps();
    });
}
};
