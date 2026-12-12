<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;

class LikeChanged implements ShouldBroadcastNow
{
    public function __construct(public int $postId, public int $likesCount) {}

    public function broadcastOn()
    {
        return new Channel('posts.'.$this->postId);
    }

    public function broadcastAs()
    {
        return 'LikeChanged';
    }

    public function broadcastWith(): array
    {
        return ['likes_count' => $this->likesCount];
    }
}
