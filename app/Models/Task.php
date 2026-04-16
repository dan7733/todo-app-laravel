<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    use HasFactory;

    // Cho phép thêm/sửa các cột này
    protected $fillable = ['name', 'is_completed']; 
}