<?php

namespace App\Domain\Entities;

class PresenceEntity
{
    public function __construct(
        private int $userId,
        private string $status,
        private ?string $customMessage,
        private ?string $lastSeen
    ) {}

    public function getUserId(): int
    {
        return $this->userId;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function getCustomMessage(): ?string
    {
        return $this->customMessage;
    }

    public function getLastSeen(): ?string
    {
        return $this->lastSeen;
    }


    public function toArray(): array
    {
        return [
            'user_id' => $this->getUserId(),
            'status' => $this->getStatus(),
            'custom_message' => $this->getCustomMessage(),
            'last_seen' => $this->getLastSeen()
        ];
    }
}
