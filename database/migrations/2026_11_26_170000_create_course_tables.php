<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CreateCourseTables extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('course_categories')) {
            Schema::create('course_categories', function (Blueprint $table) {
                $table->increments('id');
                $table->text('name')->nullable();
                $table->string('slug')->nullable();
                $table->longText('description')->nullable();
                $table->string('image')->nullable();
                $table->integer('sort')->default(0);
                $table->integer('status')->default(1);
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('courses')) {
            Schema::create('courses', function (Blueprint $table) {
                $table->increments('id');
                $table->unsignedInteger('category_id')->nullable();
                $table->text('name')->nullable();
                $table->string('slug')->nullable();
                $table->longText('summary')->nullable();
                $table->longText('content')->nullable();
                $table->string('image')->nullable();
                $table->decimal('price', 15, 0)->default(0);
                $table->decimal('sale_price', 15, 0)->nullable();
                $table->string('seo_title')->nullable();
                $table->text('meta_description')->nullable();
                $table->integer('sort')->default(0);
                $table->integer('status')->default(1);
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('course_chapters')) {
            Schema::create('course_chapters', function (Blueprint $table) {
                $table->increments('id');
                $table->unsignedInteger('course_id');
                $table->text('name')->nullable();
                $table->integer('sort')->default(0);
                $table->integer('status')->default(1);
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('course_lessons')) {
            Schema::create('course_lessons', function (Blueprint $table) {
                $table->increments('id');
                $table->unsignedInteger('course_id');
                $table->unsignedInteger('chapter_id');
                $table->text('name')->nullable();
                $table->longText('description')->nullable();
                $table->string('stream_uid')->nullable();
                $table->unsignedInteger('duration_seconds')->default(0);
                $table->string('thumbnail')->nullable();
                $table->integer('is_preview')->default(0);
                $table->integer('sort')->default(0);
                $table->integer('status')->default(1);
                $table->timestamps();
            });
        }

        $now = now();
        $permissions = [
            'course.view' => 'Xem khóa học',
            'course.create' => 'Thêm khóa học',
            'course.update' => 'Sửa khóa học',
            'course.delete' => 'Xóa khóa học',
            'course.manage' => 'Quản lý khóa học',
        ];
        foreach ($permissions as $slug => $name) {
            if (!DB::table('permissions')->where('slug', $slug)->first()) {
                DB::table('permissions')->insert([
                    'name' => $name,
                    'slug' => $slug,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }
        $superRole = DB::table('roles')->whereIn('slug', ['super-admin', 'super_admin'])->first();
        if ($superRole) {
            $ids = DB::table('permissions')->whereIn('slug', array_keys($permissions))->pluck('id');
            foreach ($ids as $permissionId) {
                $linked = DB::table('role_permission')
                    ->where('role_id', $superRole->id)
                    ->where('permission_id', $permissionId)
                    ->first();
                if (!$linked) {
                    DB::table('role_permission')->insert([
                        'role_id' => $superRole->id,
                        'permission_id' => $permissionId,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]);
                }
            }
        }
    }

    public function down()
    {
        Schema::dropIfExists('course_lessons');
        Schema::dropIfExists('course_chapters');
        Schema::dropIfExists('courses');
        Schema::dropIfExists('course_categories');
    }
}
