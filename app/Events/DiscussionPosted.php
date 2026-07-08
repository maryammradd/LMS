<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use App\Models\Discussion;

class DiscussionPosted implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $discussion;

    public function __construct(Discussion $discussion)
    {
        $this->discussion = $discussion->load('user'); // eager load user
    }

    // Broadcast to a course-specific channel
    public function broadcastOn()
    {
        return new Channel('course.' . $this->discussion->course_id);
    }

    // Data sent to frontend
    public function broadcastWith()
    {
        return [
            'discussion' => [
                'id' => $this->discussion->id,
                'content' => $this->discussion->content,
                'created_at' => $this->discussion->created_at->toDateTimeString(),
            ],
            'user' => [
                'id' => $this->discussion->user->id,
                'name' => $this->discussion->user->name,
            ],
        ];
    }
}
