@extends('frontend.user.layouts.app')

@section('content')
<div class="container py-5">
    <h2 class="mb-4">Contact Instructor</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form action="{{ route('user.contact.send') }}" method="POST" class="card p-4 shadow-sm">
        @csrf

        <!-- Select Course -->
        <div class="mb-3">
            <label for="course" class="form-label">Select Course</label>
            <select name="course_id" id="course" class="form-select" required>
                <option value="">-- Choose a Course --</option>
                @foreach($courses as $course)
                    <option value="{{ $course->id }}">
                        {{ $course->title }} (Instructor: {{ $course->instructor->name }})
                    </option>
                @endforeach
            </select>
        </div>

        <!-- Message -->
        <div class="mb-3">
            <label for="message" class="form-label">Your Message</label>
            <textarea name="message" id="message" rows="5" class="form-control" placeholder="Type your message here..." required></textarea>
        </div>

        <!-- Submit -->
        <button type="submit" class="btn btn-primary">
            <i class="bi bi-envelope"></i> Send Message
        </button>
    </form>
</div>
@endsection
