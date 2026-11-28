<?php

namespace App\Http\Controllers\Api\Website;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\models\website\Banner;

class BannerController extends Controller
{
    public function createOrUpdate(Request $request)
    {
    	if($request->data){
    		Banner::truncate();

	    	foreach ($request->data as $key => $value) {
                $type = isset($value['type']) && $value['type'] === 'youtube' ? 'youtube' : 'image';

	    		Banner::create([
                    'image' => $value['image'] ?? '',
                    'type' => $type,
                    'video_url' => $type === 'youtube' ? ($value['video_url'] ?? '') : null,
                    'status' => $value['status'],
                    'title' => $this->storeText($value['title'] ?? ''),
                    'description' => $this->storeText($value['description'] ?? ''),
                    'link' => $value['link'] ?? '',
                ]);
	    	}
    	}
    	return response()->json([
            'messenge' => 'success'
        ],200);
    }
    public function list()
    {
    	$data = Banner::get();
    	return response()->json([
            'messenge' => 'success',
            'data' => $data
        ],200);
    }

    private function storeText($value)
    {
        if (is_array($value)) {
            return json_encode(array_values($value), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        }

        return $value;
    }
}
