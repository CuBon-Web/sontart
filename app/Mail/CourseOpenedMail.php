<?php

namespace App\Mail;

use App\Customer;
use App\models\course\Course;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class CourseOpenedMail extends Mailable
{
    use Queueable, SerializesModels;

    public $customer;
    public $course;

    public function __construct(Customer $customer, Course $course)
    {
        $this->customer = $customer;
        $this->course = $course;
    }

    public function build()
    {
        return $this->subject('Khóa học đã được mở')
            ->view('emails.course-opened');
    }
}
