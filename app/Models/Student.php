<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    protected $fillable = ['name','program','age','address', 'contact'];

    // Define the relationship with courses
    public function courses()
    {
        return $this->belongsToMany(Course::class, 'enrolled_students', 'student_id', 'course_id');
    }
}
