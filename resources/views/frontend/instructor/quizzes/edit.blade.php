@extends('frontend.instructor.layouts.app')

@section('content')
<div class="container py-5">
    <h1 class="mb-4">Edit Quiz</h1>

    {{-- Edit Quiz Form --}}
    <form action="{{ route('instructor.quizzes.update', $quiz->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="title" class="form-label">Quiz Title</label>
            <input type="text" name="title" id="title" class="form-control"
                   value="{{ old('title', $quiz->title) }}" required>
        </div>

        <div class="mb-3">
            <label for="course_id" class="form-label">Course</label>
            <select name="course_id" id="course_id" class="form-control" required>
                @foreach($courses as $course)
                    <option value="{{ $course->id }}" @selected($course->id == $quiz->course_id)>
                        {{ $course->title }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <textarea name="description" id="description" class="form-control">{{ old('description', $quiz->description) }}</textarea>
        </div>

        <div class="mb-3">
            <label for="time_limit" class="form-label">Time Limit (minutes)</label>
            <input type="number" name="time_limit" id="time_limit" class="form-control"
                   value="{{ old('time_limit', $quiz->time_limit) }}">
        </div>

        <div class="mb-3">
            <label for="pass_percentage" class="form-label">Pass Percentage</label>
            <input type="number" name="pass_percentage" id="pass_percentage" class="form-control"
                   value="{{ old('pass_percentage', $quiz->pass_percentage) }}" required>
        </div>

        <button type="submit" class="btn btn-primary">Update Quiz</button>
    </form>

    {{-- Divider --}}
    <hr class="my-5">

    {{-- Questions Section --}}
    <h2>Questions</h2>

    {{-- List of existing questions --}}
    @if($quiz->questions->count() > 0)
        <div class="list-group mb-4">
            @foreach($quiz->questions as $question)
                <div class="list-group-item">
                    <form action="{{ route('instructor.questions.update', $question->id) }}" method="POST" class="mb-3">
                        @csrf
                        @method('PUT')

                        <div class="mb-2">
                            <label class="form-label">Question Text</label>
                            <input type="text" name="question_text" class="form-control"
                                   value="{{ old('question_text', $question->question_text) }}" required>
                        </div>

                        <div class="mb-2">
                            <label class="form-label">Type</label>
                            <select name="type" class="form-control" required>
                                <option value="mcq" @selected($question->question_type == 'mcq')>Multiple Choice</option>
                                <option value="truefalse" @selected($question->question_type == 'truefalse')>True / False</option>
                                <option value="written" @selected($question->question_type == 'written')>Written</option>
                            </select>
                        </div>

                        {{-- If MCQ, show options --}}
                        @if($question->question_type == 'mcq')
                            <div class="mt-3">
                                <strong>Options:</strong>
                                @foreach($question->options as $opt)
                                    <div class="d-flex align-items-center my-2">
                                        <input type="text" name="options[{{ $opt->id }}][text]" value="{{ $opt->option_text }}" class="form-control me-2">
                                        <input type="checkbox" name="options[{{ $opt->id }}][is_correct]" value="1" @checked($opt->is_correct)>
                                        <span class="ms-1">Correct</span>
                                    </div>
                                @endforeach
                            </div>
                        @endif

                        {{-- If True/False --}}
                        @if($question->question_type == 'truefalse')
                            <div class="mt-3">
                                <label class="form-label">Correct Answer:</label>
                                <select name="truefalse_correct" class="form-control">
                                    <option value="true" @selected($question->correct_answer == 'true')>True</option>
                                    <option value="false" @selected($question->correct_answer == 'false')>False</option>
                                </select>
                            </div>
                        @endif

                        <button type="submit" class="btn btn-success btn-sm mt-3">Update Question</button>
                        <a href="{{ route('instructor.questions.delete', $question->id) }}" class="btn btn-danger btn-sm mt-3"
                           onclick="return confirm('Are you sure you want to delete this question?')">
                            Delete
                        </a>
                    </form>
                </div>
            @endforeach
        </div>
    @else
        <p>No questions yet for this quiz.</p>
    @endif

    <a href="{{ route('instructor.quizzes.questions.create', $quiz->id) }}" class="btn btn-primary">
        Add New Question
    </a>
</div>
@endsection
