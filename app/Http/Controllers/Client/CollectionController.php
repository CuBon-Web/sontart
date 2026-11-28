<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\models\collection\Collection;
use App\models\collection\CollectionPage;

class CollectionController extends Controller
{
    public function index()
    {
        $page = CollectionPage::with(['slides' => function ($query) {
            $query->where('status', 1)->orderBy('sort')->orderBy('id');
        }])->orderBy('id')->first();

        $collections = Collection::with('images')
            ->where('status', 1)
            ->orderBy('sort')
            ->orderBy('id')
            ->get();

        return view('collection.index', [
            'page' => $page,
            'slides' => $page ? $page->slides : collect(),
            'collections' => $collections,
        ]);
    }

    public function detail($slug)
    {
        $item = Collection::with('images')->where('slug', $slug)->where('status', 1)->first();
        if (!$item) {
            abort(404);
        }
        $others = Collection::where('status', 1)
            ->where('id', '!=', $item->id)
            ->orderBy('sort')
            ->orderBy('id')
            ->get();

        return view('collection.detail', [
            'item' => $item,
            'others' => $others,
        ]);
    }
}
