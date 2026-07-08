<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;

class EnrollmentController extends Controller
{
    public function enroll(Course $course)
    {
        $user = auth()->user();

        if (!$user->enrolledCourses()->where('course_id', $course->id)->exists()) {
            $user->enrolledCourses()->attach($course->id, ['enrolled_at' => now()]);
        }

        return back()->with('success', 'You have successfully enrolled in this course!');
    }

    public function markComplete(Course $course)
    {
        $user = auth()->user();

        $user->enrolledCourses()->updateExistingPivot($course->id, [
            'completed' => true,
            'progress' => 100,
        ]);

        return back()->with('success', 'You have completed this course!');
    }

    public function updateProgress(Request $request, Course $course)
    {
        $request->validate(['progress' => 'required|integer|min:0|max:100']);

        auth()->user()->enrolledCourses()->updateExistingPivot($course->id, [
            'progress' => $request->progress,
        ]);

        return back()->with('success', 'Progress updated!');
    }
}
