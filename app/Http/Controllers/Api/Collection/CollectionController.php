<?php

namespace App\Http\Controllers\Api\Collection;

use App\Http\Controllers\Controller;
use App\models\collection\Collection;
use Illuminate\Http\Request;

class CollectionController extends Controller
{
    public function create(Request $request, Collection $collection)
    {
        $data = $collection->saveCollection($request);

        return response()->json(['message' => 'Save Success', 'data' => $data], 200);
    }

    public function list(Request $request)
    {
        $query = Collection::with('images')->orderBy('sort')->orderBy('id');
        if ($request->keyword) {
            $query->where('name', 'LIKE', '%' . $request->keyword . '%');
        }

        return response()->json([
            'data' => $query->get(),
            'message' => 'success',
        ]);
    }

    public function edit($id)
    {
        return response()->json([
            'message' => 'success',
            'data' => Collection::with('images')->find($id),
        ], 200);
    }

    public function reorder(Request $request)
    {
        $items = is_array($request->items) ? $request->items : [];
        foreach ($items as $item) {
            if (!is_array($item) || empty($item['id'])) {
                continue;
            }
            Collection::where('id', $item['id'])->update(['sort' => (int) ($item['sort'] ?? 0)]);
        }

        return response()->json(['message' => 'Save Success'], 200);
    }

    public function delete($id)
    {
        $row = Collection::find($id);
        if ($row) {
            $row->images()->delete();
            $row->delete();
        }

        return response()->json(['message' => 'Delete Success'], 200);
    }
}
