<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('promo_vouchers')) {
            Schema::create('promo_vouchers', function (Blueprint $table) {
                $table->id();
                $table->string('code', 50)->unique();
                $table->string('name', 120);
                $table->enum('source_type', ['promo', 'kuliner'])->default('promo');
                $table->unsignedBigInteger('kuliner_id')->nullable()->index();
                $table->unsignedBigInteger('event_id')->nullable()->index();
                $table->enum('discount_type', ['fixed', 'percent'])->default('fixed');
                $table->decimal('discount_value', 12, 2)->default(0);
                $table->decimal('max_discount', 12, 2)->nullable();
                $table->decimal('min_purchase', 12, 2)->default(0);
                $table->unsignedInteger('quota')->nullable();
                $table->unsignedInteger('used_count')->default(0);
                $table->string('customer_email', 150)->nullable();
                $table->boolean('is_active')->default(true);
                $table->timestamp('valid_from')->nullable();
                $table->timestamp('valid_until')->nullable();
                $table->timestamps();
            });
        }

        Schema::table('event_bookings', function (Blueprint $table) {
            if (! Schema::hasColumn('event_bookings', 'subtotal_amount')) {
                $table->decimal('subtotal_amount', 12, 2)->nullable()->after('customer_nik');
            }
            if (! Schema::hasColumn('event_bookings', 'discount_amount')) {
                $table->decimal('discount_amount', 12, 2)->default(0)->after('subtotal_amount');
            }
            if (! Schema::hasColumn('event_bookings', 'promo_code')) {
                $table->string('promo_code', 50)->nullable()->after('discount_amount');
            }
            if (! Schema::hasColumn('event_bookings', 'promo_label')) {
                $table->string('promo_label', 120)->nullable()->after('promo_code');
            }
        });
    }

    public function down(): void
    {
        Schema::table('event_bookings', function (Blueprint $table) {
            foreach (['subtotal_amount', 'discount_amount', 'promo_code', 'promo_label'] as $col) {
                if (Schema::hasColumn('event_bookings', $col)) {
                    $table->dropColumn($col);
                }
            }
        });

        Schema::dropIfExists('promo_vouchers');
    }
};
