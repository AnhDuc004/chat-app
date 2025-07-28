<?php

namespace App\Application\Services;

use App\Domain\Entities\PasswordResetTokenEntity;
use App\Domain\Entities\RefreshTokenEntity;
use App\Domain\Entities\UserEntity;

interface AuthServiceInterface
{

    public function getCurrentUser(): ?UserEntity;

    public function checkPassword(string $plain, string $hashed): bool;

    public function hashPassword(string $value): string;

    public function revokeRefTokenByUserId(int $userId): void;

    public function createAccessToken(int $id): ?string;

    public function createRefToken(int $id): ?string;

    public function findValidRefreshToken(string $refreshToken): ?RefreshTokenEntity;

    public function createPasswordResetToken(): string;

    public function savePasswordResetToken(array $data): void;

    public function deletePasswordResetToken(string $email): void;

    public function findPasswordRsTokenByToken(string $token): ?PasswordResetTokenEntity;

    public function createTokenResponse(string $accessToken, string $refreshToken): mixed;

    public function logout(): void;
}
