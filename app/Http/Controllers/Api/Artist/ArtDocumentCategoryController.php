<?php

namespace App\Http\Controllers\Api\Artist;

use App\Http\Controllers\Controller;
use App\models\artist\ArtDocumentCategory;
use Illuminate\Http\Request;

class ArtDocumentCategoryController extends Controller
{
    public function save(Request $request, ArtDocumentCategory $category)
    {
        return response()->json([
            'message' => 'Save Success',
            'data' => $category->saveCategory($request),
        ], 200);
    }

    public function list()
    {
        return response()->json([
            'data' => ArtDocumentCategory::orderBy('sort')->orderBy('id')->get(),
            'message' => 'success',
        ]);
    }

    public function delete($id)
    {
        $row = ArtDocumentCategory::find($id);
        if ($row) {
            $row->delete();
        }

        return response()->json(['message' => 'Delete Success'], 200);
    }
}
