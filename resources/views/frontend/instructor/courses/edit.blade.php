@extends('frontend.instructor.layouts.app')

@section('content')
<div class="container-fluid">

    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 fw-bold text-gray-800">Edit Course: {{ $course->title }}</h1>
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
            <form action="{{ route('instructor.courses.update', $course->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <!-- Course Info -->
                <div class="mb-3">
                    <label for="title" class="form-label">Course Title</label>
                    <input type="text" name="title" id="title" class="form-control" value="{{ old('title', $course->title) }}" required>
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label">Course Description</label>
                    <textarea name="description" id="description" class="form-control" rows="4" required>{{ old('description', $course->description) }}</textarea>
                </div>

                <div class="mb-3">
                    <label for="duration" class="form-label">Duration</label>
                    <input type="text" name="duration" id="duration" class="form-control" value="{{ old('duration', $course->duration) }}">
                </div>

                <div class="mb-3">
                    <label for="difficulty_level" class="form-label">Difficulty Level</label>
                    <select name="difficulty_level" id="difficulty_level" class="form-select">
                        <option value="" disabled>Select Level</option>
                        <option value="beginner" {{ old('difficulty_level', $course->difficulty) == 'beginner' ? 'selected' : '' }}>Beginner</option>
                        <option value="intermediate" {{ old('difficulty_level', $course->difficulty) == 'intermediate' ? 'selected' : '' }}>Intermediate</option>
                        <option value="advanced" {{ old('difficulty_level', $course->difficulty) == 'advanced' ? 'selected' : '' }}>Advanced</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="status" class="form-label">Status</label>
                    <select name="status" id="status" class="form-select">
                        <option value="draft" {{ old('status', $course->status) == 'draft' ? 'selected' : '' }}>Draft</option>
                        <option value="published" {{ old('status', $course->status) == 'published' ? 'selected' : '' }}>Published</option>
                    </select>
                </div>

                <!-- Modules Section -->
                <h4 class="mt-4">Modules & Lessons</h4>
                <div id="modules-container">
                    @foreach($course->modules as $mIndex => $module)
                        <div class="module border p-3 mb-3">
                            <input type="hidden" name="modules[{{ $mIndex }}][id]" value="{{ $module->id }}">
                            <div class="mb-2">
                                <label>Module Title</label>
                                <input type="text" name="modules[{{ $mIndex }}][title]" class="form-control" value="{{ old("modules.$mIndex.title", $module->title) }}" required>
                            </div>

                            <div class="lessons-container">
                                <h5>Lessons</h5>
                                @foreach($module->lessons as $lIndex => $lesson)
                                    <div class="lesson mb-2">
                                        <input type="hidden" name="modules[{{ $mIndex }}][lessons][{{ $lIndex }}][id]" value="{{ $lesson->id }}">
                                        <input type="text" name="modules[{{ $mIndex }}][lessons][{{ $lIndex }}][title]" class="form-control mb-1" placeholder="Lesson Title" value="{{ old("modules.$mIndex.lessons.$lIndex.title", $lesson->title) }}" required>
                                        <select name="modules[{{ $mIndex }}][lessons][{{ $lIndex }}][type]" class="form-select mb-1">
                                            <option value="text" {{ old("modules.$mIndex.lessons.$lIndex.type", $lesson->type) == 'text' ? 'selected' : '' }}>Text</option>
                                            <option value="pdf" {{ old("modules.$mIndex.lessons.$lIndex.type", $lesson->type) == 'pdf' ? 'selected' : '' }}>PDF</option>
                                            <option value="video" {{ old("modules.$mIndex.lessons.$lIndex.type", $lesson->type) == 'video' ? 'selected' : '' }}>Video</option>
                                        </select>
                                        <input type="file" name="modules[{{ $mIndex }}][lessons][{{ $lIndex }}][file]" class="form-control mb-1">
                                        <textarea name="modules[{{ $mIndex }}][lessons][{{ $lIndex }}][content]" class="form-control" placeholder="Lesson Content (for text type)">{{ old("modules.$mIndex.lessons.$lIndex.content", $lesson->content) }}</textarea>

                                        {{-- Show uploaded video if type is video --}}
                                        @if($lesson->type == 'video')
                                            @foreach($lesson->files as $file)
                                                @if($file->file_type == 'mp4')
                                                    <video width="320" height="240" controls class="mt-2">
                                                        <source src="{{ asset('storage/' . $file->file_path) }}" type="video/mp4">
                                                    </video>
                                                @endif
                                            @endforeach
                                        @endif
                                    </div>
                                @endforeach
                                <button type="button" class="btn btn-sm btn-outline-primary add-lesson">Add Lesson</button>
                            </div>
                        </div>
                    @endforeach
                </div>

                <button type="button" class="btn btn-sm btn-outline-success mb-3" id="add-module">Add Module</button>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save"></i> Update Course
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
    video { display: block; margin-top: 10px; }
</style>
@endsection

@section('scripts')
<script>
let moduleIndex = {{ $course->modules->count() }};

// Add Module
document.getElementById('add-module').addEventListener('click', function() {
    const container = document.getElementById('modules-container');
    const moduleHtml = `
    <div class="module border p-3 mb-3">
        <div class="mb-2">
            <label>Module Title</label>
            <input type="text" name="modules[${moduleIndex}][title]" class="form-control" required>
        </div>
        <div class="lessons-container">
            <h5>Lessons</h5>
            <button type="button" class="btn btn-sm btn-outline-primary add-lesson">Add Lesson</button>
        </div>
    </div>`;
    container.insertAdjacentHTML('beforeend', moduleHtml);
    initAddLessonButtons();
    moduleIndex++;
});

// Add Lesson
function initAddLessonButtons() {
    document.querySelectorAll('.add-lesson').forEach(button => {
        button.onclick = function() {
            const lessonsContainer = button.closest('.lessons-container');
            const moduleDiv = button.closest('.module');
            const moduleNumMatch = moduleDiv.querySelector('input[name*="[title]"]').name.match(/modules\[(\d+)\]/);
            const moduleNum = moduleNumMatch ? moduleNumMatch[1] : 0;
            const lessonCount = lessonsContainer.querySelectorAll('.lesson').length;

            const lessonHtml = `
            <div class="lesson mb-2">
                <input type="text" name="modules[${moduleNum}][lessons][${lessonCount}][title]" class="form-control mb-1" placeholder="Lesson Title" required>
                <select name="modules[${moduleNum}][lessons][${lessonCount}][type]" class="form-select mb-1">
                    <option value="text">Text</option>
                    <option value="pdf">PDF</option>
                    <option value="video">Video</option>
                </select>
                <input type="file" name="modules[${moduleNum}][lessons][${lessonCount}][file]" class="form-control mb-1">
                <textarea name="modules[${moduleNum}][lessons][${lessonCount}][content]" class="form-control" placeholder="Lesson Content (for text type)"></textarea>
            </div>`;
            lessonsContainer.insertAdjacentHTML('beforeend', lessonHtml);
        };
    });
}

initAddLessonButtons();
</script>
@endsection
