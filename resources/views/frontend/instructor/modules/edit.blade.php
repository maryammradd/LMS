@extends('frontend.instructor.layouts.app')

@section('content')
<div class="container py-5">
    <h2>Edit Module</h2>

    <form action="{{ route('instructor.modules.update', $module->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="title" class="form-label">Module Title</label>
            <input type="text" name="title" class="form-control" id="title" value="{{ $module->title }}" required>
        </div>

        <div class="mb-3">
            <label for="order" class="form-label">Order</label>
            <input type="number" name="order" class="form-control" id="order" value="{{ $module->order }}">
        </div>

        <button type="submit" class="btn btn-success">Update Module</button>
    </form>
</div>
@endsection
