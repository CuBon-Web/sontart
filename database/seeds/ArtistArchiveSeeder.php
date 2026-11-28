<?php

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ArtistArchiveSeeder extends Seeder
{
    private function lang($vi, $en = '')
    {
        $rows = [['lang_code' => 'vi', 'content' => $vi]];
        if ($en !== '') {
            $rows[] = ['lang_code' => 'en', 'content' => $en];
        }
        return json_encode($rows, JSON_UNESCAPED_UNICODE);
    }

    private function items($rows)
    {
        return json_encode($rows, JSON_UNESCAPED_UNICODE);
    }

    public function run()
    {
        $now = now();
        DB::table('artists')->delete();
        DB::table('artist_types')->delete();
        DB::table('artist_categories')->delete();

        DB::table('artist_categories')->insert([
            [
                'name' => $this->lang('Nghệ thuật sơn mài khu vực châu Á', 'Asian lacquer'),
                'slug' => 'chau-a',
                'description' => $this->lang('Sơn mài châu Á đi từ đồ dùng sơn then, maki-e đến tranh sơn mài như một mặt phẳng hội họa. Mỗi vùng giữ một cách phủ, mài và thếp.'),
                'caption' => $this->lang("Sơn then và vàng\nĐồ sơn mài\nTranh như một mặt phẳng"),
                'image' => '', 'image_small' => '', 'image_side' => '',
                'sort' => 1, 'status' => 1, 'created_at' => $now, 'updated_at' => $now,
            ],
            [
                'name' => $this->lang('Nghệ thuật sơn mài Việt Nam', 'Vietnamese lacquer'),
                'slug' => 'viet-nam',
                'description' => $this->lang('Sơn mài Việt Nam đi từ đồ nghề làng truyền thống đến tranh của các họa sĩ hiện đại, rồi mở sang thực hành đương đại.'),
                'caption' => $this->lang("Truyền thống\nHiện đại\nĐương đại"),
                'image' => '', 'image_small' => '', 'image_side' => '',
                'sort' => 2, 'status' => 1, 'created_at' => $now, 'updated_at' => $now,
            ],
        ]);

        DB::table('artist_types')->insert([
            ['name' => $this->lang('Nhật Bản', 'Japan'), 'slug' => 'nhat-ban', 'category_slug' => 'chau-a', 'description' => $this->lang('Maki-e và sơn urushi.'), 'image' => '', 'sort' => 1, 'status' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['name' => $this->lang('Trung Quốc', 'China'), 'slug' => 'trung-quoc', 'category_slug' => 'chau-a', 'description' => $this->lang('Sơn khắc và khảm của đồ sơn Trung Hoa.'), 'image' => '', 'sort' => 2, 'status' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['name' => $this->lang('Truyền thống', 'Traditional'), 'slug' => 'truyen-thong', 'category_slug' => 'viet-nam', 'description' => $this->lang('Đồ sơn và kỹ thuật làng nghề.'), 'image' => '', 'sort' => 1, 'status' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['name' => $this->lang('Các nghệ sĩ hiện đại tiêu biểu', 'Modern artists'), 'slug' => 'hien-dai', 'category_slug' => 'viet-nam', 'description' => $this->lang('Họa sĩ đưa sơn mài thành tranh giá vẽ.'), 'image' => '', 'sort' => 2, 'status' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['name' => $this->lang('Đương đại', 'Contemporary'), 'slug' => 'duong-dai', 'category_slug' => 'viet-nam', 'description' => $this->lang('Thực hành sơn mài sau thời hiện đại.'), 'image' => '', 'sort' => 3, 'status' => 1, 'created_at' => $now, 'updated_at' => $now],
        ]);

        $artists = [
            $this->artist('Nguyễn Gia Trí', 'nguyen-gia-tri', 'viet-nam', 'hien-dai', 'Việt Nam', '1908', '1993', 'Hà Nội', 'Họa sĩ sơn mài',
                'Người đưa sơn mài Việt Nam thành một ngôn ngữ hội họa, với những mảng son, then và thếp vàng được mài đến khi hình hiện ra từ bên trong.',
                '<p>Nguyễn Gia Trí học tại Trường Cao đẳng Mỹ thuật Đông Dương và dành phần lớn đời sáng tác cho sơn mài. Ông không dùng sơn như một lớp phủ đồ nghề, mà như một chất liệu có thời gian: phủ, chờ khô, mài, rồi mới thấy màu.</p><p>Những bức tranh thiếu nữ, vườn và trừu tượng của ông giữ ánh vàng dưới lớp sơn mỏng. Bề mặt không phẳng theo nghĩa trang trí; nó có chiều sâu của nhiều lần phủ.</p>',
                'Sơn ta, thếp vàng, thếp bạc, son, then, cánh gián. Mài nhiều lớp cho đến khi kim loại và màu nằm trên cùng một mặt phẳng.',
                'Sơn mài không phơi màu ra ngoài. Màu nằm bên dưới, và chỉ hiện khi đã được mài.',
                [['Thiếu nữ trong vườn', '1940', 'Sơn mài, thếp vàng', 'Mảng vàng và son được mài lộ theo nhóm hình.'], ['Vườn xuân', '1980', 'Sơn mài', 'Bố cục lớn, nhịp của tán lá và ánh kim.']],
                [['1938', 'Triển lãm tại Hà Nội'], ['1990', 'Trưng bày tác phẩm sơn mài tại thành phố Hồ Chí Minh']],
                [['1991', 'Được ghi nhận như một trong những họa sĩ sơn mài hàng đầu của hội họa hiện đại Việt Nam']],
                1
            ),
            $this->artist('Trần Văn Cẩn', 'tran-van-can', 'viet-nam', 'hien-dai', 'Việt Nam', '1910', '1994', 'Hà Nội', 'Họa sĩ',
                'Họa sĩ của Trường Mỹ thuật Đông Dương, làm việc với sơn mài bên cạnh sơn dầu và khắc gỗ.',
                '<p>Trần Văn Cẩn thuộc thế hệ đầu dùng chất liệu phương Tây và sơn mài trong cùng một sự nghiệp. Với sơn mài, ông giữ hình rõ, màu trầm và mặt tranh đã mài phẳng.</p>',
                'Sơn mài, sơn dầu, khắc. Màu then và son được giữ ở những mảng lớn.',
                'Hình phải đứng được trên mặt sơn đã mài, không nhờ lớp bóng che chỗ non.',
                [['Xuân', '1950', 'Sơn mài', 'Nhịp của mùa và nhóm người trong một mặt phẳng.']],
                [['1946', 'Tham gia hoạt động mỹ thuật kháng chiến'], ['1980', 'Trưng bày tại Hà Nội']],
                [],
                0
            ),
            $this->artist('Phạm Hầu', 'pham-hau', 'viet-nam', 'hien-dai', 'Việt Nam', '1920', '1944', 'Hà Nội', 'Họa sĩ sơn mài',
                'Họa sĩ mất sớm, để lại những bức sơn mài về thiếu nữ và phong cảnh có lớp vàng rất mỏng.',
                '<p>Phạm Hầu học mỹ thuật ở Hà Nội và tập trung vào sơn mài trong một sự nghiệp ngắn. Tranh của ông thường có không gian thoáng, hình người đứng trong vườn hoặc bên kiến trúc.</p><p>Vàng không được rắc dày. Nó được phủ sơn rồi mài đến khi chỉ còn một quầng sáng.</p>',
                'Sơn ta, thếp vàng, son. Mài mỏng để giữ nét vẽ ban đầu.',
                'Một lớp vàng đúng chỗ đủ làm cả mặt tranh đổi ánh.',
                [['Thiếu nữ bên cây phù dung', '1943', 'Sơn mài, thếp vàng', 'Hình người và hoa trên nền then.']],
                [['1943', 'Những bức sơn mài cuối cùng trước khi ông mất']],
                [],
                0
            ),
            $this->artist('Nghệ nhân Hạ Thái', 'nghe-nhan-ha-thai', 'viet-nam', 'truyen-thong', 'Việt Nam', '', '', 'Thường Tín, Hà Nội', 'Nghệ nhân làng nghề',
                'Dòng đồ sơn của làng Hạ Thái: bình, khay, hộp, được sơn then, vẽ vàng và mài bóng theo quy trình của nghề.',
                '<p>Hạ Thái là một trong những làng giữ đồ sơn dùng trong nhà. Sản phẩm không nhằm làm tranh giá vẽ. Mỗi món đi qua vóc gỗ, hom, sơn lót, sơn then, vẽ và đánh bóng.</p><p>Kỹ thuật này là nền của chất liệu mà các họa sĩ hiện đại sau đó mang lên mặt tranh.</p>',
                'Sơn sống, sơn then, vẽ vàng, khảm trai. Đánh bóng nhiều nước.',
                'Nghề tính bằng số nước sơn, không tính bằng một buổi vẽ.',
                [['Khay trà sơn then', '', 'Gỗ, sơn then, vàng', 'Mặt khay mài phẳng, hoa văn nằm dưới lớp bóng.']],
                [],
                [],
                0
            ),
            $this->artist('Sơn mài đương đại', 'son-mai-duong-dai', 'viet-nam', 'duong-dai', 'Việt Nam', '1986', '', 'Hà Nội và thành phố Hồ Chí Minh', 'Thực hành đương đại',
                'Các họa sĩ sau Đổi mới dùng sơn mài như một chất liệu có thể trừu tượng, lắp ghép hoặc đi cùng chất liệu khác.',
                '<p>Sơn mài đương đại không còn chỉ là tranh thiếu nữ và phong cảnh. Mặt sơn có thể nứt có chủ đích, để lộ vải, kim loại hoặc để một mảng không mài.</p><p>Hồ sơ này gom một mạch thực hành chứ không thay cho từng nghệ sĩ. Từng người sẽ được thêm như một hồ sơ riêng trong nhóm Đương đại.</p>',
                'Sơn ta kết hợp kim loại, vải, tro, mài một phần hoặc không mài.',
                'Có thể dừng trước lần mài cuối, nếu mặt sơn đã nói đủ.',
                [],
                [['2010', 'Các trưng bày sơn mài thử nghiệm tại Hà Nội']],
                [],
                0
            ),
            $this->artist('Maki-e Nhật Bản', 'maki-e-nhat-ban', 'chau-a', 'nhat-ban', 'Nhật Bản', '', '', 'Kyoto', 'Nghệ thuật sơn urushi',
                'Maki-e rắc bột vàng và bạc lên sơn urushi còn ướt, rồi mài cho họa tiết nằm trong mặt sơn.',
                '<p>Urushi là nhựa sơn của Nhật. Maki-e dùng bột kim loại rắc qua ống tre lên mặt sơn chưa khô. Sau nhiều lớp và nhiều lần mài, họa tiết có độ nổi rất thấp nhưng bắt sáng.</p>',
                'Urushi, bột vàng, bột bạc, than. Mài bằng than và đánh bóng.',
                'Vàng được rắc khi sơn còn mở, không dán lá lên mặt đã khô.',
                [['Hộp trang sức maki-e', '', 'Gỗ, urushi, vàng', 'Hoa văn thấp, chỉ hiện khi nghiêng ánh sáng.']],
                [],
                [],
                0
            ),
        ];

        foreach ($artists as $artist) {
            DB::table('artists')->insert($artist);
        }
    }

    private function artist($name, $slug, $category, $type, $country, $birth, $death, $home, $role, $excerpt, $bio, $tech, $quote, $works, $shows, $awards, $featured)
    {
        $now = now();
        $mapItems = function ($rows) {
            return array_map(function ($row) {
                return [
                    'title' => [['lang_code' => 'vi', 'content' => $row[1]]],
                    'year' => $row[0],
                ];
            }, $rows);
        };
        $workItems = array_map(function ($row) {
            return [
                'title' => [['lang_code' => 'vi', 'content' => $row[0]]],
                'year' => $row[1],
                'medium' => [['lang_code' => 'vi', 'content' => $row[2]]],
                'note' => [['lang_code' => 'vi', 'content' => $row[3]]],
                'image' => '',
            ];
        }, $works);

        return [
            'name' => $this->lang($name),
            'slug' => $slug,
            'portrait' => '',
            'cover' => '',
            'category' => $category,
            'type_cate' => $type,
            'country' => $country,
            'birth_year' => $birth,
            'death_year' => $death,
            'hometown' => $this->lang($home),
            'role_title' => $this->lang($role),
            'excerpt' => $this->lang($excerpt),
            'biography' => $this->lang($bio),
            'techniques' => $this->lang($tech),
            'works' => $this->items($workItems),
            'exhibitions' => $this->items($mapItems($shows)),
            'awards' => $this->items($mapItems($awards)),
            'quote' => $this->lang($quote),
            'seo_title' => $name,
            'meta_description' => $excerpt,
            'featured' => $featured,
            'status' => 1,
            'created_at' => $now,
            'updated_at' => $now,
        ];
    }
}
