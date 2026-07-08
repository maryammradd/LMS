<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Instructor Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .sidebar { min-height: 100vh; background-color: #343a40; color: white; }
        .sidebar a { color: #adb5bd; display: block; padding: 10px 15px; text-decoration: none; }
        .sidebar a:hover { background-color: #495057; color: white; }
        .main-content { padding: 20px; }
        .navbar-custom { background-color: #ffffff; box-shadow: 0 2px 4px rgba(0,0,0,0.05); }
    </style>
</head>
<body>
<div class="container-fluid">
    <div class="row">
       
        <!-- Sidebar -->
        <div class="col-md-2 sidebar p-0">
            <h4 class="text-center py-3">Instructor Panel</h4>
            <a href="{{ route('instructor.dashboard') }}">Dashboard</a>
            <a href="{{ route('instructor.courses.index') }}">Courses</a>
            <a href="{{ route('instructor.quizzes.index') }}">Quizzes</a>
            <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                @csrf
                <button type="submit" class="btn btn-link text-start">Logout</button>
            </form>
        </div>

        <!-- Main content -->
        <div class="col-md-10 main-content">
            @yield('content')
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<!-- ✅ Add this to load page-specific scripts -->
@yield('scripts')

</body>
</html>
