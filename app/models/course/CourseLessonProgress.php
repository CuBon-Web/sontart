<?php

namespace App\models\course;

use Illuminate\Database\Eloquent\Model;

class CourseLessonProgress extends Model
{
    protected $table = 'course_lesson_progress';

    public function lesson()
    {
        return $this->belongsTo(CourseLesson::class, 'lesson_id');
    }
}
