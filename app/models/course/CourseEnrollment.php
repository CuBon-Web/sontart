<?php

namespace App\models\course;

use App\Customer;
use Illuminate\Database\Eloquent\Model;

class CourseEnrollment extends Model
{
    protected $table = 'course_enrollments';

    public function course()
    {
        return $this->belongsTo(Course::class, 'course_id');
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }

    public static function owns($customerId, $courseId)
    {
        if (!$customerId || !$courseId) {
            return false;
        }

        return self::where('customer_id', $customerId)
            ->where('course_id', $courseId)
            ->where('status', 1)
            ->exists();
    }

    public static function enrollFree($customerId, $courseId)
    {
        $row = self::where('customer_id', $customerId)->where('course_id', $courseId)->first();
        if ($row) {
            if ((int) $row->status !== 1) {
                $row->status = 1;
                $row->source = $row->source ?: 'free';
                $row->save();
            }
            return $row;
        }

        $row = new self();
        $row->customer_id = $customerId;
        $row->course_id = $courseId;
        $row->source = 'free';
        $row->status = 1;
        $row->save();
        \App\Services\CourseNotice::opened($customerId, $courseId);

        return $row;
    }
}
