<?php

namespace App\Domain\Entities;

class RoomUserEntity
{
    public function __construct(
        private int $id,
        private int $room_id,
        private int $user_id,
        private ?string $last_read_at = null,
        private bool $is_muted = false,
        private bool $is_hidden = false,
        private bool $is_left = false,
        private ?string $created_at = null,
        private ?string $updated_at = null,
    ) {}

    public function getId(): int
    {
        return $this->id;
    }

    public function getRoomId(): int
    {
        return $this->room_id;
    }

    public function getUserId(): int
    {
        return $this->user_id;
    }

    public function getLastReadAt(): ?string
    {
        return $this->last_read_at;
    }

    public function getIsMuted(): bool
    {
        return $this->is_muted;
    }

    public function getIsHidden(): bool
    {
        return $this->is_hidden;
    }

    public function getIsLeft(): bool
    {
        return $this->is_left;
    }

    public function getCreatedAt(): ?string
    {
        return $this->created_at;
    }

    public function getUpdatedAt(): ?string
    {
        return $this->updated_at;
    }

    public function toArray(): array
    {
        return [
            'id' => $this->getId(),
            'room_id' => $this->getRoomId(),
            'user_id' => $this->getUserId(),
            'last_read_at' => $this->getLastReadAt(),
            'is_muted' => $this->getIsMuted(),
            'is_hidden' => $this->getIsHidden(),
            'is_left' => $this->getIsLeft(),
            'created_at' => $this->getCreatedAt(),
            'updated_at' => $this->getUpdatedAt(),
        ];
    }
}
