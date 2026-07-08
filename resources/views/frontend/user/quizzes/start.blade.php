@extends('frontend.user.layouts.app')

@section('content')
<div class="container py-5">
    <h2>{{ $quiz->title }}</h2>
    <p>{{ $quiz->description }}</p>

    {{-- Timer --}}
    <div class="mb-3">
        <strong>Time Remaining: </strong> <span id="timer">--:--</span>
    </div>

    <form id="quiz-form" method="POST" action="{{ route('user.quizzes.submit', $attempt->id) }}">
        @csrf

        @foreach($quiz->questions as $qIndex => $question)
            <div class="mb-4">
                <p><strong>Q{{ $qIndex + 1 }}: {{ $question->question_text }}</strong></p>

                @if($question->question_type === 'mcq')
                    @foreach($question->options as $option)
                        <div class="form-check">
                            <input class="form-check-input" type="radio"
                                name="answers[{{ $question->id }}][option_id]"
                                value="{{ $option->id }}"
                                id="q{{ $question->id }}o{{ $option->id }}">
                            <label class="form-check-label" for="q{{ $question->id }}o{{ $option->id }}">
                                {{ $option->option_text }}
                            </label>
                        </div>
                    @endforeach

                @elseif($question->question_type === 'truefalse')
                    <div class="form-check">
                        <input class="form-check-input" type="radio"
                            name="answers[{{ $question->id }}][answer_text]"
                            value="true" id="q{{ $question->id }}true">
                        <label class="form-check-label" for="q{{ $question->id }}true">True</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio"
                            name="answers[{{ $question->id }}][answer_text]"
                            value="false" id="q{{ $question->id }}false">
                        <label class="form-check-label" for="q{{ $question->id }}false">False</label>
                    </div>

                @elseif($question->question_type === 'written')
                    <textarea name="answers[{{ $question->id }}][answer_text]" class="form-control" rows="3"></textarea>
                @endif
            </div>
        @endforeach

        <button type="submit" class="btn btn-primary">Submit Quiz</button>
    </form>
</div>

{{-- Timer Script --}}
<script>
document.addEventListener('DOMContentLoaded', function () {
    let timeLimit = {{ $quiz->time_limit ?? 30 }}; // in minutes
    let timeRemaining = timeLimit * 60; // seconds
    const timerDisplay = document.getElementById('timer');
    const quizForm = document.getElementById('quiz-form');

    function formatTime(seconds) {
        const m = Math.floor(seconds / 60);
        const s = seconds % 60;
        return `${m.toString().padStart(2,'0')}:${s.toString().padStart(2,'0')}`;
    }

    // Initialize display
    timerDisplay.textContent = formatTime(timeRemaining);

    const countdown = setInterval(() => {
        timeRemaining--;
        timerDisplay.textContent = formatTime(timeRemaining);

        if (timeRemaining <= 0) {
            clearInterval(countdown);
            alert("Time's up! Submitting your quiz...");
            quizForm.submit();
        }
    }, 1000);
});
</script>
@endsection
