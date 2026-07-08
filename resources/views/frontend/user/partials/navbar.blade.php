<nav class="navbar navbar-expand-lg navbar-light bg-light shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ url('/') }}">MyApp</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
            aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-center">

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('user.courses.index') }}">All Courses</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('user.dashboard') }}">My Courses</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('user.contact') }}">Contact Instructor</a>
                </li>

                {{-- 🔔 Notifications --}}
                <li class="nav-item dropdown">
                    <a class="nav-link position-relative" href="#" id="notificationsDropdown" role="button"
                        data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="bi bi-bell" style="font-size: 1.3rem;"></i>
                        <span id="notif-count"
                            class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger d-none">
                            0
                        </span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end shadow" aria-labelledby="notificationsDropdown"
                        style="width: 300px;">
                        <li class="dropdown-header">Notifications</li>
                        <div id="notif-list" class="p-2" style="max-height: 250px; overflow-y: auto;">
                            <p class="text-muted small mb-0">No notifications yet.</p>
                        </div>
                    </ul>
                </li>

                {{-- Logout --}}
                <li class="nav-item">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-link nav-link">Logout</button>
                    </form>
                </li>
                <li class="nav-item">
    <a class="nav-link" href="{{ route('user.notifications.index') }}">
        Notifications
        @php
            $unreadCount = \App\Models\Notification::where('user_id', auth()->id())
                ->where('is_read', false)
                ->count();
        @endphp
        @if($unreadCount > 0)
            <span class="badge bg-danger">{{ $unreadCount }}</span>
        @endif
    </a>
</li>

            </ul>
        </div>
    </div>
</nav>



</script>
