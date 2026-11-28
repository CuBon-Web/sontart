<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;

class CustomerOtpMail extends Mailable
{
    public $code;

    public function __construct($code)
    {
        $this->code = $code;
    }

    public function build()
    {
        $from = config('mail.from.address');
        $username = config('mail.mailers.smtp.username');
        if (!$from || $from === 'hello@example.com') {
            $from = $username;
        }
        $name = config('mail.from.name');
        if (!$name || $name === 'KEN VISUAL') {
            $name = 'Sontart';
        }

        return $this->from($from, $name)
            ->subject('Mã xác nhận Sontart')
            ->view('emails.customer-otp');
    }
}
