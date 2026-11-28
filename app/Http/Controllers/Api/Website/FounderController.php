<?php

namespace App\Http\Controllers\Api\Website;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\models\website\Founder;

class FounderController extends Controller
{
    public function createOrUpdate(Request $request)
    {
    	if ($request->data) {
    		Founder::truncate();

	    	foreach ($request->data as $value) {
	    		Founder::create([
                    'image' => $value['image'] ?? '',
				    'status' => $value['status'] ?? 1,
                    'name' => $this->encodeLang($value['name'] ?? null),
                    'position' => $this->encodeLang($value['position'] ?? null),
				]);
	    	}
    	}
    	return response()->json([
            'messenge' => 'success'
        ], 200);
    }

    public function list()
    {
    	$data = Founder::get()->map(function ($row) {
            return [
                'id' => $row->id,
                'image' => $row->image,
                'status' => $row->status,
                'name' => $this->toLangArray($row->name),
                'position' => $this->toLangArray($row->position),
            ];
        });
    	return response()->json([
            'messenge' => 'success',
            'data' => $data
        ], 200);
    }

    private function encodeLang($value): string
    {
        return json_encode($this->toLangArray($value), JSON_UNESCAPED_UNICODE);
    }

    private function toLangArray($value): array
    {
        if (is_array($value)) {
            if (isset($value[0]) && is_array($value[0]) && (isset($value[0]['lang_code']) || array_key_exists('content', $value[0]))) {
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
