<?php

namespace App\Http\Controllers\Api\Artist;

use App\Http\Controllers\Controller;
use App\models\artist\Artist;
use App\models\artist\ArtistPost;
use Illuminate\Http\Request;

class ArtistPostController extends Controller
{
    public function save(Request $request, ArtistPost $post)
    {
        if (!(int) $request->artist_id || !Artist::find($request->artist_id)) {
            return response()->json(['message' => 'Chọn nghệ sĩ'], 422);
        }
        $title = $request->title[0]['content'] ?? '';
        if (trim((string) $title) === '') {
            return response()->json(['message' => 'Nhập tiêu đề bài viết'], 422);
        }
        $data = $post->savePost($request);

        return response()->json(['message' => 'Save Success', 'data' => $data], 200);
    }

    public function list(Request $request)
    {
        $query = ArtistPost::with(['artist' => function ($q) {
            $q->select('id', 'name', 'slug');
        }])->orderBy('sort')->orderBy('id', 'DESC');
        if ($request->artist_id) {
            $query->where('artist_id', (int) $request->artist_id);
        }
        if ($request->keyword) {
            $query->where('title', 'LIKE', '%' . $request->keyword . '%');
        }

        return response()->json([
            'data' => $query->get(['id', 'artist_id', 'title', 'slug', 'image', 'status', 'sort', 'created_at']),
            'message' => 'success',
        ]);
    }

    public function edit($id)
    {
        return response()->json([
            'message' => 'success',
            'data' => ArtistPost::find($id),
        ], 200);
    }

    public function delete($id)
    {
        $row = ArtistPost::find($id);
        if ($row) {
            $row->delete();
        }

        return response()->json(['message' => 'Delete Success'], 200);
    }
}
