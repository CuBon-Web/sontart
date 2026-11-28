<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\models\course\Course;
use App\Services\CloudflareStreamService;
use App\models\course\CourseEnrollment;
use App\models\course\CourseLesson;
use App\models\course\CourseLessonProgress;
use Auth;
use Illuminate\Http\Request;

class CourseLearnController extends Controller
{
    public function show($slug)
    {
        $course = $this->course($slug);
        $customer = Auth::guard('customer')->user();
        if (!$this->allow($course, $customer)) {
            return redirect()->route('courseDetail', ['slug' => $course->slug])
                ->with('error', 'Bạn cần mua khóa học này trước khi vào học.');
        }

        $course->load([
            'chapters' => function ($query) {
                $query->where('status', 1)->orderBy('sort')->orderBy('id');
            },
            'chapters.lessons' => function ($query) {
                $query->where('status', 1)->orderBy('sort')->orderBy('id');
            },
        ]);

        $saved = CourseLessonProgress::where('customer_id', $customer->id)
            ->where('course_id', $course->id)
            ->get()
            ->keyBy('lesson_id');
        $chapters = [];
        $firstId = 0;
        foreach ($course->chapters as $chapter) {
            $lessons = [];
            foreach ($chapter->lessons as $lesson) {
                if (!$firstId) {
                    $firstId = $lesson->id;
                }
                $row = $saved->get($lesson->id);
                $lessons[] = [
                    'id' => $lesson->id,
                    'chapter' => languageName($chapter->name),
                    'title' => languageName($lesson->name),
                    'description' => trim(languageName($lesson->description)),
                    'has_video' => trim((string) $lesson->stream_uid) !== '',
                    'playback' => '',
                    'duration' => (int) $lesson->duration_seconds,
                    'position' => $row ? (int) $row->position_seconds : 0,
                    'watched' => $row ? (int) $row->duration_seconds : 0,
                    'completed' => $row ? (int) $row->completed === 1 : false,
                ];
            }
            if ($lessons) {
                $chapters[] = [
                    'title' => languageName($chapter->name),
                    'lessons' => $lessons,
                ];
            }
        }

        $lessonIds = [];
        $known = [];
        foreach ($chapters as $chapter) {
            foreach ($chapter['lessons'] as $lesson) {
                $lessonIds[] = (int) $lesson['id'];
                $known[$lesson['id']] = true;
            }
        }
        $currentId = (int) request('bai');
        if (!isset($known[$currentId])) {
            $currentId = $this->resumeLessonId($saved, $lessonIds, $firstId);
        }
        $this->attachPlayback($course, $chapters, $currentId);

        return view('course.learn', [
            'course' => $course,
            'player' => [
                'title' => languageName($course->name),
                'saveUrl' => route('courseProgress', ['slug' => $course->slug]),
                'backUrl' => route('courseDetail', ['slug' => $course->slug]),
                'listUrl' => route('myCourses'),
                'tokenUrl' => route('courseVideoToken', ['slug' => $course->slug]),
                'currentId' => $currentId,
                'chapters' => $chapters,
            ],
        ]);
    }

    public function token($slug, Request $request, CloudflareStreamService $stream)
    {
        $course = $this->course($slug);
        $customer = Auth::guard('customer')->user();
        if (!$this->allow($course, $customer)) {
            return response()->json(['message' => 'Bạn chưa có khóa học này.'], 403);
        }
        $lesson = CourseLesson::where('id', $request->lesson_id)
            ->where('course_id', $course->id)
            ->where('status', 1)
            ->first();
        if (!$lesson || trim((string) $lesson->stream_uid) === '') {
            return response()->json(['message' => 'Bài này chưa có video.'], 404);
        }
        try {
            $token = $stream->playbackToken($lesson->stream_uid);
        } catch (\Throwable $e) {
            return response()->json(['message' => 'Không tạo được liên kết xem video.'], 503);
        }

        return response()->json(['token' => $token]);
    }

    public function progress($slug, Request $request)
    {
        $course = $this->course($slug);
        $customer = Auth::guard('customer')->user();
        if (!$this->allow($course, $customer)) {
            return response()->json(['message' => 'Bạn chưa có khóa học này.'], 403);
        }

        $lesson = CourseLesson::where('id', $request->lesson_id)
            ->where('course_id', $course->id)
            ->where('status', 1)
            ->first();
        if (!$lesson) {
            return response()->json(['message' => 'Không thấy bài học.'], 404);
        }

        $row = CourseLessonProgress::where('customer_id', $customer->id)
            ->where('lesson_id', $lesson->id)
            ->first();
        if (!$row) {
            $row = new CourseLessonProgress();
            $row->customer_id = $customer->id;
            $row->course_id = $course->id;
            $row->lesson_id = $lesson->id;
        }

        $duration = max(0, (int) $request->duration_seconds);
        if ($duration < 1) {
            $duration = (int) $lesson->duration_seconds;
        }
        $position = max(0, (int) $request->position_seconds);
        if ($duration > 0) {
            $position = min($position, $duration);
        }
        $completed = (int) $row->completed === 1;
        if ($request->manual) {
            $completed = (int) $request->completed === 1;
        } elseif (!$completed && $duration >= 20 && $position >= (int) floor($duration * 0.9)) {
            $completed = true;
        }

        $row->position_seconds = $position;
        $row->duration_seconds = $duration;
        $row->completed = $completed ? 1 : 0;
        $row->save();

        $total = CourseLesson::where('course_id', $course->id)->where('status', 1)->count();
        $done = CourseLessonProgress::where('customer_id', $customer->id)
            ->where('course_id', $course->id)
            ->where('completed', 1)
            ->count();

        return response()->json([
            'position' => (int) $row->position_seconds,
            'completed' => (int) $row->completed === 1,
            'done' => $done,
            'total' => $total,
        ]);
    }

    private function resumeLessonId($saved, array $lessonIds, $fallbackId)
    {
        $latest = null;
        foreach ($saved as $row) {
            $lessonId = (int) $row->lesson_id;
            if (!in_array($lessonId, $lessonIds, true)) {
                continue;
            }
            if (!$latest || $row->updated_at > $latest->updated_at || ($row->updated_at == $latest->updated_at && $row->id > $latest->id)) {
                $latest = $row;
            }
        }
        if ($latest && (int) $latest->completed !== 1) {
            return (int) $latest->lesson_id;
        }

        $done = [];
        foreach ($saved as $row) {
            if ((int) $row->completed === 1) {
                $done[(int) $row->lesson_id] = true;
            }
        }
        foreach ($lessonIds as $id) {
            if (!isset($done[$id])) {
                return $id;
            }
        }

        return $latest ? (int) $latest->lesson_id : (int) $fallbackId;
    }

    private function attachPlayback(Course $course, array &$chapters, $currentId)
    {
        $uid = CourseLesson::where('id', $currentId)->where('course_id', $course->id)->value('stream_uid');
        if (!$uid) {
            return;
        }
        try {
            $token = app(CloudflareStreamService::class)->playbackToken($uid);
        } catch (\Throwable $e) {
            return;
        }
        foreach ($chapters as &$chapter) {
            foreach ($chapter['lessons'] as &$lesson) {
                if ((int) $lesson['id'] === (int) $currentId) {
                    $lesson['playback'] = $token;
                }
            }
        }
        unset($chapter, $lesson);
    }

    private function allow(Course $course, $customer)
    {
        if (CourseEnrollment::owns($customer->id, $course->id)) {
            return true;
        }
        if ((int) $course->is_free === 1) {
            CourseEnrollment::enrollFree($customer->id, $course->id);
            return true;
        }

        return false;
    }

    private function course($slug)
    {
        $course = Course::where('slug', $slug)->where('status', 1)->first();
        if (!$course) {
            abort(404);
        }

        return $course;
    }
}
