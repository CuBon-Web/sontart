<?php

namespace App\models\course;

use Illuminate\Database\Eloquent\Model;

class CourseOrder extends Model
{
    protected $table = 'course_orders';

    public function course()
    {
        return $this->belongsTo(Course::class, 'course_id');
    }

    public function customer()
    {
        return $this->belongsTo(\App\Customer::class, 'customer_id');
    }

    public static function nextCode()
    {
        do {
            $code = (int) (date('ymdHis') . mt_rand(10, 99));
        } while (
            self::where('order_code', $code)->exists()
            || \App\models\Bill\Bill::where('code_bill', $code)->exists()
        );

        return $code;
    }

    public static function fulfill($orderCode, $paidAmount = null)
    {
        $order = self::where('order_code', $orderCode)->first();
        if (!$order) {
            return null;
        }
        if ($paidAmount !== null && (int) $order->amount !== (int) $paidAmount) {
            \Illuminate\Support\Facades\Log::warning('PayOS course amount mismatch', [
                'order' => $orderCode,
                'expected' => (int) $order->amount,
                'paid' => (int) $paidAmount,
            ]);
            return null;
        }
        if ((int) $order->status === 0) {
            $order->status = 1;
            $order->paid_at = now();
            $order->save();
        }
        if ((int) $order->status === 1) {
            self::grant($order);
        }

        return $order;
    }

    public static function grant(CourseOrder $order)
    {
        $enrollment = CourseEnrollment::where('customer_id', $order->customer_id)
            ->where('course_id', $order->course_id)
            ->first();
        $opened = !$enrollment || (int) $enrollment->status !== 1;
        if ($enrollment) {
            $enrollment->status = 1;
            if (!$enrollment->order_id) {
                $enrollment->order_id = $order->id;
            }
            $enrollment->save();
            if ($opened) {
                \App\Services\CourseNotice::opened($order->customer_id, $order->course_id);
            }
            return $enrollment;
        }

        $enrollment = new CourseEnrollment();
        $enrollment->customer_id = $order->customer_id;
        $enrollment->course_id = $order->course_id;
        $enrollment->order_id = $order->id;
        $enrollment->source = $order->method ?: 'online';
        $enrollment->status = 1;
        $enrollment->save();
        \App\Services\CourseNotice::opened($order->customer_id, $order->course_id);

        return $enrollment;
    }
}
