<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddPurposeFieldsToAboutPage extends Migration
{
    public function up()
    {
        Schema::table('about_page', function (Blueprint $table) {
            if (!Schema::hasColumn('about_page', 'purpose_label')) {
                $table->text('purpose_label')->nullable()->after('vision_text_2');
            }
            if (!Schema::hasColumn('about_page', 'purpose_text_1')) {
                $table->text('purpose_text_1')->nullable()->after('purpose_label');
            }
            if (!Schema::hasColumn('about_page', 'purpose_text_2')) {
                $table->text('purpose_text_2')->nullable()->after('purpose_text_1');
            }
        });
    }

    public function down()
    {
        Schema::table('about_page', function (Blueprint $table) {
            $table->dropColumn(['purpose_label', 'purpose_text_1', 'purpose_text_2']);
        });
    }
}
