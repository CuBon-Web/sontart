<?php

namespace App\models\course;

use Illuminate\Database\Eloquent\Model;

class CourseChapter extends Model
{
    protected $table = 'course_chapters';

    public function lessons()
    {
        return $this->hasMany(CourseLesson::class, 'chapter_id')->orderBy('sort')->orderBy('id');
    }

    public function course()
    {
        return $this->belongsTo(Course::class, 'course_id');
    }
}
