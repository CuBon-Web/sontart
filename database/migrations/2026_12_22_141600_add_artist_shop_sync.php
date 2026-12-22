<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddArtistShopSync extends Migration
{
    public function up()
    {
        if (Schema::hasTable('artists') && !Schema::hasColumn('artists', 'shop_visible')) {
            Schema::table('artists', function (Blueprint $table) {
                $table->tinyInteger('shop_visible')->default(0)->after('status');
            });
        }

        if (Schema::hasTable('product_type') && !Schema::hasColumn('product_type', 'artist_id')) {
            Schema::table('product_type', function (Blueprint $table) {
                $table->unsignedInteger('artist_id')->nullable()->after('cate_slug');
                $table->index('artist_id');
            });
        }
    }

    public function down()
    {
        if (Schema::hasTable('artists') && Schema::hasColumn('artists', 'shop_visible')) {
            Schema::table('artists', function (Blueprint $table) {
                $table->dropColumn('shop_visible');
            });
        }

        if (Schema::hasTable('product_type') && Schema::hasColumn('product_type', 'artist_id')) {
            Schema::table('product_type', function (Blueprint $table) {
                $table->dropIndex(['artist_id']);
                $table->dropColumn('artist_id');
            });
        }
    }
}
