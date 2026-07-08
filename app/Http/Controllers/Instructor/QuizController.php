<?php

namespace App\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Quiz;
use App\Models\Course;
use App\Models\Question;
use App\Models\Option;
use Illuminate\Support\Facades\Auth;

class QuizController extends Controller
{
    // ------------------------
    // Show all quizzes by instructor
    // ------------------------
    public function index()
    {
        $quizzes = Quiz::whereHas('course', fn($q) => 
            $q->where('instructor_id', Auth::id())
        )->get();

        return view('frontend.instructor.quizzes.index', compact('quizzes'));
    }

    // ------------------------
    // Create quiz form
    // ------------------------
    public function create()
    {
        $courses = Course::where('instructor_id', Auth::id())->get();
        return view('frontend.instructor.quizzes.create', compact('courses'));
    }

    // ------------------------
    // Store new quiz
    // ------------------------
    public function store(Request $request)
{
    // 1️⃣ Validate request
    $request->validate([
        'title' => 'required|string|max:255',
        'course_id' => 'required|exists:courses,id',
        'description' => 'nullable|string',
        'time_limit' => 'nullable|integer|min:0',
        'pass_percentage' => 'required|integer|min:0|max:100',
    ]);

    // 2️⃣ Get the course belonging to this instructor
    $course = Course::where('id', $request->course_id)
        ->where('instructor_id', Auth::id())
        ->firstOrFail();

    // 3️⃣ Create the quiz
    $quiz = Quiz::create([
        'title' => $request->title,
        'course_id' => $course->id,
        'description' => $request->description,
        'time_limit' => $request->time_limit,
        'pass_percentage' => $request->pass_percentage,
        'published' => false,
    ]);

    // 4️⃣ Notify all enrolled students
    foreach ($course->students as $student) {
        \App\Models\Notification::create([
            'user_id' => $student->id,
            'title' => 'New Quiz Added',
            'message' => "A new quiz '{$quiz->title}' has been uploaded for '{$course->title}'.",
            'is_read' => false,
        ]);
    }

    // 5️⃣ Redirect to add questions
    return redirect()
        ->route('instructor.quizzes.questions.create', $quiz->id)
        ->with('success', 'Quiz created! Students have been notified. Now add questions.');
}

    // ------------------------
    // Create question for a quiz
    // ------------------------
    public function createQuestion(Quiz $quiz)
    {
        $this->authorizeQuiz($quiz);
        return view('frontend.instructor.quizzes.create_question', compact('quiz'));
    }

    // ------------------------
    // Store question
    // ------------------------
   public function storeQuestion(Request $request, Quiz $quiz)
{
    $this->authorizeQuiz($quiz);

    $request->validate([
        'question_text' => 'required|string|max:1000',
        'type' => 'required|in:mcq,true_false,short_answer',
        'question_image' => 'nullable|image|mimes:jpg,png,jpeg,gif|max:2048',
        'options' => 'required_if:type,mcq|array',
        'options.*.text' => 'required_with:options|string|max:255',
        'options.*.is_correct' => 'sometimes|boolean',
        'correct_answer' => 'nullable|string|max:255'
    ]);

    $data = [
        'question_text' => $request->question_text,
        'question_type' => $request->type, // make sure this matches your DB column
        'correct_answer' => $request->correct_answer, // <-- this line is key
    ];

    if ($request->hasFile('question_image')) {
        $path = $request->file('question_image')->store('questions', 'public');
        $data['image'] = $path;
    }

    $question = $quiz->questions()->create($data);

    // Save MCQ options
    if ($request->type === 'mcq' && is_array($request->options)) {
        foreach ($request->options as $opt) {
            $question->options()->create([
                'option_text' => $opt['text'],
                'is_correct' => isset($opt['is_correct']) ? true : false,
            ]);
        }
    }

    return redirect()
        ->route('instructor.quizzes.questions.create', $quiz->id)
        ->with('success', 'Question added successfully!');
}


    // ------------------------
    // Edit quiz
    // ------------------------
    public function edit(Quiz $quiz)
    {
        $this->authorizeQuiz($quiz);
        $courses = Course::where('instructor_id', Auth::id())->get();
        return view('frontend.instructor.quizzes.edit', compact('quiz', 'courses'));
    }

    // ------------------------
    // Update quiz
    // ------------------------
    public function update(Request $request, Quiz $quiz)
    {
        $this->authorizeQuiz($quiz);

        $request->validate([
            'title' => 'required|string|max:255',
            'course_id' => 'required|exists:courses,id',
            'description' => 'nullable|string',
            'time_limit' => 'nullable|integer|min:0',
            'pass_percentage' => 'required|integer|min:0|max:100',
        ]);

        $course = Course::where('id', $request->course_id)
            ->where('instructor_id', Auth::id())
            ->firstOrFail();

        $quiz->update([
            'title' => $request->title,
            'course_id' => $course->id,
            'description' => $request->description,
            'time_limit' => $request->time_limit,
            'pass_percentage' => $request->pass_percentage,
        ]);

        return redirect()
            ->route('instructor.quizzes.index')
            ->with('success', 'Quiz updated successfully.');
    }

    // ------------------------
    // Publish quiz
    // ------------------------
    public function publish($quizId)
    {
        $quiz = Quiz::findOrFail($quizId);
        $this->authorizeQuiz($quiz);

        $quiz->update([
            'published' => true,
            'published_at' => now(),
        ]);

        return redirect()
            ->route('instructor.quizzes.index')
            ->with('success', 'Quiz published successfully and is now live for students!');
    }

    // ------------------------
    // Delete quiz
    // ------------------------
    public function destroy(Quiz $quiz)
    {
        $this->authorizeQuiz($quiz);
        $quiz->delete();

        return redirect()
            ->route('instructor.quizzes.index')
            ->with('success', 'Quiz deleted successfully.');
    }

    // ------------------------
    // Check instructor authorization
    // ------------------------
    private function authorizeQuiz(Quiz $quiz)
    {
        if ($quiz->course->instructor_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }
    }
}
