<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lesson extends Model
{
    use HasFactory;

    protected $fillable = ['module_id', 'title', 'type', 'content', 'file_path', 'order'];

   public function module() {
    return $this->belongsTo(Module::class);
}
public function files() {
    return $this->hasMany(LessonFile::class);
}

}
