<?php

namespace App\Domain\Entities;

class RefreshTokenEntity
{
    private ?int $id;
    private int $user_id;
    private string $token;
    private bool $revoked;
    private \DateTime $expires_at;
    private ?\DateTime $created_at;
    private ?\DateTime $updated_at;

    public function __construct(
        ?int $id,
        int $user_id,
        string $token,
        bool $revoked = false,
        \DateTime $expires_at,
        ?\DateTime $created_at = null,
        ?\DateTime $updated_at = null
    ) {
        $this->id = $id;
        $this->user_id = $user_id;
        $this->token = $token;
        $this->revoked = $revoked;
        $this->expires_at = $expires_at;
        $this->created_at = $created_at;
        $this->updated_at = $updated_at;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getUserId(): int
    {
        return $this->user_id;
    }

    public function getToken(): string
    {
        return $this->token;
    }

    public function isRevoked(): bool
    {
        return $this->revoked;
    }

    public function getExpiresAt(): \DateTime
    {
        return $this->expires_at;
    }

    public function getCreatedAt(): ?\DateTime
    {
        return $this->created_at;
    }

    public function getUpdatedAt(): ?\DateTime
    {
        return $this->updated_at;
    }

    public function toArray(): array
    {
        return [
            'id'          => $this->id,
            'user_id'     => $this->user_id,
            'token'       => $this->token,
            'revoked'     => $this->revoked,
            'expires_at'  => $this->expires_at->format('Y-m-d H:i:s'),
            'created_at'  => $this->created_at?->format('Y-m-d H:i:s'),
            'updated_at'  => $this->updated_at?->format('Y-m-d H:i:s'),
        ];
    }
}
