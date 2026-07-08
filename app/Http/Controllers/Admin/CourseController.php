<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    // List all courses
    public function index()
    {
        $courses = Course::all();
        return view('admin.courses.index', compact('courses'));
    }

    // Show form to create new course
    public function create()
    {
        $instructors = \App\Models\User::where('role', 'instructor')->get();
        return view('admin.courses.create', compact('instructors'));
    }

    // Store a new course
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'syllabus' => 'nullable|string',
            'duration' => 'required|string',
            'difficulty_level' => 'required|string|in:beginner,intermediate,advanced',
            'instructor_id' => 'required|exists:users,id',
        ]);

        Course::create($validated);

        return redirect()->route('admin.courses.index')
            ->with('success', 'Course created successfully.');
    }

    // Show form to edit course
    public function edit(Course $course)
    {
        $instructors = \App\Models\User::where('role', 'instructor')->get();
        return view('admin.courses.edit', compact('course', 'instructors'));
    }

    // Update course
    public function update(Request $request, Course $course)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'syllabus' => 'nullable|string',
            'duration' => 'required|string|max:100',
            'difficulty_level' => 'required|string|in:beginner,intermediate,advanced',
            'instructor_id' => 'required|exists:users,id',
        ]);

        $course->update($validated);

        return redirect()->route('admin.courses.index')->with('success', 'Course updated successfully.');
    }

    // Delete course
    public function destroy(Course $course)
    {
        $course->delete();

        return redirect()->route('admin.courses.index')->with('success', 'Course deleted successfully.');
    }
}
