@extends('frontend.user.layouts.app')

@section('content')
<div class="container py-5">
    @php
        $quiz = $attempt->quiz;
        $answers = $attempt->answers;
        $totalQuestions = $quiz->questions->count();
        $score = $attempt->score;
        $percentage = $totalQuestions ? round(($score / $totalQuestions) * 100, 2) : 0;
        $passingGrade = $quiz->pass_percentage ?? 50; // use pass_percentage, default 50%
        $status = $percentage >= $passingGrade ? 'Passed' : 'Failed';
    @endphp

    <h2>Quiz Results: {{ $quiz->title }}</h2>
    <p><strong>Score:</strong> {{ $score }} / {{ $totalQuestions }} ({{ $percentage }}%)</p>
    <p><strong>Status:</strong> <span class="{{ $status === 'Passed' ? 'text-success' : 'text-danger' }}">{{ $status }}</span></p>

    <hr>

    @foreach($quiz->questions as $index => $question)
        @php
            $answer = $answers->firstWhere('question_id', $question->id);
        @endphp

        <div class="mb-4 p-3 border rounded">
            <p><strong>Q{{ $index + 1 }}: {{ $question->question_text }}</strong></p>

            @if($question->question_type === 'mcq')
                <ul>
                    @foreach($question->options as $option)
                        <li
                            @if($answer && $answer->option_id === $option->id) 
                                class="{{ $option->is_correct ? 'text-success' : 'text-danger' }}"
                            @endif
                        >
                            {{ $option->option_text }}
                        </li>
                    @endforeach
                </ul>
            @elseif($question->question_type === 'truefalse')
                <p><strong>Your answer:</strong> {{ $answer->answer_text ?? 'Not answered' }}</p>
                <p><strong>Correct answer:</strong> {{ $question->correct_answer }}</p>
            @elseif($question->question_type === 'written')
                <p><strong>Your answer:</strong> {{ $answer->answer_text ?? 'Not answered' }}</p>
            @endif
        </div>
    @endforeach

    <div class="mt-4">
        <a href="{{ route('user.courses.index') }}" class="btn btn-primary">Go Back to Courses</a>
    </div>
</div>
@endsection
