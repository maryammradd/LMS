@extends('frontend.instructor.layouts.app')

@section('content')
<div class="container-fluid">

    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 fw-bold text-gray-800">Courses Management</h1>
        <a href="{{ route('instructor.courses.create') }}" class="btn btn-primary shadow-sm">
            <i class="bi bi-plus-lg"></i> Add New Course
        </a>
    </div>

    <!-- Success Message -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Filter Form -->
    <form method="GET" class="mb-4 d-flex flex-wrap gap-3 align-items-center">
        <div class="d-flex gap-2 align-items-center">
            <label for="category" class="fw-semibold text-secondary">Category:</label>
            <select name="category" id="category" class="form-select w-auto">
                <option value="">All Categories</option>
                @foreach($categories as $category)
                    <option value="{{ $category->slug }}" {{ request('category') == $category->slug ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="d-flex gap-2 align-items-center">
            <label for="tag" class="fw-semibold text-secondary">Tag:</label>
            <select name="tag" id="tag" class="form-select w-auto">
                <option value="">All Tags</option>
                @foreach($tags as $tag)
                    <option value="{{ $tag->slug }}" {{ request('tag') == $tag->slug ? 'selected' : '' }}>
                        {{ $tag->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <button class="btn btn-primary">
            <i class="bi bi-filter"></i> Filter
        </button>
        <a href="{{ route('instructor.courses.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-x-circle"></i> Clear
        </a>
    </form>

    <!-- Courses Grid -->
    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
        @forelse($courses as $course)
        <div class="col">
            <div class="card h-100 shadow-sm border-0">
                <!-- Card Body -->
                <div class="card-body">
                    <h5 class="card-title fw-bold">{{ $course->title }}</h5>
                    <p class="card-text text-muted">{{ Str::limit($course->description, 100) }}</p>

                    <div class="mb-2">
                        <span class="badge bg-info text-dark">{{ $course->duration }}</span>
                        <span class="badge bg-secondary">{{ ucfirst($course->difficulty) }}</span>
                    </div>

                    <!-- Display Categories -->
                    @if($course->categories->count())
                        <div class="mb-2">
                            @foreach($course->categories as $cat)
                                <span class="badge bg-light text-dark border">{{ $cat->name }}</span>
                            @endforeach
                        </div>
                    @endif

                    <!-- Display Tags -->
                    @if($course->tags->count())
                        <div class="mb-2">
                            @foreach($course->tags as $tag)
                                <span class="badge bg-warning text-dark">{{ $tag->name }}</span>
                            @endforeach
                        </div>
                    @endif
                </div>

                <!-- Action Buttons -->
                <div class="card-body pt-0">
                    <div class="d-flex justify-content-between flex-wrap gap-2">
                        <a href="{{ route('instructor.courses.edit', $course->id) }}" class="btn btn-sm btn-warning">
                            <i class="bi bi-pencil-square"></i> Edit
                        </a>

                        <a href="{{ route('instructor.modules.index', ['course' => $course->id]) }}" class="btn btn-info btn-sm">
                            <i class="bi bi-journal-text"></i> Modules
                        </a>



                        <form action="{{ route('instructor.courses.destroy', $course->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger" onclick="return confirm('Delete this course?')">
                                <i class="bi bi-trash"></i> Delete
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Footer -->
                <div class="card-footer text-muted small">
                    Created: {{ $course->created_at->format('d M Y') }}
                </div>
            </div>
        </div>
        @empty
        <div class="col-12">
            <div class="alert alert-info text-center">
                No courses available. Click "Add New Course" to create one.
            </div>
        </div>
        @endforelse
    </div>

</div>
@endsection

@section('styles')
<style>
    .card {
        transition: transform 0.2s, box-shadow 0.2s;
    }
    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 20px rgba(0,0,0,0.15);
    }
    .badge {
        font-size: 0.8rem;
        margin-right: 5px;
    }
    .btn {
        font-size: 0.85rem;
    }
</style>
@endsection
