<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Classes extends Model // <--- Phải là Classes
{
    use HasFactory;

    protected $table = 'classes';

    protected $fillable = [
        'name', 
        'course_id', 
        'schedule', 
        'teacher'
    ];

    public function course()
    {
        return $this->belongsTo(Course::class);
    }
}