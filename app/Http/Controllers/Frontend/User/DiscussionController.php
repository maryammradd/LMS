<?php

namespace App\Http\Controllers\Frontend\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Discussion;
use App\Models\Course;
use App\Models\DiscussionReply;
use App\Events\DiscussionPosted;
class DiscussionController extends Controller
{
    public function index($courseId)
    {
        $course = Course::findOrFail($courseId);

        // Always return a collection — prevents foreach() error
        $discussions = Discussion::with(['user', 'replies.user'])
            ->where('course_id', $courseId)
            ->latest()
            ->get() ?? collect();

        return view('frontend.user.discussions.index', compact('course', 'discussions'));
    }

public function store(Request $request, $courseId)
{
    $request->validate([
        'content' => 'required|string',
    ]);

    $user = auth()->user();

    // Save the discussion message
    $discussion = Discussion::create([
        'course_id' => $courseId,
        'user_id'   => $user->id,
        'title'     => $user->name, // student's name
        'content'   => $request->content,
    ]);

    // Broadcast the new message to the course channel
    broadcast(new DiscussionPosted($discussion))->toOthers();

    // Return JSON for AJAX
   return response()->json([
    'success' => true,
    'user' => [
        'id' => $user->id,
        'name' => $user->name,
    ],
    'discussion' => [
        'id' => $discussion->id,
        'content' => $discussion->content,
    ],
]);
}



    public function storeReply(Request $request, $courseId, $discussionId)
    {
        $request->validate([
            'content' => 'required|string',
        ]);

        DiscussionReply::create([
            'discussion_id' => $discussionId,
            'user_id'       => auth()->id(),
            'content'       => $request->content,
        ]);

        return redirect()->back()->with('success', 'Reply added successfully!');
    }
}
