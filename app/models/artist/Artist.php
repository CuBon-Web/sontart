<?php

namespace App\models\artist;

use Illuminate\Database\Eloquent\Model;

class Artist extends Model
{
    protected $table = 'artists';

    public function cate()
    {
        return $this->hasOne(ArtistCategory::class, 'slug', 'category');
    }

    public function typeCate()
    {
        return $this->hasOne(ArtistType::class, 'slug', 'type_cate');
    }

    public function saveArtist($request)
    {
        $row = $request->id ? Artist::find($request->id) : null;
        if (!$row) {
            $row = new Artist();
        }
        $name = $request->name[0]['content'] ?? 'nghe-si';
        $row->name = json_encode($request->name, JSON_UNESCAPED_UNICODE);
        $row->slug = to_slug($request->slug ?: $name);
        $row->portrait = $request->portrait;
        $row->cover = $request->cover;
        $row->category = $request->category;
        $row->type_cate = $request->type_cate;
        $row->country = $this->encodeText($request->country);
        $row->birth_year = $request->birth_year;
        $row->death_year = $request->death_year;
        $row->hometown = json_encode($request->hometown, JSON_UNESCAPED_UNICODE);
        $row->role_title = json_encode($request->role_title, JSON_UNESCAPED_UNICODE);
        $row->excerpt = json_encode($request->excerpt, JSON_UNESCAPED_UNICODE);
        $row->biography = json_encode($request->biography, JSON_UNESCAPED_UNICODE);
        $row->techniques = json_encode($request->techniques, JSON_UNESCAPED_UNICODE);
        $row->works = json_encode($request->works ?: [], JSON_UNESCAPED_UNICODE);
        $row->exhibitions = json_encode($request->exhibitions ?: [], JSON_UNESCAPED_UNICODE);
        $row->awards = json_encode($request->awards ?: [], JSON_UNESCAPED_UNICODE);
        $row->quote = json_encode($request->quote, JSON_UNESCAPED_UNICODE);
        $row->seo_title = $this->encodeText($this->hasText($request->seo_title) ? $request->seo_title : $request->name);
        $row->meta_description = $this->encodeText($this->hasText($request->meta_description) ? $request->meta_description : $request->excerpt);
        $row->featured = (int) $request->featured;
        $row->status = $request->status;
        $row->save();

        return $row;
    }

    private function encodeText($value)
    {
        if (is_array($value)) {
            return json_encode(array_values($value), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        }

        return $value;
    }

    private function hasText($value)
    {
        if (is_array($value)) {
            foreach ($value as $item) {
                if (trim((string) ($item['content'] ?? '')) !== '') {
                    return true;
                }
            }
            return false;
        }

        return trim((string) $value) !== '';
    }
}
