<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    use HasFactory;

    // Khai báo bảng
    protected $table = 'settings';

    // Cho phép sửa các cột này
    protected $fillable = ['key', 'value'];
}