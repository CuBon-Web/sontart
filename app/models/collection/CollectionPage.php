<?php

namespace App\models\collection;

use Illuminate\Database\Eloquent\Model;

class CollectionPage extends Model
{
    protected $table = 'collection_pages';

    public function slides()
    {
        return $this->hasMany(CollectionSlide::class, 'page_id')->orderBy('sort')->orderBy('id');
    }

    public function savePage($request)
    {
        $row = CollectionPage::query()->orderBy('id')->first();
        if (!$row) {
            $row = new CollectionPage();
        }
        $row->label = $this->encodeLang($request->label);
        $row->title = $this->encodeLang($request->title);
        $row->note = $this->encodeLang($request->note);
        $row->status = $request->status === null ? 1 : $request->status;
        $row->save();

        CollectionSlide::where('page_id', $row->id)->delete();
        $slides = is_array($request->slides) ? $request->slides : [];
        foreach (array_values($slides) as $index => $slide) {
            $image = is_array($slide) ? ($slide['image'] ?? '') : '';
            $item = new CollectionSlide();
            $item->page_id = $row->id;
            $item->image = $image;
            $item->sort = $index + 1;
            $item->status = 1;
            $item->save();
        }

        return $row->load('slides');
    }

    private function encodeLang($value)
    {
        if (is_array($value)) {
            return json_encode($value, JSON_UNESCAPED_UNICODE);
        }

        return $value;
    }
}
