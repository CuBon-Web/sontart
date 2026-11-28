<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CreateArtistArchiveTables extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('artist_categories')) {
            Schema::create('artist_categories', function (Blueprint $table) {
                $table->increments('id');
                $table->text('name')->nullable();
                $table->string('slug')->nullable();
                $table->text('description')->nullable();
                $table->text('caption')->nullable();
                $table->string('image')->nullable();
                $table->string('image_small')->nullable();
                $table->string('image_side')->nullable();
                $table->integer('sort')->default(0);
                $table->integer('status')->default(1);
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('artist_types')) {
            Schema::create('artist_types', function (Blueprint $table) {
                $table->increments('id');
                $table->text('name')->nullable();
                $table->string('slug')->nullable();
                $table->string('category_slug')->nullable();
                $table->text('description')->nullable();
                $table->string('image')->nullable();
                $table->integer('sort')->default(0);
                $table->integer('status')->default(1);
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('artists')) {
            Schema::create('artists', function (Blueprint $table) {
                $table->increments('id');
                $table->text('name')->nullable();
                $table->string('slug')->nullable();
                $table->string('portrait')->nullable();
                $table->string('cover')->nullable();
                $table->string('category')->nullable();
                $table->string('type_cate')->nullable();
                $table->string('country')->nullable();
                $table->string('birth_year')->nullable();
                $table->string('death_year')->nullable();
                $table->text('hometown')->nullable();
                $table->text('role_title')->nullable();
                $table->text('excerpt')->nullable();
                $table->longText('biography')->nullable();
                $table->text('techniques')->nullable();
                $table->longText('works')->nullable();
                $table->longText('exhibitions')->nullable();
                $table->longText('awards')->nullable();
                $table->text('quote')->nullable();
                $table->string('seo_title')->nullable();
                $table->text('meta_description')->nullable();
                $table->integer('featured')->default(0);
                $table->integer('status')->default(1);
                $table->timestamps();
            });
        }

        $now = now();
        $permissions = [
            'artdata.view' => 'Xem dữ liệu nghệ thuật',
            'artdata.create' => 'Thêm dữ liệu nghệ thuật',
            'artdata.update' => 'Sửa dữ liệu nghệ thuật',
            'artdata.delete' => 'Xóa dữ liệu nghệ thuật',
            'artdata.manage' => 'Quản lý dữ liệu nghệ thuật',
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
        $superRole = DB::table('roles')->where('slug', 'super-admin')->first();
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
        Schema::dropIfExists('artists');
        Schema::dropIfExists('artist_types');
        Schema::dropIfExists('artist_categories');
    }
}
