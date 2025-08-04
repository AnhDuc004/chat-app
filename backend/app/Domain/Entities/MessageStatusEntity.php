<?php

namespace App\Domain\Entities;

class MessageStatusEntity
{
    public function __construct(
        private int $messageId,
        private int $userId,
        private string $status,
        private ?string $readAt = null,
    ) {}

    public function getMessageId(): int
    {
        return $this->messageId;
    }

    public function getUserId(): int
    {
        return $this->userId;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function getReadAt(): ?string
    {
        return $this->readAt;
    }

    public function toArray(): array
    {
        return [
            'message_id' => $this->getMessageId(),
            'user_id' => $this->getUserId(),
            'status' => $this->getStatus(),
            'read_at' => $this->getReadAt(),
        ];
    }
}
