<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddArtDocumentCategories extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('art_document_categories')) {
            Schema::create('art_document_categories', function (Blueprint $table) {
                $table->increments('id');
                $table->text('name')->nullable();
                $table->string('slug')->nullable();
                $table->text('description')->nullable();
                $table->integer('sort')->default(0);
                $table->integer('status')->default(1);
                $table->timestamps();
            });
        }
        if (Schema::hasTable('art_documents') && !Schema::hasColumn('art_documents', 'category')) {
            Schema::table('art_documents', function (Blueprint $table) {
                $table->string('category')->nullable()->after('slug');
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('art_document_categories');
        if (Schema::hasTable('art_documents') && Schema::hasColumn('art_documents', 'category')) {
            Schema::table('art_documents', function (Blueprint $table) {
                $table->dropColumn('category');
            });
        }
    }
}
