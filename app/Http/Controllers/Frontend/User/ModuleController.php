<?php

namespace App\Http\Controllers\Frontend\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Module;
use App\Models\Course;
   use App\Notifications\CourseUpdateNotification;
class ModuleController extends Controller
{
    public function complete(Module $module)
    {
        $user = auth()->user();

        // Save module completion (you’ll need a pivot table like user_module)
        $user->completedModules()->syncWithoutDetaching([$module->id]);

        // Calculate progress for the related course
        $course = $module->course;
        $totalModules = $course->modules()->count();
        $completedModules = $user->completedModules()
            ->where('course_id', $course->id)
            ->count();

        $progress = ($totalModules > 0) ? ($completedModules / $totalModules) * 100 : 0;

        // Update progress on user-course pivot
        $user->enrolledCourses()->updateExistingPivot($course->id, ['progress' => $progress]);

        // Auto-mark course complete
        if ($progress == 100) {
            $courseController = new CourseController();
            $courseController->complete($course);
        }

        return redirect()->back()->with('success', "Module '{$module->title}' marked as complete!");
    }
 

public function store(Request $request, $courseId)
{
    $module = Module::create([
        'course_id' => $courseId,
        'title' => $request->title,
        'description' => $request->description,
    ]);

    // Notify all students enrolled in the course
    $course = Course::findOrFail($courseId);
    foreach ($course->students as $student) {
        $student->notify(new CourseUpdateNotification(
            'New Module Added!',
            "A new module '{$module->title}' has been added to {$course->title}.",
            route('user.courses.show', $course->id)
        ));
    }

    return redirect()->back()->with('success', 'Module created and students notified.');
}

}
