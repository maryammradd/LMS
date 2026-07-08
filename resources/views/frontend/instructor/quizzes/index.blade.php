@extends('frontend.instructor.layouts.app')

@section('content')
<div class="container">
    <h1>My Quizzes</h1>

    <a href="{{ route('instructor.quizzes.create') }}" class="btn btn-primary mb-3">Create New Quiz</a>

    @if($quizzes->count() > 0)
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Title</th>
                    <th>Course</th>
                    <th>Questions</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($quizzes as $quiz)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $quiz->title }}</td>
                        <td>{{ $quiz->course->title ?? 'N/A' }}</td>
                        <td>{{ $quiz->questions->count() }}</td>
                        <td>
                            <a href="{{ route('instructor.quizzes.edit', $quiz->id) }}" class="btn btn-sm btn-warning">Edit</a>

                            <form action="{{ route('instructor.quizzes.destroy', $quiz->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Delete this quiz?')">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p>No quizzes found.</p>
    @endif
</div>
@endsection

