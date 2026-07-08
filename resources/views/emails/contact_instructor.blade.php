<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Message from Student</title>
</head>
<body>
    <h3>Hello {{ $instructor->name }},</h3>

    <p>You have received a new message from <strong>{{ $student->name }}</strong>
        regarding the course <strong>{{ $course->title }}</strong>.</p>

    <p><strong>Message:</strong></p>
    <blockquote>{{ $bodyMessage }}</blockquote>

    <p>Student email: {{ $student->email }}</p>

    <br>
    <p>— LMS System</p>
</body>
</html>
