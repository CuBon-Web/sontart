<?php

namespace App\models\artist;

use Illuminate\Database\Eloquent\Model;

class ArtDocument extends Model
{
    protected $table = 'art_documents';

    public function cate()
    {
        return $this->hasOne(ArtDocumentCategory::class, 'slug', 'category');
    }

    public function saveDocument($request)
    {
        $row = $request->id ? ArtDocument::find($request->id) : null;
        if (!$row) {
            $row = new ArtDocument();
        }
        $title = $request->title[0]['content'] ?? 'tai-lieu';
        $row->title = json_encode($request->title, JSON_UNESCAPED_UNICODE);
        $row->slug = to_slug($request->slug ?: $title);
        $row->category = $request->category;
        $row->excerpt = json_encode($request->excerpt, JSON_UNESCAPED_UNICODE);
        $row->content = json_encode($request->content, JSON_UNESCAPED_UNICODE);
        $row->cover = $request->cover;
        $row->file_path = $request->file_path;
        $row->file_name = $request->file_name;
        $row->sort = (int) $request->sort;
        $row->status = $request->status;
        $seo = $request->seo_title;
        $meta = $request->meta_description;
        $row->seo_title = json_encode($this->filledLang($seo) ? $seo : $request->title, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        $row->meta_description = json_encode($this->filledLang($meta) ? $meta : $request->excerpt, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        $row->save();

        return $row;
    }

    private function filledLang($value)
    {
        if (!is_array($value)) {
            return trim((string) $value) !== '';
        }
        foreach ($value as $item) {
            if (trim((string) ($item['content'] ?? '')) !== '') {
                return true;
            }
        }

        return false;
    }
}
