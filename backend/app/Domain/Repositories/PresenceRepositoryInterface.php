<?php

namespace App\Domain\Repositories;

use App\Domain\Entities\PresenceEntity;

interface PresenceRepositoryInterface
{
    public function updatePresence(PresenceEntity $presence): PresenceEntity;
    public function getPresenceByUserId(int $userId): ?PresenceEntity;
    public function getAllUserPresence(): array;
}
