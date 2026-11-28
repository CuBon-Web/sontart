<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CreateCollectionTables extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('collection_pages')) {
            Schema::create('collection_pages', function (Blueprint $table) {
                $table->increments('id');
                $table->text('label')->nullable();
                $table->text('title')->nullable();
                $table->text('note')->nullable();
                $table->integer('status')->default(1);
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('collection_slides')) {
            Schema::create('collection_slides', function (Blueprint $table) {
                $table->increments('id');
                $table->unsignedInteger('page_id')->default(1);
                $table->string('image')->nullable();
                $table->integer('sort')->default(0);
                $table->integer('status')->default(1);
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('collections')) {
            Schema::create('collections', function (Blueprint $table) {
                $table->increments('id');
                $table->text('name')->nullable();
                $table->string('slug')->nullable();
                $table->string('layout')->default('intro_gallery');
                $table->longText('text_primary')->nullable();
                $table->longText('text_secondary')->nullable();
                $table->text('more_label')->nullable();
                $table->string('more_url')->nullable();
                $table->longText('content')->nullable();
                $table->text('caption_primary')->nullable();
                $table->text('caption_secondary')->nullable();
                $table->string('seo_title')->nullable();
                $table->text('meta_description')->nullable();
                $table->integer('sort')->default(0);
                $table->integer('status')->default(1);
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('collection_images')) {
            Schema::create('collection_images', function (Blueprint $table) {
                $table->increments('id');
                $table->unsignedInteger('collection_id');
                $table->string('slot')->nullable();
                $table->string('image')->nullable();
                $table->string('link_url')->nullable();
                $table->integer('sort')->default(0);
                $table->timestamps();
            });
        }

        $now = now();
        $permissions = [
            'collection.view' => 'Xem bộ sưu tập',
            'collection.create' => 'Thêm bộ sưu tập',
            'collection.update' => 'Sửa bộ sưu tập',
            'collection.delete' => 'Xóa bộ sưu tập',
            'collection.manage' => 'Quản lý bộ sưu tập',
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

        if (!DB::table('collection_pages')->exists()) {
            DB::table('collection_pages')->insert([
                'label' => $this->lang('Bộ sưu tập', 'STA collection'),
                'title' => $this->lang(
                    'Sơn mài Việt Nam – Từ nghề thủ công truyền thống đến nghệ thuật đương đại',
                    'Vietnamese lacquer – from traditional craft to contemporary art'
                ),
                'note' => $this->lang('Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor'),
                'status' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
            $pageId = DB::table('collection_pages')->value('id');
            DB::table('collection_slides')->insert([
                ['page_id' => $pageId, 'image' => '', 'sort' => 1, 'status' => 1, 'created_at' => $now, 'updated_at' => $now],
                ['page_id' => $pageId, 'image' => '', 'sort' => 2, 'status' => 1, 'created_at' => $now, 'updated_at' => $now],
            ]);
        }

        if (!DB::table('collections')->exists()) {
            $lorem = 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.';
            $loremShort = 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur.';
            $sets = [
                [
                    'name' => $this->lang('Đồ sơn Việt Nam xưa', 'Antique Vietnamese lacquerware'),
                    'slug' => 'do-son-viet-nam-xua',
                    'layout' => 'intro_gallery',
                    'text_primary' => $this->lang($lorem),
                    'text_secondary' => $this->lang($loremShort),
                    'sort' => 1,
                    'content' => $this->lang('<p>Đồ sơn Việt Nam xưa gắn với đồ thờ, đồ dùng và đồ trang trí trong đình, chùa, cung đình và gia đình. Lớp sơn ta được phủ nhiều lần, mài bóng, rồi gắn vàng, bạc hoặc vỏ trai.</p><p>Mỗi hiện vật giữ một kỹ thuật riêng: cẩn trứng, cẩn xà cừ, sơn then, hoặc thếp vàng. Trang này dùng để kể xuất xứ, niên đại và cách nhìn hiện vật trong bộ sưu tập.</p>'),
                    'slots' => ['wide', 'side_a', 'side_b'],
                ],
                [
                    'name' => $this->lang('Một số nghệ sĩ sơn mài đương đại Việt Nam', 'Contemporary Vietnamese lacquer artists'),
                    'slug' => 'nghe-si-son-mai-duong-dai',
                    'layout' => 'artist_board',
                    'text_primary' => $this->lang('Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco'),
                    'text_secondary' => $this->lang('Lorem ipsum dolor sit amet, consectetur adipiscing elit'),
                    'caption_primary' => $this->lang("Lorem ipsum dolor\nConsectetur"),
                    'caption_secondary' => $this->lang("Lorem\nConsectetur"),
                    'sort' => 2,
                    'content' => $this->lang('<p>Sơn mài đương đại đưa chất liệu sơn ta ra khỏi đồ dùng, thành tranh và bố cục tự do. Nghệ sĩ giữ nhịp mài, phủ, ủ, rồi mở lớp màu theo từng thời điểm.</p><p>Bộ sưu tập này gom một số tác giả và tác phẩm tiêu biểu, để xem cách sơn mài đi cùng hội họa hiện đại mà vẫn còn dấu của nghề.</p>'),
                    'slots' => ['big', 'small_a', 'small_b', 'mid', 'tall'],
                ],
                [
                    'name' => $this->lang('Đồ sơn khu vực châu Á', 'Lacquerware of Asia'),
                    'slug' => 'do-son-khu-vuc-chau-a',
                    'layout' => 'region_row',
                    'text_primary' => $this->lang('Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna'),
                    'text_secondary' => $this->lang('Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim'),
                    'sort' => 3,
                    'content' => $this->lang('<p>Đồ sơn châu Á có cùng gốc nhựa cây nhưng mỗi vùng một cách phủ, mài và trang trí. Nhật Bản, Trung Quốc, Myanmar và Việt Nam giữ những hệ màu và họa tiết riêng.</p><p>Đặt cạnh nhau, các hiện vật cho thấy nghề sơn vừa là kỹ thuật chung, vừa là ngôn ngữ của từng nơi.</p>'),
                    'slots' => ['left', 'center', 'wide'],
                ],
            ];
            foreach ($sets as $set) {
                $slots = $set['slots'];
                unset($set['slots']);
                $set['more_label'] = $this->lang('Tìm hiểu thêm');
                $set['status'] = 1;
                $set['created_at'] = $now;
                $set['updated_at'] = $now;
                $id = DB::table('collections')->insertGetId($set);
                $images = [];
                foreach ($slots as $index => $slot) {
                    $images[] = [
                        'collection_id' => $id,
                        'slot' => $slot,
                        'image' => '',
                        'link_url' => '',
                        'sort' => $index + 1,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ];
                }
                DB::table('collection_images')->insert($images);
            }
        }
    }

    public function down()
    {
        Schema::dropIfExists('collection_images');
        Schema::dropIfExists('collections');
        Schema::dropIfExists('collection_slides');
        Schema::dropIfExists('collection_pages');
    }

    private function lang($vi, $en = null)
    {
        $rows = [['lang_code' => 'vi', 'content' => $vi]];
        if ($en !== null) {
            $rows[] = ['lang_code' => 'en', 'content' => $en];
        }

        return json_encode($rows, JSON_UNESCAPED_UNICODE);
    }
}
