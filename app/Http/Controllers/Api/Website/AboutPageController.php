<?php

namespace App\Http\Controllers\Api\Website;

use App\Http\Controllers\Controller;
use App\models\website\AboutPage;
use Illuminate\Http\Request;

class AboutPageController extends Controller
{
    public function show()
    {
        $data = AboutPage::first();

        return response()->json([
            'message' => 'success',
            'data' => $this->transform($data),
        ], 200);
    }

    public function save(Request $request)
    {
        $payload = $request->all();
        $row = AboutPage::first() ?: new AboutPage();

        $row->mission_statement = $this->encodeLang($payload['mission_statement'] ?? null);
        $row->chip1_image = $payload['chip1_image'] ?? '';
        $row->chip2_image = $payload['chip2_image'] ?? '';
        $row->feature_bg_image = $payload['feature_bg_image'] ?? '';
        $row->goal_label = $this->encodeLang($payload['goal_label'] ?? null);
        $row->goal_big = $this->encodeLang($payload['goal_big'] ?? null);
        $row->goal_text = $this->encodeLang($payload['goal_text'] ?? null);
        $row->vision_label = $this->encodeLang($payload['vision_label'] ?? null);
        $row->vision_text_1 = $this->encodeLang($payload['vision_text_1'] ?? null);
        $row->vision_text_2 = $this->encodeLang($payload['vision_text_2'] ?? null);
        $row->purpose_label = $this->encodeLang($payload['purpose_label'] ?? null);
        $row->purpose_text_1 = $this->encodeLang($payload['purpose_text_1'] ?? null);
        $row->purpose_text_2 = $this->encodeLang($payload['purpose_text_2'] ?? null);
        $row->gallery_images = json_encode(array_values(array_filter($payload['gallery_images'] ?? [])), JSON_UNESCAPED_UNICODE);
        $row->founder_image = $payload['founder_image'] ?? '';
        $row->founder_name = $this->encodeLang($payload['founder_name'] ?? null);
        $row->founder_title = $this->encodeLang($payload['founder_title'] ?? null);
        $row->founder_meta_1 = $this->encodeLang($payload['founder_meta_1'] ?? null);
        $row->founder_meta_2 = $this->encodeLang($payload['founder_meta_2'] ?? null);

        $founderList = [];
        foreach (($payload['founder_list'] ?? []) as $line) {
            $encoded = $this->encodeLang($line);
            $decoded = json_decode($encoded, true);
            $hasContent = false;
            if (is_array($decoded)) {
                foreach ($decoded as $item) {
                    if (trim((string) ($item['content'] ?? '')) !== '') {
                        $hasContent = true;
                        break;
                    }
                }
            }
            if ($hasContent) {
                $founderList[] = $decoded;
            }
        }
        $row->founder_list = json_encode(array_values($founderList), JSON_UNESCAPED_UNICODE);

        $row->piece_quote = $this->encodeLang($payload['piece_quote'] ?? null);

        $pieces = [];
        foreach (($payload['pieces'] ?? []) as $piece) {
            $pieces[] = [
                'title' => $this->toLangArray($piece['title'] ?? null),
                'year' => $this->toLangArray($piece['year'] ?? null),
                'note' => $this->toLangArray($piece['note'] ?? null),
                'image' => $piece['image'] ?? '',
            ];
        }
        $row->pieces = json_encode(array_values($pieces), JSON_UNESCAPED_UNICODE);

        // Đội ngũ lấy từ Founder — giữ cột cũ nhưng không dùng
        $row->team_title = $this->encodeLang($payload['team_title'] ?? [['lang_code' => 'vi', 'content' => 'Đội ngũ']]);
        $row->team_link = $payload['team_link'] ?? '';
        $row->team_members = json_encode([], JSON_UNESCAPED_UNICODE);
        $row->save();

        return response()->json([
            'message' => 'success',
            'data' => $this->transform($row),
        ], 200);
    }

    private function transform(?AboutPage $row): array
    {
        if (!$row) {
            return $this->emptyForm();
        }

        $pieces = [];
        foreach ($row->pieces_array as $piece) {
            $pieces[] = [
                'title' => $this->toLangArray($piece['title'] ?? null),
                'year' => $this->toLangArray($piece['year'] ?? null),
                'note' => $this->toLangArray($piece['note'] ?? null),
                'image' => $piece['image'] ?? '',
            ];
        }
        if (!count($pieces)) {
            $pieces = $this->emptyForm()['pieces'];
        }

        $founderList = [];
        foreach ($row->founder_list_array as $line) {
            $founderList[] = $this->toLangArray($line);
        }
        if (!count($founderList)) {
            $founderList = [$this->toLangArray(null)];
        }

        return [
            'id' => $row->id,
            'mission_statement' => $this->toLangArray($row->mission_statement),
            'chip1_image' => $row->chip1_image,
            'chip2_image' => $row->chip2_image,
            'feature_bg_image' => $row->feature_bg_image,
            'goal_label' => $this->toLangArray($row->goal_label),
            'goal_big' => $this->toLangArray($row->goal_big),
            'goal_text' => $this->toLangArray($row->goal_text),
            'vision_label' => $this->toLangArray($row->vision_label),
            'vision_text_1' => $this->toLangArray($row->vision_text_1),
            'vision_text_2' => $this->toLangArray($row->vision_text_2),
            'purpose_label' => $this->toLangArray($row->purpose_label),
            'purpose_text_1' => $this->toLangArray($row->purpose_text_1),
            'purpose_text_2' => $this->toLangArray($row->purpose_text_2),
            'gallery_images' => $row->gallery_images_array,
            'founder_image' => $row->founder_image,
            'founder_name' => $this->toLangArray($row->founder_name),
            'founder_title' => $this->toLangArray($row->founder_title),
            'founder_meta_1' => $this->toLangArray($row->founder_meta_1),
            'founder_meta_2' => $this->toLangArray($row->founder_meta_2),
            'founder_list' => $founderList,
            'piece_quote' => $this->toLangArray($row->piece_quote),
            'pieces' => $pieces,
            'team_title' => $this->toLangArray($row->team_title),
            'team_link' => $row->team_link,
        ];
    }

    private function emptyForm(): array
    {
        $empty = [['lang_code' => 'vi', 'content' => '']];
        return [
            'mission_statement' => $empty,
            'chip1_image' => '',
            'chip2_image' => '',
            'feature_bg_image' => '',
            'goal_label' => [['lang_code' => 'vi', 'content' => 'Mục tiêu']],
            'goal_big' => $empty,
            'goal_text' => $empty,
            'vision_label' => [['lang_code' => 'vi', 'content' => 'Tầm nhìn']],
            'vision_text_1' => $empty,
            'vision_text_2' => $empty,
            'purpose_label' => [['lang_code' => 'vi', 'content' => 'Sứ mệnh']],
            'purpose_text_1' => $empty,
            'purpose_text_2' => $empty,
            'gallery_images' => [],
            'founder_image' => '',
            'founder_name' => $empty,
            'founder_title' => [['lang_code' => 'vi', 'content' => 'Người sáng lập']],
            'founder_meta_1' => $empty,
            'founder_meta_2' => $empty,
            'founder_list' => [$empty],
            'piece_quote' => $empty,
            'pieces' => [
                ['title' => $empty, 'year' => $empty, 'note' => $empty, 'image' => ''],
                ['title' => $empty, 'year' => $empty, 'note' => $empty, 'image' => ''],
            ],
            'team_title' => [['lang_code' => 'vi', 'content' => 'Đội ngũ']],
            'team_link' => '',
        ];
    }

    private function encodeLang($value): string
    {
        return json_encode($this->toLangArray($value), JSON_UNESCAPED_UNICODE);
    }

    private function toLangArray($value): array
    {
        if (is_array($value)) {
            if (isset($value[0]) && (isset($value[0]['lang_code']) || (is_array($value[0]) && array_key_exists('content', $value[0])))) {
                $out = [];
                foreach ($value as $item) {
                    if (!is_array($item)) {
                        continue;
                    }
                    $out[] = [
                        'lang_code' => $item['lang_code'] ?? 'vi',
                        'content' => (string) ($item['content'] ?? ''),
                    ];
                }
                return $out ?: [['lang_code' => 'vi', 'content' => '']];
            }
            // Nested lang array accidentally passed
            return $this->toLangArray(json_encode($value, JSON_UNESCAPED_UNICODE));
        }

        if (is_string($value) && $value !== '') {
            $decoded = json_decode($value, true);
            if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                return $this->toLangArray($decoded);
            }
            return [['lang_code' => 'vi', 'content' => $value]];
        }

        return [['lang_code' => 'vi', 'content' => '']];
    }
}
