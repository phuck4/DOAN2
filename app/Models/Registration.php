<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Registration extends Model
{
    use HasFactory;
    // ĐOẠN NÀY ĐỂ CẤP QUYỀN LƯU DỮ LIỆU
    protected $fillable = [
        'student_id', 
        'course_id', 
        'status',
        'created_at'
    ];
    
    // Để từ Đăng ký có thể lấy được thông tin Khóa học (Tên, học phí...)
    public function course()
    {
        return $this->belongsTo(Course::class, 'course_id');
    }

    // Liên kết lấy thông tin học viên
    public function student()
    {
        return $this->belongsTo(Student::class, 'student_id');
    }
}