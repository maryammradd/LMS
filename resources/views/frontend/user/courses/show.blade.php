@extends('frontend.user.layouts.app')

@section('content')
<div class="container py-5">
    <h2>{{ $course->title }}</h2>
    <p>{{ $course->description }}</p>

    {{-- =========================
        📚 Modules Section
   {{-- =========================
    📚 Modules Section
========================= --}}
<h4>Modules</h4>
@if($course->modules->isEmpty())
    <p>No modules added yet.</p>
@else
    <div class="accordion" id="modulesAccordion">
        @foreach($course->modules as $module)
            @php
                $completed = auth()->user()->completedModules?->contains($module->id) ?? false;
            @endphp
            <div class="card mb-2">
                <div class="card-header d-flex justify-content-between align-items-center" id="heading{{ $module->id }}">
                    <h5 class="mb-0">
                        <button class="btn btn-link" type="button" data-bs-toggle="collapse"
                                data-bs-target="#collapse{{ $module->id }}" aria-expanded="true"
                                aria-controls="collapse{{ $module->id }}">
                            {{ $module->title }}
                        </button>
                    </h5>
                    <span>
                        @if($completed)
                            <span class="badge bg-success">Completed</span>
                        @else
                            <form action="{{ route('user.modules.complete', $module->id) }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-primary">Mark as Complete</button>
                            </form>
                        @endif
                    </span>
                </div>

                <div id="collapse{{ $module->id }}" class="collapse"
                     aria-labelledby="heading{{ $module->id }}" data-bs-parent="#modulesAccordion">
                    <div class="card-body">
                        @if($module->lessons->isEmpty())
                            <p>No lessons in this module yet.</p>
                        @else
                            <ul class="list-group">
                                @foreach($module->lessons as $lesson)
                                    <li class="list-group-item">
                                        <strong>{{ $lesson->title }}</strong>

                                        {{-- Text content --}}
                                        @if($lesson->type === 'text' && $lesson->content)
                                            <p>{{ $lesson->content }}</p>
                                        @endif

                                        {{-- Files (video/pdf) --}}
                                        @if($lesson->type !== 'text' && $lesson->files->isNotEmpty())
                                            @foreach($lesson->files as $file)
                                                @if($file->file_type === 'mp4')
                                                    <video width="600" controls class="mt-2">
                                                        <source src="{{ asset('storage/' . $file->file_path) }}" type="video/mp4">
                                                    </video>
                                                @elseif($file->file_type === 'pdf')
                                                    <p class="mt-2">
                                                        PDF: <a href="{{ asset('storage/' . $file->file_path) }}" target="_blank">{{ basename($file->file_path) }}</a>
                                                    </p>
                                                @endif
                                            @endforeach
                                        @endif
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endif

   {{-- =========================
 🧮 Quizzes Section
========================= --}}
@if($course->quizzes->count())
    <div class="mt-4">
        <h5>Course Quizzes</h5>
        <ul class="list-group">
            @foreach($course->quizzes as $quiz)
                @php
                    $attempt = $quiz->attempts()
                        ->where('student_id', auth()->id())
                        ->where('status', 'submitted')
                        ->first();
                @endphp
                <li class="list-group-item d-flex justify-content-between align-items-center">
                    <span>
                        <strong>{{ $quiz->title }}</strong>
                        @if($quiz->description)
                            <br><small class="text-muted">{{ $quiz->description }}</small>
                        @endif
                    </span>
                    @if($quiz->published)
                        @if($attempt)
                            <span class="badge bg-success">Completed</span>
                        @else
                            <a href="{{ route('user.quizzes.start', $quiz->id) }}" class="btn btn-sm btn-primary">
                                Take Quiz
                            </a>
                        @endif
                    @else
                        <span class="badge bg-secondary">Not published yet</span>
                    @endif
                </li>
            @endforeach
        </ul>
    </div>
@endif


    {{-- =========================
        💬 Discussion Section
    ========================== --}}
    <div class="mt-5">
        <h5>Course Discussion</h5>

        <div id="chat-box" class="border rounded p-3 mb-3" style="max-height: 300px; overflow-y: auto;">
            @forelse($course->discussions as $discussion)
                <div class="mb-2">
                    <strong>{{ $discussion->user->name }}</strong>
                    <p class="mb-1">{{ $discussion->content }}</p>
                    <small class="text-muted">{{ $discussion->created_at->diffForHumans() }}</small>
                </div>
            @empty
                <p class="text-muted small mb-0">No messages yet.</p>
            @endforelse
        </div>

        <form id="chat-form">
            @csrf
            <div class="input-group">
                <input type="text" id="chat-message" name="content" class="form-control" placeholder="Type a message..." required>
                <button type="submit" class="btn btn-primary">Send</button>
            </div>
        </form>
    </div>
</div>
@endsection


@section('scripts')
<script src="https://js.pusher.com/8.2/pusher.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const chatForm = document.getElementById('chat-form');
    const chatBox = document.getElementById('chat-box');
    const messageInput = document.getElementById('chat-message');
    const courseId = "{{ $course->id }}";

    // --- 1️⃣ Function to append new message to chat ---
    function appendMessage(user, content, timestamp = 'Just now') {
        const msg = document.createElement('div');
        msg.classList.add('mb-2');
        msg.innerHTML = `
            <strong>${user}</strong>
            <p class="mb-1">${content}</p>
            <small class="text-muted">${timestamp}</small>
        `;
        chatBox.appendChild(msg);
        chatBox.scrollTop = chatBox.scrollHeight;
    }

    // --- 2️⃣ Send message using AJAX ---
    chatForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        const content = messageInput.value.trim();
        if (!content) return;

        try {
            const response = await fetch(`{{ route('user.discussions.store', $course->id) }}`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json',
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ content })
            });

            const data = await response.json();

            if (data.success) {
                appendMessage(data.user, data.content);
                messageInput.value = '';
            }
        } catch (err) {
            console.error('❌ Error sending message:', err);
        }
    });

    // --- 3️⃣ Listen for real-time messages (Pusher + Echo) ---
    if (window.Echo) {
        window.Echo.channel('course.' + courseId)
            .listen('.DiscussionPosted', (e) => {
                appendMessage(e.user.name, e.discussion.content, e.discussion.created_at ?? 'Just now');
            });
    } else {
        console.warn('⚠️ Laravel Echo not found. Ensure it’s imported in bootstrap.js.');
    }
});
</script>
@endsection
