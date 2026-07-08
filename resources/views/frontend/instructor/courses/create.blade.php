@extends('frontend.instructor.layouts.app')

@section('content')
<div class="container-fluid">

    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 fw-bold text-gray-800">Create New Course</h1>
        <a href="{{ route('instructor.courses.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Back to Courses
        </a>
    </div>

    <!-- Display Validation Errors -->
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Course Form -->
    <div class="card shadow-sm border-0">
        <div class="card-body">
            <form action="{{ route('instructor.courses.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <!-- Course Info -->
                <div class="mb-3">
                    <label for="title" class="form-label">Course Title</label>
                    <input type="text" name="title" id="title" class="form-control" value="{{ old('title') }}" required>
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label">Course Description</label>
                    <textarea name="description" id="description" class="form-control" rows="4" required>{{ old('description') }}</textarea>
                </div>

                <div class="mb-3">
                    <label for="syllabus" class="form-label">Syllabus (Optional)</label>
                    <textarea name="syllabus" id="syllabus" class="form-control" rows="3">{{ old('syllabus') }}</textarea>
                </div>

                <div class="mb-3">
                    <label for="duration" class="form-label">Duration</label>
                    <input type="text" name="duration" id="duration" class="form-control" value="{{ old('duration') }}" required>
                </div>

                <div class="mb-3">
                    <label for="difficulty_level" class="form-label">Difficulty Level</label>
                    <select name="difficulty_level" id="difficulty_level" class="form-select" required>
                        <option value="" disabled selected>Select Level</option>
                        <option value="beginner" {{ old('difficulty_level')=='beginner' ? 'selected' : '' }}>Beginner</option>
                        <option value="intermediate" {{ old('difficulty_level')=='intermediate' ? 'selected' : '' }}>Intermediate</option>
                        <option value="advanced" {{ old('difficulty_level')=='advanced' ? 'selected' : '' }}>Advanced</option>
                    </select>
                </div>

                <!-- Modules & Lessons -->
                <h4 class="mt-4">Modules & Lessons</h4>
                <div id="modules-container">
                    <div class="module border p-3 mb-3">
                        <div class="mb-2">
                            <label>Module Title</label>
                            <input type="text" name="modules[0][title]" class="form-control" required>
                        </div>
                        <div class="lessons-container">
                            <h5>Lessons</h5>
                            <div class="lesson mb-2">
                                <input type="text" name="modules[0][lessons][0][title]" class="form-control mb-1" placeholder="Lesson Title" required>
                                <select name="modules[0][lessons][0][type]" class="form-select mb-1">
                                    <option value="text">Text</option>
                                    <option value="pdf">PDF</option>
                                    <option value="video">Video</option>
                                </select>
                                <input type="file" name="modules[0][lessons][0][file]" class="form-control mb-1">
                                <textarea name="modules[0][lessons][0][content]" class="form-control" placeholder="Lesson Content (for text type)"></textarea>
                            </div>
                            <button type="button" class="btn btn-sm btn-outline-primary add-lesson">Add Lesson</button>
                        </div>
                    </div>
                </div>

                <button type="button" class="btn btn-sm btn-outline-success mb-3" id="add-module">Add Module</button>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-plus-lg"></i> Create Course
                </button>
            </form>
        </div>
    </div>
</div>
@endsection

@section('styles')
<style>
    .card { border-radius: 0.5rem; }
    .module { background: #f9f9f9; border-radius: 0.3rem; }
</style>
@endsection

@section('scripts')
<script>
let moduleIndex = 1;

document.getElementById('add-module').addEventListener('click', function() {
    const container = document.getElementById('modules-container');
    const firstModule = container.querySelector('.module');
    const newModule = firstModule.cloneNode(true);

    // Reset all input, textarea, select
    newModule.querySelectorAll('input, textarea').forEach(el => el.value = '');
    newModule.querySelectorAll('select').forEach(el => el.selectedIndex = 0);

    // Update module indices
    newModule.querySelectorAll('input, textarea, select').forEach(el => {
        el.name = el.name.replace(/\d+/, moduleIndex);
    });

    container.appendChild(newModule);
    moduleIndex++;

    initAddLessonButtons();
});

function initAddLessonButtons() {
    document.querySelectorAll('.add-lesson').forEach(button => {
        button.onclick = function() {
            const lessonsContainer = button.closest('.lessons-container');
            const firstLesson = lessonsContainer.querySelector('.lesson');
            const newLesson = firstLesson.cloneNode(true);

            // Reset fields
            newLesson.querySelectorAll('input, textarea').forEach(el => el.value = '');
            newLesson.querySelectorAll('select').forEach(el => el.selectedIndex = 0);

            // Determine module and lesson indices
            const moduleDiv = button.closest('.module');
            const moduleName = moduleDiv.querySelector('input[name*="[title]"]').name.match(/modules\[(\d+)\]/)[1];
            const lessonCount = lessonsContainer.querySelectorAll('.lesson').length;

            newLesson.querySelectorAll('input, textarea, select').forEach(el => {
                el.name = el.name.replace(/\[\d+\]/, `[${lessonCount}]`).replace(/\[0\]/, `[${lessonCount}]`);
            });

            lessonsContainer.insertBefore(newLesson, button);
        };
    });
}

// Initialize lesson buttons on page load
initAddLessonButtons();
</script>
@endsection
