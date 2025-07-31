<?php

namespace App\Application\UseCases\Chat;

use App\Application\Services\AuthServiceInterface;
use App\Domain\Repositories\RoomRepositoryInterface;

class ShowRoomUseCase
{
    public function __construct(
        private RoomRepositoryInterface $roomRepo,
        private AuthServiceInterface $authService
    ) {}

    public function execute(int $roomId)
    {
        return $this->roomRepo->findRoomById($roomId);
    }
}
