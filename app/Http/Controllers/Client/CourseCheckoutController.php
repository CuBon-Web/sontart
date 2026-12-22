<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\models\course\Course;
use App\models\course\CourseEnrollment;
use App\models\course\CourseOrder;
use App\Services\PayosService;
use Auth;
use Illuminate\Http\Request;

class CourseCheckoutController extends Controller
{
    public function show($slug, Request $request, PayosService $payos)
    {
        return $this->pay($slug, $request, $payos);
    }

    public function pay($slug, Request $request, PayosService $payos)
    {
        $course = $this->course($slug);
        $customer = Auth::guard('customer')->user();
        if (!$customer) {
            return redirect()->guest(route('login'));
        }
        if ((int) $course->is_free === 1 || CourseEnrollment::owns($customer->id, $course->id)) {
            return redirect()->route('courseLearn', ['slug' => $course->slug]);
        }

        $amount = $this->amount($course);
        if ($amount === 0) {
            $order = $this->makeOrder($customer, $course, 0, 'online');
            $order->status = 1;
            $order->paid_at = now();
            $order->save();
            CourseOrder::grant($order);

            return redirect()->route('courseDetail', ['slug' => $course->slug])->with('success', 'Đã mở khóa học.');
        }

        try {
            $order = $this->makeOrder($customer, $course, $amount, 'online');
            try {
                $url = $this->checkoutUrl($payos, $order, $amount, $customer);
            } catch (\RuntimeException $e) {
                if ($e->getMessage() !== 'PAYOS_ORDER_STALE') {
                    throw $e;
                }
                $order->status = 2;
                $order->save();
                $order = $this->makeOrder($customer, $course, $amount, 'online', true);
                $url = $this->checkoutUrl($payos, $order, $amount, $customer);
            }
        } catch (\Throwable $e) {
            $message = $e->getMessage() === 'PAYOS_ORDER_STALE' ? 'Không tạo được link thanh toán.' : $e->getMessage();

            return redirect()->route('courseDetail', ['slug' => $course->slug])->with('error', $message);
        }

        return redirect()->away($url);
    }

    public function returnPay(Request $request, PayosService $payos)
    {
        $code = (int) $request->get('orderCode', 0);
        $payment = $code ? $payos->payment($code) : null;
        if ($payment && $payment['status'] === 'PAID') {
            $order = CourseOrder::fulfill($code, $payment['amount']);
            if ($order && $order->course) {
                return redirect()->route('courseDetail', ['slug' => $order->course->slug])->with('success', 'Thanh toán thành công. Khóa học đã mở.');
            }
            return redirect()->route('courseIndex')->with('error', 'Đã nhận thanh toán nhưng số tiền không khớp đơn khóa học.');
        }

        return redirect()->route('courseIndex')->with('error', 'Thanh toán chưa hoàn tất.');
    }

    public function cancelPay(Request $request)
    {
        $code = (int) $request->get('orderCode', 0);
        $order = $code ? CourseOrder::where('order_code', $code)->first() : null;
        if ($order && (int) $order->status === 0) {
            $order->status = 2;
            $order->save();
        }
        $slug = $order && $order->course ? $order->course->slug : null;

        return $slug
            ? redirect()->route('courseDetail', ['slug' => $slug])->with('error', 'Bạn đã hủy thanh toán.')
            : redirect()->route('courseIndex')->with('error', 'Bạn đã hủy thanh toán.');
    }

    private function course($slug)
    {
        $course = Course::where('slug', $slug)->where('status', 1)->first();
        if (!$course) {
            abort(404);
        }

        return $course;
    }

    private function amount(Course $course)
    {
        if ($course->sale_price !== null && $course->sale_price !== '') {
            return (int) $course->sale_price;
        }

        return (int) $course->price;
    }

    private function checkoutUrl(PayosService $payos, CourseOrder $order, $amount, $customer)
    {
        return $payos->checkoutUrl(
            $order->order_code,
            $amount,
            'KH' . $order->order_code,
            route('coursePayReturn'),
            route('coursePayCancel'),
            $customer->name,
            $customer->email,
            $customer->phone
        );
    }

    private function makeOrder($customer, Course $course, $amount, $method, $fresh = false)
    {
        if (!$fresh) {
            $pending = CourseOrder::where('customer_id', $customer->id)
                ->where('course_id', $course->id)
                ->where('status', 0)
                ->where('method', $method)
                ->where('amount', $amount)
                ->orderBy('id', 'desc')
                ->first();
            if ($pending) {
                return $pending;
            }
        }

        $order = new CourseOrder();
        $order->order_code = CourseOrder::nextCode();
        $order->customer_id = $customer->id;
        $order->course_id = $course->id;
        $order->amount = $amount;
        $order->usd_rate = usdRate() > 0 ? usdRate() : null;
        $order->status = 0;
        $order->method = $method;
        $order->save();

        return $order;
    }
}
