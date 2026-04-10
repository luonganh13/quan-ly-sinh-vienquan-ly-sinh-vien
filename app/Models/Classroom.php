<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Classroom extends Model
{
    use HasFactory;

    // Khai báo các cột có thể thêm/sửa vào database (Rất quan trọng)
    protected $fillable = ['name', 'description'];
}