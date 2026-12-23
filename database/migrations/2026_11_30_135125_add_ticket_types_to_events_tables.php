<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('mitra_events')) {
            Schema::table('mitra_events', function (Blueprint $table) {
                if (!Schema::hasColumn('mitra_events', 'category')) {
                    $table->string('category', 100)->nullable()->after('slug');
                }
                if (!Schema::hasColumn('mitra_events', 'photos')) {
                    $table->json('photos')->nullable()->after('cover_path');
                }
                if (!Schema::hasColumn('mitra_events', 'ticket_types')) {
                    $table->json('ticket_types')->nullable()->after('price');
                }
            });
        }

        if (Schema::hasTable('events')) {
            Schema::table('events', function (Blueprint $table) {
                if (!Schema::hasColumn('events', 'ticket_types')) {
                    $table->json('ticket_types')->nullable()->after('photos');
                }
            });
        }

        if (Schema::hasTable('event_ticket_types')) {
            Schema::table('event_ticket_types', function (Blueprint $table) {
                if (!Schema::hasColumn('event_ticket_types', 'description')) {
                    $table->string('description', 255)->nullable()->after('price');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('mitra_events')) {
            Schema::table('mitra_events', function (Blueprint $table) {
                if (Schema::hasColumn('mitra_events', 'ticket_types')) {
                    $table->dropColumn('ticket_types');
                }
                if (Schema::hasColumn('mitra_events', 'photos')) {
                    $table->dropColumn('photos');
                }
                if (Schema::hasColumn('mitra_events', 'category')) {
                    $table->dropColumn('category');
                }
            });
        }

        if (Schema::hasTable('events') && Schema::hasColumn('events', 'ticket_types')) {
            Schema::table('events', function (Blueprint $table) {
                $table->dropColumn('ticket_types');
            });
        }

        if (Schema::hasTable('event_ticket_types') && Schema::hasColumn('event_ticket_types', 'description')) {
            Schema::table('event_ticket_types', function (Blueprint $table) {
                $table->dropColumn('description');
            });
        }
    }
};
