<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class PasswordChanged extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public $info; // Biến chứa mảng thông tin thiết bị (IP, Browser, Time)

    public function __construct($info)
    {
        $this->info = $info;
    }

    public function build()
    {
        return $this->subject('Thông báo: Mật khẩu đã được thay đổi')
                    ->view('emails.password_changed'); // Trỏ đến file view vừa tạo ở trên
    }
}