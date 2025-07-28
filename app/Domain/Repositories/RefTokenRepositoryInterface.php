<?php

namespace App\Domain\Repositories;

use App\Domain\Entities\RefreshTokenEntity;
use DateTime;

interface RefTokenRepositoryInterface
{
    public function revokeByUserId(int $userId): void;

    public function store(int $userId, string $token, DateTime $expiresAt): void;

    public function findValidRefreshToken(string $token): ?RefreshTokenEntity;
}
