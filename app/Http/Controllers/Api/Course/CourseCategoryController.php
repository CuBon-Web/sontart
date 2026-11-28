<?php

namespace App\Http\Controllers\Api\Course;

use App\Http\Controllers\Controller;
use App\models\course\Course;
use App\models\course\CourseCategory;
use Illuminate\Http\Request;

class CourseCategoryController extends Controller
{
    public function list(Request $request)
    {
        $query = CourseCategory::withCount('courses')->orderBy('sort')->orderBy('id');
        if ($request->keyword) {
            $query->where('name', 'LIKE', '%' . $request->keyword . '%');
        }

        return response()->json([
            'data' => $query->get(),
            'message' => 'success',
        ]);
    }

    public function create(Request $request, CourseCategory $category)
    {
        $data = $category->saveCategory($request);

        return response()->json(['message' => 'Save Success', 'data' => $data], 200);
    }

    public function edit($id)
    {
        return response()->json([
            'message' => 'success',
            'data' => CourseCategory::find($id),
        ], 200);
    }

    public function reorder(Request $request)
    {
        $items = is_array($request->items) ? $request->items : [];
        foreach ($items as $item) {
            if (!is_array($item) || empty($item['id'])) {
                continue;
            }
            CourseCategory::where('id', $item['id'])->update(['sort' => (int) ($item['sort'] ?? 0)]);
        }

        return response()->json(['message' => 'Save Success'], 200);
    }

    public function delete($id)
    {
        $row = CourseCategory::find($id);
        if ($row && Course::where('category_id', $row->id)->exists()) {
            return response()->json([
                'message' => 'Danh mục còn khóa học, hãy chuyển hoặc xóa khóa học trước.',
            ], 422);
        }
        if ($row) {
            $row->delete();
        }

        return response()->json(['message' => 'Delete Success'], 200);
    }
}
