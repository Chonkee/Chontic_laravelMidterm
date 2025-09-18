<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Courses extends Model
{
    protected $fillable = ['course_name', 'description'];

    public function students()
    {
        return $this->hasMany(Students::class, 'course_id');
    }

    public function enrollments()
    {
        return $this->hasMany(Enrollments::class, 'course_id');
    }
}
