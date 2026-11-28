<?php

namespace App\models\event;

use Illuminate\Database\Eloquent\Model;
use App\models\language\Language;
use Auth;
use App\models\event\EventCategory;
use App\models\event\EventTypeCate;

class Event extends Model
{
    protected $table = "events";

    private function normalizeTags($tags): array
    {
        if (is_string($tags)) {
            $decoded = json_decode($tags, true);
            if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                $tags = $decoded;
            } else {
                $tags = preg_split('/[,|]/', $tags);
            }
        }

        if (!is_array($tags)) {
            $tags = [];
        }

        return collect($tags)
            ->map(function ($tag) {
                return trim((string) $tag);
            })
            ->filter(function ($tag) {
                return $tag !== '';
            })
            ->unique(function ($tag) {
                return mb_strtolower($tag, 'UTF-8');
            })
            ->take(20)
            ->values()
            ->all();
    }
    public function cate()
    {
        return $this->hasOne(EventCategory::class,'slug','category');
    }
    public function typeCate()
    {
        return $this->hasOne(EventTypeCate::class,'slug','type_cate');
    }
    public function saveEvent($request)
    {
    	$id = $request->id;
        $seoTitle = $this->storeLang($request->seo_title);
        $metaDescription = $this->storeLang($request->meta_description);
        $focusKeyword = $request->focus_keyword ?: null;
        $slug = $request->slug ?: to_slug($request->title[0]['content'] ?? '');
        $tags = $this->normalizeTags($request->tags ?? []);
        $encodedTags = !empty($tags) ? json_encode($tags, JSON_UNESCAPED_UNICODE) : null;
        if($id != ""){
            $query = Event::where([
                'id' => $id
             ])->first();
            if ($query) {
                $file= $query->image;
                // $filename = public_path().$file;
                // if(file_exists( public_path().$file ) ){
                //     \File::delete($filename);
                // }
                $query->title = json_encode($request->title);
                $query->content = json_encode($request->content);
                $query->description = json_encode($request->description);
                $query->category = $request->category;
                $query->type_cate = $request->type_cate;
                $query->cate_product = $request->cate_product;
                $query->status = $request->status;
                $query->type_news = $request->type_news;
                $query->home_status = $request->home_status;
                $query->image = $request->image;
                $query->slug = $slug;
                $query->seo_title = $seoTitle;
                $query->meta_description = $metaDescription;
                $query->focus_keyword = $focusKeyword;
                $query->tags = $encodedTags;
                $query->author = Auth::user()->name;
                $query->save();
            }else{
                $query = new Event();
                $query->title = json_encode($request->title);
                $query->content = json_encode($request->content);
                $query->description = json_encode($request->description);
                $query->image = $request->image;
                $query->category = $request->category;
                $query->type_cate = $request->type_cate;
                $query->cate_product = $request->cate_product;
                $query->status = $request->status;
                $query->type_news = $request->type_news;
                $query->home_status = $request->home_status;
                $query->slug = $slug;
                $query->seo_title = $seoTitle;
                $query->meta_description = $metaDescription;
                $query->focus_keyword = $focusKeyword;
                $query->tags = $encodedTags;
                $query->author = Auth::user()->name;
                $query->save();
            }
            
        }else{
                $query = new Event();
                $query->title = json_encode($request->title);
                $query->content = json_encode($request->content);
                $query->description = json_encode($request->description);
                $query->image = $request->image;
                $query->category = $request->category;
                $query->type_cate = $request->type_cate;
                $query->type_news = $request->type_news;
                $query->cate_product = $request->cate_product;
                $query->status = $request->status;
                $query->home_status = $request->home_status;
                $query->slug = $slug;
                $query->seo_title = $seoTitle;
                $query->meta_description = $metaDescription;
                $query->focus_keyword = $focusKeyword;
                $query->tags = $encodedTags;
                $query->author = Auth::user()->name;
                $query->save();
            
        }
        return $query;
    }
    public function deleteEvent($quiz_id)
    {
        $query = Event::where('quiz_id',$quiz_id)->get();
        foreach($query as $item){
            $data = Event::find($item->id);
            $file= $data->image;
            $filename = public_path().$file;
            if(file_exists( public_path().$file ) ){
                \File::delete($filename);
            }
            $data->delete();
        }
        
    }

    private function storeLang($value)
    {
        if (is_array($value)) {
            return json_encode(array_values($value), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        }

        return $value;
    }
}
