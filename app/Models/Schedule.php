<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Student;

class Schedule extends Model
{
    protected $fillable = [
        'student_id',
        'course_name',
        'course_code',
        'section',
        'day',
        'time',
        'room',
        'teacher_name',
        'semester',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }
}