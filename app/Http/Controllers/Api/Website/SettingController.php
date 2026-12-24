<?php

namespace App\Http\Controllers\Api\Website;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\models\website\Setting;
use DB;

class SettingController extends Controller
{
	public function setting()
	{
		$data = Setting::first();
		return response()->json([
    		'message' => 'get Success',
    		'data'=> $data
    	],200);
	}
	public function crmLogo()
	{
		$setting = Setting::first();
		$logo = $setting && $setting->logo ? $setting->logo : '';
		return response()->json([
			'message' => 'get Success',
			'data' => [
				'logo' => $logo,
			],
		], 200);
	}
    public function postsetting(Request $request)
    {
    	if (Setting::count() < 1 )
        {
        	$setting = new Setting();
        
		    	$setting->webname = $this->storeText($request->webname);
		    	$setting->company = $this->storeText($request->company);
		    	$setting->address1 = $this->storeText($request->address1);
		    	$setting->address2 = $this->storeText($request->address2);
	    	$setting->phone1 = $request->phone1;
	    	$setting->phone2 = $request->phone2;
	    	$setting->fax = $request->fax;
            $setting->email  = $request->email;
	    	$setting->facebook = $request->facebook;
            $setting->google   = $request->google;
            $setting->GA = $request->GA;
            $setting->fbPixel  = $request->fbPixel;
	    	$setting->iframe_map  = $request->iframe_map;
	    	$setting->favicon  = $request->favicon;
	    	$setting->logo  = $request->logo;
			$setting->logo_mobi  = $request->logo_mobi;
			$setting->logo_footer  = $request->logo_footer;
			$setting->popupimage  = $request->popupimage;
			$setting->statusPopup  = $request->statusPopup;
			$setting->linkpopup  = $request->linkpopup;
			$setting->footer_content  = $request->footer_content;
			$setting->statusImgHeader  = $request->statusImgHeader;
			$setting->imgHeader  = $request->imgHeader;
			$setting->linkImgHeader  = $request->linkImgHeader;
			$setting->use_global_tags = isset($request->use_global_tags) ? (int) $request->use_global_tags : 1;
			$setting->art_hero = $request->art_hero;
			$setting->art_data_image = $request->art_data_image;
			$setting->usd_rate = max(0, (float) $request->usd_rate);
	    	$setting->save();
        }else {

        	$setting = Setting::find(1);
		    	$setting->webname = $this->storeText($request->webname);
		    	$setting->company = $this->storeText($request->company);
		    	$setting->address1 = $this->storeText($request->address1);
		    	$setting->address2 = $this->storeText($request->address2);
	    	$setting->phone1 = $request->phone1;
	    	$setting->phone2 = $request->phone2;
	    	$setting->fax = $request->fax;
            $setting->email  = $request->email;
	    	$setting->facebook = $request->facebook;
            $setting->google   = $request->google;
            $setting->GA = $request->GA;
            $setting->fbPixel  = $request->fbPixel;
	    	$setting->iframe_map  = $request->iframe_map;
	    	$setting->favicon  = $request->favicon;
	    	$setting->logo  = $request->logo;
			$setting->logo_footer  = $request->logo_footer;
			$setting->logo_mobi  = $request->logo_mobi;
			$setting->popupimage  = $request->popupimage;
			$setting->linkpopup  = $request->linkpopup;
			$setting->statusPopup  = $request->statusPopup;
			$setting->footer_content  = $request->footer_content;
			$setting->statusImgHeader  = $request->statusImgHeader;
			$setting->imgHeader  = $request->imgHeader;
			$setting->linkImgHeader  = $request->linkImgHeader;
			$setting->use_global_tags = isset($request->use_global_tags) ? (int) $request->use_global_tags : 1;
			$setting->art_hero = $request->art_hero;
			$setting->art_data_image = $request->art_data_image;
			$setting->usd_rate = max(0, (float) $request->usd_rate);
	    	$setting->save();
        }
	        return response()->json([
	    		'message' => 'save Success'
	    	],200);
	    }

	    private function storeText($value)
	    {
	    	if (is_array($value)) {
	    		return json_encode($value, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
	    	}
	    	return $value;
	    }
}
