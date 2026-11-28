<?php

namespace App\models\artist;

use Illuminate\Database\Eloquent\Model;

class ArtDocumentCategory extends Model
{
    protected $table = 'art_document_categories';

    public function documents()
    {
        return $this->hasMany(ArtDocument::class, 'category', 'slug');
    }

    public function saveCategory($request)
    {
        $row = $request->id ? ArtDocumentCategory::find($request->id) : null;
        if (!$row) {
            $row = new ArtDocumentCategory();
        }
        $row->name = json_encode($request->name, JSON_UNESCAPED_UNICODE);
        $row->description = json_encode($request->description, JSON_UNESCAPED_UNICODE);
        $row->slug = to_slug($request->slug ?: ($request->name[0]['content'] ?? 'danh-muc'));
        $row->sort = (int) $request->sort;
        $row->status = $request->status;
        $row->save();

        return $row;
    }
}
