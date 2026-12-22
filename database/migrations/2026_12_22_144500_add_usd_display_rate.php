<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddUsdDisplayRate extends Migration
{
    public function up()
    {
        if (Schema::hasTable('settings') && !Schema::hasColumn('settings', 'usd_rate')) {
            Schema::table('settings', function (Blueprint $table) {
                $table->decimal('usd_rate', 15, 2)->default(25000);
            });
        }
        if (Schema::hasTable('bill') && !Schema::hasColumn('bill', 'usd_rate')) {
            Schema::table('bill', function (Blueprint $table) {
                $table->decimal('usd_rate', 15, 2)->nullable();
            });
        }
        if (Schema::hasTable('course_orders') && !Schema::hasColumn('course_orders', 'usd_rate')) {
            Schema::table('course_orders', function (Blueprint $table) {
                $table->decimal('usd_rate', 15, 2)->nullable();
            });
        }
    }

    public function down()
    {
        if (Schema::hasTable('settings') && Schema::hasColumn('settings', 'usd_rate')) {
            Schema::table('settings', function (Blueprint $table) {
                $table->dropColumn('usd_rate');
            });
        }
        if (Schema::hasTable('bill') && Schema::hasColumn('bill', 'usd_rate')) {
            Schema::table('bill', function (Blueprint $table) {
                $table->dropColumn('usd_rate');
            });
        }
        if (Schema::hasTable('course_orders') && Schema::hasColumn('course_orders', 'usd_rate')) {
            Schema::table('course_orders', function (Blueprint $table) {
                $table->dropColumn('usd_rate');
            });
        }
    }
}
