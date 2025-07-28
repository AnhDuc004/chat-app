<?php

namespace App\Application\UseCases\Chat;

use App\Application\Services\AuthServiceInterface;
use App\Domain\Entities\RoomUserEntity;
use App\Domain\Repositories\RoomRepositoryInterface;
use App\Domain\Repositories\RoomUserRepositoryInterface;
use App\Helpers\DomainException;

class AddRoomMembersUseCase
{
    public function __construct(
        protected RoomRepositoryInterface $roomRepo,
        private AuthServiceInterface $authService,
        private RoomUserRepositoryInterface $roomUserRepository

    ) {}

    public function execute(int $roomId, array $userIds): array
    {
        $addedBy = $this->authService->getCurrentUser()->getId();
        $room = $this->roomRepo->findRoomById($roomId);
        if (!$room) {
            throw new DomainException('Room not found', 404);
        }
        if ($room->getCreatedBy() !== $addedBy) {
            throw new DomainException('You are not the creator of this room', 403);
        }
        $alreadyAdded = [];
        $toAdd = [];

        foreach ($userIds as $userId) {
            if ($this->roomUserRepository->exists($roomId, $userId)) {
                $alreadyAdded[] = $userId;
            } else {
                $toAdd[] = $userId;
            }
        }

        if (!empty($alreadyAdded)) {
            throw new DomainException("Users already added to the room", 400);
        }

        return $this->roomUserRepository->addUsersToRoom($roomId, $userIds, $addedBy);
    }
}
