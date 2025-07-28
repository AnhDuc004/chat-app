<?php

namespace App\Infrastructure\Repositories;

use App\Domain\Entities\RoomUserEntity;
use App\Domain\Repositories\RoomUserRepositoryInterface;
use App\Models\RoomUser;

class RoomUserRepository implements RoomUserRepositoryInterface
{

    public function addUsersToRoom(int $roomId, array $userIds, int $addedBy): array
    {
        $addedUsers = [];

        foreach ($userIds as $userId) {
            $exists = RoomUser::where('room_id', $roomId)
                ->where('user_id', $userId)
                ->exists();

            if (!$exists) {
                $roomUser = RoomUser::create([
                    'room_id'   => $roomId,
                    'user_id'   => $userId,
                    'added_by'  => $addedBy,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                $addedUsers[] = $roomUser;
            }
        }

        return collect($addedUsers)
            ->map(fn($roomUser) => $this->toEntity($roomUser)->toArray())
            ->all();
    }

    public function exists(int $roomId, int $userId): bool
    {
        return RoomUser::where('room_id', $roomId)
            ->where('user_id', $userId)
            ->exists();
    }

    public function toEntity(RoomUser $roomUser): RoomUserEntity
    {
        return new RoomUserEntity(
            id: $roomUser->id,
            room_id: $roomUser->room_id,
            user_id: $roomUser->user_id,
            last_read_at: $roomUser->last_read_at,
            is_muted: $roomUser->is_muted,
            is_hidden: $roomUser->is_hidden,
            is_left: $roomUser->is_left,
            created_at: $roomUser->created_at,
            updated_at: $roomUser->updated_at
        );
    }
}
