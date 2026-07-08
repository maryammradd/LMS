@extends('frontend.instructor.layouts.app')

@section('content')
<div class="container py-5">
    <h2>Create Module for {{ $course->title }}</h2>

    <form action="{{ route('instructor.modules.store', $course->id) }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="title" class="form-label">Module Title</label>
            <input type="text" name="title" class="form-control" id="title" required>
        </div>

        <div class="mb-3">
            <label for="order" class="form-label">Order (optional)</label>
            <input type="number" name="order" class="form-control" id="order">
        </div>

        <button type="submit" class="btn btn-primary">Create Module</button>
    </form>
</div>
@endsection
