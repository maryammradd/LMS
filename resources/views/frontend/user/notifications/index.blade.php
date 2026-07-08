@extends('frontend.user.layouts.app')

@section('content')
<div class="container py-5">
    <h2 class="mb-4">My Notifications</h2>

    @if($notifications->isEmpty())
        <div class="alert alert-info">You have no notifications yet.</div>
    @else
        <form action="{{ route('user.notifications.readAll') }}" method="POST" class="mb-3">
            @csrf
            <button class="btn btn-sm btn-primary">Mark All as Read</button>
        </form>

        <div class="list-group">
            @foreach($notifications as $notification)
                <div class="list-group-item d-flex justify-content-between align-items-center {{ $notification->is_read ? '' : 'bg-light' }}">
                    <div>
                        <h5 class="mb-1">{{ $notification->title }}</h5>
                        <p class="mb-1">{{ $notification->message }}</p>
                        <small class="text-muted">{{ $notification->created_at->diffForHumans() }}</small>
                    </div>
                    @if(!$notification->is_read)
                        <form action="{{ route('user.notifications.read', $notification->id) }}" method="POST">
                            @csrf
                            <button class="btn btn-sm btn-outline-success">Mark as Read</button>
                        </form>
                    @endif
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection

