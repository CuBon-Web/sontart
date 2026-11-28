<?php

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EventSeeder extends Seeder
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

        DB::table('events')->delete();
        DB::table('event_type_category')->delete();
        DB::table('event_category')->delete();

        $categories = [
            [
                'name' => $this->lang('Triển lãm', 'Exhibitions'),
                'slug' => 'trien-lam',
            ],
            [
                'name' => $this->lang('Bài viết', 'Articles'),
                'slug' => 'bai-viet',
            ],
            [
                'name' => $this->lang('Câu chuyện nghệ thuật', 'Art stories'),
                'slug' => 'cau-chuyen-nghe-thuat',
            ],
        ];

        foreach ($categories as $category) {
            DB::table('event_category')->insert([
                'name' => $category['name'],
                'slug' => $category['slug'],
                'path' => '',
                'status' => 1,
                'avatar' => '',
                'language' => 'vi',
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        $types = [
            [
                'name' => $this->lang('Triển lãm trong nước', 'Domestic exhibitions'),
                'slug' => 'trien-lam-trong-nuoc',
                'category_slug' => 'trien-lam',
            ],
            [
                'name' => $this->lang('Bảo tồn', 'Conservation'),
                'slug' => 'bao-ton',
                'category_slug' => 'bai-viet',
            ],
            [
                'name' => $this->lang('Nghệ sĩ', 'Artists'),
                'slug' => 'nghe-si',
                'category_slug' => 'cau-chuyen-nghe-thuat',
            ],
        ];

        foreach ($types as $type) {
            DB::table('event_type_category')->insert([
                'name' => $type['name'],
                'slug' => $type['slug'],
                'avatar' => '',
                'category_slug' => $type['category_slug'],
                'status' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        $posts = [
            [
                'title' => ['Tranh sơn mài đương đại tại Hà Nội', 'Contemporary lacquer painting in Hanoi'],
                'description' => ['Không gian trưng bày quy tụ các tác phẩm sơn mài mới, từ mảng màu son đến những lớp thếp vàng được mài mỏng.', 'A display of new lacquer works, from cinnabar fields to thinly polished gold leaf.'],
                'content' => ['<p>Triển lãm tập hợp các sáng tác sơn mài hoàn thiện trong hai năm gần đây. Mỗi tác phẩm giữ lại vết mài, lớp sơn và thời gian chờ khô của chất liệu.</p><p>Người xem có thể đi gần bề mặt tranh để thấy độ sâu của màu và những mảng ánh kim chỉ hiện khi ánh sáng đổi hướng.</p>', '<p>The exhibition gathers lacquer works finished over the past two years.</p>'],
                'slug' => 'tranh-son-mai-duong-dai-tai-ha-noi',
                'category' => 'trien-lam',
                'type_cate' => 'trien-lam-trong-nuoc',
                'tags' => ['triển lãm', 'sơn mài', 'Hà Nội'],
                'date' => '2026-07-23 09:00:00',
                'home_status' => 1,
            ],
            [
                'title' => ['Sơn mài song xuất 2025 và 2026', 'Lacquer in parallel, 2025 and 2026'],
                'description' => ['Hai mùa trưng bày đặt cạnh nhau các nghiên cứu về màu son, then và cánh gián trên cùng một mạch đề tài.', 'Two seasons of display place studies of cinnabar, black lacquer and cockroach-wing brown side by side.'],
                'content' => ['<p>Chương trình song xuất nhìn lại các bản vẽ và tấm sơn đã hoàn thiện trong hai năm. Cách treo tranh giữ khoảng thở giữa các mảng lớn.</p>', '<p>The paired programme looks back at drawings and finished lacquer panels from two years.</p>'],
                'slug' => 'son-mai-song-xuat-2025-2026',
                'category' => 'trien-lam',
                'type_cate' => 'trien-lam-trong-nuoc',
                'tags' => ['triển lãm', '2026'],
                'date' => '2026-06-12 09:00:00',
                'home_status' => 1,
            ],
            [
                'title' => ['Không gian trưng bày Sontart', 'The Sontart gallery'],
                'description' => ['Phòng trưng bày được bố trí theo nhịp của chất liệu: tranh lớn ở trục giữa, họa phẩm nhỏ dọc tường phụ.', 'The room is paced by material: large paintings on the central axis, smaller works along the side wall.'],
                'content' => ['<p>Ánh sáng được hạ thấp để lớp sơn không bị trắng bề mặt. Mỗi cụm tác phẩm có ghi chú ngắn về năm hoàn thiện và kỹ thuật mài.</p>', '<p>Light is kept low so the lacquer surface does not wash out.</p>'],
                'slug' => 'khong-gian-trung-bay-sontart',
                'category' => 'trien-lam',
                'type_cate' => 'trien-lam-trong-nuoc',
                'tags' => ['không gian', 'trưng bày'],
                'date' => '2025-11-30 09:00:00',
                'home_status' => 1,
            ],
            [
                'title' => ['Gặp gỡ tác phẩm trong phòng tối', 'Meeting the works in a dim room'],
                'description' => ['Buổi xem tranh giới hạn số khách để người xem đủ thời gian đứng trước từng tấm sơn.', 'A limited viewing gives visitors time to stand with each panel.'],
                'content' => ['<p>Buổi gặp được tổ chức vào cuối ngày. Không có thuyết minh dài; chỉ có tựa đề, năm và vài dòng về lớp sơn cuối.</p>', '<p>The viewing is held at the end of the day, with only a title, a year and a short note.</p>'],
                'slug' => 'gap-go-tac-pham-trong-phong-toi',
                'category' => 'trien-lam',
                'type_cate' => 'trien-lam-trong-nuoc',
                'tags' => ['triển lãm'],
                'date' => '2025-09-18 09:00:00',
                'home_status' => 0,
            ],
            [
                'title' => ['Một số vấn đề bảo tồn tranh sơn mài Việt Nam', 'Notes on preserving Vietnamese lacquer painting'],
                'description' => ['Bảo tồn sơn mài đòi hỏi hiểu độ ẩm, ánh sáng và cách lớp sơn phản ứng sau nhiều năm treo tường.', 'Preserving lacquer means understanding humidity, light and how the surface reacts after years on the wall.'],
                'content' => ['<p>Sơn ta tiếp tục biến đổi sau khi tác phẩm rời xưởng. Ghi chép bảo quản cần theo dõi vết nứt nhỏ, độ bóng và vị trí treo.</p><p>Bài viết gom lại những điểm cần lưu ý khi giữ tranh trong nhà và trong phòng trưng bày.</p>', '<p>Lacquer keeps changing after a work leaves the studio. Conservation notes should follow fine cracks, gloss and hanging position.</p>'],
                'slug' => 'bao-ton-tranh-son-mai-viet-nam',
                'category' => 'bai-viet',
                'type_cate' => 'bao-ton',
                'tags' => ['bảo tồn', 'sơn mài'],
                'date' => '2026-07-24 09:00:00',
                'home_status' => 1,
            ],
            [
                'title' => ['Kỹ thuật mài và thếp vàng', 'Polishing and gold leaf'],
                'description' => ['Thếp vàng chỉ hiện đúng khi lớp sơn phủ được mài đến độ mỏng đã tính từ trước.', 'Gold leaf appears correctly only when the covering lacquer is polished to a planned thinness.'],
                'content' => ['<p>Người vẽ không nhìn thấy kết quả ngay sau mỗi lần thếp. Màu và kim loại nằm dưới nhiều lớp sơn, chờ đến lượt mài cuối.</p>', '<p>The painter does not see the result immediately after each layer of leaf. Colour and metal sit under many coats, waiting for the last polish.</p>'],
                'slug' => 'ky-thuat-mai-va-thep-vang',
                'category' => 'bai-viet',
                'type_cate' => 'bao-ton',
                'tags' => ['kỹ thuật', 'thếp vàng'],
                'date' => '2026-03-02 09:00:00',
                'home_status' => 1,
            ],
            [
                'title' => ['Từ nghề thủ công đến nghệ thuật đương đại', 'From craft to contemporary art'],
                'description' => ['Sơn mài vừa giữ thao tác của nghề vừa mở ra cách dựng hình của hội họa hôm nay.', 'Lacquer keeps the gestures of the craft while opening the picture-making of painting today.'],
                'content' => ['<p>Đường đi của một tấm sơn bắt đầu từ vóc, sơn sống, sơn phủ và kết thúc bằng mặt tranh đã mài. Mỗi chặng đều có thể trở thành quyết định nghệ thuật.</p>', '<p>A lacquer panel starts with the board, raw lacquer and covering coats, and ends on a polished face. Each stage can become an artistic decision.</p>'],
                'slug' => 'tu-nghe-thu-cong-den-nghe-thuat-duong-dai',
                'category' => 'bai-viet',
                'type_cate' => 'bao-ton',
                'tags' => ['đương đại', 'nghề'],
                'date' => '2025-12-08 09:00:00',
                'home_status' => 0,
            ],
            [
                'title' => ['Chất liệu sơn ta trong sáng tác', 'Raw lacquer as a painting material'],
                'description' => ['Sơn ta quyết định thời gian của bức tranh: có lớp phải chờ ngày, có lớp chỉ cần một đêm.', 'Raw lacquer sets the time of a painting: some layers wait for days, some only for a night.'],
                'content' => ['<p>Độ ẩm trong phòng vẽ ảnh hưởng trực tiếp đến mặt sơn. Vì thế nhật ký xưởng thường ghi cả thời tiết lẫn số lớp đã phủ.</p>', '<p>Humidity in the studio changes the surface directly, so workshop notes record both the weather and the number of coats.</p>'],
                'slug' => 'chat-lieu-son-ta-trong-sang-tac',
                'category' => 'bai-viet',
                'type_cate' => 'bao-ton',
                'tags' => ['sơn ta', 'chất liệu'],
                'date' => '2025-05-19 09:00:00',
                'home_status' => 0,
            ],
            [
                'title' => ['Hành trình một tác phẩm sơn mài', 'The path of one lacquer painting'],
                'description' => ['Từ phác thảo đến lần mài cuối, một tấm tranh đi qua nhiều tháng trong xưởng.', 'From the sketch to the last polish, a panel spends many months in the studio.'],
                'content' => ['<p>Câu chuyện bắt đầu bằng một mảng màu son trên giấy. Khi chuyển sang vóc, hình được giản lại để lớp sơn có chỗ thở.</p>', '<p>The story begins with a field of cinnabar on paper. On the board, the image is simplified so the lacquer has room to breathe.</p>'],
                'slug' => 'hanh-trinh-mot-tac-pham-son-mai',
                'category' => 'cau-chuyen-nghe-thuat',
                'type_cate' => 'nghe-si',
                'tags' => ['câu chuyện', 'xưởng'],
                'date' => '2026-04-16 09:00:00',
                'home_status' => 0,
            ],
            [
                'title' => ['Nghệ nhân và lớp sơn', 'The maker and the coat of lacquer'],
                'description' => ['Mỗi lớp sơn là một lần quyết định dừng hay phủ tiếp, không thể quay lại bằng một nét vẽ mới.', 'Each coat is a decision to stop or continue, and it cannot be undone with a fresh stroke.'],
                'content' => ['<p>Người làm việc với sơn mài học cách chờ. Khoảng chờ đó trở thành nhịp của câu chuyện trên bề mặt tranh.</p>', '<p>Working with lacquer means learning to wait. That wait becomes the rhythm of the surface.</p>'],
                'slug' => 'nghe-nhan-va-lop-son',
                'category' => 'cau-chuyen-nghe-thuat',
                'type_cate' => 'nghe-si',
                'tags' => ['nghệ nhân'],
                'date' => '2026-01-21 09:00:00',
                'home_status' => 0,
            ],
            [
                'title' => ['Câu chuyện màu son', 'The story of cinnabar'],
                'description' => ['Màu son trên sơn mài không nằm ở lớp trên cùng. Nó được phủ, mài, rồi mới trở lại thành một vùng đỏ trầm.', 'Cinnabar on lacquer does not sit on the top coat. It is covered, polished, then returns as a deep red.'],
                'content' => ['<p>Màu son trong tranh Sontart thường được giữ ở vùng giữa tấm, nơi ánh sáng phòng trưng bày đi qua chậm nhất.</p>', '<p>In Sontart paintings the red is often held in the middle of the panel, where gallery light passes most slowly.</p>'],
                'slug' => 'cau-chuyen-mau-son',
                'category' => 'cau-chuyen-nghe-thuat',
                'type_cate' => 'nghe-si',
                'tags' => ['màu son'],
                'date' => '2025-10-04 09:00:00',
                'home_status' => 0,
            ],
            [
                'title' => ['Xưởng vẽ và thời gian', 'The studio and time'],
                'description' => ['Xưởng không đo tiến độ bằng số tranh hoàn thành, mà bằng số lớp sơn đã khô đúng.', 'The studio does not measure progress by finished paintings, but by coats that have dried properly.'],
                'content' => ['<p>Cuối ngày, các tấm vóc được xếp nghiêng để mặt sơn không dính bụi. Ngày hôm sau bắt đầu bằng việc nhìn lại lớp đã khô đêm qua.</p>', '<p>At the end of the day the boards are tilted so dust does not settle. The next day starts by reading the coat that dried overnight.</p>'],
                'slug' => 'xuong-ve-va-thoi-gian',
                'category' => 'cau-chuyen-nghe-thuat',
                'type_cate' => 'nghe-si',
                'tags' => ['xưởng', 'thời gian'],
                'date' => '2025-08-11 09:00:00',
                'home_status' => 0,
            ],
        ];

        foreach ($posts as $post) {
            DB::table('events')->insert([
                'title' => $this->lang($post['title'][0], $post['title'][1]),
                'description' => $this->lang($post['description'][0], $post['description'][1]),
                'content' => $this->lang($post['content'][0], $post['content'][1]),
                'seo_title' => $post['title'][0],
                'meta_description' => $post['description'][0],
                'focus_keyword' => 'sơn mài',
                'tags' => json_encode($post['tags'], JSON_UNESCAPED_UNICODE),
                'slug' => $post['slug'],
                'status' => 1,
                'type_news' => 'tin-tuc',
                'home_status' => $post['home_status'],
                'image' => '',
                'author' => 'Sontart',
                'category' => $post['category'],
                'type_cate' => $post['type_cate'],
                'language' => 'vi',
                'created_at' => $post['date'],
                'updated_at' => $post['date'],
            ]);
        }
    }
}
