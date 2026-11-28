<?php

namespace App\models\artist;

use Illuminate\Database\Eloquent\Model;

class ArtistCategory extends Model
{
    protected $table = 'artist_categories';

    public function types()
    {
        return $this->hasMany(ArtistType::class, 'category_slug', 'slug');
    }

    public function artists()
    {
        return $this->hasMany(Artist::class, 'category', 'slug');
    }

    public function saveCategory($request)
    {
        $row = $request->id ? ArtistCategory::find($request->id) : null;
        if (!$row) {
            $row = new ArtistCategory();
        }
        $row->name = json_encode($request->name, JSON_UNESCAPED_UNICODE);
        $row->description = json_encode($request->description, JSON_UNESCAPED_UNICODE);
        $row->caption = json_encode($request->caption, JSON_UNESCAPED_UNICODE);
        $row->slug = to_slug($request->slug ?: ($request->name[0]['content'] ?? 'danh-muc'));
        $row->image = $request->image;
        $row->sort = (int) $request->sort;
        $row->status = $request->status;
        $row->save();

        return $row;
    }
}
