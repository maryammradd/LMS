@extends('frontend.user.layouts.app')

@section('content')
<div class="container py-5">
    <h2>All Courses</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    {{-- =========================
        Filters: Category & Tag
    ========================= --}}
    <form method="GET" class="mb-4 d-flex gap-2">
        <select name="category_id" class="form-select" onchange="this.form.submit()">
            <option value="">-- All Categories --</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>

        <select name="tag_id" class="form-select" onchange="this.form.submit()">
            <option value="">-- All Tags --</option>
            @foreach($tags as $tag)
                <option value="{{ $tag->id }}" {{ request('tag_id') == $tag->id ? 'selected' : '' }}>
                    {{ $tag->name }}
                </option>
            @endforeach
        </select>

        <button type="submit" class="btn btn-primary">Filter</button>
    </form>

    <div class="row mt-4">
        @forelse($courses as $course)
            <div class="col-md-4 mb-3">
                <div class="card shadow-sm h-100">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">{{ $course->title }}</h5>
                        <p class="text-muted">{{ \Illuminate\Support\Str::limit($course->description, 80) }}</p>
                        <p><strong>Instructor:</strong> {{ $course->instructor->name ?? 'Unknown' }}</p>

                        {{-- Categories --}}
                        @if($course->categories->isNotEmpty())
                            <p>
                                <strong>Categories:</strong>
                                @foreach($course->categories as $category)
                                    <span class="badge bg-primary">{{ $category->name }}</span>
                                @endforeach
                            </p>
                        @endif

                        {{-- Tags --}}
                        @if($course->tags->isNotEmpty())
                            <p>
                                <strong>Tags:</strong>
                                @foreach($course->tags as $tag)
                                    <span class="badge bg-secondary">{{ $tag->name }}</span>
                                @endforeach
                            </p>
                        @endif

                        @php
                            $isEnrolled = $course->is_enrolled ?? false;
                        @endphp

                        @if($isEnrolled)
                            <button class="btn btn-secondary mt-auto" disabled>Enrolled</button>
                        @else
                            <form action="{{ route('user.courses.enroll', $course->id) }}" method="POST" class="mt-auto">
                                @csrf
                                <button class="btn btn-primary w-100">Enroll</button>
                            </form>
                        @endif

                        <a href="{{ route('user.courses.show', $course->id) }}" class="btn btn-info btn-sm mt-2">
                            View Modules & Lessons
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <p class="text-muted">No courses found.</p>
            </div>
        @endforelse
    </div>
</div>
@endsection
