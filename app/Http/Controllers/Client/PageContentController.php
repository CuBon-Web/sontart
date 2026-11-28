<?php

namespace App\Http\Controllers\Client;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\models\PageContent;
use Session;

class PageContentController extends Controller
{
    public function detail($slug)
    {
    	$data['pagecontentdetail'] = PageContent::forSlug($slug, Session::get('locale') ?: 'vi');
        if (!$data['pagecontentdetail']) {
            abort(404);
        }
    	return view('pageContent',$data);
    }
}
