<?php

namespace App\Http\Controllers\Frontend\User;

use App\Http\Controllers\Controller;
use App\Models\Quiz;
use App\Models\Attempt;
use Illuminate\Http\Request;

class QuizController extends Controller
{
    // Show quiz to the logged-in student
    public function start($quizId)
    {
        $quiz = Quiz::with(['questions.options'])->findOrFail($quizId);

        // Create or retrieve the student's attempt
        $attempt = Attempt::firstOrCreate([
            'user_id' => auth()->id(),
            'quiz_id' => $quiz->id,
        ]);

        return view('frontend.user.quizzes.start', compact('quiz', 'attempt'));
    }

    // Handle quiz submission
   public function submit(Request $request, $attemptId)
{
    $attempt = Attempt::with('quiz.questions.options')->findOrFail($attemptId);
    $quiz = $attempt->quiz;
    $userAnswers = $request->input('answers', []);

    $score = 0;
    $total = $quiz->questions->count();

    foreach ($quiz->questions as $question) {
        $answer = $userAnswers[$question->id] ?? null;
        $isCorrect = false;

        if ($question->question_type === 'mcq') {
            $selectedOption = $question->options->firstWhere('id', $answer['option_id'] ?? null);
            if ($selectedOption && $selectedOption->is_correct) {
                $isCorrect = true;
                $score++;
            }
        } elseif ($question->question_type === 'true_false') {
            if (
                isset($answer['answer_text']) &&
                strtolower($answer['answer_text']) === strtolower($question->correct_answer)
            ) {
                $isCorrect = true;
                $score++;
            }
        }

        // Save the user's answer
        \App\Models\Answer::updateOrCreate(
            [
                'attempt_id' => $attempt->id,
                'question_id' => $question->id,
            ],
            [
                'answer_text' => $answer['answer_text'] ?? null,
                'option_id' => $answer['option_id'] ?? null,
                // Don't store `is_correct` if your table doesn't have it
            ]
        );
    }

    // Update attempt score
    $attempt->update([
        'score' => $score,
        'completed_at' => now(),
    ]);

    return redirect()->route('user.quizzes.result', $attempt->id)
        ->with('success', "Quiz submitted successfully! You scored {$score}/{$total}.");
}

    // Show quiz result
    public function result($attemptId)
    {
        $attempt = Attempt::with('quiz')->findOrFail($attemptId);
        return view('frontend.user.quizzes.show', compact('attempt'));
    }
}
