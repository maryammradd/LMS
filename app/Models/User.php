<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Get the user's initials
     */
    public function initials(): string
    {
        return Str::of($this->name)
            ->explode(' ')
            ->take(2)
            ->map(fn ($word) => Str::substr($word, 0, 1))
            ->implode('');
    }
    public function courses()
{
    return $this->hasMany(\App\Models\Course::class, 'instructor_id');
}


public function attempts()
{
    return $this->hasMany(Attempt::class);
}

public function certificates()
{
    return $this->hasMany(Certificate::class);
}
public function enrollments()
{
    return $this->hasMany(Enrollment::class);
}

public function enrolledCourses()
{
    return $this->belongsToMany(Course::class, 'course_user')
                ->withPivot(['completed', 'progress'])
                ->withTimestamps();
}
public function completedCourses()
{
    return $this->belongsToMany(Course::class, 'course_user')
                ->withPivot('completed')
                ->withTimestamps()
                ->wherePivot('completed', true);
}
public function completedModules()
{
    return $this->belongsToMany(\App\Models\Module::class, 'module_completions')
                ->withTimestamps();
}
public function hasRole($role)
{
    return $this->role === $role;
}

}


