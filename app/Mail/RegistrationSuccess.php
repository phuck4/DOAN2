<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use App\Models\Registration;

class RegistrationSuccess extends Mailable
{
    use Queueable, SerializesModels;

    public $registration;

    // Nhận thông tin đơn đăng ký vào
    public function __construct(Registration $registration)
    {
        $this->registration = $registration;
    }

    public function build()
    {
        return $this->subject('Xác nhận đăng ký khóa học thành công')
                    ->view('emails.registration_success'); // File giao diện mail
    }
}