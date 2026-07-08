<?php

namespace App\Http\Controllers\Frontend\User;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    // Show all notifications
   public function index()
{
    $notifications = Notification::where('user_id', auth()->id())
        ->orderBy('created_at', 'desc')
        ->get();

    if (request()->wantsJson()) {
        return response()->json($notifications);
    }

    return view('frontend.user.notifications.index', compact('notifications'));
}

    // Mark a notification as read
    public function markAsRead($id)
    {
        $notification = Notification::where('user_id', auth()->id())->findOrFail($id);
        $notification->update(['is_read' => true]);

        return back()->with('success', 'Notification marked as read.');
    }

    // Mark all as read
    public function markAllAsRead()
    {
        Notification::where('user_id', auth()->id())->update(['is_read' => true]);

        return back()->with('success', 'All notifications marked as read.');
    }
}
