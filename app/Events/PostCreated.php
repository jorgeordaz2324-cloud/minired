<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;

class PostCreated implements ShouldBroadcastNow
{
    public function __construct(public array $post) {}

    public function broadcastOn()
    {
        return new Channel('feed');
    }

    public function broadcastAs()
    {
        return 'PostCreated';
    }

    public function broadcastWith(): array
    {
        return ['post' => $this->post];
    }
}
