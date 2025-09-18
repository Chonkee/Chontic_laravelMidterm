<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Students extends Model
{
    protected $fillable = ['name', 'email', 'course_id'];

    public function course()
    {
        return $this->hasOne(Courses::class, 'course_id');
    }

    public function enrollments()
    {
        return $this->hasOne(Enrollments::class, 'student_id');
    }
}
