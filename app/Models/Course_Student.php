<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

class Course_Student extends Pivot
{
    protected $table = 'course_student';

    protected $fillable = [
        'course_id',
        'student_id',
    ];

    public $timestamps = true;
}
