<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Programme cards: the "View Schedule" button can be hidden per event (Admin > Events > Reports). */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('services', 'show_schedule_button')) {
            Schema::table('services', fn (Blueprint $table) => $table->boolean('show_schedule_button')->default(true));
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('services', 'show_schedule_button')) {
            Schema::table('services', fn (Blueprint $table) => $table->dropColumn('show_schedule_button'));
        }
    }
};
