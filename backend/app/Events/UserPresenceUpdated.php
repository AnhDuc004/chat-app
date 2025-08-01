<?php

namespace App\Events;

use App\Domain\Entities\PresenceEntity;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class UserPresenceUpdated implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(public PresenceEntity $presence) {}

    public function broadcastOn()
    {
        return new PresenceChannel('presence-users');
    }

    public function broadcastWith()
    {
        return $this->presence->toArray();
    }

    public function broadcastAs()
    {
        return 'presence.updated';
    }
}
