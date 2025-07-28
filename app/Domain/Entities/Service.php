<?php

namespace App\Domain\Entities;

class Service

{
    public function __construct(
        private ?int $id,
        private int $provider_id,
        private int $category_id,
        private string $name,
        private ?string $description,
        private float $price,
        private ?int $duration_minutes,
        private ?string $image_url,
        private bool $is_active,
        private ?array $provider,
        private ?array $category,
    ) {}

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getProviderId(): int
    {
        return $this->provider_id;
    }

    public function getProvider(): ?array
    {
        return $this->provider;
    }

    public function getCategoryId(): int
    {
        return $this->category_id;
    }

    public function getCategory(): ?array
    {
        return $this->category;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function getPrice(): float
    {
        return $this->price;
    }

    public function getDurationMinutes(): int
    {
        return $this->duration_minutes;
    }

    public function getImageUrl(): ?string
    {
        return $this->image_url;
    }

    public function isActive(): bool
    {
        return $this->is_active;
    }

    public function deactivate(): void
    {
        $this->is_active = false;
    }

    public function activate(): void
    {
        $this->is_active = true;
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'provider_id' => $this->provider_id,
            'provider' => $this->provider ?
                [
                    'id' => $this->provider['id'] ?? null,
                    'business_name' => $this->provider['business_name'] ?? null,
                    'business_address' => $this->provider['business_address'] ?? null,
                    'business_phone' => $this->provider['business_phone'] ?? null,
                    'business_email' => $this->provider['business_email'] ?? null,
                ] : null,
            'category' => $this->category ? [
                'id' => $this->category['id'] ?? null,
                'name' => $this->category['name'] ?? null,
            ] : null,
            'name' => $this->name,
            'description' => $this->description,
            'price' => $this->price,
            'duration_minutes' => $this->duration_minutes,
            'image_url' => $this->image_url ? asset('storage/services/' . $this->image_url) : null,
            'is_active' => $this->is_active,
        ];
    }

    public function setProvider(?array $provider): void
    {
        $this->provider = $provider;
    }

    public function setCategory(?array $category): void
    {
        $this->category = $category;
    }
}
