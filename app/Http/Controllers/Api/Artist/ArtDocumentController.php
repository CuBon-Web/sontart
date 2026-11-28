<?php

namespace App\Http\Controllers\Api\Artist;

use App\Http\Controllers\Controller;
use App\models\artist\ArtDocument;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ArtDocumentController extends Controller
{
    public function save(Request $request, ArtDocument $document)
    {
        $existing = $request->id ? ArtDocument::find($request->id) : null;
        if ($existing && $existing->file_path && $existing->file_path !== $request->file_path) {
            $this->deleteStoredFile($existing->file_path);
        }
        $data = $document->saveDocument($request);

        return response()->json(['message' => 'Save Success', 'data' => $data], 200);
    }

    public function list(Request $request)
    {
        $query = ArtDocument::with('cate')->orderBy('sort')->orderBy('id', 'DESC');
        if ($request->keyword) {
            $query->where('title', 'LIKE', '%' . $request->keyword . '%');
        }

        return response()->json([
            'data' => $query->get(['id', 'title', 'slug', 'category', 'file_name', 'status', 'sort', 'cover']),
            'message' => 'success',
        ]);
    }

    public function edit($id)
    {
        return response()->json([
            'message' => 'success',
            'data' => ArtDocument::find($id),
        ], 200);
    }

    public function delete($id)
    {
        $row = ArtDocument::find($id);
        if ($row) {
            $this->deleteStoredFile($row->file_path);
            $row->delete();
        }

        return response()->json(['message' => 'Delete Success'], 200);
    }

    public function upload(Request $request)
    {
        $request->validate([
            'file' => 'required|file|max:20480|mimes:pdf,doc,docx,ppt,pptx,xls,xlsx,zip,txt',
        ]);
        $upload = $request->file('file');
        $ext = strtolower($upload->getClientOriginalExtension());
        $allowed = ['pdf', 'doc', 'docx', 'ppt', 'pptx', 'xls', 'xlsx', 'zip', 'txt'];
        if (!in_array($ext, $allowed, true)) {
            return response()->json(['message' => 'Định dạng tệp không được phép'], 422);
        }
        $dir = storage_path('app/art-documents');
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
        $stored = Str::random(24) . '.' . $ext;
        $upload->move($dir, $stored);
        $original = basename(str_replace('\\', '/', $upload->getClientOriginalName()));

        return response()->json([
            'message' => 'success',
            'path' => 'art-documents/' . $stored,
            'name' => $original ?: $stored,
        ], 200);
    }

    private function deleteStoredFile($path)
    {
        if (!$path || strpos($path, 'art-documents/') !== 0) {
            return;
        }
        $full = storage_path('app/' . $path);
        if (is_file($full)) {
            @unlink($full);
        }
    }
}
