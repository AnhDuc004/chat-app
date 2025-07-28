<?php

namespace App\Domain\Entities;

class PasswordResetTokenEntity
{
    public function __construct(
        private string $email,
        private string $token,
        private ?\DateTimeInterface $createdAt = null
    ) {}

    public function getEmail(): string
    {
        return $this->email;
    }

    public function getToken(): string
    {
        return $this->token;
    }

    public function getCreatedAt(): ?\DateTimeInterface
    {
        return $this->createdAt;
    }

    public function toArray(): array
    {
        return [
            'email' => $this->email,
            'token' => $this->token,
            'created_at' => $this->createdAt?->format('Y-m-d H:i:s'),
        ];
    }
}
