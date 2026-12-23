<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AddArtistIdToProducts extends Migration
{
    public function up()
    {
        if (Schema::hasTable('products') && !Schema::hasColumn('products', 'artist_id')) {
            Schema::table('products', function (Blueprint $table) {
                $table->unsignedInteger('artist_id')->nullable()->after('type_cate');
                $table->index('artist_id');
            });
        }

        if (
            Schema::hasColumn('products', 'artist_id')
            && Schema::hasTable('product_type')
            && Schema::hasColumn('product_type', 'artist_id')
        ) {
            DB::statement('UPDATE products p INNER JOIN product_type t ON t.id = p.type_cate SET p.artist_id = t.artist_id WHERE p.artist_id IS NULL AND t.artist_id IS NOT NULL');
        }
    }

    public function down()
    {
        if (Schema::hasTable('products') && Schema::hasColumn('products', 'artist_id')) {
            Schema::table('products', function (Blueprint $table) {
                $table->dropIndex(['artist_id']);
                $table->dropColumn('artist_id');
            });
        }
    }
}
