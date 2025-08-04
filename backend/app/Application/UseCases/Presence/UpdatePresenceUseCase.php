<?php

namespace App\Application\UseCases\Presence;

use App\Application\Services\AuthServiceInterface;
use App\Domain\Entities\PresenceEntity;
use App\Domain\Repositories\PresenceRepositoryInterface;
use App\Events\UserPresenceUpdated;

class UpdatePresenceUseCase
{
    public function __construct(
        private PresenceRepositoryInterface $repo,
        private AuthServiceInterface $authService,
    ) {}

    public function execute(string $status, ?string $message): PresenceEntity
    {
        $userId = $this->authService->getCurrentUser()->getId();
        $presence = new PresenceEntity(
            userId: $userId,
            status: $status,
            customMessage: $message,
            lastSeen: now()->toDateTimeString(),
        );
        event(new UserPresenceUpdated($presence));


        return $this->repo->updatePresence($presence);
    }
}
