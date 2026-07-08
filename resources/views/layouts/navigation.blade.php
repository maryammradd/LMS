@php
    $dashboardRoute = match(auth()->user()->role) {
        'admin' => route('admin.dashboard'),
        'instructor' => route('instructor.dashboard'),
        default => route('user.dashboard'),
    };
@endphp

<li class="nav-item">
    <a class="nav-link" href="{{ $dashboardRoute }}">
        Dashboard
    </a>
</li>
