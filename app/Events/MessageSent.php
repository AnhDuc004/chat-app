<?php

namespace App\Events;

use App\Domain\Entities\ChatMessageEntity;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class MessageSent implements ShouldBroadcastNow
{
    use InteractsWithSockets, SerializesModels;

    public function __construct(public ChatMessageEntity $message) {}

    public function broadcastOn(): array
    {
        return [
            new PrivateChannel("message.user." . $this->message->getReceiverId()),
            new PrivateChannel("message.user." . $this->message->getSenderId())
        ];
    }

    public function broadcastWith(): array
    {
        return $this->message->toArray();
    }

    public function broadcastAs(): string
    {
        return 'message.sent';
    }
}
