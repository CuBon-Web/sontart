<?php

namespace App\Services;

use App\Customer;
use App\Mail\CourseOpenedMail;
use App\models\course\Course;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class CourseNotice
{
    public static function opened($customerId, $courseId)
    {
        try {
            $customer = Customer::find($customerId);
            $course = Course::find($courseId);
            if (!$customer || !$course || !filter_var($customer->email, FILTER_VALIDATE_EMAIL)) {
                return;
            }
            Mail::to($customer->email)->send(new CourseOpenedMail($customer, $course));
        } catch (\Throwable $e) {
            Log::warning('Course open mail failed', ['error' => $e->getMessage()]);
        }
    }
}
