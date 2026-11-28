<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class WidenSettingTextColumns extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('settings')) {
            return;
        }

        foreach (['company', 'webname', 'address1', 'address2'] as $column) {
            if (Schema::hasColumn('settings', $column)) {
                DB::statement("ALTER TABLE `settings` MODIFY `{$column}` TEXT NULL");
            }
        }
    }

    public function down()
    {
        if (!Schema::hasTable('settings')) {
            return;
        }

        foreach (['company', 'webname', 'address1', 'address2'] as $column) {
            if (Schema::hasColumn('settings', $column)) {
                DB::statement("ALTER TABLE `settings` MODIFY `{$column}` VARCHAR(255) NULL");
            }
        }
    }
}
