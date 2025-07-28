<?php

namespace App\Domain\Entities;

class Category
{
    public function __construct(
        private ?int $id,
        private string $name,
        private ?string $description = null,
        private ?string $iconUrl = null,
        private ?int $parentId = null,
        private int $sortOrder = 0,
        private bool $isActive = true
    ) {}

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function getIconUrl(): ?string
    {
        return $this->iconUrl;
    }

    public function getParentId(): ?int
    {
        return $this->parentId;
    }

    public function getSortOrder(): int
    {
        return $this->sortOrder;
    }

    public function isActive(): bool
    {
        return $this->isActive;
    }

    public function setName(string $name): void
    {
        $this->name = $name;
    }

    public function setDescription(?string $description): void
    {
        $this->description = $description;
    }

    public function setIconUrl(?string $iconUrl): void
    {
        $this->iconUrl = $iconUrl;
    }

    public function setParentId(?int $parentId): void
    {
        $this->parentId = $parentId;
    }

    public function setSortOrder(int $sortOrder): void
    {
        $this->sortOrder = $sortOrder;
    }

    public function setIsActive(bool $isActive): void
    {
        $this->isActive = $isActive;
    }

    public function toArray(): array
    {
        return [
            'id' => $this->getId(),
            'name' => $this->getName(),
            'description' => $this->getDescription(),
            'icon_url' => $this->getIconUrl(),
            'parent_id' => $this->getParentId(),
            'sort_order' => $this->getSortOrder(),
            'is_active' => $this->isActive(),
        ];
    }
}
