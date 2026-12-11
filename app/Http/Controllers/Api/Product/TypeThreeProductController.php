<?php

namespace App\Http\Controllers\Api\Product;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\models\product\TypeProductThree;

class TypeThreeProductController extends Controller
{
    public function add(Request $request, TypeProductThree $category)
    {
        $data = $category->saveTypeThree($request);
        return response()->json([
            'message' => 'Save Success',
            'data' => $data
        ], 200);
    }

    public function list(Request $request)
    {
        $keyword = $request->keyword;
        $query = TypeProductThree::leftJoin('product_category', function ($join) {
            $join->on('product_category.id', '=', 'product_type_three.cate_id');
        })
        ->leftJoin('product_type', function ($join) {
            $join->on('product_type.id', '=', 'product_type_three.type_id');
        })
        ->leftJoin('product_type_two', function ($join) {
            $join->on('product_type_two.id', '=', 'product_type_three.type_two_id');
        })
        ->select(
            'product_type_three.*',
            'product_category.name as cate',
            'product_type.name as type',
            'product_type_two.name as type_two'
        )
        ->orderBy('product_type_three.id', 'DESC');

        if ($keyword != "") {
            $query->where('product_type_three.name', 'LIKE', '%' . $keyword . '%');
        }

        return response()->json([
            'data' => $query->get(),
            'message' => 'success'
        ]);
    }

    public function edit($id)
    {
        $data = TypeProductThree::where(['id' => $id])->first();
        return response()->json([
            'message' => 'success',
            'data' => $data
        ], 200);
    }

    public function delete($id)
    {
        $query = TypeProductThree::find($id);
        if ($query) {
            $query->delete();
        }
        return response()->json(['message' => 'Delete Success']);
    }

    public function findType($typeTwoId)
    {
        $query = TypeProductThree::where(['type_two_id' => $typeTwoId, 'status' => 1])->get();
        return response()->json([
            'message' => 'success',
            'data' => $query
        ], 200);
    }
}
