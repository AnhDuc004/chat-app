<?php

namespace App\Domain\Repositories;

use App\Domain\Entities\RoomUserEntity;

interface RoomUserRepositoryInterface
{
    public function addUsersToRoom(int $roomId, array $userIds, int $addedBy): array;

    public function removeMembers(int $roomId, array $userIds): void;

    public function exists(int $roomId, int $userId): bool;
}
