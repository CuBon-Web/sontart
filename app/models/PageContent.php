<?php

namespace App\models;

use Illuminate\Database\Eloquent\Model;
use App\models\language\Language;

class PageContent extends Model
{
    protected $table = "page_contents";
    public function rule()
    {
        
    }
    public static function forSlug($slug, $locale = null)
    {
        $anchor = static::where('slug', $slug)->where('status', 1)->first();
        if (!$anchor) {
            return null;
        }
        return static::pick(static::where('quiz_id', $anchor->quiz_id)->where('status', 1)->get(), $locale);
    }

    public static function pick($rows, $locale = null)
    {
        $locale = $locale ?: (session('locale') ?: 'vi');
        $rows = collect($rows);
        $match = $rows->first(function ($row) use ($locale) {
            return static::sameLanguage($row->language, $locale) && static::hasText($row);
        });
        if ($match) {
            return $match;
        }
        return $rows->first(function ($row) {
            return $row->language === 'vi' && static::hasText($row);
        }) ?: $rows->first();
    }

    public function savePageContent($request)
    {
        if (is_array($request->title)) {
            return $this->saveLanguages($request);
        }
        $quiz_id = $request->quiz_id;
        $language = $request->language;
        $nextId = PageContent::max('id') + 1;
        if($quiz_id != "" && $language != ""){
            $query = PageContent::where([
                'quiz_id' => $quiz_id,
                'language'=> $language
             ])->first();
            if ($query) {
                $query->title = $request->title;
                $query->content = $request->content;
                $query->status = $request->status;
                $query->type = $request->type;
                $query->image = json_encode($request->image);
                $query->description = $request->description;
                $query->save();
            }else{
                $query = new PageContent();
                $query->quiz_id = $quiz_id;
                $query->language = $language;
                $query->title = $request->title;
                $query->content = $request->content;
                $query->status = $request->status;
                $query->type = $request->type;
                $query->image = json_encode($request->image);
                $query->slug = to_slug($request->title);
                $query->description = $request->description;
                $query->save();
            }
            
        }else{
            $listLanguage = Language::get()->toArray();
            foreach ($listLanguage as $item) {
                $query = new PageContent();
                $query->quiz_id = $nextId;
                $query->language = $item['code'];
                $query->title = $request->title;
                $query->content = $request->content;
                $query->status = $request->status;
                $query->type = $request->type;
                $query->image = json_encode($request->image);
                $query->slug = to_slug($request->title);
                $query->description = $request->description;
                $query->save();
            }
        }
        return $query;
        
    }

    private function saveLanguages($request)
    {
        $titles = $this->langRows($request->title);
        $contents = $this->langRows($request->content);
        $descriptions = $this->langRows($request->description);
        $viTitle = $this->textOf($titles, 'vi');
        $slug = to_slug($viTitle !== '' ? $viTitle : 'trang-noi-dung');
        $quizId = $request->quiz_id ?: ((int) PageContent::max('id') + 1);
        $existing = PageContent::where('quiz_id', $quizId)->get();
        $sharedSlug = optional($existing->firstWhere('language', 'vi'))->slug ?: $slug;
        $image = json_encode($request->image ?: []);
        $codes = Language::where('status', 1)->orderBy('priority')->pluck('code');
        if ($codes->isEmpty()) {
            $codes = collect(['vi', 'en-US']);
        }
        $saved = null;
        foreach ($codes as $code) {
            $row = $existing->first(function ($item) use ($code) {
                return static::sameLanguage($item->language, $code);
            });
            if (!$row) {
                $row = new PageContent();
                $row->quiz_id = $quizId;
                $row->language = $code;
                $row->slug = $sharedSlug;
            }
            $row->title = $this->textOf($titles, $code);
            $row->content = $this->textOf($contents, $code);
            $row->description = $this->textOf($descriptions, $code);
            $row->status = $request->status;
            $row->type = $request->type;
            $row->image = $image;
            if (!$row->slug) {
                $row->slug = $sharedSlug;
            }
            $row->save();
            $saved = $row;
        }
        return $saved;
    }

    private function langRows($value)
    {
        return is_array($value) ? array_values($value) : [];
    }

    private function textOf(array $rows, $code)
    {
        foreach ($rows as $row) {
            if (static::sameLanguage($row['lang_code'] ?? '', $code)) {
                return (string) ($row['content'] ?? '');
            }
        }
        return '';
    }

    private static function sameLanguage($stored, $wanted)
    {
        $stored = (string) $stored;
        $wanted = (string) $wanted;
        if ($stored === $wanted) {
            return true;
        }
        return strncmp($stored, 'en', 2) === 0 && strncmp($wanted, 'en', 2) === 0;
    }

    private static function hasText($row)
    {
        foreach (['title', 'description', 'content'] as $field) {
            if (trim(strip_tags((string) $row->{$field})) !== '') {
                return true;
            }
        }
        return false;
    }
}
