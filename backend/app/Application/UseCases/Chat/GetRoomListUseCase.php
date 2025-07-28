<?php

namespace App\Application\UseCases\Chat;

use App\Application\Services\AuthServiceInterface;
use App\Domain\Repositories\RoomRepositoryInterface;

class GetRoomListUseCase
{
    public function __construct(
        private RoomRepositoryInterface $roomRepo,
        private AuthServiceInterface $authService
    ) {}

    public function execute()
    {
        $user = $this->authService->getCurrentUser();
        return $this->roomRepo->getRoomsForUserWithLastMessage($user->getId());
    }
}
