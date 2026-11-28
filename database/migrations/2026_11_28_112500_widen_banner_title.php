<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class WidenBannerTitle extends Migration
{
    public function up()
    {
        if (Schema::hasTable('banners') && Schema::hasColumn('banners', 'title')) {
            DB::statement('ALTER TABLE `banners` MODIFY `title` TEXT NULL');
        }
    }

    public function down()
    {
        if (Schema::hasTable('banners') && Schema::hasColumn('banners', 'title')) {
            DB::statement('ALTER TABLE `banners` MODIFY `title` VARCHAR(255) NULL');
        }
    }
}
