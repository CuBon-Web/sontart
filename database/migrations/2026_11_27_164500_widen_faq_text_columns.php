<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class WidenFaqTextColumns extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('faqs')) {
            return;
        }

        if (Schema::hasColumn('faqs', 'question')) {
            DB::statement('ALTER TABLE `faqs` MODIFY `question` TEXT NULL');
        }
        if (Schema::hasColumn('faqs', 'answer')) {
            DB::statement('ALTER TABLE `faqs` MODIFY `answer` MEDIUMTEXT NULL');
        }
    }

    public function down()
    {
        if (!Schema::hasTable('faqs')) {
            return;
        }

        if (Schema::hasColumn('faqs', 'question')) {
            DB::statement('ALTER TABLE `faqs` MODIFY `question` VARCHAR(255) NOT NULL');
        }
        if (Schema::hasColumn('faqs', 'answer')) {
            DB::statement('ALTER TABLE `faqs` MODIFY `answer` TEXT NULL');
        }
    }
}
