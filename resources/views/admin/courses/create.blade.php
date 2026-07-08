@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">

    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 fw-bold text-gray-800">Create New Course</h1>
        <a href="{{ route('admin.courses.index') }}" class="btn btn-secondary">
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
            <form action="{{ route('admin.courses.store') }}" method="POST">
                @csrf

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
                <div class="mb-3">
    <label for="instructor_id" class="form-label">Instructor</label>
    <select name="instructor_id" id="instructor_id" class="form-select" required>
        <option value="" disabled selected>Select Instructor</option>
        @foreach ($instructors as $instructor)
            <option value="{{ $instructor->id }}" {{ old('instructor_id') == $instructor->id ? 'selected' : '' }}>
                {{ $instructor->name }}
            </option>
        @endforeach
    </select>
</div>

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
    .card {
        border-radius: 0.5rem;
    }
</style>
@endsection
