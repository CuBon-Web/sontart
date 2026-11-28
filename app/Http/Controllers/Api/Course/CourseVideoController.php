<?php

namespace App\Http\Controllers\Api\Course;

use App\Http\Controllers\Controller;
use App\Services\CloudflareStreamService;
use Illuminate\Http\Request;

class CourseVideoController extends Controller
{
    public function directUpload(Request $request, CloudflareStreamService $stream)
    {
        try {
            $data = $stream->createDirectUpload($request->name, $request->max_duration ?: 7200);
        } catch (\RuntimeException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        return response()->json(['message' => 'success', 'data' => $data], 200);
    }

    public function show($uid, CloudflareStreamService $stream)
    {
        try {
            $data = $stream->video($uid);
        } catch (\RuntimeException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        return response()->json(['message' => 'success', 'data' => $data], 200);
    }

    public function delete($uid, CloudflareStreamService $stream)
    {
        $stream->delete($uid);

        return response()->json(['message' => 'Delete Success'], 200);
    }
}
