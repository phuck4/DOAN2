<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Exam extends Model // <--- Phải là Exam
{
    use HasFactory;

    protected $table = 'exams';

    protected $fillable = [
        'course_id', 
        'name', 
        'exam_date', 
        'exam_time', 
        'room', 
        'note'
    ];

    public function course()
    {
        return $this->belongsTo(Course::class);
    }
}