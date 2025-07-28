<?php

namespace App\Application\UseCases\Messages;

use App\Application\Services\AuthServiceInterface;
use App\Application\Services\MessageServiceInterface;
use App\Domain\Repositories\RoomRepositoryInterface;
use App\Domain\Repositories\RoomUserRepositoryInterface;
use App\Helpers\DomainException;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class GetMessageListUseCase
{
    public function __construct(
        private AuthServiceInterface $authService,
        private MessageServiceInterface $messageService,
        private RoomRepositoryInterface $roomRepository,
        private RoomUserRepositoryInterface $roomUserRepository
    ) {}

    public function execute(int $roomId, int $perPage): LengthAwarePaginator
    {
        $currentUser = $this->authService->getCurrentUser();

        if (!$this->roomUserRepository->exists($roomId, $currentUser->getId())) {
            throw new DomainException("You are not a member of this room.");
        }

        return $this->messageService->getMessagesByRoomId($roomId, $perPage);
    }
}
