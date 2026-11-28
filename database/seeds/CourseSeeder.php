<?php

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CourseSeeder extends Seeder
{
    private function lang($vi, $en = '')
    {
        $rows = [
            ['lang_code' => 'vi', 'content' => $vi],
        ];
        if ($en !== '') {
            $rows[] = ['lang_code' => 'en', 'content' => $en];
        }

        return json_encode($rows, JSON_UNESCAPED_UNICODE);
    }

    public function run()
    {
        $now = now();
        $catalog = $this->catalog();
        $slugs = [];
        foreach ($catalog as $category) {
            foreach ($category['courses'] as $course) {
                $slugs[] = $course['slug'];
            }
        }

        $courseIds = DB::table('courses')->whereIn('slug', $slugs)->pluck('id');
        if ($courseIds->count()) {
            DB::table('course_lessons')->whereIn('course_id', $courseIds)->delete();
            DB::table('course_chapters')->whereIn('course_id', $courseIds)->delete();
            DB::table('courses')->whereIn('id', $courseIds)->delete();
        }

        foreach ($catalog as $index => $category) {
            $categoryId = DB::table('course_categories')->where('slug', $category['slug'])->value('id');
            $payload = [
                'name' => $this->lang($category['name'], $category['name_en']),
                'description' => $this->lang($category['description'], $category['description_en']),
                'image' => '',
                'sort' => $index + 1,
                'status' => 1,
                'updated_at' => $now,
            ];
            if ($categoryId) {
                DB::table('course_categories')->where('id', $categoryId)->update($payload);
            } else {
                $payload['slug'] = $category['slug'];
                $payload['created_at'] = $now;
                $categoryId = DB::table('course_categories')->insertGetId($payload);
            }

            foreach ($category['courses'] as $courseIndex => $course) {
                $courseId = DB::table('courses')->insertGetId([
                    'category_id' => $categoryId,
                    'name' => $this->lang($course['name'], $course['name_en']),
                    'slug' => $course['slug'],
                    'summary' => $this->lang($course['summary'], $course['summary_en']),
                    'content' => $this->lang($course['content'], $course['content_en']),
                    'image' => '',
                    'price' => $course['price'],
                    'sale_price' => $course['sale_price'],
                    'sort' => $courseIndex + 1,
                    'status' => 1,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);

                foreach ($course['chapters'] as $chapterIndex => $chapter) {
                    $chapterId = DB::table('course_chapters')->insertGetId([
                        'course_id' => $courseId,
                        'name' => $this->lang($chapter['name'], $chapter['name_en']),
                        'sort' => $chapterIndex + 1,
                        'status' => 1,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]);
                    foreach ($chapter['lessons'] as $lessonIndex => $lesson) {
                        DB::table('course_lessons')->insert([
                            'course_id' => $courseId,
                            'chapter_id' => $chapterId,
                            'name' => $this->lang($lesson['name'], $lesson['name_en']),
                            'description' => $this->lang($lesson['description'], $lesson['description_en']),
                            'stream_uid' => '',
                            'duration_seconds' => $lesson['duration'],
                            'thumbnail' => '',
                            'is_preview' => $lesson['preview'] ? 1 : 0,
                            'sort' => $lessonIndex + 1,
                            'status' => 1,
                            'created_at' => $now,
                            'updated_at' => $now,
                        ]);
                    }
                }
            }
        }
    }

    private function catalog()
    {
        return [
            [
                'name' => 'Sơn mài căn bản',
                'name_en' => 'Lacquer fundamentals',
                'slug' => 'son-mai-can-ban',
                'description' => 'Làm quen chất liệu, nhịp mài và cách nhìn một mặt sơn.',
                'description_en' => 'Materials, polishing rhythm, and how to read a lacquer surface.',
                'courses' => [
                    [
                        'name' => 'Nhập môn sơn mài',
                        'name_en' => 'Introduction to Vietnamese lacquer',
                        'slug' => 'nhap-mon-son-mai',
                        'summary' => 'Khóa ngắn để hiểu sơn ta, các lớp phủ và vì sao mặt sơn cần thời gian.',
                        'summary_en' => 'A short course on Vietnamese lacquer, its layers, and why a surface needs time.',
                        'content' => 'Mỗi chương đi từ quan sát đến thao tác nhẹ. Bài đầu mở xem thử. Các bài sau dành cho học viên đã đăng ký.',
                        'content_en' => 'Each chapter moves from looking to a light hands-on step. The first lesson is a free preview.',
                        'price' => 1500000,
                        'sale_price' => 990000,
                        'chapters' => [
                            [
                                'name' => 'Nhìn một mặt sơn',
                                'name_en' => 'Reading a lacquer surface',
                                'lessons' => [
                                    ['name' => 'Sơn ta khác sơn công nghiệp', 'name_en' => 'Natural lacquer and industrial paint', 'description' => 'Phân biệt độ sâu, mùi và cách ánh sáng nằm trên mặt sơn.', 'description_en' => 'Depth, scent, and how light sits on the surface.', 'duration' => 480, 'preview' => true],
                                    ['name' => 'Các lớp phủ chồng lên nhau', 'name_en' => 'Layers built over time', 'description' => 'Vì sao một mặt sơn đẹp là kết quả của nhiều lần phủ mỏng.', 'description_en' => 'Why a good surface is many thin coats.', 'duration' => 720, 'preview' => false],
                                ],
                            ],
                            [
                                'name' => 'Nhịp làm việc đầu tiên',
                                'name_en' => 'A first working rhythm',
                                'lessons' => [
                                    ['name' => 'Chuẩn bị mặt gỗ', 'name_en' => 'Preparing the ground', 'description' => 'Mặt phẳng, sạch và đủ kín trước khi hạ sơn.', 'description_en' => 'A flat, clean, sealed ground before the first coat.', 'duration' => 900, 'preview' => false],
                                    ['name' => 'Phủ một lớp mỏng', 'name_en' => 'Laying a thin coat', 'description' => 'Tay đều, lớp mỏng, và thời gian chờ khô.', 'description_en' => 'An even hand, a thin coat, and time to dry.', 'duration' => 840, 'preview' => false],
                                ],
                            ],
                        ],
                    ],
                    [
                        'name' => 'Đọc màu trên mặt sơn',
                        'name_en' => 'Color on lacquer',
                        'slug' => 'doc-mau-tren-mat-son',
                        'summary' => 'Cách son, vàng và đen hiện ra khác nhau sau khi mài.',
                        'summary_en' => 'How vermilion, gold, and black change after polishing.',
                        'content' => 'Khóa dành cho người đã xem nhập môn và muốn nhìn màu như một lớp nằm trong sơn, không phải màu vẽ lên bề mặt.',
                        'content_en' => 'For anyone who has seen the introduction and wants to read color as a layer inside the lacquer.',
                        'price' => 1800000,
                        'sale_price' => null,
                        'chapters' => [
                            [
                                'name' => 'Ba màu gốc',
                                'name_en' => 'Three ground colors',
                                'lessons' => [
                                    ['name' => 'Đen, son và vàng', 'name_en' => 'Black, vermilion, and gold', 'description' => 'Mỗi màu ăn ánh sáng một cách khác.', 'description_en' => 'Each color takes light differently.', 'duration' => 600, 'preview' => true],
                                    ['name' => 'Màu nổi sau khi mài', 'name_en' => 'Color revealed by polishing', 'description' => 'Mài không phải xóa, mà là làm lộ lớp đã nằm sẵn.', 'description_en' => 'Polishing reveals a layer that is already there.', 'duration' => 780, 'preview' => false],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            [
                'name' => 'Thực hành xưởng',
                'name_en' => 'Studio practice',
                'slug' => 'thuc-hanh-xuong',
                'description' => 'Các thao tác mài, vá và hoàn thiện trong xưởng.',
                'description_en' => 'Polishing, repair, and finishing in the studio.',
                'courses' => [
                    [
                        'name' => 'Mài và đánh bóng',
                        'name_en' => 'Polishing and finishing',
                        'slug' => 'mai-va-danh-bong',
                        'summary' => 'Chọn nhịp mài, giữ mặt phẳng và dừng đúng lúc.',
                        'summary_en' => 'Choosing a rhythm, keeping the plane, and knowing when to stop.',
                        'content' => 'Khóa thực hành. Nên xem bài thử trước khi đăng ký, vì phần còn lại đi chậm theo từng lượt mài.',
                        'content_en' => 'A practice course. Watch the preview before enrolling; the rest follows each polishing pass.',
                        'price' => 2400000,
                        'sale_price' => 1990000,
                        'chapters' => [
                            [
                                'name' => 'Dụng cụ và nhịp tay',
                                'name_en' => 'Tools and the hand',
                                'lessons' => [
                                    ['name' => 'Chọn đá mài', 'name_en' => 'Choosing a stone', 'description' => 'Độ mịn thay đổi theo lớp sơn đang khô.', 'description_en' => 'Grit follows the coat that is drying.', 'duration' => 540, 'preview' => true],
                                    ['name' => 'Giữ mặt phẳng', 'name_en' => 'Holding the plane', 'description' => 'Ấn đều để không lõm giữa mặt.', 'description_en' => 'Even pressure so the center does not dish.', 'duration' => 960, 'preview' => false],
                                ],
                            ],
                            [
                                'name' => 'Hoàn thiện',
                                'name_en' => 'Finishing',
                                'lessons' => [
                                    ['name' => 'Bóng mờ và bóng sâu', 'name_en' => 'Satin and deep gloss', 'description' => 'Hai kiểu dừng, hai cách mặt sơn giữ ánh sáng.', 'description_en' => 'Two ways to stop, two ways the surface holds light.', 'duration' => 720, 'preview' => false],
                                    ['name' => 'Kiểm tra bằng ánh sáng nghiêng', 'name_en' => 'Checking in raking light', 'description' => 'Nhìn vệt, bụi và chỗ mài lẹm.', 'description_en' => 'Seeing streaks, dust, and low spots.', 'duration' => 480, 'preview' => false],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            [
                'name' => 'Lịch sử và bảo quản',
                'name_en' => 'History and care',
                'slug' => 'lich-su-va-bao-quan',
                'description' => 'Đồ sơn xưa, cách giữ và những việc không nên làm tại nhà.',
                'description_en' => 'Historic lacquer, how to keep it, and what not to do at home.',
                'courses' => [
                    [
                        'name' => 'Giữ một món đồ sơn',
                        'name_en' => 'Caring for a lacquer object',
                        'slug' => 'giu-mot-mon-do-son',
                        'summary' => 'Ánh sáng, độ ẩm và những chất không được chạm vào mặt sơn.',
                        'summary_en' => 'Light, humidity, and what must not touch the surface.',
                        'content' => 'Khóa dành cho người sưu tập và người giữ đồ trong nhà. Không thay cho việc phục chế tại xưởng.',
                        'content_en' => 'For collectors and people keeping objects at home. It does not replace studio conservation.',
                        'price' => 1200000,
                        'sale_price' => null,
                        'chapters' => [
                            [
                                'name' => 'Trong nhà',
                                'name_en' => 'At home',
                                'lessons' => [
                                    ['name' => 'Nơi đặt và ánh sáng', 'name_en' => 'Placement and light', 'description' => 'Tránh nắng trực tiếp và nguồn nhiệt.', 'description_en' => 'Avoid direct sun and heat.', 'duration' => 420, 'preview' => true],
                                    ['name' => 'Lau bụi đúng cách', 'name_en' => 'Dusting without harm', 'description' => 'Vải mềm, khô, không dung môi.', 'description_en' => 'A soft dry cloth, no solvents.', 'duration' => 360, 'preview' => false],
                                    ['name' => 'Khi nào cần đưa vào xưởng', 'name_en' => 'When it needs the studio', 'description' => 'Nứt, bong và mất bóng không tự xử lý tại nhà.', 'description_en' => 'Cracks, lifting, and lost gloss are not home repairs.', 'duration' => 540, 'preview' => false],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
        ];
    }
}
