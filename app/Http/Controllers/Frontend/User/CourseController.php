<?php

namespace App\Http\Controllers\Frontend\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Course;
use App\Models\Certificate;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;
use App\Models\Module;
use App\Models\Category;   // ✅ ADD THIS
use App\Models\Tag;

class CourseController extends Controller
{
    // Show all courses
   public function index(Request $request)
{
    $user = auth()->user();

    // Start query with eager loading
    $query = Course::with(['instructor:id,name', 'categories', 'tags']);

    // Filter by category if selected
    if ($request->category_id) {
        $query->where('category_id', $request->category_id);
    }

    // Filter by tag if selected
    if ($request->tag_id) {
        $query->whereHas('tags', function($q) use ($request) {
            $q->where('tags.id', $request->tag_id);
        });
    }

    $courses = $query->get()->map(function ($course) use ($user) {
        $course->is_enrolled = $user ? $user->enrolledCourses->contains($course->id) : false;
        return $course;
    });

    // Get categories and tags for filter dropdowns
    $categories = Category::all();
    $tags = Tag::all();

    return view('frontend.user.courses', compact('courses', 'categories', 'tags'));
}

    // Show enrolled courses (dashboard)
    public function myCourses()
    {
        $user = auth()->user();

        $courses = $user->enrolledCourses()
                        ->with([
                            'instructor:id,name',
                            'modules.lessons',
                            'certificates'
                        ])
                        ->get();

        return view('frontend.user.dashboard', compact('courses'));
    }

    // Enroll in a course
    public function enroll(Course $course)
    {
        $user = auth()->user();
        $user->enrolledCourses()->syncWithoutDetaching([$course->id]);

        return redirect()->back()->with('success', "Enrolled in {$course->title}!");
    }

    // Unenroll from a course
    public function unenroll(Course $course)
    {
        $user = auth()->user();
        $user->enrolledCourses()->detach($course->id);

        return redirect()->back()->with('success', "You have unenrolled from {$course->title}.");
    }

    // Mark course as completed
    public function complete(Course $course)
    {
        $user = auth()->user();

        // Update pivot table: completed + progress
        $user->enrolledCourses()->updateExistingPivot($course->id, [
            'completed' => true,
            'progress' => 100,
        ]);

        // Generate certificate
        $certificate = Certificate::firstOrCreate(
            [
                'user_id' => $user->id,
                'course_id' => $course->id,
            ],
            [
                'issued_at' => now(),
            ]
        );

        $issued_at = $certificate->issued_at instanceof Carbon 
                     ? $certificate->issued_at 
                     : Carbon::parse($certificate->issued_at);

        // Generate PDF if not exists
        if (empty($certificate->certificate_path)) {
            $pdf = Pdf::loadView('frontend.user.certificates.template', [
                'user' => $user,
                'course' => $course,
                'issued_at' => $issued_at,
            ]);

            $filename = 'certificates/certificate_' . $user->id . '_' . $course->id . '.pdf';
            Storage::disk('public')->put($filename, $pdf->output());

            $certificate->update(['certificate_path' => $filename]);
        }

        return redirect()->back()->with('success', "{$course->title} marked as completed! Certificate generated.");
    }

    // Show course modules & lessons
   public function show($id)
{
    $user = auth()->user();
    $course = Course::with(['modules.lessons'])->findOrFail($id);

    // Check if enrolled
    $isEnrolled = $user->enrolledCourses()->where('courses.id', $id)->exists();

    // Get progress from pivot
    $progress = $user->enrolledCourses()
        ->where('course_id', $id)
        ->first()?->pivot->progress ?? 0;

    return view('frontend.user.courses.show', compact('course', 'isEnrolled', 'progress'));
}

    public function completeModule($moduleId)
{
    $user = auth()->user();
    $module = Module::with('course.modules')->findOrFail($moduleId);
    $course = $module->course;

    if (!$course) {
        return redirect()->back()->with('error', 'Module does not belong to any course.');
    }

    // 1️⃣ Mark module as completed for the user
    $user->completedModules()->syncWithoutDetaching([$module->id]);

    // 2️⃣ Calculate course progress
    $totalModules = $course->modules->count();
    $completedModules = $user->completedModules()
                             ->whereIn('modules.id', $course->modules->pluck('id')) // <- fix here
                             ->count();

    $progress = $totalModules > 0 
                ? round(($completedModules / $totalModules) * 100, 2)
                : 0;

    // 3️⃣ Update course_user pivot table with current progress
    $user->enrolledCourses()->updateExistingPivot($course->id, [
        'progress' => $progress,
        'completed' => $progress == 100 ? true : false,
    ]);

    // 4️⃣ Optional: generate certificate if course is fully completed
    if ($progress == 100) {
        $this->complete($course); // This will handle certificate generation
    }

    return redirect()->back()->with('success', "Module '{$module->title}' completed! Course progress: {$progress}%");
}
}
