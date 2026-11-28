<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class WidenSeoTitleColumns extends Migration
{
    public function up()
    {
        foreach (['blogs', 'events', 'products'] as $table) {
            if (!Schema::hasTable($table)) {
                continue;
            }
            foreach (['seo_title', 'meta_description'] as $column) {
                if (Schema::hasColumn($table, $column)) {
                    DB::statement("ALTER TABLE `{$table}` MODIFY `{$column}` TEXT NULL");
                }
            }
        }
    }

    public function down()
    {
    }
}
