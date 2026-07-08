<?php

namespace App\Http\Controllers\Frontend\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Quiz;
use App\Models\Attempt;
use App\Models\Question;
use App\Models\Answer;
use App\Models\Option;
use Illuminate\Support\Facades\Auth;

class AttemptController extends Controller
{
  
    // ==========================
    // Start a Quiz
    // ==========================
    public function start(Quiz $quiz)
    {
        $user = Auth::user();

        // Create new attempt if none exists or last attempt submitted
        $attempt = Attempt::firstOrCreate(
            ['student_id' => $user->id, 'quiz_id' => $quiz->id, 'status' => 'in-progress'],
            ['score' => 0, 'started_at' => now()]
        );

        return view('frontend.user.quizzes.start', compact('quiz', 'attempt'));
    }

    // ==========================
    // Save Answer (AJAX optional)
    // ==========================
    public function saveAnswer(Attempt $attempt, Request $request)
    {
        foreach ($request->answers as $questionId => $answerData) {
            Answer::updateOrCreate(
                ['attempt_id' => $attempt->id, 'question_id' => $questionId],
                [
                    'answer_text' => $answerData['answer_text'] ?? null,
                    'option_id'   => $answerData['option_id'] ?? null,
                ]
            );
        }

        return response()->json(['status' => 'success']);
    }

    // ==========================
// Submit Quiz
// ==========================
public function submit(Attempt $attempt, Request $request)
{
    $score = 0;

    foreach ($attempt->quiz->questions as $question) {
        $userAnswer = $request->answers[$question->id] ?? null;
        if (!$userAnswer) continue;

        $isCorrect = false;

        // --- MCQ ---
        if ($question->question_type === 'mcq' && isset($userAnswer['option_id'])) {
            $option = Option::find($userAnswer['option_id']);
            $isCorrect = $option && $option->is_correct;
        }

        // --- True/False ---
        elseif ($question->question_type === 'truefalse' && isset($userAnswer['answer_text'])) {
            $isCorrect = (string) $userAnswer['answer_text'] === (string) $question->correct_answer;
        }

        // --- Written ---
        elseif ($question->question_type === 'written') {
            $isCorrect = null; // requires manual grading
        }

        // Save user's answer (do NOT include is_correct)
        Answer::updateOrCreate(
            ['attempt_id' => $attempt->id, 'question_id' => $question->id],
            [
                'answer_text' => $userAnswer['answer_text'] ?? null,
                'option_id'   => $userAnswer['option_id'] ?? null,
            ]
        );

        // Increment score only for automatically graded questions
        if ($isCorrect === true) {
            $score++;
        }
    }

    // Update attempt status and score
    $attempt->update([
        'score'        => $score,
        'status'       => 'submitted',
        'submitted_at' => now(),
    ]);

    return redirect()->route('user.quizzes.result', $attempt->id);
}


    // ==========================
    // Show Attempt Details
    // ==========================
    public function show(Attempt $attempt)
    {
        
        return view('frontend.user.quizzes.show', compact('attempt'));
    }

    // ==========================
    // Show Quiz Result
    // ==========================
   public function result(Attempt $attempt)
{
    $quiz = $attempt->quiz;
    $answers = $attempt->answers;

    return view('frontend.user.quizzes.result', compact('attempt', 'quiz', 'answers'));
}

}
