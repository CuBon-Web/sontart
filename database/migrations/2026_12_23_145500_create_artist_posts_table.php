<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateArtistPostsTable extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('artist_posts')) {
            Schema::create('artist_posts', function (Blueprint $table) {
                $table->increments('id');
                $table->unsignedInteger('artist_id');
                $table->text('title')->nullable();
                $table->string('slug')->nullable();
                $table->text('excerpt')->nullable();
                $table->longText('content')->nullable();
                $table->string('image')->nullable();
                $table->text('seo_title')->nullable();
                $table->text('meta_description')->nullable();
                $table->integer('sort')->default(0);
                $table->integer('status')->default(1);
                $table->timestamps();
                $table->index('artist_id');
                $table->index('slug');
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('artist_posts');
    }
}
