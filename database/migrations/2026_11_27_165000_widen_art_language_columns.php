<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class WidenArtLanguageColumns extends Migration
{
    public function up()
    {
        if (Schema::hasTable('artists')) {
            foreach (['country', 'seo_title', 'meta_description'] as $column) {
                if (Schema::hasColumn('artists', $column)) {
                    DB::statement("ALTER TABLE `artists` MODIFY `{$column}` TEXT NULL");
                }
            }
        }

        if (Schema::hasTable('art_documents')) {
            foreach (['seo_title', 'meta_description'] as $column) {
                if (Schema::hasColumn('art_documents', $column)) {
                    DB::statement("ALTER TABLE `art_documents` MODIFY `{$column}` TEXT NULL");
                }
            }
        }
    }

    public function down()
    {
        if (Schema::hasTable('artists')) {
            if (Schema::hasColumn('artists', 'country')) {
                DB::statement('ALTER TABLE `artists` MODIFY `country` VARCHAR(255) NULL');
            }
            if (Schema::hasColumn('artists', 'seo_title')) {
                DB::statement('ALTER TABLE `artists` MODIFY `seo_title` VARCHAR(255) NULL');
            }
        }
    }
}
