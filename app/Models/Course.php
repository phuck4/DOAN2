<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    use HasFactory;

    // Laravel tự nhận diện bảng 'courses' nên không cần khai báo $table
    
    protected $fillable = [
        'name', 
        'description', 
        'start_date', 
        'tuition_fee', 
        'image', 
        'status'
    ];

    // Khai báo quan hệ: Một khóa học có nhiều lượt đăng ký
    public function registrations()
    {
        return $this->hasMany(Registration::class);
    }
}