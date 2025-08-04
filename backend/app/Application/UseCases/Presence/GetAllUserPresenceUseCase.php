<?php

namespace App\Application\UseCases\Presence;

use App\Domain\Repositories\PresenceRepositoryInterface;

class GetAllUserPresenceUseCase
{
    public function __construct(private PresenceRepositoryInterface $repo) {}

    public function execute(): array
    {
        return $this->repo->getAllUserPresence();
    }
}
