@extends('frontend.layouts.app')

@section('content')
<div class="container py-4">
    <h3>{{ $module->title }} - Chat</h3>

    <div class="chat-box mb-4" style="max-height:400px; overflow-y:auto;">
        @foreach($messages->reverse() as $msg)
            <div class="mb-2">
                <strong>{{ $msg->user->name }}:</strong> {{ $msg->message }}
                <small class="text-muted">{{ $msg->created_at->diffForHumans() }}</small>
            </div>
        @endforeach
    </div>

    <form action="{{ route('modules.chat.store', $module->id) }}" method="POST">
        @csrf
        <textarea name="message" class="form-control mb-2" placeholder="Type your message..." rows="2" required></textarea>
        <button class="btn btn-primary">Send</button>
    </form>
</div>
@endsection
