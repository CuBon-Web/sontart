<?php

namespace App\models\artist;

use Illuminate\Database\Eloquent\Model;

class ArtistType extends Model
{
    protected $table = 'artist_types';

    public function category()
    {
        return $this->hasOne(ArtistCategory::class, 'slug', 'category_slug');
    }

    public function artists()
    {
        return $this->hasMany(Artist::class, 'type_cate', 'slug');
    }

    public function saveType($request)
    {
        $row = $request->id ? ArtistType::find($request->id) : null;
        if (!$row) {
            $row = new ArtistType();
        }
        $row->name = json_encode($request->name, JSON_UNESCAPED_UNICODE);
        $row->description = json_encode($request->description, JSON_UNESCAPED_UNICODE);
        $row->slug = to_slug($request->slug ?: ($request->name[0]['content'] ?? 'nhom'));
        $row->category_slug = $request->category_slug;
        $row->image = $request->image;
        $row->sort = (int) $request->sort;
        $row->status = $request->status;
        $row->save();

        return $row;
    }
}
