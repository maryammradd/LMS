<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    protected $fillable = [
        'title',
        'description',
        'syllabus',
        'duration',
        'difficulty',
        'status',
        'instructor_id',
    ];

    /**
     * Each course belongs to one instructor (User).
     */
    public function instructor()
    {
        return $this->belongsTo(User::class, 'instructor_id');
    }

    /**
     * Each course can have many students (enrolled).
     */
    public function students()
    {
        return $this->belongsToMany(User::class, 'course_user')
                    ->withPivot('completed')
                    ->withTimestamps();
    }
    public function modules() {
    return $this->hasMany(Module::class);
}


public function enrollments()
{
    return $this->hasMany(Enrollment::class);
}

public function enrolledStudents()
{
    return $this->belongsToMany(User::class, 'enrollments')->withTimestamps();
}
// Certificates issued for this course
public function certificates()
{
    return $this->hasMany(Certificate::class);
}
public function discussions()
{
    return $this->hasMany(\App\Models\Discussion::class);
}
public function quizzes()
{
    return $this->hasMany(\App\Models\Quiz::class);
}
public function categories()
{
    return $this->belongsToMany(Category::class, 'category_course', 'course_id', 'category_id');
}

public function tags()
{
    return $this->belongsToMany(Tag::class, 'course_tag', 'course_id', 'tag_id');
}




}
