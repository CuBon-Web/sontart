<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddCaptionToCollectionImages extends Migration
{
    public function up()
    {
        if (Schema::hasTable('collection_images') && !Schema::hasColumn('collection_images', 'caption')) {
            Schema::table('collection_images', function (Blueprint $table) {
                $table->text('caption')->nullable()->after('image');
            });
        }
    }

    public function down()
    {
        if (Schema::hasTable('collection_images') && Schema::hasColumn('collection_images', 'caption')) {
            Schema::table('collection_images', function (Blueprint $table) {
                $table->dropColumn('caption');
            });
        }
    }
}
