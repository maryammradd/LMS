@extends('frontend.user.layouts.app')

@section('content')
<div class="container py-5">
    <h1 class="mb-4">Quiz Results: {{ $attempt->quiz->title }}</h1>

    <div class="mb-3">
        <p><strong>Status:</strong> {{ ucfirst($attempt->status) }}</p>
        <p><strong>Score:</strong> {{ $attempt->score ?? 0 }}</p>
        <p><strong>Started at:</strong> {{ $attempt->started_at ?? '-' }}</p>
        <p><strong>Submitted at:</strong> {{ $attempt->submitted_at ?? '-' }}</p>
    </div>

    <hr>

    <h3 class="mb-3">Questions & Answers</h3>

    @foreach($attempt->quiz->questions as $qIndex => $question)
        @php
            $answer = $attempt->answers->firstWhere('question_id', $question->id);
        @endphp

        <div class="card mb-3">
            <div class="card-body">
                <p><strong>Q{{ $qIndex + 1 }}: {{ $question->question_text }}</strong></p>

                @if($question->question_type === 'mcq')
                    <p><strong>Selected Option:</strong> 
                        {{ $answer && $answer->option ? $answer->option->option_text : 'No answer' }}
                    </p>
                @elseif($question->question_type === 'truefalse')
                    <p><strong>Answer:</strong> {{ $answer->answer_text ?? 'No answer' }}</p>
                @elseif($question->question_type === 'written')
                    <p><strong>Written Answer:</strong> {{ $answer->answer_text ?? 'No answer' }}</p>
                @endif

                <p><strong>Marks Awarded:</strong> {{ $answer->marks_awarded ?? 0 }}</p>
            </div>
        </div>
    @endforeach
</div>
@endsection
