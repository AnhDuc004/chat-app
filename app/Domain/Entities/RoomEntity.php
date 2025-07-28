<?php

namespace App\Domain\Entities;

class RoomEntity
{
    public function __construct(
        private ?int $id,
        private string $type,
        private ?string $name,
        private ?string $description,
        private ?int $created_by,
        private ?string $last_message_at,
        private array $members = [],

    ) {}
    public function getId(): ?int
    {
        return $this->id;
    }
    public function getType(): string
    {
        return $this->type;
    }

    public function getName(): ?string
    {
        return $this->name;
    }
    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function getCreatedBy(): ?int
    {
        return $this->created_by;
    }

    public function getLastMessageAt(): ?string
    {
        return $this->last_message_at;
    }
    public function setMembers(array $userIds): void
    {
        $this->members = $userIds;
    }

    public function getMembers(): array
    {
        return $this->members;
    }
    public function toArray(): array
    {
        return [
            'id' => $this->getId(),
            'type' => $this->getType(),
            'name' => $this->getName(),
            'description' => $this->getDescription(),
            'created_by' => $this->getCreatedBy(),
            'last_message_at' => $this->getLastMessageAt(),
        ];
    }
}
