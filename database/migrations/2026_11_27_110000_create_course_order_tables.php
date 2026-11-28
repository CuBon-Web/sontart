<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCourseOrderTables extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('course_orders')) {
            Schema::create('course_orders', function (Blueprint $table) {
                $table->increments('id');
                $table->unsignedBigInteger('order_code')->nullable()->unique();
                $table->unsignedInteger('customer_id');
                $table->unsignedInteger('course_id');
                $table->decimal('amount', 15, 0)->default(0);
                $table->unsignedTinyInteger('status')->default(0);
                $table->string('method', 20)->default('online');
                $table->string('note')->nullable();
                $table->unsignedInteger('granted_by')->nullable();
                $table->timestamp('paid_at')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('course_enrollments')) {
            Schema::create('course_enrollments', function (Blueprint $table) {
                $table->increments('id');
                $table->unsignedInteger('customer_id');
                $table->unsignedInteger('course_id');
                $table->unsignedInteger('order_id')->nullable();
                $table->string('source', 20)->default('online');
                $table->unsignedTinyInteger('status')->default(1);
                $table->timestamps();
                $table->unique(['customer_id', 'course_id']);
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('course_enrollments');
        Schema::dropIfExists('course_orders');
    }
}
