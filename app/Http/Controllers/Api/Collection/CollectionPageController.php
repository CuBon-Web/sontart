<?php

namespace App\Http\Controllers\Api\Collection;

use App\Http\Controllers\Controller;
use App\models\collection\CollectionPage;
use Illuminate\Http\Request;

class CollectionPageController extends Controller
{
    public function show()
    {
        $page = CollectionPage::with('slides')->orderBy('id')->first();

        return response()->json([
            'message' => 'success',
            'data' => $page,
        ]);
    }

    public function save(Request $request, CollectionPage $page)
    {
        $data = $page->savePage($request);

        return response()->json(['message' => 'Save Success', 'data' => $data], 200);
    }
}
