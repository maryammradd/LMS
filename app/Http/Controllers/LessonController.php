<?php
namespace App\Http\Controllers;

use App\Models\Lesson;
use App\Models\Module;
use Illuminate\Http\Request;

class LessonController extends Controller
{
    public function store(Request $request, $moduleId) {
    $request->validate([
        'title' => 'required',
        'type' => 'required|in:video,text,pdf',
        'content' => 'nullable|string',
        'file' => 'nullable|file|mimes:pdf,mp4,ppt,pptx',
    ]);

    $lesson = Lesson::create([
        'module_id' => $moduleId,
        'title' => $request->title,
        'type' => $request->type,
        'content' => $request->content,
    ]);

    if ($request->hasFile('file')) {
        $path = $request->file('file')->store('lessons_files', 'public');
        $lesson->files()->create([
            'file_path' => $path,
            'file_type' => $request->file('file')->extension(),
        ]);
    }

    return redirect()->back()->with('success', 'Lesson created successfully!');
}
}
