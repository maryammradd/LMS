
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f8f9fa; }
        .login-box {
            max-width: 400px;
            margin: 80px auto;
            padding: 30px;
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.15);
        }
    </style>
</head>
<body>
<div class="login-box">
    <h3 class="text-center mb-4">Login</h3>

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <!-- Tabs -->
    <ul class="nav nav-tabs" id="loginTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="user-tab" data-bs-toggle="tab" data-bs-target="#user" type="button" role="tab">User</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="instructor-tab" data-bs-toggle="tab" data-bs-target="#instructor" type="button" role="tab">Instructor</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="admin-tab" data-bs-toggle="tab" data-bs-target="#admin" type="button" role="tab">Admin</button>
        </li>
    </ul>

    <div class="tab-content mt-3">
        <!-- User Login -->
        <div class="tab-pane fade show active" id="user" role="tabpanel">
            <form method="POST" action="{{ url('/login') }}">
                @csrf
                <input type="hidden" name="role" value="user">
                <div class="mb-3">
                    <input type="email" name="email" class="form-control" placeholder="User Email" required>
                </div>
                <div class="mb-3">
                    <input type="password" name="password" class="form-control" placeholder="Password" required>
                </div>
                <button class="btn btn-primary w-100">Login as User</button>
            </form>
            <div class="text-center mt-2">
                <a href="{{ route('register') }}">New user? Register here</a>
            </div>
        </div>

        <!-- Instructor Login -->
        <div class="tab-pane fade" id="instructor" role="tabpanel">
            <form method="POST" action="{{ url('/login') }}">
                @csrf
                <input type="hidden" name="role" value="instructor">
                <div class="mb-3">
                    <input type="email" name="email" class="form-control" placeholder="Instructor Email" required>
                </div>
                <div class="mb-3">
                    <input type="password" name="password" class="form-control" placeholder="Password" required>
                </div>
                <button class="btn btn-success w-100">Login as Instructor</button>
            </form>
        </div>

        <!-- Admin Login -->
        <div class="tab-pane fade" id="admin" role="tabpanel">
            <form method="POST" action="{{ url('/login') }}">
                @csrf
                <input type="hidden" name="role" value="admin">
                <div class="mb-3">
                    <input type="email" name="email" class="form-control" placeholder="Admin Email" required>
                </div>
                <div class="mb-3">
                    <input type="password" name="password" class="form-control" placeholder="Password" required>
                </div>
                <button class="btn btn-danger w-100">Login as Admin</button>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

