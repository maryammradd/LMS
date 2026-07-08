<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Module extends Model
{
    use HasFactory;

    protected $fillable = ['course_id', 'title', 'order'];

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function lessons()
    {
        return $this->hasMany(Lesson::class);
    }
    public function usersCompleted()
{
    return $this->belongsToMany(\App\Models\User::class, 'module_completions')
                ->withTimestamps();
}
// Module.php
public function discussions()
{
    return $this->hasMany(Discussion::class);
}

}
