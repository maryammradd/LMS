<?php

namespace App\Http\Controllers\Frontend\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Course;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    // Show form
    public function index()
    {
        $user = auth()->user();

        // Only show the courses the user is enrolled in
        $courses = Course::whereHas('enrollments', function($q) use ($user) {
            $q->where('user_id', $user->id);
        })->with('instructor')->get();

        return view('frontend.user.contact', compact('courses'));
    }

    // Send email
    public function send(Request $request)
    {
        $request->validate([
            'course_id' => 'required|exists:courses,id',
            'message' => 'required|string|max:1000',
        ]);

        $course = Course::with('instructor')->findOrFail($request->course_id);
        $instructor = $course->instructor;
        $student = auth()->user();

        // Send email
        Mail::send('emails.contact_instructor', [
            'student' => $student,
            'instructor' => $instructor,
            'course' => $course,
            'bodyMessage' => $request->message,
        ], function($mail) use ($instructor, $student, $course) {
            $mail->to($instructor->email)
                 ->subject('Message from ' . $student->name . ' about ' . $course->title);
        });

        return back()->with('success', 'Your message has been sent to the instructor!');
    }
}
