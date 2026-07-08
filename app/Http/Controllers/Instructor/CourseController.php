<?php

namespace App\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Course;
use App\Models\Module;
use App\Models\Lesson;
use App\Models\Notification;
use App\Models\Category;
use App\Models\Tag;

class CourseController extends Controller
{
    // Display instructor courses
    public function index()
    {
        $courses = Course::where('instructor_id', Auth::id())
            ->with(['categories', 'tags'])
            ->get();

        $categories = Category::all();
        $tags = Tag::all();

        return view('frontend.instructor.courses.index', compact('courses', 'categories', 'tags'));
    }

    // Show create form
    public function create()
    {
        $categories = Category::all();
        $tags = Tag::all();

        return view('frontend.instructor.courses.create', compact('categories', 'tags'));
    }

    // Store new course
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'duration' => 'nullable|string',
            'difficulty_level' => 'nullable|string',
            'modules.*.title' => 'required|string',
            'modules.*.lessons.*.title' => 'required|string',
            'modules.*.lessons.*.type' => 'required|in:text,pdf,video',
            'modules.*.lessons.*.file' => 'nullable|file|mimes:pdf,mp4,ppt,pptx',
        ]);

        $course = Course::create([
            'title' => $request->title,
            'description' => $request->description,
            'duration' => $request->duration,
            'difficulty' => $request->difficulty_level,
            'instructor_id' => Auth::id(),
            'status' => 'draft',
        ]);

        $this->saveModulesAndLessons($course, $request->modules ?? []);

        return redirect()->route('instructor.courses.index')
            ->with('success', 'Course created successfully with modules and lessons.');
    }

    // Show edit form
    public function edit($id)
    {
        $course = Course::where('id', $id)
            ->where('instructor_id', Auth::id())
            ->with(['modules.lessons.files'])
            ->firstOrFail();

        $categories = Category::all();
        $tags = Tag::all();

        return view('frontend.instructor.courses.edit', compact('course', 'categories', 'tags'));
    }

    // Update course
    public function update(Request $request, $id)
    {
        $course = Course::where('id', $id)
            ->where('instructor_id', Auth::id())
            ->firstOrFail();

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'duration' => 'nullable|string',
            'difficulty_level' => 'nullable|string',
            'status' => 'required|in:draft,published',
            'modules.*.title' => 'required|string',
            'modules.*.lessons.*.title' => 'required|string',
            'modules.*.lessons.*.type' => 'required|in:text,pdf,video',
            'modules.*.lessons.*.file' => 'nullable|file|mimes:pdf,mp4,ppt,pptx',
        ]);

        $course->update([
            'title' => $request->title,
            'description' => $request->description,
            'duration' => $request->duration,
            'difficulty' => $request->difficulty_level,
            'status' => $request->status,
        ]);

        // Delete removed modules/lessons
        $existingModuleIds = $course->modules()->pluck('id')->toArray();
        $submittedModuleIds = collect($request->modules ?? [])->pluck('id')->filter()->toArray();
        $modulesToDelete = array_diff($existingModuleIds, $submittedModuleIds);
        Module::whereIn('id', $modulesToDelete)->delete();

        $this->saveModulesAndLessons($course, $request->modules ?? []);

        // Notify enrolled students
        foreach ($course->students as $student) {
            Notification::create([
                'user_id' => $student->id,
                'title' => 'Course Updated',
                'message' => "The course '{$course->title}' has been updated by the instructor.",
                'is_read' => false,
            ]);
        }

        return redirect()->route('instructor.courses.index')
            ->with('success', 'Course updated successfully. Students have been notified.');
    }

    // Delete course
    public function destroy($id)
    {
        $course = Course::where('id', $id)
            ->where('instructor_id', Auth::id())
            ->firstOrFail();

        $course->delete();

        return redirect()->route('instructor.courses.index')
            ->with('success', 'Course deleted successfully.');
    }

    /**
     * Helper function to save modules and lessons
     */
    private function saveModulesAndLessons(Course $course, array $modulesData)
    {
        foreach ($modulesData as $moduleData) {
            $module = isset($moduleData['id']) 
                ? Module::find($moduleData['id'])
                : $course->modules()->create([
                    'title' => $moduleData['title'],
                    'description' => $moduleData['description'] ?? null,
                ]);

            if (isset($moduleData['id'])) {
                $module->update([
                    'title' => $moduleData['title'],
                    'description' => $moduleData['description'] ?? null,
                ]);
            }

            // Delete removed lessons
            $existingLessonIds = $module->lessons()->pluck('id')->toArray();
            $submittedLessonIds = collect($moduleData['lessons'] ?? [])->pluck('id')->filter()->toArray();
            $lessonsToDelete = array_diff($existingLessonIds, $submittedLessonIds);
            Lesson::whereIn('id', $lessonsToDelete)->delete();

            foreach ($moduleData['lessons'] ?? [] as $lessonData) {
                $lesson = isset($lessonData['id']) 
                    ? Lesson::find($lessonData['id'])
                    : $module->lessons()->create([
                        'title' => $lessonData['title'],
                        'type' => $lessonData['type'],
                        'content' => $lessonData['type'] === 'text' ? ($lessonData['content'] ?? null) : null,
                    ]);

                if (isset($lessonData['id'])) {
                    $lesson->update([
                        'title' => $lessonData['title'],
                        'type' => $lessonData['type'],
                        'content' => $lessonData['type'] === 'text' ? ($lessonData['content'] ?? null) : null,
                    ]);
                }

                // Handle file upload
                if (isset($lessonData['file'])) {
                    $path = $lessonData['file']->store('lessons_files', 'public');
                    $lesson->files()->create([
                        'file_path' => $path,
                        'file_type' => $lessonData['file']->extension(),
                    ]);
                }
            }
        }
    }
}
