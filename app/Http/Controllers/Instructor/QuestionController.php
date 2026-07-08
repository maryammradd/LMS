<?php

namespace App\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Question;
use App\Models\Option;

class QuestionController extends Controller
{
    // Store a new question
    public function store(Request $request, $quiz_id)
    {
        $validated = $request->validate([
            'question_text' => 'required|string|max:1000',
            'type' => 'required|in:mcq,true_false,short_answer',
            'question_image' => 'nullable|image|mimes:jpg,png,jpeg,gif|max:2048',
            'options' => 'required_if:type,mcq|array',
            'options.*.text' => 'required_with:options|string|max:255',
            'options.*.is_correct' => 'sometimes|boolean',
            'truefalse_correct' => 'sometimes|in:true,false',
        ]);

        // ✅ Create the question
        $question = Question::create([
            'quiz_id' => $quiz_id,
            'question_text' => $validated['question_text'],
            'question_type' => $validated['type'], // matches ENUM
        ]);

        // ✅ Handle MCQ questions
        if ($validated['type'] === 'mcq' && !empty($validated['options'])) {
            $correctAnswers = [];
            foreach ($validated['options'] as $opt) {
                $option = $question->options()->create([
                    'option_text' => $opt['text'],
                    'is_correct' => isset($opt['is_correct']) ? 1 : 0,
                ]);

                if (!empty($opt['is_correct'])) {
                    $correctAnswers[] = $opt['text'];
                }
            }

            // Save correct answer(s)
            $question->update(['correct_answer' => implode(',', $correctAnswers)]);
        }

        // ✅ Handle True/False question
        if ($validated['type'] === 'true_false') {
            $question->update(['correct_answer' => $validated['truefalse_correct']]);
        }

        // ✅ For written/short_answer, no options/correct answer needed

        return redirect()
            ->route('instructor.quizzes.index')
            ->with('success', 'Question added successfully.');
    }
}
