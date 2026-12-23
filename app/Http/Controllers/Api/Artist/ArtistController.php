<?php

namespace App\Http\Controllers\Api\Artist;

use App\Http\Controllers\Controller;
use App\models\artist\Artist;
use App\models\artist\ArtistPost;
use Illuminate\Http\Request;

class ArtistController extends Controller
{
    public function create(Request $request, Artist $artist)
    {
        $data = $artist->saveArtist($request);

        return response()->json(['message' => 'Save Success', 'data' => $data], 200);
    }

    public function list(Request $request)
    {
        $query = Artist::with([
            'cate' => function ($q) {
                $q->select('id', 'name', 'slug');
            },
            'typeCate' => function ($q) {
                $q->select('id', 'name', 'slug');
            },
        ])->orderBy('id', 'DESC');
        if ($request->keyword) {
            $query->where('name', 'LIKE', '%' . $request->keyword . '%');
        }

        return response()->json([
            'data' => $query->get(['id', 'name', 'slug', 'category', 'type_cate', 'country', 'birth_year', 'death_year', 'status', 'featured', 'portrait']),
            'message' => 'success',
        ]);
    }

    public function edit($id)
    {
        return response()->json([
            'message' => 'success',
            'data' => Artist::find($id),
        ], 200);
    }

    public function delete($id)
    {
        $row = Artist::find($id);
        if ($row) {
            $row->hideShopCategory();
            ArtistPost::where('artist_id', $row->id)->delete();
            $row->delete();
        }

        return response()->json(['message' => 'Delete Success'], 200);
    }
}
