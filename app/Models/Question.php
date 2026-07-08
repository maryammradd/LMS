<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Question extends Model
{
    use HasFactory;

    protected $fillable = [
        'quiz_id', 'question_text', 'question_type', 'marks', 'order',
    ];

    public function quiz()
    {
        return $this->belongsTo(Quiz::class);
    }

    public function options()
    {
        return $this->hasMany(Option::class)->orderBy('order');
    }

    public function answers()
    {
        return $this->hasMany(Answer::class);
    }
    // app/Models/Question.php
public function correctOptionIds()
{
    if ($this->question_type === 'mcq') {
        return $this->options()->where('is_correct', true)->pluck('id')->toArray();
    }
    return []; // MCQ only
}

public function correctAnswerText()
{
    if ($this->question_type !== 'mcq') {
        return $this->correct_answer;
    }
    return null; // MCQ only
}

}
