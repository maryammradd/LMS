<!-- resources/views/frontend/user/certificates/template.blade.php -->
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Certificate of Completion</title>
    <style>
        body { text-align: center; font-family: Arial, sans-serif; padding: 50px; }
        h1 { font-size: 50px; margin-top: 50px; }
        p { font-size: 20px; }
    </style>
</head>
<body>
    <h1>Certificate of Completion</h1>
    <p>This certifies that</p>
    <h2>{{ $user->name }}</h2>
    <p>has successfully completed the course</p>
    <h3>{{ $course->title }}</h3>
    <p>on {{ $issued_at->format('F j, Y') }}</p>
</body>
</html>
