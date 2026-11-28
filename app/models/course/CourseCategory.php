<?php

namespace App\models\course;

use Illuminate\Database\Eloquent\Model;

class CourseCategory extends Model
{
    protected $table = 'course_categories';

    public function courses()
    {
        return $this->hasMany(Course::class, 'category_id')->orderBy('sort')->orderBy('id');
    }

    public function saveCategory($request)
    {
        $row = $request->id ? CourseCategory::find($request->id) : null;
        if (!$row) {
            $row = new CourseCategory();
        }
        $isNew = !$row->exists;
        $name = is_array($request->name) ? ($request->name[0]['content'] ?? 'danh-muc') : 'danh-muc';
        $row->name = $this->encodeLang($request->name);
        $row->slug = $this->uniqueSlug($request->slug ?: $name, $row->id);
        $row->description = $this->encodeLang($request->description);
        $row->image = $request->image ?: '';
        if ($isNew && !(int) $request->sort) {
            $row->sort = (int) CourseCategory::max('sort') + 1;
        } else {
            $row->sort = (int) $request->sort;
        }
        $row->status = $request->status === null ? 1 : $request->status;
        $row->save();

        return $row;
    }

    private function uniqueSlug($source, $ignoreId)
    {
        $base = to_slug($source) ?: 'danh-muc';
        $slug = $base;
        $i = 2;
        while (CourseCategory::where('slug', $slug)->when($ignoreId, function ($query) use ($ignoreId) {
            $query->where('id', '!=', $ignoreId);
        })->exists()) {
            $slug = $base . '-' . $i;
            $i++;
        }

        return $slug;
    }

    private function encodeLang($value)
    {
        if (is_array($value)) {
            return json_encode($value, JSON_UNESCAPED_UNICODE);
        }

        return $value;
    }
}
