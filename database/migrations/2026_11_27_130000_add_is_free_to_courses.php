<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddIsFreeToCourses extends Migration
{
    public function up()
    {
        if (Schema::hasColumn('courses', 'is_free')) {
            return;
        }
        Schema::table('courses', function (Blueprint $table) {
            $table->unsignedTinyInteger('is_free')->default(0)->after('price');
        });
    }

    public function down()
    {
        if (Schema::hasColumn('courses', 'is_free')) {
            Schema::table('courses', function (Blueprint $table) {
                $table->dropColumn('is_free');
            });
        }
    }
}
