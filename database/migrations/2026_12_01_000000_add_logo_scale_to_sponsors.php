<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Per-logo zoom (percent) for the sponsor cards, set in Admin > Sponsors > Edit. */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('sponsors', 'logo_scale')) {
            Schema::table('sponsors', function (Blueprint $table) {
                $table->unsignedSmallInteger('logo_scale')->default(100)->after('logo');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('sponsors', 'logo_scale')) {
            Schema::table('sponsors', function (Blueprint $table) {
                $table->dropColumn('logo_scale');
            });
        }
    }
};
