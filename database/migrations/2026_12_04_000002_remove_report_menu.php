<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/** The header "Reports" tab was dropped: clear it out if it was ever installed. Reports stay on the Programme cards. */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('menu_items') && Schema::hasColumn('menu_items', 'source')) {
            DB::table('menu_items')->where('source', 'reports')->delete();
        }
        if (Schema::hasColumn('services', 'report_in_menu')) {
            Schema::table('services', fn (Blueprint $table) => $table->dropColumn(['report_in_menu', 'report_menu_label']));
        }
    }

    public function down(): void
    {
    }
};
