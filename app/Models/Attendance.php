<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    use HasFactory;

    protected $fillable=[
        'student_id',
        'stage_id',
        'classroom_id',
        'teacher_id',
        'attendence_date',
        'attendence_status',
    ];
}
