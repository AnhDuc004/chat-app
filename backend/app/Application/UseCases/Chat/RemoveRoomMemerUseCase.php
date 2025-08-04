<?php

namespace App\Application\UseCases\Chat;

use App\Application\Services\AuthServiceInterface;
use App\Domain\Repositories\RoomRepositoryInterface;
use App\Domain\Repositories\RoomUserRepositoryInterface;
use App\Helpers\DomainException;

class RemoveRoomMemerUseCase
{
    const ERR_ROOM_NOT_FOUND = "Room not found";
    const ERR_PERMISSION = "You are not the creator of this room";
    const ERR_USER_NOT_FOUND = "User not found";

    const ERR_REMOVE_YOURSELF = "You cannot remove yourself from the room you created.";

    public function __construct(
        protected RoomRepositoryInterface $roomRepo,
        private AuthServiceInterface $authService,
        private RoomUserRepositoryInterface $roomUserRepository

    ) {}

    public function execute(int $roomId, array $userIds): void
    {
        $user = $this->authService->getCurrentUser();

        $room = $this->roomRepo->findRoomById($roomId);

        if (!$room) {
            throw new DomainException(self::ERR_ROOM_NOT_FOUND, 404);
        }

        if ($user->getId() !== $room->getCreatedBy()) {
            throw new DomainException(self::ERR_PERMISSION, 403);
        }

        if (in_array($user->getId(), $userIds)) {
            throw new DomainException(self::ERR_REMOVE_YOURSELF, 400);
        }

        foreach ($userIds as $userId) {
            if (!$this->roomUserRepository->exists($roomId, $userId)) {
                throw new DomainException(self::ERR_USER_NOT_FOUND, 404);
            }
        }

        $this->roomUserRepository->removeMembers($roomId, $userIds);
    }
}
