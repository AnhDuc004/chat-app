<?php

namespace App\Application\UseCases\Presence;

use App\Application\Services\AuthServiceInterface;
use App\Domain\Entities\PresenceEntity;
use App\Domain\Repositories\PresenceRepositoryInterface;

class GetPresenceUseCase
{
    public function __construct(
        private PresenceRepositoryInterface $repo,
        private AuthServiceInterface $authService

    ) {}

    public function execute(): ?PresenceEntity
    {
        $userId = $this->authService->getCurrentUser()->getId();
        return $this->repo->getPresenceByUserId($userId);
    }
}
