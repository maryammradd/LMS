@extends('frontend.user.layouts.app')

@section('content')
<div class="container py-4">

    {{-- Course Header --}}
    <h3 class="mb-3">{{ $course->title }} - Discussions</h3>
    <p class="text-muted">Ask questions or share thoughts about this course.</p>

    {{-- Flash Message --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Create New Discussion --}}
    <div class="card mb-4 shadow-sm">
        <div class="card-body">
            <h5 class="card-title">Start a New Discussion</h5>
            <form action="{{ route('user.discussions.store', $course->id) }}" method="POST">
                @csrf
                <div class="mb-3">
                    <input 
                        type="text" 
                        name="title" 
                        class="form-control" 
                        placeholder="Enter your question or topic..." 
                        required>
                </div>
                <div class="mb-3">
                    <textarea 
                        name="content" 
                        class="form-control" 
                        rows="3" 
                        placeholder="Describe your issue or thoughts in detail..." 
                        required></textarea>
                </div>
                <button class="btn btn-primary">Post Discussion</button>
            </form>
        </div>
    </div>

    {{-- List of Discussions --}}
    <h5 class="mb-3">Recent Discussions</h5>

    @if($discussions && $discussions->count())
        @foreach($discussions as $discussion)
            <div class="card mb-3 shadow-sm">
                <div class="card-body">
                    <h5 class="fw-bold">{{ $discussion->title }}</h5>
                    <p class="mb-1">{{ $discussion->content }}</p>
                    <small class="text-muted">
                        Posted by {{ $discussion->user->name ?? 'Unknown User' }} 
                        • {{ $discussion->created_at->diffForHumans() }}
                    </small>

                    <hr>

                    {{-- Replies --}}
                    @if($discussion->replies && $discussion->replies->count())
                        <div class="ms-3 mt-2">
                            <h6 class="text-secondary">Replies:</h6>
                            @foreach($discussion->replies as $reply)
                                <div class="border rounded p-2 mb-2 bg-light">
                                    <strong>{{ $reply->user->name ?? 'Unknown User' }}:</strong>
                                    <p class="mb-1">{{ $reply->content }}</p>
                                    <small class="text-muted">{{ $reply->created_at->diffForHumans() }}</small>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    {{-- Add Reply --}}
                    <form action="{{ route('user.discussions.reply.store', [$course->id, $discussion->id]) }}" 
                          method="POST" class="mt-3">
                        @csrf
                        <textarea 
                            name="content" 
                            class="form-control mb-2" 
                            placeholder="Write a reply..." 
                            rows="2" 
                            required></textarea>
                        <button class="btn btn-sm btn-outline-primary">Reply</button>
                    </form>
                </div>
            </div>
        @endforeach
    @else
        <div class="alert alert-info">No discussions yet. Be the first to start one!</div>
    @endif
</div>
@endsection
