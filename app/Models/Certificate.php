<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Certificate extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'course_id',
        'certificate_path',
        'issued_at',
    ];

    // Ensure issued_at is treated as a Carbon instance
    protected $casts = [
        'issued_at' => 'datetime',
    ];

    // Relation to the user
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Relation to the course
    public function course()
    {
        return $this->belongsTo(Course::class);
    }
}
