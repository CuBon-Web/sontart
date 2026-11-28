<?php

namespace App\Http\Controllers\Api\Artist;

use App\Http\Controllers\Controller;
use App\models\artist\ArtistCategory;
use Illuminate\Http\Request;

class ArtistCategoryController extends Controller
{
    public function add(Request $request, ArtistCategory $category)
    {
        $data = $category->saveCategory($request);

        return response()->json(['message' => 'Save Success', 'data' => $data], 200);
    }

    public function list(Request $request)
    {
        $query = ArtistCategory::orderBy('sort')->orderBy('id');
        if ($request->keyword) {
            $query->where('name', 'LIKE', '%' . $request->keyword . '%');
        }

        return response()->json(['data' => $query->get(), 'message' => 'success']);
    }

    public function edit($id)
    {
        return response()->json([
            'message' => 'success',
            'data' => ArtistCategory::find($id),
        ], 200);
    }

    public function delete($id)
    {
        $row = ArtistCategory::find($id);
        if ($row) {
            $row->delete();
        }

        return response()->json(['message' => 'Delete Success'], 200);
    }
}
