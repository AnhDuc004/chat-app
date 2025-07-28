<?php

namespace App\Events;

use App\Domain\Entities\Appointment;
use App\Domain\Entities\NotificationEntity;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class AppointmentBooked implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets;

    public function __construct(public NotificationEntity $notification) {}

    public function broadcastOn(): PrivateChannel
    {
        return new PrivateChannel('noti.user.' . $this->notification->getUserId());
    }

    public function broadcastWith(): array
    {
        return $this->notification->toArray();
    }

    public function broadcastAs(): string
    {
        return 'appointment.booked';
    }
}
