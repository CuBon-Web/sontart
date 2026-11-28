<?php

namespace App\models\collection;

use Illuminate\Database\Eloquent\Model;

class Collection extends Model
{
    protected $table = 'collections';

    public function images()
    {
        return $this->hasMany(CollectionImage::class, 'collection_id')->orderBy('sort')->orderBy('id');
    }

    public function saveCollection($request)
    {
        $row = $request->id ? Collection::find($request->id) : null;
        if (!$row) {
            $row = new Collection();
        }
        $isNew = !$row->exists;
        $name = is_array($request->name) ? ($request->name[0]['content'] ?? 'bo-suu-tap') : 'bo-suu-tap';
        $row->name = $this->encodeLang($request->name);
        $row->slug = to_slug($request->slug ?: $name);
        $row->layout = $request->layout ?: ($row->layout ?: 'intro_gallery');
        $row->text_primary = $this->encodeLang($request->text_primary);
        if ($request->exists('text_secondary')) {
            $row->text_secondary = $this->encodeLang($request->text_secondary);
        }
        if ($request->exists('more_label')) {
            $row->more_label = $this->encodeLang($request->more_label);
        }
        if ($request->exists('more_url')) {
            $row->more_url = $request->more_url;
        }
        if ($request->exists('content')) {
            $row->content = $this->encodeLang($request->content);
        }
        if ($request->exists('caption_primary')) {
            $row->caption_primary = $this->encodeLang($request->caption_primary);
        }
        if ($request->exists('caption_secondary')) {
            $row->caption_secondary = $this->encodeLang($request->caption_secondary);
        }
        if ($request->exists('seo_title')) {
            $row->seo_title = $request->seo_title;
        }
        if ($request->exists('meta_description')) {
            $row->meta_description = $request->meta_description;
        }
        if ($isNew && !(int) $request->sort) {
            $row->sort = (int) Collection::max('sort') + 1;
        } else {
            $row->sort = (int) $request->sort;
        }
        $row->status = $request->status === null ? 1 : $request->status;
        $row->save();

        CollectionImage::where('collection_id', $row->id)->delete();
        $images = is_array($request->images) ? $request->images : [];
        foreach (array_values($images) as $index => $image) {
            if (!is_array($image)) {
                continue;
            }
            $item = new CollectionImage();
            $item->collection_id = $row->id;
            $item->slot = $image['slot'] ?? '';
            $item->image = $image['image'] ?? '';
            $item->caption = $image['caption'] ?? '';
            $item->link_url = $image['link_url'] ?? '';
            $item->sort = $index + 1;
            $item->save();
        }

        return $row->load('images');
    }

    private function encodeLang($value)
    {
        if (is_array($value)) {
            return json_encode($value, JSON_UNESCAPED_UNICODE);
        }

        return $value;
    }
}
