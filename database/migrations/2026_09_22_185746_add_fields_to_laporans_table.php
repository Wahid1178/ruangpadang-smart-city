<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('laporans', function (Blueprint $table) {
            $table->unsignedBigInteger('category_id')->after('id');
            $table->unsignedBigInteger('district_id')->after('category_id');

            $table->string('title', 150)->after('district_id');
            $table->text('description')->after('title');

            $table->string('location')->nullable()->after('description');

            $table->decimal('latitude', 10, 7)->nullable()->after('location');
            $table->decimal('longitude', 10, 7)->nullable()->after('latitude');

            $table->string('photo')->nullable()->after('longitude');

            $table->string('status')->default('pending')->after('photo');
        });
    }

    public function down(): void
    {
        Schema::table('laporans', function (Blueprint $table) {
            $table->dropColumn([
                'category_id',
                'district_id',
                'title',
                'description',
                'location',
                'latitude',
                'longitude',
                'photo',
                'status',
            ]);
        });
    }
};
