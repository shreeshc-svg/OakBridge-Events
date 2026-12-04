<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/** Header "Reports" tab: lists the reports the admin picks (Admin > Events > Reports), newest first. */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('services', 'report_in_menu')) {
            Schema::table('services', function (Blueprint $table) {
                $table->boolean('report_in_menu')->default(false);
                $table->string('report_menu_label', 40)->nullable();
            });
        }

        if (Schema::hasTable('menu_items') && Schema::hasColumn('menu_items', 'source')
            && ! DB::table('menu_items')->where('source', 'reports')->exists()) {
            $header = fn () => DB::table('menu_items')->where('location', 'header')->whereNull('parent_id');
            // just after Gallery (or at the end)
            $after = $header()->where('source', 'gallery')->value('sort_order') ?? $header()->max('sort_order') ?? 0;
            $header()->where('sort_order', '>', $after)->increment('sort_order');
            DB::table('menu_items')->insert([
                'location' => 'header', 'parent_id' => null, 'label' => 'Reports', 'url' => '#', 'source' => 'reports',
                'new_tab' => 0, 'sort_order' => $after + 1, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('menu_items') && Schema::hasColumn('menu_items', 'source')) {
            DB::table('menu_items')->where('source', 'reports')->delete();
        }
        if (Schema::hasColumn('services', 'report_in_menu')) {
            Schema::table('services', fn (Blueprint $table) => $table->dropColumn(['report_in_menu', 'report_menu_label']));
        }
    }
};
