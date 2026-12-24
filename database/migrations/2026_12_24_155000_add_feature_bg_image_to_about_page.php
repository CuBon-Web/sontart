<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFeatureBgImageToAboutPage extends Migration
{
    public function up()
    {
        if (Schema::hasTable('about_page') && !Schema::hasColumn('about_page', 'feature_bg_image')) {
            Schema::table('about_page', function (Blueprint $table) {
                $table->string('feature_bg_image')->nullable()->after('chip2_image');
            });
        }
    }

    public function down()
    {
        if (Schema::hasTable('about_page') && Schema::hasColumn('about_page', 'feature_bg_image')) {
            Schema::table('about_page', function (Blueprint $table) {
                $table->dropColumn('feature_bg_image');
            });
        }
    }
}
