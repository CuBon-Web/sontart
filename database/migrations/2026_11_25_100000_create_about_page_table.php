<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class CreateAboutPageTable extends Migration
{
    public function up()
    {
        Schema::create('about_page', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->text('mission_statement')->nullable();
            $table->string('chip1_image')->nullable();
            $table->string('chip2_image')->nullable();
            $table->string('goal_label')->nullable();
            $table->string('goal_big')->nullable();
            $table->text('goal_text')->nullable();
            $table->string('vision_label')->nullable();
            $table->text('vision_text_1')->nullable();
            $table->text('vision_text_2')->nullable();
            $table->longText('gallery_images')->nullable();
            $table->string('founder_image')->nullable();
            $table->string('founder_name')->nullable();
            $table->string('founder_title')->nullable();
            $table->string('founder_meta_1')->nullable();
            $table->string('founder_meta_2')->nullable();
            $table->longText('founder_list')->nullable();
            $table->text('piece_quote')->nullable();
            $table->longText('pieces')->nullable();
            $table->string('team_title')->nullable();
            $table->string('team_link')->nullable();
            $table->longText('team_members')->nullable();
            $table->timestamps();
        });

        DB::table('about_page')->insert([
            'mission_statement' => 'Giữ lửa nghề sơn mài Việt, kết nối tinh hoa thủ công với ngôn ngữ nghệ thuật đương đại',
            'goal_label' => 'Mục tiêu',
            'goal_big' => 'Sơn mài',
            'goal_text' => 'Lan tỏa giá trị nghệ thuật sơn mài và mang tác phẩm đến gần hơn với công chúng yêu cái đẹp.',
            'vision_label' => 'Tầm nhìn',
            'vision_text_1' => 'Trở thành không gian kết nối nghệ sĩ, nhà sưu tầm và người yêu tranh — nơi mỗi tác phẩm được kể lại bằng câu chuyện riêng.',
            'vision_text_2' => 'Gìn giữ kỹ thuật truyền thống, đồng thời mở đường cho sáng tạo mới trong nghệ thuật thị giác Việt Nam.',
            'gallery_images' => json_encode([]),
            'founder_name' => '',
            'founder_title' => 'Người sáng lập',
            'founder_meta_1' => '',
            'founder_meta_2' => '',
            'founder_list' => json_encode([]),
            'piece_quote' => 'Mỗi lớp sơn mài là một lớp thời gian — ánh sáng, màu sắc và ký ức được phủ lên nhau thành tác phẩm.',
            'pieces' => json_encode([
                ['title' => '', 'year' => '', 'note' => '', 'image' => ''],
                ['title' => '', 'year' => '', 'note' => '', 'image' => ''],
            ]),
            'team_title' => 'Đội ngũ',
            'team_link' => '',
            'team_members' => json_encode([]),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function down()
    {
        Schema::dropIfExists('about_page');
    }
}
