@extends('frontend.user.layouts.app')

@section('content')
<div class="container py-5">
    <h2>My Courses</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($courses->isEmpty())
        <p>You are not enrolled in any courses yet.</p>
        <a href="{{ route('user.courses.index') }}" class="btn btn-primary">Browse Courses</a>
    @else
        <div class="row mt-4">
            @foreach($courses as $course)
                <div class="col-md-4 mb-3">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <h5 class="card-title">{{ $course->title }}</h5>
                            <p>{{ \Illuminate\Support\Str::limit($course->description, 80) }}</p>
                            <p><strong>Instructor:</strong> {{ $course->instructor->name ?? 'Unknown' }}</p>
                            
                            <p><strong>Status:</strong>
                                @if(optional($course->pivot)->completed)
                                    ✅ Completed
                                @else
                                    ❌ In Progress
                                @endif
                            </p>

                            <div class="progress mb-2" style="height: 10px;">
                                <div class="progress-bar bg-info" role="progressbar"
                                    style="width: {{ optional($course->pivot)->progress ?? 0 }}%;"
                                    aria-valuenow="{{ optional($course->pivot)->progress ?? 0 }}"
                                    aria-valuemin="0" aria-valuemax="100">
                                </div>
                            </div>
                            <p><strong>Progress:</strong> {{ optional($course->pivot)->progress ?? 0 }}%</p>

                            {{-- View Modules & Lessons --}}
                            <a href="{{ route('user.courses.show', $course->id) }}" class="btn btn-info btn-sm mb-2">
                                View Modules & Lessons
                            </a>

                            {{-- Mark as Completed --}}
                            @if(!optional($course->pivot)->completed)
                                <form action="{{ route('user.courses.complete', $course->id) }}" method="POST" class="d-inline mb-2">
                                    @csrf
                                    <button class="btn btn-success btn-sm">Mark as Completed</button>
                                </form>

                                {{-- Unenroll --}}
                                <form action="{{ route('user.courses.unenroll', $course->id) }}" method="POST" class="d-inline mb-2 ms-2">
                                    @csrf
                                    <button class="btn btn-danger btn-sm">Unenroll</button>
                                </form>
                            @endif

                            {{-- Certificate Download --}}
                            @php
                                $certificate = $course->certificates->where('user_id', auth()->id())->first();
                            @endphp

                            @if($certificate)
                                <a href="{{ route('user.certificates.download', $certificate->id) }}" class="btn btn-primary btn-sm mt-2">
                                    Download Certificate
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
