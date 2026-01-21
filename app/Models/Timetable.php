<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Timetable extends Model // <--- Phải là Timetable
{
    use HasFactory;

    protected $table = 'timetables';

    protected $fillable = [
        'class_id', 
        'date', 
        'start_time', 
        'end_time', 
        'content'
    ];

    public function class()
    {
        return $this->belongsTo(Classes::class, 'class_id');
    }
}