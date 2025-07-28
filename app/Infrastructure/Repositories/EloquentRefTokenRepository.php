<?php

namespace App\Infrastructure\Repositories;

use App\Domain\Entities\RefreshTokenEntity;
use App\Domain\Repositories\RefTokenRepositoryInterface;
use App\Models\RefreshToken;
use DateTime;

class EloquentRefTokenRepository implements RefTokenRepositoryInterface
{
    public function revokeByUserId(int $UserId): void
    {
        RefreshToken::where('user_id', $UserId)
            ->where('revoked', false)
            ->update(['revoked' => true]);
    }

    public function store(int $userId, string $token, DateTime $expiresAt): void
    {
        RefreshToken::create([
            'user_id'    => $userId,
            'token'      => $token,
            'expires_at' => $expiresAt,
            'revoked'    => false,
        ]);
    }

    public function findValidRefreshToken(string $token): ?RefreshTokenEntity
    {
        $token = RefreshToken::where('token', $token)
            ->where('revoked', false)
            ->where('expires_at', '>', now())
            ->first();

        if (!$token) return null;

        return new RefreshTokenEntity(
            id: $token->id,
            user_id: $token->user_id,
            token: $token->token,
            revoked: $token->revoked,
            expires_at: new \DateTime($token->expires_at),
            created_at: $token->created_at ? new \DateTime($token->created_at) : null,
            updated_at: $token->updated_at ? new \DateTime($token->updated_at) : null,
        );
    }
}
