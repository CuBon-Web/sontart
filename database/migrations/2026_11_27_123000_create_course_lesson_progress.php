<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCourseLessonProgress extends Migration
{
    public function up()
    {
        if (Schema::hasTable('course_lesson_progress')) {
            return;
        }

        Schema::create('course_lesson_progress', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('customer_id');
            $table->unsignedInteger('course_id');
            $table->unsignedInteger('lesson_id');
            $table->unsignedInteger('position_seconds')->default(0);
            $table->unsignedInteger('duration_seconds')->default(0);
            $table->unsignedTinyInteger('completed')->default(0);
            $table->timestamps();
            $table->unique(['customer_id', 'lesson_id']);
            $table->index(['customer_id', 'course_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('course_lesson_progress');
    }
}
