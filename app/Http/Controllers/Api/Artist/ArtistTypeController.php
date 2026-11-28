<?php

namespace App\Http\Controllers\Api\Artist;

use App\Http\Controllers\Controller;
use App\models\artist\ArtistType;
use Illuminate\Http\Request;

class ArtistTypeController extends Controller
{
    public function add(Request $request, ArtistType $type)
    {
        $data = $type->saveType($request);

        return response()->json(['message' => 'Save Success', 'data' => $data], 200);
    }

    public function list(Request $request)
    {
        $query = ArtistType::with('category')->orderBy('sort')->orderBy('id');
        if ($request->keyword) {
            $query->where('name', 'LIKE', '%' . $request->keyword . '%');
        }

        return response()->json(['data' => $query->get(), 'message' => 'success']);
    }

    public function edit($id)
    {
        return response()->json([
            'message' => 'success',
            'data' => ArtistType::find($id),
        ], 200);
    }

    public function delete($id)
    {
        $row = ArtistType::find($id);
        if ($row) {
            $row->delete();
        }

        return response()->json(['message' => 'Delete Success'], 200);
    }

    public function findByCategory($slug)
    {
        $data = ArtistType::where(['category_slug' => $slug, 'status' => 1])
            ->orderBy('sort')
            ->get(['id', 'slug', 'name']);

        return response()->json(['message' => 'success', 'data' => $data], 200);
    }
}
