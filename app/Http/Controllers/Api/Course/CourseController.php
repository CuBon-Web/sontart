<?php

namespace App\Http\Controllers\Api\Course;

use App\Http\Controllers\Controller;
use App\models\course\Course;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function create(Request $request, Course $course)
    {
        $data = $course->saveCourse($request);

        return response()->json(['message' => 'Save Success', 'data' => $data], 200);
    }

    public function list(Request $request)
    {
        $query = Course::with('category')->withCount(['chapters', 'lessons'])->orderBy('sort')->orderBy('id');
        if ($request->keyword) {
            $query->where('name', 'LIKE', '%' . $request->keyword . '%');
        }
        if ($request->category_id) {
            $query->where('category_id', $request->category_id);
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
            'data' => Course::with('category', 'chapters.lessons')->find($id),
        ], 200);
    }

    public function reorder(Request $request)
    {
        $items = is_array($request->items) ? $request->items : [];
        foreach ($items as $item) {
            if (!is_array($item) || empty($item['id'])) {
                continue;
            }
            Course::where('id', $item['id'])->update(['sort' => (int) ($item['sort'] ?? 0)]);
        }

        return response()->json(['message' => 'Save Success'], 200);
    }

    public function delete($id)
    {
        $row = Course::find($id);
        if ($row) {
            $row->deleteCourse();
        }

        return response()->json(['message' => 'Delete Success'], 200);
    }
}
