<?php

namespace App\models\course;

use App\Services\CloudflareStreamService;
use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    protected $table = 'courses';

    public function category()
    {
        return $this->belongsTo(CourseCategory::class, 'category_id');
    }

    public function chapters()
    {
        return $this->hasMany(CourseChapter::class, 'course_id')->orderBy('sort')->orderBy('id');
    }

    public function lessons()
    {
        return $this->hasMany(CourseLesson::class, 'course_id')->orderBy('sort')->orderBy('id');
    }

    public function saveCourse($request)
    {
        $row = $request->id ? Course::find($request->id) : null;
        if (!$row) {
            $row = new Course();
        }
        $isNew = !$row->exists;
        $name = is_array($request->name) ? ($request->name[0]['content'] ?? 'khoa-hoc') : 'khoa-hoc';
        $row->category_id = $request->category_id ?: null;
        $row->name = $this->encodeLang($request->name);
        $row->slug = $this->uniqueSlug($request->slug ?: $name, $row->id);
        $row->summary = $this->encodeLang($request->summary);
        $row->content = $this->encodeLang($request->content);
        $row->image = $request->image ?: '';
        $row->price = $request->price !== null ? $request->price : 0;
        $row->sale_price = $request->sale_price === '' || $request->sale_price === null ? null : $request->sale_price;
        $row->is_free = (int) $request->is_free === 1 ? 1 : 0;
        if ($request->exists('seo_title')) {
            $row->seo_title = $request->seo_title;
        }
        if ($request->exists('meta_description')) {
            $row->meta_description = $request->meta_description;
        }
        if ($isNew && !(int) $request->sort) {
            $row->sort = (int) Course::max('sort') + 1;
        } else {
            $row->sort = (int) $request->sort;
        }
        $row->status = $request->status === null ? 1 : $request->status;
        $row->save();

        if ($request->exists('chapters')) {
            $this->syncChapters($row, is_array($request->chapters) ? $request->chapters : []);
        }

        return $row->load('chapters.lessons');
    }

    public function deleteCourse()
    {
        $uids = CourseLesson::where('course_id', $this->id)->pluck('stream_uid');
        $this->deleteStreamVideos($uids);
        CourseLessonProgress::where('course_id', $this->id)->delete();
        CourseEnrollment::where('course_id', $this->id)->delete();
        CourseOrder::where('course_id', $this->id)->delete();
        CourseLesson::where('course_id', $this->id)->delete();
        CourseChapter::where('course_id', $this->id)->delete();
        $this->delete();
    }

    private function syncChapters(Course $course, array $chapters)
    {
        $previousUids = CourseLesson::where('course_id', $course->id)->pluck('stream_uid')->all();
        $keptChapterIds = [];
        $keptLessonIds = [];
        $keptUids = [];

        foreach (array_values($chapters) as $chapterIndex => $chapter) {
            if (!is_array($chapter)) {
                continue;
            }
            $chapterRow = null;
            if (!empty($chapter['id'])) {
                $chapterRow = CourseChapter::where('id', $chapter['id'])->where('course_id', $course->id)->first();
            }
            if (!$chapterRow) {
                $chapterRow = new CourseChapter();
                $chapterRow->course_id = $course->id;
            }
            $chapterRow->name = $this->encodeLang($chapter['name'] ?? '');
            $chapterRow->sort = $chapterIndex + 1;
            $chapterRow->status = array_key_exists('status', $chapter) ? $chapter['status'] : 1;
            $chapterRow->save();
            $keptChapterIds[] = $chapterRow->id;

            $lessons = is_array($chapter['lessons'] ?? null) ? $chapter['lessons'] : [];
            foreach (array_values($lessons) as $lessonIndex => $lesson) {
                if (!is_array($lesson)) {
                    continue;
                }
                $lessonRow = null;
                if (!empty($lesson['id'])) {
                    $lessonRow = CourseLesson::where('id', $lesson['id'])->where('course_id', $course->id)->first();
                }
                if (!$lessonRow) {
                    $lessonRow = new CourseLesson();
                    $lessonRow->course_id = $course->id;
                }
                $lessonRow->chapter_id = $chapterRow->id;
                $lessonRow->name = $this->encodeLang($lesson['name'] ?? '');
                $lessonRow->description = $this->encodeLang($lesson['description'] ?? '');
                $lessonRow->stream_uid = trim((string) ($lesson['stream_uid'] ?? ''));
                $lessonRow->duration_seconds = (int) ($lesson['duration_seconds'] ?? 0);
                $lessonRow->thumbnail = $lesson['thumbnail'] ?? '';
                $lessonRow->is_preview = empty($lesson['is_preview']) ? 0 : 1;
                $lessonRow->sort = $lessonIndex + 1;
                $lessonRow->status = array_key_exists('status', $lesson) ? $lesson['status'] : 1;
                $lessonRow->save();
                $keptLessonIds[] = $lessonRow->id;
                if ($lessonRow->stream_uid !== '') {
                    $keptUids[] = $lessonRow->stream_uid;
                }
            }
        }

        $dropUids = [];
        foreach ($previousUids as $uid) {
            if ($uid && !in_array($uid, $keptUids, true)) {
                $dropUids[] = $uid;
            }
        }
        $this->deleteStreamVideos($dropUids);
        $progress = CourseLessonProgress::where('course_id', $course->id);
        if ($keptLessonIds) {
            $progress->whereNotIn('lesson_id', $keptLessonIds);
        }
        $progress->delete();
        CourseLesson::where('course_id', $course->id)
            ->when($keptLessonIds, function ($query) use ($keptLessonIds) {
                $query->whereNotIn('id', $keptLessonIds);
            })
            ->delete();
        CourseChapter::where('course_id', $course->id)
            ->when($keptChapterIds, function ($query) use ($keptChapterIds) {
                $query->whereNotIn('id', $keptChapterIds);
            })
            ->delete();
    }

    private function deleteStreamVideos($uids)
    {
        $service = new CloudflareStreamService();
        foreach ($uids as $uid) {
            if ($uid) {
                $service->delete($uid);
            }
        }
    }

    private function uniqueSlug($source, $ignoreId)
    {
        $base = to_slug($source) ?: 'khoa-hoc';
        $slug = $base;
        $i = 2;
        while (Course::where('slug', $slug)->when($ignoreId, function ($query) use ($ignoreId) {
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
