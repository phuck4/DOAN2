<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class SendResetCode extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public $code; // Biến chứa mã OTP
    public $name; // Biến chứa tên người dùng

    public function __construct($code, $name)
    {
        $this->code = $code;
        $this->name = $name;
    }

    public function build()
    {
        return $this->subject('Mã xác nhận khôi phục mật khẩu')
                    ->view('emails.reset_code'); // Trỏ đến file view vừa tạo ở trên
    }
}