<?php

namespace App\Http\Controllers\Api\Course;

use App\Customer;
use App\Http\Controllers\Controller;
use App\models\course\Course;
use App\models\course\CourseEnrollment;
use App\models\course\CourseLesson;
use App\models\course\CourseLessonProgress;
use App\models\course\CourseOrder;
use Illuminate\Http\Request;

class CourseOrderController extends Controller
{
    public function list(Request $request)
    {
        $query = CourseOrder::with(['customer', 'course'])->orderBy('id', 'desc');
        if ($request->status !== null && $request->status !== '') {
            $query->where('status', (int) $request->status);
        }
        if ($request->method) {
            $query->where('method', $request->method);
        }
        $keyword = trim((string) $request->keyword);
        if ($keyword !== '') {
            $query->where(function ($row) use ($keyword) {
                $row->where('order_code', 'LIKE', '%' . $keyword . '%')
                    ->orWhere('note', 'LIKE', '%' . $keyword . '%')
                    ->orWhereHas('customer', function ($customer) use ($keyword) {
                        $customer->where('name', 'LIKE', '%' . $keyword . '%')
                            ->orWhere('email', 'LIKE', '%' . $keyword . '%')
                            ->orWhere('phone', 'LIKE', '%' . $keyword . '%');
                    })
                    ->orWhereHas('course', function ($course) use ($keyword) {
                        $course->where('name', 'LIKE', '%' . $keyword . '%');
                    });
            });
        }

        $orders = $query->limit(300)->get();
        $access = [];
        if ($orders->isNotEmpty()) {
            $enrollments = CourseEnrollment::whereIn('customer_id', $orders->pluck('customer_id')->filter()->unique())
                ->whereIn('course_id', $orders->pluck('course_id')->filter()->unique())
                ->get();
            foreach ($enrollments as $enrollment) {
                $access[$enrollment->customer_id . '-' . $enrollment->course_id] = (int) $enrollment->status;
            }
        }
        $data = $orders->map(function ($order) use ($access) {
            $key = $order->customer_id . '-' . $order->course_id;
            $order->access = array_key_exists($key, $access) ? $access[$key] : null;

            return $order;
        });

        return response()->json([
            'message' => 'success',
            'data' => $data,
            'counts' => [
                'all' => CourseOrder::count(),
                'pending' => CourseOrder::where('status', 0)->count(),
                'paid' => CourseOrder::where('status', 1)->count(),
                'cancelled' => CourseOrder::where('status', 2)->count(),
            ],
        ]);
    }

    public function students(Request $request)
    {
        $query = CourseEnrollment::with(['customer', 'course'])->orderBy('id', 'desc');
        if ($request->course_id) {
            $query->where('course_id', $request->course_id);
        }
        if ($request->status !== null && $request->status !== '') {
            $query->where('status', (int) $request->status);
        }
        $keyword = trim((string) $request->keyword);
        if ($keyword !== '') {
            $query->where(function ($row) use ($keyword) {
                $row->whereHas('customer', function ($customer) use ($keyword) {
                    $customer->where('name', 'LIKE', '%' . $keyword . '%')
                        ->orWhere('email', 'LIKE', '%' . $keyword . '%');
                })->orWhereHas('course', function ($course) use ($keyword) {
                    $course->where('name', 'LIKE', '%' . $keyword . '%');
                });
            });
        }
        $rows = $query->limit(300)->get();
        $courseIds = $rows->pluck('course_id')->filter()->unique();
        $customerIds = $rows->pluck('customer_id')->filter()->unique();
        $totals = $courseIds->isEmpty() ? collect() : CourseLesson::whereIn('course_id', $courseIds)
            ->where('status', 1)
            ->selectRaw('course_id, COUNT(*) as total')
            ->groupBy('course_id')
            ->pluck('total', 'course_id');
        $progress = ($courseIds->isEmpty() || $customerIds->isEmpty()) ? collect() : CourseLessonProgress::whereIn('course_id', $courseIds)
            ->whereIn('customer_id', $customerIds)
            ->get();
        $doneMap = [];
        $lastMap = [];
        foreach ($progress as $item) {
            $key = $item->customer_id . '-' . $item->course_id;
            if ((int) $item->completed === 1) {
                $doneMap[$key] = ($doneMap[$key] ?? 0) + 1;
            }
            if (!isset($lastMap[$key]) || $item->updated_at > $lastMap[$key]->updated_at) {
                $lastMap[$key] = $item;
            }
        }
        $lessonNames = CourseLesson::whereIn('id', collect($lastMap)->pluck('lesson_id')->filter()->unique())->pluck('name', 'id');
        $data = $rows->map(function ($row) use ($totals, $doneMap, $lastMap, $lessonNames) {
            $key = $row->customer_id . '-' . $row->course_id;
            $total = (int) ($totals[$row->course_id] ?? 0);
            $done = (int) ($doneMap[$key] ?? 0);
            $last = $lastMap[$key] ?? null;
            return [
                'id' => $row->id,
                'status' => (int) $row->status,
                'source' => $row->source,
                'created_at' => optional($row->created_at)->format('d/m/Y H:i'),
                'customer' => $row->customer ? [
                    'name' => $row->customer->name,
                    'email' => $row->customer->email,
                ] : null,
                'course' => $row->course ? languageName($row->course->name) : 'Khóa đã xóa',
                'done' => $done,
                'total' => $total,
                'percent' => $total ? (int) round($done / $total * 100) : 0,
                'last_lesson' => $last ? languageName($lessonNames[$last->lesson_id] ?? '') : '',
                'last_at' => $last ? optional($last->updated_at)->format('d/m/Y H:i') : '',
            ];
        });

        return response()->json(['message' => 'success', 'data' => $data]);
    }

    public function customers(Request $request)
    {
        $keyword = trim((string) $request->keyword);
        $query = Customer::query()->orderBy('id', 'desc');
        if ($keyword !== '') {
            $query->where(function ($row) use ($keyword) {
                $row->where('name', 'LIKE', '%' . $keyword . '%')
                    ->orWhere('email', 'LIKE', '%' . $keyword . '%')
                    ->orWhere('phone', 'LIKE', '%' . $keyword . '%');
            });
        }

        return response()->json([
            'message' => 'success',
            'data' => $query->limit(20)->get(['id', 'name', 'email', 'phone']),
        ]);
    }

    public function grant(Request $request)
    {
        $customer = Customer::find($request->customer_id);
        $course = Course::find($request->course_id);
        if (!$customer || !$course) {
            return response()->json(['message' => 'Chọn học viên và khóa học.'], 422);
        }
        if (CourseEnrollment::owns($customer->id, $course->id)) {
            return response()->json(['message' => 'Học viên đã có khóa này.'], 422);
        }

        $order = new CourseOrder();
        $order->order_code = CourseOrder::nextCode();
        $order->customer_id = $customer->id;
        $order->course_id = $course->id;
        $order->amount = 0;
        $order->status = 1;
        $order->method = 'manual';
        $order->note = $request->note;
        $order->granted_by = $request->user() ? $request->user()->id : null;
        $order->paid_at = now();
        $order->save();
        CourseOrder::grant($order);

        return response()->json(['message' => 'Đã mở khóa học', 'data' => $order->load('customer', 'course')], 200);
    }

    public function confirm(Request $request)
    {
        $order = CourseOrder::find($request->id);
        if (!$order) {
            return response()->json(['message' => 'Không thấy đơn.'], 404);
        }
        if ((int) $order->status === 2) {
            return response()->json(['message' => 'Đơn đã hủy, không thể xác nhận.'], 422);
        }
        if ((int) $order->status === 0) {
            $order->status = 1;
            $order->paid_at = now();
            $order->save();
        }
        CourseOrder::grant($order);

        return response()->json(['message' => 'Đã xác nhận thanh toán và mở khóa.']);
    }

    public function cancel(Request $request)
    {
        $order = CourseOrder::find($request->id);
        if (!$order) {
            return response()->json(['message' => 'Không thấy đơn.'], 404);
        }
        if ((int) $order->status !== 0) {
            return response()->json(['message' => 'Chỉ hủy được đơn đang chờ thanh toán.'], 422);
        }
        $order->status = 2;
        $order->save();

        return response()->json(['message' => 'Đã hủy đơn.']);
    }

    public function access(Request $request)
    {
        $order = CourseOrder::find($request->id);
        if (!$order || (int) $order->status !== 1) {
            return response()->json(['message' => 'Chỉ đổi quyền học của đơn đã thanh toán.'], 422);
        }
        if ((int) $request->open === 1) {
            CourseOrder::grant($order);

            return response()->json(['message' => 'Đã mở lại khóa học.']);
        }

        $enrollment = CourseEnrollment::where('customer_id', $order->customer_id)
            ->where('course_id', $order->course_id)
            ->first();
        if ($enrollment) {
            $enrollment->status = 0;
            $enrollment->save();
        }

        return response()->json(['message' => 'Đã thu hồi quyền học.']);
    }
}
