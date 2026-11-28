<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateArtDocumentsTable extends Migration
{
    public function up()
    {
        if (Schema::hasTable('art_documents')) {
            return;
        }
        Schema::create('art_documents', function (Blueprint $table) {
            $table->increments('id');
            $table->text('title')->nullable();
            $table->string('slug')->nullable();
            $table->text('excerpt')->nullable();
            $table->longText('content')->nullable();
            $table->string('cover')->nullable();
            $table->string('file_path')->nullable();
            $table->string('file_name')->nullable();
            $table->integer('sort')->default(0);
            $table->integer('status')->default(1);
            $table->string('seo_title')->nullable();
            $table->text('meta_description')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('art_documents');
    }
}
