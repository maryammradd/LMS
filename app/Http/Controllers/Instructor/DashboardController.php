<?php

namespace App\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use App\Models\Course;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // total courses for this instructor
        $coursesCount = Course::where('instructor_id', $user->id)->count();

        // If your courses table has a 'status' column, compute published/draft,
        // otherwise fallback so queries don't error out.
        if (Schema::hasColumn('courses', 'status')) {
            $publishedCount = Course::where('instructor_id', $user->id)->where('status', 'published')->count();
            $draftCount     = Course::where('instructor_id', $user->id)->where('status', 'draft')->count();
        } else {
            $publishedCount = $coursesCount; // or 0 if you prefer
            $draftCount     = 0;
        }

        return view('frontend.instructor.dashboard', compact('coursesCount', 'publishedCount', 'draftCount'));
    }
}
