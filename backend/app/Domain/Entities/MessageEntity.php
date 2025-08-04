<?php

namespace App\Domain\Entities;

class MessageEntity
{
    public function __construct(
        private ?int $id,
        private int $room_id,
        private array $room,
        private int $user_id,
        private array $user,
        private string $content,
        private string $type = 'text',
        private string $status = 'sent',
        private ?array $metadata = null,
        private ?\DateTime $edited_at = null,
        private ?\DateTime $sent_at = null,
        private ?\DateTime $created_at = null,
        private ?\DateTime $updated_at = null,
        private array $files = [] // Thêm dòng này

    ) {}


    public function getId(): ?int
    {
        return $this->id;
    }
    public function setId(int $id): void
    {
        $this->id = $id;
    }
    public function getRoomId(): int
    {
        return $this->room_id;
    }

    public function getUserId(): int
    {
        return $this->user_id;
    }

    public function getContent(): string
    {
        return $this->content;
    }

    public function setContent(string $content): void
    {
        $this->content = $content;
    }

    public function getType(): string
    {
        return $this->type;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function getMetadata(): ?array
    {
        return $this->metadata;
    }

    public function getSentAt(): ?\DateTime
    {
        return $this->sent_at;
    }

    public function getEditedAt(): ?\DateTime
    {
        return $this->edited_at;
    }

    public function getCreatedAt(): ?\DateTime
    {
        return $this->created_at;
    }

    public function getUpdatedAt(): ?\DateTime
    {
        return $this->updated_at;
    }

    public function setUpdatedAt($updated_at): ?\DateTime
    {
        $this->updated_at = $updated_at instanceof \DateTime ? $updated_at : new \DateTime($updated_at);
        return $this->updated_at;
    }

    public function setEditedAt($edited_at): void
    {
        $this->edited_at = $edited_at instanceof \DateTime ? $edited_at : new \DateTime($edited_at);
    }


    public function getRoom(): array
    {
        return $this->room;
    }

    public function getUser(): array
    {
        return $this->user;
    }

    public function getFiles(): array
    {
        return $this->files;
    }

    public function toArray(): array
    {
        return [
            'id' => $this->getId(),
            'room_id' => $this->getRoomId(),
            'user_id' => $this->getUserId(),
            'room' => $this->getRoom(),
            'user' => $this->getUser(),
            'content' => $this->getContent(),
            'type' => $this->getType(),
            'status' => $this->getStatus(),
            'metadata' => $this->getMetadata(),
            'sent_at' => $this->getSentAt()?->format('Y-m-d H:i:s'),
            'edited_at' => $this->getEditedAt()?->format('Y-m-d H:i:s'),
            'created_at' => $this->getCreatedAt()?->format('Y-m-d H:i:s'),
            'updated_at' => $this->getUpdatedAt()?->format('Y-m-d H:i:s'),
            'files' => array_map(fn($file) => $file->toArray(), $this->getFiles()),

        ];
    }
}
