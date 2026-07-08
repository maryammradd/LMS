@extends('layouts.app')

@section('content')
<div class="container py-5">
    <h2>All Courses</h2>

    <div class="row mt-4">
        @foreach($courses as $course)
            <div class="col-md-4 mb-3">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h5>{{ $course->title }}</h5>
                        <p>{{ \Illuminate\Support\Str::limit($course->description, 80) }}</p>
                        <p><strong>Instructor:</strong> {{ $course->instructor->name ?? 'Unknown' }}</p>

                        <form action="{{ route('courses.enroll', $course->id) }}" method="POST">
                            @csrf
                            <button class="btn btn-primary btn-sm">Enroll</button>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
