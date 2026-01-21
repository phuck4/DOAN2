<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'username', 'password', 'full_name', 'email', 'phone', 'role', 'avatar' // <--- Thêm avatar
    ];

    protected $hidden = [
        'password',
    ];

    // Quan hệ: 1 User (Tài khoản) có 1 Student (Hồ sơ học viên)
    public function student()
    {
        return $this->hasOne(Student::class);
    }
}