<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddProductTypeThree extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('product_type_three')) {
            Schema::create('product_type_three', function (Blueprint $table) {
                $table->increments('id');
                $table->string('name')->nullable();
                $table->string('slug')->nullable();
                $table->text('content')->nullable();
                $table->integer('cate_id')->nullable();
                $table->string('cate_slug')->nullable();
                $table->integer('type_id')->nullable();
                $table->string('type_slug')->nullable();
                $table->integer('type_two_id')->nullable();
                $table->string('type_two_slug')->nullable();
                $table->string('avatar')->nullable();
                $table->integer('status')->nullable();
                $table->timestamps();
            });
        }

        Schema::table('products', function (Blueprint $table) {
            if (!Schema::hasColumn('products', 'type_three')) {
                $table->integer('type_three')->nullable()->after('type_two');
            }
            if (!Schema::hasColumn('products', 'type_three_slug')) {
                $table->string('type_three_slug')->nullable()->after('type_two_slug');
            }
        });
    }

    public function down()
    {
        Schema::table('products', function (Blueprint $table) {
            if (Schema::hasColumn('products', 'type_three')) {
                $table->dropColumn('type_three');
            }
            if (Schema::hasColumn('products', 'type_three_slug')) {
                $table->dropColumn('type_three_slug');
            }
        });

        Schema::dropIfExists('product_type_three');
    }
}
