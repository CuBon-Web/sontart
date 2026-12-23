<?php

namespace App\models\artist;

use Illuminate\Database\Eloquent\Model;

class ArtistPost extends Model
{
    protected $table = 'artist_posts';

    public function artist()
    {
        return $this->belongsTo(Artist::class, 'artist_id');
    }

    public function savePost($request)
    {
        $row = $request->id ? ArtistPost::find($request->id) : null;
        if (!$row) {
            $row = new ArtistPost();
        }
        $title = $request->title[0]['content'] ?? 'bai-viet';
        $row->artist_id = (int) $request->artist_id;
        $row->title = json_encode($request->title, JSON_UNESCAPED_UNICODE);
        $row->slug = $this->uniqueSlug(to_slug($request->slug ?: $title), $row->id);
        $row->excerpt = json_encode($request->excerpt, JSON_UNESCAPED_UNICODE);
        $row->content = json_encode($request->content, JSON_UNESCAPED_UNICODE);
        $row->image = $request->image;
        $row->sort = (int) $request->sort;
        $row->status = $request->status;
        $seo = $request->seo_title;
        $meta = $request->meta_description;
        $row->seo_title = json_encode($this->filledLang($seo) ? $seo : $request->title, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        $row->meta_description = json_encode($this->filledLang($meta) ? $meta : $request->excerpt, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        $row->save();

        return $row;
    }

    private function uniqueSlug($slug, $ignoreId = null)
    {
        $base = $slug ?: 'bai-viet';
        $candidate = $base;
        $index = 1;
        while (true) {
            $query = ArtistPost::where('slug', $candidate);
            if ($ignoreId) {
                $query->where('id', '!=', $ignoreId);
            }
            if (!$query->exists()) {
                return $candidate;
            }
            $candidate = $base . '-' . $index;
            $index++;
        }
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
