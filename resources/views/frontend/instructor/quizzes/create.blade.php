@extends('frontend.instructor.layouts.app')

@section('content')
<div class="container py-5">
    <h1>Create New Quiz</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('instructor.quizzes.store') }}" method="POST">
        @csrf

        <!-- Quiz Title -->
        <div class="mb-3">
            <label for="title" class="form-label">Quiz Title <span class="text-danger">*</span></label>
            <input type="text" name="title" id="title" class="form-control" value="{{ old('title') }}" required>
        </div>

        <!-- Course Selection -->
        <div class="mb-3">
            <label for="course_id" class="form-label">Course <span class="text-danger">*</span></label>
            <select name="course_id" id="course_id" class="form-control" required>
                <option value="">-- Select Course --</option>
                @foreach(Auth::user()->courses as $course)
                    <option value="{{ $course->id }}" {{ old('course_id') == $course->id ? 'selected' : '' }}>
                        {{ $course->title }}
                    </option>
                @endforeach
            </select>
        </div>

        <!-- Description -->
        <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <textarea name="description" id="description" class="form-control" rows="3">{{ old('description') }}</textarea>
        </div>

        <!-- Time Limit -->
        <div class="mb-3">
            <label for="time_limit" class="form-label">Time Limit (minutes)</label>
            <input type="number" name="time_limit" id="time_limit" class="form-control" value="{{ old('time_limit') }}">
        </div>

        <!-- Pass Percentage -->
        <div class="mb-3">
            <label for="pass_percentage" class="form-label">Pass Percentage <span class="text-danger">*</span></label>
            <input type="number" name="pass_percentage" id="pass_percentage" class="form-control" value="{{ old('pass_percentage') }}" required>
        </div>

        <!-- Submit -->
        <button type="submit" class="btn btn-primary">Create Quiz</button>
    </form>
</div>
@endsection
