<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\models\course\Course;
use App\models\course\CourseCategory;
use App\models\course\CourseEnrollment;
use App\models\course\CourseLessonProgress;
use App\models\course\CourseOrder;
use Illuminate\Http\Request;
use Auth;

class CourseController extends Controller
{
    public function index(Request $request)
    {
        $categories = CourseCategory::where('status', 1)->orderBy('sort')->orderBy('id')->get();
        $active = $request->danh_muc
            ? $categories->firstWhere('slug', $request->danh_muc)
            : null;

        $query = Course::select('courses.*')
            ->with('category')
            ->withCount([
                'chapters as chapters_count' => function ($chapters) {
                    $chapters->where('status', 1);
                },
                'lessons as lessons_count' => function ($lessons) {
                    $lessons->where('status', 1);
                },
                'lessons as preview_count' => function ($lessons) {
                    $lessons->where('status', 1)->where('is_preview', 1);
                },
            ])
            ->selectSub(function ($sub) {
                $sub->from('course_lessons')
                    ->selectRaw('COALESCE(SUM(duration_seconds), 0)')
                    ->whereColumn('course_lessons.course_id', 'courses.id')
                    ->where('status', 1);
            }, 'duration_total')
            ->where('status', 1)
            ->orderBy('sort')
            ->orderBy('id');
        if ($active) {
            $query->where('category_id', $active->id);
        }

        return view('course.index', [
            'categories' => $categories,
            'active' => $active,
            'courses' => $query->get(),
        ]);
    }

    public function detail($slug)
    {
        $item = Course::with([
            'category',
            'chapters' => function ($query) {
                $query->where('status', 1)->orderBy('sort')->orderBy('id');
            },
            'chapters.lessons' => function ($query) {
                $query->where('status', 1)->orderBy('sort')->orderBy('id');
            },
        ])->where('slug', $slug)->where('status', 1)->first();

        if (!$item) {
            abort(404);
        }

        $others = Course::where('status', 1)
            ->where('id', '!=', $item->id)
            ->orderBy('sort')
            ->orderBy('id')
            ->get();

        return view('course.detail', [
            'item' => $item,
            'others' => $others,
            'owned' => CourseEnrollment::owns(optional(Auth::guard('customer')->user())->id, $item->id),
        ]);
    }

    public function orders()
    {
        $customer = Auth::guard('customer')->user();
        $orders = CourseOrder::with('course')
            ->where('customer_id', $customer->id)
            ->orderBy('id', 'desc')
            ->get();

        return view('course.orders', ['orders' => $orders]);
    }

    public function mine()
    {
        $customer = Auth::guard('customer')->user();
        $enrollments = CourseEnrollment::with([
            'course.category',
            'course.chapters' => function ($query) {
                $query->where('status', 1)->orderBy('sort')->orderBy('id');
            },
            'course.chapters.lessons' => function ($query) {
                $query->where('status', 1)->orderBy('sort')->orderBy('id');
            },
        ])->where('customer_id', $customer->id)
            ->where('status', 1)
            ->orderBy('id', 'desc')
            ->get();

        $courseIds = $enrollments->pluck('course_id')->filter()->unique();
        $progress = $courseIds->isEmpty() ? collect() : CourseLessonProgress::where('customer_id', $customer->id)
            ->whereIn('course_id', $courseIds)
            ->get()
            ->keyBy('lesson_id');

        $summary = ['courses' => 0, 'done' => 0, 'total' => 0, 'learning' => 0];
        foreach ($enrollments as $row) {
            $row->study = $this->studyCard($row, $progress);
            if (!$row->course) {
                continue;
            }
            $summary['courses']++;
            $summary['done'] += $row->study['done'];
            $summary['total'] += $row->study['lessons'];
            if ($row->study['state'] === 'learning') {
                $summary['learning']++;
            }
        }
        $enrollments = $enrollments->sortByDesc(function ($row) {
            $last = $row->study['last_at'];
            return $last ? $last->timestamp : optional($row->created_at)->timestamp;
        })->values();

        return view('course.mine', [
            'enrollments' => $enrollments,
            'summary' => $summary,
        ]);
    }

    private function studyCard($enrollment, $progress)
    {
        $course = $enrollment->course;
        $lessons = [];
        $seconds = 0;
        $chapters = 0;
        if ($course) {
            foreach ($course->chapters as $chapter) {
                $chapters++;
                foreach ($chapter->lessons as $lesson) {
                    $row = $progress->get($lesson->id);
                    $seconds += (int) $lesson->duration_seconds;
                    $lessons[] = [
                        'title' => languageName($lesson->name),
                        'chapter' => languageName($chapter->name),
                        'duration' => (int) $lesson->duration_seconds,
                        'position' => $row ? (int) $row->position_seconds : 0,
                        'completed' => $row ? (int) $row->completed === 1 : false,
                        'updated_at' => $row ? $row->updated_at : null,
                    ];
                }
            }
        }

        $done = 0;
        $remaining = 0;
        $latest = null;
        foreach ($lessons as $lesson) {
            if ($lesson['completed']) {
                $done++;
            } else {
                $remaining += $lesson['duration'];
            }
            if ($lesson['updated_at'] && (!$latest || $lesson['updated_at'] > $latest['updated_at'])) {
                $latest = $lesson;
            }
        }

        $resume = null;
        if ($latest && !$latest['completed']) {
            $resume = $latest;
        } else {
            foreach ($lessons as $lesson) {
                if (!$lesson['completed']) {
                    $resume = $lesson;
                    break;
                }
            }
            if (!$resume) {
                $resume = $latest ?: (isset($lessons[0]) ? $lessons[0] : null);
            }
        }

        $total = count($lessons);
        if ($total > 0 && $done === $total) {
            $state = 'done';
        } elseif ($latest) {
            $state = 'learning';
        } else {
            $state = 'new';
        }

        return [
            'chapters' => $chapters,
            'lessons' => $total,
            'done' => $done,
            'seconds' => $seconds,
            'remaining' => $remaining,
            'percent' => $total ? (int) round($done / $total * 100) : 0,
            'state' => $state,
            'resume' => $resume,
            'last_at' => $latest ? $latest['updated_at'] : null,
        ];
    }
}
