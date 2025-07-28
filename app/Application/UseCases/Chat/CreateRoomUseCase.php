<?php

namespace App\Application\UseCases\Chat;

use App\Application\Services\AuthServiceInterface;
use App\Domain\Entities\RoomEntity;
use App\Domain\Repositories\RoomRepositoryInterface;

class CreateRoomUseCase
{
    public function __construct(
        protected RoomRepositoryInterface $roomRepo,
        private AuthServiceInterface $authService

    ) {}

    public function execute(array $data): RoomEntity
    {
        $creatorId = $this->authService->getCurrentUser()->getId();

        $existing = null;

        if (($data['type'] ?? 'private') === 'private') {
            $existing = $this->roomRepo->findPrivateRoomBetween([$creatorId, ...$data['user_ids']]);
            if ($existing) return $existing;
        }

        $room = new RoomEntity(
            null,
            $data['type'] ?? 'private',
            $data['name'] ?? null,
            $data['description'] ?? null,
            $creatorId,
            null
        );

        $userIds = array_unique(array_filter([$creatorId, ...($data['user_ids'] ?? [])]));
        return $this->roomRepo->create($room, $userIds);
    }
}
