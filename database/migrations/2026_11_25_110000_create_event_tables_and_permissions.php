<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CreateEventTablesAndPermissions extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('event_category')) {
            Schema::create('event_category', function (Blueprint $table) {
                $table->increments('id');
                $table->integer('quiz_id')->nullable();
                $table->string('language')->nullable();
                $table->text('name')->nullable();
                $table->text('slug')->nullable();
                $table->string('path')->nullable();
                $table->integer('status')->nullable();
                $table->string('avatar')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('event_type_category')) {
            Schema::create('event_type_category', function (Blueprint $table) {
                $table->increments('id');
                $table->string('name')->nullable();
                $table->string('slug')->nullable();
                $table->string('avatar')->nullable();
                $table->string('category_slug')->nullable();
                $table->integer('status')->default(1);
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('events')) {
            Schema::create('events', function (Blueprint $table) {
                $table->increments('id');
                $table->integer('quiz_id')->nullable();
                $table->string('language')->nullable();
                $table->text('title')->nullable();
                $table->string('seo_title')->nullable();
                $table->longText('content')->nullable();
                $table->longText('description')->nullable();
                $table->text('meta_description')->nullable();
                $table->string('focus_keyword')->nullable();
                $table->text('tags')->nullable();
                $table->string('slug')->nullable();
                $table->integer('status')->nullable();
                $table->string('type_news')->nullable();
                $table->integer('home_status')->default(0);
                $table->string('image')->nullable();
                $table->string('author')->nullable();
                $table->string('category')->nullable();
                $table->integer('cate_product')->nullable();
                $table->string('type_cate')->nullable();
                $table->timestamps();
            });
        }

        $now = now();
        $permissions = [
            'event.view' => 'Xem sự kiện',
            'event.create' => 'Thêm sự kiện',
            'event.update' => 'Sửa sự kiện',
            'event.delete' => 'Xóa sự kiện',
            'event.manage' => 'Quản lý sự kiện',
        ];
        foreach ($permissions as $slug => $name) {
            $exists = DB::table('permissions')->where('slug', $slug)->first();
            if (!$exists) {
                DB::table('permissions')->insert([
                    'name' => $name,
                    'slug' => $slug,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }

        $superRole = DB::table('roles')->where('slug', 'super-admin')->first();
        if ($superRole) {
            $permissionIds = DB::table('permissions')->whereIn('slug', array_keys($permissions))->pluck('id');
            foreach ($permissionIds as $permissionId) {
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
        Schema::dropIfExists('events');
        Schema::dropIfExists('event_type_category');
        Schema::dropIfExists('event_category');
    }
}
