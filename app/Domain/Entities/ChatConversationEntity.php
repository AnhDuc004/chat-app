<?php

namespace App\Domain\Entities;

class ChatConversationEntity
{
    public function __construct(
        private ?int $id,
        private int $user_id_1,
        private int $user_id_2,
        private ?int $last_message_id = null,
        private ?\DateTime $last_message_at = null,
        private bool $is_active = true,
        private ?\DateTime $created_at = null,
        private ?\DateTime $updated_at = null,
        private array $user1 = [],
        private array $user2 = [],
        private array $last_message = [],
        private int $unread_count = 0
    ) {}

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getUserId1(): int
    {
        return $this->user_id_1;
    }

    public function getUserId2(): int
    {
        return $this->user_id_2;
    }

    public function getLastMessageId(): ?int
    {
        return $this->last_message_id;
    }

    public function getLastMessageAt(): ?\DateTime
    {
        return $this->last_message_at;
    }

    public function isActive(): bool
    {
        return $this->is_active;
    }

    public function getCreatedAt(): ?\DateTime
    {
        return $this->created_at;
    }

    public function getUpdatedAt(): ?\DateTime
    {
        return $this->updated_at;
    }

    public function getUser1(): array
    {
        return $this->user1;
    }

    public function getUser2(): array
    {
        return $this->user2;
    }

    public function getLastMessage(): array
    {
        return $this->last_message;
    }

    public function getUnreadCount(): int
    {
        return $this->unread_count;
    }

    public function toArray(): array
    {
        return [
            'id' => $this->getId(),
            'user_id_1' => $this->getUserId1(),
            'user_id_2' => $this->getUserId2(),
            'last_message_id' => $this->getLastMessageId(),
            'last_message_at' => $this->getLastMessageAt()?->format('Y-m-d H:i:s'),
            'is_active' => $this->isActive(),
            'created_at' => $this->getCreatedAt()?->format('Y-m-d H:i:s'),
            'updated_at' => $this->getUpdatedAt()?->format('Y-m-d H:i:s'),
            'user1' => $this->getUser1(),
            'user2' => $this->getUser2(),
            'last_message' => $this->getLastMessage(),
            'unread_count' => $this->getUnreadCount(),
        ];
    }
}
