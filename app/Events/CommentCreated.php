<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;

class CommentCreated implements ShouldBroadcastNow
{
    public function __construct(public int $postId, public array $comment) {}

    public function broadcastOn()
    {
        return new Channel('posts.'.$this->postId);
    }

    public function broadcastAs()
    {
        return 'CommentCreated';
    }

    public function broadcastWith(): array
    {
        return ['comment' => $this->comment];
    }
}
