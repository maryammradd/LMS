<?php

namespace App\Services;

use App\Models\Attempt;

class GradingService
{
    public function grade(Attempt $attempt)
{
    $score = 0;

    foreach ($attempt->answers as $answer) {
        $question = $answer->question;

        if ($question->question_type === 'mcq') {
            // Check if selected option is correct
            $correctIds = $question->correctOptionIds();
            $answer->marks_awarded = in_array($answer->option_id, $correctIds) ? 1 : 0;
        } else {
            // For written / truefalse
            $answer->marks_awarded = trim(strtolower($answer->answer_text)) === trim(strtolower($question->correctAnswerText())) ? 1 : 0;
        }

        $score += $answer->marks_awarded;
        $answer->save();
    }

    $attempt->update([
        'score' => $score,
        'status' => 'graded',
    ]);
}

}
