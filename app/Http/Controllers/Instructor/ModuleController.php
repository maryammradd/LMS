<?php

namespace App\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Course;
use App\Models\Module;
use Illuminate\Support\Facades\Auth;

class ModuleController extends Controller
{
    // Show create form
    public function create(Course $course)
    {
        // Ensure instructor owns this course
        if ($course->instructor_id !== Auth::id()) abort(403);

        return view('frontend.instructor.modules.create', compact('course'));
    }

    // Store new module
    public function store(Request $request, Course $course)
    {
        if ($course->instructor_id !== Auth::id()) abort(403);

        $request->validate([
            'title' => 'required|string|max:255',
            'order' => 'nullable|integer',
        ]);

        $course->modules()->create($request->all());

        return redirect()->route('instructor.courses.show', $course->id)
                         ->with('success', 'Module created successfully!');
    }

    // Edit form
    public function edit(Module $module)
    {
        if ($module->course->instructor_id !== Auth::id()) abort(403);

        return view('frontend.instructor.modules.edit', compact('module'));
    }

    // Update module
    public function update(Request $request, Module $module)
    {
        if ($module->course->instructor_id !== Auth::id()) abort(403);

        $request->validate([
            'title' => 'required|string|max:255',
            'order' => 'nullable|integer',
        ]);

        $module->update($request->all());

        return redirect()->route('instructor.courses.show', $module->course->id)
                         ->with('success', 'Module updated successfully!');
    }

    // Delete module
    public function destroy(Module $module)
    {
        if ($module->course->instructor_id !== Auth::id()) abort(403);

        $module->delete();

        return back()->with('success', 'Module deleted successfully!');
    }
    public function index($courseId)
{
    $course = \App\Models\Course::with('modules')->findOrFail($courseId);

    // Ensure instructor owns this course
    if ($course->instructor_id !== auth()->id()) {
        abort(403, 'Unauthorized');
    }

    return view('frontend.instructor.modules.index', compact('course'));
}

}
