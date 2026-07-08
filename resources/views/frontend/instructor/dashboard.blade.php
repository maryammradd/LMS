@extends('frontend.instructor.layouts.app')

@section('content')
<h2>Instructor Dashboard</h2>
<div class="row">
    <div class="col-md-4">
        <div class="card text-white bg-primary mb-3">
            <div class="card-body">
                <h5 class="card-title">Total Courses</h5>
                <p class="card-text">{{ $coursesCount }}</p>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card text-white bg-success mb-3">
            <div class="card-body">
                <h5 class="card-title">Published Courses</h5>
                <p class="card-text">{{ $publishedCount }}</p>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card text-white bg-warning mb-3">
            <div class="card-body">
                <h5 class="card-title">Draft Courses</h5>
                <p class="card-text">{{ $draftCount }}</p>
            </div>
        </div>
    </div>
</div>
@endsection
