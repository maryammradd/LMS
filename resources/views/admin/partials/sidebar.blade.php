<!-- resources/views/admin/partials/sidebar.blade.php -->

<nav class="sidebar d-flex flex-column p-3">
    <h4 class="text-center text-white mb-4">Admin Panel</h4>

    <ul class="nav nav-pills flex-column mb-auto">
        <!-- Dashboard -->
        <li class="nav-item mb-1">
            <a href="{{ route('admin.dashboard') }}" class="nav-link text-white">
                <i class="bi bi-speedometer2 me-2"></i> Dashboard
            </a>
        </li>

        <!-- Courses -->
        <li class="nav-item mb-1">
            <a href="{{ route('admin.courses.index') }}" class="nav-link text-white">
                <i class="bi bi-journal-bookmark me-2"></i> Courses
            </a>
        </li>

        <!-- Instructors -->
        <li class="nav-item mb-1">
            <a href="{{ route('admin.instructors.index') }}" class="nav-link text-white">
                <i class="bi bi-people me-2"></i> Instructors
            </a>
        </li>

        <!-- Add Instructor -->
        <li class="nav-item mb-1">
            <a href="{{ route('admin.instructors.create') }}" class="nav-link text-white">
                <i class="bi bi-person-plus me-2"></i> Add Instructor
            </a>
        </li>

        <!-- 🧑‍🎓 Students -->
        <li class="nav-item mb-1">
            <a href="{{ route('admin.students.index') }}" class="nav-link text-white">
                <i class="bi bi-person-badge me-2"></i> Students
            </a>
        </li>
    </ul>

    <hr class="text-white">

    <form action="{{ url('/logout') }}" method="POST">
        @csrf
        <button type="submit" class="btn btn-danger w-100">
            <i class="bi bi-box-arrow-right me-1"></i> Logout
        </button>
    </form>
</nav>

<style>
    .sidebar {
        width: 220px;
        min-height: 100vh;
        background-color: #343a40;
    }
    .sidebar .nav-link {
        color: #adb5bd;
        padding: 10px 15px;
        border-radius: 5px;
    }
    .sidebar .nav-link:hover {
        background-color: #495057;
        color: #fff;
    }
    .sidebar hr {
        border-color: rgba(255, 255, 255, 0.2);
    }
</style>
