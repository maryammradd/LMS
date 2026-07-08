@extends('frontend.instructor.layouts.app')

@section('content')
<div class="container">
    <h2>Add Questions to Quiz: {{ $quiz->title }}</h2>

    <form action="{{ route('instructor.quizzes.questions.store', $quiz->id) }}" method="POST" enctype="multipart/form-data">
        @csrf

        <!-- Question Text -->
        <div class="mb-3">
            <label for="question_text">Question Text</label>
            <textarea name="question_text" id="question_text" class="form-control" required></textarea>
        </div>

        <!-- Question Image -->
        <div class="mb-3">
            <label for="question_image">Question Image (optional)</label>
            <input type="file" name="question_image" id="question_image" class="form-control" accept="image/*">
        </div>

        <!-- Question Type -->
        <div class="mb-3">
            <label for="type">Question Type</label>
            <select name="type" id="type" class="form-control" required>
                <option value="">Select type</option>
                <option value="mcq">Multiple Choice</option>
                <option value="truefalse">True / False</option>
                <option value="written">Written Answer</option>
            </select>
        </div>

        <!-- MCQ Options -->
        <div id="mcq-options" class="mb-3" style="display:none;">
            <h5>MCQ Options</h5>
            <div class="option mb-2">
                <input type="text" name="options[0][text]" placeholder="Option 1" class="form-control d-inline-block w-75" required>
                <label class="ms-2">
                    <input type="checkbox" name="options[0][is_correct]" value="1"> Correct
                </label>
                <button type="button" class="btn btn-danger btn-sm ms-2 remove-option">Remove</button>
            </div>
            <div class="option mb-2">
                <input type="text" name="options[1][text]" placeholder="Option 2" class="form-control d-inline-block w-75" required>
                <label class="ms-2">
                    <input type="checkbox" name="options[1][is_correct]" value="1"> Correct
                </label>
                <button type="button" class="btn btn-danger btn-sm ms-2 remove-option">Remove</button>
            </div>
            <button type="button" class="btn btn-secondary btn-sm mt-2" id="add-option">+ Add Option</button>
        </div>

        <!-- True/False Options -->
        <div id="truefalse-options" class="mb-3" style="display:none;">
            <h5>True/False Correct Answer</h5>
            <div class="form-check">
                <input class="form-check-input" type="radio" name="truefalse_correct" value="true" id="true-option" required>
                <label class="form-check-label" for="true-option">True</label>
            </div>
            <div class="form-check">
                <input class="form-check-input" type="radio" name="truefalse_correct" value="false" id="false-option" required>
                <label class="form-check-label" for="false-option">False</label>
            </div>
        </div>

        <!-- Written Answer Notice -->
        <div id="written-note" class="mb-3" style="display:none;">
            <p class="text-muted">Student will type their answer manually for this question type.</p>
        </div>

        <!-- Submit Question -->
        <button type="submit" class="btn btn-primary">Add Question</button>
    </form>

    <!-- Publish Quiz Button -->
    <div class="mt-4">
        <form action="{{ route('instructor.quizzes.publish', $quiz->id) }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-success">
                <i class="fas fa-check-circle"></i> Publish / Make Exam
            </button>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
let optionCount = 2; // already have 2 MCQ options

// Add new MCQ option dynamically
document.getElementById('add-option').addEventListener('click', function() {
    const container = document.getElementById('mcq-options');
    const div = document.createElement('div');
    div.classList.add('option', 'mb-2');
    div.innerHTML = `
        <input type="text" name="options[${optionCount}][text]" placeholder="Option ${optionCount + 1}" class="form-control d-inline-block w-75" required>
        <label class="ms-2">
            <input type="checkbox" name="options[${optionCount}][is_correct]" value="1"> Correct
        </label>
        <button type="button" class="btn btn-danger btn-sm ms-2 remove-option">Remove</button>
    `;
    container.insertBefore(div, document.getElementById('add-option'));
    optionCount++;

    // Allow removing dynamically added options
    div.querySelector('.remove-option').addEventListener('click', function() {
        div.remove();
    });
});

// Remove existing MCQ options
document.querySelectorAll('.remove-option').forEach(btn => {
    btn.addEventListener('click', function() {
        btn.parentElement.remove();
    });
});

// Toggle sections
function toggleSection(section, show) {
    section.style.display = show ? 'block' : 'none';
    section.querySelectorAll('input, textarea, select').forEach(input => {
        input.disabled = !show;
        if (!show) input.required = false;
    });
}

// Show/hide MCQ, True/False, Written sections
const typeSelect = document.getElementById('type');
const mcqOptions = document.getElementById('mcq-options');
const tfOptions = document.getElementById('truefalse-options');
const writtenNote = document.getElementById('written-note');

typeSelect.addEventListener('change', function() {
    toggleSection(mcqOptions, this.value === 'mcq');
    toggleSection(tfOptions, this.value === 'truefalse');
    toggleSection(writtenNote, this.value === 'written');
});

// Initial setup on page load
toggleSection(mcqOptions, typeSelect.value === 'mcq');
toggleSection(tfOptions, typeSelect.value === 'truefalse');
toggleSection(writtenNote, typeSelect.value === 'written');
</script>
@endsection
