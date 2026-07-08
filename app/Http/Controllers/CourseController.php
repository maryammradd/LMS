<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Course;

class CourseController extends Controller
{
    // All available courses
    public function index()
    {
        $courses = Course::with('instructor:id,name')->get(['id','title','description','instructor_id']);
        return view('courses.index', compact('courses'));
    }

    // Courses for the logged-in user
    public function myCourses()
    {
        $user = auth()->user();

        // Only select necessary fields to prevent memory issues
       $courses = $user->enrolledCourses()
    ->with('instructor:id,name')
    ->select('courses.id', 'courses.title', 'courses.description', 'courses.instructor_id')
    ->get();

        return view('frontend.user.dashboard', compact('courses'));
    }

    // Enroll user in a course
    public function enroll(Course $course)
    {
        $user = auth()->user();

        if (!$user->enrolledCourses->contains($course->id)) {
            $user->enrolledCourses()->attach($course->id);
        }

        return redirect()->back()->with('success', "Enrolled in {$course->title}!");
    }

    // Mark a course as completed
    public function complete(Course $course)
    {
        $user = auth()->user();

        if ($user->enrolledCourses->contains($course->id)) {
            $user->enrolledCourses()->updateExistingPivot($course->id, ['completed' => true]);
        }

        return redirect()->back()->with('success', "{$course->title} marked as completed!");
    }
    use App\Models\Notification;

}
