<!-- resources/views/admin/courses/index.blade.php -->
@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">

    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 fw-bold text-gray-800">Courses Management</h1>
        <a href="{{ route('admin.courses.create') }}" class="btn btn-primary shadow-sm">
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

    <!-- Courses Grid -->
    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
        @forelse($courses as $course)
        <div class="col">
            <div class="card h-100 shadow-sm border-0">
                <div class="card-body">
                    <h5 class="card-title fw-bold">{{ $course->title }}</h5>
                    <p class="card-text text-muted">{{ Str::limit($course->description, 100) }}</p>
                    <div class="mb-2">
                        <span class="badge bg-info text-dark">{{ $course->duration }}</span>
                        <span class="badge bg-secondary">{{ ucfirst($course->difficulty_level) }}</span>
                    </div>
                    <div class="d-flex justify-content-between mt-3">
                        <a href="{{ route('admin.courses.edit', $course->id) }}" class="btn btn-sm btn-warning">
                            <i class="bi bi-pencil-square"></i> Edit
                        </a>
                        <form action="{{ route('admin.courses.destroy', $course->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger" onclick="return confirm('Delete this course?')">
                                <i class="bi bi-trash"></i> Delete
                            </button>
                        </form>
                    </div>
                </div>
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
</style>
@endsection
