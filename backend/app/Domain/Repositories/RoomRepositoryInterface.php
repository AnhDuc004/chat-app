<?php

namespace App\Domain\Repositories;

use App\Domain\Entities\RoomEntity;

interface RoomRepositoryInterface
{
    public function findPrivateRoomBetween(array $userIds): ?RoomEntity;

    public function create(RoomEntity $room, array $userIds): RoomEntity;

    public function findRoomById(int $roomId): ?RoomEntity;

    public function getRoomsForUserWithLastMessage(int $userId);

    public function getRoomMembers(int $roomId): array;
}
