<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Schedule;

class Student extends Model
{
    protected $fillable = [
        'student_number',
        'student_name',
        'token',
    ];

    public function schedules()
    {
        return $this->hasMany(Schedule::class);
    }
}