<?php

namespace App\Application\UseCases\Chat;

use App\Application\Services\AuthServiceInterface;
use App\Domain\Repositories\RoomRepositoryInterface;
use App\Domain\Repositories\RoomUserRepositoryInterface;
use App\Helpers\DomainException;

class GetRoomMembersUseCase
{
    public function __construct(
        private RoomRepositoryInterface $roomRepo,
        private AuthServiceInterface $authService,
        private RoomUserRepositoryInterface $roomUserRepository

    ) {}

    public function execute(int $roomId): array
    {
        $currentUser = $this->authService->getCurrentUser();

        if (!$this->roomUserRepository->exists($roomId, $currentUser->getId())) {
            throw new DomainException("You are not a member of this room.");
        }
        return $this->roomRepo->getRoomMembers($roomId);
    }
}
