<?php

use App\Models\Room;
use Illuminate\Support\Facades\Broadcast;

/*
|--------------------------------------------------------------------------
| Broadcast Channels
|--------------------------------------------------------------------------
|
| Here you may register all of the event broadcasting channels that your
| application supports. The given channel authorization callbacks are
| used to check if an authenticated user can listen to the channel.
|
*/


Broadcast::channel('chat.{roomId}', function ($user, $roomId) {
    return true;
});

// Room-specific chat channel (for messages)
Broadcast::channel('chat.{roomId}', function ($user, $roomId) {
    // Check if user is member of this room
    $room = Room::find($roomId);
    if (!$room) {
        return false;
    }

    // Check if user is a member of this room
    $isMember = $room->roomUsers()->where('user_id', $user->id)->exists();

    if ($isMember) {
        return [
            'id' => $user->id,
            'username' => $user->username,
            'avatar' => $user->avatar,
            'email' => $user->email,
        ];
    }

    return false;
});

// Global presence channel (for overall app presence)
Broadcast::channel('presence-users', function ($user) {
    return [
        'id' => $user->id,
        'username' => $user->username,
        'avatar' => $user->avatar,
        'email' => $user->email,
    ];
});

// Room-specific presence channel (alternative approach)
Broadcast::channel('presence-room.{roomId}', function ($user, $roomId) {
    // Check if user is member of this room
    $room = Room::find($roomId);
    if (!$room) {
        return false;
    }

    // Check if user is a member of this room
    $isMember = $room->members()->where('user_id', $user->id)->exists();

    if ($isMember) {
        return [
            'id' => $user->id,
            'username' => $user->username,
            'avatar' => $user->avatar,
            'email' => $user->email,
        ];
    }

    return false;
});

Broadcast::channel('messages.{messageId}', function ($user, $messageId) {
    return true;
});
