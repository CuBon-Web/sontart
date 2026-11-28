<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddArtHeroToSettingsTable extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('settings') || Schema::hasColumn('settings', 'art_hero')) {
            return;
        }

        Schema::table('settings', function (Blueprint $table) {
            $table->string('art_hero')->nullable();
        });
    }

    public function down()
    {
        if (!Schema::hasTable('settings') || !Schema::hasColumn('settings', 'art_hero')) {
            return;
        }

        Schema::table('settings', function (Blueprint $table) {
            $table->dropColumn('art_hero');
        });
    }
}
