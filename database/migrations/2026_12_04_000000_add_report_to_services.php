<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Event report (Admin > Events > Reports): a view-only PDF and/or a link, shown as a button on the Programme cards. */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('services', 'report_file')) {
            Schema::table('services', function (Blueprint $table) {
                $table->boolean('report_visible')->default(false);
                $table->string('report_label', 40)->nullable();
                $table->string('report_url', 500)->nullable();
                $table->string('report_file')->nullable();
                $table->string('report_file_name')->nullable();
                $table->timestamp('report_updated_at')->nullable();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('services', 'report_file')) {
            Schema::table('services', function (Blueprint $table) {
                $table->dropColumn(['report_visible', 'report_label', 'report_url', 'report_file', 'report_file_name', 'report_updated_at']);
            });
        }
    }
};
